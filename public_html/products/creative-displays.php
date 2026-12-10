<?php require_once __DIR__ . '/../includes/cms.php'; $cms = fdc_page('product', 'creative-displays'); ?>
<!DOCTYPE html>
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
    <meta name="description" content="<?= fdc_t($cms, 'meta_description', 'FineDots Creative LED Displays. Push the boundaries of visual technology with our Transparent, Flexible, and Custom LED display solutions.') ?>">
    <title><?= fdc_seo_title($cms, 'Creative Displays | FineDots Visual Technology') ?></title><?= fdc_seo_extra($cms) ?>

    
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
        .nav-glass.dark-mode {
            background: rgba(10, 10, 10, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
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
        
        /* Smooth Scrolling Adjustments for Anchors */
        html { scroll-padding-top: 100px; }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative bg-brand-surface">

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="flex-grow flex flex-col bg-[#0a0a0a]" id="main-wrapper">
        
        <!-- ================= 1. HERO SECTION ================= -->
        <section class="relative w-full h-[100svh] min-h-[800px] flex items-center justify-center overflow-hidden bg-black" id="hero-section">
            
            <div class="absolute inset-0 z-0 w-full h-full" id="hero-img-container">
                <img src="<?= fdc_src($cms, 'hero_image', '../assets/images/products-images/creative-displays/hero1.webp') ?>" alt="<?= fdc_t($cms, 'hero_alt', 'Creative LED Displays') ?>"class="w-full h-[110%] object-cover object-center opacity-70 img-zoom hero-bg-parallax">
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-black/40 to-black/80 z-10"></div>

            <div class="absolute bottom-12 md:bottom-20 left-6 md:left-12 z-30 flex flex-col gap-4 items-start gs-hero-fade">
                <h1 class="gs-hero-text text-4xl md:text-5xl lg:text-[5rem] font-black font-heading tracking-tighter leading-[0.9] text-white uppercase opacity-90 drop-shadow-xl mb-2"><?php if ($fdcH = fdc_heading_parts($cms, 'heading', 'Innovation.')): ?>

                    <?= $fdcH[0] ?><br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2"><?= $fdcH[1] ?></span>
                <?php else: ?>

                    Creative<br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2">Innovation.</span>
                <?php endif; ?></h1>

                <div class="flex flex-col md:flex-row gap-4 md:gap-6 items-start md:items-center mt-2">
                    <div class="inline-flex items-center gap-3 px-5 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-full">
                        <div class="w-2 h-2 bg-brand-red rounded-full animate-pulse shadow-glow"></div>
                        <span class="text-white font-bold text-[10px] md:text-xs tracking-[0.2em] uppercase"><?= fdc_t($cms, 'subheading', 'Specialty Displays') ?></span>
                    </div>
                    <p class="text-brand-red text-xs md:text-sm font-medium tracking-wide uppercase max-w-xs md:max-w-none border-l border-brand-red pl-4">
                        <?= fdc_t($cms, 'tagline', 'GRAND LED • Transparent • Flexible • Custom') ?>

                    </p>
                </div>
            </div>

            <div class="absolute bottom-12 right-6 md:right-12 z-30 gs-hero-fade flex items-center gap-3">
                <span class="text-brand-light/50 text-[10px] tracking-[0.2em] uppercase font-bold transform -rotate-90 origin-right">Scroll</span>
                <div class="w-[1px] h-16 bg-gradient-to-b from-brand-red to-transparent"></div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 1: TRANSPARENT DISPLAYS (#transparent)
             ========================================================================= -->
        <div id="transparent" class="relative bg-white pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Transparent <br><span class="text-brand-red">LED Displays.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 bg-white relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">See Through the Magic.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Turn ordinary glass facades and retail windows into dynamic, high-definition advertising canvases. Our Transparent LED Displays offer up to 85% transparency, ensuring natural light flows in while stunning visuals radiate out.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/8.webp" alt="Glass Facade Integration" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-squares-four text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Crystal Clear Visiblity</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Invisible when turned off, vibrant when active. Preserves the architectural integrity of glass buildings.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/6.webp" alt="High Brightness" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Daylight Visible</h4>
                                    <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-1">Up to 5000 Nits</p>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/9.webp" alt="Lightweight Design" class="absolute inset-0 w-full h-auto object-contain img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">High Transparancy</h4>
                                    <p class="text-white/80 text-xs font-bold tracking-widest uppercase mt-1">Visibility Redefined</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-16 md:py-20 bg-white relative border-b border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                        <div class="w-full lg:w-7/12 gs-reveal flex flex-col justify-center">
                            <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Specifications</h2>
                            <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading mb-10">Transparent Tech Data.</h3>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Refresh Rate</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">>3840</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Protection Level</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">IP40</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Brightness</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">2500 - 5000 Nits</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Cabinet Size</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">1000*500</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Maintenance</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Front / Rear Access</span>
                                </div>
                            </div>
                            
                            <a href="/contact" class="mt-10 inline-flex items-center gap-3 text-brand-dark font-bold text-xs tracking-widest uppercase hover:text-brand-red transition-colors w-max group cursor-hover">
                                <i class="ph-bold ph-envelope-simple text-lg"></i> Custom Setup Quote
                                <span class="block h-[1px] w-0 bg-brand-red group-hover:w-full transition-all duration-300 mt-1 absolute bottom-0 left-0"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Transparent Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Transparent Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
                        <div class="deploy-card-trans sticky top-[12vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/26.webp" alt="Retail Windows" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-storefront text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Retail Windows.</h4>
                                <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Transform your high-street storefront into a digital canvas. Attract outside foot traffic without hiding the beautiful interior of your showroom.</p>
                            </div>
                        </div>

                        <div class="deploy-card-trans sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/25.webp" alt="Corporate Glass" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-buildings text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Corporate Facades.</h4>
                                <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Turn vast architectural glass walls into landmark digital displays, generating massive brand awareness and out-of-home advertising revenue.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 2: FLEXIBLE DISPLAYS (#flexible)
             ========================================================================= -->
        <div id="flexible" class="relative bg-brand-surface pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Flexible <br><span class="text-brand-red">LED Displays.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Bend The Rules.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Engineered with soft PCB and advanced rubber materials, our Flexible LED modules can bend, curve, and wrap around columns, corners, and custom structural elements to create truly immersive environments.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/14.webp" alt="Curved Integration" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-bezier-curve text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Infinite Creativity</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Convex, concave, cylindrical, or wave shapes—achieve seamless curves without any visible gaps or bezels.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/15.webp" alt="Magnetic Front Access" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Magnetic Modules</h4>
                                    <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-1">Easy Front Maintenance</p>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/13.webp" alt="Ultra Thin" class="absolute inset-0 w-full h-auto object-contain img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Ultra Thin Design</h4>
                                    <p class="text-white/80 text-xs font-bold tracking-widest uppercase mt-1">Space Saving</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-16 md:py-20 relative border-b border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                        <div class="w-full lg:w-7/12 gs-reveal flex flex-col justify-center">
                            <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Specifications</h2>
                            <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading mb-10">Flexible Tech Data.</h3>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Pixel Pitch</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">P1.8, P2, P2.5, P3</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Module Size</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">320*160 MM</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Control Way</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Synchronous/Asynchronous</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Refresh Rate</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">≥ 3840 Hz</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Operating System</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">AV,HDMI,SDI,S-Video,VGA</span>
                                </div>
                            </div>
                            
                            <a href="/contact" class="mt-10 inline-flex items-center gap-3 text-brand-dark font-bold text-xs tracking-widest uppercase hover:text-brand-red transition-colors w-max group cursor-hover">
                                <i class="ph-bold ph-envelope-simple text-lg"></i> Custom Setup Quote
                                <span class="block h-[1px] w-0 bg-brand-red group-hover:w-full transition-all duration-300 mt-1 absolute bottom-0 left-0"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Flexible Deployments -->
            <section class="py-24 md:py-32 bg-brand-surface relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Seamless Integration.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
                        <div class="deploy-card-flex sticky top-[12vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/23.webp" alt="Architectural Pillars" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-columns text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Architectural Pillars.</h4>
                                <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Wrap structural columns in retail stores or airport terminals to convert dead space into captivating 360-degree digital canvases.</p>
                            </div>
                        </div>

                        <div class="deploy-card-flex sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/11.webp" alt="Curved Reception Walls" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-wave-sine text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Flowing Centerpieces.</h4>
                                <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Design breathtaking wave-like structures or curved reception backdrops that serve as modern, high-tech focal points for any interior space.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 3: CUSTOM DISPLAYS (#custom)
             ========================================================================= -->
        <div id="custom" class="relative bg-white pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Custom <br><span class="text-brand-red">LED Displays.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 bg-white relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Defy Rectangles.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Break free from the confines of standard display formats. From immersive LED spheres and interactive floor tiles to geometric cubes and bespoke kinetic installations, we engineer displays to match your wildest imaginations.</p>
                    </div>


            <section class="py-16 md:py-20 bg-white relative border-b border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                        <div class="w-full lg:w-7/12 gs-reveal flex flex-col justify-center">
                            <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Specifications</h2>
                            <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading mb-10">Custom Tech Capabilities.</h3>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Formats Available</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Spheres, Cubes, Floors, Hexagons, Custom Logos</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Pixel Pitch</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Varies by specific application</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Viewing Angle</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Up to 360° Seamless</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                    <span class="text-brand-slate text-sm font-medium tracking-wide">Engineering</span>
                                    <span class="text-sm sm:text-base md:text-xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">In-house Structural Design</span>
                                </div>
                            </div>
                            
                            <a href="/contact" class="mt-10 inline-flex items-center gap-3 text-brand-dark font-bold text-xs tracking-widest uppercase hover:text-brand-red transition-colors w-max group cursor-hover">
                                <i class="ph-bold ph-envelope-simple text-lg"></i> Consult Our Engineers
                                <span class="block h-[1px] w-0 bg-brand-red group-hover:w-full transition-all duration-300 mt-1 absolute bottom-0 left-0"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Custom Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Unforgettable Experiences.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
                        <div class="deploy-card-cust sticky top-[12vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/16.webp" alt="Museum Installations" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-bank text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Sphere Shaped Display.</h4>
                            </div>
                        </div>

                        <div class="deploy-card-cust sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/17.webp" alt="Interactive Floors" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-footprints text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Cube Shaped Display.</h4>
                            </div>
                        </div>
                         <div class="deploy-card-cust sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/18.webp" alt="Interactive Floors" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-footprints text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Floor Display.</h4>
                            </div>
                        </div>
                         <div class="deploy-card-cust sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/creative-displays/19.webp" alt="Interactive Floors" class="w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl pointer-events-none">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                    <i class="ph-fill ph-footprints text-xl"></i>
                                </div>
                                <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Hexagon Shaped Display.</h4>
                            </div>

                    </div>
                </div>
            </section>
        </div>



        <!-- ================= 7. CTA SECTION ================= -->
        <section id="cta-section" class="py-16 lg:py-20 relative bg-brand-dark overflow-hidden text-center z-20 rounded-t-[2rem] lg:rounded-t-[3rem] shadow-[0_-20px_50px_rgba(0,0,0,0.2)] mt-auto">
            
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[120%] bg-brand-red/20 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen"></div>
                <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[120%] bg-brand-red/10 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen" style="animation-delay: 2s;"></div>
                
                <!-- Abstract Grid Pattern -->
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <!-- Infinite Text Marquee Background -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>CREATIVE DISPLAYS</span>
                        <span>BESPOKE INNOVATION</span>
                        <span>CREATIVE DISPLAYS</span>
                        <span>BESPOKE INNOVATION</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-20 flex flex-col items-center gs-reveal">
                <i class="ph-bold ph-paper-plane-tilt text-3xl lg:text-5xl text-brand-red mb-4 lg:mb-6 animate-bounce"></i>
                <div class="overflow-hidden mb-4">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tighter leading-[1] font-heading transform translate-y-0">
                        INTERESTED IN <br><span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">THIS PRODUCT?</span>
                    </h2>
                </div>
                <p class="text-sm md:text-base lg:text-xl text-white/80 mb-6 lg:mb-8 font-medium max-w-xl leading-relaxed drop-shadow-md">
                    Partner with India's leading visual technology experts. Let's build something extraordinary together.
                </p>
                
                <a href="/contact" class="cursor-hover bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-[10px] lg:text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3 relative z-20">
                    Get Best Quote <i class="ph-bold ph-arrow-right text-lg lg:text-xl"></i>
                </a>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- ================= GSAP & Scripts ================= -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        // -----------------------------------------------------------------
        // Safe Custom Text Splitter & Reveal Engine
        // -----------------------------------------------------------------
        function initTextReveal() {
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.95);
            // Safe heading reveal
            fdReveal('.reveal-heading h1, .reveal-heading h3, .reveal-heading h2', function (elem) { return elem.parentElement; }, { transform: "translateY(100%)" }, { transform: "translateY(0%)", duration: 0.8, ease: "power3.out" }, 0.90);
        }

        // -----------------------------------------------------------------
        // Main Initialization 
        // -----------------------------------------------------------------
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);
            
            // Revert opacity from initial 0 back to 1 since preloader is gone
            gsap.to("#main-wrapper", { opacity: 1, duration: 0.1 });
            gsap.to("#header", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });

            initTextReveal(); 
            initScrollAnimations();

            // --- Navbar Dark/Light Mode Scroll ---
            const header = document.getElementById('header');
            const navbar = document.getElementById('navbar');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('pt-2'); header.classList.remove('pt-4');
                    navbar.classList.add('shadow-md'); 
                    navbar.classList.remove('shadow-glass');
                } else {
                    header.classList.add('pt-4'); header.classList.remove('pt-2');
                    navbar.classList.add('shadow-glass'); 
                    navbar.classList.remove('shadow-md');
                }
            });
            window.dispatchEvent(new Event('scroll'));

            // --- Mobile Menu Toggle ---
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            let isMenuOpen = false;

            function toggleMenu() {
                isMenuOpen = !isMenuOpen;
                if(isMenuOpen) {
                    mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                    menuIcon.classList.replace('ph-list', 'ph-x');
                    document.body.style.overflow = 'hidden';
                } else {
                    mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                    menuIcon.classList.replace('ph-x', 'ph-list');
                    document.body.style.overflow = 'auto';
                }
            }
            mobileBtn.addEventListener('click', toggleMenu);
            document.querySelectorAll('.mobile-link').forEach(link => link.addEventListener('click', toggleMenu));
        });

        // -----------------------------------------------------------------
        // Scroll Animations
        // -----------------------------------------------------------------
        function initScrollAnimations() {
            // A. Hero Parallax & Text Reveal (Classic Dark Parallax Logic)
            gsap.to(".hero-bg-parallax", {
                yPercent: 15, ease: "none",
                scrollTrigger: { trigger: "#hero-section", start: "top top", end: "bottom top", scrub: true }
            });

            gsap.fromTo(".gs-hero-text", 
                { opacity: 0, scale: 0.9, y: 50 },
                { opacity: 1, scale: 1, y: 0, duration: 1.5, ease: "expo.out", delay: 0.2 }
            );

            gsap.fromTo(".gs-hero-fade",
                { opacity: 0, y: 20 },
                { opacity: 1, y: 0, duration: 1, stagger: 0.2, ease: "power2.out", delay: 0.8 }
            );

            // B. Standard Reveal Up
            fdReveal('.gs-reveal', null, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1, ease: "power3.out" }, 0.85);

            // Deployments Sticky Stack Animation - Transparent
            const transCards = gsap.utils.toArray('.deploy-card-trans');
            transCards.forEach((card, i) => {
                if (i === transCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: transCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - Flexible
            const flexCards = gsap.utils.toArray('.deploy-card-flex');
            flexCards.forEach((card, i) => {
                if (i === flexCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: flexCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - Custom
            const custCards = gsap.utils.toArray('.deploy-card-cust');
            custCards.forEach((card, i) => {
                if (i === custCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: custCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });
        }

        // -----------------------------------------------------------------
        // CROSS-PAGE HASH NAVIGATION FIX
        // -----------------------------------------------------------------
        window.addEventListener('load', () => {
            if (window.location.hash) {
                // Disable smooth scroll temporarily so browser jumps instantly
                document.documentElement.classList.remove('scroll-smooth');
                
                setTimeout(() => {
                    if(typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh(); 
                    
                    const target = document.querySelector(window.location.hash);
                    if (target) {
                        const yOffset = -100; 
                        const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
                        window.scrollTo({top: y, left: 0, behavior: 'auto'});
                    }
                    
                    // Re-enable smooth scroll
                    setTimeout(() => {
                        document.documentElement.classList.add('scroll-smooth');
                    }, 500);
                }, 300); // Allow GSAP to finish DOM manipulations
            }
        });

        // Mobile Accordion Logic
        window.toggleMobileAccordion = function(menuId, btnElement) {
            const menu = document.getElementById(menuId);
            const icon = btnElement.querySelector('i');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                menu.classList.add('flex');
                icon.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
                icon.classList.remove('rotate-180');
            }
        };
    </script>
<?php include '../includes/floating-contact.php'; ?>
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
<?= fdc_preview_banner() ?></body>
</html>