<?php
// --- Download Assets Data Arrays ---

$brochures = [
    ["title" => "FineDots Corporate Profile 2024", "desc" => "Complete overview of our manufacturing capabilities, certifications, and global footprint.", "size" => "4.2 MB", "type" => "PDF", "icon" => "file-pdf"],
    ["title" => "Outdoor LED Series Catalog", "desc" => "Technical specifications for P3, P4, P5, and P6 weatherproof outdoor video walls.", "size" => "2.8 MB", "type" => "PDF", "icon" => "file-text"],
    ["title" => "Indoor Fine-Pitch Solutions", "desc" => "Detailed specs for our ultra-high resolution P1.8 to P2.5 indoor commercial panels.", "size" => "3.5 MB", "type" => "PDF", "icon" => "file-text"],
    ["title" => "Naked-Eye 3D Display Guide", "desc" => "Architectural requirements and content creation guidelines for immersive 3D screens.", "size" => "5.1 MB", "type" => "PDF", "icon" => "cube"],
    ["title" => "Vehicle Advertising LEDs", "desc" => "Vibration-resistant mobile display solutions for trucks, buses, and vans.", "size" => "1.9 MB", "type" => "PDF", "icon" => "car-profile"],
    ["title" => "Industrial Grade Panels", "desc" => "Heavy-duty screens designed for 24/7 operation in harsh manufacturing environments.", "size" => "2.2 MB", "type" => "PDF", "icon" => "factory"],
];

