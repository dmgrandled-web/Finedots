<?php require_once __DIR__ . '/includes/perf.php'; ?>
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
    <title>About FineDots | Visual Excellence Redefined</title>
    
    <!-- ================= FAVICON ================= -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <!-- ================= GOOGLE FONTS ================= -->
    <link rel="preload" href="/assets/fonts/PlusJakartaSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.min.css?v=20261210">
    
    <!-- ================= TAILWIND CSS ================= -->

    
    <!-- ================= PHOSPHOR ICONS ================= -->


    <!-- ================= TAILWIND CONFIGURATION ================= -->
    

    <!-- ================= CUSTOM CSS ARCHITECTURE ================= -->
    <style>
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

        .font-action { font-family: 'Zoho Puvi Extrablack', sans-serif !important; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Zoho Puvi', sans-serif !important; }

        body {
            background-color: #ffffff;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            cursor: auto;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .nav-glass {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .text-strict-dark { color: #111111 !important; }
        .text-strict-red { color: #be0509 !important; }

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

        .hero-gradient-text {
            background: linear-gradient(90deg, #111111 0%, #7b7a84 33%, #be0509 66%, #111111 100%);
            background-size: 300% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: gradientMove 8s linear infinite;
        }
        @keyframes gradientMove {
            0% { background-position: 0% center; }
            100% { background-position: -300% center; }
        }

        /* Desktop Seamless Marquees - Sped up from 50s to 25s */
        .seamless-marquee-container { display: flex; width: max-content; animation: seamless-scroll 25s linear infinite; flex-wrap: nowrap; }
        .seamless-marquee-container:hover { animation-play-state: paused; }
        .seamless-marquee-container-right { display: flex; width: max-content; animation: seamless-scroll-right 25s linear infinite; flex-wrap: nowrap; }
        .seamless-marquee-container-right:hover { animation-play-state: paused; }

        @keyframes seamless-scroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        @keyframes seamless-scroll-right { 0% { transform: translateX(-50%); } 100% { transform: translateX(0); } }

        /* Marquee Blocks base styling - Reduced Desktop Gaps for a tighter layout */
        .marquee-block { display: flex; align-items: center; justify-content: flex-start; gap: 3rem; padding-right: 3rem; flex-shrink: 0; flex-wrap: nowrap; }
        .marquee-block-deals { display: flex; align-items: center; justify-content: flex-start; gap: 3rem; padding-right: 3rem; flex-shrink: 0; flex-wrap: nowrap; }

        /* Universal Logo Grayscale Styling (Desktop & Mobile) */
        .client-logo-wrapper img {
            flex-shrink: 0;
            max-width: none;
            filter: grayscale(100%) contrast(1.2) opacity(0.6) drop-shadow(0 4px 6px rgba(0,0,0,0.4));
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .client-logo-wrapper img:hover, .client-logo-wrapper img:active {
            filter: grayscale(0%) opacity(1) drop-shadow(0 0 15px rgba(190,5,9,0.6));
            transform: scale(1.05);
        }

        .prism-scene { width: 100%; height: 320px; perspective: 1500px; display: flex; align-items: center; justify-content: center; }
        .prism { width: 340px; height: 320px; position: relative; transform-style: preserve-3d; }
        
        .prism-face { 
            position: absolute; width: 340px; height: 320px; backface-visibility: hidden; transform-style: flat;
        }
        .prism-face-inner {
            width: 100%; height: 100%; clip-path: polygon(50% 0%, 0% 100%, 100% 100%); display: flex; flex-direction: column; align-items: center; justify-content: flex-end; padding-bottom: 2rem; text-align: center; 
        }

        .prism-face-1 { transform: rotateY(0deg) translateZ(98px); }
        .prism-face-1 .prism-face-inner { background: linear-gradient(135deg, #ffffff, #e5e5e5); color: #111111; }
        .prism-face-2 { transform: rotateY(120deg) translateZ(98px); }
        .prism-face-2 .prism-face-inner { background: linear-gradient(135deg, #f4f4f5, #d1d5db); color: #111111; }
        .prism-face-3 { transform: rotateY(240deg) translateZ(98px); }
        .prism-face-3 .prism-face-inner { background: linear-gradient(135deg, #be0509, #8a0406); color: #ffffff; }

        .bg-dots { background-image: radial-gradient(#c2c2c2 1px, transparent 1px); background-size: 32px 32px; }
        .bg-dots-dark { background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 32px 32px; }

        .text-stroke-light { -webkit-text-stroke: 1.5px #e5e7eb; color: transparent; }
        .text-stroke-dark { -webkit-text-stroke: 1.5px rgba(255,255,255,0.1); color: transparent; }

        .hover-card-depth { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s; cursor: pointer; }
        .hover-card-depth:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(190, 5, 9, 0.2); }

        /* ---------------- Form Input Styling ---------------- */
        .modern-input {
            background-color: #f4f4f5;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }
        .modern-input:focus {
            background-color: #ffffff;
            border-color: #be0509;
            box-shadow: 0 0 0 4px rgba(190, 5, 9, 0.1);
            outline: none;
        }

        /* ================= MOBILE SPECIFIC OVERRIDES ================= */
        @media (max-width: 768px) {
            .prism-scene { height: 260px; touch-action: pan-y; }
            .prism { width: 280px; height: 260px; }
            .prism-face { width: 280px; height: 260px; }
            .prism-face-inner { padding-bottom: 1.5rem; }
            .prism-face-1 { transform: rotateY(0deg) translateZ(81px); }
            .prism-face-2 { transform: rotateY(120deg) translateZ(81px); }
            .prism-face-3 { transform: rotateY(240deg) translateZ(81px); }
            .prism-face-inner i { font-size: 3.5rem !important; margin-bottom: 0.5rem !important; }
            .prism-face-inner span { font-size: 1.5rem !important; }

            /* Tight gaps for mobile logos, explicitly overriding to prevent overlapping */
            .marquee-block { gap: 2rem !important; padding-right: 2rem !important; justify-content: flex-start; }
            .marquee-block-deals { gap: 2rem !important; padding-right: 2rem !important; justify-content: flex-start; }
            
            #mobile-team-track { touch-action: pan-y; } /* Allows smooth tracking script to handle touches */
        }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white bg-brand-surface relative">

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- MAIN CONTENT WRAPPER -->
    <main class="overflow-x-hidden w-full" id="main-wrapper">
        
        <!-- ================= 1. HERO SECTION (Static Intro) ================= -->
        <section id="hero" class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden bg-brand-bg bg-dots pt-24 pb-16">
            <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-60"></canvas>
            
            <div class="flex flex-col items-center justify-center z-10 w-full px-6 reveal-up">
                <h1 class="text-4xl md:text-6xl lg:text-[6.5rem] font-black tracking-tighter text-center font-heading leading-[1.05] hero-gradient-text pb-2">
                    Powered by Precision.<br>Visual Innovation.
                </h1>
                
                <p class="text-lg md:text-2xl text-brand-slate font-medium text-center mt-6 lg:mt-10 max-w-3xl leading-relaxed">
                    At Finedots, Your vision — our technology. Together, shaping the future of visual communication.
                </p>
            </div>
        </section>

        <!-- ================= 2. IMPACT STATS ================= -->
        <section class="relative z-20 -mt-20 px-4" id="impact-stats">
            <div class="gsap-stats-banner max-w-7xl mx-auto bg-brand-dark rounded-3xl p-8 md:p-12 shadow-premium overflow-hidden relative">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-brand-red/10 to-transparent"></div>
                
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 relative z-10 lg:divide-x divide-white/10">
                    <div class="gsap-stat-item lg:px-6 pl-0 text-center lg:text-left">
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-2 font-heading"><span class="counter" data-target="500">0</span><span class="text-brand-red">+</span></h3>
                        <p class="text-brand-light font-bold text-[10px] md:text-xs tracking-widest uppercase">Clients</p>
                    </div>
                    <div class="gsap-stat-item lg:px-6 pl-6 text-center lg:text-left">
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-2 font-heading"><span class="counter" data-target="1500">0</span><span class="text-brand-red">+</span></h3>
                        <p class="text-brand-light font-bold text-[10px] md:text-xs tracking-widest uppercase">Projects</p>
                    </div>
                    <div class="gsap-stat-item lg:px-6 pl-0 md:pl-6 pt-6 lg:pt-0 border-t lg:border-t-0 border-white/10 text-center lg:text-left">
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-2 font-heading"><span class="counter" data-target="7+">0</span><span class="text-brand-red">+</span></h3>
                        <p class="text-brand-light font-bold text-[10px] md:text-xs tracking-widest uppercase">Years Of Experience</p>
                    </div>
                    <div class="gsap-stat-item lg:px-6 pl-6 pt-6 lg:pt-0 border-t lg:border-t-0 border-white/10 text-center lg:text-left">
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-2 font-heading"><span class="counter" data-target="100+">0</span><span class="text-brand-red">+</span></h3>
                        <p class="text-brand-light font-bold text-[10px] md:text-xs tracking-widest uppercase">Serviceable Cities</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 3. TURNKEY METHODOLOGY ================= -->
        <section class="pt-32 pb-24 md:pt-40 md:pb-32 bg-brand-surface relative overflow-hidden" id="methodology">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-16 md:mb-24 gsap-method-header">
                    <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Workflow</span>
                    <h2 class="text-4xl md:text-6xl lg:text-7xl font-black text-brand-dark tracking-tighter font-heading">Turnkey <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Methodology.</span></h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 perspective-1000">
                    <div class="gsap-method-card bg-white border border-brand-light/30 rounded-3xl p-8 md:p-10 relative overflow-hidden group hover:border-brand-red/50 transition-colors duration-500 shadow-glass">
                        <span class="absolute -right-4 -bottom-4 text-[8rem] font-black text-stroke-light group-hover:-translate-y-4 group-hover:-translate-x-4 transition-transform duration-700 pointer-events-none select-none z-0">01</span>
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-brand-surface rounded-full flex items-center justify-center text-brand-dark mb-6 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300"><i class="ph-bold ph-magnifying-glass text-xl"></i></div>
                            <h4 class="text-xl font-black text-brand-dark uppercase tracking-wide mb-3 group-hover:text-brand-red transition-colors font-heading">Discovery</h4>
                            <p class="text-brand-slate font-medium leading-relaxed text-sm">Understanding your spatial and brand goals to engineer the perfect fit.</p>
                        </div>
                    </div>
                    <div class="gsap-method-card bg-white border border-brand-light/30 rounded-3xl p-8 md:p-10 relative overflow-hidden group hover:border-brand-red/50 transition-colors duration-500 shadow-glass">
                        <span class="absolute -right-4 -bottom-4 text-[8rem] font-black text-stroke-light group-hover:-translate-y-4 group-hover:-translate-x-4 transition-transform duration-700 pointer-events-none select-none z-0">02</span>
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-brand-surface rounded-full flex items-center justify-center text-brand-dark mb-6 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300"><i class="ph-bold ph-cpu text-xl"></i></div>
                            <h4 class="text-xl font-black text-brand-dark uppercase tracking-wide mb-3 group-hover:text-brand-red transition-colors font-heading">Engineering</h4>
                            <p class="text-brand-slate font-medium leading-relaxed text-sm">Custom frame design and rigorous display production in our facilities.</p>
                        </div>
                    </div>
                    <div class="gsap-method-card bg-white border border-brand-light/30 rounded-3xl p-8 md:p-10 relative overflow-hidden group hover:border-brand-red/50 transition-colors duration-500 shadow-glass">
                        <span class="absolute -right-4 -bottom-4 text-[8rem] font-black text-stroke-light group-hover:-translate-y-4 group-hover:-translate-x-4 transition-transform duration-700 pointer-events-none select-none z-0">03</span>
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-brand-surface rounded-full flex items-center justify-center text-brand-dark mb-6 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300"><i class="ph-bold ph-wrench text-xl"></i></div>
                            <h4 class="text-xl font-black text-brand-dark uppercase tracking-wide mb-3 group-hover:text-brand-red transition-colors font-heading">Deployment</h4>
                            <p class="text-brand-slate font-medium leading-relaxed text-sm">Seamless on-site installation executed by our expert field technicians.</p>
                        </div>
                    </div>
                    <div class="gsap-method-card bg-brand-dark border border-brand-dark rounded-3xl p-8 md:p-10 relative overflow-hidden group hover:border-brand-red transition-colors duration-500 shadow-premium">
                        <div class="absolute inset-0 bg-brand-red opacity-0 group-hover:opacity-10 transition-opacity duration-500 pointer-events-none"></div>
                        <span class="absolute -right-4 -bottom-4 text-[8rem] font-black text-stroke-dark group-hover:-translate-y-4 group-hover:-translate-x-4 transition-transform duration-700 pointer-events-none select-none z-0">04</span>
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-white mb-6 group-hover:bg-brand-red transition-colors duration-300 border border-white/10"><i class="ph-bold ph-rocket-launch text-xl"></i></div>
                            <h4 class="text-xl font-black text-white uppercase tracking-wide mb-3 font-heading">Evolution</h4>
                            <p class="text-brand-light font-medium leading-relaxed text-sm">Dedicated customer support to ensure a smooth and hassle-free experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 4. CORE PILLARS (Solid Black & Tightly Pinned) ================= -->
        <!-- Added id 'core-pillars-wrapper' for swipe mapping -->
        <section class="bg-brand-dark bg-dots-dark w-full relative overflow-hidden text-white py-16 lg:py-24 shadow-premium" id="core-pillars">
            <div id="prism-pin-container" class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10" style="min-height: auto;">
                <!-- Perfectly Aligned Header -->
                <div class="mb-12 lg:mb-20 text-center pointer-events-none">
                    <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Our DNA</span>
                    <h2 class="text-4xl md:text-6xl lg:text-[4.5rem] font-black text-white tracking-tighter font-heading">Core Pillars.</h2>
                </div>

                <!-- Flex layout -->
                <div class="w-full flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-24" id="core-pillars-wrapper">
                    <!-- Text Side -->
                    <div class="w-full lg:w-1/2 relative h-[320px] md:h-[350px] flex items-center justify-center lg:justify-start order-2 lg:order-1 pointer-events-none">
                        <div id="prism-text-1" class="absolute w-full text-center lg:text-left will-change-transform opacity-100 transform translate-y-0">
                            <div class="text-[5rem] md:text-[6rem] lg:text-[7rem] font-black text-stroke-dark leading-none mb-2 font-heading opacity-50">01</div>
                            <h4 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-4 font-heading">Vision</h4>
                            <p class="text-brand-light font-medium text-base md:text-lg max-w-md mx-auto lg:mx-0">To Revolutionize Digital Media Communication With Excellence.</p>
                        </div>
                        <div id="prism-text-2" class="absolute w-full text-center lg:text-left will-change-transform opacity-0 transform translate-y-10">
                            <div class="text-[5rem] md:text-[6rem] lg:text-[7rem] font-black text-stroke-dark leading-none mb-2 font-heading opacity-50">02</div>
                            <h4 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-4 font-heading">Mission</h4>
                            <p class="text-brand-light font-medium text-base md:text-lg max-w-md mx-auto lg:mx-0">To Be Your Trusted Partner , Delivering Cutting -Edge And Reliable Display Solutions That Inspire And Deliver Remarkable Value ,Powered By Our Passionate Team.</p>
                        </div>
                        <div id="prism-text-3" class="absolute w-full text-center lg:text-left will-change-transform opacity-0 transform translate-y-10">
                            <div class="text-[5rem] md:text-[6rem] lg:text-[7rem] font-black text-stroke-dark leading-none mb-2 font-heading opacity-50">03</div>
                            <h4 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-4 font-heading">Values</h4>
                            <p class="text-brand-light font-medium text-base md:text-lg max-w-md mx-auto lg:mx-0">Customer Satisfaction<br>Strong Teamwork<br>Transparent Communication<br>Commitment To Value.<p>
                        </div>
                    </div>

                    <!-- 3D Triangular Prism Side -->
                    <div class="w-full lg:w-1/2 flex items-center justify-center relative order-1 lg:order-2">
                        <!-- Ensure cursor pointer indicates it's interactive -->
                        <div class="prism-scene cursor-grab active:cursor-grabbing">
                            <div class="prism" id="interactive-prism">
                                <div class="prism-face prism-face-1">
                                    <div class="prism-face-inner pointer-events-none">
                                        <i class="ph-bold ph-crosshair text-[4.5rem] lg:text-[5.5rem] text-brand-red mb-3"></i>
                                        <span class="text-2xl lg:text-3xl font-black font-heading text-brand-dark">Vision</span>
                                    </div>
                                </div>
                                <div class="prism-face prism-face-2">
                                    <div class="prism-face-inner pointer-events-none">
                                        <i class="ph-bold ph-shield-check text-[4.5rem] lg:text-[5.5rem] text-brand-red mb-3"></i>
                                        <span class="text-2xl lg:text-3xl font-black font-heading text-brand-dark">Mission</span>
                                    </div>
                                </div>
                                <div class="prism-face prism-face-3">
                                    <div class="prism-face-inner pointer-events-none">
                                        <i class="ph-bold ph-users text-[4.5rem] lg:text-[5.5rem] text-white mb-3"></i>
                                        <span class="text-2xl lg:text-3xl font-black font-heading text-white">Values</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 5. THE JOURNEY (Dynamic Timeline) ================= -->
        <section class="py-24 md:py-32 bg-brand-surface relative overflow-hidden" id="journey">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20 md:mb-24 gsap-journey-header">
                    <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Scaling Excellence</span>
                    <h3 class="text-4xl md:text-6xl lg:text-7xl font-black text-brand-dark tracking-tighter font-heading">Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Evolution.</span></h3>
                </div>

                <!-- Desktop / Tablet View -->
                <div class="hidden md:block relative w-full pb-8">
                    <!-- Desktop Row 1 -->
                    <div class="relative w-full mb-16">
                        <div class="absolute top-8 left-0 w-[87.5%] h-[2px] bg-brand-light/30 z-0 overflow-hidden"><div id="row-1-line" class="w-full h-full bg-brand-red transform -translate-x-full"></div></div>
                        <div class="grid grid-cols-4 gap-8 relative z-10 w-full">
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2019</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Dodi Digital Signage</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">Begin our works in Motive of Doing Different Establishment.</p></div>
                            </div>
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2020</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">First Video Wall</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">Covid Restrictions<br>Revamping the Brand<br>Renamed as GRAND LED<br>Making First Video Wall</p></div>
                            </div>
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2021</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Expand Our Footprints</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">First Small Office.<br>Extend Our Wings Outside Salem.<br>Our Footprints In All Districts.</p></div>
                            </div>
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2022</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Big Growth Begins</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">Vendor For Govt & Pvt Entities <br>Capturing Bigger Video Walls</p></div>
                            </div>
                        </div>
                    </div>
                    <!-- Desktop Row 2 -->
                    <div class="relative w-full">
                        <div class="absolute top-8 left-0 w-[62.5%] h-[2px] bg-brand-light/30 z-0 overflow-hidden"><div id="row-2-line" class="w-full h-full bg-brand-red transform -translate-x-full"></div></div>
                        <div class="grid grid-cols-4 gap-8 relative z-10 w-full">
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2023</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">New Production</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">New Production office<br>Larger Video Walls<br>Vehicle Displays.</p></div>
                            </div>
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center mb-8 relative z-10 group-hover:border-brand-red transition-all duration-300"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2024</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Launching FineDots</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">Launching New Showroom<br>Incorporated as Finedots Visual Technology<br>ISO : 9001 2015 Certified<br>Launching E-Commerce.</p></div>
                            </div>
                            
                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-red flex items-center justify-center mb-8 relative z-10 shadow-glow"><div class="w-4 h-4 rounded-full bg-brand-red animate-pulse"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-dark block mb-2 font-heading">2025</span><h4 class="text-lg font-black text-brand-red uppercase tracking-wide mb-3 font-heading">Extended Our Space</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto">Expanded Workspace to 5,000 sq.ft<br> Our Footprints In South India.</p></div>
                            </div>

                            <div class="gsap-timeline-item flex flex-col items-center group">
                                <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-red flex items-center justify-center mb-8 relative z-10 shadow-glow"><div class="w-4 h-4 rounded-full bg-brand-red animate-pulse"></div></div>
                                <div class="text-center"><span class="text-3xl font-black text-brand-dark block mb-2 font-heading">2026</span><h4 class="text-lg font-black text-brand-red uppercase tracking-wide mb-3 font-heading">Looking Forward</h4><p class="text-brand-slate font-medium text-sm leading-relaxed max-w-[250px] mx-auto"><br>Loading.....<br>Excited to see what next ....</p></div>
                            </div>
                            
                            <div></div>
                        </div>
                    </div>
                </div>

                <!-- Mobile View -->
                <div class="block md:hidden relative w-full pb-8">
                    <div class="absolute top-0 left-8 bottom-0 w-[2px] bg-brand-light/30 z-0 overflow-hidden"><div id="mobile-draw-line" class="w-full h-full bg-brand-red transform -translate-y-full"></div></div>
                    <div class="flex flex-col gap-12 relative z-10 w-full">
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2019</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Dodi Digital Signage</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Begin our works in Motive of Doing Different Establishment.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2020</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">First Video Wall</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Covid Restrictions<br>Revamping the Brand<br>Renamed as GRAND LED<br>Making First Video Wall</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2021</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Expand Our Footprints</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">First Small Office<br>Extend Our Wings Outside Salem.<br>Our Footprints In All Districts.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2022</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Big Growth Begins</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Vendor For Govt & Pvt Entities.<br>Cpturing Bigger Video Walls.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2023</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">New Production</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">New Production office<br>Larger Video Walls<br>Vehicle Displays.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center flex-shrink-0 group-hover:border-brand-red transition-all duration-300 relative z-10"><div class="w-3 h-3 rounded-full bg-brand-slate group-hover:bg-brand-red transition-all duration-300"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-red block mb-2 font-heading">2024</span><h4 class="text-lg font-black text-brand-dark uppercase tracking-wide mb-3 font-heading">Launching FineDots</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Launching New Showroom<br>Incorporated as Finedots Visual Technology<br>ISO : 9001 2015 Certified<br>Launching E-Commerce.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-red flex items-center justify-center flex-shrink-0 relative z-10 shadow-glow"><div class="w-4 h-4 rounded-full bg-brand-red animate-pulse"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-dark block mb-2 font-heading">2025</span><h4 class="text-lg font-black text-brand-red uppercase tracking-wide mb-3 font-heading">Extended Our Space</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Expanded our workspace to 5,000 sq.ft.<br> Our Footprints In South India.</p></div>
                        </div>
                        <div class="gsap-timeline-item flex flex-row items-start gap-6 group">
                            <div class="timeline-dot w-16 h-16 rounded-full bg-white border-2 border-brand-red flex items-center justify-center flex-shrink-0 relative z-10 shadow-glow"><div class="w-4 h-4 rounded-full bg-brand-red animate-pulse"></div></div>
                            <div class="mt-2"><span class="text-3xl font-black text-brand-dark block mb-2 font-heading">2026</span><h4 class="text-lg font-black text-brand-red uppercase tracking-wide mb-3 font-heading">Looking Forward</h4><p class="text-brand-slate font-medium text-sm leading-relaxed">Loading.....<br>Excited to see what next ....</p></div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 6. OUR TEAM ================= -->
        <section class="py-20 md:py-32 bg-brand-surface relative overflow-hidden border-t border-brand-light/30" id="team">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 pointer-events-none">
                <div class="text-center mb-12 md:mb-16 reveal-up">
                </div>
            </div>

            <!-- Director Card -->
<div class="flex flex-col items-center justify-center">

    <div class="w-[250px] sm:w-[280px] shrink-0 bg-white rounded-3xl overflow-hidden shadow-glass border border-brand-light/30 hover-card-depth group reveal-up mx-auto"
         onclick="openTeamModal('Prabhakaran', 'Technical Head & Director', 'assets/images/about/prabhakaran img.jpg.jpeg')">

        <div class="w-full h-[320px] bg-brand-light/20 overflow-hidden relative pointer-events-none">
            <img loading="lazy" decoding="async" src="assets/images/about/prabhakaran img.jpg.jpeg"
                 alt="Prabhakaran"
                 class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500 group-hover:scale-105">
        </div>

        <div class="p-6 text-center pointer-events-none">
            <h4 class="text-xl font-black text-brand-dark font-heading">Prabhakaran</h4>
            <p class="text-brand-red text-xs font-bold uppercase tracking-widest mt-1"> Technical Head & Director</p>
        </div>
    </div>
    <h3 class="text-3xl md:text-4xl lg:text-5xl font-red text-brand-dark tracking-tighter font-heading mt-12 md:mt-16 text-center">And Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Team Of Experts</span></h3>


    <!-- Director Note -->
    <p class="text-sm md:text-base lg:text-lg text-black/80 mt-6 font-medium max-w-2xl leading-relaxed reveal-up drop-shadow-md text-center mx-auto">
        Driven by a young and passionate team, we are committed to delivering innovative, customized display solutions that help our customers with Solutions & Excellence.
    </p>
    </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 7. WORKSPACE GALLERY (Clean Grid + Lightbox) ================= -->
        <section class="py-20 md:py-32 bg-white relative overflow-hidden" id="workspace">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12 md:mb-16 reveal-up">
                    <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Infrastructure</span>
                    <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">Our <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Workspace.</span></h3>
                    <div class="md:hidden mt-2 text-[10px] text-brand-slate uppercase tracking-widest">Tap any image to view full size</div>
                </div>

                <!-- Clean Uniform Grid Layout -->
                <div class="grid grid-cols-3 gap-2 sm:gap-4 w-full reveal-up">
                    <!-- Big Image (Spans all 3 columns) -->
                    <div class="col-span-3 aspect-[16/9] md:aspect-[21/7] bg-brand-surface rounded-2xl overflow-hidden group cursor-pointer shadow-sm relative" onclick="openLightbox(0)">
                        <img loading="lazy" decoding="async" src="assets/images/about/1.webp" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Workspace 1" onerror="this.src='https://placehold.co/1200x400/f0f0f0/c2c2c2?text=Workspace+1'">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center"><i class="ph-bold ph-arrows-out text-white opacity-0 group-hover:opacity-100 text-3xl drop-shadow-md transition-opacity"></i></div>
                    </div>
                    
                    <!-- Small Image 1 -->
                    <div class="col-span-1 aspect-square md:aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden group cursor-pointer shadow-sm relative" onclick="openLightbox(1)">
                        <img loading="lazy" decoding="async" src="assets/images/about/2.webp" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Workspace 2" onerror="this.src='https://placehold.co/400x300/f0f0f0/c2c2c2?text=Workspace+2'">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center"><i class="ph-bold ph-arrows-out text-white opacity-0 group-hover:opacity-100 text-3xl drop-shadow-md transition-opacity"></i></div>
                    </div>

                    <!-- Small Image 2 -->
                    <div class="col-span-1 aspect-square md:aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden group cursor-pointer shadow-sm relative" onclick="openLightbox(2)">
                        <img loading="lazy" decoding="async" src="assets/images/about/3.webp" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Workspace 3" onerror="this.src='https://placehold.co/400x300/f0f0f0/c2c2c2?text=Workspace+3'">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center"><i class="ph-bold ph-arrows-out text-white opacity-0 group-hover:opacity-100 text-3xl drop-shadow-md transition-opacity"></i></div>
                    </div>

                    <!-- Small Image 3 -->
                    <div class="col-span-1 aspect-square md:aspect-[4/3] bg-brand-surface rounded-2xl overflow-hidden group cursor-pointer shadow-sm relative" onclick="openLightbox(3)">
                        <img loading="lazy" decoding="async" src="assets/images/about/4.webp" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Workspace 4" onerror="this.src='https://placehold.co/400x300/f0f0f0/c2c2c2?text=Workspace+4'">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center"><i class="ph-bold ph-arrows-out text-white opacity-0 group-hover:opacity-100 text-3xl drop-shadow-md transition-opacity"></i></div>
                    </div>
                </div>
            </div>
        </section>

        

        <!-- ================= 8. BRAND & CLIENT LOGOS (Tight Layout + Grayscale Gradient) ================= -->
        <section class="py-12 md:py-16 bg-brand-dark relative overflow-hidden" id="logos">
            
            <!-- Static Brand Logos -->
            <div class="mb-10 md:mb-12 w-full">
                <div class="text-center mb-6 md:mb-8 reveal-up">
                    <h3 class="text-2xl md:text-3xl lg:text-4xl font-black text-white tracking-tight font-heading">Our Brands</h3>
                </div>
                
                <div class="w-full flex flex-wrap justify-center items-center gap-6 md:gap-20 reveal-up px-4 client-logo-wrapper">
                    <img loading="lazy" decoding="async" src="assets/images/Logos/GL LOGO cropped (3) (8).png" alt="GL Logo" class="h-8 md:h-16 lg:h-20 w-auto object-contain">
                    <img loading="lazy" decoding="async" src="assets/images/Logos/lumin led logo.png" alt="Lumin LED Logo" class="h-8 md:h-16 lg:h-20 w-auto object-contain">
                </div>
            </div>

            <!-- Brand Deals Logos (Seamless Loop) -->
            <div class="mb-10 md:mb-12 w-full">
                <div class="text-center mb-6 md:mb-8 reveal-up">
                    <h3 class="text-2xl md:text-3xl lg:text-4xl font-black text-white tracking-tight font-heading">Brand Deals</h3>
                </div>
                
                <div class="w-full overflow-hidden flex justify-center client-logo-wrapper">
                    <div class="seamless-marquee-container py-4">
                        <!-- Block 1 (Extended to prevent gaps on wide screens) -->
                        <div class="marquee-block-deals">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/1.webp" alt="Brand Deal 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/2.webp" alt="Brand Deal 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/4.webp" alt="Brand Deal 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/5.webp" alt="Brand Deal 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <!-- Duplicated to stretch block width -->
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/1.webp" alt="Brand Deal 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/2.webp" alt="Brand Deal 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/4.webp" alt="Brand Deal 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/5.webp" alt="Brand Deal 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                        </div>
                        <!-- Block 2 (Exact Clone for seamless loop) -->
                        <div class="marquee-block-deals" aria-hidden="true">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/1.webp" alt="Brand Deal 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/2.webp" alt="Brand Deal 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/4.webp" alt="Brand Deal 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/5.webp" alt="Brand Deal 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <!-- Duplicated to stretch block width -->
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/1.webp" alt="Brand Deal 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/2.webp" alt="Brand Deal 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/4.webp" alt="Brand Deal 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                            <img loading="lazy" decoding="async" src="assets/images/brand-deals/5.webp" alt="Brand Deal 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/200x100/111/555?text=Brand'">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Client Logos (Seamless Loop) -->
            <div class="w-full client-logo-wrapper">
                <div class="text-center mb-6 md:mb-8 reveal-up">
                    <h3 class="text-2xl md:text-3xl lg:text-4xl font-black text-white tracking-tight font-heading">Our Trusted Clients</h3>
                </div>
                
                <div class="w-full overflow-hidden flex justify-center">
                    <div class="seamless-marquee-container-right py-4">
                        <!-- Block 1 -->
                        <div class="marquee-block">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/1.webp" alt="Client 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/2.webp" alt="Client 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/3.webp" alt="Client 3" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/4.webp" alt="Client 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/5.webp" alt="Client 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/6.webp" alt="Client 6" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/7.webp" alt="Client 7" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/8.webp" alt="Client 8" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/9.webp" alt="Client 9" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/10.webp" alt="Client 10" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/11.webp" alt="Client 11" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/12.webp" alt="Client 12" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/13.webp" alt="Client 13" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/11１/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/14.webp" alt="Client 14" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/15.webp" alt="Client 15" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/16.webp" alt="Client 16" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/17.webp" alt="Client 17" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">

                            <!-- Duplicated -->
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/1.webp" alt="Client 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/2.webp" alt="Client 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/3.webp" alt="Client 3" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/4.webp" alt="Client 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/5.webp" alt="Client 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/6.webp" alt="Client 6" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/7.webp" alt="Client 7" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/8.webp" alt="Client 8" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/9.webp" alt="Client 9" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/10.webp" alt="Client 10" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/11.webp" alt="Client 11" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/12.webp" alt="Client 12" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/13.webp" alt="Client 13" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/11１/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/14.webp" alt="Client 14" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/15.webp" alt="Client 15" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/16.webp" alt="Client 16" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/17.webp" alt="Client 17" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                        </div>
                        <!-- Block 2 (Exact Clone) -->
                        <div class="marquee-block" aria-hidden="true">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/1.webp" alt="Client 1" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/2.webp" alt="Client 2" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/3.webp" alt="Client 3" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/4.webp" alt="Client 4" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/5.webp" alt="Client 5" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/6.webp" alt="Client 6" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/7.webp" alt="Client 7" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/8.webp" alt="Client 8" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/9.webp" alt="Client 9" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/10.webp" alt="Client 10" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/11.webp" alt="Client 11" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/12.webp" alt="Client 12" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/13.webp" alt="Client 13" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/11１/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/14.webp" alt="Client 14" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/15.webp" alt="Client 15" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/16.webp" alt="Client 16" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                            <img loading="lazy" decoding="async" src="assets/images/client-deals/17.webp" alt="Client 17" class="h-10 md:h-16 lg:h-20 w-auto object-contain" onerror="this.src='https://placehold.co/150x100/111/444?text=Client'">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 9. AUTO-MOVING IMAGE GALLERY (Swipeable + Auto-Run JS fix) ================= -->
        <section class="py-20 md:py-32 bg-brand-surface relative overflow-hidden border-b border-brand-light/30" id="image-gallery">
            <div class="text-center mb-10 md:mb-16 relative z-10 reveal-up px-4">
                <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">Action Speaks</span></h3>
                <div class="md:hidden mt-2 text-[10px] text-brand-slate uppercase tracking-widest flex items-center justify-center gap-1"><i class="ph-bold ph-hand-swipe-left"></i> Auto-playing. Swipe to explore.</div>
            </div>

            <!-- Natively Swipeable + JS Auto Scroll -->
            <div class="w-full overflow-hidden relative">
                <!-- Native overflow-x-auto handles the swiping effortlessly. Snap removed to allow smooth JS auto-scrolling -->
                <div id="gallery-js-scroller" class="flex gap-4 md:gap-8 overflow-x-auto no-scrollbar pl-4 md:pl-8 py-4 cursor-grab active:cursor-grabbing" style="scroll-behavior: auto; -webkit-overflow-scrolling: touch;">
                    
                    <!-- Inner Wrapper (Ensuring width calculation is smooth) -->
                    <div class="flex gap-4 md:gap-8 shrink-0 w-max" id="gallery-content-1">
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/11.webp" alt="Installation 1" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+1'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/12.webp" alt="Installation 2" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+2'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/13.webp" alt="Installation 3" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+3'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/14.webp" alt="Installation 4" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+4'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/5.webp" alt="Installation 5" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+5'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                    </div>

                    <!-- Cloned wrapper for infinite loop -->
                    <div class="flex gap-4 md:gap-8 shrink-0 pr-4 md:pr-8 w-max" id="gallery-content-2" aria-hidden="true">
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/6.webp" alt="Installation 1" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+1'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/7.webp" alt="Installation 2" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+2'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group bg-brand-dark shrink-0">
                            <img loading="lazy" decoding="async" src="assets/images/about/88.webp" alt="Installation 3" onerror="this.src='https://placehold.co/800x450/111111/ffffff?text=Installation+3'" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 10. DETAILED CONTACT INFO ================= -->
        <section class="py-20 md:py-24 bg-brand-surface relative overflow-hidden" id="detailed-contact">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-16 reveal-up">
                    <h3 class="text-3xl md:text-5xl font-black text-brand-dark tracking-tighter font-heading">Get in <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Touch.</span></h3>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="bg-white border border-brand-light/30 rounded-3xl p-8 shadow-glass hover-card-depth flex flex-col items-start reveal-up">
                        <div class="w-14 h-14 bg-brand-dark rounded-2xl flex items-center justify-center text-white mb-6"><i class="ph-bold ph-map-pin text-2xl"></i></div>
                        <h4 class="text-xl font-black text-brand-dark font-heading mb-3">Headquarters</h4>
                        <p class="text-brand-slate font-medium leading-relaxed text-sm">3/343,MK Nagar,<br>Behind Dharan Hospital,<br>Seelanaickenpatti By pass, Salem,<br>Tamil Nadu 636201</p>
                    </div>

                    <div class="bg-white border border-brand-light/30 rounded-3xl p-8 shadow-glass hover-card-depth flex flex-col items-start reveal-up" style="animation-delay: 0.1s;">
                        <div class="w-14 h-14 bg-brand-dark rounded-2xl flex items-center justify-center text-white mb-6"><i class="ph-bold ph-phone-call text-2xl"></i></div>
                        <h4 class="text-xl font-black text-brand-dark font-heading mb-3">Direct Lines</h4>
                        <ul class="space-y-4 w-full">
                            <li class="flex items-center gap-3 border-b border-brand-light/20 pb-3">
                                <i class="ph-fill ph-phone text-brand-red text-xl"></i>
                                <div>
                                    <span class="block text-[10px] font-bold text-brand-slate uppercase tracking-widest">Phone</span>
                                    <a href="tel:+918825521101" class="font-black text-brand-dark hover:text-brand-red transition-colors">+91 8825521101</a>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="ph-fill ph-whatsapp-logo text-[#25D366] text-xl"></i>
                                <div>
                                    <span class="block text-[10px] font-bold text-brand-slate uppercase tracking-widest">WhatsApp</span>
                                    <a href="https://wa.me/918825521101" target="_blank" class="font-black text-brand-dark hover:text-[#25D366] transition-colors">+91 8825521101</a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white border border-brand-light/30 rounded-3xl p-8 shadow-glass hover-card-depth flex flex-col items-start reveal-up" style="animation-delay: 0.2s;">
                        <div class="w-14 h-14 bg-brand-dark rounded-2xl flex items-center justify-center text-white mb-6"><i class="ph-bold ph-envelope-open text-2xl"></i></div>
                        <h4 class="text-xl font-black text-brand-dark font-heading mb-3">Email Support</h4>
                        <ul class="space-y-4 w-full">
                            <li class="flex items-center justify-between gap-3 border-b border-brand-light/20 pb-2">
                                <a href="mailto:info@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-sm">info@finedots.in</a>
                                <span class="text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/30">General</span>
                            </li>
                            <li class="flex items-center justify-between gap-3 border-b border-brand-light/20 pb-2">
                                <a href="mailto:sales@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-sm">sales@finedots.in</a>
                                <span class="text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/30">Sales</span>
                            </li>
                            <li class="flex items-center justify-between gap-3">
                                <a href="mailto:Service@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-sm">service@finedots.in</a>
                                <span class="text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/30">Service</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 11. CONTACT FORM CONTAINER ================= -->
        <section class="max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10 mb-20 -mt-6 md:-mt-10">
            <div class="bg-white rounded-[2rem] md:rounded-[3rem] p-8 md:p-12 shadow-premium border border-brand-light/20 relative overflow-hidden reveal-up">
                
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-brand-surface rounded-bl-full pointer-events-none z-0"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-brand-red/5 rounded-full blur-3xl pointer-events-none z-0"></div>

                <div class="text-center relative z-10 mb-8 md:mb-10">
                    <h3 class="text-2xl md:text-4xl font-black text-brand-dark tracking-tight font-heading">Send us a Message</h3>
                    <p class="text-brand-slate text-sm md:text-base font-medium mt-2">We will get back to you within 24 hours.</p>
                </div>

                <!-- Hidden iframe to process the form without reloading the page -->
                <iframe name="hiddenZohoFrame" id="hiddenZohoFrame" style="display:none;"></iframe>
                
                <!-- ================== ZOHO BIGIN WEBFORM ================== -->
                <form id='BiginWebToRecordForm974517000000776045' name='BiginWebToRecordForm974517000000776045' action="https://bigin.zoho.in/crm/WebToRecordForm" target="hiddenZohoFrame" onsubmit="handleFormSubmit(event)" method="POST" enctype="multipart/form-data" accept-charset="UTF-8" class="relative z-10 space-y-5 md:space-y-6">
                    
                    <!-- HIDDEN REQUIRED ZOHO FIELDS -->
                    <input type='hidden' name='xnQsjsdp' value='4da59896c8fee7258aacb7c140cec1dfd705dea86e511b8fa5b4a8c827e41337' />
                    <input type='hidden' name='zc_gad' id='zc_gad' value='' />
                    <input type='hidden' name='xmIwtLD' value='1543b0df3d3223f3827173d36439accdd95835b45a5cbedd14c02e7cb5e592987d396f9a39002e8c5a1398918b78326e' />
                    <input type='hidden' name='actionType' value='UG90ZW50aWFscw==' />
                    <input type='hidden' name='returnURL' value='null' />
                    
                    <!-- PIPELINE SPECIFIC HIDDEN FIELDS -->
                    <input type='hidden' name='Pipeline' value='Website Pop Up Form Standard' />
                    <input type='hidden' name='Stage' value='Enquiry from mail' />
                    <input type='hidden' name='Potential Name' value='Website Form' />
                    
                    <!-- Row 1: Name & Phone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 md:gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Full Name *</label>
                            <input type="text" name="Contacts.Last Name" required placeholder="e.g. Ramesh Kumar" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70 focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Phone Number *</label>
                            <input type="tel" name="Contacts.Phone" required placeholder="+91 XXXXX XXXXX" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70 focus:bg-white">
                        </div>
                    </div>

                    <!-- Row 2: Email -->
                    <div>
                        <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Email Address <span class="text-brand-light font-medium normal-case tracking-normal">(optional)</span></label>
                        <input type="email" name="Contacts.Email" placeholder="ramesh@example.com" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70 focus:bg-white">
                    </div>

                    <!-- Row 3: Details -->
                    <div>
                        <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Specific Requirements <span class="text-brand-light font-medium normal-case tracking-normal">(optional)</span></label>
                        <textarea name="Contacts.Title" rows="4" placeholder="e.g. Need a P3 outdoor screen for a mall facade..." class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70 resize-none focus:bg-white"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submit-btn" class="w-full bg-brand-dark text-white py-4 md:py-5 rounded-xl font-black text-sm uppercase tracking-widest hover:bg-brand-red transition-all duration-300 shadow-md hover:shadow-glow flex justify-center items-center gap-3 group mt-4">
                        Request Callback <i class="ph-bold ph-arrow-right transition-transform duration-300 group-hover:translate-x-1 text-lg"></i>
                    </button>

                    <div class="flex items-center justify-center gap-2 pt-2 text-brand-slate opacity-80">
                        <i class="ph-fill ph-lock-key text-brand-red"></i>
                        <p class="text-[10px] font-bold uppercase tracking-widest">
                            Your details are private and secure.
                        </p>
                    </div>
                </form>

                <!-- ================== SUCCESS MESSAGE (Hidden by default) ================== -->
                <div id="success-message" class="hidden flex-col items-center justify-center text-center py-10 space-y-5 relative z-20">
                    <div class="w-20 h-20 md:w-24 md:h-24 bg-green-50 rounded-full flex items-center justify-center text-green-500 mb-2 shadow-[inset_0_0_20px_rgba(34,197,94,0.2)]">
                        <i class="ph-fill ph-check-circle text-5xl md:text-6xl"></i>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-black text-brand-dark tracking-tight font-heading">Message Sent!</h3>
                    <p class="text-brand-slate font-medium text-sm md:text-base max-w-sm mx-auto leading-relaxed">
                        Thank you for reaching out. We will get back to you shortly.
                    </p>
                </div>

            </div>
        </section>

        <!-- ================= 12. CTA SECTION ================= -->
        <section id="contact" class="py-16 lg:py-20 relative bg-brand-dark overflow-hidden text-center z-20 rounded-t-[2rem] lg:rounded-t-[3rem] shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[120%] bg-brand-red/20 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen"></div>
                <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[120%] bg-brand-red/10 blur-[100px] lg:blur-[140px] animate-pulse mix-blend-screen" style="animation-delay: 2s;"></div>
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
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
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- ================= MODALS ================= -->
    <!-- Team Member Modal -->
    <div id="team-modal" class="fixed inset-0 z-[1000] bg-black/80 backdrop-blur-md flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 p-4 cursor-pointer" onclick="if(event.target === this) closeTeamModal()">
        <div class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300 relative cursor-auto" id="team-modal-content">
            <button onclick="closeTeamModal()" class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/40 rounded-full flex items-center justify-center text-brand-dark hover:bg-brand-red hover:text-white hover:border-brand-red transition-colors z-10 shadow-sm">
                <i class="ph-bold ph-x text-xl"></i>
            </button>
            <div class="w-full aspect-[4/3] bg-brand-light/20 relative">
                <img loading="lazy" decoding="async" id="team-modal-img" src="" alt="Team Member" class="w-full h-full object-cover">
            </div>
            <div class="p-8 text-center bg-brand-surface relative">
                <div class="w-12 h-1 bg-brand-red mx-auto mb-6 rounded-full"></div>
                <h3 id="team-modal-name" class="text-3xl font-black text-brand-dark font-heading mb-1">Name</h3>
                <p id="team-modal-role" class="text-brand-red text-xs font-bold uppercase tracking-widest mb-4">Role</p>
                <p id="team-modal-desc" class="hidden"></p>
            </div>
        </div>
    </div>

    <!-- Image Lightbox Modal -->
    <div id="image-modal" class="fixed inset-0 z-[1000] bg-black/95 backdrop-blur-lg flex flex-col items-center justify-center opacity-0 pointer-events-none transition-all duration-300 p-2 md:p-6 select-none">
        
        <!-- Top Control Bar -->
        <div class="w-full flex justify-end p-2 md:p-4 shrink-0">
            <button onclick="closeLightbox()" class="w-10 h-10 md:w-12 md:h-12 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-colors z-50">
                <i class="ph-bold ph-x text-xl md:text-2xl"></i>
            </button>
        </div>

        <!-- Main Image with Arrows -->
        <div class="relative flex-1 w-full max-w-7xl flex items-center justify-center min-h-0 px-12 md:px-20" onclick="if(event.target === this) closeLightbox()">
            <button onclick="prevLightboxImage(event)" class="absolute left-1 md:left-4 w-10 h-10 md:w-14 md:h-14 bg-white/10 hover:bg-brand-red backdrop-blur-md text-white rounded-full flex items-center justify-center transition-colors z-50 shadow-lg border border-white/20">
                <i class="ph-bold ph-caret-left text-xl md:text-2xl"></i>
            </button>
            
            <!-- FIXED: Removed pointer-events-auto to prevent "ghost zoom cursor" when closed -->
            <img loading="lazy" decoding="async" id="lightbox-img" src="" alt="Workspace Fullscreen" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl transition-opacity duration-300 cursor-zoom-in" style="transform: translate(0px, 0px) scale(1);">
            
            <button onclick="nextLightboxImage(event)" class="absolute right-1 md:right-4 w-10 h-10 md:w-14 md:h-14 bg-white/10 hover:bg-brand-red backdrop-blur-md text-white rounded-full flex items-center justify-center transition-colors z-50 shadow-lg border border-white/20">
                <i class="ph-bold ph-caret-right text-xl md:text-2xl"></i>
            </button>
        </div>

        <!-- Thumbnails Strip -->
        <div class="w-full h-24 md:h-32 flex items-center justify-center gap-3 overflow-x-auto no-scrollbar shrink-0 px-4 mt-4" id="lightbox-thumbnails">
            <!-- Dynamically injected via JS -->
        </div>
    </div>

    <!-- =========================================================================
         SCRIPT SECTION: GSAP Engine, Logic, Gestures
         ========================================================================= -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        // Modal Functions - Team
        function openTeamModal(name, role, imgSrc, desc) {
            document.getElementById('team-modal-name').innerText = name;
            document.getElementById('team-modal-role').innerText = role;
            document.getElementById('team-modal-img').src = imgSrc;

            
            const modal = document.getElementById('team-modal');
            const content = document.getElementById('team-modal-content');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-95');
            document.body.style.overflow = 'hidden';
        }

        function closeTeamModal() {
            const modal = document.getElementById('team-modal');
            const content = document.getElementById('team-modal-content');
            modal.classList.add('opacity-0', 'pointer-events-none');
            content.classList.add('scale-95');
            document.body.style.overflow = '';
        }

        // Modal Functions - Workspace Lightbox
        const workspaceImages = [
            'assets/images/about/1.webp',
            'assets/images/about/2.webp',
            'assets/images/about/3.webp',
            'assets/images/about/4.webp'
        ];
        let currentLightboxIndex = 0;
        let lightboxUpdateTimeout;

        function initLightboxThumbnails() {
            const container = document.getElementById('lightbox-thumbnails');
            container.innerHTML = '';
            workspaceImages.forEach((src, index) => {
                const thumb = document.createElement('div');
                thumb.className = `w-14 h-14 md:w-20 md:h-20 shrink-0 rounded-lg overflow-hidden cursor-pointer border-2 transition-all duration-300 opacity-50 hover:opacity-100 ${index === currentLightboxIndex ? 'border-brand-red opacity-100 scale-110' : 'border-transparent'}`;
                thumb.onclick = (e) => { e.stopPropagation(); updateLightboxImage(index); };
                thumb.innerHTML = `<img loading="lazy" decoding="async" src="${src}" class="w-full h-full object-cover pointer-events-none" onerror="this.src='https://placehold.co/400x300/111111/ffffff?text=Img+${index+1}'">`;
                container.appendChild(thumb);
            });
        }

        function openLightbox(index) {
            currentLightboxIndex = index;
            initLightboxThumbnails();
            updateLightboxImage(index);
            
            const modal = document.getElementById('image-modal');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.body.style.overflow = 'hidden';
        }

        function updateLightboxImage(index) {
            currentLightboxIndex = index;
            const img = document.getElementById('lightbox-img');
            
            // FIXED: Prevent rapid clicking bugs
            clearTimeout(lightboxUpdateTimeout);
            
            img.style.opacity = 0;
            resetZoom();
            
            lightboxUpdateTimeout = setTimeout(() => {
                img.onload = () => {
                    img.style.opacity = 1;
                };
                img.onerror = function() { 
                    this.src = `https://placehold.co/1200x800/111111/ffffff?text=Workspace+${index+1}`; 
                    this.style.opacity = 1;
                };
                
                img.src = workspaceImages[index];
                
                // FIXED: Ensure cached images show up properly if 'onload' doesn't fire
                if (img.complete) {
                    img.style.opacity = 1;
                }
                
                // Update active thumbnail outline/opacity
                const thumbs = document.getElementById('lightbox-thumbnails').children;
                Array.from(thumbs).forEach((thumb, i) => {
                    if (i === currentLightboxIndex) {
                        thumb.classList.add('border-brand-red', 'opacity-100', 'scale-110');
                        thumb.classList.remove('border-transparent', 'opacity-50');
                    } else {
                        thumb.classList.remove('border-brand-red', 'opacity-100', 'scale-110');
                        thumb.classList.add('border-transparent', 'opacity-50');
                    }
                });
            }, 50);
        }

        function closeLightbox() {
            const modal = document.getElementById('image-modal');
            const img = document.getElementById('lightbox-img');
            modal.classList.add('opacity-0', 'pointer-events-none');
            resetZoom();
            document.body.style.overflow = '';
        }

        function nextLightboxImage(e) {
            if(e) e.stopPropagation();
            let newIndex = (currentLightboxIndex + 1) % workspaceImages.length;
            updateLightboxImage(newIndex);
        }

        function prevLightboxImage(e) {
            if(e) e.stopPropagation();
            let newIndex = (currentLightboxIndex - 1 + workspaceImages.length) % workspaceImages.length;
            updateLightboxImage(newIndex);
        }

        // Keyboard support for Lightbox (Desktop)
        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('image-modal');
            if (!modal.classList.contains('opacity-0')) {
                if (e.key === 'ArrowRight') nextLightboxImage();
                if (e.key === 'ArrowLeft') prevLightboxImage();
                if (e.key === 'Escape') closeLightbox();
            }
        });

        // Mobile Swipe Support for Lightbox
        let touchStartX = 0;
        let touchEndX = 0;
        const lightboxModal = document.getElementById('image-modal');
        
        lightboxModal.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, {passive: true});

        lightboxModal.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            // Prevent navigating if the user is zoomed into the image
            if (!lightboxModal.classList.contains('opacity-0') && currentScale === 1) {
                if (touchEndX < touchStartX - 50) nextLightboxImage();
                if (touchEndX > touchStartX + 50) prevLightboxImage();
            }
        }, {passive: true});

        // --- ZOOM & PAN FUNCTIONALITY ---
        let currentScale = 1;
        let isDraggingImg = false;
        let startX, startY, currentX = 0, currentY = 0;
        let initialPinchDistance = null;
        let initialScale = 1;
        const lightboxImg = document.getElementById('lightbox-img');

        function resetZoom() {
            currentScale = 1;
            currentX = 0;
            currentY = 0;
            if(lightboxImg) {
                lightboxImg.style.transform = `translate(0px, 0px) scale(1)`;
                lightboxImg.style.cursor = 'zoom-in';
            }
        }

        function applyTransform() {
            lightboxImg.style.transform = `translate(${currentX}px, ${currentY}px) scale(${currentScale})`;
        }

        // Desktop Wheel Zoom
        lightboxImg.addEventListener('wheel', (e) => {
            e.preventDefault();
            const zoomSensitivity = 0.15;
            currentScale += e.deltaY < 0 ? zoomSensitivity : -zoomSensitivity;
            currentScale = Math.max(1, Math.min(currentScale, 5));
            if (currentScale === 1) { currentX = 0; currentY = 0; lightboxImg.style.cursor = 'zoom-in'; } 
            else { lightboxImg.style.cursor = 'grab'; }
            applyTransform();
        }, {passive: false});

        // Double click to zoom
        lightboxImg.addEventListener('dblclick', () => {
            if(currentScale > 1) { resetZoom(); }
            else {
                currentScale = 2.5;
                lightboxImg.style.cursor = 'grab';
                applyTransform();
            }
        });

        // Desktop Drag Pan
        lightboxImg.addEventListener('mousedown', (e) => {
            if(currentScale > 1) {
                isDraggingImg = true;
                startX = e.clientX - currentX;
                startY = e.clientY - currentY;
                lightboxImg.style.cursor = 'grabbing';
                e.preventDefault();
            }
        });
        window.addEventListener('mousemove', (e) => {
            if(!isDraggingImg) return;
            currentX = e.clientX - startX;
            currentY = e.clientY - startY;
            applyTransform();
        });
        window.addEventListener('mouseup', () => {
            if(isDraggingImg) {
                isDraggingImg = false;
                lightboxImg.style.cursor = 'grab';
            }
        });

        // Mobile Pinch-to-Zoom & Pan
        lightboxImg.addEventListener('touchstart', (e) => {
            if(e.touches.length === 2) {
                isDraggingImg = false;
                initialPinchDistance = Math.hypot(
                    e.touches[0].clientX - e.touches[1].clientX,
                    e.touches[0].clientY - e.touches[1].clientY
                );
                initialScale = currentScale;
                e.preventDefault();
            } else if (currentScale > 1 && e.touches.length === 1) {
                isDraggingImg = true;
                startX = e.touches[0].clientX - currentX;
                startY = e.touches[0].clientY - currentY;
            }
        }, {passive: false});

        lightboxImg.addEventListener('touchmove', (e) => {
            if(e.touches.length === 2) {
                e.preventDefault();
                const currentDistance = Math.hypot(
                    e.touches[0].clientX - e.touches[1].clientX,
                    e.touches[0].clientY - e.touches[1].clientY
                );
                const scaleAmount = currentDistance / initialPinchDistance;
                currentScale = Math.max(1, Math.min(initialScale * scaleAmount, 5));
                if(currentScale === 1) { currentX = 0; currentY = 0; }
                applyTransform();
            } else if(isDraggingImg && e.touches.length === 1) {
                e.preventDefault();
                currentX = e.touches[0].clientX - startX;
                currentY = e.touches[0].clientY - startY;
                applyTransform();
            }
        }, {passive: false});

        lightboxImg.addEventListener('touchend', () => {
            isDraggingImg = false;
        });

        // Handle the dynamic form submission safely in the background
        function handleFormSubmit(event) {
            // Dynamic Deal Name based on User's Name to prevent duplicate naming issues
            const nameInput = event.target.querySelector('[name="Contacts.Last Name"]');
            const dealNameInput = event.target.querySelector('[name="Potential Name"]');
            if(nameInput && dealNameInput && nameInput.value.trim() !== '') {
                dealNameInput.value = nameInput.value.trim() + ' - Website Enquiry';
            }

            // The form submits in the background to the hidden iframe.
            const form = document.getElementById('BiginWebToRecordForm974517000000776045');
            const btn = document.getElementById('submit-btn');
            const successMessage = document.getElementById('success-message');
            
            // Change button to loading state securely
            btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin text-lg"></i> Sending...';
            btn.classList.add('opacity-80', 'pointer-events-none');

            // Wait briefly to let the submission complete, then show success UI
            setTimeout(() => {
                form.style.display = 'none'; // Hide the input form
                successMessage.classList.remove('hidden'); // Show success text
                successMessage.classList.add('flex');
            }, 1500);
        }

        // Horizontal Swipe translates to Vertical Scroll for GSAP pinned sections
        function attachHorizontalSwipeToScroll(sectionId) {
            const section = document.getElementById(sectionId);
            if (!section) return;

            let startX = 0;
            section.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
            }, { passive: true });

            section.addEventListener('touchmove', (e) => {
                const currentX = e.touches[0].clientX;
                const diffX = startX - currentX;
                
                // If the drag is definitively horizontal, convert it to vertical scroll to drive the GSAP animation
                if (Math.abs(diffX) > 5) {
                    window.scrollBy({ top: diffX * 1.5, behavior: 'instant' }); 
                    startX = currentX; // Reset X for continuous scrolling tracking
                }
            }, { passive: true }); 
        }

        // Apply swipeable logic to the GSAP pinned sections on DOM Load
        document.addEventListener('DOMContentLoaded', () => {
            attachHorizontalSwipeToScroll('core-pillars-wrapper');
            attachHorizontalSwipeToScroll('team-wrapper');
        });

        // Image Gallery JS Auto-Scroller & Dragger (Allows native swiping + auto-running)
        const galleryScroller = document.getElementById('gallery-js-scroller');
        const galleryContent1 = document.getElementById('gallery-content-1');
        let gIsUserInteracting = false;
        let gAutoScrollReq;
        let gIsDown = false;
        let gStartX, gScrollLeft;

        // Auto Scroll seamlessly
        function autoScrollGallery() {
            if (!gIsUserInteracting) {
                galleryScroller.scrollLeft += 0.4;
                
                // When we scroll exactly past the first complete block, reset smoothly
                if (galleryScroller.scrollLeft >= galleryContent1.offsetWidth) {
                    galleryScroller.scrollLeft -= galleryContent1.offsetWidth; 
                }
            }
            gAutoScrollReq = requestAnimationFrame(autoScrollGallery);
        }
        
        // Start auto-scroll
        autoScrollGallery();

        // Pause auto-scroll when user touches/swipes natively
        galleryScroller.addEventListener('touchstart', () => gIsUserInteracting = true, {passive: true});
        galleryScroller.addEventListener('touchend', () => gIsUserInteracting = false, {passive: true});
        galleryScroller.addEventListener('mouseenter', () => gIsUserInteracting = true);
        galleryScroller.addEventListener('mouseleave', () => gIsUserInteracting = false);
        
        // Desktop Drag to Scroll Logic
        galleryScroller.addEventListener('mousedown', (e) => {
            gIsUserInteracting = true;
            gIsDown = true;
            gStartX = e.pageX - galleryScroller.offsetLeft;
            gScrollLeft = galleryScroller.scrollLeft;
            galleryScroller.classList.add('cursor-grabbing');
        });
        galleryScroller.addEventListener('mouseup', () => { 
            gIsUserInteracting = false; 
            gIsDown = false;
            galleryScroller.classList.remove('cursor-grabbing');
        });
        galleryScroller.addEventListener('mousemove', (e) => {
            if (!gIsDown) return;
            e.preventDefault();
            const x = e.pageX - galleryScroller.offsetLeft;
            const walk = (x - gStartX) * 1.5; // Fast follow
            galleryScroller.scrollLeft = gScrollLeft - walk;
        });

        // GSAP Animations Initialization
        function initAboutAnimations() {
            gsap.registerPlugin(ScrollTrigger);

            gsap.from(".gsap-stats-banner", { scale: 0.9, opacity: 0, rotationX: -15, duration: 1, scrollTrigger: { trigger: "#impact-stats", start: "top 85%", ease: "power3.out" } });
            gsap.from(".gsap-stat-item", { y: 30, opacity: 0, duration: 0.6, stagger: 0.15, scrollTrigger: { trigger: "#impact-stats", start: "top 75%", ease: "back.out(1.5)" } });

            document.querySelectorAll('.counter').forEach(counter => {
                gsap.to(counter, { innerHTML: counter.getAttribute('data-target'), duration: 2, snap: { innerHTML: 1 }, ease: "power1.out", scrollTrigger: { trigger: "#impact-stats", start: "top 80%" } });
            });

            gsap.from(".gsap-method-header", { y: 30, opacity: 0, duration: 0.8, scrollTrigger: { trigger: "#methodology", start: "top 80%" } });
            gsap.from(".gsap-method-card", { y: 80, rotationX: -20, opacity: 0, duration: 0.8, stagger: 0.2, transformOrigin: "bottom center", scrollTrigger: { trigger: ".gsap-method-card", start: "top 85%" } });

            // Ensure tight pinning for core pillars
            let tlPrism = gsap.timeline({
                scrollTrigger: { trigger: "#core-pillars", start: "top top", end: "+=100%", pin: true, scrub: 1 }
            });
            
            const pTexts = [document.getElementById('prism-text-1'), document.getElementById('prism-text-2'), document.getElementById('prism-text-3')];
            tlPrism.to("#interactive-prism", { rotationY: -120, duration: 1 }, 0)
                   .to(pTexts[0], { opacity: 0, y: -20, duration: 0.5 }, 0)
                   .to(pTexts[1], { opacity: 1, y: 0, duration: 0.5 }, 0.5)
                   .to("#interactive-prism", { rotationY: -240, duration: 1 }, 1.5)
                   .to(pTexts[1], { opacity: 0, y: -20, duration: 0.5 }, 1.5)
                   .to(pTexts[2], { opacity: 1, y: 0, duration: 0.5 }, 2);

            gsap.from(".gsap-journey-header", { y: 30, opacity: 0, duration: 0.8, scrollTrigger: { trigger: "#journey", start: "top 80%" } });
            
            if(window.innerWidth > 768) {
                gsap.to("#row-1-line", { x: "0%", ease: "none", scrollTrigger: { trigger: "#row-1-line", start: "top 70%", end: "bottom 30%", scrub: true }});
                gsap.to("#row-2-line", { x: "0%", ease: "none", scrollTrigger: { trigger: "#row-2-line", start: "top 70%", end: "bottom 30%", scrub: true }});
            } else {
                gsap.to("#mobile-draw-line", { y: "0%", ease: "none", scrollTrigger: { trigger: "#mobile-draw-line", start: "top 50%", end: "bottom 80%", scrub: true }});
            }

            gsap.from(".gsap-timeline-item", { y: 50, opacity: 0, duration: 0.8, stagger: 0.3, scrollTrigger: { trigger: ".gsap-timeline-item", start: "top 80%" } });

            // Setup Team scroll mapping safe check
            let mmAbout = gsap.matchMedia();
            mmAbout.add("(max-width: 1023px)", () => {
                let teamTrack = document.querySelector("#mobile-team-track");
                let teamWrapper = document.querySelector("#team");
                if (teamTrack && teamWrapper) {
                    gsap.to(teamTrack, {
                        x: () => -(teamTrack.scrollWidth - window.innerWidth + 48),
                        ease: "none",
                        scrollTrigger: { trigger: teamWrapper, start: "top 10%", end: () => "+=" + teamTrack.scrollWidth, pin: true, scrub: 1, invalidateOnRefresh: true }
                    });
                }
            });
        }

        // ZOHO REQUIRED SECURITY SCRIPT FOR CONTACT FORM
        var wf_script = document.createElement('script');
        wf_script.src = 'https://bigin.zoho.in/crm/WebformScriptServlet?rid=1543b0df3d3223f3827173d36439accdd95835b45a5cbedd14c02e7cb5e592987d396f9a39002e8c5a1398918b78326egid4da59896c8fee7258aacb7c140cec1dfd705dea86e511b8fa5b4a8c827e41337';
        document.body.appendChild(wf_script);

        // Start Scripts Post DOM Load
        document.addEventListener('DOMContentLoaded', () => {
            gsap.to("#header", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.95);
            initAboutAnimations(); 
            if (window.matchMedia('(min-width: 768px)').matches) {
                initParticles();
            }
        });

        // Interactive Hero Canvas Particles
        function initParticles() {
            const canvas = document.getElementById('particle-canvas');
            const ctx = canvas.getContext('2d');
            let particlesArray;
            canvas.width = window.innerWidth; canvas.height = window.innerHeight;
            let mouse = { x: null, y: null, radius: 100 };
            window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; });
            class Particle {
                constructor(x, y, directionX, directionY, size, color) { this.x = x; this.y = y; this.directionX = directionX; this.directionY = directionY; this.size = size; this.color = color; }
                draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false); ctx.fillStyle = this.color; ctx.fill(); }
                update() {
                    if (this.x > canvas.width || this.x < 0) this.directionX = -this.directionX;
                    if (this.y > canvas.height || this.y < 0) this.directionY = -this.directionY;
                    let dx = mouse.x - this.x, dy = mouse.y - this.y, distance = Math.sqrt(dx*dx + dy*dy);
                    if (distance < mouse.radius + this.size) {
                        if (mouse.x < this.x && this.x < canvas.width - this.size * 10) this.x += 1;
                        if (mouse.x > this.x && this.x > this.size * 10) this.x -= 1;
                        if (mouse.y < this.y && this.y < canvas.height - this.size * 10) this.y += 1;
                        if (mouse.y > this.y && this.y > this.size * 10) this.y -= 1;
                    }
                    this.x += this.directionX; this.y += this.directionY; this.draw();
                }
            }
            function init() {
                particlesArray = []; let numberOfParticles = (canvas.height * canvas.width) / 9000;
                for (let i = 0; i < numberOfParticles; i++) {
                    let size = (Math.random() * 2) + 1;
                    let x = (Math.random() * ((innerWidth - size * 2) - (size * 2)) + size * 2), y = (Math.random() * ((innerHeight - size * 2) - (size * 2)) + size * 2);
                    let directionX = (Math.random() * 0.4) - 0.2, directionY = (Math.random() * 0.4) - 0.2;
                    particlesArray.push(new Particle(x, y, directionX, directionY, size, 'rgba(190, 5, 9, 0.3)'));
                }
            }
            function connect() {
                let opacityValue = 1;
                for (let a = 0; a < particlesArray.length; a++) {
                    for (let b = a; b < particlesArray.length; b++) {
                        let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x)) + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                        if (distance < (canvas.width / 10) * (canvas.height / 10)) {
                            opacityValue = 1 - (distance / 10000); ctx.strokeStyle = 'rgba(190, 5, 9,' + opacityValue * 0.2 + ')'; ctx.lineWidth = 1;
                            ctx.beginPath(); ctx.moveTo(particlesArray[a].x, particlesArray[a].y); ctx.lineTo(particlesArray[b].x, particlesArray[b].y); ctx.stroke();
                        }
                    }
                }
            }
            function animate() { requestAnimationFrame(animate); ctx.clearRect(0, 0, innerWidth, innerHeight); for (let i = 0; i < particlesArray.length; i++) { particlesArray[i].update(); } connect(); }
            window.addEventListener('resize', () => { canvas.width = innerWidth; canvas.height = innerHeight; init(); });
            init(); animate();
        }

        // Navigation state toggles
        const header = document.getElementById('header');
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('pt-2'); header.classList.remove('pt-4');
                navbar.classList.add('py-2', 'bg-white/95'); navbar.classList.remove('py-3', 'bg-white/85');
            } else {
                header.classList.add('pt-4'); header.classList.remove('pt-2');
                navbar.classList.add('py-3', 'bg-white/85'); navbar.classList.remove('py-2', 'bg-white/95');
            }
        });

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
        document.querySelectorAll('.mobile-link').forEach(link => { link.addEventListener('click', toggleMenu); });

        window.toggleMobileAccordion = function(menuId, btnElement) {
            const menu = document.getElementById(menuId);
            const icon = btnElement.querySelector('i');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden'); menu.classList.add('flex'); icon.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden'); menu.classList.remove('flex'); icon.classList.remove('rotate-180');
            }
        };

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