<?php
/**
 * Shared page top for pages created in the CMS: the same <head>, fonts, styles, tracking tags
 * and navigation as the written pages (copied from products/indoor-video-walls.php).
 * Expects $fdcPageTitle, $fdcMetaDesc and $fdcHeadExtra.
 */
?><!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-[#0a0a0a]">
<head>
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-T6S8KZQ256"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-T6S8KZQ256');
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
    <meta name="description" content="<?= fdc_e($fdcMetaDesc) ?>">
    <title><?= fdc_e($fdcPageTitle) ?></title>
<?= $fdcHeadExtra ?>
    
    <!-- ================= FAVICON ================= -->
    <link rel="icon" type="image/x-icon" href="../assets/images/Logos/FineDots-Logo.ico">
    
    <!-- ================= GOOGLE FONTS ================= -->
    <link rel="preload" href="/assets/fonts/PlusJakartaSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.min.css?v=20261210">
    
    <!-- ================= TAILWIND CSS ================= -->

    
    <!-- ================= PHOSPHOR ICONS ================= -->
   

    <!-- ================= TAILWIND CONFIGURATION ================= -->
    

    <!-- ================= CUSTOM CSS ARCHITECTURE ================= -->
    <style>
        /* Typography */
        @font-face {
            font-family: 'Zoho Puvi';
            src: url('/assets/fonts/ZohoPuvi-Semibold.woff2') format('woff2');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }

        /* ExtraBlack Font for the Action Word */
        @font-face {
            font-family: 'Zoho Puvi Extrablack';
            src: url('/assets/fonts/ZohoPuvi-Extrablack.woff2') format('woff2');
            font-weight: 900;
            font-style: normal;
            font-display: swap;
        }

        .font-action { font-family: 'Zoho Puvi Extrablack', sans-serif !important; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Zoho Puvi', sans-serif !important; }

        /* Base Styles */
        body {
            background-color: #0a0a0a;
            color: #c2c2c2;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            cursor: auto; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #be0509; border-radius: 10px; }

        /* Navigation Glassmorphism */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        /* Dropdowns */
        .nav-dropdown-group { position: relative; }
        .nav-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: #ffffff !important;
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 1rem;
            padding: 0.5rem;
            min-width: 200px;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 100;
        }
        .nav-dropdown-group:hover .nav-dropdown-menu { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .nav-dropdown-item {
            display: block;
            padding: 0.75rem 1rem;
            color: #111111 !important;
            font-size: 12px;
            font-weight: 700;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .nav-dropdown-item:hover { background: #fafafa !important; color: #be0509 !important; }

        /* Image Masking & Blend Utilities */
        .mix-blend-overlay { mix-blend-mode: overlay; }
        .mix-blend-difference { mix-blend-mode: difference; }
        
        /* Hover & Layout Utilities */
        .cursor-hover { cursor: pointer; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .img-zoom { transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
        .group:hover .img-zoom { transform: scale(1.08); }

        /* Infinite Text Marquee */
        .marquee-container { 
            display: flex; 
            width: max-content;
            animation: scrollText 40s linear infinite; 
        }
        @keyframes scrollText { 
            0% { transform: translateX(0); } 
            100% { transform: translateX(-50%); } 
        }

        /* Scroll Reveal Utility */
        .reveal-up { opacity: 0; transform: translateY(30px); }
        
        /* Enforce Dark Text colors */
        .text-strict-dark { color: #111111 !important; }
        .text-strict-red { color: #be0509 !important; }

        /* CMS pages: long-form text (same rules as the blog articles) */
        .fdc-prose p { margin-bottom: 1.5rem; line-height: 1.8; font-size: 1.125rem; color: #7b7a84; font-weight: 500; }
        .fdc-prose h2 { font-family: 'Zoho Puvi', sans-serif; font-size: 2.25rem; font-weight: 900; color: #111111; margin-top: 3rem; margin-bottom: 1.5rem; letter-spacing: -0.02em; }
        .fdc-prose h3 { font-family: 'Zoho Puvi', sans-serif; font-size: 1.5rem; font-weight: 800; color: #111111; margin-top: 2.5rem; margin-bottom: 1rem; }
        .fdc-prose ul, .fdc-prose ol { padding-left: 1.5rem; margin: 1.5rem 0 2rem; }
        .fdc-prose ul { list-style: disc; } .fdc-prose ol { list-style: decimal; }
        .fdc-prose li { margin-bottom: 0.75rem; font-size: 1.125rem; color: #111111; font-weight: 600; }
        .fdc-prose a { color: #be0509; text-decoration: underline; }
        .fdc-prose img { border-radius: 1.5rem; margin: 2rem 0; max-width: 100%; height: auto; }
        .fdc-prose blockquote { border-left: 4px solid #be0509; padding-left: 1.5rem; margin: 2.5rem 0; font-size: 1.5rem; font-weight: 700; color: #111111; font-style: italic; line-height: 1.4; }
        .fdc-prose iframe { width: 100%; aspect-ratio: 16 / 9; border-radius: 1.5rem; margin: 2rem 0; }
        .fdc-video { width: 100%; aspect-ratio: 16 / 9; border: 0; border-radius: 2rem; }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative">

    <?php include __DIR__ . '/../navbar.php'; ?>
