<?php require_once __DIR__ . '/includes/cms.php'; ?>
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
    <link rel="prefetch" href="/assets/css/site.min.css?v=20261210" as="style">
    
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

        #hero {
            display: grid;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 6.5rem 0 2.5rem;
        }
        #hero-content-grid {
            display: grid;
            width: 100%;
            max-width: 1536px;
            min-height: calc(100vh - 144px);
            min-height: calc(100dvh - 144px);
            margin: 0 auto;
            padding: 0 clamp(1.25rem, 4vw, 4rem);
            grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
            grid-template-rows: auto auto;
            align-content: center;
            align-items: center;
            column-gap: clamp(2rem, 4vw, 5rem);
            row-gap: clamp(80px, 8vh, 96px);
        }
        #hero-left {
            min-width: 0;
            align-items: flex-start;
            text-align: left;
        }
        #parallax-title-wrapper { text-align: left; }
        #parallax-title-wrapper h1 {
            margin: 0 0 clamp(1rem, 1.5vh, 1.5rem);
            padding-bottom: .06em;
            font-size: clamp(4rem, 6.6vw, 7.5rem);
            line-height: .98;
            letter-spacing: -.065em;
        }
        #hero-left > p {
            max-width: 38rem;
            margin: 0 0 clamp(1.25rem, 2.5vh, 2rem);
            font-size: clamp(1.375rem, 1.45vw, 1.625rem);
            line-height: 1.6;
            text-align: left;
        }
        #hero-left > div:last-child { gap: clamp(1.25rem, 2.5vw, 2rem); }
        #hero-left > div:last-child > div { padding-top: .4rem; padding-bottom: .4rem; }
        #hero-right-container { min-width: 0; margin-top: 0; }
        #hero-right {
            height: clamp(340px, 34vw, 520px);
            border-radius: 2rem;
        }
        #dots-grid {
            width: clamp(280px, 32vw, 480px);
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
        @media (min-width: 1024px) and (max-height: 800px) {
            #hero { padding-top: 4.5rem; }
            #hero-content-grid {
                min-height: calc(100vh - 112px);
                min-height: calc(100dvh - 112px);
                row-gap: 78px;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            #hero {
                min-height: 100vh;
                min-height: 100dvh;
                padding: 6rem 0 2rem;
            }
            #hero-content-grid {
                min-height: calc(100vh - 128px);
                min-height: calc(100dvh - 128px);
                padding-inline: clamp(1.5rem, 4vw, 2.5rem);
                grid-template-columns: minmax(0, 1fr);
                grid-template-rows: auto auto auto;
                align-content: center;
                gap: clamp(48px, 6.25vh, 64px);
            }
            #hero-left {
                align-items: center;
                text-align: center;
            }
            #parallax-title-wrapper { text-align: center; }
            #parallax-title-wrapper h1 { font-size: clamp(3.5rem, 8vw, 4.5rem); }
            #hero-left > p { text-align: center; }
            #hero-left > div:last-child { align-items: center; }
            #hero-right { height: clamp(320px, 48vw, 380px); }
            #dots-grid { width: min(42vw, 340px); }
        }
        @media (max-width: 767px) {
            #hero {
                min-height: 0;
                padding: 5.5rem 0 2rem;
            }
            #hero-content-grid {
                min-height: 0;
                padding-inline: 1.25rem;
                grid-template-columns: minmax(0, 1fr);
                grid-template-rows: auto auto auto;
                align-content: start;
                gap: .75rem;
            }
            #hero-left {
                align-items: center;
                text-align: center;
            }
            #parallax-title-wrapper { text-align: center; }
            #parallax-title-wrapper h1 {
                font-size: clamp(3rem, 12.5vw, 3.8rem);
                line-height: 1;
                letter-spacing: -.06em;
            }
            #hero-left > p {
                max-width: 34rem;
                margin-bottom: 1rem;
                font-size: clamp(1.05rem, 4.5vw, 1.2rem);
                text-align: center;
            }
            #hero-left > div:last-child { align-items: center; }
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
    </style>
