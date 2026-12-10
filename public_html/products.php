<?php require_once __DIR__ . '/includes/cms.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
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
    <meta name="description" content="Explore FineDots' premium range of Indoor, Outdoor, 3D, and Industrial LED Video Walls. Discover the perfect digital display solution for your project.">
    <title>Our Product Systems | FineDots Visual Technology</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <!-- Google Fonts -->
    <link rel="preload" href="/assets/fonts/PlusJakartaSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.min.css?v=20261210">
    
    <!-- Tailwind CSS -->

    
    <!-- Phosphor Icons -->


    <!-- Tailwind Configuration -->
    

    <style>
        /* ---------------- Typography ---------------- */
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
            cursor: auto; /* Normal Cursor */
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ---------------- Infinite Text Marquee ---------------- */
        .marquee-container { 
            display: flex; 
            width: max-content;
            animation: scrollText 40s linear infinite; 
        }
        @keyframes scrollText { 
            0% { transform: translateX(0); } 
            100% { transform: translateX(-50%); } 
        }

        /* ---------------- Navigation Glassmorphism ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* ---------------- Hero Gradient & Backgrounds ---------------- */
        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #c2c2c2 50%, #7b7a84 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bg-tech-grid {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ---------------- Interactive Hover Effects ---------------- */
        .hover-card-depth { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s; }
        .hover-card-depth:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(190, 5, 9, 0.2); }
        
        .feature-item { transition: all 0.3s ease; }
        .feature-item:hover { color: #be0509; transform: translateX(5px); }

        /* Floating animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-delayed { animation: float 6s ease-in-out 3s infinite; }

        /* Hero Background Animations */
        @keyframes grid-pan {
            0% { background-position: 0% 0%; }
            100% { background-position: 40px 40px; }
        }
        .animate-grid-pan { animation: grid-pan 3s linear infinite; }

        @keyframes blob-float {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob-float 15s infinite alternate ease-in-out; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }

        @keyframes light-trail {
            0% { transform: translateY(-100%); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(500%); opacity: 0; }
        }
        .animate-trail { animation: light-trail 4s linear infinite; }

        /* Initial Hide for GSAP Reveal */
        .reveal-up { opacity: 0; transform: translateY(30px); }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative">

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main id="main-wrapper">
        <!-- ================= 1. PRODUCTS HERO SECTION ================= -->
        <section class="relative pt-40 pb-16 md:pt-56 md:pb-20 bg-brand-dark overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem]">
            
            <!-- Animated Background Grid -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
                <div class="parallax w-[120%] h-[120%] -top-[10%] -left-[10%] absolute bg-tech-grid animate-grid-pan" data-speed="0.3"></div>
            </div>
            
            <!-- Animated Glowing Orbs (Blobs) -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div class="absolute top-[-20%] left-[-10%] w-[400px] h-[400px] md:w-[600px] md:h-[600px] bg-brand-red/20 rounded-full mix-blend-screen filter blur-[100px] md:blur-[150px] animate-blob"></div>
                <div class="absolute top-[20%] right-[-10%] w-[300px] h-[300px] md:w-[500px] md:h-[500px] bg-brand-slate/20 rounded-full mix-blend-screen filter blur-[100px] md:blur-[120px] animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-[-10%] left-[20%] w-[300px] h-[300px] bg-white/5 rounded-full mix-blend-screen filter blur-[80px] animate-blob animation-delay-4000"></div>
            </div>

            <!-- Light Trails / Data Streams -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none hidden md:block opacity-50">
                <div class="absolute left-[15%] top-0 w-[1px] h-[150px] bg-gradient-to-b from-transparent via-brand-red to-transparent animate-trail"></div>
                <div class="absolute left-[50%] top-0 w-[2px] h-[200px] bg-gradient-to-b from-transparent via-white to-transparent animate-trail" style="animation-duration: 5s; animation-delay: 1.5s;"></div>
                <div class="absolute left-[85%] top-0 w-[1px] h-[100px] bg-gradient-to-b from-transparent via-brand-red to-transparent animate-trail" style="animation-duration: 3s; animation-delay: 0.5s;"></div>
            </div>

            <!-- Floating Tech Particles -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none hidden md:block">
                <div class="parallax w-full h-full" data-speed="-0.2">
                    <div class="absolute top-[20%] left-[10%] w-4 h-4 border border-brand-red/50 rounded-full animate-float"></div>
                    <div class="absolute top-[60%] right-[15%] w-2 h-2 bg-brand-red/80 rounded-full animate-float-delayed shadow-glow"></div>
                    <div class="absolute top-[30%] right-[20%] w-6 h-6 border border-brand-light/20 rounded animate-float" style="animation-delay: 1s;"></div>
                    <div class="absolute bottom-[20%] left-[20%] w-3 h-3 bg-brand-slate/50 rounded-full animate-pulse"></div>
                </div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 text-center flex flex-col items-center">
                <h1 class="text-5xl md:text-7xl lg:text-[7.5rem] font-black text-white font-heading mb-6 tracking-tighter leading-none reveal-up">
                    Designed For <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Visibility.</span>
                </h1>
                
                <p class="text-lg md:text-xl lg:text-2xl text-brand-light font-medium leading-relaxed max-w-3xl reveal-up">
                    Explore our complete LED ecosystem—from high-impact outdoor billboards to ultra-fine indoor displays and immersive 3D solutions, built to power every environment.
                </p>

                <!-- Scroll Indicator -->
                <div class="mt-16 flex flex-col items-center gap-2 text-brand-light reveal-up">
                    <div class="w-[1px] h-16 bg-gradient-to-b from-brand-red to-transparent"></div>
                </div>
            </div>
        </section>
        

        

        <!-- ================= 1. INDOOR VIDEO WALLS (Image Left, Text Right) ================= -->
        <?php if (fdc_visible('product', 'indoor-video-walls')): $fdcP = fdc_written('product', 'indoor-video-walls'); ?><section id="indoor" class="product-section py-16 md:py-24 bg-brand-surface relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row-reverse items-center gap-12 lg:gap-16">
                    
                    <!-- Text Content -->
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-white border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-dark hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-monitor-play text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-dark pl-4 py-1">
                                01 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', 'Indoor Video Walls') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-slate font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'P2.5, P2, P1.8 Series') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Designed for precision viewing. Featuring ultra-fine pixel pitch and high refresh rates, these seamless displays produce crystal-clear, flicker-free visuals for corporate, retail, and control room environments.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-white rounded-3xl border border-brand-light/20 shadow-sm hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Fine Pixel Pitch Technology</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">3840Hz High Refresh Rate</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Seamless Panel Integration</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Accurate Color Reproduction</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', 'indoor-video-walls', '/products/indoor-video-walls') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <!-- Visual Content -->
                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-white/10 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                <i class="ph-fill ph-monitor-play absolute text-[25rem] text-white/[0.03] group-hover:-translate-y-6 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-white text-brand-dark rounded-full flex items-center justify-center shadow-lg mb-6">
                                        <i class="ph-fill ph-monitor-play text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">Indoor Display</span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-white transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>

         <!-- ================= 2. OUTDOOR VIDEO WALLS (Text Left, Image Right) ================= -->
        <?php if (fdc_visible('product', 'outdoor-video-walls')): $fdcP = fdc_written('product', 'outdoor-video-walls'); ?><section id="outdoor" class="product-section py-16 md:py-24 bg-white relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                    
                    <!-- Text Content -->
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-brand-surface border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-red hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-sun-dim text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-red pl-4 py-1">
                                02 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', 'Outdoor Video Walls') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-red font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'P3, P4, P5, P6 Series') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Engineered for extreme environments. Our outdoor LED systems deliver exceptional brightness, high contrast, and IP65+ protection—ensuring consistent visibility even under direct sunlight and harsh weather conditions.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-brand-surface rounded-3xl border border-brand-light/20 hover-card-depth">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 cursor-default">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Ultra-High Brightness</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">IP65+ Weatherproof Design</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Wide Viewing Angles</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Optimized Power Efficiency</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', 'outdoor-video-walls', '/products/outdoor-video-walls') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <!-- Visual Content -->
                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white/10 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                <i class="ph-fill ph-sun-dim absolute text-[25rem] text-white/[0.03] -rotate-12 group-hover:rotate-0 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-brand-red text-white rounded-full flex items-center justify-center shadow-glow mb-6">
                                        <i class="ph-fill ph-sun-dim text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">Outdoor Display</span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-brand-red transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>

        <!-- ================= 3. INDUSTRIAL DISPLAYS (Text Left, Image Right, Heavy Duty Theme) ================= -->
        <?php if (fdc_visible('product', 'industrial-displays')): $fdcP = fdc_written('product', 'industrial-displays'); ?><section id="industrial" class="product-section py-16 md:py-24 bg-white relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                    
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-brand-surface border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-red hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-factory text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-red pl-4 py-1">
                                03 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', 'Industrial Displays') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-red font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'Heavy-Duty Performance Systems') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Built for mission-critical environments. These industrial-grade LED panels ensure clear data visibility and reliable operation in factories, warehouses, and demanding conditions.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-brand-surface rounded-3xl border border-brand-light/20 hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Rugged Enclosure Design</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Dust & Heat Resistance</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">24/7 Continuous Operation</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">High Visibility Output</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', 'industrial-displays', '/products/industrial-displays') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-red text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-dark shadow-glow hover:shadow-lg group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-[#181818] p-8 lg:p-12 border border-brand-red/20 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_var(--tw-gradient-stops))] from-brand-red/20 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-brand-red/10 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTTAgNDBoNDBWMEgwem0yMCAyMGMtNS41IDAtMTAtNC41LTEwLTEwczQuNS0xMCAxMC0xMCAxMCA0LjUgMTAgMTAtNC41IDEwLTEwIDEweiIgZmlsbD0iI2ZmZmZmZiIgZmlsbC1vcGFjaXR5PSIwLjAxIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2cpIi8+PC9zdmc+')]">
                                <i class="ph-fill ph-factory absolute text-[25rem] text-brand-red/[0.05] group-hover:scale-110 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-black/40 backdrop-blur-xl border border-brand-red/30 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-brand-red text-white rounded-full flex items-center justify-center shadow-glow mb-6">
                                        <i class="ph-fill ph-factory text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">Industrial Panel</span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-brand-red transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>

         <!-- ================= 4. 3D VIDEO WALLS (Image Left, Text Right) ================= -->
        <?php if (fdc_visible('product', '3d-video-walls')): $fdcP = fdc_written('product', '3d-video-walls'); ?><section id="3d" class="product-section py-16 md:py-24 bg-brand-surface relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row-reverse items-center gap-12 lg:gap-16">
                    
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-white border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-dark hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-cube-transparent text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-dark pl-4 py-1">
                                04 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', '3D Video Walls') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-slate font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'Advanced Naked-Eye 3D') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Transform spaces into immersive visual experiences. Our naked-eye 3D LED solutions create depth, realism, and high-impact engagement without the need for wearable devices.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-white rounded-3xl border border-brand-light/20 shadow-sm hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Curved & Custom Structures</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">High Contrast Rendering</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Advanced Content Mapping</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Enhanced Depth Perception</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', '3d-video-walls', '/products/3d-video-walls') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_var(--tw-gradient-stops))] from-brand-light/20 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                <i class="ph-fill ph-cube-transparent absolute text-[25rem] text-white/[0.03] group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-1000"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-white text-brand-dark rounded-full flex items-center justify-center shadow-lg mb-6">
                                        <i class="ph-fill ph-cube-transparent text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">3D Display Systems</span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-white transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>


        <!-- ================= 5. VEHICLE ADVERTISING (Text Left, Image Right) ================= -->
        <?php if (fdc_visible('product', 'vehicle-advertising-displays')): $fdcP = fdc_written('product', 'vehicle-advertising-displays'); ?><section id="vehicle" class="product-section py-16 md:py-24 bg-white relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                    
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-brand-surface border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-red hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-car-profile text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-red pl-4 py-1">
                                05 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', 'Vehicle Advertising Displays') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-red font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'Mobile LED Solutions') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Extend your reach beyond fixed spaces. Our vehicle-mounted LED systems are engineered for durability, stability, and performance—turning fleets into powerful mobile advertising platforms.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-brand-surface rounded-3xl border border-brand-light/20 hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Anti-Vibration Engineering</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Low Power Consumption</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Remote Content Management</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Reinforced Structural Build</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', 'vehicle-advertising-displays', '/products/vehicle-advertising-displays') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-brand-red/20 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                <i class="ph-fill ph-car-profile absolute text-[25rem] text-white/[0.03] group-hover:translate-x-10 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-brand-red text-white rounded-full flex items-center justify-center shadow-glow mb-6">
                                        <i class="ph-fill ph-car-profile text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">Mobile Display</span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-brand-red transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>

        
        <!-- ================= 5. Creative Displays (Text Left, Image Right) ================= -->
        <?php if (fdc_visible('product', 'creative-displays')): $fdcP = fdc_written('product', 'creative-displays'); ?><section id="creative" class="product-section py-16 md:py-24 bg-white relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                    
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-brand-surface border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-red hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-car-profile text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-red pl-4 py-1">
                                06 — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_t($fdcP, 'title', 'Creative Displays') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-red font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_t($fdcP, 'series', 'Transparent LED Solutions') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_t($fdcP, 'short_description', 'Turn ordinary glass facades and retail windows into dynamic, high-definition advertising canvases.') ?>

                        </p>

                        <div class="mb-12 p-8 bg-brand-surface rounded-3xl border border-brand-light/20 hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php if (fdc_changed($fdcP, 'features')): ?><?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?><?php else: ?>                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Crystal Clear Visiblity</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Daylight Visible</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">High Transparancy</span>
                                </li>
                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm">Infinite Creativity</span>
                                </li>
