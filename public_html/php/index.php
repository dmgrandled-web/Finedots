<?php
// --- Dynamic Content Arrays (SEO Optimized & Expandable) ---

$products = [
    [
        "id" => "01",
        "title" => "Outdoor Video Walls",
        "sub" => "P3, P4, P5, P6 Series",
        "desc" => "Ultra-bright, weatherproof LED displays engineered to captivate audiences in high-ambient light and harsh outdoor environments.",
        "icon" => "sun-horizon"
    ],
    [
        "id" => "02",
        "title" => "Indoor Video Walls",
        "sub" => "P2.5, P2, P1.8 Series",
        "desc" => "Seamless, high-refresh-rate screens delivering crystal-clear, bezel-free visual experiences for premium indoor corporate spaces.",
        "icon" => "monitor-play"
    ],
    [
        "id" => "03",
        "title" => "3D Video Walls",
        "sub" => "Immersive Tech",
        "desc" => "Next-generation naked-eye 3D LED technology that brings your advertising, architectural, and creative content to vivid life.",
        "icon" => "cube"
    ],
    [
        "id" => "04",
        "title" => "Vehicle Displays",
        "sub" => "Mobile Advertising",
        "desc" => "High-impact, vibration-resistant LED screens designed specifically for on-the-go commercial vehicle advertising.",
        "icon" => "car"
    ],
    [
        "id" => "05",
        "title" => "Industrial Panels",
        "sub" => "Heavy Duty",
        "desc" => "Ruggedized, high-contrast visual solutions built to withstand harsh manufacturing and industrial environments.",
        "icon" => "factory"
    ]
];

$solutions = [
    "School & College Corridors", "Luxury Malls & Retail", 
    "Jewellery Showrooms", "Highways & Traffic LED Displays", 
    "Theatre Lobbies", "Mobile Showrooms", 
    "Temple & Church Displays", "Hospital Wayfinding",
    "Digital Bus Route Boards", "Corporate Auditoriums",
    "Restaurant Menus", "Saloon Digital Mirrors"
];

$benefits = [
    ["title" => "Unmatched Clarity", "desc" => "Industry-leading pixel pitch and refresh rates for completely seamless viewing from any angle.", "icon" => "sparkle"],
    ["title" => "Weatherproof Build", "desc" => "IP65+ rated outdoor solutions engineered to withstand extreme temperatures, dust, and heavy rain.", "icon" => "shield-check"],
    ["title" => "Turnkey Solutions", "desc" => "Comprehensive service from structural engineering and custom manufacturing to installation.", "icon" => "wrench"],
    ["title" => "24/7 Reliability", "desc" => "Commercial-grade components rated for 100,000+ hours of continuous, flawless operation.", "icon" => "clock-counter-clockwise"]
];

$metrics = [
    ["value" => "100K+", "label" => "Hours Lifespan"],
    ["value" => "500+", "label" => "Installations"],
    ["value" => "4K/8K", "label" => "Ultra HD Ready"],
    ["value" => "0.1ms", "label" => "Response Time"]
];

// Trust & Knowledge Data Arrays
$reviews = [
    ["name" => "Ramesh Kumar", "role" => "Director, TechVision", "text" => "FineDots transformed our corporate auditorium. The P2.5 indoor LED wall is absolutely stunning. Flawless execution from start to finish.", "rating" => 5],
    ["name" => "Priya Sharma", "role" => "Operations Head, Grand Malls", "text" => "We installed multiple outdoor P4 screens. Despite heavy rains, they perform brilliantly. The team's post-installation support is unmatched.", "rating" => 5],
    ["name" => "Arun Desai", "role" => "Owner, Desai Jewellers", "text" => "The Highways & Traffic display they built for our showroom facade stops traffic. It's incredibly bright and the colors are perfectly calibrated.", "rating" => 5],
    ["name" => "Vikram Mehta", "role" => "Principal, Elite International", "text" => "The corridor LED screens provided by FineDots have completely modernized our campus communication. Crystal clear and highly reliable.", "rating" => 5],
];

