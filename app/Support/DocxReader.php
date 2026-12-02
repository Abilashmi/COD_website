<?php
declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;
use ZipArchive;

/**
 * Reads a Word (.docx) article into structured data:
 *  - meta:     key => value from a 2-column table or "Key: value" lines before the title
 *              (URL slug, SEO title, Meta description, Category, Tags, Excerpt, Author…)
 *  - title:    the paragraph styled "Title" (or the first Heading 1 if there is none)
 *  - byline:   the line right after the title when it mentions "min read"
 *  - html:     the body as clean HTML (h2/h3/h4, p, ul/ol, strong/em/u, a, table, img)
 *  - sections: the body split at each h2, as [heading => html]
 *  - images:   embedded images, as [rId => ['name' => ..., 'bytes' => ...]]
 * The HTML still goes through HtmlSanitizer when it is saved.
 */
final class DocxReader
{
    private const W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
    private const R = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private DOMXPath $xp;
    private array $rels = [];
    private array $numFmt = [];   // numId|ilvl => 'bullet' | 'decimal' | ...
    private array $images = [];
    private ZipArchive $zip;
    /** @var callable|null fn(string $name, string $bytes, string $alt): ?string returns the public URL */
    private $imageSaver;

    public static function read(string $path, ?callable $imageSaver = null): array
    {
        $self = new self();
        $self->imageSaver = $imageSaver;
        return $self->parse($path);
    }

    private function parse(string $path): array
    {
        $this->zip = new ZipArchive();
        if ($this->zip->open($path) !== true) {
            throw new \RuntimeException("Not a readable .docx file: $path");
        }
        $xml = $this->zip->getFromName('word/document.xml');
        if ($xml === false) {
            throw new \RuntimeException('word/document.xml is missing; is this a Word document?');
        }
        $this->loadRels();
        $this->loadNumbering();

        $doc = new DOMDocument();
        $doc->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT);
        $this->xp = new DOMXPath($doc);
        $this->xp->registerNamespace('w', self::W);
        $this->xp->registerNamespace('r', self::R);
        $this->xp->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

        $meta = [];
        $title = '';
        $byline = '';
        $blocks = [];          // [type, html] in order
        $seenTitle = false;
        $afterTitle = 0;

        foreach ($this->xp->query('/w:document/w:body/*') as $node) {
            /** @var DOMElement $node */
            if ($node->localName === 'tbl') {
                $rows = $this->tableRows($node);
                if (!$seenTitle && $this->looksLikeMeta($rows)) {
                    foreach ($rows as $r) {
                        $meta[self::metaKey($r[0])] = trim($r[1] ?? '');
                    }
                    continue;
                }
                $blocks[] = ['table', $this->tableHtml($node)];
                continue;
            }
            if ($node->localName !== 'p') {
                continue;
            }
            $style = $this->styleOf($node);
            $text = trim($this->plainText($node));
            if ($text === '' && !$this->xp->query('.//w:drawing', $node)->length) {
                continue;
            }

            if (!$seenTitle) {
                if ($style === 'Title' || ($style === 'Heading1' && !$this->hasTitleStyle())) {
                    $title = $text;
                    $seenTitle = true;
                    continue;
                }
                if (preg_match('/^([A-Za-z][A-Za-z \-]{1,30}):\s*(.+)$/u', $text, $m)) {
                    $meta[self::metaKey($m[1])] = trim($m[2]);
                }
                continue; // anything else before the title is treated as notes
            }

            $afterTitle++;
            if ($afterTitle === 1 && preg_match('/min(ute)?s?\s+read/i', $text)) {
                $byline = $text;
                continue;
            }

            $html = $this->runsHtml($node);
            $listType = $this->listType($node, $style);
            if ($listType) {
                $blocks[] = [$listType, $html];
                continue;
            }
            $tag = match (true) {
                $style === 'Heading1' => 'h2',
                $style === 'Heading2' => 'h3',
                in_array($style, ['Heading3', 'Heading4', 'Heading5', 'Heading6'], true) => 'h4',
                in_array($style, ['Quote', 'IntenseQuote'], true) => 'blockquote',
                default => 'p',
            };
            $blocks[] = [$tag, $html];
        }
        $this->zip->close();

        // Assemble HTML, grouping consecutive list items.
        $html = '';
        $sections = [];
        $current = '_intro';
        $open = null;
        $append = static function (string $s) use (&$html, &$sections, &$current): void {
            $html .= $s;
            $sections[$current] = ($sections[$current] ?? '') . $s;
        };
        foreach ($blocks as [$type, $content]) {
            if ($open && $type !== $open) {
                $append("</$open>\n");
                $open = null;
            }
            if ($type === 'ul' || $type === 'ol') {
                if (!$open) {
                    $append("<$type>");
                    $open = $type;
                }
                $append("<li>$content</li>");
                continue;
            }
            if ($type === 'h2') {
                $html .= "<h2>$content</h2>\n";
                $current = trim(html_entity_decode(strip_tags($content), ENT_QUOTES, 'UTF-8'));
                $sections[$current] = '';
                continue;
            }
            $append($type === 'table' ? $content . "\n" : "<$type>$content</$type>\n");
        }
        if ($open) {
            $append("</$open>\n");
        }

