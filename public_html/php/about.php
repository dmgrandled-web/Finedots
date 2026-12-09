<?php
// --- Dynamic Data for Premium About Page ---
$stats = [
    ["value" => "10Y+", "label" => "Industry Legacy"],
    ["value" => "500+", "label" => "Digital Landmarks"],
    ["value" => "99%", "label" => "Hardware Uptime"],
    ["value" => "ISO", "label" => "Certified Excellence"]
];

// Exact Content from Uploaded "Turnkey Methodology" Image
$workflow = [
    ["step" => "01", "title" => "DISCOVERY", "desc" => "Understanding your spatial and brand goals."],
    ["step" => "02", "title" => "ENGINEERING", "desc" => "Custom frame design and pixel calibration."],
    ["step" => "03", "title" => "DEPLOYMENT", "desc" => "Seamless installation by expert field technicians."],
    ["step" => "04", "title" => "EVOLUTION", "desc" => "Continuous software updates and 24/7 monitoring."]
];

$pillars = [
    ["id" => "01", "title" => "Precision Calibrated", "desc" => "Every pixel is engineered to meet global standards, ensuring zero-latency performance in mission-critical environments."],
    ["id" => "02", "title" => "Weatherproof Soul", "desc" => "Built specifically for the Indian landscape, our displays endure extreme heat, dust, and heavy monsoon cycles without fail."],
    ["id" => "03", "title" => "Turnkey Intelligence", "desc" => "We provide an end-to-end ecosystem: from architectural blueprints and custom welding to AI-driven cloud content management."]
];

