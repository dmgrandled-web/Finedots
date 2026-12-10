<?php require_once __DIR__ . '/../includes/cms.php'; $cms = fdc_page('product', 'outdoor-video-walls'); ?>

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
    <meta name="description" content="<?= fdc_t($cms, 'meta_description', 'FineDots Outdoor LED Video Walls. Built for extreme weather, high brightness, and maximum impact. Leading Manufacturer of P4, P5, and P6 Outdoor LED Video Walls from Salem.') ?>">
    <title><?= fdc_seo_title($cms, 'Outdoor Video Walls | FineDots Visual Technology') ?></title><?= fdc_seo_extra($cms) ?>

    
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
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative">

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="flex-grow flex flex-col bg-[#0a0a0a]" id="main-wrapper">
        
        <!-- ================= 1. HERO SECTION ================= -->
        <section class="relative w-full h-[100svh] min-h-[800px] flex items-center justify-center overflow-hidden bg-black" id="hero-section">
            
            <div class="absolute inset-0 z-0 w-full h-full" id="hero-img-container">
                <img src="<?= fdc_src($cms, 'hero_image', '../assets/images/products-images/vehicles/outdoor/33.webp') ?>" alt="<?= fdc_t($cms, 'hero_alt', 'Outdoor LED') ?>"class="w-full h-[110%] object-cover object-center opacity-70 img-zoom hero-bg-parallax">
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-black/60 z-10"></div>

            <div class="absolute bottom-12 md:bottom-20 left-6 md:left-12 z-30 flex flex-col gap-4 items-start gs-hero-fade">
                
                <!-- Action Font Title placed above tags -->
                <h1 class="text-4xl md:text-5xl lg:text-[5rem] font-black font-heading tracking-tighter leading-[0.9] text-white uppercase opacity-90 drop-shadow-xl"><?php if ($fdcH = fdc_heading_parts($cms, 'heading', 'Video Walls.')): ?>

                    <?= $fdcH[0] ?><br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2"><?= $fdcH[1] ?></span>
                <?php else: ?>

                    Outdoor LED<br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2">Video Walls.</span>
                <?php endif; ?></h1>

                <div class="flex flex-col md:flex-row gap-4 md:gap-6 items-start md:items-center mt-2">
                    <div class="inline-flex items-center gap-3 px-5 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-full">
                        <div class="w-2 h-2 bg-brand-red rounded-full animate-pulse shadow-glow"></div>
                        <span class="text-white font-bold text-[10px] md:text-xs tracking-[0.2em] uppercase"><?= fdc_t($cms, 'subheading', 'Leading Manufacturer from Salem') ?></span>
                    </div>
                    <p class="text-brand-red text-xs md:text-sm font-medium tracking-wide uppercase max-w-xs md:max-w-none border-l border-brand-red pl-4">
                        <?= fdc_t($cms, 'tagline', 'GRAND LED • Outdoor series') ?>

                    </p>
                </div>
            </div>

            <div class="absolute bottom-12 right-6 md:right-12 z-30 gs-hero-fade flex items-center gap-3">
                <span class="text-white/50 text-[10px] tracking-[0.2em] uppercase font-bold transform -rotate-90 origin-right">Scroll</span>
                <div class="w-[1px] h-16 bg-gradient-to-b from-brand-red to-transparent"></div>
            </div>
        </section>

        <!-- ================= 2. HIGHLIGHTS (Bento Image Grid) ================= -->
        <section class="py-24 md:py-32 bg-white relative z-20" id="highlights-section">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="mb-10 md:mb-16 gs-reveal">
                    <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4 flex items-center gap-4">
                        <span class="w-10 h-[1px] bg-brand-red"></span> Built for the outdoors
                    </h2>
                    <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Rugged & Durable.</h3>
                    <p class="text-brand-slate text-lg mt-4 max-w-2xl font-medium">An outdoor video wall is a large display system designed to withstand environmental factors like sunlight, rain, dust, and temperature fluctuations for advertising and entertainment.</p>
                </div>

                <div class="w-full overflow-hidden pb-4">
                    <div id="mobile-highlights-track" class="flex lg:grid lg:grid-cols-3 gap-4 md:gap-6 lg:h-[60vh] w-max lg:w-full">
                        
                        <div class="relative rounded-3xl overflow-hidden group cursor-hover lg:col-span-2 h-[340px] sm:h-[400px] lg:h-full shadow-premium w-[85vw] sm:w-[60vw] lg:w-auto shrink-0">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/36.webp" alt="Waterproof" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 md:bottom-10 left-6 md:left-10 z-10 pr-6">
                                <div class="w-12 h-12 rounded-full bg-brand-red/20 backdrop-blur-md flex items-center justify-center text-white mb-4 border border-brand-red/50">
                                    <i class="ph-fill ph-cloud-rain text-xl"></i>
                                </div>
                                <h4 class="text-3xl font-black text-white mb-2 font-heading tracking-tight">Weather Resistance</h4>
                                <div class="overflow-hidden h-0 group-hover:h-auto transition-all duration-500 ease-in-out">
                                    <p class="text-white/80 text-sm font-medium mt-2 max-w-sm transform translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-100">Constructed with weatherproof materials and protective coatings to prevent damage from moisture, dust, and intense sunlight.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl overflow-hidden group cursor-hover h-[340px] sm:h-[400px] lg:h-full shadow-premium flex flex-col gap-4 md:gap-6 bg-transparent w-[85vw] sm:w-[60vw] lg:w-auto shrink-0">
                            
                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/35.webp" alt="Brightness" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Reliable</h4>
                                    <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-1">Highlt Relaible On Years</p>
                                </div>
                            </div>

                            <div class="relative w-full h-1/2 rounded-3xl overflow-hidden group/sub cursor-hover shadow-premium">
                                <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/34.webp" alt="Hardware" class="absolute inset-0 w-full h-full object-cover img-zoom opacity-90 group-hover/sub:opacity-90">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-red/90 to-black/20 mix-blend-multiply"></div>
                                <div class="absolute bottom-6 left-6 z-10">
                                    <h4 class="text-2xl font-black text-white font-heading">Robust</h4>
                                    <p class="text-white/80 text-xs font-bold tracking-widest uppercase mt-1">Build Quality</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= 3. HOW TO USE IT ================= -->
        <section class="bg-brand-surface relative z-20 py-24 md:py-40" id="how-to-use">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col lg:flex-row gap-16 relative">
                    
                    <div class="w-full lg:w-1/2 lg:sticky lg:top-32 h-[50vh] lg:h-[70vh] rounded-3xl overflow-hidden shadow-2xl group cursor-hover z-10">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/31.webp" alt="Installation" class="w-full h-full object-cover img-zoom"  id="operation-img">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <div class="absolute top-6 left-6 backdrop-blur-md bg-white/80 border border-brand-dark/10 px-4 py-2 rounded-full text-brand-dark text-[10px] uppercase tracking-widest font-bold">
                            Features & Applications
                        </div>
                    </div>

                    <div class="w-full lg:w-1/2 space-y-32 lg:space-y-[40vh] py-10 lg:py-[20vh]">
                        
                        <div class="gs-step pr-4">
                            <h4 class="text-brand-red font-black text-6xl md:text-8xl font-heading mb-2 opacity-30">01</h4>
                            <h5 class="text-3xl md:text-5xl font-black text-brand-dark mb-6 font-heading">Pixel Pitch Mastery.</h5>
                            <p class="text-brand-slate text-lg md:text-xl font-medium max-w-md leading-relaxed">Available in P4, P5, and P6 configurations. A smaller pixel pitch guarantees higher resolution and stunning image quality, ensuring your display is crisp even when viewed up close.</p>
                        </div>

                        <div class="gs-step pr-4">
                            <h4 class="text-brand-red font-black text-6xl md:text-8xl font-heading mb-2 opacity-30">02</h4>
                            <h5 class="text-3xl md:text-5xl font-black text-brand-dark mb-6 font-heading">Rugged Construction.</h5>
                            <p class="text-brand-slate text-lg md:text-xl font-medium max-w-md leading-relaxed">Housed in weatherproof cabinets to protect internal components from moisture, wind, and extreme temperature fluctuations. Built for reliable, continuous operation.</p>
                        </div>

                        <div class="gs-step pr-4">
                            <h4 class="text-brand-red font-black text-6xl md:text-8xl font-heading mb-2 opacity-30">03</h4>
                            <h5 class="text-3xl md:text-5xl font-black text-brand-dark mb-6 font-heading">Energy Effecient.</h5>
                            <p class="text-brand-slate text-lg md:text-xl font-medium max-w-md leading-relaxed">Commonly utilized for advertising in public spaces such as shopping malls, stadiums, transportation hubs, city centers, digital signage, wayfinding, and live outdoor broadcasts.</p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 4. PRODUCT SPECIFICATION ================= -->
        <section class="py-24 md:py-32 bg-white relative border-b border-brand-dark/5" id="specs">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                    
                    <div class="w-full lg:w-7/12 gs-reveal flex flex-col justify-center">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Specifications</h2>
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading mb-10">Technical Data.</h3>
                        
                        <div class="space-y-6">