$showcase = [
    ["title" => "Outdoor P3 Billboard Installation in Chennai", "duration" => "1:45 MIN", "videoId" => "LXb3EKWsInQ"],
    ["title" => "Indoor Auditorium LED Panel Calibration", "duration" => "2:10 MIN", "videoId" => "9Wv3-Z_mI1I"],
    ["title" => "Mobile Vehicle LED Display Setup & Tour", "duration" => "3:30 MIN", "videoId" => "jNQXAC9IVRw"],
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
    <title>Premium LED Video Walls & Commercial Displays | FineDots Visual Technology</title>
    <meta name="description" content="FineDots Visual Technology Pvt Ltd is India's premier manufacturer and integrator of high-definition Indoor, Outdoor, and 3D LED video walls. Get a quote today.">
    <meta name="keywords" content="LED video wall, outdoor LED display, indoor video wall manufacturer, 3D LED screen India, commercial digital displays, FineDots Visual Technology, Chennai LED screens, P3 LED, P2.5 LED panel">
    <meta name="author" content="FineDots Visual Technology Pvt Ltd">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="https://www.finedots.in/">

    <!-- Open Graph / Facebook Meta Tags -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Premium LED Video Walls | FineDots Visual Technology">
    <meta property="og:description" content="Transform your space with industry-leading digital display solutions, including Naked-Eye 3D screens and weatherproof outdoor billboards.">
    <meta property="og:url" content="https://www.finedots.in/">
    <meta property="og:site_name" content="FineDots Visual Technology">
    <meta property="og:image" content="https://www.finedots.in/assets/images/Logos/FineDots%20Logo.png">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Premium LED Video Walls | FineDots Visual Technology">
    <meta name="twitter:description" content="India's leading manufacturer of commercial LED displays, video walls, and visual technology solutions.">
    <meta name="twitter:image" content="https://www.finedots.in/assets/images/Logos/FineDots%20Logo.png">

    <!-- Schema.org JSON-LD for Advanced SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "FineDots Visual Technology Pvt Ltd",
      "image": "https://www.finedots.in/assets/images/Logos/FineDots%20Logo.png",
      "@id": "https://www.finedots.in/",
      "url": "https://www.finedots.in/",
      "telephone": "+910000000000",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Corporate Office Address",
        "addressLocality": "Chennai",
        "addressRegion": "Tamil Nadu",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 13.0827,
        "longitude": 80.2707
      },
      "sameAs": [
        "https://www.facebook.com/finedots",
        "https://www.instagram.com/finedots",
        "https://www.linkedin.com/company/finedots"
      ],
      "description": "Premium manufacturer and integrator of Indoor, Outdoor, and 3D LED Video Walls in India.",
      "slogan": "Way of Excellence"
    }
    </script>
    
    <!-- Tailwind CSS -->

    
    <!-- Phosphor Icons -->


    <!-- Tailwind Configuration -->
    

    <!-- Custom Fonts & Premium CSS Effects -->
    <style>
        /* Local Zoho Puvi Font Setup ONLY */
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Thin.ttf') format('truetype'); font-weight: 300; font-style: normal; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Regular.ttf') format('truetype'); font-weight: 400; font-style: normal; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Semibold.ttf') format('truetype'); font-weight: 600; font-style: normal; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Bold.ttf') format('truetype'); font-weight: 700; font-style: normal; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Extrabold.ttf') format('truetype'); font-weight: 800; font-style: normal; font-display: swap; }
        @font-face { font-family: 'Zoho Puvi'; src: url('assets/zoho puvi fonts/Zoho Puvi Black.ttf') format('truetype'); font-weight: 900; font-style: normal; font-display: swap; }

        body {
            background-color: #ffffff;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* 3-Color Brand Gradient for FineDots Text */
        .text-gradient-brand {
            background: linear-gradient(135deg, #111111 0%, #7b7a84 45%, #be0509 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
        }

        /* Ultra-Premium Glassmorphism Nav */
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(194, 194, 194, 0.2);
        }

        /* Abstract Background Lines */
        .bg-lines {
            background-image: repeating-linear-gradient(90deg, transparent, transparent 99px, rgba(194, 194, 194, 0.1) 99px, rgba(194, 194, 194, 0.1) 100px);
        }

        /* Smooth Floating Animation */
        @keyframes float-slow {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #fafafa; }
        ::-webkit-scrollbar-thumb { background: #c2c2c2; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }

        /* Typography Stroke Effect */
        .text-stroke-light {
            -webkit-text-stroke: 1px #c2c2c2;
            color: transparent;
        }
        .text-stroke-light:hover {
            -webkit-text-stroke: 1px #be0509;
            color: transparent;
            transition: all 0.3s ease;
        }

        .text-stroke-dark {
            -webkit-text-stroke: 1.5px #333;
            color: transparent;
        }
        .text-stroke-dark:hover {
            -webkit-text-stroke: 1.5px #fff;
            color: #fff;
            transition: all 0.3s ease;
        }
        
        /* Interactive List Item Underline Effect */
        .hover-underline-anim::after {
            content: '';
            position: absolute;
            width: 100%;
            transform: scaleX(0);
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #be0509;
            transform-origin: bottom right;
            transition: transform 0.5s cubic-bezier(0.86, 0, 0.07, 1);
        }
        .group:hover .hover-underline-anim::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }

        /* Continuous Marquee Animation */
        .animate-marquee { animation: marquee 35s linear infinite; }
        .group:hover .animate-marquee { animation-play-state: paused; }
        @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-50%); } }

        /* Auto-Scrolling Reviews Animation */
        .animate-scroll-left { animation: scroll-left 25s linear infinite; }
        .group:hover .animate-scroll-left { animation-play-state: paused; }
        @keyframes scroll-left { 0% { transform: translateX(0%); } 100% { transform: translateX(-100%); } }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white">

    <!-- ================= HEADER & NAVIGATION ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6" aria-label="Main Navigation">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                
                <!-- Logo & 3-Color Brand Gradient Name -->
                <a href="/" class="flex items-center gap-3 z-50" aria-label="FineDots Home">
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

                <!-- Desktop Links -->
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="/" class="text-brand-dark font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Home Page">Home</a>
                    
                    <a href="#about" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="About Us">About Us</a>

                    <div class="relative group py-2">
                        <button class="flex items-center gap-1 text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" aria-haspopup="true" aria-expanded="false">
                            Products <i class="ph ph-caret-down text-sm transition-transform duration-300 group-hover:-rotate-180"></i>
                        </button>
                        <div class="absolute top-full left-[-20px] mt-4 w-72 bg-white border border-brand-light/30 shadow-premium opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-4 group-hover:translate-y-0">
                            <div class="p-2">
                                <a href="#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Outdoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P3, P4, P5, P6 Series</p>
                                </a>
                                <a href="#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">Indoor Video Walls</p>
                                    <p class="text-brand-slate text-xs mt-1">P2.5, P2, P1.8 Series</p>
                                </a>
                                <a href="#products" class="block p-4 hover:bg-brand-surface transition-colors">
                                    <p class="text-brand-dark font-bold">3D & Special Displays</p>
                                    <p class="text-brand-slate text-xs mt-1">Immersive Experiences</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="#solutions" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="View Case Studies">Solutions</a>
                    <a href="#downloads" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Download Brochures">Downloads</a>
                </div>

                <!-- Actions -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="#join" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-dark transition-colors duration-300">Join Us</a>
                    <a href="#signin" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300">Sign In</a>
                    <a href="#contact" class="bg-brand-dark text-white px-8 py-3.5 rounded-none font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow">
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
                <a href="/" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Home</a>
                <a href="#about" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">About Us</a>
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                
                <div class="w-full">
                    <button id="mobile-products-btn" class="flex justify-between items-center w-full text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">
                        Products <i class="ph ph-caret-down text-xl transition-transform duration-300" id="mobile-products-icon"></i>
                    </button>
                    <div id="mobile-products-submenu" class="hidden flex-col pl-4 mt-4 space-y-4 border-l-2 border-brand-red">
                        <a href="#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Outdoor Video Walls</a>
                        <a href="#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Indoor Video Walls</a>
                        <a href="#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">3D & Commercial</a>
                        <a href="#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Vehicle Advertising</a>
                        <a href="#products" class="text-lg font-bold text-brand-slate hover:text-brand-dark">Industrial Displays</a>
                    </div>
                </div>
                
                <div class="h-px w-full bg-brand-light/30 my-2"></div>
                <a href="#solutions" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Solutions</a>
                <a href="#trust" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Knowledge Base</a>
                <a href="#downloads" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Downloads</a>
                <a href="#join" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Join Us</a>
                <a href="#signin" class="text-2xl font-extrabold text-brand-red hover:text-brand-dark transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main>
        
        <!-- --- 1. HERO SECTION --- -->
        <section class="relative min-h-screen flex items-center pt-32 pb-20 overflow-hidden bg-brand-surface bg-lines">
            <div class="absolute top-1/4 right-[-10%] w-[60vw] h-[60vw] max-w-[800px] max-h-[800px] border-[1px] border-brand-red/20 rounded-full flex items-center justify-center animate-float-slow pointer-events-none">
                <div class="w-[70%] h-[70%] border-[1px] border-brand-red/30 rounded-full flex items-center justify-center">
                    <div class="w-[50%] h-[50%] bg-gradient-to-tr from-brand-red/5 to-brand-red/20 rounded-full blur-3xl"></div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <div class="max-w-4xl">
                    <div class="overflow-hidden mb-6">
                        <p class="text-brand-red font-bold text-sm tracking-[0.3em] uppercase">
                            FineDots Visual Technology
                        </p>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl lg:text-[7rem] font-black leading-[1] md:leading-[0.95] tracking-tighter text-brand-dark mb-10">
                        Visual <br>
                        <span class="text-brand-slate">Excellence.</span><br>
                        <span class="text-brand-red relative inline-block mt-2">
                            Redefined.
                        </span>
                    </h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10 items-end">
                        <h2 class="text-lg md:text-2xl text-brand-slate font-medium leading-relaxed">
                            Pioneering the future of digital display with ultra-premium LED Video Walls, Naked-eye 3D screens, and immersive commercial signage.
                        </h2>
                        
                        <div class="flex items-center gap-6 md:justify-end">
                            <a href="#about" aria-label="Scroll to About Section" class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-brand-red text-white flex items-center justify-center text-xl md:text-2xl hover:scale-110 hover:shadow-glow transition-all duration-300">
                                <i class="ph ph-arrow-down-right"></i>
                            </a>
                            <span class="text-brand-dark font-bold text-xs md:text-sm uppercase tracking-widest">Explore<br>Portfolio</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- --- 2. IMPACT METRICS --- -->
        <section class="py-16 md:py-20 bg-white border-y border-brand-light/20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-10 lg:divide-x divide-brand-light/30">
                    <?php foreach($metrics as $index => $metric): ?>
                        <div class="lg:px-6 <?= $index === 0 ? 'lg:pl-0' : '' ?>">
                            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark mb-2"><?= $metric['value'] ?></h3>
                            <p class="text-brand-slate font-bold text-xs md:text-sm tracking-widest uppercase"><?= $metric['label'] ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 3. ABOUT US --- -->
        <section id="about" class="py-24 md:py-32 bg-brand-surface relative overflow-hidden border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end mb-16 md:mb-20 gap-8 lg:gap-10">
                    <div class="max-w-3xl">
                        <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-xs md:text-sm mb-6 flex items-center gap-3">
                            <span class="w-8 h-px bg-brand-red"></span> Who We Are
                        </h2>
                        <h3 class="text-3xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter leading-[1.1]">
                            We don't just build screens.<br>We craft <span class="text-gradient-brand">digital architecture.</span>
                        </h3>
                    </div>
                    <div class="max-w-md">
                        <p class="text-base md:text-lg text-brand-slate font-medium leading-relaxed">
                            FineDots Visual Technology Pvt Ltd is India's premier manufacturer and integrator of cutting-edge LED Video Walls and massive digital billboards. We merge robust engineering with visual brilliance.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                    <article class="bg-white p-8 md:p-10 rounded-[2rem] border border-brand-light/40 hover:border-brand-red/50 transition-colors group">
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-brand-surface rounded-full flex items-center justify-center shadow-sm mb-6 md:mb-8 text-brand-dark group-hover:text-brand-red group-hover:scale-110 transition-all">
                            <i class="ph-fill ph-cpu text-xl md:text-2xl"></i>
                        </div>
                        <h4 class="text-xl md:text-2xl font-black text-brand-dark mb-4">Precision Engineering</h4>
                        <p class="text-brand-slate font-medium leading-relaxed text-sm md:text-base">Robust hardware built for extreme weather, 24/7 operation, and zero-downtime environments across commercial sectors.</p>
                    </article>
                    
                    <article class="bg-brand-dark p-8 md:p-10 rounded-[2rem] border border-brand-dark hover:border-brand-red/50 transition-colors group relative overflow-hidden">
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-brand-red/20 to-transparent z-0"></div>
                        <div class="relative z-10">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-brand-red rounded-full flex items-center justify-center shadow-glow mb-6 md:mb-8 text-white group-hover:scale-110 transition-all">
                                <i class="ph-fill ph-eye text-xl md:text-2xl"></i>
                            </div>
                            <h4 class="text-xl md:text-2xl font-black text-white mb-4">Visual Brilliance</h4>
                            <p class="text-brand-light font-medium leading-relaxed text-sm md:text-base">From ultra-fine pixel pitch indoor panels to awe-inspiring, immersive naked-eye 3D commercial environments.</p>
                        </div>
                    </article>
                    
                    <article class="bg-white p-8 md:p-10 rounded-[2rem] border border-brand-light/40 hover:border-brand-red/50 transition-colors group">
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-brand-surface rounded-full flex items-center justify-center shadow-sm mb-6 md:mb-8 text-brand-dark group-hover:text-brand-red group-hover:scale-110 transition-all">
                            <i class="ph-fill ph-wrench text-xl md:text-2xl"></i>
                        </div>
                        <h4 class="text-xl md:text-2xl font-black text-brand-dark mb-4">Turnkey Integration</h4>
                        <p class="text-brand-slate font-medium leading-relaxed text-sm md:text-base">End-to-end service including structural design, custom manufacturing, seamless deployment, and smart cloud management.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- --- 4. TRUST & KNOWLEDGE BASE SECTION --- -->
        <section id="trust" class="py-24 md:py-32 bg-white relative overflow-hidden border-b border-brand-light/30">
            <div class="absolute top-10 left-[-2%] text-[8rem] md:text-[15rem] font-black text-brand-light/10 pointer-events-none select-none z-0">
                TRUST.
            </div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                
                <div class="mb-16 md:mb-20 text-center max-w-3xl mx-auto">
                    <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-xs md:text-sm mb-4">Proven Excellence</h2>
                    <h3 class="text-3xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter mb-4 md:mb-6">Client Trust & Insights.</h3>
                    <p class="text-base md:text-lg text-brand-slate font-medium">See why top brands across India choose FineDots for their most critical visual installations, and explore our technology in action.</p>
                </div>

                <!-- Google Reviews Auto-Moving Marquee with "Red Touch" -->
                <div class="flex overflow-hidden group mb-20 md:mb-28 relative">
                    <div class="flex shrink-0 animate-scroll-left gap-8 md:gap-12 pr-8 md:pr-12">
                        <?php foreach($reviews as $review): ?>
                            <article class="w-[85vw] md:w-[400px] lg:w-[450px] relative flex flex-col justify-between bg-white border border-brand-light/30 shadow-sm p-8 rounded-[1.5rem] hover:shadow-red-glow hover:border-brand-red transition-all duration-300">
                                <div class="absolute top-0 left-6 w-12 h-1.5 bg-brand-red/60 group-hover:w-3/4 group-hover:bg-brand-red transition-all duration-500 rounded-b-full"></div>
                                
                                <div class="pt-2 flex-grow">
                                    <div class="flex items-center gap-1 mb-6 text-brand-red" aria-label="<?= $review['rating'] ?> Star Rating">
                                        <?php for($i=0; $i<$review['rating']; $i++): ?>
                                            <i class="ph-fill ph-star text-xl md:text-2xl drop-shadow-sm"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-base md:text-lg text-brand-dark font-medium leading-relaxed mb-8 italic">"<?= $review['text'] ?>"</p>
                                </div>
                                
                                <div class="mt-auto border-t border-brand-light/40 pt-6">
                                    <div class="flex justify-between items-end">
                                        <div>
                                            <h4 class="text-brand-dark font-black text-base md:text-lg"><?= $review['name'] ?></h4>
                                            <p class="text-brand-slate text-[10px] md:text-xs font-bold uppercase tracking-widest mt-1"><?= $review['role'] ?></p>
                                        </div>
                                        <div class="flex items-center gap-1 bg-brand-surface px-3 py-1.5 rounded-full border border-brand-red/20 shadow-sm" title="Verified by Google">
                                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Icon" class="h-4 w-4">
                                            <span class="text-[9px] md:text-[10px] font-bold text-brand-red uppercase tracking-wider">Verified</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <!-- Duplicate for infinite loop -->
                    <div class="flex shrink-0 animate-scroll-left gap-8 md:gap-12 pr-8 md:pr-12" aria-hidden="true">
                        <?php foreach($reviews as $review): ?>
                            <article class="w-[85vw] md:w-[400px] lg:w-[450px] relative flex flex-col justify-between bg-white border border-brand-light/30 shadow-sm p-8 rounded-[1.5rem] hover:shadow-red-glow hover:border-brand-red transition-all duration-300">
                                <div class="absolute top-0 left-6 w-12 h-1.5 bg-brand-red/60 group-hover:w-3/4 group-hover:bg-brand-red transition-all duration-500 rounded-b-full"></div>
                                
                                <div class="pt-2 flex-grow">
                                    <div class="flex items-center gap-1 mb-6 text-brand-red" aria-label="<?= $review['rating'] ?> Star Rating">
                                        <?php for($i=0; $i<$review['rating']; $i++): ?>
                                            <i class="ph-fill ph-star text-xl md:text-2xl drop-shadow-sm"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-base md:text-lg text-brand-dark font-medium leading-relaxed mb-8 italic">"<?= $review['text'] ?>"</p>
                                </div>
                                
                                <div class="mt-auto border-t border-brand-light/40 pt-6">
                                    <div class="flex justify-between items-end">
                                        <div>
                                            <h4 class="text-brand-dark font-black text-base md:text-lg"><?= $review['name'] ?></h4>
                                            <p class="text-brand-slate text-[10px] md:text-xs font-bold uppercase tracking-widest mt-1"><?= $review['role'] ?></p>
                                        </div>
                                        <div class="flex items-center gap-1 bg-brand-surface px-3 py-1.5 rounded-full border border-brand-red/20 shadow-sm" title="Verified by Google">
                                            <img loading="lazy" decoding="async" src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Icon" class="h-4 w-4">
                                            <span class="text-[9px] md:text-[10px] font-bold text-brand-red uppercase tracking-wider">Verified</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Video / Knowledge Showcase Box (YouTube Focus) -->
                <div class="bg-brand-surface rounded-[2rem] p-6 md:p-12 border border-brand-light/40 shadow-premium">
                    
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-8 md:mb-10">
                        <div>
                            <h3 class="text-2xl md:text-3xl font-black text-brand-dark tracking-tighter flex items-center gap-3">
                                <i class="ph-fill ph-youtube-logo text-brand-red text-4xl"></i> YouTube Showcase
                            </h3>
                            <p class="text-brand-slate mt-2 font-medium text-sm md:text-base">Watch our high-definition 4K LED panels in action.</p>
                        </div>
                        <a href="https://www.youtube.com" target="_blank" class="inline-flex items-center gap-2 text-brand-red font-bold uppercase tracking-widest text-xs md:text-sm hover:text-brand-dark transition-colors pb-1 border-b-2 border-brand-red">
                            Subscribe to Channel <i class="ph ph-arrow-right text-lg"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                        <!-- Main Featured YouTube Video Embed -->
                        <div class="lg:col-span-8 relative rounded-[1.5rem] md:rounded-[2rem] overflow-hidden bg-brand-dark aspect-video shadow-lg">
                            <iframe 
                                id="main-video-player"
                                class="absolute inset-0 w-full h-full" 
                                src="https://www.youtube.com/embed/LXb3EKWsInQ?autoplay=0&rel=0&modestbranding=1" 
                                title="FineDots Featured YouTube Video" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                            
                            <!-- Video Title Overlay for Main Player -->
                            <div class="absolute bottom-0 left-0 w-full p-4 md:p-8 bg-gradient-to-t from-black/90 to-transparent z-10 pointer-events-none">
                                <h4 id="main-video-title" class="text-lg md:text-3xl font-black text-white leading-tight transition-all duration-300">Outdoor P3 Billboard Installation in Chennai</h4>
                                <p id="main-video-duration" class="text-brand-light font-medium mt-2 md:mt-3 flex items-center gap-2 text-xs md:text-sm">
                                    <i class="ph-fill ph-clock text-brand-red"></i> 1:45 MIN WATCH
                                </p>
                            </div>
                        </div>

                        <!-- Side YouTube Playlist Grid -->
                        <div class="lg:col-span-4 flex flex-col justify-between gap-4">
                            <?php foreach($showcase as $item): ?>
                                <article 
                                    onclick="switchMainVideo('<?= $item['videoId'] ?>', '<?= htmlspecialchars($item['title']) ?>', '<?= $item['duration'] ?>')"
                                    class="flex items-center gap-4 p-3 md:p-4 rounded-[1rem] md:rounded-[1.5rem] bg-white border border-brand-light/30 hover:border-brand-red/50 hover:bg-brand-surface transition-all duration-300 cursor-pointer group h-full">
                                    
                                    <div class="w-20 md:w-28 aspect-video bg-brand-dark rounded-lg md:rounded-xl relative overflow-hidden flex-shrink-0">
                                        <div class="absolute inset-0 bg-gradient-to-br from-brand-slate/40 to-[#282828] group-hover:scale-110 transition-transform duration-500"></div>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <i class="ph-fill ph-youtube-logo text-2xl md:text-3xl text-brand-red/80 group-hover:text-brand-red transition-colors"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col justify-center">
                                        <h5 class="font-bold text-brand-dark text-xs md:text-sm leading-snug group-hover:text-brand-red transition-colors"><?= $item['title'] ?></h5>
                                        <p class="text-[9px] md:text-[10px] text-brand-slate font-bold uppercase tracking-[0.1em] mt-1 md:mt-2 flex items-center gap-1">
                                            <i class="ph-fill ph-play-circle text-brand-red"></i> <?= $item['duration'] ?>
                                        </p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- --- 5. PRODUCTS: EDITORIAL LIST LAYOUT --- -->
        <section id="products" class="py-24 md:py-32 relative bg-brand-surface border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="mb-16 md:mb-20">
                    <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-xs md:text-sm mb-4">Our Engineering</h2>
                    <h3 class="text-4xl md:text-5xl lg:text-7xl font-black text-brand-dark tracking-tighter">Product Systems.</h3>
                </div>

                <div class="border-t-2 border-brand-dark">
                    <?php foreach($products as $product): ?>
                        <article class="group relative flex flex-col lg:flex-row items-start lg:items-center justify-between py-10 md:py-12 border-b border-brand-light/50 transition-all duration-500 hover:bg-white cursor-pointer hover-underline-anim">
                            <div class="flex items-center gap-6 md:gap-8 w-full lg:w-5/12 mb-6 lg:mb-0 lg:pl-4 transition-transform duration-500 group-hover:translate-x-4">
                                <span class="text-3xl md:text-4xl lg:text-5xl font-black text-stroke-light"><?= $product['id'] ?></span>
                                <div>
                                    <h4 class="text-2xl md:text-3xl lg:text-4xl font-black text-brand-dark group-hover:text-brand-red transition-colors"><?= $product['title'] ?></h4>
                                    <p class="text-brand-slate font-bold text-xs md:text-sm tracking-wider uppercase mt-1 md:mt-2"><?= $product['sub'] ?></p>
                                </div>
                            </div>
                            <div class="w-full lg:w-5/12 mb-6 lg:mb-0">
                                <p class="text-brand-slate text-base md:text-lg leading-relaxed font-medium group-hover:text-brand-dark transition-colors">
                                    <?= $product['desc'] ?>
                                </p>
                            </div>
                            <div class="w-full lg:w-2/12 flex lg:justify-end lg:pr-8">
                                <div class="w-12 h-12 md:w-16 md:h-16 rounded-full border border-brand-light flex items-center justify-center bg-white group-hover:bg-brand-red group-hover:border-brand-red transition-all duration-500">
                                    <i class="ph ph-arrow-up-right text-xl md:text-2xl text-brand-dark group-hover:text-white transition-colors"></i>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 6. FEATURES: STICKY SCROLL LAYOUT --- -->
        <section class="py-24 md:py-32 bg-white relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                    <div class="lg:col-span-5 lg:sticky lg:top-32">
                        <h2 class="text-brand-red font-bold tracking-[0.2em] uppercase text-xs md:text-sm mb-4">The FineDots Standard</h2>
                        <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter leading-[1.1] mb-6 md:mb-8">
                            Engineered Without Compromise.
                        </h3>
                        <p class="text-base md:text-xl text-brand-slate font-medium leading-relaxed mb-8">
                            We don't just assemble screens; we engineer complete visual environments built to withstand time, weather, and the demands of modern advertising.
                        </p>
                    </div>

                    <div class="lg:col-span-7 space-y-16 md:space-y-20 mt-8 lg:mt-0">
                        <?php foreach($benefits as $index => $benefit): ?>
                            <article class="relative pl-12 md:pl-20">
                                <div class="absolute left-0 top-0 bottom-[-4rem] md:bottom-[-5rem] w-[1px] bg-brand-light/50"></div>
                                <div class="absolute left-[-20px] md:left-[-24px] top-0 w-10 h-10 md:w-12 md:h-12 bg-brand-surface border border-brand-light flex items-center justify-center rounded-full text-brand-red shadow-sm z-10">
                                    <i class="ph-fill ph-<?= $benefit['icon'] ?> text-lg md:text-xl"></i>
                                </div>
                                <h4 class="text-2xl md:text-3xl font-black text-brand-dark mb-3 md:mb-4"><?= $benefit['title'] ?></h4>
                                <p class="text-brand-slate text-base md:text-xl leading-relaxed"><?= $benefit['desc'] ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- --- 7. RUNNING WORDS MARQUEE --- -->
        <section class="py-12 md:py-16 bg-brand-dark overflow-hidden border-b-4 border-brand-red" aria-hidden="true">
            <div class="relative flex overflow-x-hidden group">
                <div class="animate-marquee whitespace-nowrap flex items-center space-x-8 md:space-x-12 px-6">
                    <?php 
                    $marqueeWords = ["INNOVATION", "BRILLIANCE", "PRECISION", "EXCELLENCE", "IMPACT", "TECHNOLOGY"];
                    $marqueeItems = array_merge($marqueeWords, $marqueeWords, $marqueeWords);
                    foreach($marqueeItems as $word): 
                    ?>
                        <span class="text-4xl md:text-5xl lg:text-7xl font-black text-transparent text-stroke-dark cursor-default">
                            <?= $word ?>
                        </span>
                        <i class="ph-fill ph-asterisk text-brand-red text-2xl md:text-3xl"></i>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- --- 8. LIMITLESS APPLICATIONS (Editorial Grid) --- -->
        <section id="solutions" class="py-24 md:py-32 bg-brand-surface border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="mb-16 md:mb-24 flex flex-col md:flex-row items-start md:items-end justify-between border-b-2 border-brand-dark pb-6 md:pb-8 gap-6">
                    <div>
                        <h3 class="text-3xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter">Limitless Applications.</h3>
                        <p class="text-base md:text-xl text-brand-slate mt-4">Transforming spaces across industries with bespoke LED integrations.</p>
                    </div>
                    <a href="#contact" class="inline-flex items-center gap-2 text-brand-red font-bold uppercase tracking-widest text-sm hover:text-brand-dark transition-colors">
                        View Case Studies <i class="ph ph-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-12 lg:gap-x-16 gap-y-8 md:gap-y-10">
                    <?php foreach($solutions as $solution): ?>
                        <article class="group flex items-center justify-between pb-3 md:pb-4 border-b border-brand-light/50 hover:border-brand-red transition-colors duration-300 cursor-pointer">
                            <h4 class="text-lg md:text-xl font-bold text-brand-dark group-hover:text-brand-red transition-colors duration-300">
                                <?= $solution ?>
                            </h4>
                            <i class="ph ph-arrow-up-right text-brand-light group-hover:text-brand-red text-lg md:text-xl transition-all duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                        </article>
                    <?php endforeach; ?>
                </div>
                
            </div>
        </section>

        <!-- --- 9. CTA SECTION --- -->
        <section class="py-32 md:py-40 relative bg-brand-dark overflow-hidden">
            <div class="absolute inset-0 bg-brand-red opacity-10 mix-blend-color-dodge z-0" style="background-image: radial-gradient(circle at center, #be0509 0%, transparent 70%);"></div>
            
            <div class="max-w-5xl mx-auto px-6 relative z-10 text-center">
                <h2 class="text-4xl md:text-6xl lg:text-8xl font-black text-white mb-6 md:mb-8 tracking-tighter leading-[1] md:leading-[0.9]">
                    Ready to command <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-brand-light to-brand-slate">attention?</span>
                </h2>
                <p class="text-base md:text-xl text-brand-light mb-12 md:mb-16 font-medium max-w-2xl mx-auto">Partner with India's leading visual technology experts. Let's build something extraordinary together.</p>
                
                <div class="flex flex-col sm:flex-row justify-center items-center gap-6 md:gap-8">
                    <a href="#contact" class="w-full sm:w-auto bg-brand-red text-white px-10 md:px-12 py-4 md:py-5 rounded-none font-black tracking-widest uppercase text-xs md:text-sm transition-all duration-300 hover:bg-white hover:text-brand-red shadow-[0_0_40px_rgba(190,5,9,0.5)]">
                        Initiate Project
                    </a>
                </div>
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
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Outdoor Series</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Indoor Series</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Naked-Eye 3D</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Vehicle Advertising</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Industrial Grade</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Solutions</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">School & Education</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Luxury Retail & Malls</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Temple & Church</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Corporate Auditoriums</a></li>
                    <li><a href="#" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Theatre & Hospitality</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-dark font-black mb-5 md:mb-6 uppercase tracking-widest text-xs md:text-sm border-l-2 border-brand-red pl-3">Company</h4>
                <ul class="space-y-3 md:space-y-4">
                    <li><a href="#about" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">About Us</a></li>
                    <li><a href="#solutions" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Case Studies</a></li>
                    <li><a href="#downloads" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Downloads</a></li>
                    <li><a href="#join" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Join Our Team</a></li>
                    <li><a href="#signin" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors font-bold">Sign In</a></li>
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

        // ================= VIDEO SWITCHER LOGIC =================
        function switchMainVideo(videoId, title, duration) {
            const player = document.getElementById('main-video-player');
            const titleEl = document.getElementById('main-video-title');
            const durationEl = document.getElementById('main-video-duration');
            
            // Fade out effect
            titleEl.style.opacity = '0';
            durationEl.style.opacity = '0';
            
            setTimeout(() => {
                // Change Video Src
                player.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
                
                // Change Texts
                titleEl.textContent = title;
                durationEl.innerHTML = `<i class="ph-fill ph-clock text-brand-red"></i> ${duration} WATCH`;
                
                // Fade in effect
                titleEl.style.opacity = '1';
                durationEl.style.opacity = '1';
            }, 300);

            // Scroll to video player if on mobile
            if (window.innerWidth < 768) {
                document.getElementById('trust').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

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

        const mobileLinks = mobileMenu.querySelectorAll('a:not([href^="#products-toggle"])');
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