        return [
            'meta' => $meta, 'title' => $title, 'byline' => $byline,
            'html' => trim($html), 'sections' => $sections, 'images' => $this->images,
        ];
    }

    /* ------------------------------------------------------------- runs */

    private function runsHtml(DOMElement $p): string
    {
        $out = '';
        foreach ($p->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            if ($child->localName === 'r') {
                $out .= $this->runHtml($child);
            } elseif ($child->localName === 'hyperlink') {
                $inner = '';
                foreach ($this->xp->query('w:r', $child) as $r) {
                    $inner .= $this->runHtml($r);
                }
                $rid = $child->getAttributeNS(self::R, 'id');
                $href = $rid !== '' ? ($this->rels[$rid]['target'] ?? '') : '';
                $anchor = $child->getAttributeNS(self::W, 'anchor');
                if ($href === '' && $anchor !== '') {
                    $href = '#' . $anchor;
                }
                $out .= $href !== '' ? '<a href="' . e($href) . '">' . $inner . '</a>' : $inner;
            } elseif (in_array($child->localName, ['ins', 'smartTag', 'sdt', 'customXml'], true)) {
                foreach ($this->xp->query('.//w:r', $child) as $r) {
                    $out .= $this->runHtml($r);
                }
            }
        }
        // Merge adjacent identical tags produced by run splitting: </strong><strong>
        $out = preg_replace('#</(strong|em|u)>(\s*)<\1>#', '$2', $out) ?? $out;
        return trim($out);
    }

    private function runHtml(DOMElement $r): string
    {
        $text = '';
        foreach ($r->childNodes as $c) {
            if (!$c instanceof DOMElement) {
                continue;
            }
            $text .= match ($c->localName) {
                't' => e($c->textContent),
                'tab' => ' ',
                'br', 'cr' => '<br>',
                'noBreakHyphen' => '-',
                'drawing' => $this->imageHtml($c),
                default => '',
            };
        }
        if ($text === '') {
            return '';
        }
        $on = fn (string $tag) => ($n = $this->xp->query("w:rPr/w:$tag", $r)->item(0)) instanceof DOMElement
            && !in_array($n->getAttributeNS(self::W, 'val'), ['0', 'false', 'none'], true);
        if ($on('u')) $text = "<u>$text</u>";
        if ($on('i')) $text = "<em>$text</em>";
        if ($on('b')) $text = "<strong>$text</strong>";
        return $text;
    }

    private function imageHtml(DOMElement $drawing): string
    {
        $blip = $this->xp->query('.//a:blip', $drawing)->item(0);
        if (!$blip instanceof DOMElement) {
            return '';
        }
        $rid = $blip->getAttributeNS(self::R, 'embed');
        $target = $this->rels[$rid]['target'] ?? '';
        if ($target === '') {
            return '';
        }
        $name = 'word/' . ltrim(str_replace('../', '', $target), '/');
        $bytes = $this->zip->getFromName($name);
        if ($bytes === false) {
            return '';
        }
        $docPr = $this->xp->query('.//*[local-name()="docPr"]', $drawing)->item(0);
        $alt = $docPr instanceof DOMElement ? trim($docPr->getAttribute('descr') ?: $docPr->getAttribute('title')) : '';
        $this->images[$rid] = ['name' => basename($name), 'bytes' => $bytes, 'alt' => $alt];
        if (!$this->imageSaver) {
            return '';
        }
        $url = ($this->imageSaver)(basename($name), $bytes, $alt);
        return $url ? '</p><figure><img src="' . e($url) . '" alt="' . e($alt) . '"></figure><p>' : '';
    }

    /* ------------------------------------------------------------ tables */

    private function tableRows(DOMElement $tbl): array
    {
        $rows = [];
        foreach ($this->xp->query('w:tr', $tbl) as $tr) {
            $cells = [];
            foreach ($this->xp->query('w:tc', $tr) as $tc) {
                $parts = [];
                foreach ($this->xp->query('w:p', $tc) as $p) {
                    $parts[] = trim($this->plainText($p));
                }
                $cells[] = trim(implode("\n", array_filter($parts, 'strlen')));
            }
            $rows[] = $cells;
        }
        return $rows;
    }

    private function tableHtml(DOMElement $tbl): string
    {
        $html = '<table>';
        foreach ($this->xp->query('w:tr', $tbl) as $i => $tr) {
            $html .= '<tr>';
            foreach ($this->xp->query('w:tc', $tr) as $tc) {
                $inner = [];
                foreach ($this->xp->query('w:p', $tc) as $p) {
                    $inner[] = $this->runsHtml($p);
                }
                $tag = $i === 0 ? 'th' : 'td';
                $html .= "<$tag>" . implode('<br>', array_filter($inner, 'strlen')) . "</$tag>";
            }
            $html .= '</tr>';
        }
        return $html . '</table>';
    }

    private function looksLikeMeta(array $rows): bool
    {
        if (!$rows) {
            return false;
        }
        $known = 0;
        foreach ($rows as $r) {
            if (count($r) >= 2 && in_array(self::metaKey($r[0]), ['slug', 'seo_title', 'meta_description', 'category', 'tags', 'excerpt', 'author', 'brand', 'industry', 'location', 'website'], true)) {
                $known++;
            }
        }
        return $known >= 1 && $known >= count($rows) / 2;
    }

    public static function metaKey(string $label): string
    {
        $k = strtolower(trim(rtrim(trim($label), ':')));
        return match (true) {
            in_array($k, ['url slug', 'slug', 'url'], true) => 'slug',
            in_array($k, ['seo title', 'meta title', 'title tag'], true) => 'seo_title',
            in_array($k, ['meta description', 'description', 'seo description'], true) => 'meta_description',
            in_array($k, ['category', 'blog category'], true) => 'category',
            in_array($k, ['tags', 'tag', 'keywords'], true) => 'tags',
            in_array($k, ['excerpt', 'summary', 'intro'], true) => 'excerpt',
            in_array($k, ['author', 'written by'], true) => 'author',
            in_array($k, ['brand', 'brand name', 'customer', 'company', 'client', 'store'], true) => 'brand',
            in_array($k, ['industry', 'category / industry', 'vertical'], true) => 'industry',
            in_array($k, ['location', 'city', 'country'], true) => 'location',
            in_array($k, ['website', 'website url', 'store url', 'site'], true) => 'website',
            default => preg_replace('/[^a-z0-9]+/', '_', $k) ?? $k,
        };
    }

    /* ----------------------------------------------------------- helpers */

    private function plainText(DOMElement $p): string
    {
        $s = '';
        foreach ($this->xp->query('.//w:t | .//w:tab | .//w:br', $p) as $n) {
            $s .= $n->localName === 't' ? $n->textContent : ' ';
        }
        return $s;
    }

    private function styleOf(DOMElement $p): string
    {
        $s = $this->xp->query('w:pPr/w:pStyle', $p)->item(0);
        return $s instanceof DOMElement ? $s->getAttributeNS(self::W, 'val') : 'Normal';
    }

    private function hasTitleStyle(): bool
    {
        static $cache = [];
        $id = spl_object_id($this->xp);
        return $cache[$id] ??= $this->xp->query('//w:pStyle[@w:val="Title"]')->length > 0;
    }

    private function listType(DOMElement $p, string $style): ?string
    {
        if (str_starts_with($style, 'ListBullet')) return 'ul';
        if (str_starts_with($style, 'ListNumber')) return 'ol';
        $num = $this->xp->query('w:pPr/w:numPr', $p)->item(0);
        if (!$num instanceof DOMElement) {
            return null;
        }
        $numId = $this->xp->query('w:numId', $num)->item(0)?->getAttributeNS(self::W, 'val') ?? '';
        $lvl = $this->xp->query('w:ilvl', $num)->item(0)?->getAttributeNS(self::W, 'val') ?? '0';
        if ($numId === '' || $numId === '0') {
            return null;
        }
        return ($this->numFmt["$numId|$lvl"] ?? 'bullet') === 'bullet' ? 'ul' : 'ol';
    }

    private function loadRels(): void
    {
        $xml = $this->zip->getFromName('word/_rels/document.xml.rels');
        if ($xml === false) {
            return;
        }
        $d = new DOMDocument();
        $d->loadXML($xml, LIBXML_NONET);
        foreach ($d->getElementsByTagName('Relationship') as $rel) {
            $this->rels[$rel->getAttribute('Id')] = ['target' => $rel->getAttribute('Target'), 'mode' => $rel->getAttribute('TargetMode')];
        }
    }

    private function loadNumbering(): void
    {
        $xml = $this->zip->getFromName('word/numbering.xml');
        if ($xml === false) {
            return;
        }
        $d = new DOMDocument();
        $d->loadXML($xml, LIBXML_NONET);
        $xp = new DOMXPath($d);
        $xp->registerNamespace('w', self::W);
        $abstract = [];
        foreach ($xp->query('//w:abstractNum') as $a) {
            $aid = $a->getAttributeNS(self::W, 'abstractNumId');
            foreach ($xp->query('w:lvl', $a) as $lvl) {
                $fmt = $xp->query('w:numFmt', $lvl)->item(0);
                $abstract[$aid][$lvl->getAttributeNS(self::W, 'ilvl')] = $fmt instanceof DOMElement ? $fmt->getAttributeNS(self::W, 'val') : 'bullet';
            }
        }
        foreach ($xp->query('//w:num') as $n) {
            $aid = $xp->query('w:abstractNumId', $n)->item(0)?->getAttributeNS(self::W, 'val');
            foreach ($abstract[$aid] ?? [] as $ilvl => $fmt) {
                $this->numFmt[$n->getAttributeNS(self::W, 'numId') . '|' . $ilvl] = $fmt;
            }
        }
    }
}
