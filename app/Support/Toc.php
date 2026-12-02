<?php
declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Builds a table of contents from h2/h3 headings at render time, giving each
 * heading a stable id. Stored content stays id-free.
 */
final class Toc
{
    /** @return array{html:string, items:array<int,array{level:int,id:string,text:string}>} */
    public static function build(string $html): array
    {
        if (trim($html) === '' || !preg_match('#<h[23][\s>]#i', $html)) {
            return ['html' => $html, 'items' => []];
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__toc">'
            . $html . '</div></body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__toc');
        $items = [];
        $used = [];
        foreach ((new DOMXPath($doc))->query('//div[@id="__toc"]//h2 | //div[@id="__toc"]//h3') as $h) {
            /** @var DOMElement $h */
            $text = trim($h->textContent);
            if ($text === '') {
                continue;
            }
            $id = slugify($text) ?: 'section';
            $base = $id;
            $n = 2;
            while (isset($used[$id])) {
                $id = $base . '-' . $n++;
            }
            $used[$id] = true;
            $h->setAttribute('id', $id);
            $items[] = ['level' => $h->tagName === 'h2' ? 2 : 3, 'id' => $id, 'text' => $text];
        }

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }
        return ['html' => $out, 'items' => $items];
    }

    /** Add loading="lazy" and decoding="async" to content images. */
    public static function lazyImages(string $html): string
    {
        return preg_replace('#<img(?![^>]*\bloading=)#i', '<img loading="lazy" decoding="async"', $html) ?? $html;
    }
}