$journey = [
    ["year" => "2014", "title" => "The Inception", "text" => "FineDots was established in Chennai with a singular goal to revolutionize the Indian visual display landscape."],
    ["year" => "2018", "title" => "Scaling Horizons", "text" => "Became a leading force in large-scale outdoor digital billboard infrastructure across major metropolitan cities."],
    ["year" => "2022", "title" => "3D Tech Leap", "text" => "Successfully launched immersive Naked-Eye 3D systems, setting an entirely new benchmark for premium retail."],
    ["year" => "Future", "title" => "Digital Frontier", "text" => "Continuing to push boundaries with interactive AR/VR integrated LED ecosystems and smart-city integrations."]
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
    
    <!-- Comprehensive SEO Meta Tags -->
    <title>About FineDots | Visual Technology Leaders India</title>
    <meta name="description" content="Discover the narrative behind FineDots Visual Technology. India's premier manufacturer and integrator of high-definition LED video walls and digital architecture.">
    <meta name="keywords" content="About FineDots, LED manufacturer India, 3D video wall experts, visual technology company Chennai, LED displays India">
    <meta name="author" content="FineDots Visual Technology Pvt Ltd">
    <link rel="canonical" href="https://www.finedots.in/about.php">

    <!-- Open Graph for SEO -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="website">
    <meta property="og:title" content="About FineDots | Visual Excellence Redefined">
    <meta property="og:description" content="Engineering the future of digital displays. From Chennai to the global stage, discover how we build visual landmarks.">
    <meta property="og:image" content="https://www.finedots.in/assets/images/Logos/FineDots%20Logo.png">
    <meta property="og:url" content="https://www.finedots.in/about.php">

    <!-- Schema.org JSON-LD for About Page -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AboutPage",
      "mainEntity": {
        "@type": "Organization",
        "name": "FineDots Visual Technology Pvt Ltd",
        "url": "https://www.finedots.in/",
        "logo": "https://www.finedots.in/assets/images/Logos/FineDots%20Logo.png",
        "description": "Premium manufacturer of commercial LED displays, video walls, and 3D visual tech.",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Chennai",
          "addressRegion": "Tamil Nadu",
          "addressCountry": "IN"
        }
      }
    }
    </script>

    <!-- Tailwind CSS -->



    <!-- Tailwind Configuration -->
    

    <!-- Custom Fonts & Effects -->
    <style>
        /* Local Zoho Puvi Font Setup ONLY */
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Thin.ttf') format('truetype'); font-weight: 300; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Regular.ttf') format('truetype'); font-weight: 400; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Semibold.ttf') format('truetype'); font-weight: 600; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Bold.ttf') format('truetype'); font-weight: 700; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Extrabold.ttf') format('truetype'); font-weight: 800; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Black.ttf') format('truetype'); font-weight: 900; font-display: swap; }

        body { background-color: #ffffff; color: #7b7a84; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        
        .text-gradient-brand {
            background: linear-gradient(135deg, #111111 0%, #7b7a84 45%, #be0509 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
        }

        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(194, 194, 194, 0.2); }
        .bg-lines { background-image: repeating-linear-gradient(90deg, transparent, transparent 99px, rgba(194, 194, 194, 0.05) 99px, rgba(194, 194, 194, 0.05) 100px); }
        
        /* Premium Reveal Animations */
        .reveal-up { opacity: 0; transform: translateY(40px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-up.visible { opacity: 1; transform: translateY(0); }

        /* Typography Stroke Effects */
        .text-stroke-light { -webkit-text-stroke: 1px #c2c2c2; color: transparent; }
        
        /* Outline style exactly matching the Workflow image */
        .text-stroke-outline {
            -webkit-text-stroke: 2px #e5e7eb; /* Tailwinds gray-200 */
            color: transparent;
        }
        
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .animate-float { animation: float 8s ease-in-out infinite; }

        .hover-underline-anim::after {
            content: ''; position: absolute; width: 100%; transform: scaleX(0); height: 2px; bottom: 0; left: 0;
            background-color: #be0509; transform-origin: bottom right; transition: transform 0.5s cubic-bezier(0.86, 0, 0.07, 1);
        }
        .group:hover .hover-underline-anim::after { transform: scaleX(1); transform-origin: bottom left; }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white">

    <!-- ================= HEADER & NAVIGATION (Exact Homepage Sync) ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6" aria-label="Main Navigation">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                
                <!-- Logo & 3-Color Brand Gradient Name -->
                <a href="index.php" class="flex items-center gap-3 z-50" aria-label="FineDots Home">
                    <img 
                        src="assets/images/Logos/FineDots Logo.png" 
                        alt="FineDots Visual Technology Pvt Ltd Logo" 
                        class="h-10 lg:h-12 w-auto transition-transform duration-500 hover:scale-105"
                        onerror="this.style.display='none'"
                    >
                    <span class="text-2xl lg:text-3xl font-black tracking-tight hidden sm:block">
                        <span class="text-gradient-brand">FineDots</span>
                    </span>
                </a>

                <!-- Desktop Links (About Us is Active) -->
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="index.php" class="text-brand-dark font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Home Page">Home</a>
                    <a href="about.php" class="text-brand-red font-bold text-sm tracking-widest uppercase underline decoration-2 underline-offset-8 transition-colors duration-300" title="About Us">About Us</a>
                    
                    <div class="relative group py-2">
                        <button class="flex items-center gap-1 text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" aria-haspopup="true" aria-expanded="false">
                            Products <i class="ph ph-caret-down text-sm transition-transform duration-300 group-hover:-rotate-180"></i>
                        </button>
                        <div class="absolute top-full left-[-20px] mt-4 w-72 bg-white border border-brand-light/30 shadow-premium opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-4 group-hover:translate-y-0">
                            <div class="p-2">
                                <a href="index.php#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Outdoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P3, P4, P5, P6 Series</p>
                                </a>
                                <a href="index.php#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Indoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P2.5, P2, P1.8 Series</p>
                                </a>
                                <a href="index.php#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">3D & Special Displays</p>
                                    <p class="text-brand-slate text-xs mt-1">Immersive Experiences</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="index.php#solutions" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="View Case Studies">Solutions</a>
                    <a href="index.php#downloads" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Download Brochures">Downloads</a>
                </div>

                <!-- Actions -->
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
                <a href="about.php" class="text-2xl font-extrabold text-brand-red hover:text-brand-dark transition-colors">About Us</a>
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                
                <div class="w-full">
                    <button id="mobile-products-btn" class="flex justify-between items-center w-full text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">
                        Products <i class="ph ph-caret-down text-xl transition-transform duration-300" id="mobile-products-icon"></i>
                    </button>
                    <div id="mobile-products-submenu" class="hidden flex-col pl-4 mt-4 space-y-4 border-l-2 border-brand-red">
                        <a href="index.php#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Outdoor Video Walls</a>
                        <a href="index.php#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Indoor Video Walls</a>
                        <a href="index.php#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">3D & Commercial</a>
                        <a href="index.php#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Vehicle Advertising</a>
                        <a href="index.php#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Industrial Displays</a>
                    </div>
                </div>
                
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                <a href="index.php#solutions" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Solutions</a>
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
        <!-- --- 1. HERO SECTION (High-Impact Editorial) --- -->
        <section class="relative min-h-[90vh] flex items-center pt-32 pb-20 overflow-hidden bg-brand-surface bg-lines">
            <!-- Floating Decorative Element -->
            <div class="absolute top-20 right-[-5%] w-[50vw] h-[50vw] border border-brand-red/10 rounded-full animate-float pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <div class="max-w-5xl">
                    <h2 class="text-brand-red font-bold text-sm tracking-[0.4em] uppercase mb-8 flex items-center gap-4 reveal-up">
                        <span class="w-12 h-px bg-brand-red"></span> Our Narrative
                    </h2>
                    <h1 class="text-5xl md:text-8xl lg:text-[8rem] font-black leading-[1] tracking-tighter text-brand-dark mb-12 reveal-up" style="transition-delay: 0.1s;">
                        Engineering <br>
                        <span class="text-gradient-brand">Visual Brilliance.</span>
                    </h1>
                    <p class="text-xl md:text-2xl lg:text-3xl text-brand-slate font-medium leading-relaxed max-w-3xl border-l-4 border-brand-red pl-8 reveal-up" style="transition-delay: 0.3s;">
                        We don't just sell LED panels. We architect the digital canvases that bring your brand's story to life across India.
                    </p>
                </div>
            </div>
        </section>

        <!-- --- 2. IMPACT STATS --- -->
        <section class="py-16 md:py-24 bg-white border-y border-brand-light/20 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-10 lg:divide-x divide-brand-light/30">
                    <?php foreach($stats as $index => $stat): ?>
                        <div class="lg:px-6 <?= $index === 0 ? 'lg:pl-0' : '' ?> reveal-up">
                            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-2"><?= $stat['value'] ?></h3>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-widest uppercase"><?= $stat['label'] ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 3. TURNKEY METHODOLOGY (Matching Uploaded Image Exactly) --- -->
        <section class="py-24 md:py-32 bg-white border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center mb-16 md:mb-24 reveal-up">
                <!-- Red tracking subtitle -->
                <span class="text-brand-red font-bold text-[11px] md:text-xs tracking-[0.4em] uppercase block mb-4">WORKFLOW</span>
                <!-- Massive bold heading -->
                <h2 class="text-5xl md:text-7xl lg:text-8xl font-black text-brand-dark tracking-tighter">Turnkey Methodology.</h2>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 text-left">
                    <?php foreach($workflow as $index => $flow): ?>
                        <div class="reveal-up" style="transition-delay: <?= $index * 0.1 ?>s;">
                            <!-- Huge Outline Number (Matching the exact visual style) -->
                            <span class="text-7xl md:text-[5.5rem] font-black text-stroke-outline block mb-6 md:mb-8 font-sans">
                                <?= $flow['step'] ?>
                            </span>
                            <!-- Bold Black Title -->
                            <h4 class="text-xl md:text-2xl font-black text-brand-dark uppercase tracking-tight mb-3 md:mb-4"><?= $flow['title'] ?></h4>
                            <!-- Medium Gray Text -->
                            <p class="text-brand-slate text-sm md:text-base font-medium leading-relaxed max-w-[250px]"><?= $flow['desc'] ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 4. THE PHILOSOPHY (Split Layout with Animation) --- -->
        <section class="py-32 bg-brand-surface overflow-hidden relative">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="grid lg:grid-cols-2 gap-24 items-center">
                    <div class="reveal-up">
                        <h3 class="text-5xl md:text-7xl font-black text-brand-dark tracking-tighter leading-tight mb-12">
                            The Alchemy of <br><span class="text-brand-red italic underline decoration-brand-light/60 underline-offset-8">Precision.</span>
                        </h3>
                        <div class="space-y-8 text-lg md:text-xl text-brand-slate font-medium leading-relaxed">
                            <p>Founded with a commitment to bridge the gap between complex hardware and seamless visual communication, FineDots has evolved into a powerhouse of LED integration.</p>
                            <p>We operate on a philosophy where every solder point matters. Our bespoke approach isn't just about delivery—it's about ensuring your brand commands the skyline of tomorrow.</p>
                        </div>
                    </div>

                    <!-- Unique Visual Attraction -->
                    <div class="relative reveal-up" style="transition-delay: 0.2s;">
                        <div class="aspect-[1/1] bg-white rounded-full border border-brand-light/50 relative overflow-hidden flex items-center justify-center p-12 group shadow-premium">
                            <div class="absolute inset-0 bg-gradient-to-br from-brand-red/5 via-transparent to-brand-dark/5 opacity-80"></div>
                            <div class="relative text-center">
                                <i class="ph-fill ph-diamonds-four text-[12rem] text-brand-red/10 animate-float"></i>
                                <div class="absolute inset-0 flex flex-col justify-center items-center">
                                    <span class="text-4xl font-black text-brand-dark leading-none">PREMIUM<br>LED</span>
                                    <div class="w-12 h-1 bg-brand-red mt-4 transition-all duration-500 group-hover:w-24"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Parallax Tag -->
                        <div class="absolute top-10 right-0 bg-white border border-brand-light p-6 shadow-glow rotate-12 reveal-up" style="transition-delay: 0.4s;">
                            <span class="text-brand-red font-black text-xl uppercase tracking-widest italic">ISO Certified</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- --- 5. CORE PILLARS (Interactive List) --- -->
        <section class="py-32 bg-white border-y border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="mb-24 reveal-up">
                    <h2 class="text-brand-red font-bold tracking-[0.3em] uppercase text-sm mb-6">Our DNA</h2>
                    <h3 class="text-6xl lg:text-8xl font-black text-brand-dark tracking-tighter">Core Pillars.</h3>
                </div>

                <div class="border-t-4 border-brand-dark">
                    <?php foreach($pillars as $pillar): ?>
                        <article class="group relative flex flex-col lg:flex-row items-start lg:items-center justify-between py-16 border-b border-brand-light/50 transition-all duration-700 hover:bg-brand-surface px-6 reveal-up hover-underline-anim">
                            <div class="flex items-center gap-12 w-full lg:w-6/12 mb-8 lg:mb-0 transition-transform duration-700 group-hover:translate-x-10">
                                <span class="text-5xl md:text-7xl font-black text-stroke-light group-hover:text-brand-red group-hover:text-stroke-none transition-all duration-500"><?= $pillar['id'] ?></span>
                                <h4 class="text-3xl md:text-4xl font-black text-brand-dark group-hover:text-brand-red transition-colors"><?= $pillar['title'] ?></h4>
                            </div>
                            <div class="w-full lg:w-5/12">
                                <p class="text-brand-slate text-xl md:text-2xl leading-relaxed font-medium">
                                    <?= $pillar['desc'] ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 6. THE JOURNEY (Timeline Attraction) --- -->
        <section class="py-32 bg-brand-surface relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="text-center mb-32 reveal-up">
                    <h3 class="text-5xl md:text-7xl font-black text-brand-dark tracking-tighter">Our Evolution.</h3>
                    <p class="mt-6 text-brand-red font-bold text-lg uppercase tracking-[0.4em]">Scaling Excellence</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-16 relative">
                    <!-- Progress line -->
                    <div class="hidden md:block absolute top-[2rem] left-0 w-full h-[2px] bg-gradient-to-r from-brand-light/20 via-brand-red/40 to-brand-light/20 z-0"></div>
                    
                    <?php foreach($journey as $index => $item): ?>
                        <div class="relative z-10 group reveal-up" style="transition-delay: <?= $index * 0.1 ?>s;">
                            <div class="w-16 h-16 bg-white border-2 border-brand-light rounded-full flex items-center justify-center mb-10 shadow-sm transition-all duration-500 group-hover:border-brand-red group-hover:scale-110 mx-auto md:mx-0">
                                <div class="w-4 h-4 bg-brand-slate rounded-full transition-all duration-500 group-hover:bg-brand-red group-hover:shadow-red-glow group-hover:scale-125"></div>
                            </div>
                            <div class="text-center md:text-left">
                                <span class="text-brand-red font-black text-4xl mb-4 block"><?= $item['year'] ?></span>
                                <h4 class="text-2xl font-black text-brand-dark mb-6 uppercase tracking-widest"><?= $item['title'] ?></h4>
                                <p class="text-brand-slate font-medium text-lg leading-relaxed"><?= $item['text'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 7. REDUCED, ELEGANT CTA --- -->
        <section class="py-24 relative bg-brand-dark overflow-hidden border-t-8 border-brand-red">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-brand-red/10 via-transparent to-transparent z-0 animate-pulse"></div>
            
            <div class="max-w-5xl mx-auto px-6 relative z-10 text-center">
                <h2 class="text-4xl md:text-7xl font-black text-white mb-8 tracking-tighter leading-tight reveal-up uppercase">
                    Architect your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8">Legacy.</span>
                </h2>
                <div class="reveal-up" style="transition-delay: 0.2s;">
                    <a href="index.php#contact" class="inline-flex items-center gap-4 bg-brand-red text-white px-12 py-5 font-black tracking-widest uppercase text-xs md:text-sm transition-all duration-500 hover:bg-white hover:text-brand-red shadow-red-glow">
                        Initiate Project <i class="ph ph-arrow-right text-lg"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= PREMIUM 5-COLUMN FOOTER (Exact Homepage Sync) ================= -->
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
                    <li><a href="index.php#products" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Outdoor Series</a></li>
                    <li><a href="index.php#products" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Indoor Series</a></li>
                    <li><a href="index.php#products" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Naked-Eye 3D</a></li>
                    <li><a href="index.php#products" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Vehicle Advertising</a></li>
                    <li><a href="index.php#products" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Industrial Grade</a></li>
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
                    <li><a href="about.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">About Us</a></li>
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
        // Smooth Glassmorphism Navbar Scroll Effect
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

        const mobileLinks = mobileMenu.querySelectorAll('a:not([href^="index.php#products"])');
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

        // ================= SCROLL REVEAL LOGIC =================
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) { 
                    entry.target.classList.add('visible'); 
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    </script>
<?php include 'includes/floating-contact.php'; ?>
</body>

</html>