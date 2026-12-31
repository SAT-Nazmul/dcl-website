<?php

namespace App\Support;

class RichText
{
    public static function incoming(mixed $value): string
    {
        $html = self::sanitize(str_replace("\u{FEFF}", '', is_string($value) ? $value : ''));

        return self::isEmpty($html) ? '' : $html;
    }

    public static function html(?string $value): string
    {
        $value = trim(str_replace("\u{FEFF}", '', (string) $value));
        if ($value === '') {
            return '';
        }
        if (! self::looksLikeHtml($value)) {
            return nl2br(e($value), false);
        }

        return self::sanitize($value);
    }

    public static function looksLikeHtml(string $value): bool
    {
        return (bool) preg_match('/<(p|br|strong|b|em|i|u|ul|ol|li|a|h2|h3|blockquote)\b/i', $value);
    }

    public static function isEmpty(string $html): bool
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(str_replace("\xc2\xa0", ' ', $text)) === '';
    }

    public static function sanitize(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }
        if (! self::looksLikeHtml($html)) {
            return $html;
        }

        $document = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="rich-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('rich-root');
        if (! $root) {
            return e(strip_tags($html));
        }

        self::clean($root);

        $clean = '';
        foreach ($root->childNodes as $child) {
            $clean .= $document->saveHTML($child);
        }

        return trim($clean);
    }

    private static function clean(\DOMNode $node): void
    {
        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'a', 'h2', 'h3', 'blockquote'];

        for ($child = $node->firstChild; $child !== null;) {
            $next = $child->nextSibling;
            if ($child instanceof \DOMElement) {
                $tag = strtolower($child->tagName);
                if (! in_array($tag, $allowed, true)) {
                    if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'svg', 'math'], true)) {
                        $node->removeChild($child);
                        $child = $next;

                        continue;
                    }
                    $first = $child->firstChild;
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    $child = $first ?? $next;

                    continue;
                }
                self::cleanAttributes($child, $tag);
                self::clean($child);
            } elseif ($child instanceof \DOMComment) {
                $node->removeChild($child);
            }
            $child = $next;
        }
    }

    private static function cleanAttributes(\DOMElement $element, string $tag): void
    {
        $href = $tag === 'a' ? trim($element->getAttribute('href')) : '';
        while ($element->attributes->length > 0) {
            $element->removeAttribute($element->attributes->item(0)->name);
        }
        if ($tag !== 'a') {
            return;
        }
        if (preg_match('/^(https?:\/\/|mailto:|\/)/i', $href) === 1) {
            $element->setAttribute('href', $href);
            $element->setAttribute('rel', 'noreferrer');
        }
    }
}
