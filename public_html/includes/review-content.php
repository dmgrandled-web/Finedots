<?php
/**
 * FineDots website: Review content written in the WMS rich-text editor (CLIENT TRUST section).
 *
 * The WMS sanitises review HTML when it is saved (clean_rich_html in wms/includes/sanitize.php).
 * The website sanitises it again here with the same allowlist before printing it, so nothing
 * but plain formatting, safe links, site images and YouTube / Vimeo embeds can ever render.
 *
 * Reviews are split into two parts:
 *   quote  the customer's words with their formatting (shown in the carousel card)
 *   extra  images, videos, tables and buttons added by FineDots (shown only in the review
 *          detail view, under "Added by FineDots", never inside the customer's quote)
 * Plain-text reviews (saved before the editor, or copied from Google) keep their old output.
 *
 * This file lives in public_html/includes, which the root .htaccess blocks from direct access.
 */

if (defined('FDR_LOADED')) {
    return;
}
define('FDR_LOADED', true);

const FDR_TAGS = [
    'p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
    'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'a' => ['href', 'title', 'target', 'rel'],
    'img' => ['src', 'alt', 'width', 'height', 'loading'], 'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
    'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'], 'figure' => [], 'figcaption' => [], 'span' => [], 'div' => [],
    'iframe' => ['src', 'width', 'height', 'title', 'allowfullscreen', 'loading'],
    'hr' => [], 's' => [], 'del' => [], 'sub' => [], 'sup' => [], 'caption' => [],
];
const FDR_DROP = ['script', 'style', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'link', 'meta', 'base', 'svg', 'math', 'template', 'noscript', 'frame', 'frameset', 'applet'];
const FDR_ALIGN_TAGS = ['p', 'h2', 'h3', 'h4', 'div', 'td', 'th', 'li', 'blockquote', 'figcaption'];
const FDR_INDENT_TAGS = ['p', 'h2', 'h3', 'h4', 'blockquote', 'div'];
const FDR_CLASSES = [
    'a' => ['fd-cta'],
    'p' => ['fd-cta-wrap'],
    'figure' => ['fd-figure', 'fd-align-left', 'fd-align-right', 'fd-align-center', 'fd-align-full'],
    'div' => ['fd-embed'],
    'table' => ['fd-table'],
];

/** Site path (/x), http(s) URL, or (for links) mailto: / tel:. Anything else becomes ''. */
function fdr_clean_url(string $s, bool $link): string
{
    $s = trim(preg_replace('/[\x00-\x20\x7F]+/', ' ', $s) ?? '');
    if ($s === '') {
        return '';
    }
    if (str_starts_with($s, '/') && !str_starts_with($s, '//') && !preg_match('/[\s<>"\\\\]/', $s)) {
        return $s;
    }
    if (preg_match('#^https?://[^\s<>"]+$#i', $s)) {
        return $s;
    }
    if ($link && preg_match('#^(mailto:|tel:)[^\s<>"]+$#i', $s)) {
        return $s;
    }
    return '';
}

function fdr_style(string $tag, string $style): string
{
    if ($style === '') {
        return '';
    }
    $keep = [];
    if (in_array($tag, FDR_ALIGN_TAGS, true) && preg_match('/(?:^|;)\s*text-align\s*:\s*(left|center|right|justify)\b/i', $style, $m)) {
        $keep[] = 'text-align:' . strtolower($m[1]);
    }
    if (in_array($tag, FDR_INDENT_TAGS, true) && preg_match('/(?:^|;)\s*margin-left\s*:\s*(\d{1,2})em\b/i', $style, $m) && (int) $m[1] > 0) {
        $keep[] = 'margin-left:' . min(16, (int) $m[1]) . 'em';
    }
    $col = '(#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))';
    if (in_array($tag, ['span', 'strong', 'b', 'em', 'i', 'u'], true) && preg_match('/(?:^|;)\s*color\s*:\s*' . $col . '\s*(?:;|$)/i', $style, $m)) {
        $keep[] = 'color:' . strtolower(preg_replace('/\s+/', '', $m[1]));
    }
    if (in_array($tag, ['span', 'strong', 'b', 'em', 'i', 'u', 's'], true) && preg_match('/(?:^|;)\s*background-color\s*:\s*' . $col . '\s*(?:;|$)/i', $style, $m)) {
        $keep[] = 'background-color:' . strtolower(preg_replace('/\s+/', '', $m[1]));
    }
    if (in_array($tag, ['figure', 'img'], true) && preg_match('/(?:^|;)\s*width\s*:\s*(\d{1,3})%/i', $style, $m)) {
        $keep[] = 'width:' . max(10, min(100, (int) $m[1])) . '%';
    }
    return implode(';', $keep);
}

