<?php
// SEO Meta Variables
$pageTitle = "Contact Us | FineDots Visual Technology";
$pageDesc = "Get in touch with FineDots for premium LED video wall solutions. Request a quote, schedule a consultation, or visit our corporate office in Chennai.";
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

        /* Form Input Styling to match reference image */
        .modern-input {
            background-color: #f4f4f5;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }
        .modern-input:focus {
            background-color: #ffffff;
            border-color: #be0509;
            box-shadow: 0 0 0 4px rgba(190, 5, 9, 0.1);
            outline: none;
        }
        
        .bento-hover {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
        }
        .bento-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white flex flex-col min-h-screen">

    <!-- ================= HEADER & NAVIGATION (White Navbar) ================= -->
    <header>
        <nav id="navbar" class="fixed w-full z-[60] transition-all duration-500 py-6 bg-white border-b border-brand-light/20 shadow-sm" aria-label="Main Navigation">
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
                    <a href="signin.php" class="text-brand-slate font-bold text-sm tracking-widest uppercase hover:text-brand-red transition-colors duration-300">Sign In</a>
                    <!-- Active State on Get Quote / Contact -->
                    <a href="contact.php" class="bg-brand-red text-white px-8 py-3.5 rounded-none font-bold text-sm tracking-widest uppercase transition-all duration-300 shadow-glow">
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
                <a href="signin.php" class="text-2xl font-extrabold text-brand-dark hover:text-brand-red transition-colors">Sign In</a>
                
                <div class="mt-6 pt-4">
                    <a href="contact.php" class="w-full block text-center bg-brand-red text-white hover:bg-brand-dark transition-colors py-4 font-bold text-sm tracking-widest uppercase shadow-glow">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow pt-32 pb-24 md:pt-40 bg-[#111111] relative overflow-hidden">
        
        <!-- Premium Dark Background Elements -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 32px 32px;"></div>
        <div class="absolute top-[5%] right-[-10%] w-[50vw] h-[50vw] max-w-[600px] max-h-[600px] bg-brand-red/20 rounded-full blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[5%] left-[-10%] w-[60vw] h-[60vw] max-w-[700px] max-h-[700px] bg-white/5 rounded-full blur-[120px] pointer-events-none z-0"></div>

        <!-- ================= TOP CONTACT GRID (Bento Box Style) ================= -->
        <section class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mb-16 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Card 1: Call Us -->
                <a href="tel:+919000000000" class="bento-hover bg-brand-red rounded-[2rem] p-8 md:p-10 flex flex-col justify-between h-[300px] text-white group block shadow-lg">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="ph-fill ph-phone-call text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Call Us Directly</h3>
                        <p class="text-white/80 text-sm leading-relaxed font-medium">Speak to an LED specialist immediately. No automated bots.</p>
                    </div>
                    <div>
                        <div class="text-3xl font-black mb-1">+91 90000 00000</div>
                        <p class="text-[10px] font-bold tracking-widest uppercase text-white/70">MON - SAT | 9 AM - 7 PM</p>
                    </div>
                </a>

                <!-- Card 2: Stacked WhatsApp & Email -->
                <div class="flex flex-col gap-6 h-[300px]">
                    <!-- WhatsApp -->
                    <a href="https://wa.me/919000000000" target="_blank" class="bento-hover flex-1 bg-brand-whatsapp rounded-[2rem] p-6 flex justify-between items-center text-white shadow-lg group">
                        <div>
                            <h3 class="text-xl font-bold mb-1">Chat on WhatsApp</h3>
                            <p class="text-white/80 text-sm font-medium">Get instant quotes & brochures</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm group-hover:scale-110 transition-transform duration-300">
                            <i class="ph-fill ph-whatsapp-logo text-2xl"></i>
                        </div>
                    </a>
                    
                    <!-- Email -->
                    <a href="mailto:sales@finedots.in" class="bento-hover flex-1 bg-white border border-brand-light/30 rounded-[2rem] p-6 flex justify-between items-center shadow-lg group">
                        <div>
                            <h3 class="text-xl font-bold text-brand-dark mb-1">Email Us</h3>
                            <p class="text-brand-slate text-sm font-medium">sales@finedots.in</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-brand-surface flex items-center justify-center text-brand-dark group-hover:scale-110 transition-transform duration-300">
                            <i class="ph-fill ph-envelope-simple text-2xl"></i>
                        </div>
                    </a>
                </div>

                <!-- Card 3: Office Location -->
                <div class="bento-hover bg-white border border-brand-light/30 rounded-[2rem] p-6 shadow-lg flex flex-col h-[300px]">
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-10 h-10 rounded-full bg-brand-red/10 flex items-center justify-center text-brand-red flex-shrink-0">
                            <i class="ph-fill ph-map-pin text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-brand-dark mb-1">Visit our Office</h3>
                            <p class="text-brand-slate text-xs font-medium leading-relaxed">
                                Corporate Office Address, Chennai, Tamil Nadu, India 600001
                            </p>
                        </div>
                    </div>
                    <!-- Map Thumbnail Embed -->
                    <div class="flex-grow w-full rounded-xl overflow-hidden bg-brand-surface relative border border-brand-light/20">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.5!2d80.27!3d13.08!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265ea4f7d3361%3A0x6e61a70b6863d433!2sChennai%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                            class="absolute inset-0 w-full h-full" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= LARGE FORM CONTAINER ================= -->
        <section class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-[2.5rem] md:rounded-[3.5rem] p-8 md:p-16 lg:p-20 shadow-[0_30px_60px_rgba(0,0,0,0.6)] flex flex-col lg:flex-row gap-12 lg:gap-20 items-center justify-between">
                
                <!-- Left Side: Typography & Trust -->
                <div class="w-full lg:w-1/2">
                    <p class="text-brand-red font-bold text-xs tracking-[0.2em] uppercase mb-4">Send A Message</p>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tight leading-tight mb-6">
                        We'll build it to your <span class="font-serif italic font-normal text-brand-red">vision</span>.
                    </h2>
                    
                    <p class="text-brand-slate text-lg font-medium leading-relaxed mb-10 max-w-md">
                        From massive outdoor billboards to immersive naked-eye 3D screens, tell us what you need. Our engineering team will craft the perfect LED architecture.
                    </p>
                    
                    <!-- Trust Indicator -->
                    <div class="flex items-center gap-4 bg-brand-surface/50 p-4 rounded-2xl border border-brand-light/30 max-w-sm">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=100&q=80" alt="Team member">
                            <img loading="lazy" decoding="async" class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80" alt="Team member">
                            <img loading="lazy" decoding="async" class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=100&q=80" alt="Team member">
                        </div>
                        <div>
                            <p class="text-brand-dark font-black text-sm">Real Engineers, No Bots</p>
                            <p class="text-brand-slate text-xs font-medium">Our team has deployed 500+ screens.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side: The Form Card -->
                <div class="w-full lg:w-1/2">
                    <div class="bg-white rounded-[2rem] p-8 md:p-10 shadow-premium border border-brand-light/20 relative">
                        <!-- Subtle decorative blob behind form -->
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-brand-red/5 rounded-full blur-3xl pointer-events-none"></div>

                        <form action="#" method="POST" class="relative z-10 space-y-6">
                            
                            <!-- Row 1: Name & Phone -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2">Full Name *</label>
                                    <input type="text" required placeholder="e.g. Rajesh Kumar" class="modern-input w-full px-4 py-3.5 rounded-xl text-sm font-medium text-brand-dark placeholder-brand-light">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2">Phone Number *</label>
                                    <input type="tel" required placeholder="+91 XXXXX XXXXX" class="modern-input w-full px-4 py-3.5 rounded-xl text-sm font-medium text-brand-dark placeholder-brand-light">
                                </div>
                            </div>

                            <!-- Row 2: Project Type & Email -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2">Project Type</label>
                                    <div class="relative">
                                        <select class="modern-input w-full px-4 py-3.5 rounded-xl text-sm font-medium text-brand-dark appearance-none cursor-pointer">
                                            <option value="outdoor">Outdoor Display</option>
                                            <option value="indoor">Indoor Display</option>
                                            <option value="3d">Naked-Eye 3D</option>
                                            <option value="vehicle">Vehicle Advertising</option>
                                            <option value="industrial">Industrial Panel</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-brand-slate">
                                            <i class="ph-bold ph-caret-down"></i>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2">Email Address <span class="text-brand-light font-normal normal-case tracking-normal">(optional)</span></label>
                                    <input type="email" placeholder="rajesh@example.com" class="modern-input w-full px-4 py-3.5 rounded-xl text-sm font-medium text-brand-dark placeholder-brand-light">
                                </div>
                            </div>

                            <!-- Row 3: Details -->
                            <div>
                                <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2">Specific Requirements <span class="text-brand-light font-normal normal-case tracking-normal">(optional)</span></label>
                                <textarea rows="3" placeholder="e.g. Need a P3 outdoor screen for a mall facade..." class="modern-input w-full px-4 py-3.5 rounded-xl text-sm font-medium text-brand-dark placeholder-brand-light resize-none"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full bg-brand-red text-white py-4 rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-brand-dark transition-all duration-300 shadow-md hover:shadow-lg flex justify-center items-center gap-2 group">
                                Request Callback <i class="ph-bold ph-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </button>

                            <p class="text-center text-[10px] text-brand-slate font-medium pt-2">
                                Your details are private and secure.
                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </section>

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