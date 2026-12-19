<?php
/** Input cleaning and rich-text sanitising (allowlist based). */

const CMS_RTE_TAGS = [
    'p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
    'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'a' => ['href', 'title', 'target', 'rel'],
    'img' => ['src', 'alt', 'width', 'height', 'loading'], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
    'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'], 'figure' => [], 'figcaption' => [], 'span' => [], 'div' => [],
    'iframe' => ['src', 'width', 'height', 'title', 'allowfullscreen', 'loading'],
    'hr' => [], 's' => [], 'del' => [], 'sub' => [], 'sup' => [], 'caption' => [],
];
const CMS_RTE_ALIGN_TAGS = ['p', 'h2', 'h3', 'h4', 'div', 'td', 'th', 'li', 'blockquote', 'figcaption'];
/** Indentation (margin-left in em steps) is kept on these block tags. */
const CMS_RTE_INDENT_TAGS = ['p', 'h2', 'h3', 'h4', 'blockquote', 'div'];
/** The only class names kept, per tag (blog editor layout helpers styled by the website). */
const CMS_RTE_CLASSES = [
    'a' => ['fd-cta'],
    'p' => ['fd-cta-wrap'],
    'figure' => ['fd-figure', 'fd-align-left', 'fd-align-right', 'fd-align-center', 'fd-align-full'],
    'div' => ['fd-embed'],
    'table' => ['fd-table'],
];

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
    if (str_starts_with($s, '/') && !str_starts_with($s, '//') && !str_contains($s, '\\')) {
        return $s; // (a backslash could make browsers read "/\host" as another website)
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
        if ($tag === 'strike' || $tag === 'font') {
            // Browser editors write <strike> and <font color>: keep them as <s> and a coloured <span>.
            $repl = $child->ownerDocument->createElement($tag === 'strike' ? 's' : 'span');
            if ($tag === 'font' && preg_match('/^#[0-9a-f]{3,8}$/i', $child->getAttribute('color'))) {
                $repl->setAttribute('style', 'color:' . $child->getAttribute('color'));
            }
            while ($child->firstChild) {
                $repl->appendChild($child->firstChild);
            }
            $node->replaceChild($repl, $child);
            $child = $repl;
            $tag = strtolower($repl->tagName);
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
        $style = cms_rte_style($tag, $child->getAttribute('style'));
        $classes = array_values(array_intersect(preg_split('/\s+/', trim($child->getAttribute('class'))) ?: [], CMS_RTE_CLASSES[$tag] ?? []));
        foreach (iterator_to_array($child->attributes) as $attr) {
            $name = strtolower($attr->name);
            if (!in_array($name, $allowed, true)) {
                $child->removeAttribute($attr->name);
            }
        }
        if ($style !== '') {
            $child->setAttribute('style', $style);
        }
        if ($classes) {
            $child->setAttribute('class', implode(' ', $classes));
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
            $src = clean_url(wms_site_relative($child->getAttribute('src')));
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

/**
 * The inline styles kept for a tag, from a strict allowlist: text alignment, indentation in em
 * steps, text colour and highlight colour (hex or rgb) on inline text, and a percentage width
 * on figures/images.
 */
function cms_rte_style(string $tag, string $style): string
{
    if ($style === '') {
        return '';
    }
    $keep = [];
    if (in_array($tag, CMS_RTE_ALIGN_TAGS, true) && preg_match('/(?:^|;)\s*text-align\s*:\s*(left|center|right|justify)\b/i', $style, $m)) {
        $keep[] = 'text-align:' . strtolower($m[1]);
    }
    if (in_array($tag, CMS_RTE_INDENT_TAGS, true) && preg_match('/(?:^|;)\s*margin-left\s*:\s*(\d{1,2})(?:\.\d+)?(em|px)\b/i', $style, $m)) {
        $em = strtolower($m[2]) === 'px' ? (int) round((int) $m[1] / 20) * 2 : (int) $m[1];
        if ($em > 0) {
            $keep[] = 'margin-left:' . min(16, $em) . 'em';
        }
    }
    if (in_array($tag, ['span', 'strong', 'b', 'em', 'i', 'u'], true) && preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))\s*(?:;|$)/i', $style, $m)) {
        $keep[] = 'color:' . strtolower(preg_replace('/\s+/', '', $m[1]));
    }
    // Text highlight (the Review content editor's highlight menu): a background colour on inline text only.
    if (in_array($tag, ['span', 'strong', 'b', 'em', 'i', 'u', 's'], true) && preg_match('/(?:^|;)\s*background(?:-color)?\s*:\s*(#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))\s*(?:;|$)/i', $style, $m)) {
        $keep[] = 'background-color:' . strtolower(preg_replace('/\s+/', '', $m[1]));
    }
    if (in_array($tag, ['figure', 'img'], true) && preg_match('/(?:^|;)\s*width\s*:\s*(\d{1,3})%/i', $style, $m)) {
        $keep[] = 'width:' . max(10, min(100, (int) $m[1])) . '%';
    }
    return implode(';', $keep);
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