function fdr_sanitize_node(DOMNode $node): void
{
    foreach (iterator_to_array($node->childNodes) as $child) {
        if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction || $child instanceof DOMCdataSection) {
            $node->removeChild($child);
            continue;
        }
        if (!$child instanceof DOMElement) {
            continue;
        }
        $tag = strtolower($child->tagName);
        if (in_array($tag, FDR_DROP, true)) {
            $node->removeChild($child);
            continue;
        }
        if (!array_key_exists($tag, FDR_TAGS)) {
            fdr_sanitize_node($child);
            while ($child->firstChild) {
                $node->insertBefore($child->firstChild, $child);
            }
            $node->removeChild($child);
            continue;
        }
        $style = fdr_style($tag, $child->getAttribute('style'));
        $classes = array_values(array_intersect(preg_split('/\s+/', trim($child->getAttribute('class'))) ?: [], FDR_CLASSES[$tag] ?? []));
        foreach (iterator_to_array($child->attributes) as $attr) {
            if (!in_array(strtolower($attr->name), FDR_TAGS[$tag], true)) {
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
            $href = fdr_clean_url($child->getAttribute('href'), true);
            if ($href === '') {
                $child->removeAttribute('href');
            } else {
                $child->setAttribute('href', $href);
            }
            if ($child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            } else {
                $child->removeAttribute('target');
                $child->removeAttribute('rel');
            }
        }
        if ($tag === 'img') {
            $src = fdr_clean_url($child->getAttribute('src'), false);
            if ($src === '') {
                $node->removeChild($child);
                continue;
            }
            $child->setAttribute('src', $src);
            $child->setAttribute('loading', 'lazy');
            $child->setAttribute('decoding', 'async');
        }
        if ($tag === 'iframe') {
            if (!preg_match('#^https://(www\.)?(youtube\.com/embed/|youtube-nocookie\.com/embed/|player\.vimeo\.com/video/)[A-Za-z0-9_\-?=&]+$#', $child->getAttribute('src'))) {
                $node->removeChild($child);
                continue;
            }
            $child->setAttribute('loading', 'lazy');
            if ($child->getAttribute('title') === '') {
                $child->setAttribute('title', 'Video');
            }
        }
        fdr_sanitize_node($child);
    }
}

/** Parse review HTML into a DOM root, sanitised. */
function fdr_dom(string $html): ?array
{
    if (!class_exists('DOMDocument')) {
        return null;
    }
    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"?><div id="__fdr">' . mb_substr($html, 0, 500000) . '</div>', LIBXML_NONET | LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $root = $doc->getElementById('__fdr');
    if (!$root) {
        return null;
    }
    $root->removeAttribute('id');
    fdr_sanitize_node($root);
    return [$doc, $root];
}