</head>
<body class="bg-brand-surface relative">

    <!-- ================= DYNAMIC NAVIGATION ================= -->
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- MAIN CONTENT WRAPPER -->
    <main class="overflow-hidden bg-brand-bg" id="main-wrapper">
        
        <!-- ================= 1. HERO SECTION ================= -->
        <section id="hero" class="relative overflow-hidden bg-white bg-dots">
            
            <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-60"></canvas>

            <div id="hero-content-grid" class="relative z-10">
                
                <!-- Left Content -->
                <div class="flex flex-col z-30" id="hero-left">
                    
                    <!-- 3 Color Parallax Gradient Title -->
                    <div class="w-full" id="parallax-title-wrapper">
                        <h1 class="font-black font-heading hero-gradient-text inline-block will-change-transform">
                            Way Of<br>Excellence.
                        </h1>
                    </div>
                    
                    <p class="text-brand-slate font-medium">
                        We bring your vision to light with cutting-edge LED technologies designed for ultimate impact and durability.
                    </p>
                    
                    <!-- Visible Buttons -->
                    <div class="flex flex-col sm:flex-row items-center w-full sm:w-auto relative z-[60]">
                        <div class="flex flex-col items-center sm:items-start justify-center">
                            <a href="/products" class="flex items-center gap-2 text-brand-red font-bold text-xs md:text-sm tracking-widest uppercase hover:text-brand-dark transition-colors group">
                                Explore Products <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                        
                        <!-- Separator for larger screens -->
                        <div class="hidden sm:block w-[2px] h-8 bg-brand-light/40 mt-2.5 rounded-full"></div>
                        
                        <div class="flex flex-col items-center sm:items-start justify-center">
                            <a href="/solutions" class="flex items-center gap-2 text-brand-red font-bold text-xs md:text-sm tracking-widest uppercase hover:text-brand-dark transition-colors group">
                                View All Solutions <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Dots to Logo Reveal -->
                <div id="hero-right-container" class="w-full">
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

            <div class="marquee-desktop-left swipe-wrapper pb-6" data-direction="left" data-speed="0.08">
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
                                <p class="text-base lg:text-lg text-brand-dark font-medium leading-relaxed mb-4 font-heading">"<?= fdc_e($d['text'] ?? '') ?>"</p>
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
        // 2. Progressive page animations
        // -----------------------------------------------------------------
        function pauseOffscreenAnimations() {
            if (!('IntersectionObserver' in window)) return;
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => entry.target.classList.toggle('fd-offscreen', !entry.isIntersecting));
            }, { rootMargin: '200px 0px' });
            ['#hero', '#integrations', '#trust', '#contact'].forEach((selector) => {
                const section = document.querySelector(selector);
                if (section) observer.observe(section);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            pauseOffscreenAnimations();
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
        // 4. GSAP Main ScrollTrigger Engine & Mobile Interactivity
        // -----------------------------------------------------------------
        function initScrollAnimations() {
            gsap.registerPlugin(ScrollTrigger);

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                gsap.set('#dots-grid', { opacity: 0 });
                gsap.set('#hero-logo-reveal', { opacity: 1, scale: 1 });
            } else {
                const hero = document.getElementById('hero');
                const dotsSvg = document.getElementById('dots-svg');
                if (hero && dotsSvg) {
                    let animationState = 'idle';
                    let touchStartY = null;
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

                    function startHeroReveal(event) {
                        if (animationState !== 'idle') return;
                        event.preventDefault();
                        animationState = 'running';
                        heroTimeline.restart();
                    }

                    document.addEventListener('wheel', event => {
                        if (animationState === 'running') {
                            event.preventDefault();
                        } else if (animationState === 'idle' && event.deltaY > 0 && hero.contains(event.target)) {
                            startHeroReveal(event);
                        }
                    }, { passive: false });

                    hero.addEventListener('touchstart', event => {
                        if (animationState === 'idle' && event.touches.length) {
                            touchStartY = event.touches[0].clientY;
                        }
                    }, { passive: true });

                    document.addEventListener('touchmove', event => {
                        if (animationState === 'running') {
                            event.preventDefault();
                            return;
                        }
                        if (animationState !== 'idle' || touchStartY === null || !event.touches.length) return;

                        const swipeDistance = touchStartY - event.touches[0].clientY;
                        if (swipeDistance > 0) {
                            event.preventDefault();
                            if (swipeDistance >= 8) {
                                touchStartY = null;
                                startHeroReveal(event);
                            }
                        }
                    }, { passive: false });

                    document.addEventListener('touchend', () => { touchStartY = null; }, { passive: true });

                    window.addEventListener('scroll', () => {
                        if (animationState === 'complete' && window.scrollY <= 0) {
                            animationState = 'idle';
                            heroTimeline.pause(0);
                            gsap.set('#dots-svg', { attr: { viewBox: '0 0 300 300' } });
                            window.fdLedGrid.radius = 0.6; window.fdLedGrid.draw();
                            gsap.set('#dots-grid', { opacity: 1 });
                            gsap.set('#hero-logo-reveal', { opacity: 0, scale: 0.5 });
                        }
                    }, { passive: true });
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
            let stackTl = gsap.timeline({ scrollTrigger: { trigger: "#stack-pin-container", start: "top 10%", end: "+=150%", pin: true, scrub: 1 } });
            stackTl.to("#stack-card-1", { scale: 0.9, opacity: 0.5, y: "-5%", duration: 1 }, 0)
                   .to("#stack-card-2", { y: "0%", duration: 1, ease: "power2.out" }, 0)
                   .to("#stack-card-2", { scale: 0.95, opacity: 0.5, y: "-2%", duration: 1 }, 1)
                   .to("#stack-card-3", { y: "0%", duration: 1, ease: "power2.out" }, 1);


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