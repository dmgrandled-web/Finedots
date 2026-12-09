<?php
/** Input cleaning and rich-text sanitising (allowlist based). */

const CMS_RTE_TAGS = [
    'p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
    'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'a' => ['href', 'title', 'target', 'rel'],
    'img' => ['src', 'alt', 'width', 'height', 'loading'], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
    'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'], 'figure' => [], 'figcaption' => [], 'span' => [], 'div' => [],
    'iframe' => ['src', 'width', 'height', 'title', 'allowfullscreen', 'loading'],
];
const CMS_RTE_ALIGN_TAGS = ['p', 'h2', 'h3', 'h4', 'div', 'td', 'th', 'li', 'blockquote'];

function clean_text($v, int $max = 500): string
{
    $s = is_scalar($v) ? (string) $v : '';
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}

function clean_multiline($v, int $max = 5000): string
{
    $s = clean_text($v, $max);
    return str_replace("\r\n", "\n", $s);
}

/** Site path (/x/y) or http(s) URL; anything else becomes ''. */
function clean_url($v, bool $allowMailTel = false): string
{
    $s = clean_text($v, 1000);
    if ($s === '') {
        return '';
    }
    if (str_starts_with($s, '/') && !str_starts_with($s, '//')) {
        return $s;
    }
    if (preg_match('#^https?://[^\s<>"]+$#i', $s)) {
        return $s;
    }
    if ($allowMailTel && preg_match('#^(mailto:|tel:)[^\s<>"]+$#i', $s)) {
        return $s;
    }
    return '';
}

/** A file reference: a site-relative path (as stored by the Media Library), a /path, or an http(s) URL. */
function clean_media_path($v): string
{
    $s = clean_text($v, 1000);
    if ($s === '' || str_contains($s, '..') || str_contains($s, '\\')) {
        return '';
    }
    if (preg_match('#^[A-Za-z0-9][A-Za-z0-9 ._\-/%(),&+]*$#', $s)) {
        return $s;
    }
    return clean_url($s);
}

function slugify(string $s, int $max = 120): string
{
    $s = mb_strtolower($s);
    $s = str_replace('&', ' and ', $s);
    if (function_exists('iconv')) {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        if ($t !== false) {
            $s = $t;
        }
    }
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    return substr(trim($s, '-'), 0, $max);
}

function clean_rich_html($html): string
{
    $html = is_string($html) ? trim($html) : '';
    if ($html === '' || $html === '<p></p>' || $html === '<p><br></p>') {
        return '';
    }
    $html = mb_substr($html, 0, 500000);
    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"?><div id="__root">' . $html . '</div>', LIBXML_NONET | LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $root = $doc->getElementById('__root');
    if (!$root) {
        return '';
    }
    cms_sanitize_node($root);
    $out = '';
    foreach (iterator_to_array($root->childNodes) as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

function cms_sanitize_node(DOMNode $node): void
{
    foreach (iterator_to_array($node->childNodes) as $child) {
        if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
            $node->removeChild($child);
            continue;
        }
        if (!$child instanceof DOMElement) {
            continue;
        }
        $tag = strtolower($child->tagName);
        if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'link', 'meta', 'base', 'svg', 'math', 'template', 'noscript'], true)) {
            $node->removeChild($child);
            continue;
        }
        if (!array_key_exists($tag, CMS_RTE_TAGS)) {
            // Unknown wrapper: keep its children, drop the element.
            cms_sanitize_node($child);
            while ($child->firstChild) {
                $node->insertBefore($child->firstChild, $child);
            }
            $node->removeChild($child);
            continue;
        }
        $allowed = CMS_RTE_TAGS[$tag];
        $align = null;
        if (in_array($tag, CMS_RTE_ALIGN_TAGS, true) && $child->hasAttribute('style') && preg_match('/text-align\s*:\s*(left|center|right|justify)/i', $child->getAttribute('style'), $m)) {
            $align = strtolower($m[1]);
        }
        foreach (iterator_to_array($child->attributes) as $attr) {
            $name = strtolower($attr->name);
            if (!in_array($name, $allowed, true)) {
                $child->removeAttribute($attr->name);
            }
        }
        if ($align) {
            $child->setAttribute('style', 'text-align:' . $align);
        }
        if ($tag === 'a') {
            $href = clean_url($child->getAttribute('href'), true);
            if ($href === '') {
                $child->removeAttribute('href');
            } else {
                $child->setAttribute('href', $href);
            }
            if ($child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            } else {
                $child->removeAttribute('target');
            }
        }
        if ($tag === 'img') {
            $src = clean_url($child->getAttribute('src'));
            if ($src === '') {
                $node->removeChild($child);
                continue;
            }
            $child->setAttribute('src', $src);
            $child->setAttribute('loading', 'lazy');
        }
        if ($tag === 'iframe') {
            $src = $child->getAttribute('src');
            if (!preg_match('#^https://(www\.)?(youtube\.com/embed/|youtube-nocookie\.com/embed/|player\.vimeo\.com/video/)[A-Za-z0-9_\-?=&]+$#', $src)) {
                $node->removeChild($child);
                continue;
            }
        }
        cms_sanitize_node($child);
    }
}

/** Convert a YouTube/Vimeo page URL to an embeddable iframe URL, or ''. */
function video_embed_url(string $url): string
{
    if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,20})#', $url, $m)) {
        return 'https://www.youtube-nocookie.com/embed/' . $m[1];
    }
    if (preg_match('#vimeo\.com/(?:video/)?(\d{5,12})#', $url, $m)) {
        return 'https://player.vimeo.com/video/' . $m[1];
    }
    return '';
}
