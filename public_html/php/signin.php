<?php
// SEO Meta Variables
$pageTitle = "Secure Access | FineDots Visual Technology";
$pageDesc = "Log in to the FineDots Client, Vendor, or Admin portals to manage your visual technology projects, supply chains, and accounts.";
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
            background-color: #fafafa;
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

        /* Background Pattern for Login Page */
        .auth-bg {
            background-image: radial-gradient(circle at 100% 0%, rgba(190, 5, 9, 0.08) 0%, transparent 50%), 
                              radial-gradient(circle at 0% 100%, rgba(17, 17, 17, 0.05) 0%, transparent 50%);
        }
        
        /* Blend the requested JPG logo smoothly */
        .blend-logo {
            mix-blend-mode: multiply;
        }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white flex flex-col min-h-screen">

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
                    <a href="join.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300">Join Us</a>
                    <!-- Active state indicator on "Sign In" -->
                    <a href="signin.php" class="text-brand-dark font-black text-sm tracking-widest uppercase transition-colors duration-300 border-b-2 border-brand-red pb-1">Sign In</a>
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
                <a href="join.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Join Us</a>
                
                <!-- Mobile Active State for Sign In -->
                <a href="signin.php" class="text-2xl font-extrabold text-brand-red transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="index.php#contact" class="w-full block text-center bg-brand-dark text-white hover:bg-brand-red transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= MAIN AUTHENTICATION AREA ================= -->
    <main class="flex-grow pt-32 pb-20 md:pt-40 md:pb-24 auth-bg flex items-center justify-center relative">
        
        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Premium Dual-Pane Card -->
            <div class="bg-white rounded-[2rem] md:rounded-[3rem] shadow-premium border border-brand-light/30 flex flex-col lg:flex-row overflow-hidden">
                
                <!-- Left Pane: Branding & Specified JPG Logo -->
                <div class="lg:w-5/12 bg-brand-dark p-10 md:p-16 flex flex-col justify-between relative overflow-hidden">
                    <!-- Abstract Decorative Shapes -->
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
                    <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-brand-red/30 rounded-full blur-[80px] pointer-events-none"></div>
                    <div class="absolute bottom-[-10%] left-[-10%] w-48 h-48 bg-white/10 rounded-full blur-[60px] pointer-events-none"></div>

                    <!-- Top Content -->
                    <div class="relative z-10 mb-12 lg:mb-0">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md border border-white/10 rounded-full mb-8 shadow-sm">
                            <i class="ph-fill ph-lock-key text-brand-red"></i>
                            <span class="text-white font-bold text-[10px] tracking-[0.2em] uppercase">Secure Gateway</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight leading-tight mb-4">
                            Welcome to the <br><span class="text-brand-red">Central Network.</span>
                        </h1>
                        <p class="text-brand-light font-medium text-sm md:text-base leading-relaxed">
                            Access real-time project metrics, supply chain logistics, and remote screen management tools through our secure portals.
                        </p>
                    </div>

                    <!-- Centralizing the specific JPG Logo requested by user -->
                    <div class="relative z-10 bg-white p-8 rounded-2xl flex flex-col items-center justify-center shadow-[0_20px_40px_-15px_rgba(0,0,0,0.5)]">
                        <!-- THE REQUESTED JPG LOGO -->
                        <img 
                            src="assets/images/Logos/FineDots Logo.jpg" 
                            alt="FineDots Visual Technology Pvt Ltd" 
                            class="w-full max-w-[280px] h-auto object-contain transition-transform duration-700 hover:scale-105"
                            onerror="this.outerHTML='<div class=\'text-center p-4 border-2 border-dashed border-brand-red text-brand-red font-bold text-sm rounded-lg\'>Please ensure assets/images/Logos/FineDots Logo.jpg exists.</div>'"
                        >
                        <div class="mt-6 flex items-center gap-2 text-brand-slate text-[10px] font-bold uppercase tracking-widest pt-5 border-t border-brand-light/30 w-full justify-center">
                            <i class="ph-fill ph-shield-check text-brand-red text-lg"></i> Encrypted Connection
                        </div>
                    </div>
                </div>

                <!-- Right Pane: Portal Redirect Buttons -->
                <div class="lg:w-7/12 p-8 sm:p-10 md:p-16 bg-white relative flex flex-col justify-center">
                    
                    <div class="max-w-md mx-auto w-full">
                        
                        <!-- Header -->
                        <div class="mb-10 text-center md:text-left">
                            <h2 class="text-3xl md:text-4xl font-black text-brand-dark tracking-tight mb-3">Select Portal</h2>
                            <p class="text-brand-slate text-sm font-medium">Choose your designated portal below to be securely redirected to your dashboard.</p>
                        </div>

                        <!-- Redirect Buttons Area -->
                        <div class="space-y-5">
                            
                            <!-- Client Portal Redirect Button -->
                            <a href="#client-link-here" class="group flex items-center justify-between p-6 bg-brand-surface border border-brand-light/40 rounded-[1.5rem] hover:bg-white hover:border-brand-red hover:shadow-premium transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-full bg-white border border-brand-light/40 flex items-center justify-center text-brand-dark group-hover:text-brand-red group-hover:border-brand-red/30 transition-colors shadow-sm">
                                        <i class="ph-duotone ph-buildings text-3xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-brand-dark group-hover:text-brand-red transition-colors mb-1">Client Portal</h3>
                                        <p class="text-brand-slate text-[11px] font-bold uppercase tracking-widest">View projects & invoices</p>
                                    </div>
                                </div>
                                <div class="w-10 h-10 rounded-full border border-brand-light flex items-center justify-center group-hover:bg-brand-red group-hover:border-brand-red transition-colors">
                                    <i class="ph-bold ph-arrow-right text-brand-dark group-hover:text-white transition-all group-hover:translate-x-0.5"></i>
                                </div>
                            </a>

                            <!-- Vendor Portal Redirect Button -->
                            <a href="#vendor-link-here" class="group flex items-center justify-between p-6 bg-brand-surface border border-brand-light/40 rounded-[1.5rem] hover:bg-white hover:border-brand-red hover:shadow-premium transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-full bg-white border border-brand-light/40 flex items-center justify-center text-brand-dark group-hover:text-brand-red group-hover:border-brand-red/30 transition-colors shadow-sm">
                                        <i class="ph-duotone ph-truck text-3xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-brand-dark group-hover:text-brand-red transition-colors mb-1">Vendor Portal</h3>
                                        <p class="text-brand-slate text-[11px] font-bold uppercase tracking-widest">Supply chain & POs</p>
                                    </div>
                                </div>
                                <div class="w-10 h-10 rounded-full border border-brand-light flex items-center justify-center group-hover:bg-brand-red group-hover:border-brand-red transition-colors">
                                    <i class="ph-bold ph-arrow-right text-brand-dark group-hover:text-white transition-all group-hover:translate-x-0.5"></i>
                                </div>
                            </a>

                            <!-- Team Portal Redirect Button -->
                            <a href="#team-link-here" class="group flex items-center justify-between p-6 bg-brand-surface border border-brand-light/40 rounded-[1.5rem] hover:bg-white hover:border-brand-red hover:shadow-premium transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-full bg-white border border-brand-light/40 flex items-center justify-center text-brand-dark group-hover:text-brand-red group-hover:border-brand-red/30 transition-colors shadow-sm">
                                        <i class="ph-duotone ph-users-three text-3xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-brand-dark group-hover:text-brand-red transition-colors mb-1">Team Portal</h3>
                                        <p class="text-brand-slate text-[11px] font-bold uppercase tracking-widest">Internal ERP access</p>
                                    </div>
                                </div>
                                <div class="w-10 h-10 rounded-full border border-brand-light flex items-center justify-center group-hover:bg-brand-red group-hover:border-brand-red transition-colors">
                                    <i class="ph-bold ph-arrow-right text-brand-dark group-hover:text-white transition-all group-hover:translate-x-0.5"></i>
                                </div>
                            </a>

                        </div>

                        <!-- Help Note -->
                        <div class="mt-8 pt-8 border-t border-brand-light/20 text-center">
                            <p class="text-sm text-brand-slate font-medium">
                                Need access? <br class="sm:hidden">
                                <a href="index.php#contact" class="text-brand-dark font-bold hover:text-brand-red transition-colors border-b border-brand-dark hover:border-brand-red pb-0.5">Contact your FineDots representative</a>
                            </p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </main>

    <!-- ================= PREMIUM 5-COLUMN FOOTER ================= -->
    <footer class="bg-white pt-20 md:pt-24 pb-8 md:pb-10 border-t border-brand-light/30 mt-auto">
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
                    <li><a href="signin.php" class="text-sm text-brand-slate font-medium hover:text-brand-red transition-colors font-bold">Sign In</a></li>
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