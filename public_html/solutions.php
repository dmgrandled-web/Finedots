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
    <meta name="description" content="Discover the narrative behind FineDots Visual Technology. India's premier manufacturer and integrator of high-definition LED video walls and digital architecture.">
    <title>Solutions | FineDots Visual Technology</title>
    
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
            cursor: auto; /* Restored Normal Cursor */
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }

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

        /* ---------------- Hero Background Animations ---------------- */
        .bg-tech-grid {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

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

        /* ---------------- Portfolio Specific Styles ---------------- */
        .filter-btn.active {
            background-color: #111111;
            color: #ffffff;
            border-color: #111111;
        }
        
        /* Smooth filter transitions */
        .solution-card {
            transition: opacity 0.4s ease, transform 0.4s ease, filter 0.4s ease;
            transform-origin: center top;
        }
        .solution-card.hidden-card {
            opacity: 0;
            transform: scale(0.95);
            pointer-events: none;
            position: absolute; /* Takes it out of flow smoothly */
            visibility: hidden;
        }

        .portfolio-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(17,17,17,0.95) 0%, rgba(17,17,17,0.6) 40%, rgba(17,17,17,0.1) 100%);
            z-index: 1;
            transition: all 0.5s ease;
        }
        .portfolio-card:hover::before {
            background: linear-gradient(to top, rgba(190,5,9,0.95) 0%, rgba(17,17,17,0.8) 50%, rgba(17,17,17,0.4) 100%);
        }
        
        .portfolio-bg-pattern {
            background-image: radial-gradient(#333 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* 3D Floating Panels */
        .perspective-1000 { perspective: 1000px; }
        .panel-float-1 { animation: float-panel 6s ease-in-out infinite; }
        .panel-float-2 { animation: float-panel 8s ease-in-out infinite 1s; }
        .panel-float-3 { animation: float-panel 7s ease-in-out infinite 2s; }
        
        @keyframes float-panel {
            0% { transform: translateY(0) rotateX(15deg) rotateY(-20deg); }
            50% { transform: translateY(-20px) rotateX(20deg) rotateY(-15deg); }
            100% { transform: translateY(0) rotateX(15deg) rotateY(-20deg); }
        }
        
        /* Initial Hide for GSAP Reveal */
        .reveal-up { opacity: 0; transform: translateY(30px); }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative">

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main id="main-wrapper">
        <!-- ================= 1. SOLUTIONS HERO SECTION ================= -->
        <section class="relative pt-40 pb-20 md:pt-56 md:pb-32 bg-brand-dark overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem]">
            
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
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    
                    <div class="max-w-2xl relative z-20 reveal-up">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                            <span class="text-white font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">The FineDots Gallery</span>
                        </div>
                        
                        <h1 class="text-5xl md:text-7xl lg:text-[5.5rem] font-black text-white font-heading tracking-tighter leading-[0.95] mb-8">
                            Visual Spaces<br>
                            <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Elevated.</span>
                        </h1>
                        
                        <p class="text-lg md:text-xl text-brand-light font-medium max-w-2xl leading-relaxed mb-10 border-l-2 border-brand-red pl-5 md:pl-6">
                            From large-format outdoor screens to refined indoor displays, see how we engineer environments that capture attention.
                        </p>

                        <div class="flex items-center gap-6">
                            <a href="#solutions-grid" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red hover:shadow-glow transition-all duration-300 group">
                                <i class="ph-bold ph-arrow-down text-xl group-hover:translate-y-1 transition-transform"></i>
                            </a>
                            <span class="text-white text-xs md:text-sm font-bold uppercase tracking-widest">Explore Installations</span>
                        </div>
                    </div>

                    <div class="relative h-[400px] md:h-[500px] hidden lg:block perspective-1000 z-10 w-full reveal-up" style="transition-delay: 0.2s;">
                        <div class="absolute top-10 right-20 w-[300px] h-[400px] bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl panel-float-2 shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-slate/20 to-transparent"></div>
                            <div class="absolute bottom-4 right-4"><i class="ph-fill ph-circuitry text-white/20 text-4xl"></i></div>
                        </div>
                        
                        <div class="absolute top-20 right-40 w-[320px] h-[350px] bg-brand-red/10 backdrop-blur-md border border-brand-red/30 rounded-2xl panel-float-3 shadow-[0_0_60px_rgba(190,5,9,0.2)] overflow-hidden flex items-center justify-center">
                            <i class="ph-duotone ph-diamonds-four text-8xl text-brand-red/30"></i>
                        </div>
                        
                        <div class="absolute top-32 right-10 w-[360px] h-[240px] bg-[#111] backdrop-blur-2xl border border-white/20 rounded-2xl panel-float-1 shadow-[0_30px_60px_rgba(0,0,0,0.8)] overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                            <div class="absolute inset-0 bg-[url('/assets/images/products-images/vehicles/outdoor/13.webp')] bg-cover bg-center opacity-40 group-hover:opacity-60 transition-opacity duration-500 mix-blend-luminosity"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6 flex justify-between items-end">
                                <div>
                                    <span class="text-brand-red text-[10px] font-black uppercase tracking-widest flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> LIVE</span>
                                    <h3 class="text-white font-bold text-lg md:text-xl mt-1 leading-tight font-heading">Immersive Architecture</h3>
                                </div>
                                <div class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center backdrop-blur-md text-white/70">
                                    <i class="ph-fill ph-play"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= 2. PORTFOLIO GRID ================= -->
        <section class="py-20 md:py-32 bg-white relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="flex flex-wrap items-center justify-center gap-3 mb-16 md:mb-24 reveal-up" id="filter-container">
                    <button class="filter-btn active px-6 md:px-8 py-3 rounded-full border border-brand-dark bg-brand-dark text-white text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 shadow-lg hover:scale-105" data-filter="all">
                        All Sectors
                    </button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="advertising">Advertising</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="education">Education</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="entertainment">Entertainment</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="healthcare">Healthcare</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="hospitality">Hospitality</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="retail">Retail</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="specialty">Specialty</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="transit">Transit</button>
                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="worship">Worship</button><?php foreach (fdc_extra_filters('solution', ['advertising', 'education', 'entertainment', 'healthcare', 'hospitality', 'retail', 'specialty', 'transit', 'worship']) as $fdcC => $fdcName): ?>

                    <button class="filter-btn px-6 md:px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm hover:scale-105" data-filter="<?= fdc_e($fdcC) ?>"><?= fdc_e($fdcName) ?></button><?php endforeach; ?>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 lg:gap-10 reveal-up" id="solutions-grid" style="transition-delay: 0.1s;">
                    
                    <?php if (fdc_visible('solution', 'educational-institution')): ?><a href="<?= fdc_href('solution', 'educational-institution', '/solutions/educational-institution#outdoor') . (fdc_written('solution', 'educational-institution') && fdc_written('solution', 'educational-institution')['slug'] !== 'educational-institution' ? '#outdoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="education">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-student text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Education
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Outdoor Video Wall For School</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Engage students and faculty with high-brightness outdoor communication displays.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'educational-institution')): ?><a href="<?= fdc_href('solution', 'educational-institution', '/solutions/educational-institution#indoor') . (fdc_written('solution', 'educational-institution') && fdc_written('solution', 'educational-institution')['slug'] !== 'educational-institution' ? '#indoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="education">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-student text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Education
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Indoor Video Wall For School</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Engage students and faculty with high-brightness indoor communication displays.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'educational-institution')): ?><a href="<?= fdc_href('solution', 'educational-institution', '/solutions/educational-institution#indoor') . (fdc_written('solution', 'educational-institution') && fdc_written('solution', 'educational-institution')['slug'] !== 'educational-institution' ? '#indoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="education">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-books text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Education
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Indoor Video Wall For College</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Modernize campus auditoriums and halls with crystal-clear indoor panels.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'educational-institution')): ?><a href="<?= fdc_href('solution', 'educational-institution', '/solutions/educational-institution#outdoor') . (fdc_written('solution', 'educational-institution') && fdc_written('solution', 'educational-institution')['slug'] !== 'educational-institution' ? '#outdoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="education">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-books text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Education
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Outdoor Video Wall For College</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Modernize campus auditoriums and halls with crystal-clear outdoor panels.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'retail-solutions')): ?><a href="<?= fdc_href('solution', 'retail-solutions', '/solutions/retail-solutions#indoormalls') . (fdc_written('solution', 'retail-solutions') && fdc_written('solution', 'retail-solutions')['slug'] !== 'retail-solutions' ? '#indoormalls' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="retail">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-storefront text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Retail
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Indoor Video Wall For Malls</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Captivate shoppers with ultra-high resolution retail advertising displays.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'retail-solutions')): ?><a href="<?= fdc_href('solution', 'retail-solutions', '/solutions/retail-solutions#jewellery') . (fdc_written('solution', 'retail-solutions') && fdc_written('solution', 'retail-solutions')['slug'] !== 'retail-solutions' ? '#jewellery' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="retail">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-diamond text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Retail
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Jewellery Showroom Display</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Highlight intricate details with high-contrast, premium indoor screens.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'highways-traffic')): ?><a href="<?= fdc_href('solution', 'highways-traffic', '/solutions/highways-traffic') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="Highways">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-corners-out text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Hihghways
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Highways & Traffic</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Highways & Traffic .</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'advertising-solutions')): ?><a href="<?= fdc_href('solution', 'advertising-solutions', '/solutions/advertising-solutions#outdoor') . (fdc_written('solution', 'advertising-solutions') && fdc_written('solution', 'advertising-solutions')['slug'] !== 'advertising-solutions' ? '#outdoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="advertising">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-door text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Advertising
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Outdoor DOOR Advertising</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">High-impact, weatherproof advertising at critical entry points.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'restaurants-pubs')): ?><a href="<?= fdc_href('solution', 'restaurants-pubs', '/solutions/restaurants-pubs') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="advertising">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-door text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Advertising
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Restaurants & Pubs</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">High-impact, weatherproof advertising at critical entry points.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>



                    <?php if (fdc_visible('solution', 'retail-solutions')): ?><a href="<?= fdc_href('solution', 'retail-solutions', '/solutions/retail-solutions#salon') . (fdc_written('solution', 'retail-solutions') && fdc_written('solution', 'retail-solutions')['slug'] !== 'retail-solutions' ? '#salon' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="retail">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-scissors text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Retail
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">LED Video Wall for Saloon</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Create an immersive, high-end ambiance for luxury grooming spaces.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'advertising-solutions')): ?><a href="<?= fdc_href('solution', 'advertising-solutions', '/solutions/advertising-solutions#cloud') . (fdc_written('solution', 'advertising-solutions') && fdc_written('solution', 'advertising-solutions')['slug'] !== 'advertising-solutions' ? '#cloud' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="advertising">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-cloud-arrow-up text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Advertising
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Cloud based Advertising</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Smart, remotely managed networks for synchronized advertising campaigns.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'bus-solutions')): ?><a href="<?= fdc_href('solution', 'bus-solutions', '/solutions/bus-solutions') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="transit">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-bus text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Transit
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Digital Bus Route Board</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Clear, dynamic, and reliable wayfinding for modern public transportation.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'media-entertainment')): ?><a href="<?= fdc_href('solution', 'media-entertainment', '/solutions/media-entertainment') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="entertainment">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-film-strip text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Entertainment
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Media & Entertainment</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Build excitement with cinematic digital posters and trailer showcases.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'hospitals-video-walls')): ?><a href="<?= fdc_href('solution', 'hospitals-video-walls', '/solutions/hospitals-video-walls#resort') . (fdc_written('solution', 'hospitals-video-walls') && fdc_written('solution', 'hospitals-video-walls')['slug'] !== 'hospitals-video-walls' ? '#resort' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="advertising">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-film-strip text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Advertising
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Resort Video Walls</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Create calm reassurance with informative digital posters and wellness showcases.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'hospitals-video-walls')): ?><a href="<?= fdc_href('solution', 'hospitals-video-walls', '/solutions/hospitals-video-walls#outdoor') . (fdc_written('solution', 'hospitals-video-walls') && fdc_written('solution', 'hospitals-video-walls')['slug'] !== 'hospitals-video-walls' ? '#outdoor' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="healthcare">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-film-strip text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Healthcare
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Hospital Outdoor Walls</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Capture attention with clear, reassuring healthcare messages and service highlights.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'retail-solutions')): ?><a href="<?= fdc_href('solution', 'retail-solutions', '/solutions/retail-solutions#mobile-showroom') . (fdc_written('solution', 'retail-solutions') && fdc_written('solution', 'retail-solutions')['slug'] !== 'retail-solutions' ? '#mobile-showroom' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="retail">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-device-mobile text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Retail
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Mobile Showroom Video Wall</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Dynamic product showcases that match the fast pace of tech retail.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                    <?php if (fdc_visible('solution', 'worship-solutions')): ?><a href="<?= fdc_href('solution', 'worship-solutions', '/solutions/worship-solutions#temple') . (fdc_written('solution', 'worship-solutions') && fdc_written('solution', 'worship-solutions')['slug'] !== 'worship-solutions' ? '#temple' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="worship">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-hands-praying text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Worship
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">LED Video Wall for Temple</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Enhance spiritual experiences with clear, respectful visual communication.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?><?php foreach (fdc_cms_only('solution') as $fdcS): ?>


                    <a href="<?= fdc_e('solutions/' . $fdcS['slug']) ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="<?= fdc_e($fdcS['category']) ?>">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-monitor-play text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> <?= fdc_e($fdcS['category_name'] ?: 'Solution') ?>

                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg"><?= fdc_e($fdcS['data']['title'] ?? $fdcS['title']) ?></h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100"><?= fdc_e($fdcS['data']['short_description'] ?? '') ?></p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a>
