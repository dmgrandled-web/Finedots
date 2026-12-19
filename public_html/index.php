<?php require_once __DIR__ . '/includes/cms.php'; require_once __DIR__ . '/includes/review-content.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <!-- Google tag (gtag.js) -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-T6S8KZQ256');
  // gtag.js (about 150 KB) is requested once the page's own scripts have run, so on phones it no
  // longer shares the connection with them. The page view and any events are queued above and sent
  // as soon as it arrives.
  document.addEventListener('DOMContentLoaded', function () {
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=G-T6S8KZQ256';
    document.head.appendChild(s);
  });
</script>
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];(window.fdDefer=window.fdDefer||function(f){var d=0,r=function(){if(!d){d=1;f();}},g=function(){setTimeout(function(){'requestIdleCallback' in window?requestIdleCallback(r,{timeout:3000}):r();},0);};document.readyState==='complete'?g():addEventListener('load',g,{once:true});['pointerdown','keydown','touchstart','scroll'].forEach(function(t){addEventListener(t,r,{once:true,passive:true});});})(function(){t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)})}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1675621163514282');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1675621163514282&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="FineDots Visual Technology Pvt Ltd is India's premier manufacturer and integrator of high-definition Indoor, Outdoor, and 3D LED video walls.">
    <title>FineDots | Premium LED Display Architecture</title>
    
    <!-- ================= FAVICON ================= -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <!-- ================= GOOGLE FONTS ================= -->
    <link rel="preload" href="/assets/fonts/PlusJakartaSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
    <!-- The homepage's own styles are inlined (scripts/build-page-css.mjs: the same Tailwind build as
         site.min.css, limited to the classes and icons this page uses), so the first paint does not wait
         for a stylesheet request. site.min.css is prefetched for the next page. -->
    <style id="fd-page-css"><?php readfile(__DIR__ . '/assets/css/home.min.css'); ?></style>
    <link rel="prefetch" href="/assets/css/site.min.css?v=20261219" as="style">
    
    <!-- ================= TAILWIND CSS ================= -->

    
    <!-- ================= PHOSPHOR ICONS ================= -->


    <!-- ================= TAILWIND CONFIGURATION ================= -->
    

    <!-- ================= CUSTOM CSS ARCHITECTURE ================= -->
    <style>
        /* ---------------- Typography ---------------- */
        @font-face {
            font-family: 'Zoho Puvi';
            src: url('/assets/fonts/ZohoPuvi-Semibold.woff2') format('woff2');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Zoho Puvi Extrablack';
            src: url('/assets/fonts/ZohoPuvi-Extrablack.woff2') format('woff2');
            font-weight: 900;
            font-style: normal;
            font-display: swap;
        }

        .font-action {
            font-family: 'Zoho Puvi Extrablack', sans-serif !important;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Zoho Puvi', sans-serif !important;
        }

        /* ---------------- Base Styles ---------------- */
        body {
            background-color: #ffffff;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ---------------- Navigation Glassmorphism & Dropdowns ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .nav-dropdown-group { position: relative; }
        
        .nav-dropdown-menu {
            position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(10px);
            background: white; border: 1px solid rgba(0,0,0,0.05); border-radius: 1rem;
            padding: 0.5rem; min-width: 200px; box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
            opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 100;
        }

        .nav-dropdown-group:hover .nav-dropdown-menu {
            opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0);
        }

        .nav-dropdown-item {
            display: block; padding: 0.75rem 1rem; color: #111111; font-size: 12px; font-weight: 700;
            border-radius: 0.5rem; transition: all 0.2s;
        }

        .nav-dropdown-item:hover { background: #fafafa; color: #be0509; }

        /* ---------------- Hero Gradient Text ---------------- */
        .hero-gradient-text {
            background: linear-gradient(90deg, #be0509 0%, #7b7a84 33%, #111111 66%, #be0509 100%);
            background-size: 300% auto; color: transparent; -webkit-background-clip: text;
            background-clip: text; animation: gradientMove 8s linear infinite;
        }
        @keyframes gradientMove { 0% { background-position: 0% center; } 100% { background-position: -300% center; } }

        /* ---------------- 1. City hero: six interactive LED displays ----------------
           The scene is drawn in a fixed 1663 x 873 "design" space (the approved reference without
           its navigation band). It is split into two halves at x = 900 (left: billboard, curved
           display, 3D wall; right: indoor wall, truck, vertical signage). On wide screens the
           halves sit side by side and look like one picture; on portrait screens (tablets, phones)
           they are stacked as two rows so all six displays stay large enough to tap. The small
           script after the markup scales both halves (and the heading) before the first paint. */
        #hero {
            position: relative;
            overflow: hidden;
            height: 100vh;
            height: 100dvh;
            min-height: 520px;
            isolation: isolate;
        }
        #particle-canvas {
            z-index: 2;
            -webkit-mask-image: linear-gradient(to bottom, #000 0%, #000 38%, transparent 58%);
            mask-image: linear-gradient(to bottom, #000 0%, #000 38%, transparent 58%);
        }
        #hero-title {
            position: absolute;
            z-index: 4;
            left: var(--city-title-x, 63%);
            top: var(--city-title-y, 16%);
            margin: 0;
            padding-bottom: .06em;
            font-size: var(--city-title-size, 7vw);
            line-height: .96;
            letter-spacing: -.05em;
            white-space: nowrap;
            pointer-events: none;
        }
        .city-row { position: absolute; left: 0; top: 0; }
        .city-bg, .city-fg {
            position: absolute;
            left: 0;
            top: 0;
            height: 873px;
            transform-origin: 0 0;
        }
        .city-l .city-bg, .city-l .city-fg { width: 901px; }
        .city-r .city-bg, .city-r .city-fg { width: 764px; }
        .city-bg { z-index: 1; pointer-events: none; }
        .city-fg { z-index: 3; pointer-events: none; }
        .city-bg img { display: block; width: 100%; height: 100%; }
        #hero[data-fade="1"] .city-l .city-bg { -webkit-mask-image: linear-gradient(90deg, transparent, #000 90px); mask-image: linear-gradient(90deg, transparent, #000 90px); }
        #hero[data-fade="1"] .city-r .city-bg { -webkit-mask-image: linear-gradient(270deg, transparent, #000 90px); mask-image: linear-gradient(270deg, transparent, #000 90px); }
        /* Portrait (tablet / phone) composition */
        #hero[data-mode="stack"] {
            height: auto;
            min-height: 0;
            padding-top: 6.25rem;
        }
        #hero[data-mode="stack"] #hero-title {
            position: relative;
            left: auto;
            top: auto;
            display: block;
            width: max-content;
            margin: 0 auto;
            font-size: clamp(2.75rem, 12vw, 5.5rem);
            text-align: center;
        }
        #hero[data-mode="stack"] .city-row { overflow: hidden; }
        #hero[data-mode="stack"] .city-r .city-bg img { height: 643px; margin-top: 230px; }
        #hero[data-mode="stack"] .city-l::before,
        #hero[data-mode="stack"] .city-r::before {
            content: "";
            position: absolute;
            z-index: 2;
            left: 0;
            right: 0;
            top: 0;
            height: 10%;
            background: linear-gradient(to top, rgba(255, 255, 255, 0), #fff);
            pointer-events: none;
        }
        #hero[data-mode="stack"] .city-l::after {
            content: "";
            position: absolute;
            z-index: 2;
            left: 0;
            right: 0;
            bottom: 0;
            height: 14%;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0), #fff);
            pointer-events: none;
        }

        /* One LED screen: an <a> mapped onto the screen's surface with matrix3d (computed from the
           four corners of the screen in the reference), so hover and tap only react on the screen. */
        .scr {
            position: absolute;
            left: 0;
            top: 0;
            display: block;
            overflow: hidden;
            transform-origin: 0 0;
            background: #f4f4f5;
            color: #111;
            pointer-events: auto;
            outline: none;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: filter .45s ease;
        }
        .scr::after {
            content: "";
            position: absolute;
            z-index: 6;
            inset: 0;
            border: 5px solid #be0509;
            border-radius: inherit;
            opacity: 0;
            pointer-events: none;
            transition: opacity .45s ease;
        }
        .scr.is-active { filter: drop-shadow(0 0 8px rgba(190, 5, 9, .8)) drop-shadow(0 0 22px rgba(190, 5, 9, .38)); }
        .scr.is-active::after { opacity: 1; }
        .scr-layer {
            position: absolute;
            inset: 0;
            transition: opacity .45s ease, transform .45s ease;
        }
        .scr-default { background: linear-gradient(135deg, #ffffff 0%, #f6f6f7 55%, #ececee 100%); }
        .scr-active { opacity: 0; transform: scale(1.05); background: #14121f; }
        .scr.is-active .scr-default { opacity: 0; }
        .scr.is-active .scr-active { opacity: 1; transform: none; }
        .scr-skyline {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 78%;
            height: 72%;
            opacity: .9;
            background: url("/assets/images/hero-city/screen-skyline.webp") no-repeat right bottom / contain;
            mix-blend-mode: multiply;
        }
        .scr-halftone {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, #be0509 0 1.5px, transparent 2px);
            background-size: 9px 9px;
            -webkit-mask-image: linear-gradient(160deg, transparent 0%, transparent 62%, rgba(0, 0, 0, .25) 70%, #000 80%, rgba(0, 0, 0, .5) 88%, transparent 96%);
            mask-image: linear-gradient(160deg, transparent 0%, transparent 62%, rgba(0, 0, 0, .25) 70%, #000 80%, rgba(0, 0, 0, .5) 88%, transparent 96%);
            opacity: .85;
        }
        .scr-label {
            position: absolute;
            left: 9%;
            top: 17%;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
        }
        .scr-icon { font-size: 52px; line-height: 1; color: #111; }
        svg.scr-icon { width: 54px; height: 54px; }
        .scr-title {
            display: block;
            font-family: 'Zoho Puvi', sans-serif;
            font-size: 50px;
            font-weight: 600;
            line-height: 1.04;
            letter-spacing: -.02em;
        }
        .scr-default .scr-title { padding-left: 20px; border-left: 6px solid #be0509; color: #111; }
        .scr-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .scr-video { display: block; background: #2a0d12; }
        /* Outdoor billboard: the overlay covers the whole frame, so it brings its own bezel */
        .scr--outdoor { border: 10px solid #3a3a40; }
        .scr--outdoor::after { inset: -1px; }
        /* Curved Display: convex LED wall wrapped round the cylinder; the curve is baked into the artwork and the video, clipped to the curved edges */
        .scr--curved { overflow: visible; background: transparent; }
        .scr--curved::after { display: none; }
        .scr--curved .scr-clip { position: absolute; inset: 0; clip-path: var(--scr-clip); background: #f4f4f5; }
        .scr--curved .scr-active { transform: none; }
        .scr--curved .scr-img { width: 100%; height: 100%; object-fit: fill; }
        .scr-curve { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; }
        .scr-curve .scr-bezel { fill: none; stroke: #1d1d21; stroke-width: 2.2; stroke-linejoin: round; }
        .scr-curve .scr-ring { fill: none; stroke: #e0141c; stroke-width: 3.4; stroke-linecap: round; opacity: 0; transition: opacity .45s ease; filter: drop-shadow(0 0 3px rgba(235, 20, 30, .85)); }
        .scr--curved.is-active .scr-ring { opacity: 1; }
        /* Vertical signage: portrait layout, rounded corners */
        .scr--creative { border-radius: 16px; }
        .scr--creative .scr-label { left: 12%; top: 13%; }
        .scr--creative .scr-title { font-size: 46px; }
        .scr--creative .scr-skyline { width: 100%; height: 48%; }
        .scr--creative .scr-halftone { -webkit-mask-image: linear-gradient(165deg, transparent 0%, transparent 72%, #000 84%, transparent 96%); mask-image: linear-gradient(165deg, transparent 0%, transparent 72%, #000 84%, transparent 96%); }
        /* Truck: the same white default design as the other screens, sized for its wider panel */
        .scr--vehicle .scr-label { top: 15%; gap: 14px; }
        .scr--vehicle .scr-title { font-size: 40px; }
        /* Digital Out-of-Home billboard and Indoor Video Wall: compact single-line titles (about 28% smaller), smaller icon and accent line */
        .scr--outdoor .scr-label, .scr--3d .scr-label { gap: 13px; }
        .scr--outdoor svg.scr-icon, .scr--3d svg.scr-icon { width: 39px; height: 39px; }
        .scr--outdoor .scr-title, .scr--3d .scr-title { font-size: 36px; white-space: nowrap; }
        .scr--outdoor .scr-default .scr-title, .scr--3d .scr-default .scr-title { padding-left: 14px; border-left-width: 5px; }
        @media (prefers-reduced-motion: reduce) {
            .scr, .scr::after, .scr-layer, .scr-curve .scr-ring { transition-duration: .01s; }
            .scr-active { transform: none; }
        }
        /* Phones only: a small glowing play button on each LED display shows that it can be tapped.
           .scr-pa is an invisible point on the display's surface; the layout script places the
           matching .scr-play over it and sets #hero[data-plays] only on phones (portrait, < 768px).
           The button lets taps through to the display underneath, and only its own glow animates
           (opacity + transform on a pseudo-element, so it stays on the compositor). */
        .scr-pa { position: absolute; width: 0; height: 0; pointer-events: none; }
        .scr-play { display: none; }
        #hero[data-plays] .scr-play {
            --pb: 24px;
            position: absolute;
            z-index: 4;
            display: block;
            width: var(--pb);
            height: var(--pb);
            margin: calc(var(--pb) / -2) 0 0 calc(var(--pb) / -2);
            border-radius: 50%;
            background: #be0509;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, .7), 0 1px 3px rgba(0, 0, 0, .28);
            pointer-events: none;
            transition: opacity .3s ease;
        }
        #hero[data-plays] .scr-play--outdoor, #hero[data-plays] .scr-play--indoor { --pb: 26px; }
        #hero[data-plays] .scr-play--curved, #hero[data-plays] .scr-play--creative { --pb: 24px; }
        #hero[data-plays] .scr-play--3d { --pb: 24px; }
        #hero[data-plays] .scr-play--vehicle { --pb: 20px; }
        .scr-play::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            box-shadow: 0 0 5px 1px rgba(190, 5, 9, .95), 0 0 12px 4px rgba(190, 5, 9, .5);
            opacity: .2;
            animation: scrPlayGlow 1.6s ease-in-out infinite;
        }
        .scr-play::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 50%;
            width: 0;
            height: 0;
            margin: calc(var(--pb) * -.19) 0 0 calc(var(--pb) * -.12);
            border-style: solid;
            border-width: calc(var(--pb) * .19) 0 calc(var(--pb) * .19) calc(var(--pb) * .31);
            border-color: transparent transparent transparent #fff;
        }
        #hero[data-plays] .scr-play.is-hidden { opacity: 0; transition: none; }
        @keyframes scrPlayGlow { 0%, 100% { opacity: .2; transform: scale(1); } 50% { opacity: 1; transform: scale(1.06); } }
        @media (prefers-reduced-motion: reduce) {
            .scr-play::before { animation: none; opacity: .6; }
            #hero[data-plays] .scr-play { transition: none; }
        }

        /* ---------------- 2. LED pixel grid + quote CTA (moved below the city hero) ---------------- */
        #led-showcase {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: clamp(40px, 6vh, 72px);
            min-height: 100vh;
            min-height: 100dvh;
            padding: 6.5rem clamp(1.25rem, 4vw, 4rem) 4rem;
        }
        #hero-right {
            width: 100%;
            max-width: 1100px;
            height: clamp(340px, 52vh, 560px);
            border-radius: 2rem;
        }
        #dots-grid {
            width: min(clamp(280px, 34vw, 520px), 52vh);
            height: auto;
            aspect-ratio: 1;
        }
        #hero-quote-cta {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            text-align: center;
        }
        #hero-quote-cta h2 {
            max-width: 100%;
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2.75rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -.025em;
            margin-bottom: 1.6rem;
        }
        #hero-quote-cta h2 span {
            font-size: 1.04em;
            font-weight: 900;
        }
        .hero-quote-accent {
            width: clamp(4.5rem, 8vw, 6rem);
            height: 3px;
            margin: 0 0 1rem;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, rgba(190, 5, 9, .38) 18%, #be0509 50%, rgba(190, 5, 9, .38) 82%, transparent);
            box-shadow: 0 0 14px rgba(190, 5, 9, .2);
        }
        .hero-quote-button {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 286px;
            height: 62px;
            padding: 0 1.5rem;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: .08em;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        /* Glow: the same two shadows as before (rest and peak of the 2.6 s pulse) on two layers
           behind the button whose opacity alternates, so the pulse runs on the compositor instead
           of repainting the box-shadow on every frame. */
        .hero-quote-glow-wrap {
            position: relative;
            display: inline-flex;
            max-width: 100%;
            border-radius: 9999px;
            transition: transform .2s ease;
        }
        .hero-quote-glow-wrap:hover { transform: translateY(-2px); }
        .hero-quote-glow {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            will-change: opacity;
        }
        .hero-quote-glow--rest {
            box-shadow: 0 8px 24px rgba(190, 5, 9, .36), 0 0 22px rgba(190, 5, 9, .3), 0 0 42px rgba(190, 5, 9, .14);
            animation: heroQuoteGlowRest 2.6s ease-in-out infinite;
        }
        .hero-quote-glow--peak {
            box-shadow: 0 10px 28px rgba(190, 5, 9, .42), 0 0 30px rgba(190, 5, 9, .4), 0 0 54px rgba(190, 5, 9, .2);
            opacity: 0;
            animation: heroQuoteGlowPeak 2.6s ease-in-out infinite;
        }
        @keyframes heroQuoteGlowRest { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
        @keyframes heroQuoteGlowPeak { 0%, 100% { opacity: 0; } 50% { opacity: 1; } }
        .hero-quote-button::before {
            position: absolute;
            z-index: 0;
            top: -50%;
            bottom: -50%;
            left: 0;
            width: 48%;
            content: "";
            pointer-events: none;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, .08) 32%, rgba(255, 255, 255, .62) 50%, rgba(255, 255, 255, .08) 68%, transparent);
            transform: translate3d(-180%, 0, 0) skewX(-20deg);
            animation: heroQuoteShine 2.6s linear infinite;
        }
        .hero-quote-button-content {
            position: relative;
            z-index: 1;
        }
        /* Hover lift now on .hero-quote-glow-wrap so the glow moves with the button. (The hover
           glow that used to be here never showed: the running glow animation overrode it.) */
        .hero-quote-button:focus-visible {
            outline: 3px solid rgba(190, 5, 9, .4);
            outline-offset: 4px;
        }
        @media (min-width: 768px) {
            #hero-quote-cta .hero-quote-button {
                width: 302px;
                height: 68px;
                font-size: 18px;
                white-space: nowrap;
            }
        }
        @keyframes heroQuoteShine {
            from { transform: translate3d(-180%, 0, 0) skewX(-20deg); }
            to { transform: translate3d(340%, 0, 0) skewX(-20deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-quote-button,
            .hero-quote-button::before,
            .hero-quote-glow {
                animation: none;
            }
            .hero-quote-glow { display: none; }
            .hero-quote-button {
                background-color: #be0509;
                box-shadow: 0 8px 24px rgba(190, 5, 9, .38), 0 0 24px rgba(190, 5, 9, .34), 0 0 44px rgba(190, 5, 9, .16);
            }
        }
        @media (max-width: 767px) {
            #led-showcase {
                min-height: 0;
                gap: 2rem;
                padding: 4rem 1.25rem 3.5rem;
            }
            #hero-right { height: clamp(280px, 68vw, 360px); }
            #dots-grid { width: clamp(240px, 68vw, 360px); }
            #hero-quote-cta { padding-top: .25rem; }
            #hero-quote-cta h2 {
                max-width: calc(100% - 5rem);
                font-size: clamp(1.5rem, 6.5vw, 2rem);
            }
            .hero-quote-accent { margin-bottom: .9rem; }
            .hero-quote-glow-wrap { width: min(286px, 100%); }
            .hero-quote-button { width: 100%; }
        }

        .outline-text { -webkit-text-stroke: 1.5px rgba(194, 194, 194, 0.4); color: transparent; }
        .outline-text-dark { -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.2); color: transparent; }

        /* ---------------- Background Textures ---------------- */
        .bg-dots { background-image: radial-gradient(#c2c2c2 1px, transparent 1px); background-size: 32px 32px; }
        .bg-dots-dark { background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 32px 32px; }

        /* ---------------- Interactive Hover Cards ---------------- */
        .hover-card-depth { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s; }
        .hover-card-depth:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(190, 5, 9, 0.2); }

        /* ---------------- Dynamic 3D Polygon Architecture ---------------- */
        .scene { width: 100%; height: 220px; perspective: 1200px; display: flex; align-items: center; justify-content: center; isolation: isolate; }
        .cube { width: 200px; height: 200px; position: relative; transform-style: preserve-3d; }
        /* Mobile swipe hint: a temporary rotateY offset on this wrapper, separate from the carousel's own rotation */
        .cube-hint { transform-style: preserve-3d; }
        .cube-face {
            position: absolute; width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; backface-visibility: hidden; border-radius: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6);
        }
        
        /* Face Styling Properties */
        .cube-face-color-1 { background: #ffffff; color: #111111;}
        .cube-face-color-2 { background: #fafafa; color: #111111;}
        .cube-face-color-3 { background: #111111; color: white; border-color: rgba(255,255,255,0.1); }
        .cube-face-color-4 { background: #be0509; color: white; border-color: #be0509; }
        .cube-face-color-5 { background: #7b7a84; color: white; border-color: transparent; }
        .cube-face-color-6 { background: #ffffff; color: #be0509; border-color: #be0509; }
        .cube-face-color-7 { background: #111111; color: #be0509; border-color: #be0509; } /* Future proof colors */
        .cube-face-color-8 { background: #be0509; color: #ffffff; border-color: #ffffff; }

        /* Product Systems independent navigation controls */
        #products {
            --product-arrow-top: 58%;
        }
        #cube-pin-container {
            position: relative;
            z-index: 10;
            isolation: isolate;
        }
        .product-carousel-row {
            position: relative;
        }
        .product-carousel-controls {
            position: absolute;
            inset: 0;
            z-index: 40;
            isolation: isolate;
            pointer-events: none;
            transform: translateZ(0);
        }
        .product-carousel-arrow {
            position: absolute;
            top: var(--product-arrow-top);
            transform: translateY(-50%);
            display: flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 9999px;
            background: rgba(17, 17, 17, 0.72);
            color: #ffffff;
            font-size: 1.375rem;
            pointer-events: auto;
            cursor: pointer;
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, color 0.25s ease;
        }
        .product-carousel-arrow:hover,
        .product-carousel-arrow:focus-visible {
            border-color: #be0509;
            background: #be0509;
            color: #ffffff;
            box-shadow: 0 0 24px rgba(190, 5, 9, 0.45);
        }
        .product-carousel-arrow:focus-visible {
            outline: 2px solid #ffffff;
            outline-offset: 3px;
        }
        .product-carousel-prev { left: clamp(0.75rem, 1.5vw, 2rem); }
        .product-carousel-next { right: clamp(0.75rem, 1.5vw, 2rem); }
        @media (min-width: 768px) and (max-width: 1399px) {
            #cube-pin-container {
                padding-left: 4.5rem;
                padding-right: 4.5rem;
            }
        }
        @media (min-width: 768px) and (max-width: 1279px) {
            .product-carousel-arrow {
                width: 48px;
                height: 48px;
                font-size: 1.25rem;
            }
            .product-carousel-prev { left: 0.75rem; }
            .product-carousel-next { right: 0.75rem; }
        }
        @media (max-width: 767px) {
            .product-carousel-controls { display: none; }
            .product-carousel-row { touch-action: pan-y; }
        }

        /* Product Systems: product-specific background, synced with the 3D carousel */
        .product-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background-color: #111111;
        }
        .product-bg-layer {
            position: absolute;
            inset: 0;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 0.7s ease-in-out;
            -webkit-mask-image: linear-gradient(to right, #000 0%, #000 34%, rgba(0, 0, 0, 0.45) 62%, rgba(0, 0, 0, 0.08) 88%, transparent 100%);
            mask-image: linear-gradient(to right, #000 0%, #000 34%, rgba(0, 0, 0, 0.45) 62%, rgba(0, 0, 0, 0.08) 88%, transparent 100%);
        }
        .product-bg-layer.is-active { opacity: 0.2; }
        .product-bg-shade {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, #111111 0%, rgba(17, 17, 17, 0) 22%, rgba(17, 17, 17, 0) 78%, #111111 100%),
                linear-gradient(to right, rgba(17, 17, 17, 0.1) 0%, rgba(17, 17, 17, 0.25) 45%, rgba(17, 17, 17, 0.7) 100%);
            background-size: 32px 32px, 100% 100%, 100% 100%;
        }
        @media (max-width: 1023px) {
            .product-bg-layer {
                -webkit-mask-image: none;
                mask-image: none;
            }
            .product-bg-layer.is-active { opacity: 0.18; }
            .product-bg-shade {
                background-image:
                    radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                    linear-gradient(to bottom, #111111 0%, rgba(17, 17, 17, 0.35) 20%, rgba(17, 17, 17, 0.2) 50%, rgba(17, 17, 17, 0.7) 68%, rgba(17, 17, 17, 0.8) 90%, #111111 100%);
                background-size: 32px 32px, 100% 100%;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .product-bg-layer { transition: none; }
        }
        
        @media (min-width: 768px) {
            .scene { height: 400px; }
            .cube { width: 350px; height: 350px; }
        }

        /* ---------------- Marquee CSS ---------------- */
        .marquee-desktop-left .marquee-content { animation: scroll-left 50s linear infinite; }
        .marquee-desktop-right .marquee-content { animation: scroll-right 50s linear infinite; }
        .marquee-desktop-left:hover .marquee-content, .marquee-desktop-right:hover .marquee-content { animation-play-state: paused; }
        .swipe-wrapper { overflow: hidden; width: 100%; }

        /* ---------------- Client Trust reviews: auto float + arrows + swipe ----------------
           Before the script starts, the reviews keep the CSS marquee above. Once it starts
           (.is-js), one JS position drives the auto float, the arrows and touch drags. */
        .reviews-carousel { position: relative; }
        .reviews-carousel.is-js .marquee-content { animation: none; will-change: transform; }
        /* pan-y on every descendant too: the review text boxes are their own (vertical) scrollers,
           and touch-action does not reach past a scroller, so a drag that starts on the text
           would otherwise be taken by the browser as a horizontal pan. */
        .reviews-carousel.is-js .swipe-wrapper, .reviews-carousel.is-js .swipe-wrapper * { touch-action: pan-y; }
        .reviews-carousel.is-dragging .swipe-wrapper { cursor: grabbing; user-select: none; -webkit-user-select: none; }
        .reviews-carousel-controls {
            position: absolute; left: 0; right: 0; top: 0; bottom: 1.5rem;
            pointer-events: none; display: none; z-index: 20;
        }
        .reviews-carousel-arrow {
            position: absolute; top: 50%; transform: translateY(-50%);
            display: flex; align-items: center; justify-content: center;
            width: 48px; height: 48px; border-radius: 9999px;
            border: 1px solid rgba(17, 17, 17, 0.14); background: #ffffff; color: #111111;
            font-size: 1.25rem; cursor: pointer; pointer-events: auto;
            box-shadow: 0 6px 18px -8px rgba(17, 17, 17, 0.25);
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, color 0.25s ease;
        }
        .reviews-carousel-arrow:hover,
        .reviews-carousel-arrow:active,
        .reviews-carousel-arrow:focus-visible {
            border-color: #be0509; background: #be0509; color: #ffffff;
            box-shadow: 0 0 24px rgba(190, 5, 9, 0.35);
        }
        .reviews-carousel-arrow:focus-visible { outline: 2px solid #be0509; outline-offset: 3px; }
        .reviews-carousel-prev { left: clamp(0.75rem, 1.5vw, 2rem); }
        .reviews-carousel-next { right: clamp(0.75rem, 1.5vw, 2rem); }
        @media (min-width: 768px) {
            .reviews-carousel.is-js .reviews-carousel-controls { display: block; }
        }
        @media (min-width: 768px) and (max-width: 1279px) {
            .reviews-carousel-arrow { width: 44px; height: 44px; font-size: 1.125rem; }
        }
        @keyframes scroll-left { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        @keyframes scroll-right { 0% { transform: translateX(-50%); } 100% { transform: translateX(0); } }

        /* Infinite Text Marquee */
        .marquee-container { display: flex; width: max-content; animation: scrollText 40s linear infinite; }
        @keyframes scrollText { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* ---------------- Utilities ---------------- */
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .animate-float { animation: float 8s ease-in-out infinite; }
        .fade-out { opacity: 0 !important; pointer-events: none !important; }
        /* Decorative CSS animations (marquees, glows, gradient title, pulses) wait where they are while
           their section is off screen and continue from the same point when it comes back. */
        .fd-offscreen, .fd-offscreen *, .fd-offscreen *::before, .fd-offscreen *::after { animation-play-state: paused !important; }
        
        /* FIXED: Responsive layout to prevent overlapping and merging on mobile */
        .pin-container-unified {
            width: 100%; position: relative;
            display: flex; flex-direction: column; 
            justify-content: center; 
            padding-top: 5rem;
            padding-bottom: 3rem;
            min-height: 100svh;
        }
        
        .pinned-title-wrapper {
            position: relative; width: 100%; z-index: 50; isolation: isolate; text-align: center;
            margin-bottom: 2rem; flex-shrink: 0;
        }

        @media (max-width: 1023px) {
            .pin-container-unified {
                min-height: auto;
                padding-top: 6rem;
                padding-bottom: 4rem;
                justify-content: flex-start;
                overflow: visible;
                gap: 2rem;
            }
        }

        @media (min-width: 1024px) {
            .pin-container-unified { overflow: hidden; }
            .pinned-title-wrapper { margin-bottom: 4rem; }
        }

        /* Who We Are cards: once the reveal-and-lock script is running, a card that is waiting is
           hidden (visibility only), so the section can let a card rise from the bottom of the screen
           instead of from the section's own bottom edge. Sideways overflow stays clipped. */
        @supports (overflow: clip) {
            #about.fd-stack-ready { overflow: visible; overflow-x: clip; }
            #about.fd-stack-ready .pin-container-unified { overflow: visible; overflow-x: clip; }
        }
        /* While a card is locked on a short screen where the floating Contact / SalesIQ buttons would
           sit on top of it, they fade out and come back as soon as the section is left. */
        body.fd-stack-hide-floats #floating-contact-container,
        body.fd-stack-hide-floats #zsiq_float {
            opacity: 0 !important; visibility: hidden !important; pointer-events: none !important;
            transition: opacity .25s ease, visibility 0s linear .25s !important;
        }
    </style>
</head>
<body class="bg-brand-surface relative">

    <!-- ================= DYNAMIC NAVIGATION ================= -->
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- MAIN CONTENT WRAPPER -->
    <main class="overflow-hidden bg-brand-bg" id="main-wrapper">
        
        <!-- ================= 1. HERO: LED CITY ================= -->
        <section id="hero" class="relative overflow-hidden bg-white bg-dots" aria-label="FineDots LED display solutions">

            <canvas id="particle-canvas" class="absolute inset-0 pointer-events-none opacity-60"></canvas>

            <h1 id="hero-title" class="font-black font-heading hero-gradient-text">Way Of<br>Excellence.</h1>

            <!-- Left half: outdoor billboard, curved display, 3D wall -->
            <div class="city-row city-l">
                <div class="city-bg">
                    <picture>
                        <source type="image/avif" srcset="/assets/images/hero-city/city-l-480.avif 480w, /assets/images/hero-city/city-l-760.avif 760w, /assets/images/hero-city/city-l-1080.avif 1080w, /assets/images/hero-city/city-l-1350.avif 1350w, /assets/images/hero-city/city-l-1800.avif 1800w" sizes="(max-aspect-ratio: 6/5) 100vw, 60vw">
                        <img src="/assets/images/hero-city/city-l-1080.webp" srcset="/assets/images/hero-city/city-l-480.webp 480w, /assets/images/hero-city/city-l-760.webp 760w, /assets/images/hero-city/city-l-1080.webp 1080w, /assets/images/hero-city/city-l-1350.webp 1350w, /assets/images/hero-city/city-l-1800.webp 1800w" sizes="(max-aspect-ratio: 6/5) 100vw, 60vw" width="901" height="873" alt="" fetchpriority="high">
                    </picture>
                </div>
                <div class="city-fg">
                    <a class="scr scr--outdoor" href="<?= fdc_href('product', 'outdoor-video-walls', '/products/outdoor-video-walls') ?>" aria-label="Digital Out-of-Home: High-brightness displays built for outdoor environments." style="width:640px;height:360px;transform:matrix3d(0.852977,0.268218,0,0.000387533,0.00371571,0.671087,0,-3.98236e-06,0,0,1,0,460,43,0,1)"><span aria-hidden="true"><span class="scr-pa" style="left:50%;top:64%"></span><span class="scr-layer scr-default"><span class="scr-skyline"></span><span class="scr-halftone"></span><span class="scr-label"><svg class="scr-icon" viewBox="0 0 256 256" fill="none" stroke="currentColor" stroke-width="20" stroke-linecap="round" stroke-linejoin="round"><rect x="20" y="76" width="216" height="104" rx="8"/><path d="M128 180v54M92 234h72M76 76V48M60 40h32M180 76V48M164 40h32"/></svg><span class="scr-title">Digital Out-of-Home</span></span></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/dooh-jewellery-poster.webp"><source data-src="/assets/images/hero-city/dooh-jewellery.webm" type="video/webm"><source data-src="/assets/images/hero-city/dooh-jewellery.mp4" type="video/mp4"></video></span></span></a>
                    <a class="scr scr--curved" href="<?= fdc_href('product', 'creative-displays', '/products/creative-displays') ?>#flexible" aria-label="Curved Display: Flexible LED displays that wrap around curved architecture." style="width:456.96px;height:211.19px;transform:translate(384.68px,370.47px);--scr-clip:polygon(0.88% 21.40%,1.98% 19.86%,3.08% 18.42%,4.19% 17.08%,5.29% 15.83%,6.39% 14.67%,7.50% 13.59%,8.60% 12.59%,9.71% 11.68%,10.81% 10.83%,11.91% 10.06%,13.02% 9.35%,14.12% 8.71%,15.23% 8.13%,16.33% 7.60%,17.43% 7.13%,18.54% 6.71%,19.64% 6.34%,20.75% 6.02%,21.85% 5.74%,22.95% 5.51%,24.06% 5.31%,25.16% 5.14%,26.27% 5.02%,27.37% 4.92%,28.47% 4.85%,29.58% 4.81%,30.68% 4.80%,31.79% 4.81%,32.89% 4.85%,33.99% 4.90%,35.10% 4.97%,36.20% 5.07%,37.30% 5.17%,38.41% 5.30%,39.51% 5.43%,40.62% 5.58%,41.72% 5.75%,42.82% 5.92%,43.93% 6.10%,45.03% 6.29%,46.14% 6.49%,47.24% 6.70%,48.34% 6.92%,49.45% 7.14%,50.55% 7.37%,51.66% 7.61%,52.76% 7.86%,53.86% 8.11%,54.97% 8.36%,56.07% 8.63%,57.18% 8.90%,58.28% 9.18%,59.38% 9.47%,60.49% 9.76%,61.59% 10.07%,62.70% 10.38%,63.80% 10.71%,64.90% 11.04%,66.01% 11.39%,67.11% 11.75%,68.21% 12.13%,69.32% 12.52%,70.42% 12.93%,71.53% 13.36%,72.63% 13.81%,73.73% 14.28%,74.84% 14.77%,75.94% 15.29%,77.05% 15.83%,78.15% 16.41%,79.25% 17.01%,80.36% 17.65%,81.46% 18.32%,82.57% 19.04%,83.67% 19.79%,84.77% 20.58%,85.88% 21.42%,86.98% 22.30%,88.09% 23.24%,89.19% 24.23%,90.29% 25.28%,91.40% 26.38%,92.50% 27.55%,93.61% 28.78%,94.71% 30.08%,95.81% 31.46%,96.92% 32.91%,98.02% 34.44%,99.12% 36.05%,99.12% 95.42%,98.02% 94.25%,96.92% 93.14%,95.81% 92.09%,94.71% 91.10%,93.61% 90.16%,92.50% 89.28%,91.40% 88.44%,90.29% 87.65%,89.19% 86.91%,88.09% 86.21%,86.98% 85.55%,85.88% 84.93%,84.77% 84.34%,83.67% 83.79%,82.57% 83.27%,81.46% 82.78%,80.36% 82.32%,79.25% 81.89%,78.15% 81.49%,77.05% 81.11%,75.94% 80.75%,74.84% 80.41%,73.73% 80.09%,72.63% 79.79%,71.53% 79.50%,70.42% 79.24%,69.32% 78.98%,68.21% 78.74%,67.11% 78.52%,66.01% 78.30%,64.90% 78.09%,63.80% 77.90%,62.70% 77.71%,61.59% 77.53%,60.49% 77.36%,59.38% 77.19%,58.28% 77.03%,57.18% 76.88%,56.07% 76.73%,54.97% 76.58%,53.86% 76.44%,52.76% 76.31%,51.66% 76.17%,50.55% 76.05%,49.45% 75.92%,48.34% 75.80%,47.24% 75.68%,46.14% 75.57%,45.03% 75.46%,43.93% 75.35%,42.82% 75.25%,41.72% 75.15%,40.62% 75.06%,39.51% 74.97%,38.41% 74.89%,37.30% 74.81%,36.20% 74.75%,35.10% 74.69%,33.99% 74.64%,32.89% 74.59%,31.79% 74.56%,30.68% 74.54%,29.58% 74.53%,28.47% 74.54%,27.37% 74.55%,26.27% 74.59%,25.16% 74.64%,24.06% 74.71%,22.95% 74.80%,21.85% 74.90%,20.75% 75.03%,19.64% 75.19%,18.54% 75.37%,17.43% 75.57%,16.33% 75.81%,15.23% 76.07%,14.12% 76.37%,13.02% 76.70%,11.91% 77.07%,10.81% 77.48%,9.71% 77.92%,8.60% 78.41%,7.50% 78.94%,6.39% 79.52%,5.29% 80.15%,4.19% 80.82%,3.08% 81.56%,1.98% 82.34%,0.88% 83.19%)"><span aria-hidden="true"><span class="scr-pa" style="left:44%;top:62%"></span><span class="scr-clip"><span class="scr-layer scr-default"><img class="scr-img" src="/assets/images/hero-city/curved-default.webp?v=20261216" width="914" height="422" alt="" decoding="async"></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/curved-showcase-poster.webp"><source data-src="/assets/images/hero-city/curved-showcase.webm" type="video/webm"><source data-src="/assets/images/hero-city/curved-showcase.mp4" type="video/mp4"></video></span></span><svg class="scr-curve" viewBox="0 0 456.96 211.19" preserveAspectRatio="none"><path class="scr-bezel" d="M4.0 45.2 L9.0 41.9 L14.1 38.9 L19.1 36.1 L24.2 33.4 L29.2 31.0 L34.3 28.7 L39.3 26.6 L44.4 24.7 L49.4 22.9 L54.4 21.2 L59.5 19.7 L64.5 18.4 L69.6 17.2 L74.6 16.1 L79.7 15.1 L84.7 14.2 L89.8 13.4 L94.8 12.7 L99.8 12.1 L104.9 11.6 L109.9 11.2 L115.0 10.9 L120.0 10.6 L125.1 10.4 L130.1 10.2 L135.2 10.2 L140.2 10.1 L145.2 10.2 L150.3 10.2 L155.3 10.4 L160.4 10.5 L165.4 10.7 L170.5 10.9 L175.5 11.2 L180.6 11.5 L185.6 11.8 L190.6 12.1 L195.7 12.5 L200.7 12.9 L205.8 13.3 L210.8 13.7 L215.9 14.2 L220.9 14.6 L226.0 15.1 L231.0 15.6 L236.0 16.1 L241.1 16.6 L246.1 17.1 L251.2 17.7 L256.2 18.2 L261.3 18.8 L266.3 19.4 L271.4 20.0 L276.4 20.6 L281.4 21.3 L286.5 21.9 L291.5 22.6 L296.6 23.3 L301.6 24.1 L306.7 24.8 L311.7 25.6 L316.8 26.4 L321.8 27.3 L326.8 28.2 L331.9 29.2 L336.9 30.2 L342.0 31.2 L347.0 32.3 L352.1 33.4 L357.1 34.7 L362.2 35.9 L367.2 37.3 L372.2 38.7 L377.3 40.2 L382.3 41.8 L387.4 43.5 L392.4 45.2 L397.5 47.1 L402.5 49.1 L407.6 51.2 L412.6 53.4 L417.6 55.7 L422.7 58.2 L427.7 60.8 L432.8 63.5 L437.8 66.4 L442.9 69.5 L447.9 72.7 L453.0 76.1 L453.0 201.5 L447.9 199.0 L442.9 196.7 L437.8 194.5 L432.8 192.4 L427.7 190.4 L422.7 188.5 L417.6 186.8 L412.6 185.1 L407.6 183.5 L402.5 182.1 L397.5 180.7 L392.4 179.4 L387.4 178.1 L382.3 177.0 L377.3 175.9 L372.2 174.8 L367.2 173.9 L362.2 173.0 L357.1 172.1 L352.1 171.3 L347.0 170.5 L342.0 169.8 L336.9 169.1 L331.9 168.5 L326.8 167.9 L321.8 167.3 L316.8 166.8 L311.7 166.3 L306.7 165.8 L301.6 165.4 L296.6 164.9 L291.5 164.5 L286.5 164.1 L281.4 163.7 L276.4 163.4 L271.4 163.0 L266.3 162.7 L261.3 162.4 L256.2 162.0 L251.2 161.7 L246.1 161.4 L241.1 161.2 L236.0 160.9 L231.0 160.6 L226.0 160.3 L220.9 160.1 L215.9 159.8 L210.8 159.6 L205.8 159.4 L200.7 159.1 L195.7 158.9 L190.6 158.7 L185.6 158.5 L180.6 158.3 L175.5 158.2 L170.5 158.0 L165.4 157.9 L160.4 157.7 L155.3 157.6 L150.3 157.5 L145.2 157.5 L140.2 157.4 L135.2 157.4 L130.1 157.4 L125.1 157.5 L120.0 157.5 L115.0 157.6 L109.9 157.8 L104.9 158.0 L99.8 158.2 L94.8 158.5 L89.8 158.8 L84.7 159.2 L79.7 159.6 L74.6 160.1 L69.6 160.7 L64.5 161.3 L59.5 162.0 L54.4 162.8 L49.4 163.6 L44.4 164.6 L39.3 165.6 L34.3 166.7 L29.2 167.9 L24.2 169.3 L19.1 170.7 L14.1 172.2 L9.0 173.9 L4.0 175.7 Z"/><path class="scr-ring" d="M2.0 42.4 L7.1 39.0 L12.2 35.9 L17.2 33.0 L22.3 30.2 L27.4 27.7 L32.5 25.4 L37.5 23.2 L42.6 21.2 L47.7 19.3 L52.8 17.6 L57.9 16.1 L62.9 14.7 L68.0 13.4 L73.1 12.2 L78.2 11.2 L83.3 10.3 L88.3 9.5 L93.4 8.8 L98.5 8.1 L103.6 7.6 L108.6 7.2 L113.7 6.8 L118.8 6.5 L123.9 6.3 L129.0 6.1 L134.0 6.0 L139.1 6.0 L144.2 6.0 L149.3 6.1 L154.3 6.2 L159.4 6.3 L164.5 6.5 L169.6 6.7 L174.7 7.0 L179.7 7.3 L184.8 7.6 L189.9 7.9 L195.0 8.3 L200.0 8.7 L205.1 9.1 L210.2 9.5 L215.3 10.0 L220.4 10.4 L225.4 10.9 L230.5 11.4 L235.6 11.9 L240.7 12.4 L245.8 12.9 L250.8 13.5 L255.9 14.0 L261.0 14.6 L266.1 15.2 L271.1 15.8 L276.2 16.5 L281.3 17.1 L286.4 17.8 L291.5 18.5 L296.5 19.2 L301.6 19.9 L306.7 20.7 L311.8 21.5 L316.8 22.3 L321.9 23.2 L327.0 24.1 L332.1 25.1 L337.2 26.1 L342.2 27.1 L347.3 28.2 L352.4 29.4 L357.5 30.6 L362.6 31.9 L367.6 33.3 L372.7 34.7 L377.8 36.2 L382.9 37.8 L387.9 39.5 L393.0 41.3 L398.1 43.2 L403.2 45.2 L408.3 47.3 L413.3 49.6 L418.4 51.9 L423.5 54.4 L428.6 57.1 L433.6 59.9 L438.7 62.8 L443.8 65.9 L448.9 69.2 L454.0 72.7 M2.0 180.1 L7.1 178.3 L12.2 176.5 L17.2 174.9 L22.3 173.5 L27.4 172.1 L32.5 170.8 L37.5 169.7 L42.6 168.6 L47.7 167.6 L52.8 166.7 L57.9 165.9 L62.9 165.2 L68.0 164.5 L73.1 163.9 L78.2 163.4 L83.3 163.0 L88.3 162.6 L93.4 162.2 L98.5 161.9 L103.6 161.7 L108.6 161.5 L113.7 161.3 L118.8 161.2 L123.9 161.1 L129.0 161.1 L134.0 161.1 L139.1 161.1 L144.2 161.1 L149.3 161.2 L154.3 161.3 L159.4 161.4 L164.5 161.5 L169.6 161.7 L174.7 161.8 L179.7 162.0 L184.8 162.2 L189.9 162.4 L195.0 162.6 L200.0 162.8 L205.1 163.0 L210.2 163.2 L215.3 163.5 L220.4 163.7 L225.4 164.0 L230.5 164.3 L235.6 164.5 L240.7 164.8 L245.8 165.1 L250.8 165.4 L255.9 165.7 L261.0 166.0 L266.1 166.3 L271.1 166.7 L276.2 167.0 L281.3 167.4 L286.4 167.8 L291.5 168.2 L296.5 168.6 L301.6 169.0 L306.7 169.5 L311.8 170.0 L316.8 170.5 L321.9 171.0 L327.0 171.6 L332.1 172.2 L337.2 172.9 L342.2 173.5 L347.3 174.3 L352.4 175.0 L357.5 175.8 L362.6 176.7 L367.6 177.6 L372.7 178.6 L377.8 179.6 L382.9 180.8 L387.9 181.9 L393.0 183.2 L398.1 184.5 L403.2 185.9 L408.3 187.4 L413.3 189.0 L418.4 190.7 L423.5 192.5 L428.6 194.4 L433.6 196.4 L438.7 198.6 L443.8 200.8 L448.9 203.2 L454.0 205.7"/></svg></span></a>
                    <a class="scr scr--3d" href="<?= fdc_href('product', 'indoor-video-walls', '/products/indoor-video-walls') ?>" aria-label="Indoor Video Wall: Brilliant visuals for modern indoor spaces." style="width:600px;height:380px;transform:matrix3d(0.954261,0.510859,0,0.000680507,0.00706139,0.581279,0,2.33821e-05,0,0,1,0,302,561,0,1)"><span aria-hidden="true"><span class="scr-pa" style="left:50%;top:64%"></span><span class="scr-layer scr-default"><span class="scr-skyline"></span><span class="scr-halftone"></span><span class="scr-label"><svg class="scr-icon" viewBox="0 0 256 256" fill="none" stroke="currentColor" stroke-width="22" stroke-linecap="round" stroke-linejoin="round"><rect x="28" y="40" width="200" height="144" rx="14"/><line x1="128" y1="40" x2="128" y2="184"/><line x1="28" y1="112" x2="228" y2="112"/><line x1="88" y1="224" x2="168" y2="224"/></svg><span class="scr-title">Indoor Video Wall</span></span></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/indoor-showcase-poster.webp"><source data-src="/assets/images/hero-city/indoor-showcase.webm" type="video/webm"><source data-src="/assets/images/hero-city/indoor-showcase.mp4" type="video/mp4"></video></span></span></a>
                </div>
                <span class="scr-play scr-play--outdoor" aria-hidden="true"></span><span class="scr-play scr-play--curved" aria-hidden="true"></span><span class="scr-play scr-play--3d" aria-hidden="true"></span>
            </div>

            <!-- Right half: indoor wall, advertising truck, vertical signage -->
            <div class="city-row city-r">
                <div class="city-bg">
                    <picture>
                        <source media="(max-aspect-ratio: 6/5)" type="image/avif" srcset="/assets/images/hero-city/city-r-m-480.avif 480w, /assets/images/hero-city/city-r-m-760.avif 760w, /assets/images/hero-city/city-r-m-1080.avif 1080w" sizes="100vw">
                        <source media="(max-aspect-ratio: 6/5)" type="image/webp" srcset="/assets/images/hero-city/city-r-m-480.webp 480w, /assets/images/hero-city/city-r-m-760.webp 760w, /assets/images/hero-city/city-r-m-1080.webp 1080w" sizes="100vw">
                        <source type="image/avif" srcset="/assets/images/hero-city/city-r-760.avif 760w, /assets/images/hero-city/city-r-1150.avif 1150w, /assets/images/hero-city/city-r-1528.avif 1528w" sizes="52vw">
                        <img src="/assets/images/hero-city/city-r-1150.webp" srcset="/assets/images/hero-city/city-r-760.webp 760w, /assets/images/hero-city/city-r-1150.webp 1150w, /assets/images/hero-city/city-r-1528.webp 1528w" sizes="52vw" width="764" height="873" alt="">
                    </picture>
                </div>
                <div class="city-fg">
                    <a class="scr scr--indoor" href="<?= fdc_href('product', 'outdoor-video-walls', '/products/outdoor-video-walls') ?>" aria-label="Outdoor Video Walls: High-brightness displays built for outdoor environments." style="width:640px;height:360px;transform:matrix3d(0.381588,-0.242605,0,-0.000352721,0.00604015,0.44634,0,1.7307e-05,0,0,1,0,26,434,0,1)"><span aria-hidden="true"><span class="scr-pa" style="left:70%;top:58%"></span><span class="scr-layer scr-default"><span class="scr-skyline"></span><span class="scr-halftone"></span><span class="scr-label"><svg class="scr-icon" viewBox="0 0 256 256" fill="none" stroke="currentColor" stroke-width="22" stroke-linecap="round" stroke-linejoin="round"><rect x="28" y="36" width="200" height="124" rx="12"/><line x1="88" y1="160" x2="88" y2="226"/><line x1="168" y1="160" x2="168" y2="226"/><line x1="52" y1="226" x2="204" y2="226"/></svg><span class="scr-title">Outdoor<br>Video Walls</span></span></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/outdoor-showcase-poster.webp"><source data-src="/assets/images/hero-city/outdoor-showcase.webm" type="video/webm"><source data-src="/assets/images/hero-city/outdoor-showcase.mp4" type="video/mp4"></video></span></span></a>
                    <a class="scr scr--vehicle" href="<?= fdc_href('product', 'vehicle-advertising', '/products/vehicle-advertising') ?>" aria-label="Vehicle Advertising Displays: Take your brand wherever the road leads." style="width:560px;height:300px;transform:matrix3d(0.256138,-0.146575,0,-0.000196246,-0.00163697,0.283656,0,-1.70518e-05,0,0,1,0,96,674,0,1)"><span aria-hidden="true"><span class="scr-pa" style="left:50%;top:84%"></span><span class="scr-layer scr-default"><span class="scr-skyline"></span><span class="scr-halftone"></span><span class="scr-label"><svg class="scr-icon" viewBox="0 0 256 256" fill="none" stroke="currentColor" stroke-width="20" stroke-linecap="round" stroke-linejoin="round"><rect x="16" y="56" width="144" height="112" rx="6"/><path d="M160 96h44l36 40v32h-80z"/><circle cx="64" cy="188" r="20"/><circle cx="196" cy="188" r="20"/></svg><span class="scr-title">Vehicle Advertising<br>Displays</span></span></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/vehicle-showcase-poster.webp"><source data-src="/assets/images/hero-city/vehicle-showcase.webm" type="video/webm"><source data-src="/assets/images/hero-city/vehicle-showcase.mp4" type="video/mp4"></video></span></span></a>
                    <a class="scr scr--creative" href="<?= fdc_href('product', 'creative-displays', '/products/creative-displays') ?>" aria-label="Creative Displays: Innovative displays for distinctive spaces." style="width:300px;height:800px;transform:matrix3d(0.247564,-0.179849,0,-0.000250033,0.00162028,0.370621,0,7.94597e-07,0,0,1,0,465,485,0,1)"><span aria-hidden="true"><span class="scr-pa" style="left:50%;top:52%"></span><span class="scr-layer scr-default"><span class="scr-skyline"></span><span class="scr-halftone"></span><span class="scr-label"><i class="ph-bold ph-sparkle scr-icon"></i><span class="scr-title">Creative<br>Displays</span></span></span><span class="scr-layer scr-active"><video class="scr-img scr-video" muted loop playsinline disablepictureinpicture disableremoteplayback preload="none" data-poster="/assets/images/hero-city/creative-3d-showcase-poster.webp?v=20261219"><source data-src="/assets/images/hero-city/creative-3d-showcase.webm" type="video/webm"><source data-src="/assets/images/hero-city/creative-3d-showcase.mp4" type="video/mp4"></video></span></span></a>
                </div>
                <span class="scr-play scr-play--indoor" aria-hidden="true"></span><span class="scr-play scr-play--vehicle" aria-hidden="true"></span><span class="scr-play scr-play--creative" aria-hidden="true"></span>
            </div>

            <script>
            (function () {
                // Scales the city (design size 1663 x 873, split at x = 899/901) to the screen before
                // the first paint, so nothing moves once the page shows. Wide screens: both halves side
                // by side, filling the space below the navigation bar. Portrait screens: two rows.
                var hero = document.getElementById('hero'), title = document.getElementById('hero-title');
                var rows = [hero.querySelector('.city-l'), hero.querySelector('.city-r')];
                var stack = window.matchMedia('(max-aspect-ratio: 6/5)');
                var DW = 1663, DH = 873, RX = 899, RTOP = 230, NAV = 88;
                function place(row, x, y, w, h, s, dy) {
                    row.style.left = x + 'px'; row.style.top = y + 'px'; row.style.width = w + 'px'; row.style.height = h + 'px';
                    var t = 'scale(' + s + ')' + (dy ? ' translateY(' + dy + 'px)' : '');
                    row.children[0].style.transform = t; row.children[1].style.transform = t;
                }
                // Phones: put each display's play button over its .scr-pa point (both halves list their
                // screens and buttons in the same order). Tablets and desktop never show the buttons.
                var phone = window.matchMedia('(max-width: 767px)');
                function placePlays() {
                    if (!phone.matches) { hero.removeAttribute('data-plays'); return; }
                    var pts = [];
                    rows.forEach(function (row) {
                        var r = row.getBoundingClientRect(), plays = row.querySelectorAll('.scr-play');
                        row.querySelectorAll('.scr').forEach(function (scr, i) {
                            var a = scr.querySelector('.scr-pa'), b = plays[i];
                            if (!a || !b) return;
                            var p = a.getBoundingClientRect();
                            scr.fdPlay = b;
                            pts.push([b, (p.left - r.left).toFixed(1) + 'px', (p.top - r.top).toFixed(1) + 'px']);
                        });
                    });
                    pts.forEach(function (q) { q[0].style.left = q[1]; q[0].style.top = q[2]; });
                    hero.setAttribute('data-plays', '1');
                }
                function layout() {
                    var W = hero.clientWidth;
                    if (stack.matches) {
                        hero.setAttribute('data-mode', 'stack'); hero.removeAttribute('data-fade');
                        ['left', 'top', 'font-size'].forEach(function (p) { title.style.removeProperty(p); });
                        var top = title.offsetTop + title.offsetHeight + 8;
                        var s1 = W / 901, h1 = Math.round(DH * s1), s2 = W / 764, h2 = Math.round((DH - RTOP) * s2);
                        place(rows[0], 0, top, W, h1, s1, 0);
                        place(rows[1], 0, top + h1, W, h2, s2, -RTOP);
                        hero.style.height = (top + h1 + h2) + 'px';
                        placePlays();
                        return;
                    }
                    hero.removeAttribute('data-plays');
                    hero.setAttribute('data-mode', 'wide'); hero.style.height = '';
                    var H = hero.clientHeight, AH = H - NAV;
                    var s = Math.min(Math.max(W / DW, AH / DH), AH / 780, W / 1420);
                    var sw = DW * s, sh = DH * s, x = (W - sw) / 2, y = NAV + (sh > AH ? (AH - sh) * 0.45 : AH - sh);
                    place(rows[0], x, y, 901 * s, sh, s, 0);
                    place(rows[1], x + RX * s, y, 764 * s, sh, s, 0);
                    if (sw < W - 1) hero.setAttribute('data-fade', '1'); else hero.removeAttribute('data-fade');
                    // Heading per the approved reference (Dec 2026): about 27% smaller than before,
                    // "Excellence." spans 368 design px (was 505), set a little lower and further right.
                    var TX = 1086, TW = 368;
                    title.style.left = (x + TX * s) + 'px';
                    title.style.top = (y + Math.max(75 * s, NAV - y + 24)) + 'px';
                    title.style.fontSize = '100px';
                    title.style.fontSize = 'clamp(2.25rem, ' + (100 * TW * s / Math.max(1, title.scrollWidth)).toFixed(2) + 'px, 7.5rem)';
                    // Never past the right edge when the sides of the city are cropped (e.g. tablets in landscape).
                    var over = (x + TX * s) + title.scrollWidth - (W - 24);
                    if (over > 0) title.style.left = (x + TX * s - over) + 'px';
                }
                layout();
                window.addEventListener('resize', layout, { passive: true });
                if (stack.addEventListener) stack.addEventListener('change', layout);
                if (phone.addEventListener) phone.addEventListener('change', layout);
                if (document.fonts && document.fonts.ready) document.fonts.ready.then(layout);
            })();
            </script>
        </section>

        <!-- ================= 2. LED PIXEL GRID + QUOTE CTA ================= -->
        <section id="led-showcase" class="relative overflow-hidden bg-white bg-dots" aria-label="FineDots LED pixel module">
            <div id="hero-right-container" class="w-full flex justify-center">
                <div class="relative w-full flex items-center justify-center z-20 overflow-hidden" id="hero-right">

                    <!-- Square SMD LED pixel module -->
                    <div id="dots-grid" aria-hidden="true" class="absolute z-10 flex items-center justify-center">
                        <!-- 25 x 25 LED module, drawn before the first paint by the small script below
                             instead of after the page scripts. All 625 housings are one path and all
                             625 emitters another (2 elements instead of 1,250), same geometry as before:
                             12-unit pitch, 9.2 housing with 0.6 corner radius, 6.8 emitter. -->
                        <svg id="dots-svg" class="hero-dots-svg" viewBox="0 0 300 300" preserveAspectRatio="xMidYMid meet" focusable="false"><rect class="led-module-bg" width="300" height="300"/><path id="led-housings" class="led-housing"/><path id="led-emitters" class="led-emitter"/></svg>
                        <script>
                        (function () {
                            var columns = 25, pitch = 12, housing = 9.2, emitter = 6.8;
                            function grid(size, radius) {
                                var offset = (pitch - size) / 2, r = Math.min(radius, size / 2), side = (size - 2 * r).toFixed(2), d = '';
                                var arc = r > 0 ? function (dx, dy) { return 'a' + r + ' ' + r + ' 0 0 1 ' + dx + ' ' + dy; } : function () { return ''; };
                                for (var row = 0; row < columns; row++) {
                                    for (var column = 0; column < columns; column++) {
                                        var x = column * pitch + offset, y = row * pitch + offset;
                                        d += 'M' + (x + r).toFixed(2) + ' ' + y.toFixed(2) + 'h' + side + arc(r, r) + 'v' + side + arc(-r, r) + 'h-' + side + arc(-r, -r) + 'v-' + side + arc(r, -r) + 'z';
                                    }
                                }
                                return d;
                            }
                            var housings = document.getElementById('led-housings');
                            window.fdLedGrid = {
                                radius: 0.6,
                                draw: function () { housings.setAttribute('d', grid(housing, this.radius)); }
                            };
                            window.fdLedGrid.draw();
                            document.getElementById('led-emitters').setAttribute('d', grid(emitter, 0));
                        })();
                        </script>
                    </div>

                    <!-- Logo Formation Container -->
                    <div id="hero-logo-reveal" class="absolute inset-0 flex flex-col items-center justify-center opacity-0 scale-[0.5] pointer-events-none z-20">
                        <img src="assets/images/Logos/FineDots Logo.png" fetchpriority="low" decoding="async" alt="FineDots Logo" class="w-32 md:w-40 lg:w-48 object-contain mb-4 drop-shadow-md" onerror="this.style.display='none'">
                        <h2 class="text-3xl md:text-5xl lg:text-6xl font-black text-brand-dark font-heading leading-none">FineDots</h2>
                        <p class="text-brand-red font-bold tracking-[0.2em] uppercase text-[10px] md:text-xs mt-3 text-center">Way Of Excellence</p>
                    </div>
                </div>
            </div>

            <div id="hero-quote-cta" class="relative z-30">
                <div class="hero-quote-accent" aria-hidden="true"></div>
                <h2 class="font-heading text-brand-dark">
                    Imagine Your Screen <span class="text-[#BE0509]">See What It Costs</span>
                </h2>
                <span class="hero-quote-glow-wrap">
                    <span class="hero-quote-glow hero-quote-glow--rest" aria-hidden="true"></span>
                    <span class="hero-quote-glow hero-quote-glow--peak" aria-hidden="true"></span>
                    <a href="https://cpq.finedots.in" class="hero-quote-button inline-flex items-center justify-center gap-3 rounded-full bg-[#BE0509] text-white transition-colors">
                        <span class="hero-quote-button-content">Create Your Screen <i class="ph-bold ph-arrow-right text-base" aria-hidden="true"></i></span>
                    </a>
                </span>
            </div>
        </section>

        <!-- ================= 2. WHO WE ARE ================= -->
        <section id="about" class="bg-brand-surface relative overflow-hidden pt-10">
            <div id="stack-pin-container" class="pin-container-unified max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="pinned-title-wrapper">
                    <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-4 flex items-center justify-center gap-3 reveal-up">
                        <span class="w-6 md:w-8 h-[2px] bg-brand-red"></span> Who We Are <span class="w-6 md:w-8 h-[2px] bg-brand-red"></span>
                    </h2>
                    <div class="reveal-heading overflow-hidden mb-6">
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter leading-[1.05] font-heading transform translate-y-0">
                            Powering Visual <br>Experiences That <br><span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Drive Attention.</span>
                        </h3>
                    </div>
                    <p class="text-sm md:text-base lg:text-lg text-brand-slate font-medium leading-relaxed max-w-2xl mx-auto reveal-up">
                        Finedots is Built On Delivering High-Performance LED Display Solutions Tailored To Modern Environments Service.From Concept To Execution, We Provide End-To-End Digital Display Systems That Transform How Brands Communicate.
                    </p>
                </div>

                <div class="w-full h-[350px] md:h-[400px] lg:h-[450px] relative flex items-center justify-center mt-6 lg:mt-0" id="stack-cards-wrapper">
                    
                    <div id="stack-card-1" class="absolute w-full max-w-[600px] bg-brand-dark text-white p-6 md:p-10 rounded-[2rem] shadow-stack flex flex-col justify-between h-full overflow-hidden border border-white/10 will-change-transform">
                        <div class="absolute -right-4 -bottom-8 text-[6rem] md:text-[8rem] font-black outline-text-dark opacity-30 pointer-events-none">01</div>
                        <div>
                            <i class="ph-bold ph-target text-3xl md:text-4xl text-brand-red mb-4"></i>
                            <h4 class="text-xl md:text-3xl font-black font-heading mb-2 md:mb-4">Our Expertise</h4>
                            <p class="text-brand-light text-xs md:text-base font-medium leading-relaxed max-w-[90%]">With Deep Industry Experience, We Bring Precision Engineering And Technical Excellence To Every LED Installation.</p>
                        </div>
                    </div>

                    <div id="stack-card-2" class="absolute w-full max-w-[600px] bg-brand-red text-white p-6 md:p-10 rounded-[2rem] shadow-stack flex flex-col justify-between h-full overflow-hidden border border-brand-red will-change-transform translate-y-[120%]">
                        <div class="absolute -right-4 -bottom-8 text-[6rem] md:text-[8rem] font-black outline-text-dark opacity-30 pointer-events-none">02</div>
                        <div>
                            <i class="ph-bold ph-globe text-3xl md:text-4xl text-white mb-4"></i>
                            <h4 class="text-xl md:text-3xl font-black font-heading mb-2 md:mb-4">Our Reach</h4>
                            <p class="text-white/90 text-xs md:text-base font-medium leading-relaxed max-w-[90%]">Serving clients across India, we deliver scalable solutions for enterprises, infrastructure, and public spaces.</p>
                        </div>
                    </div>

                    <div id="stack-card-3" class="absolute w-full max-w-[600px] bg-white text-brand-dark p-6 md:p-10 rounded-[2rem] shadow-stack flex flex-col justify-between h-full overflow-hidden border border-brand-light/30 will-change-transform translate-y-[120%]">
                        <div class="absolute -right-4 -bottom-8 text-[6rem] md:text-[8rem] font-black outline-text opacity-30 pointer-events-none">03</div>
                        <div>
                            <i class="ph-bold ph-shield-check text-3xl md:text-4xl text-brand-red mb-4"></i>
                            <h4 class="text-xl md:text-3xl font-black font-heading mb-2 md:mb-4">Our Reliability</h4>
                            <p class="text-brand-slate text-xs md:text-base font-medium leading-relaxed max-w-[90%]">Built on trust and performance, we ensure consistent delivery, quality assurance, and long-term support.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= 3. ABOUT US SUMMARY ================= -->
        <section id="about-intro" class="bg-[#f4f6f8] py-16 lg:py-24 border-t border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center flex flex-col items-center">
                <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-4 reveal-up">Our Story</h2>
                <h3 class="text-3xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading mb-6 reveal-up">Innovating Visual Space.</h3>
                <p class="text-brand-slate font-medium max-w-2xl text-sm md:text-base leading-relaxed mb-8 reveal-up">FineDots Is Dedicated To Pushing The Boundaries Of Digital Display Architecture.From Conceptualization To Final Deployment, Our Passionate Team Is Committed To Delivering Exceptional Service, Ensuring Every Project Is Executed With Precision And Care.
                </p>
                <a href="/about" class="bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-[11px] md:text-xs uppercase tracking-widest hover:bg-brand-red transition-all duration-300 shadow-xl group reveal-up flex items-center gap-2">
                    Know More About Us <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </section>

        <!-- ================= 4. LIVE SHOWCASE ================= -->
        <section id="showcase" class="bg-white relative border-b border-brand-light/30 overflow-hidden py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center mb-10 reveal-up">
                <h2 class="font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-2 text-brand-red">Live Showcase</h2>
                <h3 class="text-4xl md:text-5xl lg:text-6xl font-black tracking-tighter font-heading text-brand-dark">See It In <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Action.</span></h3>
            </div>

            <div class="max-w-5xl mx-auto px-2 sm:px-6 lg:px-8 reveal-up">
                <div class="w-full aspect-video rounded-[2rem] md:rounded-[1.5rem] lg:rounded-[2rem] overflow-hidden shadow-2xl relative bg-black group mx-auto cursor-pointer transform-gpu isolate" style="-webkit-mask-image: -webkit-radial-gradient(white, black);" onclick="playShowcaseVideo()">
                    <img src="https://img.youtube.com/vi/0s_-yGQgEQ8/maxresdefault.jpg" id="video-cover" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 z-20" alt="Video Cover" loading="lazy" decoding="async">
                    <div id="play-overlay" class="absolute inset-0 bg-brand-dark/40 flex flex-col items-center justify-center z-30 transition-opacity duration-700">
                        <div class="w-14 h-14 md:w-20 md:h-20 lg:w-24 lg:h-24 bg-brand-red rounded-full flex items-center justify-center transition-transform duration-300 group-hover:scale-110 shadow-glow mb-4">
                            <i class="ph-fill ph-play text-white text-xl md:text-3xl lg:text-4xl ml-2"></i>
                        </div>
                        <h4 id="main-video-title" class="text-white font-black text-xs md:text-lg lg:text-xl font-heading tracking-wide drop-shadow-md text-center px-4">FineDots Premium Installation</h4>
                    </div>
                    <iframe id="main-player" class="absolute inset-0 w-full h-full z-10" data-src="https://www.youtube.com/embed/0s_-yGQgEQ8?enablejsapi=1" loading="lazy" title="FineDots Premium Installation" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </section>

        <!-- ================= 5. PRODUCT SYSTEMS (Dynamic Polygon - Expandable to 6+) ================= -->
        <section id="products" class="bg-brand-dark bg-dots-dark relative overflow-hidden shadow-inner">
            <!-- Product-specific background (lazy-loaded, crossfades with the active product) -->
            <div class="product-bg" aria-hidden="true" data-bg-path="/assets/images/products-images/home-bg/" data-bg-names="outdoor,indoor,vehicle,3d,industrial,creative">
                <div class="product-bg-layer"></div>
                <div class="product-bg-layer"></div>
                <div class="product-bg-layer"></div>
                <div class="product-bg-layer"></div>
                <div class="product-bg-layer"></div>
                <div class="product-bg-layer"></div>
                <div class="product-bg-shade"></div>
            </div>
            <div id="cube-pin-container" class="pin-container-unified max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="pinned-title-wrapper">
                    <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-2">What We Do</h2>
                    <div class="reveal-heading overflow-hidden">
                        <h3 class="text-4xl md:text-5xl lg:text-7xl font-black text-white tracking-tighter font-heading transform translate-y-0">Product Systems.</h3>
                    </div>
                    <!-- Swipe indicator for mobile -->
                    <p class="md:hidden text-white/50 text-[10px] uppercase tracking-widest mt-4 font-bold flex items-center justify-center gap-2"><i class="ph-bold ph-arrows-left-right text-lg"></i> Swipe to explore</p>
                </div>

                <div class="product-carousel-row w-full flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-10 h-full mt-4 lg:mt-0" tabindex="0" role="region" aria-label="Product Systems carousel" aria-roledescription="carousel">
                
                <!-- Left: Dynamic Text Data with Action Buttons -->
                <div class="w-full lg:w-5/12 relative h-[220px] md:h-[260px] lg:h-[350px] flex items-center justify-center lg:justify-start pointer-events-none mt-8 lg:mt-0 order-2 lg:order-1 z-20">
                    
                    <!-- Text 1 -->
                    <!-- Note: Utilizing GSAP autoAlpha means we do NOT set manual opacity classes here, solving the click stacking issue permanently -->
                    <div id="cube-text-1" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">01</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">Outdoor Video Walls</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">P3, P4, P5, P6 Series engineered to captivate audiences in harsh environments.</p>
                        <a href="<?= fdc_href('product', 'outdoor-video-walls', '/products/outdoor-video-walls') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View Outdoor Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>

                    <!-- Text 2 -->
                    <div id="cube-text-2" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">02</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">Indoor Video Walls</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">High-refresh-rate screens perfectly calibrated for premium interior aesthetics.</p>
                        <a href="<?= fdc_href('product', 'indoor-video-walls', '/products/indoor-video-walls') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View Indoor Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>

                    <!-- Text 3 -->
                    <div id="cube-text-3" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">03</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">Vehicle Advertising</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">Heavy-duty, vibration-resistant digital panels explicitly for mobile showrooms.</p>
                        <a href="<?= fdc_href('product', 'vehicle-advertising', '/products/vehicle-advertising') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View Vehicle Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>

                    <!-- Text 4 -->
                    <div id="cube-text-4" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">04</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">3D Video Walls</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">Next-gen Naked-Eye 3D technology that brings forced-perspective content to life.</p>
                        <a href="<?= fdc_href('product', '3d-video-walls', '/products/3d-video-walls') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View 3D Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>

                    <!-- Text 5 -->
                    <div id="cube-text-5" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">05</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">Industrial Displays</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">Ruggedized visual solutions designed specifically for factories and heavy industries.</p>
                        <a href="<?= fdc_href('product', 'industrial-displays', '/products/industrial-displays') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View Industrial Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>

                    <!-- Text 6 -->
                    <div id="cube-text-6" class="absolute w-full text-center lg:text-left will-change-transform pointer-events-auto">
                        <div class="text-3xl md:text-4xl lg:text-6xl font-black outline-text-dark mb-1 lg:mb-2 font-heading">06</div>
                        <h4 class="text-xl md:text-2xl lg:text-5xl font-black text-white mb-2 font-heading">Creative Displays</h4>
                        <p class="text-brand-light font-medium text-xs md:text-sm lg:text-base mb-4 lg:mb-6 max-w-[90%] md:max-w-md mx-auto lg:mx-0">Custom-shaped visual canvases designed for unique architectural integration.</p>
                        <a href="<?= fdc_href('product', 'creative-displays', '/products/creative-displays') ?>" class="inline-flex items-center gap-2 bg-brand-red text-white px-5 py-2.5 lg:px-6 lg:py-3 rounded-full font-bold text-[10px] md:text-xs uppercase tracking-widest hover:scale-105 transition-transform shadow-glow group">
                            View Creative Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1 text-lg"></i>
                        </a>
                    </div>
                    
                </div>

                <!-- Right: Dynamic Future-Proof 3D Polygon -->
                <div class="w-full lg:w-1/2 flex items-center justify-center pt-0 order-1 lg:order-2 relative z-10">
                    <div class="scene">
                        <div class="cube-hint">
                        <div class="cube" id="interactive-cube">
                            <!-- JS handles all rotateY and translateZ automatically based on total elements here! -->
                            
                            <div class="cube-face cube-face-color-1 p-4 lg:p-8">
                                <i class="ph-bold ph-sun-horizon text-[3rem] lg:text-[6rem] text-brand-red mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Outdoor</span>
                                <span class="text-brand-slate text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">IP65 Rated</span>
                            </div>
                            
                            <div class="cube-face cube-face-color-2 p-4 lg:p-8">
                                <i class="ph-bold ph-monitor-play text-[3rem] lg:text-[6rem] text-brand-dark mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Indoor</span>
                                <span class="text-brand-red text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">Ultra HD</span>
                            </div>
                            
                            <div class="cube-face cube-face-color-3 p-4 lg:p-8">
                                <i class="ph-bold ph-car text-[3rem] lg:text-[6rem] text-white mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Mobile</span>
                                <span class="text-brand-light text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">Vibration Proof</span>
                            </div>
                            
                            <div class="cube-face cube-face-color-4 p-4 lg:p-8">
                                <i class="ph-bold ph-cube text-[3rem] lg:text-[6rem] text-white mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Immersive</span>
                                <span class="text-white/80 text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">Naked-Eye 3D</span>
                            </div>
                            
                            <div class="cube-face cube-face-color-5 p-4 lg:p-8">
                                <i class="ph-bold ph-factory text-[3rem] lg:text-[6rem] text-white mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Industrial</span>
                                <span class="text-brand-dark text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">Ruggedized</span>
                            </div>
                            
                            <div class="cube-face cube-face-color-6 p-4 lg:p-8">
                                <i class="ph-bold ph-shapes text-[3rem] lg:text-[6rem] text-brand-red mb-1 lg:mb-2"></i>
                                <span class="text-base lg:text-3xl font-black font-heading">Creative</span>
                                <span class="text-brand-slate text-[8px] lg:text-xs font-bold uppercase tracking-widest mt-1">Custom Shapes</span>
                            </div>

                        </div>
                        </div>
                    </div>
                </div>

                </div>
            </div>

            <!-- Independent Navigation Controls (outside 3D perspective & transform hierarchy) -->
            <div class="product-carousel-controls">
                <button type="button" class="product-carousel-arrow product-carousel-prev" aria-label="Previous product">
                    <i class="ph-bold ph-caret-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="product-carousel-arrow product-carousel-next" aria-label="Next product">
                    <i class="ph-bold ph-caret-right" aria-hidden="true"></i>
                </button>
            </div>
        </section>

        <!-- ================= 6. INTEGRATIONS ================= -->
        <section id="integrations" class="py-16 lg:py-20 bg-white overflow-hidden relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 mb-8 lg:mb-12 text-center">
                <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-2 reveal-up">Integrations</h2>
                <div class="reveal-heading overflow-hidden">
                    <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading transform translate-y-0">Limitless Applications.</h3>
                </div>
            </div>

            <!-- Exactly 3 rows for Integrations -->
            <div class="relative flex flex-col gap-4 md:gap-6 my-6 py-2">
                <!-- Row 1: Left -->
                <div class="marquee-desktop-left swipe-wrapper" data-direction="left" data-speed="0.08">
                    <div class="marquee-content flex gap-4 lg:gap-6 w-max pr-4 lg:pr-6">
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">School Corridors</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Luxury Retail</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Jewellery Showrooms</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">L-Shape Displays</span>
                        </div>
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">School Corridors</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Luxury Retail</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Jewellery Showrooms</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">L-Shape Displays</span>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Right -->
                <div class="marquee-desktop-right swipe-wrapper" data-direction="right" data-speed="0.08" style="justify-content: flex-end;">
                    <div class="marquee-content flex gap-4 lg:gap-6 w-max pr-4 lg:pr-6">
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Theatre Lobbies</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Mobile Showrooms</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Temple & Church</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Hospital Wayfinding</span>
                        </div>
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Theatre Lobbies</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Mobile Showrooms</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Temple & Church</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Hospital Wayfinding</span>
                        </div>
                    </div>
                </div>

                <!-- Row 3: Left -->
                <div class="marquee-desktop-left swipe-wrapper" data-direction="left" data-speed="0.08">
                    <div class="marquee-content flex gap-4 lg:gap-6 w-max pr-4 lg:pr-6">
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Command Centers</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Corporate Auditoriums</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Digital Billboards</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Stadium Screens</span>
                        </div>
                        <div class="flex gap-4 lg:gap-6 items-center w-max">
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Command Centers</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Corporate Auditoriums</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Digital Billboards</span>
                            <span class="px-6 py-3 lg:px-8 lg:py-4 rounded-full border border-brand-light/30 bg-brand-surface text-brand-dark font-black text-sm md:text-lg lg:text-2xl whitespace-nowrap shadow-sm">Stadium Screens</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-10 text-center relative z-10 flex justify-center pb-4">
                <a href="/solutions" class="inline-flex items-center gap-3 border-2 border-brand-red text-brand-red px-8 py-4 rounded-full font-black text-xs md:text-sm tracking-widest uppercase hover:bg-brand-red hover:text-white transition-all duration-300 shadow-sm group">
                    Explore All Solutions <i class="ph-bold ph-arrow-right text-lg transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </section>

        <!-- ================= 8. TRUST ================= -->
        <section id="trust" class="bg-brand-surface py-16 lg:py-20 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 mb-10 text-center">
                <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-2 reveal-up">Proven Excellence</h2>
                <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading reveal-up mb-4">CLIENT TRUST.</h3>
                
                <div class="inline-flex items-center gap-2 text-brand-dark font-bold text-[10px] lg:text-xs tracking-widest uppercase bg-white px-4 py-2 lg:px-5 lg:py-2.5 rounded-full border border-brand-light/30 shadow-sm reveal-up">
                    Rated 5.0 <i class="ph-fill ph-star text-brand-red text-base lg:text-lg"></i>
                </div>
            </div>

            <div class="reviews-carousel" id="reviews-carousel">
            <div class="marquee-desktop-left swipe-wrapper pb-6" id="reviews-track-viewport" data-direction="left" data-speed="0.08">
                <!-- Wrapper for Infinite Loop, contains 2 identical blocks of 7 reviews -->
                <div class="marquee-content flex w-max pr-6 lg:pr-8 gap-6 lg:gap-8"><?php if (($fdcList = fdc_list('review', '', 7)) !== null): ?>

<?php foreach ([false, true] as $fdcClone): ?>

                    <div class="flex gap-6 lg:gap-8 w-max"<?= $fdcClone ? ' aria-hidden="true"' : '' ?>>
<?php foreach ($fdcList as $fdcR): $d = $fdcR['data']; ?>

                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <?= str_repeat('<i class="ph-fill ph-star text-lg"></i>', max(1, min(5, (int) ($d['rating'] ?? 5)))) ?>

                                </div>
<?php $fdrR = fdr_review($d); if (!$fdrR['rich']): ?>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"<?= fdc_e($fdrR['text']) ?>"</p>
<?php else: ?>
                                <div class="fd-review-rich text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading" dir="auto"><?= $fdrR['quote'] ?></div>
<?php if ($fdrR['long']): ?>
                                <button type="button" class="fd-review-more" data-fd-review-open="<?= (int) $fdcR['id'] ?>" aria-haspopup="dialog"<?= $fdcClone ? ' tabindex="-1"' : '' ?>>Read full review<?= $fdrR['extra'] !== '' ? ' <span class="fd-review-more-note">· with photos &amp; more</span>' : '' ?><i class="ph-bold ph-arrow-up-right" aria-hidden="true"></i></button>
<?php endif; endif; ?>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
<?php if (($d['profile_image'] ?? '') !== ''): ?>

                                <img loading="lazy" decoding="async" src="<?= fdc_e(fdc_media_url($d['profile_image'])) ?>" alt="" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full object-cover">
<?php else: ?>

                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base"><?= fdc_e(fdc_initials($d['title'] ?? '')) ?></div>
<?php endif; ?>

                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base"><?= fdc_e($d['title'] ?? '') ?></h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1"><?= fdc_e(fdc_review_subtitle($d)) ?></p>
                                </div>
                            </div>
                        </div>
<?php endforeach; ?>

                    </div>
<?php endforeach; ?><?php else: ?>

                    
                    <!-- BLOCK 1 (7 Reviews) -->
                    <div class="flex gap-6 lg:gap-8 w-max">
                        
                        <!-- Review 1 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"I have a great experience to Grand LED. I purchased size 6.2×3.2, P 2.5 Qiangli product. Good quality and safe transportation delivery. Very good approach. Thanks to Prabhakaran."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">TD</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Thangaraja D</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">3 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Grand LED is definitely my favourite place to buy LED scrolling boards. I've ordered 2 boards from them, excellent quality products, shipped carefully. They offer best products at a reasonable price. Owner Mr. Prabhakaran is very helpful and I'm happy to be their customer. Keep up the great work."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">RK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Ram Kumar</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 9 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"I have bought an video wall for my amusement park at Theni from Grand LED.I am very much satisfied by their service from the beginning of my enquiry till the installation.Their guidance in choosing the product is commendable.I absolutely recommend Grand LED."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">SR</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Serman Ravindran</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 3 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 4 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"They provide immediate assistance to customers whenever required. At the same time, they identify the problem and promptly send the appropriate engineer to resolve it quickly."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">MK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Mohan Kumar</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">4 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 5 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Grand Led have done awesome job on installing LED on our place at Madurai. Very much satisfied with their service and approach. Most recommended. Do not have a second thought while you are looking for placing LED boards."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">AK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Abi Karthi</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 16 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 6 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Excellent service and on time delivery of product"</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">JM</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Jai Medicals பள்ளிகொண்டா</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">3 reviews</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 7 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"What I loved most is how visible it is from a distance. You don’t need to go near it to read anything — it just pops!"</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">SD</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Sowmiya Devi</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">2 reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- BLOCK 2 (Exact Clone of Block 1 for infinite seamless scrolling) -->
                    <div class="flex gap-6 lg:gap-8 w-max" aria-hidden="true">
                        <!-- Review 1 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"I have a great experience to Grand LED. I purchased size 6.2×3.2, P 2.5 Qiangli product. Good quality and safe transportation delivery. Very good approach. Thanks to Prabhakaran."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">TD</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Thangaraja D</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">3 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 2 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Grand LED is definitely my favourite place to buy LED scrolling boards. I've ordered 2 boards from them, excellent quality products, shipped carefully. They offer best products at a reasonable price. Owner Mr. Prabhakaran is very helpful and I'm happy to be their customer. Keep up the great work."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">RK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Ram Kumar</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 9 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 3 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"I have bought an video wall for my amusement park at Theni from Grand LED.I am very much satisfied by their service from the beginning of my enquiry till the installation.Their guidance in choosing the product is commendable.I absolutely recommend Grand LED."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">SR</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Serman Ravindran</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 3 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 4 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"They provide immediate assistance to customers whenever required. At the same time, they identify the problem and promptly send the appropriate engineer to resolve it quickly."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">MK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Mohan Kumar</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">4 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 5 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Grand Led have done awesome job on installing LED on our place at Madurai. Very much satisfied with their service and approach. Most recommended. Do not have a second thought while you are looking for placing LED boards."</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">AK</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Abi Karthi</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">Local Guide · 16 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 6 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"Excellent service and on time delivery of product"</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-red text-white rounded-full flex items-center justify-center font-black text-base">JM</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Jai Medicals பள்ளிகொண்டா</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">3 reviews</p>
                                </div>
                            </div>
                        </div>
                        <!-- Review 7 -->
                        <div class="w-[85vw] md:w-[450px] lg:w-[450px] bg-white border border-brand-light/30 rounded-[1.5rem] lg:rounded-[2rem] p-6 lg:p-8 hover-card-depth flex flex-col justify-between shrink-0 h-[300px] lg:h-[350px]">
                            <div class="overflow-y-auto no-scrollbar pb-4">
                                <div class="flex gap-1 text-brand-red mb-4">
                                    <i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i><i class="ph-fill ph-star text-lg"></i>
                                </div>
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"What I loved most is how visible it is from a distance. You don’t need to go near it to read anything — it just pops!"</p>
                            </div>
                            <div class="flex items-center gap-4 border-t border-brand-light/40 pt-4 shrink-0">
                                <div class="w-10 h-10 lg:w-12 lg:h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base">SD</div>
                                <div>
                                    <h4 class="text-brand-dark font-black text-sm lg:text-base">Sowmiya Devi</h4>
                                    <p class="text-brand-slate text-[9px] lg:text-[10px] font-bold uppercase tracking-widest mt-1">2 reviews</p>
                                </div>
                            </div>
                        </div>

                    </div><?php endif; ?>

                </div>
            </div>
            <!-- Desktop / tablet review arrows (hidden on phones, where the cards are swiped) -->
            <div class="reviews-carousel-controls">
                <button type="button" class="reviews-carousel-arrow reviews-carousel-prev" aria-label="Previous review" aria-controls="reviews-track-viewport">
                    <i class="ph-bold ph-caret-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="reviews-carousel-arrow reviews-carousel-next" aria-label="Next review" aria-controls="reviews-track-viewport">
                    <i class="ph-bold ph-caret-right" aria-hidden="true"></i>
                </button>
            </div>
            </div>
<?php $fdrHasDetail = false; $fdrAny = false; foreach (($fdcList ?? null) ?: [] as $fdcR): $d = $fdcR['data']; $fdrR = fdr_review($d); $fdrAny = $fdrAny || $fdrR['rich']; if (!$fdrR['rich'] || !$fdrR['long']) { continue; } $fdrHasDetail = true; ?>
            <template id="fd-review-tpl-<?= (int) $fdcR['id'] ?>">
                <div class="flex gap-1 text-brand-red mb-4" role="img" aria-label="<?= max(1, min(5, (int) ($d['rating'] ?? 5))) ?> out of 5 stars"><?= str_repeat('<i class="ph-fill ph-star text-lg" aria-hidden="true"></i>', max(1, min(5, (int) ($d['rating'] ?? 5)))) ?></div>
                <p class="fd-review-label">Customer review</p>
                <div class="fd-review-rich text-brand-dark font-medium font-heading" dir="auto"><?= $fdrR['quote'] ?></div>
                <div class="fd-review-person">
<?php if (($d['profile_image'] ?? '') !== ''): ?>
                    <img loading="lazy" decoding="async" src="<?= fdc_e(fdc_media_url($d['profile_image'])) ?>" alt="" class="w-12 h-12 rounded-full object-cover">
<?php else: ?>
                    <div class="w-12 h-12 bg-brand-dark text-white rounded-full flex items-center justify-center font-black text-base"><?= fdc_e(fdc_initials($d['title'] ?? '')) ?></div>
<?php endif; ?>
                    <div>
                        <h4 class="text-brand-dark font-black text-base"><?= fdc_e($d['title'] ?? '') ?></h4>
                        <p class="text-brand-slate text-[10px] font-bold uppercase tracking-widest mt-1"><?= fdc_e(fdc_review_subtitle($d)) ?><?php if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($d['review_date'] ?? ''))): ?><?= fdc_review_subtitle($d) !== '' ? ' · ' : '' ?><?= fdc_e(date('j M Y', strtotime($d['review_date']))) ?><?php endif; ?></p>
                    </div>
                </div>
<?php if ($fdrR['extra'] !== ''): ?>
                <section class="fd-review-extra" aria-label="Added by FineDots">
                    <p class="fd-review-label">Added by FineDots</p>
                    <p class="fd-review-extra-note">Photos, videos and other material below were added by FineDots. They are not part of the customer&rsquo;s review.</p>
                    <div><?= $fdrR['extra'] ?></div>
                </section>
<?php endif; ?>
            </template>
<?php endforeach; if ($fdrHasDetail): ?>
            <dialog class="fd-review-dialog" id="fd-review-dialog" aria-labelledby="fd-review-dialog-title">
                <div class="fd-review-dialog-head">
                    <h3 id="fd-review-dialog-title" class="text-brand-dark font-black text-sm uppercase tracking-widest">Client review</h3>
                    <form method="dialog"><button type="submit" class="fd-review-dialog-close" aria-label="Close review"><i class="ph-bold ph-x" aria-hidden="true"></i></button></form>
                </div>
                <div class="fd-review-dialog-body" data-fd-review-body></div>
            </dialog>
<?php endif; ?>
<?= $fdrAny ? fdr_assets() : '' ?>
        </section>

        <!-- ================= 8. OUR BRANDS ================= -->
        <section id="Our-brands" class="py-16 lg:py-24 bg-white relative border-t border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs mb-2 reveal-up">FineDots Ecosystem</h2>
                    <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading reveal-up">Our Brands.</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 max-w-4xl mx-auto">
                    <!-- Grand LED (Black Card) -->
                    <a href="#" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="group bg-brand-dark text-white rounded-[2rem] p-8 border border-brand-dark hover:shadow-glow hover:border-brand-red transition-all duration-300 flex flex-col items-center text-center reveal-up hover:-translate-y-2 relative overflow-hidden">
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-brand-red/10 blur-3xl rounded-full pointer-events-none"></div>
                        <div class="w-32 h-32 md:w-40 md:h-40 bg-white/5 rounded-full flex items-center justify-center mb-6 border border-white/10 overflow-hidden relative z-10 backdrop-blur-sm shadow-lg">
                            <img loading="lazy" decoding="async" src="assets/images/Logos/GL LOGO cropped (3) (8).png" alt="Grand LED Logo" class="w-3/4 h-3/4 object-contain transition-transform duration-500 group-hover:scale-110" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span class="hidden text-brand-dark font-black text-xl">GRAND LED</span>
                        </div>
                        <h4 class="text-2xl font-black font-heading text-white mb-2 relative z-10">GRAND LED</h4>
                        <p class="text-brand-light text-sm font-medium mb-4 relative z-10">Our core visual technology and display solutions division.</p>
                        <span class="inline-flex items-center gap-1 text-brand-red font-bold text-[10px] uppercase tracking-widest mt-auto relative z-10">
                            Current Site <i class="ph-bold ph-arrow-up"></i>
                        </span>
                    </a>

                    <!-- Lumin LED (Black Card) -->
                    <a href="#" target="_blank" class="group bg-brand-dark text-white rounded-[2rem] p-8 border border-brand-dark hover:shadow-glow hover:border-brand-red transition-all duration-300 flex flex-col items-center text-center reveal-up hover:-translate-y-2 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-brand-red/20 blur-3xl rounded-full pointer-events-none"></div>
                        
                        <div class="w-32 h-32 md:w-40 md:h-40 bg-white/5 rounded-full flex items-center justify-center mb-6 border border-white/10 overflow-hidden relative z-10 backdrop-blur-sm shadow-lg">
                            <img loading="lazy" decoding="async" src="assets/images/Logos/lumin led logo.png" alt="Luminal LED Logo" class="w-3/4 h-3/4 object-contain transition-transform duration-500 group-hover:scale-110" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span class="hidden text-brand-dark font-black text-xl">LUMIN LED</span>
                        </div>
                        <h4 class="text-2xl font-black font-heading text-white mb-2 relative z-10">LUMIN LED</h4>
                        <p class="text-brand-light text-sm font-medium mb-4 relative z-10">Shop standard LED Video Walls online.</p>
                        <span class="inline-flex items-center gap-1 text-white font-bold text-[10px] uppercase tracking-widest mt-auto relative z-10 group-hover:text-brand-red transition-colors">
                            Visit Store <i class="ph-bold ph-arrow-up-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= 9. THE STANDARD (SYNCED SCROLL & SWIPE ON MOBILE) ================= -->
        <!-- MOVED AS REQUESTED TO AFTER THE SISTER BRANDS SECTION -->
        <section id="features" class="bg-brand-surface relative border-t border-brand-light/30 py-12 lg:py-32 overflow-hidden flex flex-col justify-center">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                    
                    <!-- Left Title Side -->
                    <div class="lg:col-span-5 relative z-[50]">
                        <div class="relative w-max mb-3 md:mb-6 reveal-up">
                            <h2 class="text-brand-red font-bold tracking-[0.15em] uppercase text-[10px] md:text-xs">The Standard</h2>
                            <div class="absolute -top-3 -right-16 md:-right-24 w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-brand-red"></div>
                            <div class="absolute -top-6 -right-24 md:-right-36 w-7 h-7 md:w-9 md:h-9 rounded-full border border-brand-red/30"></div>
                        </div>

                        <h3 class="text-[2.2rem] md:text-[3rem] lg:text-[4.5rem] xl:text-[5rem] font-black tracking-tight font-heading leading-[1.1] mb-4 lg:mb-8 text-brand-dark reveal-up">
                            Engineered<br>Without<br><span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action block sm:inline-block mt-1 sm:mt-0">Compromise.</span>
                        </h3>
                        
                        <p class="text-brand-slate font-medium text-sm md:text-base lg:text-lg leading-[1.6] mb-6 lg:mb-10 reveal-up max-w-[400px]">
                            Every FineDots display system is crafted with absolute precision, utilizing commercial-grade components designed to outlast the competition.
                        </p>
                    </div>

                    <!-- Right Side: Native Swipe Grid on Mobile, Grid on Desktop -->
                    <div class="lg:col-span-7 w-full pb-4" id="features-wrapper">
                        <div class="flex lg:grid lg:grid-cols-2 gap-6 lg:gap-8 w-full px-6 lg:px-0 pt-2 pb-8 items-center overflow-x-auto lg:overflow-x-visible no-scrollbar snap-x snap-mandatory" id="mobile-cards-track">
                            
                            <!-- Card 1 -->
                            <div class="w-[85vw] md:w-[400px] lg:w-auto flex-none shrink-0 snap-center bg-white p-6 lg:p-10 rounded-[2rem] border border-brand-light/30 shadow-glass hover-card-depth flex flex-col items-start relative overflow-hidden group reveal-up">
                                <div class="absolute -right-6 -bottom-6 text-[8rem] text-brand-dark/5 transition-transform group-hover:scale-110 group-hover:-rotate-12 duration-500 z-0"><i class="ph-fill ph-sparkle"></i></div>
                                <div class="w-12 h-12 lg:w-14 lg:h-14 bg-brand-dark rounded-2xl flex items-center justify-center mb-5 lg:mb-6 text-white text-xl lg:text-2xl shadow-lg relative z-10"><i class="ph-bold ph-sparkle"></i></div>
                                <h4 class="text-xl lg:text-2xl font-black text-brand-dark mb-2 lg:mb-3 font-heading relative z-10 whitespace-normal">Unmatched Reliability</h4>
                                <p class="text-sm font-medium text-brand-slate leading-relaxed relative z-10 whitespace-normal text-wrap">Industry-leading pixel pitch and extreme refresh rates for completely seamless viewing.</p>
                            </div>
                            
                            <!-- Card 2 -->
                            <div class="w-[85vw] md:w-[400px] lg:w-auto flex-none shrink-0 snap-center bg-brand-surface p-6 lg:p-10 rounded-[2rem] border border-brand-light/30 shadow-glass hover-card-depth flex flex-col items-start relative overflow-hidden group reveal-up lg:translate-y-8">
                                <div class="absolute -right-6 -bottom-6 text-[8rem] text-brand-dark/5 transition-transform group-hover:scale-110 group-hover:-rotate-12 duration-500 z-0"><i class="ph-fill ph-cloud-rain"></i></div>
                                <div class="w-12 h-12 lg:w-14 lg:h-14 bg-brand-dark rounded-2xl flex items-center justify-center mb-5 lg:mb-6 text-white text-xl lg:text-2xl shadow-lg relative z-10"><i class="ph-bold ph-cloud-rain"></i></div>
                                <h4 class="text-xl lg:text-2xl font-black text-brand-dark mb-2 lg:mb-3 font-heading relative z-10 whitespace-normal">Weatherproof</h4>
                                <p class="text-sm font-medium text-brand-slate leading-relaxed relative z-10 whitespace-normal text-wrap">IP65+ rated outdoor solutions built to withstand extreme temperatures, dust, and heavy rain.</p>
                            </div>
                            
                            <!-- Card 3 -->
                            <div class="w-[85vw] md:w-[400px] lg:w-auto flex-none shrink-0 snap-center bg-white p-6 lg:p-10 rounded-[2rem] border border-brand-light/30 shadow-glass hover-card-depth flex flex-col items-start relative overflow-hidden group reveal-up">
                                <div class="absolute -right-6 -bottom-6 text-[8rem] text-brand-dark/5 transition-transform group-hover:scale-110 group-hover:-rotate-12 duration-500 z-0"><i class="ph-fill ph-wrench"></i></div>
                                <div class="w-12 h-12 lg:w-14 lg:h-14 bg-brand-dark rounded-2xl flex items-center justify-center mb-5 lg:mb-6 text-white text-xl lg:text-2xl shadow-lg relative z-10"><i class="ph-bold ph-wrench"></i></div>
                                <h4 class="text-xl lg:text-2xl font-black text-brand-dark mb-2 lg:mb-3 font-heading relative z-10 whitespace-normal">Turnkey Delivery</h4>
                                <p class="text-sm font-medium text-brand-slate leading-relaxed relative z-10 whitespace-normal text-wrap">Comprehensive service starting from structural engineering to final installation.</p>
                            </div>
                            
                            <!-- Card 4 -->
                            <div class="w-[85vw] md:w-[400px] lg:w-auto flex-none shrink-0 snap-center bg-brand-dark text-white p-6 lg:p-10 rounded-[2rem] border border-brand-dark shadow-[0_20px_50px_-10px_rgba(0,0,0,0.3)] hover-card-depth flex flex-col items-start relative overflow-hidden group reveal-up lg:translate-y-8">
                                <div class="absolute -right-6 -bottom-6 text-[8rem] text-white/5 transition-transform group-hover:scale-110 group-hover:-rotate-12 duration-500 z-0"><i class="ph-fill ph-clock-counter-clockwise"></i></div>
                                <div class="w-12 h-12 lg:w-14 lg:h-14 bg-brand-red rounded-2xl flex items-center justify-center mb-5 lg:mb-6 text-white text-xl lg:text-2xl shadow-[0_0_20px_rgba(190,5,9,0.4)] relative z-10"><i class="ph-bold ph-clock-counter-clockwise"></i></div>
                                <h4 class="text-xl lg:text-2xl font-black text-white mb-2 lg:mb-3 font-heading relative z-10 whitespace-normal"> Customer First</h4>
                                <p class="text-sm font-medium text-brand-light leading-relaxed relative z-10 whitespace-normal text-wrap">Customer-focused support backed by a passionate and experienced team.</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 10. MAIN CTA SECTION ================= -->
        <section id="contact" class="py-16 lg:py-20 relative bg-brand-dark overflow-hidden text-center z-20">
            
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[120%] bg-brand-red/20 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen"></div>
                <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[120%] bg-brand-red/10 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen" style="animation-delay: 2s;"></div>
                
                <!-- Abstract Grid Pattern -->
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <!-- Infinite Text Marquee Background -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>COMMAND ATTENTION</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>COMMAND ATTENTION</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-20 flex flex-col items-center">
                <i class="ph-bold ph-paper-plane-tilt text-3xl lg:text-5xl text-brand-red mb-4 lg:mb-6 animate-bounce"></i>
                <div class="reveal-heading overflow-hidden mb-4">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tighter leading-[1] font-heading transform translate-y-0">
                        Command <br><span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Attention.</span>
                    </h2>
                    
                </div>
                <p class="text-sm md:text-base lg:text-xl text-white/80 mb-6 lg:mb-8 font-medium max-w-xl leading-relaxed reveal-up drop-shadow-md">
                    Partner with India's leading visual technology experts. Let's build something extraordinary together.
                </p>
                
                <a href="/contact" class="bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-[10px] lg:text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3 reveal-up relative z-20">
                    Initiate Project <i class="ph-bold ph-arrow-right text-lg lg:text-xl"></i>
                </a>
            </div>
        </section>

        <!-- ================= 11. SMALL CTA (JOIN US) ================= -->
        <section class="bg-[#fef2f2] py-12 border-t border-brand-red/10 relative z-30">
            <div class="max-w-5xl mx-auto px-6 text-center flex flex-col md:flex-row items-center justify-between gap-6 reveal-up">
                <div class="text-center md:text-left">
                    <h3 class="text-xl md:text-2xl font-black text-brand-dark font-heading tracking-tight">Interested in joining our team?</h3>
                    <p class="text-brand-slate text-sm font-medium mt-1">Explore career opportunities and grow with FineDots.</p>
                </div>
                <a href="/join" class="shrink-0 border-2 border-brand-dark text-brand-dark px-8 py-3 rounded-full font-bold text-[11px] uppercase tracking-widest hover:bg-brand-dark hover:text-white transition-all duration-300">
                    Join Us Today
                </a>
            </div>
        </section>

        <!-- ================= DYNAMIC FOOTER ================= -->
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </main>

    <!-- =========================================================================
         SCRIPT SECTION: GSAP Engine, Custom Logic
         ========================================================================= -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>
    <script>
        // -----------------------------------------------------------------
        // 1. Safe Custom Text Splitter & Grid Populator
        // -----------------------------------------------------------------
        function initTextReveal() {
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.95);
            // Safe heading reveal
            fdReveal('.reveal-heading h1, .reveal-heading h3, .reveal-heading h2', function (elem) { return elem.parentElement; }, { transform: "translateY(100%)" }, { transform: "translateY(0%)", duration: 0.8, ease: "power3.out" }, 0.90);
        }

        // The LED module (#dots-svg) is part of the HTML now: an SVG pattern draws the same
        // 25 x 25 housings and emitters, so nothing has to be built here before it shows.

        // -----------------------------------------------------------------
        // City hero: six interactive LED screens
        //    Mouse: hovering a screen lights it up (only that one); click opens its page.
        //    Touch: the first tap lights the screen up and keeps it lit; tapping it again opens
        //    the page; tapping another screen or anywhere else resets it. A swipe never fires a
        //    click, so scrolling over the city does nothing. Keyboard: focus lights it up, Enter opens.
        // -----------------------------------------------------------------
        function initCityScreens() {
            const screens = Array.from(document.querySelectorAll('#hero .scr'));
            if (!screens.length) return;
            let active = null, lastPointer = 'mouse';
            const loadArt = (el) => el.querySelectorAll('img[data-src]').forEach((img) => { img.src = img.dataset.src; img.removeAttribute('data-src'); });
            // Billboard advert video: only the poster and the video's first bytes load when the page is
            // idle; the clip itself streams when the billboard is activated. It plays (muted, looping)
            // only while that screen is active and the hero is on screen, and goes back to its first
            // frame once the screen has faded back to its default design.
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let heroOnScreen = true;
            const prepVideo = (v, full) => {
                if (v.dataset.poster) { v.poster = v.dataset.poster; v.removeAttribute('data-poster'); }
                const sources = v.querySelectorAll('source[data-src]');
                if (sources.length) { sources.forEach((s) => { s.src = s.dataset.src; s.removeAttribute('data-src'); }); v.preload = full ? 'auto' : 'metadata'; v.load(); }
                else if (full && v.preload !== 'auto') v.preload = 'auto';
            };
            // Playback speed per screen, keyed by its unique scr--* class (not its title: two screens
            // are both "Outdoor Video Walls"). scr--outdoor (top-left Digital Out-of-Home billboard, jewellery advert) plays at 3x
            // through playbackRate only, so the clip itself is unchanged. scr--indoor (centre-right Outdoor Video Walls) and scr--3d (Indoor Video Walls) play at 1x, as do scr--curved (Curved Display), scr--vehicle (Vehicle Advertising) and scr--creative (Creative Displays).
            const SPEED = { 'scr--outdoor': 3, 'scr--3d': 1, 'scr--vehicle': 1, 'scr--creative': 1, 'scr--curved': 1, 'scr--indoor': 1 };
            const speedOf = (el) => { for (const k in SPEED) if (el.classList.contains(k)) return SPEED[k]; return 1; };
            const setSpeed = (v, r) => {
                v.defaultPlaybackRate = r; v.playbackRate = r;
                if (!v.fdRate) { v.fdRate = r; v.addEventListener('loadedmetadata', () => { v.defaultPlaybackRate = v.fdRate; v.playbackRate = v.fdRate; }); }
            };
            const playVideo = (el) => {
                const v = el && el.querySelector('video');
                if (!v || reduceMotion || !heroOnScreen) return;
                prepVideo(v, true);
                setSpeed(v, speedOf(el));
                const p = v.play(); if (p && p.catch) p.catch(() => {});
            };
            const stopVideo = (el) => {
                const v = el && el.querySelector('video');
                if (!v) return;
                v.pause();
                clearTimeout(v.fdReset);
                v.fdReset = setTimeout(() => { if (active !== el) { try { v.currentTime = 0; } catch (e) {} } }, 460);
            };
            const activate = (el) => {
                if (active === el) return;
                // Phones: the lit display's play button hides at once; it comes back (glowing) when the display resets.
                if (active) { active.classList.remove('is-active'); stopVideo(active); if (active.fdPlay) active.fdPlay.classList.remove('is-hidden'); }
                active = el;
                if (el) { if (el.fdPlay) el.fdPlay.classList.add('is-hidden'); loadArt(el); el.classList.add('is-active'); playVideo(el); }
            };
            if ('IntersectionObserver' in window) {
                new IntersectionObserver((entries) => {
                    heroOnScreen = entries[0].isIntersecting;
                    const v = active && active.querySelector('video');
                    if (!v) return;
                    if (heroOnScreen) playVideo(active); else v.pause();
                }).observe(document.getElementById('hero'));
            }
            document.addEventListener('pointerdown', (e) => {
                lastPointer = e.pointerType || 'mouse';
                if (lastPointer !== 'mouse' && active && !active.contains(e.target)) activate(null);
            }, { passive: true, capture: true });
            screens.forEach((el) => {
                // Whether the screen was already lit before this tap (a tap also focuses it).
                el.addEventListener('pointerdown', () => { el.fdWasActive = el.classList.contains('is-active'); }, { passive: true });
                el.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') activate(el); });
                el.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse' && active === el) activate(null); });
                el.addEventListener('focus', () => activate(el));
                el.addEventListener('blur', () => { if (active === el) activate(null); });
                el.addEventListener('click', (e) => {
                    if (lastPointer === 'mouse') return;
                    // First tap lights the screen up; a second tap on the lit screen opens its page.
                    if (!el.fdWasActive) {
                        e.preventDefault();
                        activate(el);
                    }
                });
            });
            // Hover artwork (about 150 KB in all, plus the billboard video's poster) is fetched once the page is idle, never before the
            // first render; a screen that is lit up earlier fetches its own image straight away.
            const preload = () => screens.forEach((el) => { loadArt(el); el.querySelectorAll('video').forEach((v) => prepVideo(v, false)); });
            const idle = () => ('requestIdleCallback' in window) ? requestIdleCallback(preload, { timeout: 4000 }) : setTimeout(preload, 1500);
            if (document.readyState === 'complete') idle(); else window.addEventListener('load', idle, { once: true });
        }

        // -----------------------------------------------------------------
        // 2. Progressive page animations
        // -----------------------------------------------------------------
        function pauseOffscreenAnimations() {
            if (!('IntersectionObserver' in window)) return;
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => entry.target.classList.toggle('fd-offscreen', !entry.isIntersecting));
            }, { rootMargin: '200px 0px' });
            ['#hero', '#led-showcase', '#integrations', '#trust', '#contact'].forEach((selector) => {
                const section = document.querySelector(selector);
                if (section) observer.observe(section);
            });
        }

        // -----------------------------------------------------------------
        // Client Trust reviews: automatic float + arrows (desktop/tablet) + swipe (touch)
        // -----------------------------------------------------------------
        // One logical position (`pos`, px the track has moved left) drives everything:
        //  - auto float adds the same speed the CSS marquee had (half the track per 50s);
        //  - an arrow click or a swipe release eases `pos` to a card-aligned target;
        //  - a touch drag sets `pos` straight from the finger.
        // The track holds two identical blocks, so the drawn offset is `pos` modulo one block
        // (+gap) and the loop is seamless both ways. One rAF loop runs, only while it has work
        // and the section is on screen. Any interaction pauses the float; it resumes, from where
        // it is, after 5s without interaction and while nothing is hovered or touched.
        function initReviewsCarousel() {
            const root = document.getElementById('reviews-carousel');
            const viewport = document.getElementById('reviews-track-viewport');
            const track = viewport && viewport.querySelector('.marquee-content');
            const blocks = track ? Array.from(track.children).filter(el => el.nodeType === 1) : [];
            if (!root || !track || blocks.length < 2) return;

            const LOOP_SECONDS = 50;          // same as the CSS marquee (scroll-left 50s linear)
            const IDLE_MS = 5000;             // resume after this much inactivity
            const RAMP_MS = 700;              // ease the float back in, so it never lurches
            const SNAP_MS = 520;
            const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

            let loop = 0, step = 0, cardW = 0, viewW = 0;
            let pos = 0, speed = 0;          // speed: px per ms at full float
            let anim = null;                  // { from, to, start, dur }
            let drag = null;
            let hovering = false, focused = false, onScreen = true, held = false;
            let lastInteraction = -Infinity, resumeAt = 0;
            let rafId = 0, lastTs = 0;

            const mod = (n, m) => ((n % m) + m) % m;
            const easeOutCubic = t => 1 - Math.pow(1 - t, 3);

            function measure() {
                const oldLoop = loop;
                loop = blocks[1].offsetLeft - blocks[0].offsetLeft;
                const cards = blocks[0].children;
                cardW = cards[0] ? cards[0].offsetWidth : loop;
                step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : loop;
                viewW = viewport.clientWidth;
                speed = loop / (LOOP_SECONDS * 1000);
                if (oldLoop && loop && oldLoop !== loop) {
                    // Keep the same place in the reviews when card sizes change (resize / rotate).
                    const k = loop / oldLoop;
                    pos *= k;
                    if (anim) { anim.from *= k; anim.to *= k; }
                }
            }

            // A "readable" position puts one card in the middle of the viewport.
            const alignBase = () => cardW / 2 - viewW / 2;
            const snapIndex = p => Math.round((p - alignBase()) / step);
            const snapPos = i => alignBase() + i * step;

            function render() {
                track.style.transform = 'translate3d(' + (-mod(pos, loop)).toFixed(2) + 'px,0,0)';
            }

            const autoAllowed = () => !reduceMotionQuery.matches && !hovering && !focused && !held && !drag && !anim;
            const idleDone = now => now - lastInteraction >= IDLE_MS;
            const needsFrames = () => onScreen && (anim || (autoAllowed() && !document.hidden));

            function frame(ts) {
                rafId = 0;
                const now = performance.now();
                const dt = lastTs ? Math.min(ts - lastTs, 50) : 0; // clamp: no jump after a stall
                lastTs = ts;
                if (anim) {
                    const t = Math.min(1, (now - anim.start) / anim.dur);
                    pos = anim.from + (anim.to - anim.from) * easeOutCubic(t);
                    if (t >= 1) { pos = anim.to; anim = null; }
                    render();
                } else if (autoAllowed()) {
                    if (idleDone(now)) {
                        if (!resumeAt) resumeAt = now;
                        const ramp = Math.min(1, (now - resumeAt) / RAMP_MS);
                        pos += speed * dt * ramp * ramp;
                        render();
                    } else {
                        // Waiting out the inactivity window: sleep until it ends instead of spinning.
                        lastTs = 0;
                        scheduleWake(lastInteraction + IDLE_MS - now);
                        return;
                    }
                }
                kick();
            }

            let wakeTimer = 0;
            function scheduleWake(ms) {
                clearTimeout(wakeTimer);
                wakeTimer = setTimeout(() => { wakeTimer = 0; kick(); }, Math.max(0, ms) + 16);
            }

            function kick() {
                if (rafId || !needsFrames()) { if (!rafId) lastTs = 0; return; }
                rafId = requestAnimationFrame(frame);
            }

            function touchInteraction() {
                lastInteraction = performance.now();
                resumeAt = 0;
                scheduleWake(IDLE_MS);
            }

            function goTo(target, dur) {
                if (reduceMotionQuery.matches || dur <= 0) {
                    anim = null; pos = target; render(); kick(); return;
                }
                anim = { from: pos, to: target, start: performance.now(), dur };
                kick();
            }

            function navigate(dir) {
                touchInteraction();
                // Rapid clicks stack from the target already on its way, never from mid-flight,
                // so each click is exactly one card and nothing overlaps.
                const base = anim ? snapIndex(anim.to) : snapIndex(pos);
                goTo(snapPos(base + dir), SNAP_MS);
            }

            // ---- Arrows (desktop / tablet) ----
            const prev = root.querySelector('.reviews-carousel-prev');
            const next = root.querySelector('.reviews-carousel-next');
            if (prev) prev.addEventListener('click', () => navigate(-1));
            if (next) next.addEventListener('click', () => navigate(1));
            [prev, next].forEach(btn => btn && btn.addEventListener('keydown', e => {
                if (e.key === 'ArrowLeft') { e.preventDefault(); navigate(-1); prev && prev.focus(); }
                else if (e.key === 'ArrowRight') { e.preventDefault(); navigate(1); next && next.focus(); }
            }));

            // ---- Review detail view open: hold the float; resume after the usual idle time ----
            root.addEventListener('fd-review-hold', e => { held = !!e.detail; if (!held) { touchInteraction(); kick(); } });

            // ---- Hover pause (real mouse only, so a tap never leaves a sticky "hover") ----
            root.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { hovering = true; resumeAt = 0; } });
            root.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') { hovering = false; resumeAt = 0; kick(); } });

            // Keyboard users: hold the float while an arrow has keyboard focus.
            root.addEventListener('focusin', e => { focused = !!(e.target.matches && e.target.matches(':focus-visible')); resumeAt = 0; });
            root.addEventListener('focusout', () => { focused = false; resumeAt = 0; kick(); });

            // ---- Touch / pen drag ----
            // touch-action: pan-y leaves vertical scrolling to the browser; we only take a gesture
            // once it is clearly horizontal. Touch pointers are implicitly captured by the element
            // they started on, and their events bubble here, so no explicit capture is needed.
            viewport.addEventListener('pointerdown', e => {
                if (e.pointerType === 'mouse' || !e.isPrimary) return;
                touchInteraction();
                anim = null;                       // stop exactly where it is, under the finger
                drag = { id: e.pointerId, x: e.clientX, y: e.clientY, startPos: pos, decided: false, horizontal: false, samples: [{ t: e.timeStamp, x: e.clientX }] };
                root.classList.add('is-touching');
            });
            viewport.addEventListener('pointermove', e => {
                if (!drag || e.pointerId !== drag.id) return;
                const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
                if (!drag.decided) {
                    if (Math.abs(dx) < 6 && Math.abs(dy) < 6) return;
                    drag.decided = true;
                    drag.horizontal = Math.abs(dx) > Math.abs(dy);
                    if (!drag.horizontal) { endDrag(false); return; }
                    root.classList.add('is-dragging');
                }
                pos = drag.startPos - dx;
                drag.samples.push({ t: e.timeStamp, x: e.clientX });
                if (drag.samples.length > 6) drag.samples.shift();
                render();
                lastInteraction = performance.now();
            });
            function endDrag(settle, e) {
                const d = drag;
                drag = null;
                root.classList.remove('is-dragging', 'is-touching');
                touchInteraction();
                if (!d || !settle) { kick(); return; }
                if (!d.horizontal) { goTo(snapPos(snapIndex(pos)), SNAP_MS); return; } // a tap: settle on the nearest card
                // Release velocity from the last ~100ms of movement (px/ms, + = finger moving right).
                const s = d.samples, lastS = s[s.length - 1];
                let firstS = s[0];
                for (let i = s.length - 1; i >= 0; i--) { if (lastS.t - s[i].t > 100) break; firstS = s[i]; }
                const v = lastS.t > firstS.t ? (lastS.x - firstS.x) / (lastS.t - firstS.t) : 0;
                const startIdx = snapIndex(d.startPos);
                let idx = snapIndex(pos - v * 180);                       // project the fling a little
                const moved = d.startPos - pos;                           // + = moved towards next
                if (idx === startIdx && Math.abs(v) > 0.35) idx += v < 0 ? 1 : -1;   // quick flick
                else if (idx === startIdx && Math.abs(moved) > step * 0.18) idx += moved > 0 ? 1 : -1;
                const target = snapPos(idx);
                const dist = Math.abs(target - pos);
                goTo(target, Math.max(260, Math.min(SNAP_MS, dist / Math.max(Math.abs(v), 0.6) * 2.2)));
            }
            viewport.addEventListener('pointerup', e => { if (drag && e.pointerId === drag.id) endDrag(true, e); });
            viewport.addEventListener('pointercancel', e => { if (drag && e.pointerId === drag.id) endDrag(drag.horizontal, e); });
            // Do not let a horizontal drag start a native image/text drag.
            viewport.addEventListener('dragstart', e => e.preventDefault());

            // ---- Visibility: no frames while the section is off screen or the tab is hidden ----
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(entries => {
                    onScreen = entries[0].isIntersecting;
                    if (onScreen) kick();
                }, { rootMargin: '200px 0px' }).observe(viewport);
            }
            document.addEventListener('visibilitychange', () => { lastTs = 0; kick(); });
            if (reduceMotionQuery.addEventListener) reduceMotionQuery.addEventListener('change', () => { resumeAt = 0; kick(); });

            let resizeRaf = 0;
            window.addEventListener('resize', () => {
                if (resizeRaf) return;
                resizeRaf = requestAnimationFrame(() => { resizeRaf = 0; measure(); render(); });
            }, { passive: true });

            // ---- Start: take over from the CSS marquee at the exact point it has reached ----
            measure();
            if (!loop || !step) return;
            const m = getComputedStyle(track).transform;
            if (m && m !== 'none') {
                const parts = m.match(/matrix(3d)?\(([^)]+)\)/);
                if (parts) {
                    const v = parts[2].split(',').map(parseFloat);
                    pos = -(parts[1] ? v[12] : v[4]) || 0;
                }
            }
            root.classList.add('is-js');
            render();
            kick();
        }

        document.addEventListener('DOMContentLoaded', () => {
            pauseOffscreenAnimations();
            initReviewsCarousel();
            initCityScreens();
            initTextReveal();
            initScrollAnimations();

            // Background particles start once the page has loaded and the browser is idle,
            // on every screen size (see initParticles).
            const startParticles = () => ('requestIdleCallback' in window) ? requestIdleCallback(initParticles, { timeout: 1500 }) : setTimeout(initParticles, 200);
            if (document.readyState === 'complete') startParticles(); else window.addEventListener('load', startParticles, { once: true });
        });

        // -----------------------------------------------------------------
        // 3. HTML5 Canvas Particle System (Background)
        //    Runs on every screen size, phones included. It used to start only when the
        //    window was at least 768px wide at page load, which is why it showed when a
        //    desktop window was narrowed but never on a real phone.
        //    - Same particles, colours, density (one per 9,000 px²) and lines as before.
        //    - Starts after the page has loaded, so it never delays the first render.
        //    - Phones/tablets (touch screens or < 768px) draw at ~30 fps; desktop as before.
        //    - Pauses while the hero is off screen or the tab is hidden.
        //    - Skipped when the visitor has asked the system for reduced motion.
        //    - Drawn at the screen's pixel density (max 2x) so it is sharp on phones.
        // -----------------------------------------------------------------
        function initParticles() {
            const canvas = document.getElementById('particle-canvas');
            if (!canvas || !canvas.getContext) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            const lowPower = window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 768;
            const frameInterval = lowPower ? 1000 / 30 : 0;
            let particlesArray = [];
            let W = 0, H = 0;
            let mouse = { x: null, y: null, radius: 100 };
            window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; }, { passive: true });

            // Same size as before (the window), shown at that CSS size and drawn at the
            // screen's pixel density so the dots and lines stay sharp on phones.
            function sizeCanvas() {
                W = Math.max(1, window.innerWidth);
                H = Math.max(1, window.innerHeight);
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                canvas.width = Math.round(W * dpr);
                canvas.height = Math.round(H * dpr);
                canvas.style.width = W + 'px';
                canvas.style.height = H + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }
            class Particle {
                constructor(x, y, directionX, directionY, size, color) {
                    this.x = x; this.y = y; this.directionX = directionX; this.directionY = directionY; this.size = size; this.color = color;
                }
                draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false); ctx.fillStyle = this.color; ctx.fill(); }
                update() {
                    if (this.x > W || this.x < 0) this.directionX = -this.directionX;
                    if (this.y > H || this.y < 0) this.directionY = -this.directionY;
                    if (mouse.x !== null) {
                        let dx = mouse.x - this.x, dy = mouse.y - this.y, distance = Math.sqrt(dx*dx + dy*dy);
                        if (distance < mouse.radius + this.size) {
                            if (mouse.x < this.x && this.x < W - this.size * 10) this.x += 1;
                            if (mouse.x > this.x && this.x > this.size * 10) this.x -= 1;
                            if (mouse.y < this.y && this.y < H - this.size * 10) this.y += 1;
                            if (mouse.y > this.y && this.y > this.size * 10) this.y -= 1;
                        }
                    }
                    this.x += this.directionX; this.y += this.directionY; this.draw();
                }
            }
            function init() {
                particlesArray = []; let numberOfParticles = (H * W) / 9000;
                for (let i = 0; i < numberOfParticles; i++) {
                    let size = (Math.random() * 2) + 1;
                    let x = (Math.random() * ((W - size * 2) - (size * 2)) + size * 2), y = (Math.random() * ((H - size * 2) - (size * 2)) + size * 2);
                    let directionX = (Math.random() * 0.4) - 0.2, directionY = (Math.random() * 0.4) - 0.2;
                    particlesArray.push(new Particle(x, y, directionX, directionY, size, 'rgba(190, 5, 9, 0.3)'));
                }
            }
            function connect() {
                const maxDistance = (W / 10) * (H / 10);
                ctx.lineWidth = 1;
                for (let a = 0; a < particlesArray.length; a++) {
                    for (let b = a; b < particlesArray.length; b++) {
                        let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x)) + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                        if (distance < maxDistance) {
                            let opacityValue = 1 - (distance / 10000); ctx.strokeStyle = 'rgba(190, 5, 9,' + opacityValue * 0.2 + ')';
                            ctx.beginPath(); ctx.moveTo(particlesArray[a].x, particlesArray[a].y); ctx.lineTo(particlesArray[b].x, particlesArray[b].y); ctx.stroke();
                        }
                    }
                }
            }

            let frameId = 0, lastFrame = 0, heroVisible = true;
            function animate(now) {
                frameId = requestAnimationFrame(animate);
                // ~30 fps on phones: the particles move 0.2px per frame, so on a 30 fps step
                // they move twice as far to keep the same speed as on desktop.
                if (frameInterval) {
                    if (now - lastFrame < frameInterval - 2) return;
                    lastFrame = now;
                }
                const steps = frameInterval ? 2 : 1;
                ctx.clearRect(0, 0, W, H);
                for (let i = 0; i < particlesArray.length; i++) {
                    for (let s = 1; s < steps; s++) { particlesArray[i].x += particlesArray[i].directionX; particlesArray[i].y += particlesArray[i].directionY; }
                    particlesArray[i].update();
                }
                connect();
            }
            function syncLoop() {
                const shouldRun = heroVisible && !document.hidden;
                if (shouldRun && !frameId) { frameId = requestAnimationFrame(animate); }
                else if (!shouldRun && frameId) { cancelAnimationFrame(frameId); frameId = 0; }
            }
            // Re-layout only when the size really changes: on phones, showing/hiding the
            // address bar while scrolling fires resize events and must not reshuffle the particles.
            let resizeTimer = 0;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    if (Math.abs(window.innerWidth - W) < 2 && Math.abs(window.innerHeight - H) < 120) return;
                    sizeCanvas(); init();
                }, 150);
            }, { passive: true });

            sizeCanvas(); init(); syncLoop();
            if ('IntersectionObserver' in window) {
                new IntersectionObserver((entries) => { heroVisible = entries[0].isIntersecting; syncLoop(); }).observe(canvas);
            }
            document.addEventListener('visibilitychange', syncLoop);
        }

        // -----------------------------------------------------------------
        // Who We Are: discrete reveal-and-lock card stack
        // -----------------------------------------------------------------
        // One scroll gesture (wheel notch or trackpad swipe, touch swipe, or arrow / Page / Space key)
        // moves exactly one card. A started card always finishes its move (no scroll scrubbing), and
        // the next gesture is only taken once it has locked. The page is held at one resting position
        // while the section is active, worked out from the real viewport, the navbar and the floating
        // buttons, so the whole active card is always on screen. After the last card (or before the
        // first) the next gesture scrolls the page as normal, and the scrollbar, links and Home/End
        // always work, so the page is never trapped.
        function initWhoWeAreStack() {
            const section = document.getElementById('about');
            const wrap = document.getElementById('stack-cards-wrapper');
            const title = section && section.querySelector('.pinned-title-wrapper');
            const cards = [1, 2, 3].map(n => document.getElementById('stack-card-' + n)).filter(Boolean);
            if (!section || !wrap || !title || cards.length !== 3) return;

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const DURATION = reduceMotion ? 0.01 : 0.65;          // seconds per card / per snap
            const EASE = 'power3.out';
            const LAST = cards.length - 1;
            // The stacked look of the cards behind the active one, as in the original design.
            const STACKED = [
                { scale: 0.9, opacity: 0.5, yPercent: -5 },
                { scale: 0.95, opacity: 0.5, yPercent: -2 },
                { scale: 1, opacity: 1, yPercent: 0 }
            ];
            const LOCKED = { scale: 1, opacity: 1, yPercent: 0, y: 0 };
            const header = document.getElementById('header');
            const html = document.documentElement;
            const coarse = window.matchMedia('(pointer: coarse)').matches;
            let baseH = 0, contentMin = 0;  // card height from the design, and what its text needs
            function measure() {
                wrap.style.height = '';
                baseH = wrap.offsetHeight;
                contentMin = Math.max(...cards.map(c => {
                    const cs = getComputedStyle(c);
                    return c.firstElementChild.nextElementSibling.offsetHeight + parseFloat(cs.paddingTop) + parseFloat(cs.paddingBottom) + 8;
                }));
            }
            measure();

            let active = 0;            // index of the card on top
            let engaged = false;       // page is held at the resting position
            let animating = false;     // a card (or the snap) is still moving
            let rest = 0;              // resting scrollY
            let snapTween = null;
            let programmaticScroll = false;
            let lastY = window.scrollY, scrollDir = 0;
            let lastWheelTime = 0, lastWheelAbs = 0, animEndTime = 0;
            let lastTouchTime = 0;

            // Cards 2 and 3 start out of view; the classes on them stop a flash before the script runs.
            cards.forEach((card, i) => {
                card.style.translate = 'none';
                if (i === 0) { gsap.set(card, LOCKED); card.dataset.state = 'locked'; }
                else { gsap.set(card, { ...LOCKED, yPercent: 120, visibility: 'hidden' }); card.dataset.state = 'waiting'; }
            });
            section.classList.add('fd-stack-ready');

            const setState = (card, s) => { card.dataset.state = s; };

            // Card positions with no animation (used when the section is off screen or on resize).
            function applyIndex(index) {
                gsap.killTweensOf(cards);
                active = index;
                cards.forEach((card, i) => {
                    if (i < index) { gsap.set(card, { ...STACKED[i], y: 0, visibility: 'visible' }); setState(card, 'stacked'); }
                    else if (i === index) { gsap.set(card, { ...LOCKED, visibility: 'visible' }); setState(card, 'locked'); }
                    else { gsap.set(card, { ...LOCKED, yPercent: 120, visibility: 'hidden' }); setState(card, 'waiting'); }
                });
            }

            // How far below its resting place a card starts, so it rises from the bottom of the screen.
            function offscreenY() {
                const r = wrap.getBoundingClientRect();
                return Math.max(r.height * 1.2, window.innerHeight - r.top + 24);
            }

            // Floating Contact button and SalesIQ launcher, when they sit over the card column.
            function floatTop(cardRect) {
                let top = Infinity;
                ['floating-toggle', 'zsiq_float'].forEach(id => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const r = el.getBoundingClientRect();
                    if (!r.width || !r.height) return;
                    if (r.left < cardRect.right && r.right > cardRect.left) top = Math.min(top, r.top);
                });
                return top;
            }

            // Resting scroll position: the heading and the card together when they fit, otherwise the
            // whole card between the navbar and the bottom (heading allowed to go above the screen).
            function computeRest() {
                const vh = window.innerHeight;
                const navBottom = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
                const top = navBottom + 12;
                const cardRect = cards[0].getBoundingClientRect();
                const fTop = floatTop(cardRect);
                let bottom = Number.isFinite(fTop) ? Math.min(vh - 16, fTop - 12) : vh - 16;
                let hideFloats = false;
                let h = baseH;
                if (bottom - top < Math.min(h, contentMin)) { bottom = vh - 16; hideFloats = Number.isFinite(fTop); }
                // Very short screens (phones in landscape): the card gets shorter, never the text.
                if (h > bottom - top) h = Math.max(contentMin, Math.floor(bottom - top));
                const want = h === baseH ? '' : h + 'px';
                if (wrap.style.height !== want) wrap.style.height = want;
                const y = window.scrollY;
                const wrapTop = wrap.getBoundingClientRect().top + y;
                const titleTop = title.getBoundingClientRect().top + y;
                const block = wrapTop + h - titleTop;
                let r;
                if (block <= bottom - top) r = titleTop - top - ((bottom - top) - block) / 2;
                else { r = wrapTop + h - bottom; if (wrapTop - r < top) r = wrapTop - top; }
                const max = html.scrollHeight - vh;
                rest = Math.round(Math.max(0, Math.min(max, r)));
                return hideFloats;
            }

            function scrollToRest(instant) {
                if (snapTween) snapTween.kill();
                const from = window.scrollY;
                if (instant || Math.abs(from - rest) < 2) { programmaticScroll = true; window.scrollTo({ top: rest, behavior: 'instant' }); requestAnimationFrame(() => { programmaticScroll = false; }); return Promise.resolve(); }
                programmaticScroll = true;
                // On touch screens this also stops any native fling that is still running.
                if (coarse) html.style.overflow = 'hidden';
                const proxy = { y: from };
                return new Promise(resolve => {
                    snapTween = gsap.to(proxy, {
                        y: rest, duration: DURATION, ease: EASE,
                        onUpdate: () => window.scrollTo({ top: proxy.y, behavior: 'instant' }),
                        onComplete: () => { snapTween = null; if (coarse) html.style.overflow = ''; requestAnimationFrame(() => { programmaticScroll = false; }); resolve(); }
                    });
                });
            }

            function finish() { animating = false; animEndTime = performance.now(); }

            // Enter the section: slide it up (or down) into the resting position and hold it there.
            function engage() {
                engaged = true; animating = true;
                const hide = computeRest();
                document.body.classList.toggle('fd-stack-hide-floats', hide);
                cards[active].dataset.state = 'entering';
                scrollToRest(false).then(() => { setState(cards[active], 'locked'); finish(); });
            }

            function release() {
                engaged = false;
                document.body.classList.remove('fd-stack-hide-floats');
            }

            // Move one card. dir 1 = next card slides up over the stack; -1 = top card slides back down.
            function step(dir) {
                const target = active + dir;
                if (target < 0 || target > LAST) return;
                animating = true;
                if (Math.abs(window.scrollY - rest) > 1) scrollToRest(true);
                const tl = gsap.timeline({ defaults: { duration: DURATION, ease: EASE, overwrite: 'auto' }, onComplete: () => {
                    cards.forEach((c, i) => { if (i > target) { gsap.set(c, { visibility: 'hidden', y: 0, yPercent: 120 }); setState(c, 'waiting'); } });
                    setState(cards[target], 'locked'); if (target > 0) setState(cards[target - 1], 'stacked');
                    active = target; finish();
                } });
                if (dir > 0) {
                    const card = cards[target], prev = cards[active];
                    setState(card, 'entering'); setState(prev, 'stacked');
                    gsap.set(card, { visibility: 'visible', yPercent: 0, y: offscreenY(), scale: 1, opacity: 1 });
                    tl.to(card, { y: 0 }, 0).to(prev, { ...STACKED[active], y: 0 }, 0);
                } else {
                    const card = cards[active], prev = cards[target];
                    setState(card, 'exiting'); setState(prev, 'entering');
                    tl.to(card, { y: offscreenY(), yPercent: 0 }, 0).to(prev, LOCKED, 0);
                }
            }

            // Where the section is relative to the screen.
            function zone() {
                const r = wrap.getBoundingClientRect();
                const vh = window.innerHeight;
                const y = window.scrollY;
                return {
                    // card top has come into view from below, resting position not yet reached
                    above: r.top < vh - 40 && r.bottom > 0 && y < rest - 2,
                    // card bottom is in view again while coming back up from the next section
                    below: r.bottom > 120 && r.top < vh && y > rest + 2,
                    offBelow: r.top > vh,
                    offAbove: r.bottom < 0
                };
            }

            // A gesture: returns true when it was taken here (so the page must not scroll natively).
            function gesture(dir) {
                if (engaged) {
                    if (animating) return true;                       // ignore while a card is moving
                    if ((dir > 0 && active === LAST) || (dir < 0 && active === 0)) { release(); return false; }
                    step(dir); return true;
                }
                if (animating) return true;
                const r = wrap.getBoundingClientRect();
                if (r.top > window.innerHeight || r.bottom < 0) return false;
                computeRest();
                const z = zone();
                if (dir > 0 && z.above) { engage(); return true; }
                if (dir < 0 && z.below) { engage(); return true; }
                return false;
            }

            // Wheel and trackpad. A new gesture is a wheel event after a short pause, or a clearly
            // stronger push during the tail of a trackpad fling; the fling's own tail is ignored.
            window.addEventListener('wheel', e => {
                if (e.defaultPrevented || e.ctrlKey) return;
                if (!e.deltaY || Math.abs(e.deltaY) < Math.abs(e.deltaX)) return;
                const now = performance.now();
                const abs = Math.abs(e.deltaY);
                const fresh = now - lastWheelTime > 200 || (now - animEndTime > 120 && abs > lastWheelAbs * 1.6 && abs > 12);
                lastWheelTime = now; lastWheelAbs = abs;
                const dir = e.deltaY > 0 ? 1 : -1;
                if (engaged) {
                    if (!fresh || animating) { e.preventDefault(); return; }
                    if (gesture(dir)) e.preventDefault();
                    return;
                }
                if (gesture(dir)) e.preventDefault();
            }, { passive: false });

            // Touch: the direction is read from the first move of a swipe. Inside the section the swipe
            // never scrolls the page; it moves one card once it has travelled 24px.
            let touch = null;
            window.addEventListener('touchstart', e => {
                if (e.touches.length !== 1) { touch = null; return; }
                touch = { x: e.touches[0].clientX, y: e.touches[0].clientY, decided: false, captured: false, fired: false };
                lastTouchTime = performance.now();
            }, { passive: true });
            window.addEventListener('touchmove', e => {
                lastTouchTime = performance.now();
                if (!touch || e.defaultPrevented) return;
                const dx = e.touches[0].clientX - touch.x, dy = e.touches[0].clientY - touch.y;
                if (!touch.decided) {
                    if (Math.abs(dy) < 2 && Math.abs(dx) < 2) { if (engaged) e.preventDefault(); return; }
                    touch.decided = true;
                    if (Math.abs(dx) > Math.abs(dy) && !engaged) return;
                    const dir = dy < 0 ? 1 : -1;
                    if (engaged) {
                        if (!animating && ((dir > 0 && active === LAST) || (dir < 0 && active === 0))) { release(); return; }
                        touch.captured = true;
                    } else if (!animating) {
                        computeRest();
                        const z = zone();
                        if ((dir > 0 && z.above) || (dir < 0 && z.below)) { touch.captured = true; touch.fired = true; engage(); }
                    } else touch.captured = true;
                }
                if (!touch.captured) return;
                e.preventDefault();
                if (!touch.fired && engaged && !animating && Math.abs(dy) > 24 && Math.abs(dy) > Math.abs(dx)) {
                    touch.fired = true;
                    gesture(dy < 0 ? 1 : -1);
                }
            }, { passive: false });
            window.addEventListener('touchend', () => { lastTouchTime = performance.now(); touch = null; }, { passive: true });

            // Keyboard: arrows, Page Up/Down and Space move one card while the section is active.
            window.addEventListener('keydown', e => {
                if (e.defaultPrevented || e.altKey || e.ctrlKey || e.metaKey) return;
                const t = e.target;
                if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT|BUTTON|A)$/.test(t.tagName))) return;
                let dir = 0;
                if (e.key === 'ArrowDown' || e.key === 'PageDown' || (e.key === ' ' && !e.shiftKey)) dir = 1;
                else if (e.key === 'ArrowUp' || e.key === 'PageUp' || (e.key === ' ' && e.shiftKey)) dir = -1;
                else if (e.key === 'Home' || e.key === 'End') { if (engaged) release(); return; }
                if (!dir) return;
                if (gesture(dir)) e.preventDefault();
            });

            // Scroll: catches a touch fling that reaches the section, lets the scrollbar or a link
            // take the page away from the section, and resets the cards once they are off screen.
            let ticking = false;
            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => {
                    ticking = false;
                    const y = window.scrollY;
                    if (y !== lastY) scrollDir = y > lastY ? 1 : -1;
                    lastY = y;
                    if (programmaticScroll) return;
                    if (engaged) {
                        if (!animating && Math.abs(y - rest) > 4) release();
                        return;
                    }
                    const z = zone();
                    // A touch fling that carries the page into the section (no touch events arrive
                    // during the fling itself) is caught once the card is well into view.
                    if (performance.now() - lastTouchTime < 1500 && !animating && !z.offAbove && !z.offBelow) {
                        computeRest();
                        const z2 = zone(), r = wrap.getBoundingClientRect();
                        if ((scrollDir > 0 && z2.above && r.top < window.innerHeight * 0.75) ||
                            (scrollDir < 0 && z2.below && r.bottom > window.innerHeight * 0.45)) { engage(); return; }
                    }
                    if (!animating) {
                        if (z.offBelow && active !== 0) applyIndex(0);
                        else if (z.offAbove && active !== LAST) applyIndex(LAST);
                    }
                });
            }, { passive: true });

            // Resize and orientation change: recompute the resting position and keep the card in view.
            let resizeTimer = 0;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                // The browser may move the page itself while resizing; that must not count as leaving.
                if (engaged) programmaticScroll = true;
                resizeTimer = setTimeout(() => {
                    measure();
                    const hide = computeRest();
                    if (engaged) { document.body.classList.toggle('fd-stack-hide-floats', hide); scrollToRest(true); }
                    else programmaticScroll = false;
                }, 150);
            }, { passive: true });

            // Exposed for testing only.
            window.fdWhoWeAre = { get active() { return active; }, get engaged() { return engaged; }, get animating() { return animating; }, get rest() { return rest; } };
        }

        // -----------------------------------------------------------------
        // 4. GSAP Main ScrollTrigger Engine & Mobile Interactivity
        // -----------------------------------------------------------------
        function initScrollAnimations() {
            gsap.registerPlugin(ScrollTrigger);

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                gsap.set('#dots-grid', { opacity: 0 });
                gsap.set('#hero-logo-reveal', { opacity: 1, scale: 1 });
            } else {
                // The LED module now lives in its own section below the city hero. Same timeline as
                // before (zoom into the module, square the pixels, reveal the logo); it starts when
                // the module has scrolled fully into view, holds the page while it plays (as it did
                // at the top of the page), and resets once the section has left the screen.
                const section = document.getElementById('led-showcase');
                const stage = document.getElementById('hero-right');
                const dotsSvg = document.getElementById('dots-svg');
                if (section && stage && dotsSvg) {
                    let animationState = 'idle';
                    const heroTimeline = gsap.timeline({
                        paused: true,
                        onComplete: () => { animationState = 'complete'; }
                    });

                    heroTimeline
                        .to('#dots-svg', {
                            attr: { viewBox: '120 120 60 60' },
                            duration: 0.6,
                            ease: 'power2.inOut'
                        })
                        .to('#dots-svg', {
                            attr: { viewBox: '144 144 12 12' },
                            duration: 0.6,
                            ease: 'power2.inOut'
                        })
                        .to(window.fdLedGrid, {
                            radius: 0,
                            duration: 0.6,
                            ease: 'power2.inOut',
                            onUpdate: () => window.fdLedGrid.draw()
                        }, '<')
                        .to('#dots-grid', { opacity: 0, duration: 0.6 })
                        .to('#hero-logo-reveal', {
                            opacity: 1,
                            scale: 1,
                            duration: 0.6,
                            ease: 'power2.out'
                        }, '<');

                    function resetReveal() {
                        animationState = 'idle';
                        heroTimeline.pause(0);
                        gsap.set('#dots-svg', { attr: { viewBox: '0 0 300 300' } });
                        window.fdLedGrid.radius = 0.6; window.fdLedGrid.draw();
                        gsap.set('#dots-grid', { opacity: 1 });
                        gsap.set('#hero-logo-reveal', { opacity: 0, scale: 0.5 });
                    }

                    // While the animation runs, scrolling waits (wheel and touch), as before.
                    document.addEventListener('wheel', event => {
                        if (animationState === 'running') event.preventDefault();
                    }, { passive: false });
                    document.addEventListener('touchmove', event => {
                        if (animationState === 'running') event.preventDefault();
                    }, { passive: false });

                    if ('IntersectionObserver' in window) {
                        new IntersectionObserver((entries) => {
                            const entry = entries[0];
                            if (entry.intersectionRatio >= 0.9 && animationState === 'idle') {
                                animationState = 'running';
                                heroTimeline.restart();
                            }
                        }, { threshold: [0, 0.9] }).observe(stage);
                        new IntersectionObserver((entries) => {
                            if (!entries[0].isIntersecting && animationState === 'complete') resetReveal();
                        }).observe(section);
                    } else {
                        gsap.set('#dots-grid', { opacity: 0 });
                        gsap.set('#hero-logo-reveal', { opacity: 1, scale: 1 });
                    }
                }
            }

            // Navbar Scroll Logic
            const header = document.getElementById('header'), navbar = document.getElementById('navbar');
            // Only touches the classes when the header crosses the 50px mark (not on every scroll event).
            let navCompact = null;
            window.addEventListener('scroll', () => {
                if(header && navbar) {
                    const compact = window.scrollY > 50;
                    if (compact === navCompact) return;
                    navCompact = compact;
                    if (compact) { header.classList.add('pt-2'); header.classList.remove('pt-4'); navbar.classList.add('py-2', 'bg-white/95'); navbar.classList.remove('py-3', 'bg-white/85'); } 
                    else { header.classList.add('pt-4'); header.classList.remove('pt-2'); navbar.classList.add('py-3', 'bg-white/85'); navbar.classList.remove('py-2', 'bg-white/95'); }
                }
            }, { passive: true });

            // Mobile Menu
            const mobileBtn = document.getElementById('mobile-menu-btn'), mobileMenu = document.getElementById('mobile-menu'), menuIcon = document.getElementById('menu-icon');
            let isMenuOpen = false;
            function toggleMenu() { 
                if(!mobileMenu || !menuIcon) return;
                isMenuOpen = !isMenuOpen; 
                if(isMenuOpen) { mobileMenu.classList.remove('opacity-0', 'pointer-events-none'); menuIcon.classList.replace('ph-list', 'ph-x'); document.body.style.overflow = 'hidden'; } 
                else { mobileMenu.classList.add('opacity-0', 'pointer-events-none'); menuIcon.classList.replace('ph-x', 'ph-list'); document.body.style.overflow = 'auto'; } 
            }
            if(mobileBtn) {
                mobileBtn.addEventListener('click', toggleMenu); 
                document.querySelectorAll('.mobile-link').forEach(link => link.addEventListener('click', toggleMenu));
            }

            // Mobile Accordion Logic
            window.toggleMobileAccordion = function(menuId, btnElement) {
                const menu = document.getElementById(menuId);
                const icon = btnElement.querySelector('i');
                if(!menu || !icon) return;
                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden'); menu.classList.add('flex'); icon.classList.add('rotate-180');
                } else {
                    menu.classList.add('hidden'); menu.classList.remove('flex'); icon.classList.remove('rotate-180');
                }
            };

            // Counters
            document.querySelectorAll('.counter').forEach(counter => {
                gsap.to(counter, { innerHTML: counter.getAttribute('data-target'), duration: 2, snap: { innerHTML: 1 }, ease: "power1.out", scrollTrigger: { trigger: "#metrics", start: "top 90%" } });
            });
            const counterFloat = document.querySelector('.counter-float');
            if(counterFloat){
                gsap.to(counterFloat, { innerHTML: counterFloat.getAttribute('data-target'), duration: 2, ease: "power1.out", onUpdate: function() { counterFloat.innerHTML = Number(this.targets()[0].innerHTML).toFixed(1); }, scrollTrigger: { trigger: "#metrics", start: "top 90%" } });
            }

            // Who we are Stack Section
            initWhoWeAreStack();


            // ---------------------------------------------------------
            // Manually navigated 3D product carousel
            // ---------------------------------------------------------
            const cube = document.getElementById('interactive-cube');
            if(cube) {
                const faces = cube.querySelectorAll('.cube-face');
                const cubeTexts = Array.from(document.querySelectorAll('#products [id^="cube-text-"]'));
                const totalFaces = faces.length;
                const angleStep = 360 / totalFaces;

                function updateArrowPosition() {
                    const productsSection = document.getElementById('products');
                    const sceneEl = cube.closest('.scene');
                    if(!productsSection || !sceneEl || window.innerWidth < 768) return;
                    const sectionRect = productsSection.getBoundingClientRect();
                    const sceneRect = sceneEl.getBoundingClientRect();
                    const centerY = (sceneRect.top - sectionRect.top) + (sceneRect.height / 2);
                    if(centerY > 0) {
                        productsSection.style.setProperty('--product-arrow-top', `${centerY}px`);
                    }
                }

                function updateCubeLayout() {
                    const isMobile = window.innerWidth < 768;
                    const cubeWidth = isMobile ? 200 : 350;
                    const translateZ = (cubeWidth / 2) / Math.tan(Math.PI / totalFaces);
                    
                    faces.forEach((face, index) => {
                        const angle = index * angleStep;
                        face.style.transform = `rotateY(${angle}deg) translateZ(${translateZ}px)`;
                    });
                    updateArrowPosition();
                }
                
                let cubeResizeFrame = 0;
                window.addEventListener('resize', () => { cancelAnimationFrame(cubeResizeFrame); cubeResizeFrame = requestAnimationFrame(updateCubeLayout); }, { passive: true });
                window.addEventListener('load', updateArrowPosition);
                if(document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(updateArrowPosition);
                }
                updateCubeLayout();

                let activeIndex = 0;
                let rotationY = 0;
                let cancelSwipeHint = null;

                // Product-specific section background: loads only when the section approaches
                // the viewport, preloads only the neighbouring products, and crossfades in sync
                // with the carousel. Never auto-rotates.
                const productBg = (function(){
                    const root = document.querySelector('#products .product-bg');
                    if(!root) return { show(){} };
                    const layers = Array.from(root.querySelectorAll('.product-bg-layer'));
                    const names = (root.dataset.bgNames || '').split(',').map((name) => name.trim()).filter(Boolean);
                    const basePath = root.dataset.bgPath || '';
                    const mobileQuery = window.matchMedia('(max-width: 767px)');
                    let cache = new Map();
                    let started = false;
                    let wanted = 0;

                    function urlFor(index){
                        return basePath + names[index] + (mobileQuery.matches ? '-720.webp' : '-1440.webp');
                    }
                    function load(index){
                        if(index < 0 || index >= names.length || index >= layers.length) return Promise.reject();
                        const url = urlFor(index);
                        if(!cache.has(url)){
                            cache.set(url, new Promise((resolve, reject) => {
                                const img = new Image();
                                img.decoding = 'async';
                                img.onload = () => {
                                    const ready = img.decode ? img.decode().catch(() => {}) : Promise.resolve();
                                    ready.then(() => resolve(url));
                                };
                                img.onerror = () => { cache.delete(url); reject(); };
                                img.src = url;
                            }));
                        }
                        return cache.get(url);
                    }
                    function preloadNeighbours(index){
                        const count = names.length;
                        if(count < 2) return;
                        load((index + 1) % count).catch(() => {});
                        load((index - 1 + count) % count).catch(() => {});
                    }
                    function show(index){
                        wanted = index;
                        if(!started) return;
                        load(index).then((url) => {
                            if(wanted !== index) return; // user already moved on
                            const layer = layers[index];
                            layer.style.backgroundImage = `url("${url}")`;
                            layers.forEach((other, otherIndex) => {
                                other.classList.toggle('is-active', otherIndex === index);
                            });
                            preloadNeighbours(index);
                        }).catch(() => {});
                    }
                    function start(){
                        if(started) return;
                        started = true;
                        show(wanted);
                    }

                    if('IntersectionObserver' in window){
                        const observer = new IntersectionObserver((entries) => {
                            if(entries.some((entry) => entry.isIntersecting)){
                                observer.disconnect();
                                start();
                            }
                        }, { rootMargin: '600px 0px' });
                        observer.observe(root);
                    }else{
                        window.addEventListener('load', start);
                    }

                    const onBreakpointChange = () => {
                        cache = new Map();
                        show(wanted);
                    };
                    if(mobileQuery.addEventListener) mobileQuery.addEventListener('change', onBreakpointChange);
                    else if(mobileQuery.addListener) mobileQuery.addListener(onBreakpointChange);

                    return { show };
                })();

                gsap.set(cubeTexts, { autoAlpha: 0, y: 20 });
                if(cubeTexts[0]) gsap.set(cubeTexts[0], { autoAlpha: 1, y: 0 });

                function navigateCube(direction) {
                    if(totalFaces < 2 || cubeTexts.length !== totalFaces) return;

                    if(cancelSwipeHint) cancelSwipeHint();
                    const previousIndex = activeIndex;
                    activeIndex = (activeIndex + direction + totalFaces) % totalFaces;
                    rotationY -= direction * angleStep;
                    productBg.show(activeIndex);

                    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const duration = prefersReducedMotion ? 0 : 0.75;
                    gsap.killTweensOf(cube);
                    gsap.to(cube, { rotationY, duration, ease: 'power2.inOut', overwrite: true });

                    gsap.killTweensOf(cubeTexts);
                    cubeTexts.forEach((text, index) => {
                        if(index !== previousIndex && index !== activeIndex){
                            gsap.set(text, { autoAlpha: 0, y: direction > 0 ? 20 : -20 });
                        }
                    });
                    gsap.to(cubeTexts[previousIndex], {
                        autoAlpha: 0,
                        y: direction > 0 ? -20 : 20,
                        duration: prefersReducedMotion ? 0 : 0.22,
                        ease: 'power2.in',
                        overwrite: true
                    });
                    gsap.fromTo(cubeTexts[activeIndex],
                        { autoAlpha: 0, y: direction > 0 ? 20 : -20 },
                        {
                            autoAlpha: 1,
                            y: 0,
                            delay: prefersReducedMotion ? 0 : 0.18,
                            duration: prefersReducedMotion ? 0 : 0.45,
                            ease: 'power2.out',
                            overwrite: true
                        }
                    );
                }

                const carouselRow = document.querySelector('.product-carousel-row');
                const previousButton = document.querySelector('.product-carousel-prev');
                const nextButton = document.querySelector('.product-carousel-next');
                if(previousButton) previousButton.addEventListener('click', () => navigateCube(-1));
                if(nextButton) nextButton.addEventListener('click', () => navigateCube(1));

                if(carouselRow){
                    carouselRow.addEventListener('keydown', (event) => {
                        if(event.altKey || event.ctrlKey || event.metaKey) return;
                        if(event.key === 'ArrowLeft'){
                            event.preventDefault();
                            navigateCube(-1);
                        }else if(event.key === 'ArrowRight'){
                            event.preventDefault();
                            navigateCube(1);
                        }
                    });

                    let touchStart = null;
                    carouselRow.addEventListener('touchstart', (event) => {
                        if(window.innerWidth >= 768 || event.touches.length !== 1){
                            touchStart = null;
                            return;
                        }
                        touchStart = {
                            x: event.touches[0].clientX,
                            y: event.touches[0].clientY
                        };
                    }, { passive: true });
                    carouselRow.addEventListener('touchend', (event) => {
                        if(!touchStart || window.innerWidth >= 768) return;
                        const touch = event.changedTouches[0];
                        const deltaX = touch.clientX - touchStart.x;
                        const deltaY = touch.clientY - touchStart.y;
                        touchStart = null;
                        if(Math.abs(deltaX) >= 48 && Math.abs(deltaX) > Math.abs(deltaY) * 1.25){
                            navigateCube(deltaX < 0 ? 1 : -1);
                        }
                    }, { passive: true });
                    carouselRow.addEventListener('touchcancel', () => { touchStart = null; }, { passive: true });
                }

                // Mobile-only swipe hint: when the carousel first becomes visible, wait ~500ms, then tilt the
                // whole carousel gently left (towards the next product), through the centre to the right, and
                // back to rest. Plays once per page visit. It only animates the .cube-hint wrapper, so the
                // active product, its text, background and CTA never change.
                const cubeHint = cube.parentElement;
                const hintScene = cube.closest('.scene');
                if(cubeHint && cubeHint.classList.contains('cube-hint') && hintScene && carouselRow && cubeHint.animate && 'IntersectionObserver' in window){
                    const hintMobileQuery = window.matchMedia('(max-width: 767px)');
                    const hintReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
                    const HINT_ANGLE = 12;
                    const HINT_EASE = 'cubic-bezier(0.45, 0, 0.55, 1)';
                    let hintDone = false;
                    let hintVisible = false;
                    let hintTouching = false;
                    let hintTimer = 0;
                    let hintAnimation = null;
                    let hintObserver = null;

                    const canHint = () => !hintDone && hintVisible && !hintTouching && hintMobileQuery.matches && !hintReducedMotion.matches && !document.hidden;
                    const clearHintTimer = () => { clearTimeout(hintTimer); hintTimer = 0; };
                    const finishHint = () => {
                        hintAnimation = null;
                        cubeHint.style.willChange = '';
                        if(hintDone && hintObserver){ hintObserver.disconnect(); hintObserver = null; }
                    };
                    const currentHintAngle = () => {
                        const transform = getComputedStyle(cubeHint).transform;
                        if(!transform || transform === 'none' || !window.DOMMatrixReadOnly) return 0;
                        const matrix = new DOMMatrixReadOnly(transform);
                        return Math.atan2(matrix.m31, matrix.m11) * 180 / Math.PI;
                    };
                    // Ends a running hint. smooth: ease back to rest from wherever it is, so nothing jumps.
                    const stopHint = (smooth) => {
                        clearHintTimer();
                        if(!hintAnimation) return;
                        const angle = smooth ? currentHintAngle() : 0;
                        hintAnimation.cancel();
                        hintAnimation = null;
                        if(smooth && Math.abs(angle) > 0.2){
                            hintAnimation = cubeHint.animate(
                                [{ transform: `rotateY(${angle}deg)` }, { transform: 'rotateY(0deg)' }],
                                { duration: 240, easing: 'ease-out' }
                            );
                            hintAnimation.onfinish = finishHint;
                            hintAnimation.oncancel = finishHint;
                        }else{
                            finishHint();
                        }
                    };
                    const playHint = () => {
                        hintTimer = 0;
                        if(!canHint()) return;
                        hintDone = true;
                        cubeHint.style.willChange = 'transform';
                        hintAnimation = cubeHint.animate([
                            { transform: 'rotateY(0deg)', offset: 0, easing: HINT_EASE },
                            { transform: `rotateY(${-HINT_ANGLE}deg)`, offset: 0.25, easing: HINT_EASE },
                            { transform: `rotateY(${HINT_ANGLE}deg)`, offset: 0.75, easing: HINT_EASE },
                            { transform: 'rotateY(0deg)', offset: 1 }
                        ], { duration: 2000 });
                        hintAnimation.onfinish = finishHint;
                    };
                    const scheduleHint = () => {
                        if(!hintTimer && !hintAnimation && canHint()) hintTimer = setTimeout(playHint, 500);
                    };

                    // A real product change (swipe, key) means the visitor has found the carousel.
                    cancelSwipeHint = () => {
                        hintDone = true;
                        stopHint(true);
                    };

                    hintObserver = new IntersectionObserver((entries) => {
                        const entry = entries[entries.length - 1];
                        hintVisible = entry.isIntersecting && entry.intersectionRatio >= 0.6;
                        if(hintVisible){
                            scheduleHint();
                        }else{
                            clearHintTimer();
                            if(hintAnimation) stopHint(false); // off screen: stop instantly, nothing to see
                        }
                    }, { threshold: [0, 0.6] });
                    hintObserver.observe(hintScene);

                    // The visitor's own touch always wins: a touch during the hint eases it back to rest at
                    // once; a touch before it starts holds it until the finger lifts.
                    carouselRow.addEventListener('touchstart', () => {
                        hintTouching = true;
                        if(hintAnimation){
                            hintDone = true;
                            stopHint(true);
                        }else{
                            clearHintTimer();
                        }
                    }, { passive: true });
                    const releaseHintTouch = () => {
                        hintTouching = false;
                        scheduleHint();
                    };
                    carouselRow.addEventListener('touchend', releaseHintTouch, { passive: true });
                    carouselRow.addEventListener('touchcancel', releaseHintTouch, { passive: true });
                    document.addEventListener('visibilitychange', () => {
                        if(document.hidden){ clearHintTimer(); if(hintAnimation) stopHint(false); }
                        else scheduleHint();
                    });
                }
            }

        }

        // -----------------------------------------------------------------
        // 5. Video logic
        // -----------------------------------------------------------------
        function playShowcaseVideo() {
            document.getElementById('video-cover').classList.add('fade-out');
            document.getElementById('play-overlay').classList.add('fade-out');
            const iframe = document.getElementById('main-player');
            if (!iframe.hasAttribute('src')) {
                iframe.src = `${iframe.dataset.src}&autoplay=1`;
            }
        }

    </script>
<?php include 'includes/floating-contact.php'; ?>
<script type="text/javascript">
_linkedin_partner_id = "9920844";
window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script><script type="text/javascript">
(function(l) {
if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
window.lintrk.q=[]}
var s = document.getElementsByTagName("script")[0];
var b = document.createElement("script");
b.type = "text/javascript";b.async = true;
b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
(window.fdDefer=window.fdDefer||function(f){var d=0,r=function(){if(!d){d=1;f();}},g=function(){setTimeout(function(){'requestIdleCallback' in window?requestIdleCallback(r,{timeout:3000}):r();},0);};document.readyState==='complete'?g():addEventListener('load',g,{once:true});['pointerdown','keydown','touchstart','scroll'].forEach(function(t){addEventListener(t,r,{once:true,passive:true});});})(function(){s.parentNode.insertBefore(b, s);});})(window.lintrk);
</script>
<noscript>
<img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=9920844&fmt=gif" />
</noscript>
</body>

</html>