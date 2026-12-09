<?php
// --- Solutions / Case Studies Data Array ---
$solutionsData = [
    ["title" => "Outdoor Video Wall For School", "cat" => "Education", "icon" => "student", "slug" => "outdoor-school", "desc" => "Engage students and faculty with high-brightness outdoor communication displays."],
    ["title" => "Indoor Video Wall For School And College", "cat" => "Education", "icon" => "books", "slug" => "indoor-school-college", "desc" => "Modernize campus auditoriums and halls with crystal-clear indoor panels."],
    ["title" => "Indoor Video Wall For Malls", "cat" => "Retail", "icon" => "storefront", "slug" => "indoor-malls", "desc" => "Captivate shoppers with ultra-high resolution retail advertising displays."],
    ["title" => "LED Video Wall For Jewellery Showroom", "cat" => "Retail", "icon" => "diamond", "slug" => "jewellery-showroom", "desc" => "Highlight intricate details with high-contrast, premium indoor screens."],
    ["title" => "L shape LED Video Display", "cat" => "Specialty", "icon" => "corners-out", "slug" => "Highways & Traffic-display", "desc" => "Transform corner architecture into a seamless 3D-ready visual canvas."],
    ["title" => "Outdoor DOOR Advertising Screens", "cat" => "Advertising", "icon" => "door", "slug" => "outdoor-door-advertising", "desc" => "High-impact, weatherproof advertising at critical entry points."],
    ["title" => "LED Video Wall for Saloon", "cat" => "Retail", "icon" => "scissors", "slug" => "saloon-display", "desc" => "Create an immersive, high-end ambiance for luxury grooming spaces."],
    ["title" => "Cloud based LED Advertising Display", "cat" => "Advertising", "icon" => "cloud-arrow-up", "slug" => "cloud-advertising", "desc" => "Smart, remotely managed networks for synchronized advertising campaigns."],
    ["title" => "Digital Bus Route Board", "cat" => "Transit", "icon" => "bus", "slug" => "bus-route-board", "desc" => "Clear, dynamic, and reliable wayfinding for modern public transportation."],
    ["title" => "Indoor Video Wall Theatre Lobby", "cat" => "Entertainment", "icon" => "film-strip", "slug" => "theatre-lobby", "desc" => "Build excitement with cinematic digital posters and trailer showcases."],
    ["title" => "LED Video Wall for Mobile Showroom", "cat" => "Retail", "icon" => "device-mobile", "slug" => "mobile-showroom", "desc" => "Dynamic product showcases that match the fast pace of tech retail."],
    ["title" => "LED Video Wall for Temple", "cat" => "Worship", "icon" => "hands-praying", "slug" => "temple-display", "desc" => "Enhance spiritual experiences with clear, respectful visual communication."],
    ["title" => "Outdoor & Indoor Video Wall for Textile Shop", "cat" => "Retail", "icon" => "t-shirt", "slug" => "textile-shop", "desc" => "Showcase fabrics and fashion with vibrant, true-to-life color reproduction."],
    ["title" => "Indoor Video Wall for Church", "cat" => "Worship", "icon" => "church", "slug" => "church-display", "desc" => "Engage congregations with easily readable lyrics and live sermon feeds."],
    ["title" => "3D LED Video Wall", "cat" => "Specialty", "icon" => "cube", "slug" => "3d-video-wall", "desc" => "Mind-bending naked-eye 3D installations that become local landmarks."],
    ["title" => "Indoor Video Wall for School Auditorium", "cat" => "Education", "icon" => "microphone-stage", "slug" => "school-auditorium", "desc" => "Broadcast-quality backdrops for presentations, plays, and assemblies."],
    ["title" => "LED Video Wall for Restaurant", "cat" => "Hospitality", "icon" => "fork-knife", "slug" => "restaurant-display", "desc" => "Dynamic digital menus and atmospheric visuals to elevate dining."],
    ["title" => "Outdoor and Indoor Video Wall Hospital", "cat" => "Healthcare", "icon" => "hospital", "slug" => "hospital-display", "desc" => "Critical wayfinding and soothing digital art for healthcare environments."],
];

