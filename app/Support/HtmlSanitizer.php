<?php
declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Allowlist HTML sanitiser for rich-text fields. Anything not listed is
 * removed: scripts, styles, event handlers, javascript: URLs, iframes, forms.
 * Unknown but harmless wrappers (span, div, font) are unwrapped so their text
 * survives. Runs on save, so stored content is always clean.
 */
final class HtmlSanitizer
{
    /** tag => allowed attributes */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'hr' => [],
        'h2' => [], 'h3' => [], 'h4' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'mark' => [], 'sub' => [], 'sup' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'ul' => [], 'ol' => ['start'], 'li' => [],
        'blockquote' => [], 'cite' => [], 'q' => [],
        'code' => [], 'pre' => [],
        'img' => ['src', 'alt', 'width', 'height', 'title'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => ['colspan', 'rowspan', 'scope'], 'td' => ['colspan', 'rowspan'],
    ];

    /** Removed together with everything inside them. */
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea',
        'select', 'option', 'svg', 'math', 'link', 'meta', 'base', 'head', 'title', 'noscript', 'template', 'video', 'audio', 'canvas'];

    /** Old-style tags mapped to their modern equivalents. */
    private const RENAME = ['h1' => 'h2', 'h5' => 'h4', 'h6' => 'h4', 'div' => 'p'];

    public static function clean(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__root">'
            . $html . '</div></body></html>',
            LIBXML_NONET | LIBXML_COMPACT
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__root');
        if (!$root) {
            return '';
        }
        self::walk($root, $doc);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }
        // Collapse empty paragraphs left behind by editors.
        $out = preg_replace('#<p>(\s|&nbsp;|<br>)*</p>#i', '', $out) ?? $out;
        return trim($out);
    }

    private static function walk(DOMNode $node, DOMDocument $doc): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP, true)) {
                $node->removeChild($child);
                continue;
            }
            if (isset(self::RENAME[$tag]) && $child->getAttribute('id') !== '__root') {
                $child = self::rename($child, self::RENAME[$tag], $doc);
                $tag = self::RENAME[$tag];
            }
            if (!isset(self::ALLOWED[$tag])) {
                self::walk($child, $doc);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            self::cleanAttributes($child, $tag);
            if ($tag === 'img' && !$child->hasAttribute('src')) {
                $node->removeChild($child);
                continue;
            }
            self::walk($child, $doc);
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $allowed = self::ALLOWED[$tag];
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            if (!in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->name);
            }
        }

        if ($tag === 'a') {
            $href = trim($el->getAttribute('href'));
            if ($href === '' || !self::safeUrl($href, true)) {
                $el->removeAttribute('href');
            }
            if ($el->getAttribute('target') === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            } else {
                $el->removeAttribute('target');
                if (preg_match('#^https?://#i', $href) && !str_starts_with($href, (string) config('url'))) {
                    $el->setAttribute('rel', 'noopener');
                } else {
                    $el->removeAttribute('rel');
                }
            }
        }

        if ($tag === 'img') {
            $src = trim($el->getAttribute('src'));
            if (!self::safeUrl($src, false)) {
                $el->removeAttribute('src');
            }
            foreach (['width', 'height'] as $dim) {
                if ($el->hasAttribute($dim) && !ctype_digit($el->getAttribute($dim))) {
                    $el->removeAttribute($dim);
                }
            }
        }

        foreach (['colspan', 'rowspan', 'start'] as $num) {
            if ($el->hasAttribute($num) && !ctype_digit($el->getAttribute($num))) {
                $el->removeAttribute($num);
            }
        }
    }

    /** Links: http(s), mailto, tel, site-relative and #anchors. Images: http(s) or site-relative. */
    private static function safeUrl(string $url, bool $isLink): bool
    {
        $url = preg_replace('/[\x00-\x20]+/', '', $url) ?? '';
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return true;
        }
        if ($isLink && str_starts_with($url, '#')) {
            return true;
        }
        $schemes = $isLink ? 'https?|mailto|tel' : 'https?';
        return (bool) preg_match('#^(' . $schemes . '):#i', $url);
    }

    private static function rename(DOMElement $el, string $newTag, DOMDocument $doc): DOMElement
    {
        $new = $doc->createElement($newTag);
        while ($el->firstChild) {
            $new->appendChild($el->firstChild);
        }
        $el->parentNode->replaceChild($new, $el);
        return $new;
    }
}