<?php if (fdc_changed_any($cms, ['pixel_pitch', 'brightness', 'refresh_rate', 'viewing_distance', 'dimensions', 'resolution', 'ip_rating', 'specs'])): ?><?php foreach (fdc_spec_rows($cms) as [$fdcL, $fdcV]): ?>

                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide"><?= fdc_e($fdcL) ?></span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]"><?= fdc_e($fdcV) ?></span>
                            </div>
<?php endforeach; ?><?php else: ?>                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Pixel Pitch Options</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">P3,P4,P5,P6</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Usage Environment</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Outdoor</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">IP Protection</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">IP65 Outdoor</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Installation Type</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Wall Mounted / Custom</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Refresh Rate</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">3840 HZ</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Brand</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">GRAND LED</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide">Country of Origin</span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]">Made in India</span>
                            </div>
<?php endif; ?>                        </div>

                        <a href="/contact" class="mt-10 inline-flex items-center gap-3 text-brand-dark font-bold text-xs tracking-widest uppercase hover:text-brand-red transition-colors w-max group cursor-hover">
                            <i class="ph-bold ph-envelope-simple text-lg"></i> Contact Us
                            <span class="block h-[1px] w-0 bg-brand-red group-hover:w-full transition-all duration-300 mt-1 absolute bottom-0 left-0"></span>
                        </a>
                    </div>

                    <div class="w-full lg:w-5/12 grid grid-cols-2 gap-4 h-[400px] md:h-[600px] gs-reveal">
                        <div class="rounded-3xl overflow-hidden group shadow-premium relative">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/30.webp" alt="Structure" class="w-full h-full object-cover img-zoom  transition-all duration-500">
                        </div>
                        <div class="rounded-3xl overflow-hidden group shadow-premium relative mt-12">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/29.webp" alt="Assembly" class="w-full h-full object-cover img-zoom  transition-all duration-500">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= 5. VISUAL PROWESS ================= -->
        <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden" id="visual-highlights">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center mb-16 gs-reveal">
                    <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                    <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Visual Supremacy.</h3>
                </div>

                <div class="flex flex-col gap-6 lg:gap-10">
                    
                    <div class="relative w-full h-[50vh] md:h-[60vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/32.webp" alt="Color Depth" class="w-full h-full object-cover img-zoom" >
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-colors duration-500"></div>
                        <div class="absolute inset-0 p-8 md:p-16 flex flex-col justify-end">
                            <h4 class="text-4xl md:text-6xl font-black text-white font-heading leading-none">High Contrast.</h4>
                            <p class="text-white/90 mt-4 text-sm md:text-base font-medium max-w-md">Provides clear and vibrant images in various outdoor lighting conditions to ensure your content always stands out.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/14.webp" alt="Contrast" class="w-full h-full object-cover img-zoom ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">High Refresh Rate</h4>
                                <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-2">Enhanced Readability</p>
                            </div>
                        </div>

                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group gs-reveal shadow-premium">
                            <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/oweph.webp" alt="Viewing Angle" class="w-full h-full object-cover img-zoom" >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                            <div class="absolute bottom-8 left-8">
                                <h4 class="text-3xl md:text-4xl font-black text-white font-heading">Scalable</h4>
                                <p class="text-brand-red text-xs font-bold tracking-widest uppercase mt-2">Custom Dimensions</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= 6. DEPLOYMENTS ================= -->
        <section id="applications-wrapper" class="py-24 md:py-32 bg-brand-surface relative z-20 border-t border-brand-dark/5">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center mb-16 md:mb-24 gs-reveal">
                    <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Deployments</h2>
                    <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Global Impact.</h3>
                </div>

                <div class="relative w-full flex flex-col gap-10 md:gap-32 pb-10">
                    
                    <div class="deploy-card sticky top-[12vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-white origin-top">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/21.webp" alt="Stadium" class="w-full h-full object-cover img-zoom opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                <i class="ph-fill ph-soccer-ball text-xl"></i>
                            </div>
                            <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Educational Institutions</h4>
                            <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Engaging students and visitors with vibrant digital content, campus updates, and educational messaging..</p>
                        </div>
                    </div>

                    <div class="deploy-card sticky top-[15vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-white origin-top">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/22.webp" alt="DOOH Networks" class="w-full h-full object-cover img-zoom opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                <i class="ph-fill ph-signpost text-xl"></i>
                            </div>
                            <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">DOOH Advertising</h4>
                            <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Powerful visual advertising solutions that attract attention and connect brands with audiences in real time..</p>
                        </div>
                    </div>

                    <div class="deploy-card sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-white origin-top">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/27.webp" alt="Retail Facades" class="w-full h-full object-cover img-zoom opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                <i class="ph-fill ph-shopping-bag text-xl"></i>
                            </div>
                            <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Commercial Buildings</h4>
                            <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Modern visual solutions for commercial buildings, creating impactful communication and memorable visitor experiences..</p>
                        </div>
                    </div>

                     <div class="deploy-card sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-white origin-top">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/24.webp" alt="Retail Facades" class="w-full h-full object-cover img-zoom opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                <i class="ph-fill ph-shopping-bag text-xl"></i>
                            </div>
                            <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Shopping Malls</h4>
                            <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Delivering impactful digital communication for promotions, wayfinding, and customer engagement across mall spaces..</p>
                        </div>
                    </div>

                     <div class="deploy-card sticky top-[18vh] w-full h-[60vh] md:h-[75vh] rounded-[2rem] md:rounded-[3rem] overflow-hidden group shadow-premium border border-brand-dark/10 bg-white origin-top">
                        <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/23.webp" alt="Retail Facades" class="w-full h-full object-cover img-zoom opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 md:bottom-16 md:left-16 z-10 max-w-2xl">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white mb-6 border border-white/30">
                                <i class="ph-fill ph-shopping-bag text-xl"></i>
                            </div>
                            <h4 class="text-4xl md:text-7xl font-black text-white font-heading leading-tight mb-4">Traffic Junctions</h4>
                            <p class="text-white/90 text-sm md:text-lg font-medium leading-relaxed hidden md:block">Captivating  with high-visibility digital displays for advertising, public information, and brand awareness..</p>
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

            <!-- Big Image 1 -->
            <div class="aspect-[16/9] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/Grand_LED_9130.webp"
                     class="w-full h-full object-cover"
                     alt="Workspace 1">
            </div>

            <!-- Middle 2 Images -->
            <div class="grid grid-cols-2 gap-4 w-full">

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/Grandled_059138.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 2">
                </div>

                <div class="aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/Grandled_142236.webp"
                         class="w-full h-full object-cover"
                         alt="Workspace 3">
                </div>

            </div>

            <!-- Big Image 2 -->
            <div class="aspect-[16/9] bg-brand-surface rounded-2xl overflow-hidden shadow-sm">
                <img loading="lazy" decoding="async" src="../assets/images/products-images/vehicles/outdoor/Grandled_190259.webp"
                     class="w-full h-full object-cover"
                     alt="Workspace 4">
            </div>

        </div>
    </div>
