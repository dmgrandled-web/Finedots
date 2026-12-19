<?php
/**
 * Self-test for rich Review content: the WMS save sanitiser (clean_rich_html) and the website's
 * second pass and quote / "Added by FineDots" split (public_html/includes/review-content.php).
 *
 *   php tools/review-content-selftest.php
 *
 * Development only. Needs no database.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('PUBLIC_SITE_URL', 'https://www.finedots.in');
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
require __DIR__ . '/../wms/includes/public-site.php';
require __DIR__ . '/../wms/includes/sanitize.php';
require __DIR__ . '/../public_html/includes/review-content.php';

$fail = 0;
$check = static function (string $name, bool $ok) use (&$fail): void {
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    $fail += $ok ? 0 : 1;
};
$both = static function (string $html): array {
    $saved = clean_rich_html($html);
    $site = fdr_review(['text' => $saved, 'text_format' => 'html']);
    $raw = fdr_review(['text' => $html, 'text_format' => 'html']); // as if the database were edited directly
    return [$saved, $site['quote'] . $site['extra'], $raw['quote'] . $raw['extra']];
};
$clean = static fn(string $out): bool => !preg_match('/<script|\son\w+\s*=|javascript:|vbscript:|data:text|<style|<object|<embed|<svg|<form|<input|<meta|<base|srcdoc|expression\(|url\(/i', $out);

// --- Formatting is kept ---
[$s, $p] = $both('<p style="text-align:center">A <strong>bold</strong> <em>italic</em> <u>under</u> <s>strike</s> <span style="color: rgb(190, 5, 9);">red</span> <span style="background-color: rgb(255, 243, 163);">marked</span></p><h3>Head</h3><ul><li>one</li></ul><ol><li>two</li></ol><blockquote>q</blockquote><hr><p style="margin-left:4em">indent</p><p style="text-align:justify">j</p>');
foreach (['<strong>bold</strong>', '<em>italic</em>', '<u>under</u>', '<s>strike</s>', 'style="color:rgb(190,5,9)"', 'style="background-color:rgb(255,243,163)"', 'style="text-align:center"', '<h3>Head</h3>', '<ul><li>one</li></ul>', '<ol><li>two</li></ol>', '<blockquote>q</blockquote>', 'margin-left:4em', 'text-align:justify'] as $needle) {
    $check('kept on save and on the website: ' . $needle, str_contains($s, $needle) && str_contains($p, $needle));
}
[$s, $p] = $both('<p><a href="https://example.com/x" target="_blank">l</a> <a href="/contact">c</a> <a href="mailto:a@b.in">m</a></p>');
$check('links kept, new-tab links get noopener', str_contains($p, 'href="https://example.com/x" target="_blank" rel="noopener noreferrer"') && str_contains($p, 'href="/contact"') && str_contains($p, 'mailto:a@b.in'));

// --- XSS and unsafe content is removed (both on save and on the website, even for raw input) ---
$attacks = [
    '<script>alert(1)</script><p>x</p>',
    '<p onclick="alert(1)">x</p>',
    '<img src=x onerror=alert(1)>',
    '<img src="javascript:alert(1)">',
    '<a href="javascript:alert(1)">x</a>',
    '<a href="JaVaScRiPt:alert(1)">x</a>',
    '<a href=" javascript:alert(1)">x</a>',
    '<a href="java&#x09;script:alert(1)">x</a>',
    '<a href="data:text/html;base64,PHNjcmlwdD4=">x</a>',
    '<a href="vbscript:msgbox(1)">x</a>',
    '<iframe src="https://evil.example/embed/x"></iframe>',
    '<iframe src="javascript:alert(1)"></iframe>',
    '<iframe srcdoc="<script>alert(1)</script>" src="https://www.youtube-nocookie.com/embed/abcdefghijk"></iframe>',
    '<svg onload=alert(1)></svg>',
    '<style>body{display:none}</style><p>x</p>',
    '<p style="background:url(javascript:alert(1))">x</p>',
    '<span style="color:expression(alert(1))">x</span>',
    '<span style="background-color:url(x)">x</span>',
    '<form action="https://evil.example"><input name=a></form>',
    '<object data="x"></object><embed src="x">',
    '<math><mi xlink:href="javascript:alert(1)">x</mi></math>',
    '<base href="https://evil.example/">',
    '<meta http-equiv="refresh" content="0;url=https://evil.example">',
    '<noscript><p title="</noscript><img src=x onerror=alert(1)>"></noscript>',
    '<p>&lt;script&gt;alert(1)&lt;/script&gt;</p>',
    '<div class="fd-embed"><iframe src="https://www.youtube-nocookie.com/embed/abcdefghijk" onload="alert(1)"></iframe></div>',
];
foreach ($attacks as $a) {
    [$s, $p, $r] = $both($a);
    $check('blocked: ' . $a, $clean($s) && $clean($p) && $clean($r));
}
[$s, $p] = $both('<p>&lt;b&gt;not bold&lt;/b&gt;</p>');
$check('escaped tags stay text, never markup', str_contains($p, '&lt;b&gt;not bold&lt;/b&gt;') && !str_contains($p, '<b>'));
[$s, $p] = $both('<a href="/\\evil.example">x</a>');
$check('"/\\host" links are not kept', !str_contains($s, 'evil') && !str_contains($p, 'evil'));

// --- Trusted video providers only ---
[$s, $p] = $both('<div class="fd-embed"><iframe src="https://www.youtube-nocookie.com/embed/abcdefghijk" width="560" height="315" title="Video" allowfullscreen></iframe></div>');
$check('YouTube embed kept', str_contains($p, 'youtube-nocookie.com/embed/abcdefghijk'));
[$s, $p] = $both('<div class="fd-embed"><iframe src="https://player.vimeo.com/video/123456789"></iframe></div>');
$check('Vimeo embed kept', str_contains($p, 'player.vimeo.com/video/123456789'));

// --- Customer wording vs material added by FineDots ---
$r = fdr_review(['text' => clean_rich_html('<p>Great <strong>service</strong>.</p><figure class="fd-figure fd-align-center"><img src="/uploads/cms/2026/12/a.webp" alt="Wall"></figure><p>Text <img src="/uploads/cms/b.webp" alt=""> after</p><div class="fd-embed"><iframe src="https://www.youtube-nocookie.com/embed/abcdefghijk"></iframe></div><table class="fd-table"><tbody><tr><td>1</td></tr></tbody></table><p class="fd-cta-wrap"><a class="fd-cta" href="/contact">Quote</a></p>'), 'text_format' => 'html']);
$check('quote keeps only the customer wording', str_contains($r['quote'], 'Great <strong>service</strong>.') && str_contains($r['quote'], 'Text') && !preg_match('/<img|<iframe|<table|fd-cta/', $r['quote']));
$check('images, video, table and button go to "Added by FineDots"', substr_count($r['extra'], '<img') === 2 && str_contains($r['extra'], '<iframe') && str_contains($r['extra'], '<table') && str_contains($r['extra'], 'fd-cta'));
$check('figure keeps its image (no double move)', (bool) preg_match('#<figure[^>]*><img[^>]*a\.webp#', $r['extra']));
$check('review with extras offers the detail view', $r['long'] === true);
$short = fdr_review(['text' => '<p>Short and <strong>sweet</strong>.</p>', 'text_format' => 'html']);
$check('short review stays compact (no detail view)', $short['rich'] && !$short['long']);

// --- Plain-text reviews keep working ---
$plain = fdr_review(['text' => 'Old review with <b>tags</b> & "quotes"']);
$check('plain-text review stays plain (escaped by the card as before)', $plain['rich'] === false && $plain['text'] === 'Old review with <b>tags</b> & "quotes"');

echo $fail ? "\n{$fail} check(s) failed\n" : "\nAll checks passed\n";
exit($fail ? 1 : 0);