<?php endif; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_href('product', 'creative-displays', '/products/creative-displays') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-brand-red/20 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                
                                <!-- Background Icon -->
                                <i class="ph-fill ph-lightbulb-filament absolute text-[25rem] text-white/[0.03] group-hover:translate-x-10 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    
                                    <!-- Main Icon -->
                                    <div class="w-20 h-20 bg-brand-red text-white rounded-full flex items-center justify-center shadow-glow mb-6">
                                        <i class="ph-fill ph-lightbulb-filament text-4xl"></i>
                                    </div>

                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2">
                                        Creative Display
                                    </span>
                                    
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">
                                        View Technical Specs
                                    </span>
                                </div>
                            </div>

                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-brand-red transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section><?php endif; ?>


       

<?php foreach (fdc_cms_only('product') as $fdcN => $fdcP): ?>

        <section id="<?= fdc_e($fdcP['slug']) ?>" class="product-section py-16 md:py-24 bg-brand-surface relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row-reverse items-center gap-12 lg:gap-16">
                    
                    <!-- Text Content -->
                    <div class="w-full lg:w-1/2 product-text">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 bg-white border border-brand-light/30 shadow-sm rounded-2xl flex items-center justify-center text-brand-dark hover-card-depth transition-transform cursor-hover">
                                <i class="ph-fill ph-monitor-play text-3xl"></i>
                            </div>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-[0.2em] uppercase border-l-2 border-brand-dark pl-4 py-1">
                                <?= sprintf('%02d', 6 + $fdcN + 1) ?> — Category
                            </p>
                        </div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 font-heading tracking-tighter leading-tight">
                            <?= fdc_e($fdcP['data']['title'] ?? '') ?>

                        </h2>
                        <h3 class="text-lg md:text-xl text-brand-slate font-bold mb-8 tracking-widest uppercase">
                            <?= fdc_e($fdcP['data']['series'] ?? '') ?>

                        </h3>
                        
                        <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-12">
                            <?= fdc_e($fdcP['data']['short_description'] ?? '') ?>

                        </p>

                        <div class="mb-12 p-8 bg-white rounded-3xl border border-brand-light/20 shadow-sm hover-card-depth cursor-default">
                            <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
