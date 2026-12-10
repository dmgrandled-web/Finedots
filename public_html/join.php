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
    <meta name="description" content="Launch your career in visual technology. Explore our innovative workspace, continuous learning culture, open positions, and candidate portal at FineDots.">
    <title>Careers & Workspace | Join FineDots Visual Technology</title>
    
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

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Zoho Puvi', sans-serif !important;
        }

        .font-action {
            font-family: 'Zoho Puvi Extrablack', sans-serif !important;
        }

        /* ---------------- Base Styles ---------------- */
        body {
            background-color: #ffffff;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            cursor: auto; /* Restored normal cursor */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #fafafa; }
        ::-webkit-scrollbar-thumb { background: #c2c2c2; border-radius: 8px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }

        /* ---------------- Navigation Glassmorphism & Dropdowns ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Strict colors to prevent text turning white */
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

        /* ---------------- Scroll Reveal Utility ---------------- */
        .reveal-up { 
            opacity: 0; 
            transform: translateY(20px); 
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); 
        }
        .reveal-up.visible { 
            opacity: 1; 
            transform: translateY(0); 
        }

        /* ---------------- Tech Grid Backgrounds ---------------- */
        .tech-grid-dark {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
        }
        .tech-grid-light {
            background-image: radial-gradient(#d1d1d1 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* ---------------- Floating animations ---------------- */
        @keyframes float-1 {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-20px) rotate(-2deg); }
        }
        @keyframes float-2 {
            0%, 100% { transform: translateY(0) rotate(10deg); }
            50% { transform: translateY(-15px) rotate(12deg); }
        }
        .animate-float-1 { animation: float-1 7s ease-in-out infinite; }
        .animate-float-2 { animation: float-2 9s ease-in-out infinite 1s; }

        /* ---------------- Bento Box Hover Effects ---------------- */
        .bento-item { 
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .bento-item:hover { 
            transform: translateY(-5px); 
        }
        .bento-img-container img { 
            transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1); 
        }
        .bento-item:hover .bento-img-container img { 
            transform: scale(1.1); 
        }

        /* ---------------- Text Marquee ---------------- */
        .marquee-container { 
            display: flex; 
            width: max-content;
            animation: scrollText 30s linear infinite; 
        }
        @keyframes scrollText { 
            0% { transform: translateX(0); } 
            100% { transform: translateX(-50%); } 
        }

        .cursor-hover { cursor: pointer; }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative">

    <!-- ================= FLOATING NAVIGATION (Enforced text colors) ================= -->
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="flex-grow flex flex-col" id="main-wrapper">
        
        <!-- ================= 1. THE LAUNCHPAD HERO ================= -->
        <section class="relative min-h-[100svh] pt-32 pb-20 flex items-center bg-[#050505] overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem] z-20">
            <!-- Particle Engine Background -->
            <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-60"></canvas>

            <!-- Tech Grid & Gradients -->
            <div class="absolute inset-0 tech-grid-dark opacity-60 z-0 pointer-events-none"></div>
            <div class="absolute top-[-10%] left-[-10%] w-[60vw] h-[60vw] bg-brand-red/20 rounded-full blur-[120px] pointer-events-none z-0"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] bg-white/5 rounded-full blur-[100px] pointer-events-none z-0"></div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Hero Text -->
                    <div class="lg:col-span-7 xl:col-span-8 reveal-up">
                        <div class="inline-flex items-center gap-3 px-5 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                            </span>
                            <span class="text-white font-bold text-xs tracking-[0.25em] uppercase">Shape The Future of Visuals</span>
                        </div>
                        
                        <h1 class="text-5xl md:text-7xl lg:text-[7rem] font-black text-white tracking-tighter leading-[0.9] mb-8 uppercase drop-shadow-lg font-heading">
                            Engineer The<br>
                            <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Excellence.</span>
                        </h1>
                        
                        <p class="text-lg md:text-2xl text-brand-light font-medium max-w-2xl leading-relaxed border-l-4 border-brand-red pl-6">
                            Step into a high-octane ecosystem where cutting-edge LED engineering meets rapid innovation. We don't just build displays—we redefine how the world sees.
                        </p>

                        <div class="mt-12 flex items-center gap-6">
                            <a href="#handshake-zone" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red hover:shadow-glow transition-all duration-300 cursor-pointer animate-bounce">
                                <i class="ph-bold ph-arrow-down text-xl"></i>
                            </a>
                            <span class="text-white text-xs md:text-sm font-bold uppercase tracking-widest">Discover The Workspace</span>
                        </div>
                    </div>
                    
                    <!-- Abstract Hero Visuals -->
                    <div class="lg:col-span-5 xl:col-span-4 hidden lg:block relative h-[500px] w-full reveal-up">
                        <!-- Floating Glass Card 1 -->
                        <div class="absolute top-10 right-0 w-[300px] h-[380px] bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 flex flex-col justify-between overflow-hidden shadow-[0_30px_60px_rgba(0,0,0,0.5)] animate-float-1 z-20 cursor-hover hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-brand-red/30 blur-[40px] pointer-events-none"></div>
                            <i class="ph-duotone ph-rocket-launch text-white/10 text-[12rem] absolute top-4 right-[-20px] transform -rotate-12"></i>
                            
                            <div class="relative z-10 w-14 h-14 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow mb-auto">
                                <i class="ph-fill ph-code text-2xl"></i>
                            </div>
                            
                            <div class="relative z-10 mt-auto">
                                <h3 class="text-white font-black text-3xl leading-tight mb-2 font-heading">Build <br>The Future.</h3>
                                <p class="text-brand-light font-medium text-sm">Join the elite engineering team at FineDots.</p>
                            </div>
                        </div>

                        <!-- Floating Glass Card 2 (Background) -->
                        <div class="absolute bottom-10 left-[-40px] w-[250px] h-[250px] bg-brand-red/10 backdrop-blur-xl border border-brand-red/20 rounded-[2rem] p-6 flex flex-col items-center justify-center overflow-hidden shadow-[0_20px_40px_rgba(190,5,9,0.15)] animate-float-2 z-10 cursor-hover hover:scale-105 transition-transform duration-500">
                            <i class="ph-duotone ph-lightning text-brand-red text-6xl mb-4"></i>
                            <span class="text-white font-black text-xl tracking-tight font-heading">Accelerated</span>
                            <span class="text-brand-red font-bold text-[10px] uppercase tracking-widest mt-1">Growth Matrix</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= HANDSHAKE ZONE WRAPPER ================= -->
        <!-- This wrapper encapsulates Section 2 & 3. As you scroll, the left and right halves of a handshake slide in to perfectly connect! -->
        <div id="handshake-zone" class="relative bg-gradient-to-b from-brand-surface to-white overflow-hidden">
            
            <!-- Sticky Handshake Background -->
            <div class="absolute inset-0 z-0 pointer-events-none">
                <div class="sticky top-0 w-full h-[100vh] flex justify-center items-center overflow-hidden">
                    
                    <!-- Left Half of the Handshake -->
                    <div id="handshake-left" class="absolute flex justify-center items-center w-full h-full" style="clip-path: polygon(0 0, 50% 0, 50% 100%, 0 100%);">
                        <i class="ph-duotone ph-handshake text-[25rem] md:text-[45rem] lg:text-[60rem] text-brand-red/15 drop-shadow-2xl"></i>
                    </div>

                    <!-- Right Half of the Handshake -->
                    <div id="handshake-right" class="absolute flex justify-center items-center w-full h-full" style="clip-path: polygon(50% 0, 100% 0, 100% 100%, 50% 100%);">
                        <i class="ph-duotone ph-handshake text-[25rem] md:text-[45rem] lg:text-[60rem] text-brand-red/15 drop-shadow-2xl"></i>
                    </div>

                </div>
            </div>

            <!-- ================= 2. THE WORKSPACE MANIFESTO (Premium Bento Grid) ================= -->
            <section id="workspace" class="py-24 md:py-36 tech-grid-light relative border-b border-brand-light/30 z-10">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    
                    <div class="text-center mb-16 md:mb-24 reveal-up">
                        <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Our Environment</span>
                        <h2 class="text-4xl md:text-6xl lg:text-7xl font-black text-brand-dark tracking-tighter leading-tight font-heading drop-shadow-sm">
                            An Engineering <br>
                            <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action pb-2 inline-block">Playground.</span>
                        </h2>
                        <p class="text-brand-slate font-medium text-lg md:text-xl mt-6 max-w-2xl mx-auto">
                            Forget traditional corporate structures. Our workspace is designed entirely around rapid learning, cross-disciplinary collaboration, and absolute LED hardware mastery.
                        </p>
                    </div>

                    <!-- Bento Box Grid Layout -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[250px] md:auto-rows-[300px]">
                        
                        <!-- Box 1: Large Feature (Learning Lab) -->
                        <div class="bento-item md:col-span-2 md:row-span-2 bg-brand-dark rounded-[2.5rem] overflow-hidden relative group reveal-up shadow-md cursor-hover">
                            <div class="absolute inset-0 bento-img-container">
                                <img src="/assets/images/solutions-images/schools/indoor/12.webp" alt="Learning Lab" class="w-full h-full object-cover opacity-50 mix-blend-luminosity">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#000] via-black/40 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 p-8 md:p-12 w-full z-10">
                                <div class="w-14 h-14 bg-brand-red rounded-full flex items-center justify-center text-white mb-6 shadow-glow transition-transform duration-500 group-hover:scale-110">
                                    <i class="ph-bold ph-flask text-2xl"></i>
                                </div>
                                <h3 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-4 leading-tight drop-shadow-lg font-heading">Future <br>Innovation.</h3>
                                <p class="text-brand-light font-medium text-sm md:text-base lg:pr-12">Build the future of visual technology with practical experience, creative thinking, and next-generation LED display solutions.</p>
                            </div>
                        </div>

                        <!-- Box 2: High Contrast Accent (Mentorship) -->
                        <div class="bento-item md:col-span-2 md:row-span-1 bg-brand-red rounded-[2.5rem] overflow-hidden relative flex items-center p-8 md:p-10 reveal-up shadow-md cursor-hover">
                            <!-- Abstract Pattern -->
                            <div class="absolute right-0 top-0 w-1/2 h-full opacity-20" style="background-image: radial-gradient(white 2px, transparent 2px); background-size: 20px 20px;"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-brand-red to-transparent z-0"></div>
                            
                            <div class="relative z-10 w-full flex justify-between items-center">
                                <div>
                                    <h3 class="text-2xl md:text-4xl font-black text-white mb-3 font-heading">Elite Mentorship</h3>
                                    <p class="text-white/90 font-medium text-sm md:text-base max-w-sm">Work shoulder-to-shoulder with industry pioneers in a culture of open collaboration and rapid prototyping.</p>
                                </div>
                                <div class="w-20 h-20 bg-white/10 rounded-full backdrop-blur-md flex items-center justify-center text-white hidden sm:flex border border-white/20">
                                    <i class="ph-fill ph-users-three text-4xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Box 3: Technical Focus -->
                        <div class="bento-item md:col-span-1 md:row-span-1 bg-white/90 backdrop-blur-md border border-brand-light/40 rounded-[2.5rem] p-8 md:p-10 flex flex-col justify-between reveal-up shadow-md group hover:border-brand-red/50 cursor-hover">
                            <div class="w-14 h-14 bg-brand-surface rounded-2xl flex items-center justify-center text-brand-dark mb-4 group-hover:text-brand-red group-hover:bg-brand-red/5 transition-colors">
                                <i class="ph-duotone ph-cpu text-3xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-brand-dark mb-2 group-hover:text-brand-red transition-colors font-heading">Deep Tech Focus</h3>
                                <p class="text-brand-slate text-xs font-bold uppercase tracking-widest">Hardware & Software Synergy</p>
                            </div>
                        </div>

                        <!-- Box 4: Impact Focus -->
                        <div class="bento-item md:col-span-1 md:row-span-1 bg-white/90 backdrop-blur-md border border-brand-light/40 rounded-[2.5rem] p-8 md:p-10 flex flex-col justify-between reveal-up shadow-md group hover:border-brand-red/50 cursor-hover">
                            <div class="w-14 h-14 bg-brand-surface rounded-2xl flex items-center justify-center text-brand-dark mb-4 group-hover:text-brand-red group-hover:bg-brand-red/5 transition-colors">
                                <i class="ph-duotone ph-globe-hemisphere-west text-3xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-brand-dark mb-2 group-hover:text-brand-red transition-colors font-heading">Massive Scale</h3>
                                <p class="text-brand-slate text-xs font-bold uppercase tracking-widest">Build For The World's Stages</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- ================= 3. THE ENGINEERING DNA (Sticky Scroll Layout) ================= -->
            <section class="py-24 md:py-36 relative overflow-visible z-10">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    
                    <div class="flex flex-col lg:flex-row gap-16 lg:gap-24 items-start">
                        
                        <!-- Sticky Left Column -->
                        <div class="lg:w-5/12 lg:sticky lg:top-40 reveal-up">
                            <h2 class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase mb-4 flex items-center gap-3">
                                <span class="w-8 h-px bg-brand-red"></span> Our Philosophy
                            </h2>
                            <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter leading-[1.05] mb-8 font-heading">
                                How we <br>
                                <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action pb-1 inline-block">forge</span><br>
                                industry leaders.
                            </h3>
                            <p class="text-lg md:text-xl text-brand-slate font-medium leading-relaxed mb-10">
                                A career at FineDots is measured in the skills you acquire and the impact you create. This is how we ensure you are always pushing the boundaries of visual tech.
                            </p>
                            
                            <!-- Mini visual anchor -->
                            <div class="w-20 h-20 rounded-full border border-brand-light flex items-center justify-center bg-white/80 backdrop-blur-md shadow-sm">
                                <div class="w-16 h-16 rounded-full bg-brand-surface flex items-center justify-center text-brand-red">
                                    <i class="ph-bold ph-trend-up text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Scrolling Right Column (Timeline) -->
                        <div class="lg:w-7/12 space-y-16 md:space-y-24 relative pt-10">
                            <!-- Vertical Tracking Line -->
                            <div class="absolute left-[23px] md:left-[31px] top-0 bottom-0 w-[2px] bg-gradient-to-b from-brand-red/50 via-brand-light/30 to-transparent z-0"></div>

                            <!-- DNA Point 1 -->
                            <div class="relative z-10 flex gap-8 md:gap-12 group reveal-up cursor-hover">
                                <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-[3px] border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-red group-hover:text-brand-red transition-all duration-500 shadow-md relative font-heading">
                                    <div class="absolute inset-[-8px] border border-brand-red/0 rounded-full group-hover:border-brand-red/30 group-hover:animate-ping transition-all"></div>
                                    01
                                </div>
                                <div class="pt-1 md:pt-3">
                                    <h4 class="text-2xl md:text-4xl font-black text-brand-dark mb-4 group-hover:text-brand-red transition-colors tracking-tight font-heading">Relentless Innovation</h4>
                                    <p class="text-brand-slate text-base md:text-lg font-medium leading-relaxed bg-white/90 backdrop-blur-md p-6 md:p-8 rounded-[2rem] border border-brand-light/20 group-hover:border-brand-red/20 shadow-lg transition-colors">We sponsor advanced technical certifications and host weekly deep-dives into the latest visual technologies. If there is a new standard in LED processing, you will be the first to master it.</p>
                                </div>
                            </div>

                            <!-- DNA Point 2 -->
                            <div class="relative z-10 flex gap-8 md:gap-12 group reveal-up cursor-hover">
                                <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-[3px] border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-dark group-hover:text-brand-dark transition-all duration-500 shadow-md relative font-heading">
                                    <div class="absolute inset-[-8px] border border-brand-dark/0 rounded-full group-hover:border-brand-dark/20 group-hover:animate-ping transition-all"></div>
                                    02
                                </div>
                                <div class="pt-1 md:pt-3">
                                    <h4 class="text-2xl md:text-4xl font-black text-brand-dark mb-4 group-hover:text-brand-dark transition-colors tracking-tight font-heading">Cross-Disciplinary Synergy</h4>
                                    <p class="text-brand-slate text-base md:text-lg font-medium leading-relaxed bg-white/90 backdrop-blur-md p-6 md:p-8 rounded-[2rem] border border-brand-light/20 group-hover:border-brand-dark/20 shadow-lg transition-colors">Engineers, strategists, and developers collaborate seamlessly. This exposure prevents tunnel vision and builds well-rounded, elite technology leaders.</p>
                                </div>
                            </div>

                            <!-- DNA Point 3 -->
                            <div class="relative z-10 flex gap-8 md:gap-12 group reveal-up cursor-hover">
                                <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-[3px] border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-red group-hover:text-brand-red transition-all duration-500 shadow-md relative font-heading">
                                    <div class="absolute inset-[-8px] border border-brand-red/0 rounded-full group-hover:border-brand-red/30 group-hover:animate-ping transition-all"></div>
                                    03
                                </div>
                                <div class="pt-1 md:pt-3">
                                    <h4 class="text-2xl md:text-4xl font-black text-brand-dark mb-4 group-hover:text-brand-red transition-colors tracking-tight font-heading">Unrestricted Autonomy</h4>
                                    <p class="text-brand-slate text-base md:text-lg font-medium leading-relaxed bg-white/90 backdrop-blur-md p-6 md:p-8 rounded-[2rem] border border-brand-light/20 group-hover:border-brand-red/20 shadow-lg transition-colors">No red tape. If you have a breakthrough idea to optimize an indoor panel or streamline a cloud delivery network, you are empowered to build and deploy it directly.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div> <!-- End of Handshake Zone Wrapper -->

        <!-- ================= 4. THE GATEWAY (CTA Section) ================= -->
        <section id="contact" class="py-24 md:py-32 relative bg-brand-dark overflow-hidden text-center z-30 flex items-center justify-center min-h-[70vh]">
            
            <!-- Strong Red glowing center to maintain brand presence -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[100px] md:blur-[140px] rounded-full pointer-events-none z-10 mix-blend-screen"></div>

            <div class="max-w-4xl mx-auto px-6 relative z-20 reveal-up">
                
                <h2 class="text-3xl md:text-5xl lg:text-[4.5rem] font-black text-white tracking-tighter mb-6 leading-[1.1] uppercase font-heading drop-shadow-xl">
                    Begin Your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action pb-2 inline-block">
                        Trajectory.
                    </span>
                </h2>
                
                <p class="text-base md:text-xl text-brand-light mb-12 max-w-2xl mx-auto font-medium leading-relaxed drop-shadow-md">
                    You have seen the philosophy. Now, take the action. Access our career gateway or log in to manage your current applications with FineDots.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6">
                    
                    <!-- Button 1: Open Positions -->
                    <a href="https://career.finedots.in/jobs/Careers" class="cursor-hover w-full sm:w-auto relative flex items-center justify-center gap-3 bg-brand-red text-white px-8 md:px-10 py-3.5 md:py-4 rounded-full font-black text-xs md:text-sm tracking-widest uppercase transition-all duration-500 hover:bg-white hover:text-brand-red shadow-[0_0_30px_rgba(190,5,9,0.4)] group overflow-hidden border border-brand-red hover:border-white">
                        <span class="relative z-10">View Open Positions</span>
                        <div class="w-8 h-8 rounded-full bg-white text-brand-red flex items-center justify-center group-hover:bg-brand-red group-hover:text-white transition-colors">
                            <i class="ph-bold ph-arrow-right relative z-10 transition-transform duration-300 group-hover:translate-x-1 text-base"></i>
                        </div>
                    </a>

                    <!-- Button 2: Candidate Portal -->
                    <a href="https://career.finedots.in/jobs/Careers" class="cursor-hover w-full sm:w-auto relative flex items-center justify-center gap-3 bg-transparent border-2 border-white/20 text-white px-8 md:px-10 py-3.5 md:py-4 rounded-full font-black text-xs md:text-sm tracking-widest uppercase transition-all duration-500 hover:border-white hover:bg-white hover:text-brand-dark group backdrop-blur-sm">
                        <span class="relative z-10">Candidate Portal</span>
                        <i class="ph-bold ph-sign-in relative z-10 transition-transform duration-300 group-hover:translate-x-1 text-lg"></i>
                    </a>

                </div>
            </div>
            
            <!-- Infinite Text Marquee Background -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.05] pointer-events-none select-none z-10">
                <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                    <span>JOIN THE REVOLUTION</span>
                    <span>ENGINEER THE FUTURE</span>
                    <span>JOIN THE REVOLUTION</span>
                    <span>ENGINEER THE FUTURE</span>
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- =========================================================================
         SCRIPT SECTION: GSAP Engine, Particle Engine
         ========================================================================= -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        // 1. Fixed Text Reveal Setup (No global stagger delay)
        function initTextReveal() {
            fdReveal('.reveal-up', null, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, ease: "power2.out" }, 0.95);
        }

        // 2. Initial Setup
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);
            initTextReveal();
            if (window.matchMedia('(min-width: 768px)').matches) {
                initParticles();
            }
            initHandshakeEffect();
            
            // Fade in header gracefully
            gsap.to("#header", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });
        });

        // 3. Navbar Scroll Logic & Mobile Menu
        const header = document.getElementById('header'), navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) { 
                header.classList.add('pt-2'); header.classList.remove('pt-4'); 
                navbar.classList.add('py-2', 'bg-white/95'); navbar.classList.remove('py-3', 'bg-white/85'); 
            } else { 
                header.classList.add('pt-4'); header.classList.remove('pt-2'); 
                navbar.classList.add('py-3', 'bg-white/85'); navbar.classList.remove('py-2', 'bg-white/95'); 
            }
        });

        const mobileBtn = document.getElementById('mobile-menu-btn'), mobileMenu = document.getElementById('mobile-menu'), menuIcon = document.getElementById('menu-icon');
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

        // 4. Epic Split-Icon Handshake GSAP ScrollTrigger Effect
        function initHandshakeEffect() {
            // Set initial positions off-screen left and right with 0 opacity
            gsap.set("#handshake-left", { x: "-30vw", opacity: 0 });
            gsap.set("#handshake-right", { x: "30vw", opacity: 0 });

            // As user scrolls through the zone, hands slide in to meet perfectly in the center.
            // It completes exactly as they reach the end of the Philosophy section!
            gsap.to(["#handshake-left", "#handshake-right"], {
                x: "0vw",
                opacity: 1, // Full visibility (opacity controlled by text-brand-red/15 utility class)
                ease: "power2.out",
                scrollTrigger: {
                    trigger: "#handshake-zone",
                    start: "top 50%",   // Start moving when you hit the middle of the workspace section
                    end: "bottom 95%",  // Completes *exactly* at the end of the Philosophy section
                    scrub: 1
                }
            });
        }

        // 5. HTML5 Canvas Particle System (Red dots for dark background in hero)
        function initParticles() {
            const canvas = document.getElementById('particle-canvas');
            if(!canvas) return;
            const ctx = canvas.getContext('2d');
            let particlesArray;
            canvas.width = window.innerWidth; 
            canvas.height = window.innerHeight * 0.9;
            
            let mouse = { x: null, y: null, radius: 100 };
            window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; });
            
            class Particle {
                constructor(x, y, directionX, directionY, size, color) {
                    this.x = x; this.y = y; this.directionX = directionX; this.directionY = directionY; this.size = size; this.color = color;
                }
                draw() { 
                    ctx.beginPath(); 
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false); 
                    ctx.fillStyle = this.color; 
                    ctx.fill(); 
                }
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
                    this.x += this.directionX; this.y += this.directionY; 
                    this.draw();
                }
            }
            
            function init() {
                particlesArray = []; 
                let numberOfParticles = (canvas.height * canvas.width) / 9000;
                for (let i = 0; i < numberOfParticles; i++) {
                    let size = (Math.random() * 2) + 1;
                    let x = (Math.random() * ((innerWidth - size * 2) - (size * 2)) + size * 2);
                    let y = (Math.random() * ((canvas.height - size * 2) - (size * 2)) + size * 2);
                    let directionX = (Math.random() * 0.4) - 0.2;
                    let directionY = (Math.random() * 0.4) - 0.2;
                    particlesArray.push(new Particle(x, y, directionX, directionY, size, 'rgba(190, 5, 9, 0.4)'));
                }
            }
            
            function connect() {
                let opacityValue = 1;
                for (let a = 0; a < particlesArray.length; a++) {
                    for (let b = a; b < particlesArray.length; b++) {
                        let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x)) + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                        if (distance < (canvas.width / 10) * (canvas.height / 10)) {
                            opacityValue = 1 - (distance / 10000); 
                            ctx.strokeStyle = 'rgba(190, 5, 9,' + opacityValue * 0.2 + ')'; 
                            ctx.lineWidth = 1;
                            ctx.beginPath(); 
                            ctx.moveTo(particlesArray[a].x, particlesArray[a].y); 
                            ctx.lineTo(particlesArray[b].x, particlesArray[b].y); 
                            ctx.stroke();
                        }
                    }
                }
            }
            
            function animate() { 
                requestAnimationFrame(animate); 
                ctx.clearRect(0, 0, innerWidth, canvas.height); 
                for (let i = 0; i < particlesArray.length; i++) { particlesArray[i].update(); } 
                connect(); 
            }
            
            window.addEventListener('resize', () => { canvas.width = innerWidth; canvas.height = window.innerHeight * 0.9; init(); });
            init(); animate();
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