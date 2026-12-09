<?php
// SEO Meta Variables
$pageTitle = "Careers & Workspace | Join FineDots Visual Technology";
$pageDesc = "Launch your career in visual technology. Explore our innovative workspace, continuous learning culture, open positions, and candidate portal at FineDots.";
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">
    
    <title><?= $pageTitle ?></title>
    <meta name="description" content="<?= $pageDesc ?>">
    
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

        /* --- UNIQUE ANIMATIONS & LAYOUTS FOR JOIN US --- */
        .animate-on-scroll { opacity: 0; transform: translateY(40px); transition: all 0.8s cubic-bezier(0.165, 0.84, 0.44, 1); }
        .animate-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        
        /* Grid Backgrounds */
        .tech-grid-dark {
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .tech-grid-light {
            background-image: radial-gradient(#d1d1d1 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Bento Box Hover Effects */
        .bento-item { transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.5s ease; }
        .bento-item:hover { transform: scale(0.98); box-shadow: inset 0 0 0 2px #be0509; }
        .bento-item img { transition: transform 1s ease; }
        .bento-item:hover img { transform: scale(1.08); }

        /* Text Marquee */
        .marquee-container { display: flex; width: 200%; animation: scrollText 20s linear infinite; }
        @keyframes scrollText { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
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
                    
                    <a href="downloads.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300" title="Download Brochures">Downloads</a>
                </div>

                <div class="hidden lg:flex items-center space-x-6">
                    <!-- Active state indicator on "Join Us" -->
                    <a href="join.php" class="text-brand-dark font-black text-sm tracking-widest uppercase transition-colors duration-300 border-b-2 border-brand-red pb-1">Join Us</a>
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
                <a href="downloads.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Downloads</a>
                
                <!-- Mobile Active State for Join Us -->
                <a href="join.php" class="text-2xl font-extrabold text-brand-red transition-colors">Join Us</a>
                
                <a href="index.php#signin" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="index.php#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- --- THE LAUNCHPAD HERO (Massive Typography & Abstract Layout) --- -->
        <section class="relative min-h-screen pt-32 pb-20 flex items-center bg-[#0a0a0a] overflow-hidden">
            <!-- Tech Grid & Gradients -->
            <div class="absolute inset-0 tech-grid-dark opacity-40 z-0"></div>
            <div class="absolute top-[-20%] left-[-10%] w-[60vw] h-[60vw] bg-brand-red/20 rounded-full blur-[120px] pointer-events-none z-0"></div>
            
            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    
                    <div class="lg:col-span-8 animate-on-scroll">
                        <div class="inline-flex items-center gap-3 px-5 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-red"></span>
                            </span>
                            <span class="text-white font-bold text-xs tracking-[0.25em] uppercase">Join The Revolution</span>
                        </div>
                        <h1 class="text-5xl md:text-7xl lg:text-[7.5rem] font-black text-white tracking-tighter leading-[0.85] mb-8 uppercase">
                            Not A Job.<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-[#ff4d4d] to-white block mt-2">A Launchpad.</span>
                        </h1>
                        <p class="text-lg md:text-2xl text-brand-light font-medium max-w-2xl leading-relaxed border-l-4 border-brand-red pl-6">
                            We don't do cubicles. We build ecosystems for innovators. Step into a high-octane environment where LED engineering meets continuous learning.
                        </p>
                    </div>
                    
                    <div class="lg:col-span-4 hidden lg:block animate-on-scroll delay-200">
                        <div class="relative w-full aspect-[3/4] bg-white/5 backdrop-blur-xl border border-white/10 rounded-[2.5rem] p-8 flex flex-col justify-end overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.5)]">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-brand-red/30 blur-[40px]"></div>
                            <i class="ph-duotone ph-rocket-launch text-white/10 text-[10rem] absolute top-10 right-[-20px] transform -rotate-12"></i>
                            
                            <h3 class="text-white font-black text-3xl leading-tight relative z-10 mb-2">Build <br>The Future.</h3>
                            <p class="text-white/60 font-medium text-sm relative z-10">Discover your learning laboratory below.</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex flex-col items-center gap-3 opacity-50 animate-bounce">
                <span class="text-white text-[10px] uppercase tracking-widest font-bold">Discover</span>
                <div class="w-[1px] h-12 bg-gradient-to-b from-white to-transparent"></div>
            </div>
        </section>

        <!-- --- THE WORKSPACE MANIFESTO (Premium Bento Grid) --- -->
        <section class="py-24 md:py-36 bg-brand-surface tech-grid-light relative">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="text-center mb-16 md:mb-24 animate-on-scroll">
                    <h2 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter leading-tight">
                        An Engineering <br>Playground.
                    </h2>
                    <p class="text-brand-slate font-medium text-lg mt-6 max-w-2xl mx-auto">
                        Forget traditional corporate structures. Our workspace is designed entirely around rapid learning, cross-disciplinary collaboration, and hands-on LED hardware mastery.
                    </p>
                </div>

                <!-- Bento Box Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[250px] md:auto-rows-[300px]">
                    
                    <!-- Box 1: Large Feature (Learning Lab) -->
                    <div class="bento-item md:col-span-2 md:row-span-2 bg-brand-dark rounded-[2rem] overflow-hidden relative group animate-on-scroll">
                        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80" alt="Lab" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-luminosity">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#000] via-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-8 md:p-10 w-full z-10">
                            <div class="w-12 h-12 bg-brand-red rounded-full flex items-center justify-center text-white mb-6">
                                <i class="ph-bold ph-flask text-2xl"></i>
                            </div>
                            <h3 class="text-3xl md:text-4xl font-black text-white mb-3 leading-tight">The Ultimate <br>Learning Lab.</h3>
                            <p class="text-brand-light font-medium text-sm md:text-base pr-8">Get your hands on the latest NovaStar control systems, naked-eye 3D mapping software, and high-refresh micro-LED hardware. We learn by building.</p>
                        </div>
                    </div>

                    <!-- Box 2: High Contrast Accent -->
                    <div class="bento-item md:col-span-2 md:row-span-1 bg-brand-red rounded-[2rem] overflow-hidden relative flex items-center p-8 md:p-10 animate-on-scroll delay-100">
                        <!-- Abstract Pattern -->
                        <div class="absolute right-0 top-0 w-1/2 h-full opacity-20" style="background-image: radial-gradient(white 2px, transparent 2px); background-size: 15px 15px;"></div>
                        <div class="relative z-10 w-full flex justify-between items-center">
                            <div>
                                <h3 class="text-2xl md:text-3xl font-black text-white mb-2">Mentorship DNA</h3>
                                <p class="text-white/80 font-medium text-sm max-w-xs">Work shoulder-to-shoulder with industry veterans. No silos, just open collaboration.</p>
                            </div>
                            <i class="ph-duotone ph-users-three text-white text-6xl opacity-80 hidden sm:block"></i>
                        </div>
                    </div>

                    <!-- Box 3: Technical Focus -->
                    <div class="bento-item md:col-span-1 md:row-span-1 bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between animate-on-scroll delay-200">
                        <i class="ph-duotone ph-cpu text-brand-dark text-5xl"></i>
                        <div>
                            <h3 class="text-xl font-black text-brand-dark mb-1">Deep Tech</h3>
                            <p class="text-brand-slate text-xs font-bold uppercase tracking-widest">Hardware & Software</p>
                        </div>
                    </div>

                    <!-- Box 4: Impact Focus -->
                    <div class="bento-item md:col-span-1 md:row-span-1 bg-white border border-brand-light/40 rounded-[2rem] p-8 flex flex-col justify-between animate-on-scroll delay-300">
                        <i class="ph-duotone ph-globe-hemisphere-west text-brand-dark text-5xl"></i>
                        <div>
                            <h3 class="text-xl font-black text-brand-dark mb-1">Global Impact</h3>
                            <p class="text-brand-slate text-xs font-bold uppercase tracking-widest">Massive Installations</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- --- THE ENGINEERING DNA (Sticky Scroll Layout) --- -->
        <section class="py-24 md:py-36 bg-white relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                <div class="flex flex-col lg:flex-row gap-16 lg:gap-24 items-start">
                    <!-- Sticky Left Column -->
                    <div class="lg:w-1/3 lg:sticky lg:top-32 animate-on-scroll">
                        <h2 class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase mb-4">Our DNA</h2>
                        <h3 class="text-4xl md:text-5xl font-black text-brand-dark tracking-tighter leading-[1.1] mb-6">
                            How we <br>accelerate <br>your growth.
                        </h3>
                        <p class="text-brand-slate font-medium leading-relaxed">
                            A career at FineDots is measured in the skills you acquire and the impact you create. This is how we ensure you are always moving forward.
                        </p>
                    </div>

                    <!-- Scrolling Right Column -->
                    <div class="lg:w-2/3 space-y-12 md:space-y-20 relative">
                        <!-- Vertical Tracking Line -->
                        <div class="absolute left-6 md:left-8 top-0 bottom-0 w-[2px] bg-brand-light/30 z-0"></div>

                        <!-- DNA Point 1 -->
                        <div class="relative z-10 flex gap-6 md:gap-10 group animate-on-scroll">
                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-red group-hover:text-brand-red group-hover:bg-brand-surface transition-all duration-500 bg-white">
                                01
                            </div>
                            <div class="pt-2 md:pt-4">
                                <h4 class="text-2xl md:text-3xl font-black text-brand-dark mb-4 group-hover:text-brand-red transition-colors">Continuous Upskilling</h4>
                                <p class="text-brand-slate md:text-lg font-medium leading-relaxed">We sponsor advanced technical certifications and host weekly deep-dives into the latest visual technologies. If there is a new standard in LED processing, you will be the first to master it.</p>
                            </div>
                        </div>

                        <!-- DNA Point 2 -->
                        <div class="relative z-10 flex gap-6 md:gap-10 group animate-on-scroll">
                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-dark group-hover:text-brand-dark group-hover:bg-brand-surface transition-all duration-500 bg-white">
                                02
                            </div>
                            <div class="pt-2 md:pt-4">
                                <h4 class="text-2xl md:text-3xl font-black text-brand-dark mb-4 group-hover:text-brand-dark transition-colors">Cross-Pollination</h4>
                                <p class="text-brand-slate md:text-lg font-medium leading-relaxed">Structural engineers collaborate directly with software developers and creative strategists. This exposure prevents tunnel vision and builds well-rounded technology leaders.</p>
                            </div>
                        </div>

                        <!-- DNA Point 3 -->
                        <div class="relative z-10 flex gap-6 md:gap-10 group animate-on-scroll">
                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-white border-2 border-brand-light flex items-center justify-center font-black text-brand-light text-xl md:text-2xl flex-shrink-0 group-hover:border-brand-red group-hover:text-brand-red group-hover:bg-brand-surface transition-all duration-500 bg-white">
                                03
                            </div>
                            <div class="pt-2 md:pt-4">
                                <h4 class="text-2xl md:text-3xl font-black text-brand-dark mb-4 group-hover:text-brand-red transition-colors">Ownership & Impact</h4>
                                <p class="text-brand-slate md:text-lg font-medium leading-relaxed">No red tape. If you have an idea to optimize a P2.5 indoor panel or streamline cloud ad-delivery, you are given the autonomy to prototype and deploy it.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- --- THE GATEWAY (Strictly the two requested buttons) --- -->
        <section class="py-32 md:py-48 bg-[#0a0a0a] relative overflow-hidden text-center">
            <!-- Dramatic Central Glow -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[80vw] h-[80vw] md:w-[600px] md:h-[600px] bg-brand-red opacity-[0.15] rounded-full blur-[100px] pointer-events-none"></div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 animate-on-scroll">
                
                <h2 class="text-4xl md:text-6xl lg:text-7xl font-black text-white tracking-tighter mb-8 leading-tight">
                    Enter the <br>Ecosystem.
                </h2>
                <p class="text-brand-light text-lg md:text-xl mb-16 max-w-2xl mx-auto font-medium">
                    You have seen the philosophy. Now, take the action. Access our career gateway or log in to manage your current trajectory with FineDots.
                </p>

                <!-- ONLY The Two Requested Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 md:gap-8">
                    
                    <!-- Button 1: Open Positions -->
                    <a href="#" class="w-full sm:w-auto relative flex items-center justify-center gap-4 bg-brand-red text-white px-10 md:px-12 py-5 md:py-6 font-black text-sm md:text-base tracking-widest uppercase transition-all duration-500 hover:bg-white hover:text-brand-red shadow-[0_0_40px_rgba(190,5,9,0.4)] group overflow-hidden border border-brand-red hover:border-white">
                        <span class="relative z-10">View Open Positions</span>
                        <i class="ph-bold ph-arrow-right relative z-10 transition-transform duration-300 group-hover:translate-x-2 text-xl"></i>
                    </a>

                    <!-- Button 2: Candidate Portal -->
                    <a href="#" class="w-full sm:w-auto relative flex items-center justify-center gap-4 bg-transparent border-2 border-white/20 text-white px-10 md:px-12 py-5 md:py-6 font-black text-sm md:text-base tracking-widest uppercase transition-all duration-500 hover:border-white hover:bg-white hover:text-brand-dark group">
                        <span class="relative z-10">Candidate Portal</span>
                        <i class="ph-bold ph-sign-in relative z-10 transition-transform duration-300 group-hover:translate-x-2 text-xl"></i>
                    </a>

                </div>
            </div>
            
            <!-- Infinite Text Marquee Background (subtle) -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden opacity-5 pointer-events-none select-none">
                <div class="marquee-container text-[8rem] font-black text-white whitespace-nowrap leading-none">
                    JOIN THE VISUAL REVOLUTION • ENGINEER THE FUTURE • JOIN THE VISUAL REVOLUTION • ENGINEER THE FUTURE • 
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
                    <li><a href="join.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors">Join Our Team</a></li>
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

        // Handle Smooth Scrolling for internal hash links and close menu
        const hashLinks = document.querySelectorAll('a[href^="#"]');
        hashLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    e.preventDefault();
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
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

        // ================= SCROLL ANIMATION OBSERVER =================
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach((el) => {
            observer.observe(el);
        });
    </script>
<?php include 'includes/floating-contact.php'; ?>
</body>

</html>