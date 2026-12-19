<?php
/**
 * "Share this post" row shown under every blog article: X, LinkedIn, Instagram and WhatsApp.
 *
 * Used by blogs/post.php (every CMS and Zoho-feed article), the two hand-written articles in blogs/,
 * and includes/cms-templates/blog.php. Set before including:
 *   $blogShareTitle   the article's published title (plain text, not escaped)
 *   $blogSharePath    the article's public site path, e.g. /blogs/my-article
 *   $blogShareCanonical  optional absolute canonical URL set in the CMS
 *   $blogSharePreview true on a WMS draft preview: the buttons are shown but sharing is switched off
 *
 * The shared address is always built on https://www.finedots.in, never on the host the page was
 * requested from, so localhost, staging, WMS and ?cms_preview= addresses are never shared.
 * No SDKs, API keys or tracking: plain share links plus the browser's Web Share API.
 */
require_once __DIR__ . '/blog-native.php';

if (!function_exists('fd_share_public_url')) {
    /** Absolute public URL for a site path; a CMS canonical is used only if it is on finedots.in. */
    function fd_share_public_url(string $path, string $canonical = ''): string
    {
        $canonical = trim($canonical);
        if ($canonical !== '' && preg_match('~^https://(www\.)?finedots\.in/(?!wms(/|$))[^\s?#]*$~i', $canonical)) {
            return $canonical;
        }
        $query = (string) parse_url($path, PHP_URL_QUERY);
        $path = '/' . ltrim((string) parse_url($path, PHP_URL_PATH), '/');
        return FDB_SITE . $path . (str_starts_with($query, 'slug=') ? '?' . $query : '');
    }
}

