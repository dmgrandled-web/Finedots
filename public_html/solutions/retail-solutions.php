<?php require_once __DIR__ . '/../includes/cms.php'; $cms = fdc_page('solution', 'retail-solutions'); ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-[#0a0a0a]">
<head><!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-T6S8KZQ256"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-T6S8KZQ256');
</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="<?= fdc_t($cms, 'meta_description', 'FineDots Retail LED Displays. Transform your retail space, mall, jewellery showroom, or salon with high-performance Indoor and Outdoor Video Walls.') ?>">
    <title><?= fdc_seo_title($cms, 'Retail Solutions | FineDots Visual Technology') ?></title><?= fdc_seo_extra($cms) ?>

    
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

        /* Image Masking & Blend Utilities */
        .mix-blend-overlay { mix-blend-mode: overlay; }
        .mix-blend-difference { mix-blend-mode: difference; }
        
        .hero-text-mask {
            background-image: url('https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?auto=format&fit=crop&w=2500&q=80');
            background-size: cover;
            background-position: center;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255,255,255,0.1);
        }

        /* Hover & Layout Utilities */
        .cursor-hover { cursor: pointer; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .img-zoom { transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
        .group:hover .img-zoom { transform: scale(1.08); }

        /* Mobile Swipes */
        @media (max-width: 1023px) {
            .mobile-swipe-container {
                display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important;
                overflow-x: auto !important; scroll-snap-type: x mandatory !important;
                -webkit-overflow-scrolling: touch; scrollbar-width: none; padding-bottom: 1rem !important;
            }
            .mobile-swipe-container > * { flex: 0 0 85% !important; max-width: 85% !important; scroll-snap-align: center !important; }
            .mobile-full-swipe > * { flex: 0 0 95% !important; max-width: 95% !important; }
        }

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
                <img src="<?= fdc_src($cms, 'hero_image', '../assets/images/solutions-images/indoor-malls/12.webp') ?>" alt="<?= fdc_t($cms, 'hero_alt', 'Retail and Mall LED') ?>"class="w-full h-[110%] object-cover object-center opacity-70 img-zoom hero-bg-parallax">
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-black/40 to-black/80 z-10"></div>

            <div class="absolute bottom-12 md:bottom-20 left-6 md:left-12 z-30 flex flex-col gap-4 items-start gs-hero-fade">
                <h1 class="gs-hero-text text-4xl md:text-5xl lg:text-[5rem] font-black font-heading tracking-tighter leading-[0.9] text-white uppercase opacity-90 drop-shadow-xl mb-2"><?php if ($fdcH = fdc_heading_parts($cms, 'heading', 'Innovation.')): ?>

                    <?= $fdcH[0] ?><br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2"><?= $fdcH[1] ?></span>
                <?php else: ?>

                    Retail<br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2">Innovation.</span>
                <?php endif; ?></h1>

                <div class="flex flex-col md:flex-row gap-4 md:gap-6 items-start md:items-center mt-2">
                    <div class="inline-flex items-center gap-3 px-5 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-full">
                        <div class="w-2 h-2 bg-brand-red rounded-full animate-pulse shadow-glow"></div>
                        <span class="text-white font-bold text-[10px] md:text-xs tracking-[0.2em] uppercase"><?= fdc_t($cms, 'subheading', 'Retail Solutions') ?></span>
                    </div>
                    <p class="text-brand-red text-xs md:text-sm font-medium tracking-wide uppercase max-w-xs md:max-w-none border-l border-brand-red pl-4">
                        <?= fdc_t($cms, 'tagline', 'Malls.Mobile showroom.Saloons.Parlours.Cosmetics.Botiques.') ?>

                    </p>
                </div>
            </div>

            <div class="absolute bottom-12 right-6 md:right-12 z-30 gs-hero-fade flex items-center gap-3">
                <span class="text-brand-light/50 text-[10px] tracking-[0.2em] uppercase font-bold transform -rotate-90 origin-right">Scroll</span>
                <div class="w-[1px] h-16 bg-gradient-to-b from-brand-red to-transparent"></div>
            </div>
        </section>

        <!-- =========================================================================
             SECTION 1: MALLS INDOOR (#indoormalls)
             ========================================================================= -->
        <div id="indoormalls" class="relative bg-white pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    <br>Video Walls<span class="text-brand-red"> For  Malls.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 bg-white relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Capture Shopper Attention.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Enhance mall interiors with Grand LED’s high-quality  LED video walls that deliver stunning visuals and dynamic content. Showcase brand ads, promotions, and announcements instantly. Ideal for increasing engagement, boosting brand visibility, and driving more foot traffic.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/18.webp" alt="Mall Atrium LED" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-storefront text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Atrium Displays</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Massive, high-definition screens that dominate the central mall spaces to showcase global brand ads.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/11.webp" alt="Corridor Ads" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Architectural</h4>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/14.webp" alt="Engagement" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Brand Visiblity</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

          

            <!-- Mall Performance Section -->
            <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Mall Visual Supremacy.</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/13.webp" alt="Drive Sales" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Drive Sales</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/17.webp" alt="Modern Image" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Outdoor </h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/15.webp" alt="Modern Image" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Mall Facades</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/indoor-malls/16.webp" alt="Modern Image" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Easy Manage</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            
<section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12 md:mb-16">
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">
                Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Crafts.</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-4 w-full">

            

            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grand_LED_1 wp100101.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grand_LED_indoor_2161.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>

            </div>

        </div>
    </div>
</section>



            <!-- Mall Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Mall Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        

                        <!-- Card 3: Clickable YouTube Video -->
                        <div class="deploy-card-mall sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">
                            <div id="mall-video-cover" class="absolute inset-0 w-full h-full z-30 cursor-pointer flex items-center justify-center" onclick="playCardVideo('mall-video-cover', 'mall-iframe', 'TEQ77flOYYI')">
                                <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/TEQ77flOYYI/maxresdefault.jpg" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-80 group-hover:opacity-100 transition-opacity duration-500" alt="Video Thumbnail">
                                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-colors duration-500"></div>
                                <div class="w-16 h-16 md:w-24 md:h-24 bg-brand-red rounded-full flex items-center justify-center shadow-glow transform group-hover:scale-110 transition-transform relative z-40">
                                    <i class="ph-fill ph-play text-white text-3xl md:text-4xl ml-2"></i>
                                </div>
                            </div>
                            <iframe id="mall-iframe" class="absolute inset-0 w-full h-full z-10 hidden" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div id="mall-video-text" class="absolute inset-0 z-20 pointer-events-none transition-opacity duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 max-w-2xl">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                        <i class="ph-fill ph-map-pin text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 2: JEWELLERY SHOWROOM (#jewellery)
             ========================================================================= -->
        <div id="jewellery" class="relative bg-brand-surface pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Jewellery Showroom <br><span class="text-brand-red">Displays.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Elegance Meets Technology.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Looking to modernize your jewellery showroom? Showcase your collections with stunning clarity, attract walk-in customers, and boost overall in-store engagement with video walls and real-time Gold Rate Display Boards.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/18.webp" alt="Jewellery Display" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-diamond text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Stunning Clarity</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Captivating visuals that enhance customer engagement and elevate your showroom's appeal.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/14.webp" alt="Gold Rate Display" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Gold Rate Boards</h4>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/11.webp" alt="Luxury Showroom" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Centeralized Control</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

           
            <!-- Jewellery Performance Section -->
            <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Luxury Appeal.</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/16.webp" alt="Stunning Clarity" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Even Glitters In Outdoor</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/19.webp" alt="Drive Footfall" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">New Arrivals</h4>
                            </div>
                        </div>
                         <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/13.webp" alt="Drive Footfall" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Attention From Afar</h4>
                            </div>
                        </div>
                         <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/jewellery-showroom/17.webp" alt="Drive Footfall" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Engage While They Wait</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            
<section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12 md:mb-16">
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">
                Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Crafts.</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-4 w-full">


            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_265313.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/led-video-wall-for-jewellery-showroom-1000x1000 (1).webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>
            </div>
        </div>
    </div>
</section>




            <!-- Jewellery Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Jewellery Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        

<!-- Card 3: YouTube Video -->
<div class="deploy-card-lshape sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">

    <iframe
        loading="lazy"
        id="lshape-iframe"
        class="absolute inset-0 w-full h-full z-10"
        src="https://www.youtube.com/embed/gWx2GBWHbg4?rel=0"
        title="YouTube Video"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen>
    </iframe>

</div>
                            </div>
                            <iframe id="jewellery-iframe" class="absolute inset-0 w-full h-full z-10 hidden" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div id="jewellery-video-text" class="absolute inset-0 z-20 pointer-events-none transition-opacity duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 max-w-2xl">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                        <i class="ph-fill ph-sparkle text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 3: SALONS (#salon)
             ========================================================================= -->
        <div id="salon" class="relative bg-white pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Salons/Parlours/Cosmetics <br><span class="text-brand-red"> Video Wall.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 bg-white relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Showcase Your Work.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Highlight your best hairstyles, beauty services, makeup looks, and product collections with eye-catching digital displays that attract and engage customers.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/22.webp" alt="Salon Display" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-scissors text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Present Yours</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100"> Screens designed to fit perfectly in modern facades.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/24.webp" alt="Salon Promotions" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Easy Manage</h4>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/11.webp" alt="Salon Attention" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Colour Accuracy</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

          

            <!-- Salon Performance Section -->
            <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Vibrant Presentation.</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/23.webp" alt="Color Accuracy" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Improve Cross Sale</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/24.webp" alt="Engage Clients" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Engage Clients</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/17.webp" alt="Engage Clients" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Make Trust</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/led-salon-walls/16.webp" alt="Engage Clients" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Keep Updated</h4>
                            </div>
                        </div>
                        
                        </div>
                    </div>
                </div>
            </section>

            
<section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12 md:mb-16">
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">
                Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Crafts.</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-4 w-full">

            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_110158.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_145193.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>

            </div>
        </div>
    </div>
</section>

 

            <!-- Salon Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Saloon Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
<!-- Card 3: YouTube Video -->
<div class="deploy-card-lshape sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">

    <iframe
        loading="lazy"
        id="lshape-iframe"
        class="absolute inset-0 w-full h-full z-10"
        src="https://www.youtube.com/embed/u5LljnL6NPQ?rel=0"
        title="YouTube Video"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen>
    </iframe>

</div>
                            </div>
                            <iframe id="salon-iframe" class="absolute inset-0 w-full h-full z-10 hidden" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div id="salon-video-text" class="absolute inset-0 z-20 pointer-events-none transition-opacity duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 max-w-2xl">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                        <i class="ph-fill ph-video-camera text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 4: MOBILE SHOWROOMS (#mobile-showroom)
             ========================================================================= -->
        <div id="mobile-showroom" class="relative bg-brand-surface pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Gadgets/Appliances <br><span class="text-brand-red">Display Boards.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Elevate the Showroom Experience.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">"Create a luxurious and engaging showroom environment with LED Video Walls that captivate customers, showcase collections beautifully, and elevate the overall shopping experience".</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/13.webp" alt="Mobile Showroom Video Wall" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-device-mobile text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight"> Promos</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100"> Video Walls delivering sharp clarity that instantly grabs attention for new launches.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/10.webp" alt="Scrolling LED Board" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Shelf Display</h4>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/14.webp" alt="Showroom Engagement" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Easy Manage</h4>
                                    <p class="text-white/80 text-xs font-bold tracking-widest uppercase mt-1">Update via Mobile/PC</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

         
            <!-- Mobile Showrooms Performance Section -->
            <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Tech Clarity.</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/11.webp" alt="Product Clarity" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Cross Sale</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/12.webp" alt="Quick Updates" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Quick Updates</h4>
                                <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-2">Cloud & Wi-Fi Control</p>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/15.webp" alt="Quick Updates" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Exclusives</h4>

                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/mobile-showroom/16.webp" alt="Quick Updates" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Reach Offers</h4>

                            </div>
                        </div>
                       
                    </div>
                </div>
            </section>

            
<section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12 md:mb-16">
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">
                Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Crafts.</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-4 w-full">


            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_053101.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/indoor/Grandled_070144.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>

            </div>
        </div>
    </div>
</section>




            <!-- Mobile Showrooms Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Showroom Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
            <!-- Card 3: YouTube Video -->
            <div class="deploy-card-lshape sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">

                 <iframe
        loading="lazy"
                 id="lshape-iframe"
                 class="absolute inset-0 w-full h-full z-10"
                 src="https://www.youtube.com/embed/-bogUlNsDHE?rel=0"
                 title="YouTube Video"
                 frameborder="0"
                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                 allowfullscreen>
                </iframe>

       </div>
                            </div>
                            <iframe id="mobile-iframe" class="absolute inset-0 w-full h-full z-10 hidden" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div id="mobile-video-text" class="absolute inset-0 z-20 pointer-events-none transition-opacity duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 max-w-2xl">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                        <i class="ph-fill ph-device-tablet text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

        <!-- =========================================================================
             SECTION 5: TEXTILE SHOPS (#textile)
             ========================================================================= -->
        <div id="textile" class="relative bg-white pt-10 pb-0 scroll-mt-24 border-t border-brand-dark/10">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20 pb-10 gs-reveal">
                <h2 class="text-4xl md:text-6xl lg:text-[5rem] font-black text-brand-dark tracking-tighter font-heading uppercase drop-shadow-sm leading-[1.1]">
                    Clothing/Footwares <br><span class="text-brand-red">LED Displays.</span>
                </h2>
                <div class="w-24 h-1.5 bg-brand-red mx-auto mt-6 rounded-full"></div>
            </div>

            <section class="py-10 bg-white relative z-20">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-16 gs-reveal">
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Showcase Collections in Style.</h3>
                        <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">Enhance your textile showroom with Grand LED indoor and outdoor video walls. Display new arrivals, offers, and brand promotions with high brightness and clarity to increase footfall and drive sales.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 lg:h-[50vh]">
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover md:col-span-2 h-[400px] lg:h-full shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/10.webp" alt="Textile Showroom" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-t-shirt text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Attract Peoples To Your Stores</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Vibrant P2.5 Indoor screens to display fabric details and new fashion arrivals with stunning color accuracy.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent">
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/12.webp" alt="Textile Outdoor Promo" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Outdoor Promos</h4>
                                </div>
                            </div>
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/11.webp" alt="Store Front" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Increase Footfall</h4>
                                    <p class="text-white/80 text-xs font-bold tracking-widest uppercase mt-1">Grab Attention Instantly</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

           

          <!-- Textile Shops Performance Section -->
            <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Fashion Brilliance.</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/14.webp" alt="True Color" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">True Colour</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/17.webp" alt="Attract Customers" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Place in your Creativity</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/13.webp" alt="True Color" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Promote Offers</h4>
                            </div>
                        </div>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/solutions-images/textile/16.webp" alt="True Color" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 pr-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Ensure Repeated Sale</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            
<section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12 md:mb-16">
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">
                Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Crafts.</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-4 w-full">


            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_313670.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/solutions-images/textile/Grandled_315362.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>

            </div>
        </div>
    </div>
</section>


            <!-- Textile Shops Deployments -->
            <section class="py-24 md:py-32 bg-white relative z-20 border-t border-brand-dark/5">
                <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16 md:mb-24 gs-reveal">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Textile Deployments</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                    </div>
                    <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                        
                
<!-- Card 3: YouTube Video -->
<div class="deploy-card-lshape sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-black origin-top">

    <iframe
        loading="lazy"
        id="lshape-iframe"
        class="absolute inset-0 w-full h-full z-10"
        src="https://www.youtube.com/embed/unyFG7pzrFY?rel=0"
        title="YouTube Video"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen>
    </iframe>

</div>
                            </div>
                            <iframe id="textile-iframe" class="absolute inset-0 w-full h-full z-10 hidden" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div id="textile-video-text" class="absolute inset-0 z-20 pointer-events-none transition-opacity duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 max-w-2xl">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                        <i class="ph-fill ph-tag text-xl"></i>
                                    </div>
                                </div>
                            </div>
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
                        <span>RETAIL SOLUTIONS</span>
                        <span>SMART SHOWROOMS</span>
                        <span>RETAIL SOLUTIONS</span>
                        <span>SMART SHOWROOMS</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-20 flex flex-col items-center gs-reveal">
                <i class="ph-bold ph-paper-plane-tilt text-3xl lg:text-5xl text-brand-red mb-4 lg:mb-6 animate-bounce"></i>
                <div class="overflow-hidden mb-4">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tighter leading-[1] font-heading transform translate-y-0">
                        INTERESTED IN <br><span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">THIS SOLUTION?</span>
                    </h2>
                </div>
                <p class="text-sm md:text-base lg:text-xl text-white/80 mb-6 lg:mb-8 font-medium max-w-xl leading-relaxed drop-shadow-md">
                    Partner with India's leading visual technology experts. Let's modernize your retail space today.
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
        // YouTube Video Play Logic
        // -----------------------------------------------------------------
        function playCardVideo(coverId, iframeId, videoId) {
            // Hide the cover image and play button
            document.getElementById(coverId).style.display = 'none';
            
            // Hide the text overlay so it doesn't block the video controls
            const textId = coverId.replace('-cover', '-text');
            const textOverlay = document.getElementById(textId);
            if(textOverlay) {
                textOverlay.style.opacity = '0';
                setTimeout(() => textOverlay.style.display = 'none', 300);
            }
            
            // Activate the iframe and set z-index high
            const iframe = document.getElementById(iframeId);
            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
            iframe.style.display = 'block';
            iframe.style.zIndex = '50';
        }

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

            // Deployments Sticky Stack Animation - MALLS
            const mallCards = gsap.utils.toArray('.deploy-card-mall');
            mallCards.forEach((card, i) => {
                if (i === mallCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: mallCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - JEWELLERY
            const jewelleryCards = gsap.utils.toArray('.deploy-card-jewellery');
            jewelleryCards.forEach((card, i) => {
                if (i === jewelleryCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: jewelleryCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - SALONS
            const salonCards = gsap.utils.toArray('.deploy-card-salon');
            salonCards.forEach((card, i) => {
                if (i === salonCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: salonCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - MOBILE SHOWROOMS
            const mobileCards = gsap.utils.toArray('.deploy-card-mobile');
            mobileCards.forEach((card, i) => {
                if (i === mobileCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: mobileCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });

            // Deployments Sticky Stack Animation - TEXTILE SHOPS
            const textileCards = gsap.utils.toArray('.deploy-card-textile');
            textileCards.forEach((card, i) => {
                if (i === textileCards.length - 1) return; 
                gsap.to(card, {
                    scale: 0.9, opacity: 0.4,
                    scrollTrigger: { trigger: textileCards[i + 1], start: "top bottom", end: "top 20%", scrub: true }
                });
            });
        }

        // -----------------------------------------------------------------
        // CROSS-PAGE HASH NAVIGATION FIX
        // -----------------------------------------------------------------
        // Ensures the page jumps exactly to the section AFTER layout loads
        // without getting stuck during a native smooth scroll.
        window.addEventListener('load', () => {
            if (window.location.hash) {
                // Disable smooth scroll temporarily so browser jumps instantly
                document.documentElement.classList.remove('scroll-smooth');
                
                setTimeout(() => {
                    if(typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh(); 
                    
                    const target = document.querySelector(window.location.hash);
                    if (target) {
                        // Accurately calculate position accounting for the sticky header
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