// Replaced abstract arrays with actual Image and Video Galleries
$mediaImages = [
    ["title" => "P2.5 Indoor Cabinet Detail", "url" => "https://images.unsplash.com/photo-1542204165-65bf26472b9b?auto=format&fit=crop&w=800&q=80", "type" => "JPG", "size" => "12.4 MB"],
    ["title" => "Outdoor Billboard Installation", "url" => "https://images.unsplash.com/photo-1517502884422-41eaead166d4?auto=format&fit=crop&w=800&q=80", "type" => "PNG", "size" => "24.1 MB"],
    ["title" => "Control Room Command Center", "url" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80", "type" => "JPG", "size" => "18.5 MB"],
    ["title" => "Retail 3D Screen Setup", "url" => "https://images.unsplash.com/photo-1535223289827-42f1e9919769?auto=format&fit=crop&w=800&q=80", "type" => "TIFF", "size" => "45.0 MB"],
    ["title" => "Auditorium Stage Backdrop", "url" => "https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=800&q=80", "type" => "JPG", "size" => "14.2 MB"],
    ["title" => "SMD Module Close-up", "url" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80", "type" => "PNG", "size" => "32.8 MB"],
];

$mediaVideos = [
    ["title" => "FineDots Manufacturing Tour", "thumb" => "https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80", "duration" => "04:30", "res" => "4K UHD", "size" => "850 MB"],
    ["title" => "Naked-Eye 3D Showcase Reel", "thumb" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80", "duration" => "02:15", "res" => "1080p", "size" => "210 MB"],
];

$manuals = [
    ["title" => "NovaStar Configuration Guide", "desc" => "Step-by-step manual for receiving card setup and LED cabinet mapping.", "size" => "1.5 MB", "type" => "PDF", "icon" => "sliders-horizontal"],
    ["title" => "Cloud Management Software Manual", "desc" => "User guide for remotely publishing and scheduling advertising content.", "size" => "3.0 MB", "type" => "PDF", "icon" => "cloud-arrow-up"],
    ["title" => "Structural Installation Blueprints", "desc" => "Standard CAD reference drawings for indoor and outdoor mounting frames.", "size" => "8.4 MB", "type" => "ZIP", "icon" => "blueprint"],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <title>Resource Center & Downloads | FineDots Visual Technology</title>
    <meta name="description" content="Download FineDots LED video wall brochures, technical manuals, high-resolution product images, and video showcases.">
    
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

        /* Tabs Styling */
        .tab-btn.active {
            border-bottom-color: #be0509;
            color: #111111;
        }
        
        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }
        .tab-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Download Card Effects */
        .dl-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .dl-card:hover {
            transform: translateY(-5px);
            border-color: rgba(190, 5, 9, 0.5);
            box-shadow: 0 15px 35px -10px rgba(190, 5, 9, 0.15);
        }
        
        .dl-icon-container i { transition: transform 0.3s ease; }
        .dl-card:hover .dl-icon-container i { transform: translateY(3px); }
        .dl-card:hover .dl-icon-container { background-color: #be0509; color: white; border-color: #be0509; }

        /* Hero Digital Vault Effects */
        .vault-grid {
            background-image: radial-gradient(circle at center, rgba(190,5,9,0.3) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        
        @keyframes float-doc-1 {
            0% { transform: translateY(0px) rotate(-10deg); }
            50% { transform: translateY(-20px) rotate(-8deg); }
            100% { transform: translateY(0px) rotate(-10deg); }
        }
        @keyframes float-doc-2 {
            0% { transform: translateY(0px) rotate(15deg); }
            50% { transform: translateY(-15px) rotate(12deg); }
            100% { transform: translateY(0px) rotate(15deg); }
        }
        .animate-float-1 { animation: float-doc-1 6s ease-in-out infinite; }
        .animate-float-2 { animation: float-doc-2 7s ease-in-out infinite 1s; }

    </style>
</head>
<body class="selection:bg-brand-red selection:text-white">

    <!-- ================= HEADER & NAVIGATION (White Navbar) ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6 bg-white border-b border-brand-light/20" aria-label="Main Navigation">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                
                <!-- Logo & Brand Name -->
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

                    <a href="solutions.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="View Case Studies">Solutions</a>
                    
                    <!-- Active state indicator on "Downloads" -->
                    <a href="downloads.php" class="text-brand-dark font-black text-sm tracking-widest uppercase transition-colors duration-300 border-b-2 border-brand-red pb-1" title="Download Brochures">Downloads</a>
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
                <a href="solutions.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Solutions</a>
                
                <!-- Mobile Active State for Downloads -->
                <a href="downloads.php" class="text-2xl font-extrabold text-brand-red transition-colors">Downloads</a>
                
                <a href="index.php#join" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Join Us</a>
                <a href="index.php#signin" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="index.php#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- --- SUPERB DIGITAL VAULT HERO SECTION --- -->
        <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 bg-[#050505] overflow-hidden">
            <!-- Digital Grid Background -->
            <div class="absolute inset-0 vault-grid opacity-30 mask-radial"></div>
            
            <!-- Glowing Orbs -->
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[100px] z-0 pointer-events-none"></div>
            <div class="absolute bottom-[-20%] left-[-10%] w-[400px] h-[400px] bg-white/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

            <!-- Floating Document Glass Panels (Desktop Only) -->
            <div class="absolute top-40 left-[10%] w-48 h-64 bg-white/5 backdrop-blur-xl border border-white/10 rounded-[1.5rem] animate-float-1 hidden lg:flex flex-col items-center justify-center shadow-2xl z-0">
                <i class="ph-duotone ph-file-pdf text-6xl text-brand-red mb-4"></i>
                <div class="h-2 w-20 bg-white/20 rounded-full"></div>
                <div class="h-2 w-12 bg-white/10 rounded-full mt-2"></div>
            </div>

            <div class="absolute bottom-20 right-[15%] w-56 h-40 bg-brand-red/10 backdrop-blur-xl border border-brand-red/20 rounded-[1.5rem] animate-float-2 hidden lg:flex flex-col items-center justify-center shadow-[0_0_40px_rgba(190,5,9,0.15)] z-0">
                <i class="ph-duotone ph-image text-5xl text-white mb-3"></i>
                <div class="h-1.5 w-24 bg-brand-red/40 rounded-full"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md">
                    <i class="ph-fill ph-cloud-arrow-down text-brand-red"></i>
                    <span class="text-white font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">FineDots Central Repository</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl lg:text-[6.5rem] font-black text-white tracking-tighter leading-[0.9] mb-8 drop-shadow-lg">
                    Digital<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-[#ff4d4d] to-white">Resource Vault.</span>
                </h1>
                
                <p class="text-base md:text-xl text-brand-light font-medium max-w-2xl mx-auto leading-relaxed mb-10">
                    Access our comprehensive library. Download technical specifications, high-resolution media assets, software manuals, and architectural blueprints.
                </p>

                <div class="flex justify-center">
                    <a href="#downloads-content" class="w-14 h-14 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red hover:shadow-glow transition-all duration-300 cursor-pointer animate-bounce">
                        <i class="ph ph-arrow-down text-xl"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- --- TABS & CONTENT SECTION --- -->
        <section id="downloads-content" class="py-12 md:py-24 bg-brand-surface relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                <!-- Tab Navigation -->
                <div class="flex flex-col sm:flex-row justify-center border-b border-brand-light/40 mb-12 md:mb-16">
                    <button class="tab-btn active px-6 md:px-10 py-4 font-black text-sm md:text-base uppercase tracking-widest text-brand-slate hover:text-brand-dark border-b-4 border-transparent transition-all" data-target="tab-brochures">
                        Brochures & Specs
                    </button>
                    <button class="tab-btn px-6 md:px-10 py-4 font-black text-sm md:text-base uppercase tracking-widest text-brand-slate hover:text-brand-dark border-b-4 border-transparent transition-all" data-target="tab-media">
                        Media Assets (Images & Video)
                    </button>
                    <button class="tab-btn px-6 md:px-10 py-4 font-black text-sm md:text-base uppercase tracking-widest text-brand-slate hover:text-brand-dark border-b-4 border-transparent transition-all" data-target="tab-manuals">
                        Manuals & Software
                    </button>
                </div>

                <!-- TAB 1: Brochures -->
                <div id="tab-brochures" class="tab-content active">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                        <?php foreach($brochures as $item): ?>
                            <a href="#" class="dl-card group block bg-white border border-brand-light/40 rounded-[1.5rem] p-6 md:p-8 flex flex-col justify-between h-full shadow-sm">
                                <div>
                                    <div class="flex justify-between items-start mb-6">
                                        <div class="w-14 h-14 rounded-2xl bg-brand-surface border border-brand-light/30 flex items-center justify-center text-brand-red shadow-sm group-hover:bg-brand-red/5 transition-colors">
                                            <i class="ph-duotone ph-<?= $item['icon'] ?> text-3xl"></i>
                                        </div>
                                        <span class="bg-brand-surface border border-brand-light/30 px-3 py-1 rounded-full text-[10px] font-black text-brand-dark uppercase tracking-widest">
                                            <?= $item['type'] ?>
                                        </span>
                                    </div>
                                    <h3 class="text-xl font-black text-brand-dark mb-3 leading-snug group-hover:text-brand-red transition-colors"><?= $item['title'] ?></h3>
                                    <p class="text-brand-slate text-sm font-medium leading-relaxed mb-8">
                                        <?= $item['desc'] ?>
                                    </p>
                                </div>
                                
                                <div class="flex items-center justify-between pt-6 border-t border-brand-light/30 mt-auto">
                                    <span class="text-brand-slate text-xs font-bold uppercase tracking-widest">Size: <?= $item['size'] ?></span>
                                    <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark transition-colors">
                                        <i class="ph-bold ph-download-simple"></i>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- TAB 2: Media Assets (Visual Grid Implementation) -->
                <div id="tab-media" class="tab-content">
                    
                    <!-- Images Gallery Section -->
                    <div class="mb-16">
                        <div class="flex items-center gap-3 mb-8">
                            <i class="ph-fill ph-image text-brand-red text-2xl"></i>
                            <h3 class="text-2xl font-black text-brand-dark uppercase tracking-wide">High-Resolution Images</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php foreach($mediaImages as $img): ?>
                                <a href="#" class="group relative rounded-[1.5rem] overflow-hidden aspect-[4/3] shadow-md border border-brand-light/20 block cursor-pointer">
                                    <!-- Image -->
                                    <img src="<?= $img['url'] ?>" alt="<?= $img['title'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    
                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6 md:p-8">
                                        <h4 class="text-white font-bold text-lg leading-tight mb-3 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300"><?= $img['title'] ?></h4>
                                        <div class="flex justify-between items-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75">
                                            <span class="text-brand-light text-xs font-bold tracking-widest uppercase">
                                                <?= $img['type'] ?> • <?= $img['size'] ?>
                                            </span>
                                            <div class="bg-brand-red text-white w-10 h-10 rounded-full flex items-center justify-center shadow-glow hover:scale-110 transition-transform">
                                                <i class="ph-bold ph-download-simple text-lg"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Videos Gallery Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-8">
                            <i class="ph-fill ph-video-camera text-brand-red text-2xl"></i>
                            <h3 class="text-2xl font-black text-brand-dark uppercase tracking-wide">Showcase Videos</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <?php foreach($mediaVideos as $vid): ?>
                                <a href="#" class="group relative rounded-[2rem] overflow-hidden aspect-video shadow-lg border border-brand-light/20 block cursor-pointer bg-black">
                                    <!-- Video Thumbnail -->
                                    <img loading="lazy" decoding="async" src="<?= $vid['thumb'] ?>" alt="<?= $vid['title'] ?>" class="w-full h-full object-cover opacity-70 group-hover:opacity-40 transition-opacity duration-500">
                                    
                                    <!-- Center Play Button (Visual cue) -->
                                    <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md border border-white/40 flex items-center justify-center text-white group-hover:scale-110 group-hover:bg-brand-red group-hover:border-brand-red transition-all duration-300">
                                            <i class="ph-fill ph-play text-2xl ml-1"></i>
                                        </div>
                                    </div>

                                    <!-- Bottom Info Overlay -->
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent p-6 md:p-8 pt-20">
                                        <div class="flex justify-between items-end">
                                            <div>
                                                <span class="bg-brand-red/20 border border-brand-red/50 text-white px-2 py-1 rounded text-[10px] font-black tracking-widest uppercase mb-3 inline-block">
                                                    <?= $vid['duration'] ?> • <?= $vid['res'] ?>
                                                </span>
                                                <h4 class="text-white font-black text-xl md:text-2xl"><?= $vid['title'] ?></h4>
                                            </div>
                                            <!-- Download Action -->
                                            <div class="hidden sm:flex flex-col items-end opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300">
                                                <span class="text-brand-light text-[10px] uppercase tracking-widest font-bold mb-2">MP4 • <?= $vid['size'] ?></span>
                                                <div class="flex items-center gap-2 bg-brand-red text-white px-4 py-2 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-white hover:text-brand-red transition-colors">
                                                    <i class="ph-bold ph-download-simple"></i> Download
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- TAB 3: Manuals & Software -->
                <div id="tab-manuals" class="tab-content">
                    <div class="max-w-4xl mx-auto">
                        <div class="bg-white rounded-[2rem] border border-brand-light/30 p-2 md:p-4 shadow-sm">
                            <?php foreach($manuals as $index => $item): ?>
                                <a href="#" class="dl-card group flex flex-col sm:flex-row sm:items-center justify-between p-6 md:p-8 bg-brand-surface border border-transparent rounded-[1.5rem] mb-2 last:mb-0 hover:bg-white hover:border-brand-red/30 transition-all">
                                    <div class="flex items-start sm:items-center gap-5 sm:gap-6 mb-4 sm:mb-0">
                                        <div class="w-12 h-12 rounded-xl bg-white border border-brand-light/40 flex items-center justify-center text-brand-dark shadow-sm flex-shrink-0 group-hover:text-brand-red transition-colors">
                                            <i class="ph-duotone ph-<?= $item['icon'] ?> text-2xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-black text-brand-dark mb-1 group-hover:text-brand-red transition-colors"><?= $item['title'] ?></h3>
                                            <p class="text-brand-slate text-xs md:text-sm font-medium">
                                                <?= $item['desc'] ?>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-6 sm:ml-6 pt-4 sm:pt-0 border-t border-brand-light/30 sm:border-0 w-full sm:w-auto justify-between sm:justify-end flex-shrink-0">
                                        <div class="text-right">
                                            <span class="block text-brand-dark font-black text-xs uppercase tracking-widest"><?= $item['type'] ?></span>
                                            <span class="block text-brand-slate text-[10px] font-bold uppercase tracking-widest mt-0.5"><?= $item['size'] ?></span>
                                        </div>
                                        <div class="dl-icon-container w-10 h-10 rounded-full border border-brand-light flex items-center justify-center text-brand-dark transition-colors bg-white group-hover:bg-brand-red">
                                            <i class="ph-bold ph-download-simple"></i>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- --- MISSING A FILE CTA --- -->
        <section class="py-20 md:py-24 bg-brand-dark relative overflow-hidden text-center border-t-4 border-brand-red">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-brand-red/10 via-transparent to-transparent z-0"></div>
            
            <div class="max-w-3xl mx-auto px-6 relative z-10">
                <i class="ph-fill ph-lifebuoy text-brand-red text-5xl mb-6 inline-block"></i>
                <h2 class="text-2xl md:text-4xl font-black text-white mb-4 tracking-tighter">
                    Can't find what you're looking for?
                </h2>
                <p class="text-brand-light text-sm md:text-base font-medium mb-10 max-w-xl mx-auto">
                    If you need specific CAD drawings, specialized software versions, or certification documents, our support team is ready to assist.
                </p>
                <a href="index.php#contact" class="inline-flex items-center gap-2 text-white font-bold uppercase tracking-widest text-xs md:text-sm hover:text-brand-red transition-colors pb-1 border-b-2 border-white hover:border-brand-red">
                    Request Document <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= PREMIUM 5-COLUMN FOOTER ================= -->
    <footer class="bg-white pt-20 md:pt-24 pb-8 md:pb-10 border-t border-brand-light/30">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 mb-16 md:mb-20">
            
            <div class="col-span-1 sm:col-span-2 lg:col-span-1 flex flex-col items-start">
                <div class="flex items-center gap-3 mb-6">
                    <img loading="lazy" decoding="async" src="assets/images/Logos/FineDots Logo.png" alt="FineDots Visual Technology Logo" class="h-10 hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'">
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
                    <li><a href="downloads.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Downloads</a></li>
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

        // ================= TABS LOGIC =================
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active classes
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked button
                btn.classList.add('active');
                
                // Show target content
                const targetId = btn.getAttribute('data-target');
                document.getElementById(targetId).classList.add('active');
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