// Extract unique categories for the filter
$categories = array_unique(array_column($solutionsData, 'cat'));
sort($categories);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <title>Solutions & Case Studies | FineDots Visual Technology</title>
    <meta name="description" content="Explore FineDots' real-world LED installations across retail, education, healthcare, and public transit.">
    
    <!-- Tailwind CSS -->

    
    <!-- Phosphor Icons -->


    <!-- Tailwind Configuration -->
    

    <!-- Custom Fonts & Premium CSS Effects -->
    <style>
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Thin.ttf') format('truetype'); font-weight: 300; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Regular.ttf') format('truetype'); font-weight: 400; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Semibold.ttf') format('truetype'); font-weight: 600; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Bold.ttf') format('truetype'); font-weight: 700; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Extrabold.ttf') format('truetype'); font-weight: 800; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Black.ttf') format('truetype'); font-weight: 900; font-display: swap; }

        body {
            background-color: #ffffff;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        .text-gradient-brand {
            background: linear-gradient(135deg, #111111 0%, #7b7a84 45%, #be0509 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #fafafa; }
        ::-webkit-scrollbar-thumb { background: #c2c2c2; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }

        /* Solutions specific styling */
        .filter-btn.active {
            background-color: #111111;
            color: #ffffff;
            border-color: #111111;
        }
        
        /* Premium Card Effects */
        .portfolio-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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

        /* New Hero Architectural Effects */
        .led-grid-bg {
            background-size: 40px 40px;
            background-image:
              linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
              linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            mask-image: radial-gradient(ellipse at center, black 10%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 10%, transparent 80%);
        }
        .perspective-1000 { perspective: 1000px; }
        .panel-float-1 { animation: float-panel 6s ease-in-out infinite; }
        .panel-float-2 { animation: float-panel 8s ease-in-out infinite 1s; }
        .panel-float-3 { animation: float-panel 7s ease-in-out infinite 2s; }
        
        @keyframes float-panel {
            0% { transform: translateY(0) rotateX(15deg) rotateY(-20deg); }
            50% { transform: translateY(-20px) rotateX(20deg) rotateY(-15deg); }
            100% { transform: translateY(0) rotateX(15deg) rotateY(-20deg); }
        }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white">

    <!-- ================= HEADER & NAVIGATION (White Navbar) ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6 bg-white border-b border-brand-light/20" aria-label="Main Navigation">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                
                <!-- Logo & Brand Name (Visible on all screens) -->
                <a href="index.php" class="flex items-center gap-2 sm:gap-3 z-50" aria-label="FineDots Home">
                    <img 
                        src="assets/images/Logos/FineDots Logo.png" 
                        alt="FineDots Logo" 
                        class="h-8 sm:h-10 lg:h-12 w-auto transition-transform duration-500 hover:scale-105"
                        onerror="this.style.display='none'"
                    >
                    <span class="text-xl sm:text-2xl lg:text-3xl font-black tracking-tight">
                        <span class="text-gradient-brand">FineDots</span>
                    </span>
                </a>

                <!-- Desktop Links -->
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="index.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Home Page">Home</a>
                    <a href="index.php#about" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="About Us">About Us</a>

                    <div class="relative group py-2">
                        <a href="products.php" class="flex items-center gap-1 text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" aria-haspopup="true" aria-expanded="false">
                            Products <i class="ph ph-caret-down text-sm transition-transform duration-300 group-hover:-rotate-180"></i>
                        </a>
                        <div class="absolute top-full left-[-20px] mt-4 w-72 bg-white border border-brand-light/30 shadow-premium opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-4 group-hover:translate-y-0">
                            <div class="p-2">
                                <a href="products.php#outdoor" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Outdoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P3, P4, P5, P6 Series</p>
                                </a>
                                <a href="products.php#indoor" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Indoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P2.5, P2, P1.8 Series</p>
                                </a>
                                <a href="products.php#3d" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">3D & Special Displays</p>
                                    <p class="text-brand-slate text-xs mt-1">Immersive Experiences</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Active state indicator on "Solutions" -->
                    <a href="solutions.php" class="text-brand-dark font-black text-sm tracking-widest uppercase transition-colors duration-300 border-b-2 border-brand-red pb-1" title="View Case Studies">Solutions</a>
                    
                    <a href="index.php#downloads" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Download Brochures">Downloads</a>
                </div>

                <div class="hidden lg:flex items-center space-x-6">
                    <a href="index.php#join" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-dark transition-colors duration-300">Join Us</a>
                    <a href="index.php#signin" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300">Sign In</a>
                    <a href="index.php#contact" class="bg-brand-dark text-white px-8 py-3.5 rounded-none font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow">
                        Get Quote
                    </a>
                </div>

                <!-- Mobile Hamburger Toggle -->
                <button id="mobile-menu-btn" class="lg:hidden text-brand-dark hover:text-brand-red transition-colors z-50 relative" aria-label="Toggle Mobile Menu">
                    <i class="ph ph-list text-3xl" id="menu-icon"></i>
                </button>
            </div>
        </nav>

        <!-- Mobile Full-Screen Menu Overlay -->
        <div id="mobile-menu" class="fixed inset-0 bg-white/95 backdrop-blur-md z-[55] flex flex-col pt-28 px-8 opacity-0 pointer-events-none transition-all duration-400 ease-in-out transform translate-y-4 overflow-y-auto pb-10">
            <div class="flex flex-col space-y-4">
                <a href="index.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Home</a>
                <a href="index.php#about" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">About Us</a>
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                
                <div class="w-full">
                    <div class="flex justify-between items-center w-full">
                        <a href="products.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Products</a>
                        <button id="mobile-products-btn" class="p-2 text-brand-dark hover:text-brand-red transition-colors focus:outline-none" aria-label="Toggle Products Submenu">
                            <i class="ph ph-caret-down text-xl transition-transform duration-300" id="mobile-products-icon"></i>
                        </button>
                    </div>
                    <div id="mobile-products-submenu" class="hidden flex-col pl-4 mt-4 space-y-4 border-l-2 border-brand-red">
                        <a href="products.php#outdoor" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Outdoor Video Walls</a>
                        <a href="products.php#indoor" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Indoor Video Walls</a>
                        <a href="products.php#3d" class="text-lg font-bold text-brand-slate hover:text-brand-dark">3D & Commercial</a>
                        <a href="products.php#vehicle" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Vehicle Advertising</a>
                        <a href="products.php#industrial" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Industrial Displays</a>
                    </div>
                </div>
                
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                <!-- Mobile Active State for Solutions -->
                <a href="solutions.php" class="text-2xl font-extrabold text-brand-red transition-colors">Solutions</a>
                
                <a href="index.php#downloads" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Downloads</a>
                <a href="index.php#join" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Join Us</a>
                <a href="index.php#signin" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="index.php#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- --- ARCHITECTURAL 3D HERO SECTION --- -->
        <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 bg-[#080808] overflow-hidden">
            <!-- LED Grid Background -->
            <div class="absolute inset-0 led-grid-bg z-0"></div>

            <!-- Glowing Abstract Orbs -->
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-brand-red/20 rounded-full blur-[100px] z-0 pointer-events-none"></div>
            <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-white/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    
                    <!-- Text Content -->
                    <div class="max-w-2xl relative z-20">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-brand-red animate-pulse"></span>
                            <span class="text-white font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">The FineDots Gallery</span>
                        </div>
                        
                        <h1 class="text-5xl md:text-7xl lg:text-[5.5rem] font-black text-white tracking-tighter leading-[0.95] mb-8">
                            Spaces<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-[#ff4d4d] to-white">Reimagined.</span>
                        </h1>
                        
                        <p class="text-lg md:text-xl text-brand-light font-medium max-w-2xl leading-relaxed mb-10 border-l-2 border-brand-red pl-5 md:pl-6">
                            Step into our portfolio of real-world impact. From massive outdoor digital billboards to ultra-fine indoor commercial displays, see how we transform environments.
                        </p>

                        <div class="flex items-center gap-6">
                            <a href="#solutions-grid" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red hover:shadow-glow transition-all duration-300 cursor-pointer group">
                                <i class="ph ph-arrow-down text-xl group-hover:translate-y-1 transition-transform"></i>
                            </a>
                            <span class="text-white text-xs md:text-sm font-bold uppercase tracking-widest">Explore Implementations</span>
                        </div>
                    </div>

                    <!-- Abstract 3D Panel Visualization (Hidden on Mobile for cleaner view) -->
                    <div class="relative h-[400px] md:h-[500px] hidden lg:block perspective-1000 z-10 w-full">
                        <!-- Panel 1 (Back) -->
                        <div class="absolute top-10 right-20 w-[300px] h-[400px] bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl panel-float-2 shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-slate/20 to-transparent"></div>
                            <div class="absolute bottom-4 right-4"><i class="ph-fill ph-circuitry text-white/20 text-4xl"></i></div>
                        </div>
                        
                        <!-- Panel 2 (Middle - Red Tint) -->
                        <div class="absolute top-20 right-40 w-[320px] h-[350px] bg-brand-red/10 backdrop-blur-md border border-brand-red/30 rounded-2xl panel-float-3 shadow-[0_0_60px_rgba(190,5,9,0.2)] overflow-hidden flex items-center justify-center">
                            <i class="ph-duotone ph-diamonds-four text-8xl text-brand-red/30"></i>
                        </div>
                        
                        <!-- Panel 3 (Front - Image/Main) -->
                        <div class="absolute top-32 right-10 w-[360px] h-[240px] bg-[#111] backdrop-blur-2xl border border-white/20 rounded-2xl panel-float-1 shadow-[0_30px_60px_rgba(0,0,0,0.8)] overflow-hidden group">
                            <!-- Simulated screen content -->
                            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1542204165-65bf26472b9b?q=80&w=1000&auto=format&fit=crop')] bg-cover bg-center opacity-40 group-hover:opacity-60 transition-opacity duration-500 mix-blend-luminosity"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6 flex justify-between items-end">
                                <div>
                                    <span class="text-brand-red text-[10px] font-black uppercase tracking-widest flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> LIVE</span>
                                    <h3 class="text-white font-bold text-lg md:text-xl mt-1 leading-tight">Immersive Architecture</h3>
                                </div>
                                <div class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center backdrop-blur-md text-white/70">
                                    <i class="ph ph-play"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- --- PORTFOLIO FILTER & GRID SECTION --- -->
        <section class="py-20 md:py-32 bg-brand-surface relative border-b border-brand-light/30">
            <div class="max-w-[1400px] mx-auto px-6 lg:px-8">
                
                <!-- Category Filter -->
                <div class="flex flex-wrap items-center justify-center gap-3 mb-16 md:mb-24" id="filter-container">
                    <button class="filter-btn active px-8 py-3 rounded-full border border-brand-dark bg-brand-dark text-white text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 shadow-lg" data-filter="all">
                        All Sectors
                    </button>
                    <?php foreach($categories as $cat): ?>
                        <button class="filter-btn px-8 py-3 rounded-full border border-brand-light/60 bg-white text-brand-slate text-xs md:text-sm font-bold uppercase tracking-widest transition-all duration-300 hover:border-brand-dark hover:text-brand-dark shadow-sm" data-filter="<?= strtolower(str_replace(' ', '-', $cat)) ?>">
                            <?= $cat ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- High-End Portfolio Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 lg:gap-10" id="solutions-grid">
                    <?php foreach($solutionsData as $item): ?>
                        <!-- Entire Card is a Link targeting the detail page -->
                        <a href="solution-detail.php?id=<?= $item['slug'] ?>" class="solution-card group portfolio-card relative h-[420px] md:h-[480px] rounded-[2rem] overflow-hidden bg-[#111] border border-white/5 cursor-pointer flex flex-col justify-end p-8" data-category="<?= strtolower(str_replace(' ', '-', $item['cat'])) ?>">
                            
                            <!-- Background Icon / Pattern -->
                            <div class="absolute inset-0 portfolio-bg-pattern opacity-20 z-0"></div>
                            
                            <!-- Massive Center Icon -->
                            <div class="absolute inset-0 flex items-center justify-center z-0 transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-10">
                                <i class="ph-duotone ph-<?= $item['icon'] ?> text-[12rem] text-white/5 group-hover:text-brand-red/10 transition-colors duration-700"></i>
                            </div>

                            <!-- Floating Top Category Tag -->
                            <div class="absolute top-6 left-6 z-20">
                                <span class="bg-black/50 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-2 rounded-full flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                    <?= $item['cat'] ?>
                                </span>
                            </div>

                            <!-- Content Area -->
                            <div class="relative z-20 w-full transition-transform duration-500 transform translate-y-4 group-hover:translate-y-0">
                                <h3 class="text-2xl md:text-3xl font-black text-white mb-3 leading-tight drop-shadow-lg">
                                    <?= $item['title'] ?>
                                </h3>
                                
                                <p class="text-brand-light text-sm font-medium leading-relaxed mb-6 opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto transition-all duration-500 delay-100">
                                    <?= $item['desc'] ?>
                                </p>
                                
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center text-white shadow-glow group-hover:scale-110 transition-transform duration-300">
                                        <i class="ph-bold ph-arrow-up-right"></i>
                                    </div>
                                    <span class="text-white font-bold text-xs uppercase tracking-widest opacity-0 -translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-500 delay-200">
                                        View Case Study
                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Empty State (Hidden by default) -->
                <div id="no-results" class="hidden text-center py-24 bg-white rounded-[2rem] border border-brand-light/20 shadow-sm mt-10">
                    <div class="w-20 h-20 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-6 text-brand-light">
                        <i class="ph-fill ph-magnifying-glass text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-brand-dark mb-3">No solutions found in this sector</h3>
                    <p class="text-brand-slate font-medium">Try exploring a different category or view all.</p>
                </div>

            </div>
        </section>

        <!-- --- BOTTOM CTA SECTION --- -->
        <section class="py-24 md:py-32 bg-brand-dark relative overflow-hidden">
            <!-- Decorative background -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_var(--tw-gradient-stops))] from-brand-red/20 via-transparent to-transparent z-0"></div>
            
            <div class="max-w-4xl mx-auto px-6 relative z-10 text-center border border-white/10 p-12 md:p-20 rounded-[2rem] bg-white/5 backdrop-blur-sm">
                <h2 class="text-3xl md:text-5xl font-black text-white mb-6 tracking-tighter leading-tight">
                    Have a unique project in mind?
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-10 font-medium max-w-2xl mx-auto">
                    Our engineering team specializes in custom LED architecture. Let us build a bespoke visual experience tailored exactly to your environment.
                </p>
                <a href="index.php#contact" class="inline-flex items-center gap-3 bg-brand-red text-white px-10 py-4 font-black uppercase text-sm tracking-widest hover:bg-white hover:text-brand-red transition-all shadow-[0_0_30px_rgba(190,5,9,0.3)] hover:shadow-[0_0_40px_rgba(255,255,255,0.4)]">
                    Start Custom Project <i class="ph-bold ph-arrow-up-right text-lg"></i>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= PREMIUM 5-COLUMN FOOTER ================= -->
    <footer class="bg-white pt-20 md:pt-24 pb-8 md:pb-10 border-t border-brand-light/30">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 mb-16 md:mb-20">
            
            <div class="col-span-1 sm:col-span-2 lg:col-span-1 flex flex-col items-start">
                <div class="flex items-center gap-3 mb-6">
                    <img src="assets/images/Logos/FineDots Logo.png" alt="FineDots Visual Technology Logo" class="h-10 hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'">
                    <span class="text-2xl font-black tracking-tight">
                        <span class="text-gradient-brand">FineDots</span>
                    </span>
                </div>
                <p class="text-xs md:text-sm text-brand-slate leading-relaxed mb-6 font-medium lg:pr-4">
                    The architect of premium commercial LED displays. Delivering uncompromising visual excellence.
                </p>
                <div class="flex gap-4">
                    <a href="#" aria-label="Facebook" class="w-10 h-10 border border-brand-light rounded-full flex items-center justify-center text-brand-slate hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-facebook-logo text-xl"></i></a>
                    <a href="#" aria-label="Instagram" class="w-10 h-10 border border-brand-light rounded-full flex items-center justify-center text-brand-slate hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-instagram-logo text-xl"></i></a>
                    <a href="#" aria-label="LinkedIn" class="w-10 h-10 border border-brand-light rounded-full flex items-center justify-center text-brand-slate hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-linkedin-logo text-xl"></i></a>
                </div>
            </div>
            
            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Products</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="products.php#outdoor" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Outdoor Series</a></li>
                    <li><a href="products.php#indoor" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Indoor Series</a></li>
                    <li><a href="products.php#3d" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Naked-Eye 3D</a></li>
                    <li><a href="products.php#vehicle" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Vehicle Advertising</a></li>
                    <li><a href="products.php#industrial" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Industrial Grade</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Solutions</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">School & Education</a></li>
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Luxury Retail & Malls</a></li>
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Temple & Church</a></li>
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Corporate Auditoriums</a></li>
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Theatre & Hospitality</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Company</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="index.php#about" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">About Us</a></li>
                    <li><a href="solutions.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Case Studies</a></li>
                    <li><a href="index.php#downloads" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Downloads</a></li>
                    <li><a href="index.php#join" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Join Our Team</a></li>
                    <li><a href="index.php#signin" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors font-bold">Sign In</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Contact Us</h4>
                <ul class="space-y-3 md:space-y-4 text-brand-slate font-medium text-sm">
                    <li class="flex items-start gap-3">
                        <i class="ph-fill ph-map-pin text-brand-red text-lg"></i>
                        <span>Corporate Office Address,<br>Chennai, Tamil Nadu, India</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph-fill ph-phone text-brand-red text-lg"></i>
                        <a href="tel:+910000000000" class="hover:text-brand-red transition-colors">+91 00000 00000</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph-fill ph-envelope-simple text-brand-red text-lg"></i>
                        <a href="mailto:sales@finedots.in" class="hover:text-brand-red transition-colors">sales@finedots.in</a>
                    </li>
                </ul>
            </div>

        </div>
        
        <!-- Copyright -->
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-6 md:pt-8 border-t border-brand-light/30 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
            <p class="text-brand-slate text-[10px] md:text-xs font-bold tracking-wider uppercase">&copy; <?php echo date("Y"); ?> FineDots Visual Technology Pvt Ltd. All rights reserved.</p>
            <p class="text-brand-red text-[10px] md:text-xs font-bold tracking-wider uppercase">Way of Excellence</p>
        </div>
    </footer>

    <!-- Vanilla JS for Interactions -->
    <script>
        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('glass-nav', 'py-4', 'shadow-sm');
                navbar.classList.remove('py-6');
            } else {
                navbar.classList.remove('glass-nav', 'py-4', 'shadow-sm');
                navbar.classList.add('py-6');
            }
        });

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

                solutionCards.forEach(card => {
                    if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'flex';
                        // Tiny delay for smooth CSS reflow
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                        visibleCount++;
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => card.style.display = 'none', 300);
                    }
                });

                if (visibleCount === 0) {
                    setTimeout(() => noResults.classList.remove('hidden'), 300);
                } else {
                    noResults.classList.add('hidden');
                }
            });
        });

        // ================= MOBILE MENU LOGIC =================
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        let isMenuOpen = false;

        mobileMenuBtn.addEventListener('click', () => {
            isMenuOpen = !isMenuOpen;
            if(isMenuOpen) {
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                mobileMenu.classList.add('opacity-100', 'translate-y-0');
                menuIcon.classList.replace('ph-list', 'ph-x');
                document.body.style.overflow = 'hidden'; 
            } else {
                mobileMenu.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                mobileMenu.classList.remove('opacity-100', 'translate-y-0');
                menuIcon.classList.replace('ph-x', 'ph-list');
                document.body.style.overflow = 'auto'; 
            }
        });

        const mobileLinks = mobileMenu.querySelectorAll('a:not([href^="#"])');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                if(isMenuOpen) {
                    mobileMenuBtn.click(); 
                }
            });
        });

        const mobileProductsBtn = document.getElementById('mobile-products-btn');
        const mobileProductsSubmenu = document.getElementById('mobile-products-submenu');
        const mobileProductsIcon = document.getElementById('mobile-products-icon');

        mobileProductsBtn.addEventListener('click', (e) => {
            e.preventDefault();
            mobileProductsSubmenu.classList.toggle('hidden');
            mobileProductsSubmenu.classList.toggle('flex');
            mobileProductsIcon.classList.toggle('rotate-180');
        });
    </script>
<?php include 'includes/floating-contact.php'; ?>
</body>

</html>