$fdShareTitle = trim(preg_replace('/\s+/u', ' ', html_entity_decode((string) ($blogShareTitle ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
$fdSharePathRaw = (string) ($blogSharePath ?? '/blogs');
if (preg_match('/[?&]slug=([^&#]+)/', $fdSharePathRaw, $m)) {
    $fdSharePathRaw = '/blogs/post?slug=' . rawurlencode(rawurldecode($m[1])); // article still served from the Zoho feed
}
$fdShareUrl = fd_share_public_url($fdSharePathRaw, (string) ($blogShareCanonical ?? ''));
$fdSharePreview = !empty($blogSharePreview);
$fdShareText = $fdShareTitle !== '' ? $fdShareTitle . ' ' . $fdShareUrl : $fdShareUrl;

$fdShareLinks = [
    'x' => 'https://x.com/intent/post?text=' . rawurlencode($fdShareTitle) . '&url=' . rawurlencode($fdShareUrl),
    'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($fdShareUrl),
    'whatsapp' => 'https://api.whatsapp.com/send?text=' . rawurlencode($fdShareText),
];
$fdShareIcons = [
    'x' => 'M14.234 10.162 22.977 0h-2.072l-7.591 8.824L7.251 0H.258l9.168 13.343L.258 24H2.33l8.016-9.318L16.749 24h6.993zm-2.837 3.299-.929-1.329L3.076 1.56h3.182l5.965 8.532.929 1.329 7.754 11.09h-3.182z',
    'linkedin' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 4.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
    'instagram' => 'M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077',
    'whatsapp' => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
];
$fdShareLabels = [
    'x' => 'Share on X (Twitter)',
    'linkedin' => 'Share on LinkedIn',
    'instagram' => 'Share on Instagram',
    'whatsapp' => 'Share on WhatsApp',
];
$fdShareSvg = static fn(string $k): string => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . $fdShareIcons[$k] . '"/></svg>';
?>
<?php if (empty($GLOBALS['__fd_share_css'])): $GLOBALS['__fd_share_css'] = true; ?>
<style>
    .fd-share { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
    .fd-share .fd-share__icons { display: flex; gap: .75rem; position: relative; }
    .fd-share .fd-share__btn { position: relative; width: 2.5rem; height: 2.5rem; flex: 0 0 2.5rem; border-radius: 9999px; border: 1px solid rgba(207, 207, 207, .6); background: #fff; color: #000; display: inline-flex; align-items: center; justify-content: center; padding: 0; cursor: pointer; text-decoration: none; font-weight: 400; transition: background-color .25s ease, color .25s ease, border-color .25s ease; -webkit-tap-highlight-color: transparent; }
    .fd-share .fd-share__btn svg { width: 18px; height: 18px; display: block; }
    .fd-share .fd-share__btn:hover, .fd-share .fd-share__btn:focus-visible { background: #be0509; border-color: #be0509; color: #fff; }
    .fd-share .fd-share__btn:focus-visible { outline: 2px solid #be0509; outline-offset: 3px; }
    .fd-share .fd-share__btn[aria-disabled="true"] { cursor: not-allowed; opacity: .45; }
    .fd-share .fd-share__btn[aria-disabled="true"]:hover { background: #fff; border-color: rgba(207, 207, 207, .6); color: #000; }
    .fd-share .fd-share__btn::after { content: attr(data-tip); position: absolute; bottom: calc(100% + 10px); left: 50%; transform: translate(-50%, 4px); background: #111; color: #fff; font-size: 11px; font-weight: 600; letter-spacing: .02em; line-height: 1; white-space: nowrap; padding: 7px 9px; border-radius: 6px; opacity: 0; pointer-events: none; transition: opacity .15s ease, transform .15s ease; z-index: 5; }
    .fd-share .fd-share__btn:last-child::after { left: auto; right: 0; transform: translate(0, 4px); }
    @media (hover: hover) { .fd-share .fd-share__btn:hover::after { opacity: 1; transform: translate(-50%, 0); } .fd-share .fd-share__btn:last-child:hover::after { transform: translate(0, 0); } }
    .fd-share .fd-share__btn:focus-visible::after { opacity: 1; transform: translate(-50%, 0); }
    .fd-share .fd-share__btn:last-child:focus-visible::after { transform: translate(0, 0); }
    .fd-share .fd-share__note { flex: 1 1 100%; margin: 0; text-align: left; font-weight: 500; font-size: 13px; line-height: 1.5; color: #333; background: #f7f7f7; border-left: 3px solid #be0509; border-radius: 6px; padding: 10px 12px; }
    .fd-share .fd-share__note[hidden] { display: none; }
    .fd-share .fd-share__note strong { color: #111; }
    @media (max-width: 359px) { .fd-share .fd-share__icons { gap: .5rem; } }
</style>
<?php endif; ?>
                        <!-- Share Component -->
                        <div class="mt-16 pt-8 border-t border-brand-light/30 reveal-up fd-share" data-share-title="<?= fdc_e($fdShareTitle) ?>" data-share-url="<?= fdc_e($fdShareUrl) ?>"<?= $fdSharePreview ? ' data-share-preview="1"' : '' ?>>
                            <span class="text-brand-dark font-bold uppercase tracking-widest text-xs">Share this post</span>
                            <div class="fd-share__icons">
<?php foreach (['x', 'linkedin', 'instagram', 'whatsapp'] as $k): ?>
<?php if ($k === 'instagram'): ?>
                                <button type="button" class="fd-share__btn" data-share="instagram" onclick="sharePost('instagram', this)" aria-label="<?= $fdShareLabels[$k] ?>" data-tip="Instagram"<?= $fdSharePreview ? ' aria-disabled="true"' : '' ?>><?= $fdShareSvg($k) ?></button>
<?php else: ?>
                                <a href="<?= fdc_e($fdSharePreview ? '#' : $fdShareLinks[$k]) ?>" target="_blank" rel="noopener noreferrer nofollow" class="fd-share__btn" data-share="<?= $k ?>" onclick="return sharePost('<?= $k ?>', this, event)" aria-label="<?= $fdShareLabels[$k] ?> (opens in a new window)" data-tip="<?= $k === 'x' ? 'X (Twitter)' : ($k === 'linkedin' ? 'LinkedIn' : 'WhatsApp') ?>"<?= $fdSharePreview ? ' aria-disabled="true"' : '' ?>><?= $fdShareSvg($k) ?></a>
<?php endif; ?>
<?php endforeach; ?>
                            </div>
                            <p class="fd-share__note" role="status" aria-live="polite" hidden></p>
                        </div>
<?php if (empty($GLOBALS['__fd_share_js'])): $GLOBALS['__fd_share_js'] = true; ?>
    <script>
        /* Blog sharing. Title and URL come from the server (published title, public finedots.in address). */
        function sharePost(platform, el, ev) {
            var box = el && el.closest ? el.closest('.fd-share') : null;
            if (!box) { return true; }
            if (ev && ev.preventDefault) { ev.preventDefault(); }
            var note = box.querySelector('.fd-share__note');
            var say = function (html) { if (note) { note.innerHTML = html; note.hidden = false; } };
            if (box.getAttribute('data-share-preview')) {
                say('Sharing is switched off in this preview. It works once the article is published.');
                return false;
            }
            var title = box.getAttribute('data-share-title') || '';
            var url = box.getAttribute('data-share-url') || '';
            var t = encodeURIComponent(title), u = encodeURIComponent(url);
            var text = title ? title + ' ' + url : url;
            var ua = navigator.userAgent || '';
            var mobile = /Android|iPhone|iPad|iPod|Mobile|IEMobile|Opera Mini/i.test(ua) || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1);
            var open = function (href, w, h) {
                var win = null;
                if (!mobile && w) {
                    var left = Math.max(0, (screen.width - w) / 2), top = Math.max(0, (screen.height - h) / 2);
                    win = window.open(href, 'fdshare', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top + ',noopener,noreferrer');
                } else {
                    win = window.open(href, '_blank', 'noopener,noreferrer');
                }
                if (win) { try { win.opener = null; } catch (e) {} }
                return false;
            };
            if (platform === 'twitter' || platform === 'x') {
                return open('https://x.com/intent/post?text=' + t + '&url=' + u, 600, 520);
            }
            if (platform === 'linkedin') {
                return open('https://www.linkedin.com/sharing/share-offsite/?url=' + u, 600, 640);
            }
            if (platform === 'whatsapp') {
                // Phone/tablet: WhatsApp app opens its chat/group picker. Desktop: WhatsApp Web picker.
                var wa = mobile ? 'https://api.whatsapp.com/send?text=' : 'https://web.whatsapp.com/send?text=';
                return open(wa + encodeURIComponent(text));
            }
            if (platform === 'instagram' || platform === 'copy') {
                var copyFallback = function () {
                    copyText(title ? title + '\n' + url : url).then(function () {
                        say('<strong>Article title and link copied.</strong> Instagram does not accept links shared from a web browser, so open the Instagram app and paste it into a Story (add a Link sticker), a Direct message or your bio.');
                    }, function () {
                        say('Copy this link to share on Instagram: <strong></strong>');
                        if (note) { note.querySelector('strong').textContent = url; }
                    });
                };
                if (platform === 'instagram' && mobile && navigator.share) {
                    // The phone's share sheet lists Instagram when the app is installed.
                    navigator.share({ title: title, text: title, url: url }).then(function () {
                        if (note) { note.hidden = true; }
                    }, function (err) {
                        if (!err || err.name !== 'AbortError') { copyFallback(); }
                    });
                } else {
                    copyFallback();
                }
                return false;
            }
            return false;
        }

        function copyText(str) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(str).catch(function () { return legacyCopy(str); });
            }
            return legacyCopy(str);
        }

        function legacyCopy(str) {
            return new Promise(function (resolve, reject) {
                var ta = document.createElement('textarea');
                ta.value = str;
                ta.setAttribute('readonly', '');
                ta.style.cssText = 'position:fixed;top:0;left:0;opacity:0;pointer-events:none';
                document.body.appendChild(ta);
                ta.select();
                var ok = false;
                try { ok = document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(ta);
                ok ? resolve() : reject();
            });
        }
    </script>
<?php endif; ?>
