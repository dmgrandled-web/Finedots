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
    <meta name="description" content="Get in touch with FineDots for premium LED video wall solutions. Request a quote, schedule a consultation, or visit our corporate office.">
    <title>Contact Us | FineDots Visual Technology</title>
    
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
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Zoho Puvi', sans-serif !important;
        }

        /* ---------------- Base Styles ---------------- */
        body {
            background-color: #fafafa;
            color: #7b7a84;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            cursor: auto;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ---------------- Custom Scrollbar ---------------- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #333333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #be0509; }

        /* ---------------- Navigation Glassmorphism ---------------- */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Strict colors for robust rendering */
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

        /* ---------------- Background Textures ---------------- */
        .bg-dots { background-image: radial-gradient(#c2c2c2 1px, transparent 1px); background-size: 32px 32px; }

        /* ---------------- Interactive Utilities ---------------- */
        .cursor-hover { cursor: pointer; }
        
        .bento-hover {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
        }
        .bento-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -15px rgba(0,0,0,0.2);
        }

        /* ---------------- Form Input Styling ---------------- */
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

        /* ---------------- Tech Grid Background ---------------- */
        .tech-grid-dark {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(ellipse at top, black 40%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at top, black 40%, transparent 80%);
        }

        /* ---------------- Scroll Reveal Utilities (GSAP fallback) ---------------- */
        .reveal-up { opacity: 0; transform: translateY(30px); }
        .reveal-heading * { transform: translateY(100%); }
    </style>
</head>
<body class="selection:bg-brand-red selection:text-white relative bg-brand-surface">

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="flex-grow flex flex-col" id="main-wrapper">
        
        <!-- ================= 1. CONTACT HERO SECTION ================= -->
        <section class="relative pt-40 pb-48 md:pt-48 md:pb-60 bg-[#050505] overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem]">
            
            <!-- Tech Grid Background -->
            <div class="absolute inset-0 tech-grid-dark opacity-60 z-0"></div>
            
            <!-- Particle Engine Background -->
            <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-60"></canvas>
            
            <!-- Glowing Orbs -->
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-red/20 rounded-full blur-[100px] z-0 pointer-events-none"></div>
            <div class="absolute bottom-[-20%] left-[-10%] w-[400px] h-[400px] bg-white/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-2 px-5 py-2 bg-white/5 border border-white/10 rounded-full mb-8 backdrop-blur-md reveal-up">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                    </span>
                    <span class="text-white font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">Global Headquarters & Engineering Hub</span>
                </div>
                
                <div class="reveal-heading overflow-hidden">
                    <h1 class="text-5xl md:text-7xl lg:text-[7rem] font-black text-white tracking-tighter leading-[0.95] mb-6 drop-shadow-lg transform translate-y-0">
                        Initiate Your<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-[#ff4d4d] to-white">Vision.</span>
                    </h1>
                </div>
                
                <p class="text-base md:text-xl text-brand-light font-medium max-w-2xl mx-auto leading-relaxed reveal-up">
                    Connect with our engineering team today. We are ready to analyze your space, ambient light conditions, and structural requirements to engineer the perfect LED architecture.
                </p>
            </div>
        </section>

        <!-- ================= 2. OVERLAPPING BENTO GRID (Contact Methods) ================= -->
        <section class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-20 -mt-32 md:-mt-40 mb-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Card 1: Call Us Directly -->
                <a href="tel:+918825521101" class="bento-hover reveal-up bg-brand-red rounded-[2.5rem] p-8 md:p-10 flex flex-col justify-between h-[320px] text-white group block shadow-premium-dark ring-1 ring-brand-red/50">
                    <div>
                        <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-md mb-6 group-hover:scale-110 transition-transform duration-500 border border-white/20">
                            <i class="ph-fill ph-phone-call text-3xl"></i>
                        </div>
                        <h3 class="text-3xl font-black mb-2 tracking-tight">Call Us Directly</h3>
                        <p class="text-white/90 text-sm leading-relaxed font-medium">Speak to an LED architecture specialist immediately. No automated bots, just expert guidance.</p>
                    </div>
                    <div class="border-t border-white/20 pt-5">
                        <div class="text-2xl md:text-3xl font-black mb-1 whitespace-nowrap">+91 8825521101</div>
                        <p class="text-[10px] font-bold tracking-widest uppercase text-white/70">MON - SAT | 9 AM - 7 PM</p>
                    </div>
                </a>

                <!-- Card 2: Stacked WhatsApp & Email (Triple Multi-department) -->
                <div class="flex flex-col gap-6 h-[320px]">
                    
                    <!-- WhatsApp -->
                    <a href="https://wa.me/918825521101" target="_blank" class="bento-hover reveal-up flex-1 bg-brand-whatsapp rounded-[2rem] p-6 flex justify-between items-center text-white shadow-premium group relative overflow-hidden" style="transition-delay: 0.1s;">
                        <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative z-10">
                            <h3 class="text-xl font-black mb-1">WhatsApp</h3>
                            <p class="text-white/90 text-[11px] font-bold uppercase tracking-widest">Instant Quotes & Specs</p>
                        </div>
                        <div class="relative z-10 w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-white group-hover:scale-110 transition-transform duration-300 group-hover:bg-white group-hover:text-brand-whatsapp shadow-sm">
                            <i class="ph-fill ph-whatsapp-logo text-2xl"></i>
                        </div>
                    </a>
                    
                    <!-- Multi-Department Email Block -->
                    <div class="bento-hover reveal-up flex-1 bg-white border border-brand-light/30 rounded-[2rem] p-5 lg:p-6 flex flex-col justify-center shadow-premium group" style="transition-delay: 0.2s;">
                        <div class="flex items-center gap-3 mb-4 border-b border-brand-light/20 pb-3">
                            <div class="w-10 h-10 rounded-full bg-brand-surface border border-brand-light/50 flex items-center justify-center text-brand-dark group-hover:bg-brand-red group-hover:text-white transition-colors duration-300 shrink-0">
                                <i class="ph-fill ph-envelope-simple text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-brand-dark leading-none">Email Us</h3>
                            </div>
                        </div>
                        <ul class="space-y-2.5 w-full">
                            <li class="flex items-center justify-between gap-2">
                                <a href="mailto:info@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-xs sm:text-sm">info@finedots.in</a>
                                <span class="text-[8px] sm:text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/20">General</span>
                            </li>
                            <li class="flex items-center justify-between gap-2">
                                <a href="mailto:sales@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-xs sm:text-sm">sales@finedots.in</a>
                                <span class="text-[8px] sm:text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/20">Sales</span>
                            </li>
                            <li class="flex items-center justify-between gap-2">
                                <a href="mailto:Service@finedots.in" class="font-bold text-brand-dark hover:text-brand-red transition-colors text-xs sm:text-sm">Service@finedots.in</a>
                                <span class="text-[8px] sm:text-[9px] font-bold text-brand-slate uppercase tracking-widest bg-brand-surface px-2 py-1 rounded border border-brand-light/20">Service</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card 3: Google My Business Link -->
                <a href="https://share.google/ZnnRdDYSMEvLedGZC" target="_blank" class="bento-hover reveal-up bg-white border border-brand-light/30 rounded-[2.5rem] p-6 shadow-premium flex flex-col h-[320px] group" style="transition-delay: 0.3s;">
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-[#E8F0FE] flex items-center justify-center text-[#4285F4] flex-shrink-0 group-hover:bg-[#4285F4] group-hover:text-white transition-colors duration-300">
                            <i class="ph-fill ph-google-logo text-2xl"></i>
                        </div>
                        <div class="pt-1">
                            <h3 class="text-xl font-black text-brand-dark mb-1 leading-none">Our Google Presence</h3>
                            <p class="text-brand-slate text-xs font-medium leading-relaxed max-w-[220px]">
                                Chinnasamy Nagar, M, 3/343, Bypass, behind Dharan Hospital, K R Nagar, Salem, TN 636201
                            </p>
                        </div>
                    </div>
                    
                    <!-- Action Area / Map Replacement -->
                    <div class="flex-grow w-full rounded-[1.5rem] bg-brand-surface border border-brand-light/20 flex flex-col items-center justify-center gap-2 group-hover:border-[#4285F4]/30 group-hover:bg-[#E8F0FE]/50 transition-colors duration-300">
                        <div class="flex text-[#FBBC05] text-lg">
                            <i class="ph-fill ph-star"></i>
                            <i class="ph-fill ph-star"></i>
                            <i class="ph-fill ph-star"></i>
                            <i class="ph-fill ph-star"></i>
                            <i class="ph-fill ph-star"></i>
                        </div>
                        <span class="text-brand-dark font-black text-sm tracking-wide">View on Google Maps</span>
                        <span class="text-[#4285F4] text-[10px] font-bold uppercase tracking-widest flex items-center gap-1 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform">
                            Open Profile <i class="ph-bold ph-arrow-up-right"></i>
                        </span>
                    </div>
                </a>

            </div>
        </section>

        <!-- ================= 3. LARGE FORM CONTAINER ================= -->
        <section class="max-w-[1300px] w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10 mb-32">
            <div class="bg-white rounded-[2.5rem] md:rounded-[3.5rem] p-8 md:p-16 lg:p-20 shadow-[0_30px_80px_rgba(0,0,0,0.08)] border border-brand-light/20 flex flex-col lg:flex-row gap-16 lg:gap-24 items-center justify-between relative overflow-hidden reveal-up">
                
                <!-- Decorative background elements inside form card -->
                <div class="absolute top-0 right-0 w-[40vw] h-[40vw] bg-brand-surface rounded-bl-full pointer-events-none z-0"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-brand-red/5 rounded-full blur-3xl pointer-events-none z-0"></div>

                <!-- Left Side: Typography & Trust -->
                <div class="w-full lg:w-5/12 relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-surface border border-brand-light/30 rounded-full mb-6">
                        <i class="ph-fill ph-paper-plane-tilt text-brand-red"></i>
                        <span class="text-brand-dark font-bold text-[10px] tracking-[0.2em] uppercase">Send A Message</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter leading-[1.05] mb-6">
                        We'll build it to your <span class="font-serif italic font-normal text-brand-red">vision</span>.
                    </h2>
                    
                    <p class="text-brand-slate text-lg font-medium leading-relaxed mb-12 max-w-md">
                        From massive outdoor billboards to immersive naked-eye 3D screens, tell us what you need. Our engineering team will craft the perfect LED architecture tailored exactly to your environment.
                    </p>
                    
                    <!-- Trust Indicator -->
                    <div class="flex items-center gap-5 bg-white p-5 rounded-2xl border border-brand-light/30 shadow-sm max-w-sm cursor-default hover:-translate-y-1 transition-transform">
                        <div class="flex -space-x-4">
                            <img class="w-12 h-12 rounded-full border-2 border-white object-cover shadow-sm" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=100&q=80" alt="Team member">
                            <img class="w-12 h-12 rounded-full border-2 border-white object-cover shadow-sm" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80" alt="Team member">
                            <div class="w-12 h-12 rounded-full border-2 border-white bg-brand-dark flex items-center justify-center shadow-sm z-10">
                                <i class="ph-fill ph-shield-check text-brand-red text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-brand-dark font-black text-sm uppercase tracking-wide">Real Engineers</p>
                            <p class="text-brand-slate text-xs font-medium mt-0.5">500+ successful deployments</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side: The Form -->
                <div class="w-full lg:w-7/12 relative z-10">
                    <div class="bg-white rounded-[2rem] p-8 md:p-10 shadow-premium border border-brand-light/20 relative">
                        
                        <!-- Hidden iframe to process the form without reloading the page -->
                        <iframe name="hiddenZohoFrame" id="hiddenZohoFrame" style="display:none;"></iframe>
                        
                        <!-- ================== ZOHO BIGIN WEBFORM ================== -->
                        <form id='BiginWebToRecordForm974517000000776045' name='BiginWebToRecordForm974517000000776045' action="https://bigin.zoho.in/crm/WebToRecordForm" target="hiddenZohoFrame" onsubmit="handleFormSubmit(event)" method="POST" enctype="multipart/form-data" accept-charset="UTF-8" class="relative z-10 space-y-6">
                            
                            <!-- HIDDEN REQUIRED ZOHO FIELDS -->
                            <input type='hidden' name='xnQsjsdp' value='4da59896c8fee7258aacb7c140cec1dfd705dea86e511b8fa5b4a8c827e41337' />
                            <input type='hidden' name='zc_gad' id='zc_gad' value='' />
                            <input type='hidden' name='xmIwtLD' value='1543b0df3d3223f3827173d36439accdd95835b45a5cbedd14c02e7cb5e592987d396f9a39002e8c5a1398918b78326e' />
                            <input type='hidden' name='actionType' value='UG90ZW50aWFscw==' />
                            <input type='hidden' name='returnURL' value='null' />
                            
                            <!-- PIPELINE SPECIFIC HIDDEN FIELDS -->
                            <input type='hidden' name='Pipeline' value='Website Pop Up Form Standard' />
                            <input type='hidden' name='Stage' value='Enquiry from mail' />
                            <input type='hidden' name='Potential Name' value='Website Form' />
                            
                            <!-- Row 1: Name & Phone -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Full Name *</label>
                                    <input type="text" name="Contacts.Last Name" required placeholder="e.g. Ramesh Kumar" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Phone Number *</label>
                                    <input type="tel" name="Contacts.Phone" required placeholder="+91 XXXXX XXXXX" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70">
                                </div>
                            </div>

                            <!-- Row 2: Email -->
                            <div>
                                <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Email Address <span class="text-brand-light font-medium normal-case tracking-normal">(optional)</span></label>
                                <input type="email" name="Contacts.Email" placeholder="ramesh@example.com" class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70">
                            </div>

                            <!-- Row 3: Details -->
                            <div>
                                <label class="block text-[10px] font-bold text-brand-dark uppercase tracking-widest mb-2 ml-1">Specific Requirements <span class="text-brand-light font-medium normal-case tracking-normal">(optional)</span></label>
                                <textarea name="Contacts.Title" rows="4" placeholder="e.g. Need a P3 outdoor screen for a mall facade..." class="modern-input w-full px-5 py-4 rounded-xl text-sm font-bold text-brand-dark placeholder-brand-light/70 resize-none"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submit-btn"window.lintrk('track', { conversion_id: 28362724 }); class="w-full bg-brand-dark text-white py-5 rounded-xl font-black text-sm uppercase tracking-widest hover:bg-brand-red transition-all duration-300 shadow-md hover:shadow-glow flex justify-center items-center gap-3 group mt-2">
                                Request Callback <i class="ph-bold ph-arrow-right transition-transform duration-300 group-hover:translate-x-1 text-lg"></i>
                            </button>

                            <div class="flex items-center justify-center gap-2 pt-2 text-brand-slate opacity-80">
                                <i class="ph-fill ph-lock-key text-brand-red"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest">
                                    Your details are private and secure.
                                </p>
                            </div>
                        </form>

                        <!-- ================== SUCCESS MESSAGE (Hidden by default) ================== -->
                        <div id="success-message" class="hidden flex-col items-center justify-center text-center py-8 space-y-5 relative z-20">
                            <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center text-green-500 mb-2 shadow-[inset_0_0_20px_rgba(34,197,94,0.2)]">
                                <i class="ph-fill ph-check-circle text-6xl"></i>
                            </div>
                            <h3 class="text-3xl font-black text-brand-dark tracking-tight">Message Sent!</h3>
                            <p class="text-brand-slate font-medium text-base max-w-sm mx-auto leading-relaxed">
                                Thank you for reaching out. We will get back to you shortly.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- Custom Script for Form Submission & Redirection -->
    <script>
        function handleFormSubmit(event) {
            // Dynamic Deal Name based on User's Name to prevent duplicate naming issues
            const nameInput = event.target.querySelector('[name="Contacts.Last Name"]');
            const dealNameInput = event.target.querySelector('[name="Potential Name"]');
            if(nameInput && dealNameInput && nameInput.value.trim() !== '') {
                dealNameInput.value = nameInput.value.trim() + ' - Website Enquiry';
            }

            // The form submits in the background to the hidden iframe.
            const form = document.getElementById('BiginWebToRecordForm974517000000776045');
            const btn = document.getElementById('submit-btn');
            const successMessage = document.getElementById('success-message');
            
            // 1. Change button to loading state securely
            // Use pointer-events-none instead of disabled to ensure browser doesn't block the POST
            btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin text-lg"></i> Sending...';
            btn.classList.add('opacity-80', 'pointer-events-none');

            // 2. Wait briefly to let the submission complete, then show success UI
            setTimeout(() => {
                form.style.display = 'none'; // Hide the input form
                successMessage.classList.remove('hidden'); // Show success text
                successMessage.classList.add('flex');
            }, 1500);
        }
    </script>

    <!-- ZOHO REQUIRED SECURITY SCRIPT FOR CONTACT FORM -->
    <script id='wf_script' src='https://bigin.zoho.in/crm/WebformScriptServlet?rid=1543b0df3d3223f3827173d36439accdd95835b45a5cbedd14c02e7cb5e592987d396f9a39002e8c5a1398918b78326egid4da59896c8fee7258aacb7c140cec1dfd705dea86e511b8fa5b4a8c827e41337' async></script>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- GSAP Scripts -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>


    <script>
        // 1. Fixed Text Reveal Setup
        function initTextReveal() {
            fdReveal('.reveal-up', null, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, ease: "power2.out" }, 0.95);
            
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