</section>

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
                        <span>OUTDOOR VIDEO WALLS</span>
                        <span>ABSOLUTE VISIBILITY</span>
                        <span>OUTDOOR VIDEO WALLS</span>
                        <span>ABSOLUTE VISIBILITY</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-20 flex flex-col items-center gs-reveal">
                <i class="ph-bold ph-paper-plane-tilt text-3xl lg:text-5xl text-brand-red mb-4 lg:mb-6 animate-bounce"></i>
                <div class="overflow-hidden mb-4">
                    <h2 class="gs-cta-text text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tighter leading-[1] font-heading transform translate-y-0">
                        INTERESTED IN <br><span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">THIS PRODUCT?</span>
                    </h2>
                </div>
                <p class="text-sm md:text-base lg:text-xl text-white/80 mb-6 lg:mb-8 font-medium max-w-xl leading-relaxed drop-shadow-md">
                    Partner with India's leading visual technology experts. Let's build something extraordinary together.
                </p>
                
                <a href="/contact" class="cursor-hover bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-[10px] lg:text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3 relative z-20">
                    Contact Us <i class="ph-bold ph-arrow-right text-lg lg:text-xl"></i>
                </a>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- ================= GSAP & Scripts ================= -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // --- 1. Navbar Setup ---
            const header = document.getElementById('header');
            gsap.to(header, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });

            // --- 2. Navbar Scroll Logic ---
            const navbar = document.getElementById('navbar');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('pt-2'); 
                    header.classList.remove('pt-4');
                    navbar.classList.add('shadow-md', 'bg-white/95'); 
                    navbar.classList.remove('shadow-glass');
                } else {
                    header.classList.add('pt-4'); 
                    header.classList.remove('pt-2');
                    navbar.classList.add('shadow-glass'); 
                    navbar.classList.remove('shadow-md', 'bg-white/95');
                }
            });
            window.dispatchEvent(new Event('scroll'));

            // --- 3. Mobile Menu Toggle ---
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

            // ================= ADVANCED GSAP ANIMATIONS =================

            // Mobile Horizontal Scrolling for Highlights
            let mmMobile = gsap.matchMedia();
            mmMobile.add("(max-width: 1023px)", () => {
                let track = document.getElementById("mobile-highlights-track");
                let wrapper = document.getElementById("highlights-section");
                if (track && wrapper) {
                    let moveAmount = () => track.scrollWidth - window.innerWidth + 48;
                    gsap.to(track, {
                        x: () => -moveAmount(),
                        ease: "none",
                        scrollTrigger: {
                            trigger: wrapper,
                            start: "top 10%",
                            end: () => "+=" + moveAmount(),
                            pin: true,
                            pinSpacing: true,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    });
                }
            });

            // A. Hero Parallax & Text Reveal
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

            // C. How To Use - Steps Stagger
            gsap.utils.toArray('.gs-step').forEach((step, i) => {
                gsap.fromTo(step, 
                    { opacity: 0, x: 30 },
                    { scrollTrigger: { trigger: step, start: "top 70%" }, opacity: 1, x: 0, duration: 0.8, ease: "power2.out" }
                );
            });

            // D. Deployments Sticky Stack Animation
            const deployCards = gsap.utils.toArray('.deploy-card');
            deployCards.forEach((card, i) => {
                if (i === deployCards.length - 1) return; // Skip the last card
                
                gsap.to(card, {
                    scale: 0.9,
                    opacity: 0.4,
                    scrollTrigger: {
                        trigger: deployCards[i + 1],
                        start: "top bottom",
                        end: "top 20%",
                        scrub: true
                    }
                });
            });

        });
    </script>
