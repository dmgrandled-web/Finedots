<?php
/**
 * Minifies the management portal stylesheet.
 * Usage (from the repository root):  php tools/build-cms-assets.php
 */
$src = __DIR__ . '/../public_html/website-manager/assets/css/cms.css';
$out = __DIR__ . '/../public_html/website-manager/assets/css/cms.min.css';
$css = file_get_contents($src);
$css = preg_replace('!/\*.*?\*/!s', '', $css);
$css = preg_replace('/\s+/', ' ', $css);
$css = preg_replace('/\s*([{};,>])\s*/', '$1', $css);
$css = preg_replace('/:\s+/', ':', $css);
$css = str_replace(';}', '}', $css);
file_put_contents($out, trim($css) . "\n");
printf("cms.min.css: %d → %d bytes\n", filesize($src), filesize($out));
