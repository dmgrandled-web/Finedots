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
    <meta name="description" content="Download FineDots LED video wall brochures, technical manuals, high-resolution product images, and video showcases.">
    <title>Resource Center & Downloads | FineDots Visual Technology</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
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

        /* ---------------- Navigation Glassmorphism & Dropdowns ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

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

        /* Initial Hide & Hardware Acceleration for GSAP Reveal */
        .reveal-up { opacity: 0; transform: translateY(30px); will-change: transform, opacity; }

        /* ---------------- Premium Segmented Control Tabs ---------------- */
        .tab-btn {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .tab-btn.active {
            background-color: #111111;
            color: #ffffff;
            box-shadow: 0 10px 20px -5px rgba(17, 17, 17, 0.3);
        }
        
        .tab-content {
            display: none;
            animation: slideFadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .tab-content.active {
            display: block;
        }
        
        @keyframes slideFadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- Download Card Effects ---------------- */
        .dl-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .dl-card:hover {
            transform: translateY(-8px);
            border-color: rgba(190, 5, 9, 0.4);
            box-shadow: 0 20px 40px -10px rgba(190, 5, 9, 0.15);
        }
        
        .dl-icon-container { transition: all 0.3s ease; }
        .dl-card:hover .dl-icon-container { 
            background-color: #be0509; 
            color: white; 
            border-color: #be0509; 
            transform: scale(1.1);
        }
        .dl-card:hover .dl-icon-container i {
            animation: bounce-dl 1s infinite;
        }

        @keyframes bounce-dl {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(3px); }
        }

        /* ---------------- Floating Elements ---------------- */
        @keyframes float-doc-1 {
            0% { transform: translateY(0px) rotate(-8deg); }
            50% { transform: translateY(-20px) rotate(-5deg); }
            100% { transform: translateY(0px) rotate(-8deg); }
        }
        @keyframes float-doc-2 {
            0% { transform: translateY(0px) rotate(12deg); }
            50% { transform: translateY(-15px) rotate(15deg); }
            100% { transform: translateY(0px) rotate(12deg); }
        }
        .animate-float-1 { animation: float-doc-1 8s ease-in-out infinite; }
        .animate-float-2 { animation: float-doc-2 9s ease-in-out infinite 1s; }

    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative bg-brand-surface">

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- MAIN CONTENT WRAPPER -->
    <main id="main-wrapper">
        <!-- ================= 1. SUPERB DIGITAL VAULT HERO SECTION ================= -->
        <section class="relative pt-40 pb-20 md:pt-48 md:pb-32 bg-[#050505] overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem]">
            
            <!-- Animated Background Grid -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none opacity-20 mask-radial">
                <div class="parallax w-[120%] h-[120%] -top-[10%] -left-[10%] absolute bg-tech-grid animate-grid-pan" data-speed="0.3"></div>
            </div>
            
            <!-- Animated Glowing Orbs (Blobs) -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div class="absolute top-[-20%] right-[-10%] w-[400px] h-[400px] md:w-[600px] md:h-[600px] bg-brand-red/20 rounded-full mix-blend-screen filter blur-[100px] md:blur-[150px] animate-blob"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-[300px] h-[300px] md:w-[500px] md:h-[500px] bg-brand-slate/20 rounded-full mix-blend-screen filter blur-[100px] md:blur-[120px] animate-blob animation-delay-2000"></div>
                <div class="absolute top-[30%] left-[30%] w-[300px] h-[300px] bg-white/5 rounded-full mix-blend-screen filter blur-[80px] animate-blob animation-delay-4000"></div>
            </div>

            <!-- Light Trails / Data Streams -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none hidden md:block opacity-40">
                <div class="absolute left-[25%] top-0 w-[1px] h-[150px] bg-gradient-to-b from-transparent via-brand-red to-transparent animate-trail"></div>
                <div class="absolute left-[60%] top-0 w-[2px] h-[200px] bg-gradient-to-b from-transparent via-white to-transparent animate-trail" style="animation-duration: 6s; animation-delay: 2s;"></div>
                <div class="absolute left-[85%] top-0 w-[1px] h-[100px] bg-gradient-to-b from-transparent via-brand-red to-transparent animate-trail" style="animation-duration: 4s; animation-delay: 1s;"></div>
            </div>

            <!-- Floating Document Glass Panels (Desktop Only) -->
            <div class="absolute top-40 left-[10%] w-48 h-64 bg-white/5 backdrop-blur-xl border border-white/10 rounded-[1.5rem] animate-float-1 hidden lg:flex flex-col items-center justify-center shadow-[0_30px_60px_rgba(0,0,0,0.5)] z-10">
                <i class="ph-duotone ph-file-pdf text-6xl text-brand-red mb-4"></i>
                <div class="h-2 w-20 bg-white/20 rounded-full"></div>
                <div class="h-2 w-12 bg-brand-red/50 rounded-full mt-2"></div>
            </div>

            <div class="absolute bottom-20 right-[15%] w-56 h-40 bg-brand-red/5 backdrop-blur-xl border border-brand-red/20 rounded-[1.5rem] animate-float-2 hidden lg:flex flex-col items-center justify-center shadow-[0_30px_60px_rgba(190,5,9,0.15)] z-10">
                <i class="ph-duotone ph-image text-5xl text-white mb-3"></i>
                <div class="h-1.5 w-24 bg-white/30 rounded-full"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-20 text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-2 px-5 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md hero-reveal opacity-0 translate-y-8 will-change-transform">
                    <i class="ph-fill ph-cloud-arrow-down text-brand-red text-lg"></i>
                    <span class="text-white font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">FineDots Central Repository</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl lg:text-[7rem] font-black font-heading text-white tracking-tighter leading-[0.95] mb-8 hero-reveal opacity-0 translate-y-8 will-change-transform">
                    Digital<br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Resource</span>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-[#ff4d4d] to-white">Hub.</span>
                </h1>
                
                <p class="text-base md:text-xl text-brand-light font-medium max-w-2xl mx-auto leading-relaxed mb-12 hero-reveal opacity-0 translate-y-8 will-change-transform">
                    Access our complete library of technical specifications, high-resolution assets, software documentation, and system blueprints.
                </p>

                <div class="hero-reveal opacity-0 translate-y-8 will-change-transform">
                    <a href="#downloads-content" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red hover:shadow-glow transition-all duration-300 animate-bounce mt-4">
                        <i class="ph-bold ph-arrow-down text-xl"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= 2. TABS & CONTENT SECTION ================= -->
        <section id="downloads-content" class="py-20 md:py-32 bg-brand-surface relative border-b border-brand-light/30">
            <div class="max-w-[1400px] mx-auto px-6 lg:px-8">
                
                <!-- Premium Segmented Tab Navigation -->
                <div class="flex justify-center mb-16 md:mb-24 reveal-up">
                    <div class="inline-flex flex-col sm:flex-row p-2 bg-white border border-brand-light/40 rounded-3xl sm:rounded-full shadow-sm">
                        <button class="tab-btn active px-8 py-3.5 rounded-2xl sm:rounded-full font-bold text-xs md:text-sm uppercase tracking-widest text-brand-slate hover:text-brand-dark transition-all whitespace-nowrap" data-target="tab-brochures">
                            <i class="ph-bold ph-files mr-2 inline-block -mt-0.5 align-middle"></i> Brochures & Specs
                        </button>
                        <button class="tab-btn px-8 py-3.5 rounded-2xl sm:rounded-full font-bold text-xs md:text-sm uppercase tracking-widest text-brand-slate hover:text-brand-dark transition-all whitespace-nowrap mt-2 sm:mt-0 sm:ml-2" data-target="tab-media">
                            <i class="ph-bold ph-image mr-2 inline-block -mt-0.5 align-middle"></i> Media Assets
                        </button>
                        <button class="tab-btn px-8 py-3.5 rounded-2xl sm:rounded-full font-bold text-xs md:text-sm uppercase tracking-widest text-brand-slate hover:text-brand-dark transition-all whitespace-nowrap mt-2 sm:mt-0 sm:ml-2" data-target="tab-manuals">
                            <i class="ph-bold ph-sliders-horizontal mr-2 inline-block -mt-0.5 align-middle"></i> Manuals & Software
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Brochures (Grid) -->
                <div id="tab-brochures" class="tab-content active">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8"><?php if (($fdcList = fdc_list('download', 'brochures-specs', 3)) !== null): ?>

<?php foreach ($fdcList as $fdcI => $fdcD): $d = $fdcD['data']; ?>

                        <a href="<?= fdc_e(fdc_download_href($d)) ?>"<?= fdc_download_attrs($d) ?> class="dl-card group block bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between h-full shadow-sm reveal-up">
                            <div>
                                <div class="flex justify-between items-start mb-8">
                                    <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-red shadow-sm group-hover:bg-brand-red/5 transition-colors">
                                        <i class="ph-duotone <?= ($d['file_type'] ?? '') === 'PDF' ? 'ph-file-pdf' : 'ph-file-text' ?> text-3xl"></i>
                                    </div>
                                    <span class="bg-brand-surface border border-brand-light/30 px-3 py-1.5 rounded-full text-[10px] font-black text-brand-dark uppercase tracking-widest"><?= fdc_e($d['file_type'] ?? '') ?></span>
                                </div>
                                <h3 class="text-2xl font-black font-heading text-brand-dark mb-4 leading-snug group-hover:text-brand-red transition-colors"><?= fdc_e($d['title'] ?? '') ?></h3>
<?php if (trim((string) ($d['description'] ?? '')) !== ''): ?>

                                <p class="text-brand-slate text-sm font-medium leading-relaxed"><?= fdc_e($d['description']) ?></p>
<?php endif; ?>

                            </div>
                            <div class="flex items-center justify-between pt-6 border-t border-brand-light/30 mt-auto">
                                <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple"></i>
                                </div>
<?php if (($d['file_size'] ?? '') !== ''): ?>

                                <span class="text-brand-slate text-[10px] font-bold uppercase tracking-widest"><?= fdc_e($d['file_size']) ?></span>
<?php endif; ?>

                            </div>
                        </a>
<?php endforeach; ?>

<?php else: ?>

                        
                        <!-- Card 1 -->
                        <a href="blogs/p2-5-indoor-video-wall.pdf" class="dl-card group block bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between h-full shadow-sm reveal-up">
                            <div>
                                <div class="flex justify-between items-start mb-8">
                                    <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-red shadow-sm group-hover:bg-brand-red/5 transition-colors">
                                        <i class="ph-duotone ph-file-pdf text-3xl"></i>
                                    </div>
                                    <span class="bg-brand-surface border border-brand-light/30 px-3 py-1.5 rounded-full text-[10px] font-black text-brand-dark uppercase tracking-widest">PDF</span>
                                </div>
                                <h3 class="text-2xl font-black font-heading text-brand-dark mb-4 leading-snug group-hover:text-brand-red transition-colors">Indoor Video Walls</h3>
                            </div>
                            <div class="flex items-center justify-between pt-6 border-t border-brand-light/30 mt-auto">
                                <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple"></i>
                                </div>
                            </div>
                        </a>

                        <!-- Card 2 -->
                        <a href="blogs/outdoor-video-wall.pdf" class="dl-card group block bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between h-full shadow-sm reveal-up" style="transition-delay: 0.1s;">
                            <div>
                                <div class="flex justify-between items-start mb-8">
                                    <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-red shadow-sm group-hover:bg-brand-red/5 transition-colors">
                                        <i class="ph-duotone ph-file-text text-3xl"></i>
                                    </div>
                                    <span class="bg-brand-surface border border-brand-light/30 px-3 py-1.5 rounded-full text-[10px] font-black text-brand-dark uppercase tracking-widest">PDF</span>
                                </div>
                                <h3 class="text-2xl font-black font-heading text-brand-dark mb-4 leading-snug group-hover:text-brand-red transition-colors">Outdoor LED Series Catalog</h3>
                            </div>
                            <div class="flex items-center justify-between pt-6 border-t border-brand-light/30 mt-auto">
                                <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple"></i>
                                </div>
                            </div>
                        </a>

                        
                        <!-- Card 5 -->
                        <a href="blogs/advertising-vehicle-led-screen.pdf" class="dl-card group block bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between h-full shadow-sm reveal-up" style="transition-delay: 0.1s;">
                            <div>
                                <div class="flex justify-between items-start mb-8">
                                    <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-red shadow-sm group-hover:bg-brand-red/5 transition-colors">
                                        <i class="ph-duotone ph-car-profile text-3xl"></i>
                                    </div>
                                    <span class="bg-brand-surface border border-brand-light/30 px-3 py-1.5 rounded-full text-[10px] font-black text-brand-dark uppercase tracking-widest">PDF</span>
                                </div>
                                <h3 class="text-2xl font-black font-heading text-brand-dark mb-4 leading-snug group-hover:text-brand-red transition-colors">Vehicle Advertising LEDs</h3>
                            </div>
                            <div class="flex items-center justify-between pt-6 border-t border-brand-light/30 mt-auto">
                                <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple"></i>
                                </div>
                            </div>
                        </a>


<?php endif; ?>                    </div>
                </div>

                <!-- TAB 2: Media Assets (Images & Videos) -->
                <div id="tab-media" class="tab-content">
                    
                    <!-- Images Section -->
                    <div class="mb-20">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-12 h-12 rounded-full bg-brand-red/10 flex items-center justify-center text-brand-red">
                                <i class="ph-fill ph-image text-2xl"></i>
                            </div>
                            <h3 class="text-3xl font-black font-heading text-brand-dark tracking-tight">High-Resolution Images</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"><?php if (($fdcList = fdc_list('download', 'media-assets', 3)) !== null): ?>

<?php foreach ($fdcList as $fdcD): $d = $fdcD['data']; ?>

                            <a href="<?= fdc_e(fdc_download_href($d)) ?>"<?= fdc_download_attrs($d) ?> class="group relative rounded-[2rem] overflow-hidden aspect-[4/3] shadow-md border border-brand-light/20 block">
                                <img loading="lazy" decoding="async" src="<?= fdc_e(fdc_media_url(($d['thumbnail'] ?? '') !== '' ? $d['thumbnail'] : ($d['file_path'] ?? ''))) ?>" alt="<?= fdc_e($d['title'] ?? '') ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 mix-blend-luminosity group-hover:mix-blend-normal">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/90 via-brand-dark/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                                    <div class="flex justify-between items-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 border-t border-white/20 pt-4">
                                        <div class="bg-white text-brand-red w-10 h-10 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                                            <i class="ph-bold ph-download-simple text-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
<?php endforeach; ?>

<?php else: ?>

                            <!-- Image 1 -->
                            <a href="assets/images/Logos/LED Video Walls (4).webp" download="P2-5-Indoor-Cabinet-Detail.webp" class="group relative rounded-[2rem] overflow-hidden aspect-[4/3] shadow-md border border-brand-light/20 block">
                                <img src="assets/images/Logos/LED Video Walls (4).webp" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 mix-blend-luminosity group-hover:mix-blend-normal">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/90 via-brand-dark/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                                    <div class="flex justify-between items-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 border-t border-white/20 pt-4">
                                        <div class="bg-white text-brand-red w-10 h-10 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                                            <i class="ph-bold ph-download-simple text-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <!-- Image 2 -->
                            <a href="assets/images/Logos/LED Video Walls (2).webp" download="Outdoor-Billboard-Installation.webp" class="group relative rounded-[2rem] overflow-hidden aspect-[4/3] shadow-md border border-brand-light/20 block">
                                <img src="assets/images/Logos/LED Video Walls (2).webp" alt="Outdoor Billboard Installation" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 mix-blend-luminosity group-hover:mix-blend-normal">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/90 via-brand-dark/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                                    <div class="flex justify-between items-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 border-t border-white/20 pt-4">
                                        <div class="bg-white text-brand-red w-10 h-10 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                                            <i class="ph-bold ph-download-simple text-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <!-- Image 3 -->
                            <a href="assets/images/Logos/LED Video Walls (3).webp" download="Control-Room-Command-Center.webp" class="group relative rounded-[2rem] overflow-hidden aspect-[4/3] shadow-md border border-brand-light/20 block">
                                <img loading="lazy" decoding="async" src="assets/images/Logos/LED Video Walls (3).webp" alt="Control Room Command Center" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 mix-blend-luminosity group-hover:mix-blend-normal">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/90 via-brand-dark/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                                    <div class="flex justify-between items-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 border-t border-white/20 pt-4">
                                        <div class="bg-white text-brand-red w-10 h-10 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                                            <i class="ph-bold ph-download-simple text-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
<?php endif; ?>                        </div>
                    </div>
                </div> <!-- [FIX]: ADDED MISSING CLOSING DIV FOR TAB-MEDIA HERE -->

                 <!-- TAB 3: Manuals & Software (List View) -->
                <div id="tab-manuals" class="tab-content">
                    <div class="max-w-4xl mx-auto"><?php if (($fdcList = fdc_list('download', 'manuals-software', 2)) !== null): ?>

<?php foreach ($fdcList as $fdcD): $d = $fdcD['data']; ?>

                        <a href="<?= fdc_e(fdc_download_href($d)) ?>"<?= fdc_download_attrs($d) ?> class="dl-card group flex flex-col sm:flex-row sm:items-center justify-between p-6 md:p-8 bg-white border border-brand-light/40 rounded-[2rem] mb-4 shadow-sm relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-brand-light/30 group-hover:bg-brand-red transition-colors"></div>
                            <div class="flex items-start sm:items-center gap-5 sm:gap-6 mb-4 sm:mb-0 ml-2">
                                <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-dark shadow-sm flex-shrink-0 group-hover:text-brand-red transition-colors">
                                    <i class="ph-duotone <?= ($d['file_type'] ?? '') === 'Link' ? 'ph-cloud-arrow-up' : 'ph-sliders-horizontal' ?> text-3xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-brand-dark mb-2 group-hover:text-brand-red transition-colors"><?= fdc_e($d['title'] ?? '') ?></h3>
<?php if (trim((string) ($d['description'] ?? '')) !== '' || ($d['version'] ?? '') !== ''): ?>

                                    <p class="text-brand-slate text-sm font-medium leading-relaxed"><?= fdc_e(trim(($d['version'] ?? '') !== '' ? 'Version ' . $d['version'] . ' · ' . ($d['description'] ?? '') : ($d['description'] ?? ''), ' ·')) ?></p>
<?php endif; ?>

                                </div>
                            </div>
                            <div class="flex items-center gap-8 sm:ml-6 pt-6 sm:pt-0 border-t border-brand-light/30 sm:border-0 w-full sm:w-auto justify-between sm:justify-end flex-shrink-0">
                                <div class="text-right"><?= fdc_e($d['file_size'] ?? '') ?></div>
                                <div class="dl-icon-container w-12 h-12 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple text-lg"></i>
                                </div>
                            </div>
                        </a>
<?php endforeach; ?><?php else: ?>

                    
                        <!-- Manual 1 -->
                        <a href="https://www.hdwell.com/Download/index_100000010795715.html#download" class="dl-card group flex flex-col sm:flex-row sm:items-center justify-between p-6 md:p-8 bg-white border border-brand-light/40 rounded-[2rem] mb-4 shadow-sm relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-brand-light/30 group-hover:bg-brand-red transition-colors"></div>
                            
                            <div class="flex items-start sm:items-center gap-5 sm:gap-6 mb-4 sm:mb-0 ml-2">
                                <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-dark shadow-sm flex-shrink-0 group-hover:text-brand-red transition-colors">
                                    <i class="ph-duotone ph-sliders-horizontal text-3xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-brand-dark mb-2 group-hover:text-brand-red transition-colors">Huidu Software downloads</h3>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-8 sm:ml-6 pt-6 sm:pt-0 border-t border-brand-light/30 sm:border-0 w-full sm:w-auto justify-between sm:justify-end flex-shrink-0">
                                <div class="text-right">
                                </div>
                                <div class="dl-icon-container w-12 h-12 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple text-lg"></i>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Manual 2 -->
                        <a href="https://led-cloud.com/#/Account/Login" class="dl-card group flex flex-col sm:flex-row sm:items-center justify-between p-6 md:p-8 bg-white border border-brand-light/40 rounded-[2rem] mb-4 shadow-sm relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-brand-light/30 group-hover:bg-brand-red transition-colors"></div>
                            
                            <div class="flex items-start sm:items-center gap-5 sm:gap-6 mb-4 sm:mb-0 ml-2">
                                <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-dark shadow-sm flex-shrink-0 group-hover:text-brand-red transition-colors">
                                    <i class="ph-duotone ph-cloud-arrow-up text-3xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-brand-dark mb-2 group-hover:text-brand-red transition-colors">LED Cloud 
                                    
                                    </h3>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-8 sm:ml-6 pt-6 sm:pt-0 border-t border-brand-light/30 sm:border-0 w-full sm:w-auto justify-between sm:justify-end flex-shrink-0">
                                <div class="text-right">
                                </div>
                                <div class="dl-icon-container w-12 h-12 rounded-full border border-brand-light flex items-center justify-center text-brand-dark bg-brand-surface">
                                    <i class="ph-bold ph-download-simple text-lg"></i>
                                </div>
                            </div>
                        </a>
<?php endif; ?>

                    </div>
                </div>

            </div>
        </section>

        <!-- ================= 3. MISSING A FILE CTA ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <!-- Strong Red glowing center -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse z-0"></div>

            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <!-- Abstract Grid Pattern -->
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                
                <!-- Infinite Text Marquee Background -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>FIND YOUR DOCUMENT</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>FIND YOUR DOCUMENT</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-lifebuoy text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black font-heading text-white mb-4 tracking-tighter leading-[1.1] uppercase">
                    Missing a <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Document?</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    If you need specific CAD drawings, specialized software versions, or certification documents, our support team is ready to assist.
                </p>

                <a href="/contact" class="bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Request Document <i class="ph-bold ph-arrow-right text-lg"></i>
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

            // 3. Parallax Hero Effect (Hardware Accelerated)
            window.addEventListener('scroll', () => {
                requestAnimationFrame(() => {
                    const scrolled = window.scrollY;
                    document.querySelectorAll('.parallax').forEach(el => {
                        const speed = el.getAttribute('data-speed');
                        if (speed) {
                            el.style.transform = `translate3d(0, ${scrolled * speed}px, 0)`;
                        }
                    });
                });
            });

            // 4. GSAP Reveal Animations
            
            // Hero section smooth load-in (No ScrollTrigger to prevent lag on load)
            gsap.to('.hero-reveal', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                stagger: 0.15,
                ease: "power3.out",
                delay: 0.1,
                clearProps: "will-change"
            });

            // Scroll-triggered elements for the rest of the page
            gsap.utils.toArray('.reveal-up').forEach(elem => {
                gsap.fromTo(elem, 
                    { opacity: 0, y: 30 }, 
                    { 
                        scrollTrigger: { 
                            trigger: elem, 
                            start: "top 90%" 
                        }, 
                        opacity: 1, 
                        y: 0, 
                        duration: 0.8, 
                        ease: "power3.out",
                        clearProps: "will-change"
                    }
                );
            });

            // 5. Tabs Logic
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach(b => {
                        b.classList.remove('active', 'bg-brand-dark', 'text-white');
                        b.classList.add('text-brand-slate');
                    });
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    btn.classList.add('active', 'bg-brand-dark', 'text-white');
                    btn.classList.remove('text-brand-slate');
                    
                    const targetId = btn.getAttribute('data-target');
                    document.getElementById(targetId).classList.add('active');
                    
                    // Refresh ScrollTrigger so reveals work correctly after height change
                    setTimeout(() => ScrollTrigger.refresh(), 100);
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