<?php endforeach; ?>


                    <?php if (fdc_visible('solution', 'retail-solutions')): ?><a href="<?= fdc_href('solution', 'retail-solutions', '/solutions/retail-solutions#textile') . (fdc_written('solution', 'retail-solutions') && fdc_written('solution', 'retail-solutions')['slug'] !== 'retail-solutions' ? '#textile' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="retail">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-t-shirt text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Retail
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Displays for Textile Shop</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Showcase fabrics and fashion with vibrant, true-to-life color reproduction.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>

                    

                    <?php if (fdc_visible('solution', 'worship-solutions')): ?><a href="<?= fdc_href('solution', 'worship-solutions', '/solutions/worship-solutions#church') . (fdc_written('solution', 'worship-solutions') && fdc_written('solution', 'worship-solutions')['slug'] !== 'worship-solutions' ? '#church' : '') ?>" class="solution-card group portfolio-card relative h-[400px] md:h-[450px] rounded-[2rem] overflow-hidden bg-brand-dark border border-white/10 flex flex-col justify-end p-8" data-category="worship">
                        <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                        <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-6">
                            <i class="ph-duotone ph-church text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                        </div>
                        <div class="absolute top-6 left-6 z-20">
                            <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Worship
                            </span>
                        </div>
                        <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-2xl md:text-3xl font-black text-white font-heading mb-3 leading-tight drop-shadow-lg">Indoor Video Wall for Church</h3>
                            <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">Engage congregations with easily readable lyrics and live sermon feeds.</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                    <i class="ph-bold ph-arrow-up-right"></i>
                                </div>
                                <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">View Case Study</span>
                            </div>
                        </div>
                    </a><?php endif; ?>


                </div>

                <div id="no-results" class="hidden text-center py-24 bg-white rounded-[2rem] border border-brand-light/20 shadow-sm mt-10">
                    <div class="w-20 h-20 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-6 text-brand-light">
                        <i class="ph-fill ph-magnifying-glass text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-brand-dark mb-3 font-heading">No solutions found in this sector</h3>
                    <p class="text-brand-slate font-medium">Try exploring a different category or view all.</p>
                </div>

            </div>
        </section>

        <!-- ================= 3. BOTTOM CTA SECTION ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <!-- Strong Red glowing center -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse z-0"></div>
            
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <!-- Abstract Grid Pattern -->
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <!-- Infinite Text Marquee Background -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>EMPOWER YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>EMPOWER YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-lightning text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black text-white mb-4 tracking-tighter leading-[1.1] uppercase font-heading">
                    Empower your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Space.</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    Our engineering team specializes in custom LED architecture. Let us build a bespoke visual experience tailored exactly to your environment.
                </p>
                
                <a href="/contact" class="cursor-hover bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Start Custom Project <i class="ph-bold ph-arrow-right text-lg"></i>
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
                        if (speed) {
                            el.style.transform = `translateY(${scrolled * speed}px)`;
                        }
                    });
                });
            });

            // 4. GSAP Reveal Animations
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.90);

            // ================= FILTER LOGIC =================
            const filterBtns = document.querySelectorAll('.filter-btn');
            const solutionCards = document.querySelectorAll('.solution-card');
            const noResults = document.getElementById('no-results');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Style Active vs Inactive Buttons
                    filterBtns.forEach(b => {
                        b.classList.remove('active', 'bg-brand-dark', 'text-white', 'border-brand-dark');
                        b.classList.add('bg-white', 'text-brand-slate', 'border-brand-light/60');
                    });
                    
                    btn.classList.add('active', 'bg-brand-dark', 'text-white', 'border-brand-dark');
                    btn.classList.remove('bg-white', 'text-brand-slate', 'border-brand-light/60');

                    const filterValue = btn.getAttribute('data-filter');
                    let visibleCount = 0;

                    // Instantly hide all cards that don't match, gently show those that do
                    // This prevents the layout from breaking or jumping weirdly
                    solutionCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.classList.remove('hidden-card');
                            visibleCount++;
                        } else {
                            card.classList.add('hidden-card');
                        }
                    });

                    if (visibleCount === 0) {
                        setTimeout(() => noResults.classList.remove('hidden'), 50);
                    } else {
                        noResults.classList.add('hidden');
                    }
                    
                    // Re-trigger ScrollTrigger to recalculate positions after layout change
                    setTimeout(() => ScrollTrigger.refresh(), 200);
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