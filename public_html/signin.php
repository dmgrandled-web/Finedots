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
    <meta name="description" content="Log in to the FineDots Client, Vendor, or Admin portals to manage your visual technology projects, supply chains, and accounts.">
    <title>Secure Access | FineDots Visual Technology</title>
    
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
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            cursor: auto; /* Normal cursor */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ---------------- Navigation Glassmorphism ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Strict colors to prevent text turning white */
        .text-strict-dark { color: #111111 !important; }
        .text-strict-red { color: #be0509 !important; }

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

        /* ---------------- Background Textures ---------------- */
        .bg-dots { background-image: radial-gradient(#c2c2c2 1px, transparent 1px); background-size: 32px 32px; }

        /* ---------------- Interactive Utilities ---------------- */
        .cursor-hover { cursor: pointer; }
        
        /* ---------------- Scroll Reveal Utilities (GSAP fallback) ---------------- */
        .reveal-up { opacity: 0; transform: translateY(30px); }
        .reveal-heading * { transform: translateY(100%); }

        /* ---------------- Portal Card Animations ---------------- */
        .portal-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .portal-card:hover {
            transform: translateX(10px);
            background-color: rgba(190, 5, 9, 0.05);
            border-color: rgba(190, 5, 9, 0.3);
            box-shadow: 0 10px 30px -10px rgba(190, 5, 9, 0.2);
        }
        .portal-card .portal-icon {
            transition: all 0.4s ease;
        }
        .portal-card:hover .portal-icon {
            background-color: #be0509;
            color: #ffffff;
            border-color: #be0509;
            transform: scale(1.1);
        }

        /* ---------------- Scanner Line Animation ---------------- */
        @keyframes scan {
            0% { top: 0; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        .scanner-line {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(190,5,9,0.8), transparent);
            box-shadow: 0 0 10px rgba(190,5,9,0.5);
            animation: scan 3s ease-in-out infinite;
            z-index: 20;
        }
    </style>
</head>
<body class="bg-brand-surface relative selection:bg-brand-red selection:text-white">

    <!-- ================= FLOATING NAVIGATION (Enforced text colors) ================= -->
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- ================= MAIN AUTHENTICATION AREA ================= -->
    <main class="flex-grow flex flex-col relative" id="main-wrapper">
        
        <section class="flex-grow flex items-center justify-center relative overflow-hidden bg-white bg-dots pt-32 pb-24 lg:pt-40 lg:pb-32">
            <!-- Particle Engine Background -->
            <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-50"></canvas>

            <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[100px] pointer-events-none z-0"></div>

            <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <!-- Premium Dual-Pane Card -->
                <div class="bg-brand-dark/95 backdrop-blur-2xl rounded-[2.5rem] md:rounded-[3.5rem] shadow-premium border border-white/10 flex flex-col lg:flex-row overflow-hidden ring-1 ring-white/5 reveal-up mx-auto w-full max-w-5xl">
                    
                    <!-- Left Pane: Branding & Specified JPG Logo -->
                    <div class="lg:w-5/12 bg-[#0a0a0a] p-10 md:p-14 flex flex-col justify-between relative overflow-hidden border-r border-white/5">
                        
                        <!-- Abstract Decorative Shapes -->
                        <div class="absolute top-[-20%] right-[-20%] w-80 h-80 bg-brand-red/20 rounded-full blur-[80px] pointer-events-none"></div>

                        <!-- Top Content -->
                        <div class="relative z-10 mb-12 lg:mb-0">
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-red/10 border border-brand-red/20 rounded-full mb-8 shadow-sm">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                                </span>
                                <span class="text-brand-red font-bold text-[10px] tracking-[0.2em] uppercase">Enterprise Gateway</span>
                            </div>
                            <div class="reveal-heading">
                                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1] mb-4 font-heading">
                                    Welcome to the <br>
                                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action pr-1">FineDots</span>
                                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red to-white">Network.</span>
                                </h1>
                            </div>
                            <p class="text-brand-slate font-medium text-sm md:text-base leading-relaxed max-w-sm reveal-up">
                                Seamlessly manage your visual architecture projects, track supply chain logistics, and access enterprise tools through our highly secure, encrypted environment.
                            </p>
                        </div>

                        <!-- Centralizing the specific JPG Logo requested by user -->
                        <div class="relative z-10 bg-white p-8 md:p-10 rounded-[2rem] flex flex-col items-center justify-center shadow-[0_20px_50px_rgba(0,0,0,0.8)] border border-white/10 overflow-hidden group reveal-up hover:scale-[1.02] transition-transform duration-500">
                            <!-- Simulated Security Scanner -->
                            <div class="scanner-line"></div>
                            
                            <!-- THE REQUESTED JPG LOGO -->
                            <img 
                                src="assets/images/Logos/FineDots Logo.jpg" 
                                alt="FineDots Visual Technology Pvt Ltd" 
                                class="w-full max-w-[200px] h-auto object-contain transition-transform duration-700 group-hover:scale-105 relative z-10"
                                onerror="this.outerHTML='<div class=\'text-center p-4 border-2 border-dashed border-brand-red text-brand-red font-bold text-sm rounded-lg relative z-10\'>Please ensure assets/images/Logos/FineDots Logo.jpg exists.</div>'"
                            >
                            
                            <!-- Trust Indicators -->
                            <div class="mt-6 flex flex-col items-center gap-3 text-brand-slate w-full justify-center relative z-10">
                                <div class="h-px w-full bg-brand-light/30"></div>
                                <div class="flex items-center gap-2 mt-2">
                                    <i class="ph-fill ph-shield-check text-brand-red text-lg"></i>
                                    <span class="text-[9px] md:text-[10px] font-black uppercase tracking-widest text-brand-dark">256-Bit Encrypted Connection</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Pane: Portal Redirect Buttons -->
                    <div class="lg:w-7/12 p-8 sm:p-12 md:p-14 lg:p-20 relative flex flex-col justify-center">
                        
                        <div class="max-w-md mx-auto w-full">
                            
                            <!-- Header -->
                            <div class="mb-10 text-center md:text-left reveal-heading">
                                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-3 font-heading">Select Your Environment</h2>
                                <p class="text-brand-slate text-sm md:text-base font-medium reveal-up">Choose your designated portal below to be securely authenticated and redirected to your dashboard.</p>
                            </div>

                            <!-- Redirect Buttons Area -->
                            <div class="space-y-4">
                                
                                <!-- Client Portal -->
                                <a href="https://books.finedots.in/portal/finedots1" class="portal-card flex items-center justify-between p-5 bg-white/5 backdrop-blur-md border border-white/10 rounded-[1.5rem] group reveal-up block">
                                    <div class="flex items-center gap-5">
                                        <div class="portal-icon w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-white">
                                            <i class="ph-duotone ph-buildings text-3xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-black text-white group-hover:text-brand-red transition-colors mb-1 font-heading">Client Portal</h3>
                                            <p class="text-brand-slate text-[9px] sm:text-[10px] font-bold uppercase tracking-widest group-hover:text-white/70 transition-colors">Live project tracking & billing</p>
                                        </div>
                                    </div>
                                    <div class="w-10 h-10 flex items-center justify-center text-brand-slate group-hover:text-brand-red transition-colors">
                                        <i class="ph-bold ph-arrow-right text-xl transition-transform group-hover:translate-x-1"></i>
                                    </div>
                                </a>

                                <!-- Vendor Portal -->
                                <a href="https://books.finedots.in/portal/finedots1" class="portal-card flex items-center justify-between p-5 bg-white/5 backdrop-blur-md border border-white/10 rounded-[1.5rem] group reveal-up block" style="animation-delay: 0.1s;">
                                    <div class="flex items-center gap-5">
                                        <div class="portal-icon w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-white">
                                            <i class="ph-duotone ph-truck text-3xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-black text-white group-hover:text-brand-red transition-colors mb-1 font-heading">Vendor Portal</h3>
                                            <p class="text-brand-slate text-[9px] sm:text-[10px] font-bold uppercase tracking-widest group-hover:text-white/70 transition-colors">Supply chain & procurement</p>
                                        </div>
                                    </div>
                                    <div class="w-10 h-10 flex items-center justify-center text-brand-slate group-hover:text-brand-red transition-colors">
                                        <i class="ph-bold ph-arrow-right text-xl transition-transform group-hover:translate-x-1"></i>
                                    </div>
                                </a>

                                <!-- Team Portal -->
                                <a href="httphttps://one.zoho.in/zohoone/finedots/home" class="portal-card flex items-center justify-between p-5 bg-white/5 backdrop-blur-md border border-white/10 rounded-[1.5rem] group reveal-up block" style="animation-delay: 0.2s;">
                                    <div class="flex items-center gap-5">
                                        <div class="portal-icon w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-white">
                                            <i class="ph-duotone ph-users-three text-3xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-black text-white group-hover:text-brand-red transition-colors mb-1 font-heading">Team Portal</h3>
                                            <p class="text-brand-slate text-[9px] sm:text-[10px] font-bold uppercase tracking-widest group-hover:text-white/70 transition-colors">Internal systems & ERP</p>
                                        </div>
                                    </div>
                                    <div class="w-10 h-10 flex items-center justify-center text-brand-slate group-hover:text-brand-red transition-colors">
                                        <i class="ph-bold ph-arrow-right text-xl transition-transform group-hover:translate-x-1"></i>
                                    </div>
                                </a>

                            </div>

                            <!-- Help Note -->
                            <div class="mt-10 pt-8 border-t border-white/10 text-center reveal-up" style="animation-delay: 0.3s;">
                                <p class="text-sm text-brand-slate font-medium">
                                    Unauthorized access is strictly prohibited. <br class="sm:hidden">
                                    Need access? <a href="/contact" class="text-white font-bold hover:text-brand-red transition-colors border-b border-white/30 hover:border-brand-red pb-0.5 ml-1">Contact your Administrator</a>
                                </p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= BOTTOM CTA SECTION ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)] mt-auto">
            <!-- Strong Red glowing center -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse z-0"></div>
            
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <!-- Abstract Grid Pattern -->
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <!-- Infinite Text Marquee Background -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>SECURE YOUR ACCESS</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>SECURE YOUR ACCESS</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-shield-check text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black text-white mb-4 tracking-tighter leading-[1.1] uppercase font-heading">
                    Secure your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Access.</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    Need an account or having trouble logging in? Our dedicated support team is available 24/7 to assist with your portal access.
                </p>
                
                <a href="/contact" class="bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Contact Support <i class="ph-bold ph-arrow-right text-lg"></i>
                </a>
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
            
            // Fix heading reveal
            fdReveal('.reveal-heading h1, .reveal-heading h2, .reveal-heading h3', function (elem) { return elem.parentElement; }, { transform: "translateY(100%)" }, { transform: "translateY(0%)", duration: 0.8, ease: "power3.out" }, 0.90);
        }

        // 2. Initial Setup
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);
            initTextReveal();
            if (window.matchMedia('(min-width: 768px)').matches) {
                initParticles();
            }
            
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

        // 4. HTML5 Canvas Particle System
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