<?php foreach (fdc_card_features($fdcP) as $fdcF): ?>

                                <li class="flex items-start gap-3 feature-item cursor-hover">
                                    <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                                    <span class="text-brand-dark font-bold text-sm"><?= fdc_e($fdcF) ?></span>
                                </li>
<?php endforeach; ?>                            </ul>
                        </div>

                        <a href="<?= fdc_e('products/' . $fdcP['slug']) ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                            Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>

                    <!-- Visual Content -->
                    <div class="w-full lg:w-1/2 product-visual">
                        <div class="block relative aspect-square md:aspect-[4/3] rounded-[3rem] overflow-hidden group shadow-premium hover-card-depth bg-brand-dark p-8 lg:p-12 border border-white/10 cursor-hover">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-white/10 to-transparent"></div>
                            
                            <div class="relative w-full h-full border border-white/5 rounded-2xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                <i class="ph-fill ph-monitor-play absolute text-[25rem] text-white/[0.03] group-hover:-translate-y-6 transition-all duration-700"></i>
                                
                                <div class="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-10 rounded-[2rem] flex flex-col items-center text-center max-w-[80%] animate-float shadow-glass">
                                    <div class="w-20 h-20 bg-white text-brand-dark rounded-full flex items-center justify-center shadow-lg mb-6">
                                        <i class="ph-fill ph-monitor-play text-4xl"></i>
                                    </div>
                                    <span class="text-white font-black text-2xl font-heading tracking-tight mb-2"><?= fdc_e($fdcP['data']['title'] ?? '') ?></span>
                                    <span class="text-brand-light font-medium text-xs tracking-widest uppercase">View Technical Specs</span>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 h-2 w-0 bg-white transition-all duration-500 group-hover:w-full rounded-b-[3rem]"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