<!-- ================= FLOATING CONTACT BUTTONS ================= -->
<div class="fixed bottom-6 right-6 z-[90] flex flex-col-reverse items-center gap-3">
    <!-- Main Toggle Button -->
    <button id="floating-toggle" class="w-12 h-12 md:w-14 md:h-14 bg-brand-dark text-white rounded-full shadow-stack flex items-center justify-center transition-transform hover:bg-brand-red z-10 relative cursor-pointer outline-none border border-brand-light/20">
        <span id="floating-text" class="font-bold text-[8px] md:text-[9px] uppercase tracking-wide transition-all duration-300">Contact</span>
    </button>
    
    <!-- Expandable Icons Menu -->
    <div id="floating-menu" class="flex flex-col gap-3 transition-all duration-300 origin-bottom scale-0 opacity-0 pointer-events-none mb-1 items-center">
        <!-- WhatsApp -->
        <a href="https://wa.me/918825521101" target="_blank" class="w-10 h-10 md:w-12 md:h-12 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
            <i class="ph-fill ph-whatsapp-logo text-xl md:text-2xl"></i>
        </a>
        <!-- Phone -->
        <a href="tel:+918825521101" class="w-10 h-10 md:w-12 md:h-12 bg-[#007BFF] text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
            <i class="ph-fill ph-phone text-xl md:text-2xl"></i>
        </a>
    </div>
</div>

<!-- ================= FLOATING MENU SCRIPT ================= -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fToggle = document.getElementById('floating-toggle');
        const fMenu = document.getElementById('floating-menu');
        const fText = document.getElementById('floating-text');
        
        // Only run if the elements exist on the page
        if(fToggle && fMenu && fText) {
            let fOpen = false;
            fToggle.addEventListener('click', () => {
                fOpen = !fOpen;
                if(fOpen) {
                    fMenu.classList.remove('scale-0', 'opacity-0', 'pointer-events-none');
                    fMenu.classList.add('scale-100', 'opacity-100', 'pointer-events-auto');
                    // Change to an "X" when the menu is open
                    fText.innerHTML = '<i class="ph-bold ph-x text-lg md:text-xl"></i>';
                } else {
                    fMenu.classList.add('scale-0', 'opacity-0', 'pointer-events-none');
                    fMenu.classList.remove('scale-100', 'opacity-100', 'pointer-events-auto');
                    // Change back to text when closed
                    fText.innerHTML = 'Contact';
                }
            });
        }
    });
</script>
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


