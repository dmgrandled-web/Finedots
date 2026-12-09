<?php
// --- Products Data Array (Based on PDF Structure) ---
$productCategories = [
    [
        "id" => "outdoor",
        "title" => "Outdoor Video Walls",
        "subtitle" => "P3, P4, P5, P6 Series",
        "desc" => "Engineered to conquer the elements. Our outdoor LED series delivers extreme brightness, deep contrast, and robust IP65+ weather protection for uncompromised visibility in direct sunlight and harsh environments.",
        "features" => ["Ultra-High Brightness", "IP65+ Waterproof Rating", "Wide Viewing Angle", "Energy Efficient Tech"],
        "icon" => "sun-dim",
        "link" => "outdoor-video-walls.php",
        "accent" => "border-brand-red",
        "bg_class" => "bg-white"
    ],
    [
        "id" => "indoor",
        "title" => "Indoor Video Walls",
        "subtitle" => "P2.5, P2, P1.8 Series",
        "desc" => "Precision-crafted for close-up viewing. Offering ultra-fine pixel pitches and high refresh rates, these seamless displays deliver crystal-clear, broadcast-quality visuals for boardrooms, malls, and control centers.",
        "features" => ["Micro-Pixel Pitch", "3840Hz High Refresh Rate", "Bezel-Free Splicing", "True-to-Life Colors"],
        "icon" => "monitor-play",
        "link" => "indoor-video-walls.php",
        "accent" => "border-brand-dark",
        "bg_class" => "bg-brand-surface"
    ],
    [
        "id" => "vehicle",
        "title" => "Vehicle Advertising",
        "subtitle" => "Mobile Display Solutions",
        "desc" => "Take your brand to the streets. These specialized, vibration-resistant LED screens are custom-built for trucks, buses, and commercial vehicles, turning them into high-impact, moving digital billboards.",
        "features" => ["Anti-Vibration Design", "Low Power Consumption", "Smart Remote Updates", "High Structural Integrity"],
        "icon" => "car-profile",
        "link" => "vehicle-displays.php",
        "accent" => "border-brand-red",
        "bg_class" => "bg-white"
    ],
    [
        "id" => "3d",
        "title" => "3D Video Walls",
        "subtitle" => "Immersive Naked-Eye Tech",
        "desc" => "Redefine visual boundaries with our Naked-Eye 3D LED technology. Create jaw-dropping, viral moments in architectural spaces and premium retail environments without the need for specialized glasses.",
        "features" => ["Curved Screen Capability", "High Contrast Masking", "Custom 3D Content Mapping", "Immersive Depth perception"],
        "icon" => "cube-transparent",
        "link" => "3d-video-walls.php",
        "accent" => "border-brand-dark",
        "bg_class" => "bg-brand-surface"
    ],
    [
        "id" => "industrial",
        "title" => "Industrial Displays",
        "subtitle" => "Heavy Duty Manufacturing",
        "desc" => "Built for the toughest environments. Our industrial-grade panels provide critical data visibility in factories, warehouses, and heavy-machinery zones, resisting dust, heat, and continuous operation wear.",
        "features" => ["Ruggedized Enclosures", "Anti-Dust Configuration", "24/7 Uninterrupted Operation", "High Contrast Data Readability"],
        "icon" => "factory",
        "link" => "industrial-displays.php",
        "accent" => "border-brand-red",
        "bg_class" => "bg-white"
    ]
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
    
    <title>Our Product Systems | FineDots Visual Technology</title>
    <meta name="description" content="Explore FineDots' premium range of Indoor, Outdoor, 3D, and Industrial LED Video Walls. Discover the perfect digital display solution for your project.">
    
    <!-- Tailwind CSS -->

    
    <!-- Phosphor Icons -->


    <!-- Tailwind Configuration -->
    

    <!-- Custom Fonts & Premium CSS Effects (Same as Index) -->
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
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(194, 194, 194, 0.2);
        }

        /* Diagonal stripes for hero background */
        .bg-stripes {
            background-image: linear-gradient(45deg, #111111 25%, #161616 25%, #161616 50%, #111111 50%, #111111 75%, #161616 75%, #161616 100%);
            background-size: 40px 40px;
        }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #fafafa; }
        ::-webkit-scrollbar-thumb { background: #c2c2c2; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }
        
        /* New Product Specific Animations */
        .hover-img-zoom:hover img { transform: scale(1.05); }
        .feature-item { transition: all 0.3s ease; }
        .feature-item:hover { color: #be0509; transform: translateX(5px); }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white">

    <!-- ================= HEADER & NAVIGATION (Identical to Homepage) ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6 bg-white border-b border-brand-light/20" aria-label="Main Navigation">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                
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

                <div class="hidden lg:flex items-center space-x-10">
                    <a href="index.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Home Page">Home</a>
                    <a href="index.php#about" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="About Us">About Us</a>

                    <div class="relative group py-2">
                        <!-- Active state indicator on "Products" -->
                        <button class="flex items-center gap-1 text-brand-dark font-black text-sm tracking-widest uppercase transition-colors duration-300 border-b-2 border-brand-red pb-1" aria-haspopup="true" aria-expanded="false">
                            Products <i class="ph ph-caret-down text-sm transition-transform duration-300 group-hover:-rotate-180"></i>
                        </button>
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

                    <a href="index.php#solutions" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="View Case Studies">Solutions</a>
                    <a href="index.php#downloads" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Download Brochures">Downloads</a>
                </div>

                <div class="hidden lg:flex items-center space-x-6">
                    <a href="index.php#join" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-dark transition-colors duration-300">Join Us</a>
                    <a href="index.php#signin" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300">Sign In</a>
                    <a href="index.php#contact" class="bg-brand-dark text-white px-8 py-3.5 rounded-none font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow">
                        Get Quote
                    </a>
                </div>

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
                    <button id="mobile-products-btn" class="flex justify-between items-center w-full text-2xl font-extrabold text-brand-red transition-colors">
                        Products <i class="ph ph-caret-down text-xl transition-transform duration-300" id="mobile-products-icon"></i>
                    </button>
                    <div id="mobile-products-submenu" class="flex flex-col pl-4 mt-4 space-y-4 border-l-2 border-brand-red">
                        <a href="#outdoor" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Outdoor Video Walls</a>
                        <a href="#indoor" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Indoor Video Walls</a>
                        <a href="#3d" class="text-lg font-bold text-brand-slate hover:text-brand-dark">3D & Commercial</a>
                        <a href="#vehicle" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Vehicle Advertising</a>
                        <a href="#industrial" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Industrial Displays</a>
                    </div>
                </div>
                
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                <a href="index.php#solutions" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Solutions</a>
                <a href="index.php#downloads" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Downloads</a>
                <a href="index.php#join" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Join Us</a>
                <a href="index.php#signin" class="text-2xl font-extrabold text-brand-red hover:text-brand-dark transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="index.php#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- --- PRODUCTS HERO SECTION --- -->
        <section class="relative pt-40 pb-24 md:pt-48 md:pb-32 bg-brand-dark bg-stripes overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark to-transparent z-0"></div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-red/10 border border-brand-red/30 rounded-full mb-8">
                        <span class="w-2 h-2 rounded-full bg-brand-red animate-pulse"></span>
                        <span class="text-brand-red font-bold text-xs tracking-[0.2em] uppercase">The Hardware Lineup</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 tracking-tighter leading-none">
                        Engineered <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-brand-light to-brand-slate">For Impact.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-brand-light font-medium leading-relaxed max-w-2xl">
                        Explore our comprehensive ecosystem of LED technology. From rugged outdoor billboards to ultra-fine indoor displays and immersive 3D architectures, find the perfect visual engine for your space.
                    </p>
                </div>
            </div>
        </section>

        <!-- --- PRODUCT CATEGORIES (Alternating Layout) --- -->
        <div class="border-t border-brand-light/20">
            <?php foreach($productCategories as $index => $category): ?>
                <?php 
                    // Alternate layout logic: Even index = Text Left / Visual Right, Odd index = Visual Left / Text Right
                    $isEven = $index % 2 === 0; 
                ?>
                <section id="<?= $category['id'] ?>" class="py-24 md:py-32 <?= $category['bg_class'] ?> relative overflow-hidden border-b border-brand-light/30">
                    <div class="max-w-7xl mx-auto px-6 lg:px-8">
                        <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24 <?= !$isEven ? 'lg:flex-row-reverse' : '' ?>">
                            
                            <!-- Text Content -->
                            <div class="w-full lg:w-1/2">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="w-14 h-14 bg-white border border-brand-light/50 shadow-sm rounded-full flex items-center justify-center text-brand-red">
                                        <i class="ph-fill ph-<?= $category['icon'] ?> text-2xl"></i>
                                    </div>
                                    <p class="text-brand-slate font-bold text-xs md:text-sm tracking-widest uppercase border-l-2 <?= $category['accent'] ?> pl-3">
                                        <?= sprintf("%02d", $index + 1) ?> — Category
                                    </p>
                                </div>
                                
                                <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-4 tracking-tight leading-tight">
                                    <?= $category['title'] ?>
                                </h2>
                                <h3 class="text-lg md:text-xl text-brand-red font-bold mb-8 tracking-wider">
                                    <?= $category['subtitle'] ?>
                                </h3>
                                
                                <p class="text-base md:text-lg text-brand-slate font-medium leading-relaxed mb-10">
                                    <?= $category['desc'] ?>
                                </p>

                                <div class="mb-12">
                                    <h4 class="text-brand-dark font-black text-sm uppercase tracking-widest mb-6">Key Specifications</h4>
                                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
                                        <?php foreach($category['features'] as $feature): ?>
                                            <li class="flex items-start gap-3 feature-item">
                                                <i class="ph-bold ph-check-circle text-brand-red mt-1"></i>
                                                <span class="text-brand-dark font-medium"><?= $feature ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <!-- Unique separate page link -->
                                <a href="<?= $category['link'] ?>" class="inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                                    Explore Series <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>

                            <!-- Visual Content (Abstract premium placeholders) -->
                            <div class="w-full lg:w-1/2">
                                <a href="<?= $category['link'] ?>" class="block relative aspect-square md:aspect-[4/3] rounded-[2rem] overflow-hidden group shadow-premium bg-gradient-to-br from-brand-dark to-[#1a1a1a] p-8 lg:p-12 border border-brand-light/20 cursor-pointer">
                                    <!-- Dynamic overlay elements based on category -->
                                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
                                    
                                    <div class="relative w-full h-full border border-brand-light/10 rounded-xl flex flex-col items-center justify-center overflow-hidden transition-transform duration-700 group-hover:scale-105">
                                        <!-- Massive Icon Background -->
                                        <i class="ph-duotone ph-<?= $category['icon'] ?> absolute text-[15rem] md:text-[20rem] text-brand-light/5 -rotate-12 group-hover:rotate-0 transition-all duration-700"></i>
                                        
                                        <!-- Central Glass Panel -->
                                        <div class="z-10 bg-white/5 backdrop-blur-md border border-white/10 p-8 rounded-2xl flex flex-col items-center text-center max-w-[80%]">
                                            <i class="ph-fill ph-<?= $category['icon'] ?> text-5xl md:text-7xl text-brand-red mb-4 shadow-sm"></i>
                                            <span class="text-white font-black text-xl md:text-2xl tracking-tight"><?= $category['title'] ?></span>
                                            <span class="text-brand-light/70 font-medium text-sm mt-2">View Technical Specs</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Hover Overlay Red border line -->
                                    <div class="absolute bottom-0 left-0 h-1.5 w-0 bg-brand-red transition-all duration-500 group-hover:w-full"></div>
                                </a>
                            </div>

                        </div>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <!-- --- BOTTOM CONSULTATION CTA --- -->
        <section class="py-24 md:py-32 bg-white relative overflow-hidden border-b border-brand-light/30 text-center">
            <div class="max-w-4xl mx-auto px-6 relative z-10">
                <i class="ph-fill ph-chat-circle-text text-brand-light text-6xl mb-6 inline-block"></i>
                <h2 class="text-3xl md:text-5xl font-black text-brand-dark mb-6 tracking-tighter">
                    Need help choosing the right system?
                </h2>
                <p class="text-base md:text-xl text-brand-slate font-medium leading-relaxed mb-10 max-w-2xl mx-auto">
                    Our technical engineers are ready to analyze your space, ambient light conditions, and structural requirements to recommend the perfect LED solution.
                </p>
                <a href="index.php#contact" class="inline-flex items-center gap-2 text-brand-red font-bold uppercase tracking-widest text-sm hover:text-brand-dark transition-colors pb-1 border-b-2 border-brand-red hover:border-brand-dark">
                    Schedule a Free Consultation <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= PREMIUM 5-COLUMN FOOTER (Identical to Homepage) ================= -->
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
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">School & Education</a></li>
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Luxury Retail & Malls</a></li>
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Temple & Church</a></li>
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Corporate Auditoriums</a></li>
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Theatre & Hospitality</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Company</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="index.php#about" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">About Us</a></li>
                    <li><a href="index.php#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Case Studies</a></li>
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
                navbar.classList.add('glass-nav', 'py-4');
                navbar.classList.remove('py-6');
            } else {
                navbar.classList.remove('glass-nav', 'py-4');
                navbar.classList.add('py-6');
            }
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

        // Internal hash links should also close the menu
        const hashLinks = mobileMenu.querySelectorAll('a[href^="#"]');
        hashLinks.forEach(link => {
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