<?php endforeach; ?>        <!-- ================= FAQ SECTION ================= -->
        <section id="faq" class="py-16 md:py-24 bg-brand-surface relative overflow-hidden border-b border-brand-light/20">
            <div class="max-w-4xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12 md:mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-brand-dark mb-4 font-heading tracking-tighter">
                        Frequently Asked Questions
                    </h2>
                    <p class="text-lg text-brand-slate font-medium">
                        Everything you need to know about our LED display solutions.
                    </p>
                </div>

                <div class="space-y-4" id="faq-container">
                    
                    <!-- FAQ 1 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">What is P10, P6, P5, P4?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                P is Nothing but its Pixel, which means a gap between the two LED lamps. eg: if P10 means 10mm gap between the Lamps which Produce normal Resolution, In P4 - LED lamps have only 4mm gap thus produce a high-resolution video (HD).
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Can I change the contents of display?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, You can change any content like Text, border design, image, video, time, animation, and all with your Mobile phone or Pc.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">How long last display works?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                It varies on Operating conditions like Temperature, continuous run, Brightness used, and mainly Quality of materials. in our company uses only high-quality materials thus Approximately Long Last for 50000 Hours of usage.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Can I use Any language?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, you can use All Languages, with different font styles also.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Is Display is works in daytime?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, you can use in day & night.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Are your outdoor LED displays waterproof?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, our outdoor LED displays are built with IP65 or higher ratings, meaning they are fully protected against dust and water jets, ensuring reliable performance in harsh weather conditions.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">What is the difference between Indoor and Outdoor LED screens?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Outdoor screens have much higher brightness to combat sunlight and are weather-proofed (IP65+). Indoor screens prioritize higher resolution (lower pixel pitch) and tighter viewing angles since they are viewed from closer distances in controlled lighting.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">What is Naked-Eye 3D LED technology?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                It is a specialized display setup, usually with a curved corner, that plays custom-mapped content to create a realistic 3D optical illusion without the viewer needing 3D glasses.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 9 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Can LED displays be curved or customized in shape?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Absolutely. We use flexible LED modules and custom-engineered cabinets to create curved, cylindrical, or completely custom-shaped displays to fit your architectural needs.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 10 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">What is the viewing angle of your LED displays?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Our LED displays typically offer a wide viewing angle of up to 160° horizontally and vertically, ensuring clear visibility for audiences spread across a wide area without color distortion.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 11 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">How do I maintain and clean the LED display?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Regular maintenance involves wiping the screen gently with a dry, soft cloth. Many of our models also feature front-access maintenance, making it easy to swap out individual modules without dismantling the whole wall.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 12 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Do you provide installation services?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, we provide end-to-end services including site inspection, structural design, professional installation, and final software configuration to ensure a seamless setup.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 13 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">How much power does an LED video wall consume?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Power consumption varies based on size, brightness, and pixel pitch. However, our displays utilize energy-efficient LED technology and smart power supplies to minimize electricity usage without compromising brightness.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 14 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">Can the display automatically adjust its brightness?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                Yes, we can integrate light sensors that automatically adjust the screen's brightness based on ambient lighting conditions, saving energy and preventing glare at night.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 15 -->
                    <div class="bg-white rounded-2xl border border-brand-light/20 overflow-hidden transition-all duration-300">
                        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none hover:bg-brand-surface transition-colors cursor-hover">
                            <span class="font-bold text-brand-dark text-[15px] md:text-lg pr-4">What kind of support and warranty do you offer?</span>
                            <i class="ph-bold ph-caret-down text-brand-red transition-transform duration-300 text-xl shrink-0"></i>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 text-brand-slate font-medium text-sm md:text-base leading-relaxed border-t border-brand-light/10 pt-4">
                                We offer comprehensive technical support and a standard warranty on parts and labor. Extended maintenance contracts are also available to ensure your display runs perfectly for years.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= 7. BOTTOM CONSULTATION CTA ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse z-0"></div>
            
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>TRANSFORM YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>TRANSFORM YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-chat-circle-text text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black text-white mb-4 tracking-tighter leading-[1.1] uppercase font-heading">
                    Transform your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Space.</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    Our technical engineers are ready to analyze your space, ambient light conditions, and structural requirements to recommend the perfect LED solution.
                </p>
                
                <a href="/contact" class="cursor-hover bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Schedule Consultation <i class="ph-bold ph-arrow-right text-lg"></i>
                </a>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- GSAP Scripts -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // Reveal header
            gsap.to("#header", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });

            // 1. Navbar Scroll Logic
            const header = document.getElementById('header');
            const navbar = document.getElementById('navbar');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('pt-2');
                    header.classList.remove('pt-4');
                    navbar.classList.add('py-2', 'bg-white/95');
                    navbar.classList.remove('py-3', 'bg-white/85');
                } else {
                    header.classList.add('pt-4');
                    header.classList.remove('pt-2');
                    navbar.classList.add('py-3', 'bg-white/85');
                    navbar.classList.remove('py-2', 'bg-white/95');
                }
            });

            // 2. Mobile Menu Toggle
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
            document.querySelectorAll('.mobile-link').forEach(link => {
                link.addEventListener('click', toggleMenu);
            });

            // 3. Parallax Hero Effect
            window.addEventListener('scroll', () => {
                requestAnimationFrame(() => {
                    const scrolled = window.scrollY;
                    document.querySelectorAll('.parallax').forEach(el => {
                        const speed = el.getAttribute('data-speed');
                        el.style.transform = `translateY(${scrolled * speed}px)`;
                    });
                });
            });

            // 4. GSAP Reveal Animations
            // Standard reveals for Hero & Contact
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.90);

            // Advanced Staggered Scrolling for Product Sections
            gsap.utils.toArray('.product-section').forEach(section => {
                gsap.set(section, { perspective: 1000 }); // Enable 3D depth

                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: section,
                        start: "top 75%", // Triggers dynamically as you scroll in
                    }
                });

                // Cascade the text elements up
                const textItems = section.querySelectorAll('.product-text > *');
                tl.fromTo(textItems,
                    { opacity: 0, y: 40 },
                    { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power3.out" },
                    0
                );

                // Pop and rotate the visual card in
                const visualCard = section.querySelector('.product-visual');
                tl.fromTo(visualCard,
                    { opacity: 0, scale: 0.85, rotationY: 15, x: 30 },
                    { opacity: 1, scale: 1, rotationY: 0, x: 0, duration: 1.2, ease: "expo.out" },
                    0.2
                );
            });

            // 5. FAQ Accordion Logic
            const faqBtns = document.querySelectorAll('.faq-btn');
            faqBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('i');
                    const isOpen = content.style.maxHeight;

                    // Close all others
                    document.querySelectorAll('.faq-content').forEach(el => {
                        el.style.maxHeight = null;
                        el.style.opacity = 0;
                    });
                    document.querySelectorAll('.faq-btn i').forEach(el => {
                        el.style.transform = 'rotate(0deg)';
                    });

                    // Open the clicked one if it wasn't already open
                    if (!isOpen) {
                        content.style.maxHeight = content.scrollHeight + "px";
                        content.style.opacity = 1;
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });
        });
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