function fdr_inner(DOMDocument $doc, DOMNode $node): string
{
    $out = '';
    foreach (iterator_to_array($node->childNodes) as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

/** True for a block FineDots added (image, video, table, button), not customer wording. */
function fdr_is_extra(DOMNode $n): bool
{
    if (!$n instanceof DOMElement) {
        return false;
    }
    $tag = strtolower($n->tagName);
    $cls = ' ' . $n->getAttribute('class') . ' ';
    return in_array($tag, ['figure', 'table', 'img', 'iframe'], true)
        || ($tag === 'div' && str_contains($cls, ' fd-embed '))
        || ($tag === 'p' && str_contains($cls, ' fd-cta-wrap '));
}

/**
 * A review's display parts. Plain-text reviews: ['rich' => false, 'text' => string].
 * Editor reviews: ['rich' => true, 'quote' => html, 'extra' => html, 'plain' => text,
 * 'long' => bool (the card should offer the full review)].
 */
function fdr_review(array $d): array
{
    $text = (string) ($d['text'] ?? '');
    if (($d['text_format'] ?? '') !== 'html') {
        return ['rich' => false, 'text' => $text];
    }
    $parsed = fdr_dom($text);
    if ($parsed === null) {
        // No DOM extension: show the wording only, as text.
        $plain = trim(html_entity_decode(strip_tags(preg_replace('#<(br|/p|/li|/h[2-4])\b[^>]*>#i', ' $0', $text) ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        return ['rich' => false, 'text' => preg_replace('/\s+/u', ' ', $plain) ?? $plain];
    }
    [$doc, $root] = $parsed;
    $extra = $doc->createElement('div');
    foreach (iterator_to_array($root->childNodes) as $child) {
        if (fdr_is_extra($child)) {
            $extra->appendChild($child);
            continue;
        }
        if ($child instanceof DOMElement) {
            // Images, videos, tables and buttons inside a paragraph or list move out of the quote too.
            $xp = new DOMXPath($doc);
            foreach (iterator_to_array($xp->query('.//figure|.//img|.//iframe|.//table|.//div[contains(concat(" ", @class, " "), " fd-embed ")]|.//a[contains(concat(" ", @class, " "), " fd-cta ")]', $child)) as $m) {
                // Skip matches already moved with an outer match (an image inside a figure).
                $up = $m->parentNode;
                while ($up !== null && !$up->isSameNode($child)) {
                    $up = $up->parentNode;
                }
                if ($up === null) {
                    continue;
                }
                $tag = strtolower($m->nodeName);
                if ($tag === 'a') {
                    $wrap = $doc->createElement('p');
                    $wrap->setAttribute('class', 'fd-cta-wrap');
                    $wrap->appendChild($m);
                    $extra->appendChild($wrap);
                } else {
                    $extra->appendChild($m);
                }
            }
            if (trim($child->textContent) === '' && !in_array(strtolower($child->tagName), ['hr', 'br'], true)) {
                $root->removeChild($child);
            }
        }
    }
    // Trim empty paragraphs and dividers left at the edges of the quote.
    foreach ([true, false] as $front) {
        while (($n = $front ? $root->firstChild : $root->lastChild) !== null
            && (($n instanceof DOMText && trim($n->textContent) === '') || ($n instanceof DOMElement && in_array(strtolower($n->tagName), ['hr', 'br'], true)))) {
            $root->removeChild($n);
        }
    }
    $quote = fdr_inner($doc, $root);
    $extraHtml = fdr_inner($doc, $extra);
    $plain = trim(preg_replace('/\s+/u', ' ', $root->textContent) ?? '');
    $structured = (new DOMXPath($doc))->query('.//ul|.//ol|.//blockquote|.//h2|.//h3|.//h4', $root)->length > 0;
    $blocks = 0;
    foreach ($root->childNodes as $c) {
        $blocks += $c instanceof DOMElement ? 1 : 0;
    }
    return [
        'rich' => true,
        'quote' => $quote,
        'extra' => $extraHtml,
        'plain' => $plain,
        'long' => $extraHtml !== '' || mb_strlen($plain) > 220 || $structured || $blocks > 2,
    ];
}

/** Styles and script for formatted reviews and the review detail view. Printed once. */
function fdr_assets(): string
{
    static $done = false;
    if ($done) {
        return '';
    }
    $done = true;
    return <<<'HTML'
<style>
/* Formatted reviews (WMS rich-text editor). The card keeps its size, colours and fonts. */
.fd-review-rich { overflow-wrap: anywhere; }
.fd-review-rich > * { margin: 0 0 .6em; }
.fd-review-rich > *:last-child { margin-bottom: 0; }
.fd-review-rich > :first-child::before { content: "\201C"; }
.fd-review-rich > :last-child::after { content: "\201D"; }
.fd-review-rich > ul:first-child::before, .fd-review-rich > ol:first-child::before,
.fd-review-rich > ul:last-child::after, .fd-review-rich > ol:last-child::after { content: none; }
.fd-review-rich h2, .fd-review-rich h3, .fd-review-rich h4 { font-weight: 800; line-height: 1.3; color: #111111; }
.fd-review-rich h2 { font-size: 1.2em; } .fd-review-rich h3 { font-size: 1.1em; } .fd-review-rich h4 { font-size: 1em; }
.fd-review-rich strong, .fd-review-rich b { font-weight: 800; }
.fd-review-rich em, .fd-review-rich i { font-style: italic; }
.fd-review-rich u { text-decoration: underline; }
.fd-review-rich s, .fd-review-rich del { text-decoration: line-through; opacity: .8; }
.fd-review-rich span[style*="background"] { padding: 0 .12em; border-radius: .2em; -webkit-box-decoration-break: clone; box-decoration-break: clone; }
.fd-review-rich ul { list-style: disc; padding-left: 1.25em; }
.fd-review-rich ol { list-style: decimal; padding-left: 1.4em; }
.fd-review-rich li { margin: .15em 0; }
.fd-review-rich li > ul, .fd-review-rich li > ol { margin: .2em 0; }
.fd-review-rich blockquote { border-left: 3px solid #be0509; padding-left: .8em; color: #3b3b42; }
.fd-review-rich hr { border: 0; border-top: 1px solid rgba(194,194,194,.6); margin: .9em 0; }
.fd-review-rich a { color: #be0509; text-decoration: underline; text-underline-offset: 2px; }
.fd-review-rich sub, .fd-review-rich sup { font-size: .7em; }
/* Stays visible at the bottom of the card's text area, however long the review is. */
.fd-review-more { position: sticky; bottom: -1rem; z-index: 1; display: flex; width: 100%; align-items: center; gap: .35rem; margin-top: .25rem; padding: .9rem 0 .15rem; border: 0; background: linear-gradient(to bottom, rgba(255,255,255,0), #ffffff 45%); text-align: left; color: #be0509; font-weight: 800; font-size: .7rem; letter-spacing: .14em; text-transform: uppercase; cursor: pointer; }
.fd-review-more:hover { text-decoration: underline; text-underline-offset: 3px; }
.fd-review-more:focus-visible { outline: 2px solid #be0509; outline-offset: 3px; border-radius: 4px; }
.fd-review-more .fd-review-more-note { color: #7a7b84; font-weight: 700; letter-spacing: .08em; }

/* Review detail view */
.fd-review-dialog { margin: auto; width: min(680px, calc(100vw - 2rem)); max-height: calc(100dvh - 2rem); padding: 0; border: 0; border-radius: 1.5rem; background: #ffffff; color: #111111; box-shadow: 0 30px 80px rgba(0,0,0,.25); overflow: hidden; }
.fd-review-dialog::backdrop { background: rgba(17,17,17,.55); backdrop-filter: blur(3px); }
.fd-review-dialog[open] { display: flex; flex-direction: column; }
.fd-review-dialog-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.1rem 1.5rem; border-bottom: 1px solid rgba(194,194,194,.45); }
.fd-review-dialog-close { width: 40px; height: 40px; flex: none; border: 1px solid rgba(194,194,194,.5); border-radius: 999px; background: #fff; color: #111; font-size: 1.15rem; cursor: pointer; display: grid; place-items: center; }
.fd-review-dialog-close:hover, .fd-review-dialog-close:focus-visible { background: #be0509; border-color: #be0509; color: #fff; outline: none; }
.fd-review-dialog-body { overflow-y: auto; padding: 1.5rem; -webkit-overflow-scrolling: touch; overscroll-behavior: contain; }
.fd-review-label { font-size: .65rem; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: #7a7b84; margin: 0 0 .6rem; }
.fd-review-dialog .fd-review-rich { font-size: 1.0625rem; line-height: 1.7; }
.fd-review-person { display: flex; align-items: center; gap: .9rem; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid rgba(194,194,194,.4); }
.fd-review-extra { margin-top: 1.5rem; padding: 1rem; border-radius: 1rem; background: #f7f7f8; border: 1px dashed rgba(122,123,132,.45); }
.fd-review-extra-note { font-size: .8rem; color: #7a7b84; margin: -.25rem 0 .9rem; line-height: 1.5; }
.fd-review-extra > div > * { margin: 0 0 1rem; max-width: 100%; }
.fd-review-extra > div > *:last-child { margin-bottom: 0; }
.fd-review-extra figure { margin-left: auto; margin-right: auto; }
.fd-review-extra figure[style] { max-width: 100%; }
.fd-review-extra img { display: block; max-width: 100%; height: auto; border-radius: .75rem; }
.fd-review-extra figcaption { font-size: .8rem; color: #7a7b84; text-align: center; margin-top: .4rem; }
.fd-review-extra .fd-embed { position: relative; aspect-ratio: 16 / 9; border-radius: .9rem; overflow: hidden; background: #111; }
.fd-review-extra .fd-embed iframe, .fd-review-extra iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
.fd-review-extra > div > iframe { position: static; aspect-ratio: 16 / 9; height: auto; }
.fd-review-extra table { display: block; overflow-x: auto; max-width: 100%; border-collapse: collapse; font-size: .9rem; }
.fd-review-extra th, .fd-review-extra td { border: 1px solid rgba(194,194,194,.6); padding: .5rem .75rem; text-align: left; vertical-align: top; }
.fd-review-extra th { background: #fff; font-weight: 800; }
.fd-review-extra a.fd-cta { display: inline-flex; background: #be0509; color: #fff; text-decoration: none; font-weight: 800; font-size: .75rem; letter-spacing: .12em; text-transform: uppercase; padding: .85rem 1.6rem; border-radius: 999px; }
@media (max-width: 640px) {
  .fd-review-dialog { width: 100vw; max-width: 100vw; max-height: 92dvh; margin: auto 0 0; border-radius: 1.25rem 1.25rem 0 0; }
  .fd-review-dialog-body { padding: 1.15rem; }
}
</style>
<script>
/* Review detail view: "Read full review" opens the review in a dialog. While it is open the
   carousel's automatic float holds (fd-review-hold), and resumes on close as before. */
(function () {
  function init() {
    var dlg = document.getElementById('fd-review-dialog');
    if (!dlg || typeof dlg.showModal !== 'function') return;
    var body = dlg.querySelector('[data-fd-review-body]');
    var carousel = document.getElementById('reviews-carousel');
    var opener = null, downX = 0, downY = 0;
    function hold(on) { if (carousel) carousel.dispatchEvent(new CustomEvent('fd-review-hold', { detail: on })); }
    document.addEventListener('pointerdown', function (e) {
      if (e.target.closest && e.target.closest('[data-fd-review-open]')) { downX = e.clientX; downY = e.clientY; }
    }, true);
    document.addEventListener('click', function (e) {
      var btn = e.target.closest && e.target.closest('[data-fd-review-open]');
      if (!btn) return;
      // A swipe that ends on the button is a swipe, not a tap.
      if (e.pointerType !== 'mouse' && e.detail && (Math.abs(e.clientX - downX) > 10 || Math.abs(e.clientY - downY) > 10)) return;
      var tpl = document.getElementById('fd-review-tpl-' + btn.getAttribute('data-fd-review-open'));
      if (!tpl) return;
      e.preventDefault();
      body.replaceChildren(tpl.content.cloneNode(true));
      body.scrollTop = 0;
      opener = btn.closest('[aria-hidden="true"]') ? null : btn;
      hold(true);
      dlg.showModal();
    });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    dlg.addEventListener('close', function () {
      body.replaceChildren(); // stops any playing video
      hold(false);
      if (opener) { try { opener.focus({ preventScroll: true }); } catch (_) { opener.focus(); } }
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
</script>
HTML;
}
