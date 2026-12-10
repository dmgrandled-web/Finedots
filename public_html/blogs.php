<?php
require_once __DIR__ . '/includes/zoho-blogs.php';
$forceBlogRefresh = filter_var($_GET['refresh'] ?? false, FILTER_VALIDATE_BOOLEAN);
$blogFeed = getZohoBlogPosts($forceBlogRefresh);
$blogPosts = $blogFeed['posts'];
require_once __DIR__ . '/includes/cms.php';
$blogPosts = fdc_merge_blog_posts($blogPosts); // adds posts created in the CMS
$featuredPost = $blogPosts[0] ?? null;
$recentPosts = count($blogPosts) > 1 ? array_slice($blogPosts, 1) : [];
?>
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
    <meta name="description" content="Explore FineDots Blogs, Case Studies, and latest insights. Discover how we engineer premium LED video wall solutions for various industries.">
    <title>Blogs & Insights | FineDots Visual Technology</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/Logos/FineDots-Logo.ico">

    <!-- Google Fonts -->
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
            cursor: auto;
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
        @keyframes blob-float {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob-float 15s infinite alternate ease-in-out; }

        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-delayed { animation: float 6s ease-in-out 3s infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* ---------------- Hover Effects ---------------- */
        .hover-card-depth { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s; }
        .hover-card-depth:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(190, 5, 9, 0.2); }

        /* Initial Hide for GSAP Reveal */
        .reveal-up { opacity: 0; transform: translateY(30px); }

        /* Hide scrollbar for JS scroller */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="selection:bg-brand-red selection:text-white relative bg-brand-surface">

    <!-- ================= FLOATING NAVIGATION ================= -->
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main id="main-wrapper">
        <!-- ================= 1. BLOGS HERO SECTION ================= -->
        <section class="relative pt-40 pb-20 md:pt-48 md:pb-32 bg-brand-dark overflow-hidden rounded-b-[3rem] md:rounded-b-[4rem] flex items-center min-h-[85vh]">

            <!-- Minimal Background Gradient -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_rgba(190,5,9,0.15),_transparent_60%)] pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/5 blur-[120px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">

                    <!-- Left: Typography -->
                    <div class="relative z-20 reveal-up pr-0 lg:pr-10 text-center lg:text-left flex flex-col items-center lg:items-start">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-red/10 border border-brand-red/20 rounded-full mb-6 lg:mb-8 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                            <span class="text-brand-red font-bold text-[10px] sm:text-xs tracking-[0.2em] uppercase">The FineDots Journal</span>
                        </div>

                        <h1 class="text-5xl md:text-6xl lg:text-[5rem] font-black text-white font-heading tracking-tighter leading-[1.05] mb-6">
                            Our Expertise.<br>
                            Your <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action inline-block">Advantage.</span>
                        </h1>

                        <p class="text-base md:text-lg lg:text-xl text-brand-light font-medium leading-relaxed mb-8 lg:mb-10 lg:border-l-2 lg:border-brand-red lg:pl-5 max-w-xl">
                            Explore how we deliver precision-built, bezel-free LED environments across demanding applications.
                        </p>

                        <div class="flex items-center gap-4">
                            <button onclick="document.getElementById('featured').scrollIntoView({behavior: 'smooth'})" class="hover:opacity-80 bg-brand-red text-white px-8 py-4 rounded-full font-bold text-xs tracking-widest uppercase transition-all duration-300 hover:scale-105 shadow-glow flex items-center gap-3">
                                Read Stories <i class="ph-bold ph-arrow-down"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Right: Editorial Image Composition -->
                    <div class="relative h-[400px] md:h-[500px] lg:h-[600px] w-full reveal-up hidden md:block" style="transition-delay: 0.2s;">

                        <!-- Image 1 (Back Left) -->
                        <div class="absolute top-[5%] left-[5%] w-[60%] h-[55%] rounded-[2rem] overflow-hidden border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)] animate-float-delayed z-10 group">
                            <div class="absolute inset-0 bg-black/30 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                            <img src="blogs/images/banner/blog3.webp" class="w-full h-full object-cover transform scale-105 group-hover:scale-100 transition-transform duration-700" alt="LED Display Installation" onerror="this.src='https://placehold.co/800x600/222/555?text=Project'">
                        </div>

                        <!-- Image 2 (Front Right) -->
                        <div class="absolute bottom-[5%] right-[0%] w-[65%] h-[60%] rounded-[2rem] overflow-hidden border border-white/10 shadow-[0_30px_60px_rgba(0,0,0,0.8)] animate-float z-30 group backdrop-blur-sm">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                            <img src="assets/images/products-images/indoor/hero.webp" class="w-full h-full object-cover transform scale-105 group-hover:scale-100 transition-transform duration-700" alt="Indoor LED Project" onerror="this.src='https://placehold.co/800x600/333/666?text=Project'">
                            <!-- Overlay Label -->
                            <div class="absolute bottom-4 right-4 z-20 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                                <span class="text-white text-[9px] font-bold tracking-widest uppercase">Retail Project</span>
                            </div>
                        </div>

                        <!-- Accent Graphic (Top Right) -->
                        <div class="absolute top-[15%] right-[5%] w-24 h-24 bg-brand-surface rounded-full flex items-center justify-center animate-pulse z-20 shadow-glow">
                            <i class="ph-fill ph-quotes text-4xl text-brand-red"></i>
                        </div>

                        <!-- Floating Metric Card (Middle Left) -->
                        <div class="absolute bottom-[35%] left-[0%] bg-brand-dark/80 backdrop-blur-xl border border-white/10 p-5 rounded-2xl z-40 animate-float-delayed shadow-glass transform hover:scale-105 transition-transform">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-brand-red rounded-full flex items-center justify-center shadow-glow">
                                    <i class="ph-bold ph-trend-up text-white text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-white font-black text-lg font-heading">45% Boost</p>
                                    <p class="text-brand-light text-[10px] uppercase tracking-widest">In Foot Traffic</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 2. FEATURED BLOG POST ================= -->
        <section id="featured" class="py-16 md:py-24 bg-brand-surface relative z-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="flex items-center justify-between mb-10 reveal-up">
                    <h2 class="text-3xl md:text-4xl font-black text-brand-dark font-heading">Featured Insight</h2>
                    <span class="hidden md:inline-flex items-center gap-2 bg-brand-red/10 text-brand-red px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Latest Publication
                    </span>
                </div>

                <?php if ($featuredPost): ?>
                    <?php
                        $featuredUrl = $featuredPost['url'] ?? 'blogs/post.php?slug=' . urlencode($featuredPost['slug']);
                        $featuredImg = $featuredPost['image'] !== '' ? $featuredPost['image'] : 'blogs/images/banner/blog-1-banner.webp';
                    ?>
                    <a href="<?php echo htmlspecialchars($featuredUrl, ENT_QUOTES, 'UTF-8'); ?>" class="bg-white rounded-[2rem] border border-brand-light/30 shadow-glass hover-card-depth overflow-hidden flex flex-col lg:flex-row group reveal-up cursor-pointer">
                        <!-- Featured Image Area -->
                        <div class="w-full lg:w-[55%] relative h-[300px] sm:h-[400px] lg:h-auto overflow-hidden bg-brand-dark">
                            <img loading="lazy" decoding="async"
                                src="<?php echo htmlspecialchars($featuredImg, ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($featuredPost['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105 opacity-90"
                                onerror="this.src='blogs/images/banner/blog-1-banner.webp'"
                            >
                            <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
                            <div class="absolute top-6 left-6 flex gap-2">
                                <span class="bg-black/50 backdrop-blur-md border border-white/20 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-full">Blog</span>
                                <span class="bg-brand-red/90 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-full">Latest</span>
                            </div>
                        </div>

                        <!-- Featured Content Area -->
                        <div class="w-full lg:w-[45%] p-8 md:p-12 lg:p-16 flex flex-col justify-center relative">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-[radial-gradient(circle_at_top_right,_rgba(190,5,9,0.05),_transparent)] pointer-events-none"></div>

                            <div class="flex items-center gap-3 mb-4">
                                <?php if ($featuredPost['author'] !== ''): ?>
                                    <?php if ($featuredPost['author_image'] !== ''): ?>
                                        <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($featuredPost['author_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" class="w-8 h-8 rounded-full border border-brand-light/30 object-cover">
                                    <?php else: ?>
                                        <i class="ph-fill ph-user-circle text-brand-slate text-3xl" aria-hidden="true"></i>
                                    <?php endif; ?>
                                    <span class="text-brand-dark font-bold text-xs uppercase tracking-widest"><?php echo htmlspecialchars($featuredPost['author'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <?php if ($featuredPost['formatted_date'] !== ''): ?>
                                    <?php if ($featuredPost['author'] !== ''): ?>
                                        <span class="text-brand-slate text-xs font-bold uppercase tracking-widest mx-1">•</span>
                                    <?php endif; ?>
                                    <span class="text-brand-slate text-[10px] font-bold uppercase tracking-widest"><?php echo htmlspecialchars($featuredPost['formatted_date'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="text-3xl md:text-4xl font-black text-brand-dark font-heading leading-tight mb-6 transition-colors group-hover:text-brand-red">
                                <?php echo htmlspecialchars($featuredPost['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <p class="text-brand-slate font-medium text-base leading-relaxed mb-10">
                                <?php echo htmlspecialchars($featuredPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <span class="inline-flex items-center w-max gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-xs tracking-widest uppercase transition-all duration-300 group-hover:bg-brand-red shadow-lg group/btn">
                                Read Full Article <i class="ph-bold ph-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </a>
                <?php else: ?>
                    <div class="bg-white rounded-[2rem] border border-brand-light/30 shadow-glass p-10 text-center reveal-up">
                        <p class="text-brand-dark font-bold text-lg mb-2">No blog posts are available right now.</p>
                        <p class="text-brand-slate text-sm mb-6">Posts published on FineDots Blogs will appear here automatically.</p>
                        <a href="/blogs?refresh=1" class="inline-flex items-center gap-2 bg-brand-dark text-white px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-brand-red transition-colors">
                            Refresh Blogs <i class="ph-bold ph-arrows-clockwise"></i>
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </section>

        <!-- ================= 3. RECENT PUBLICATIONS GRID ================= -->
        <?php if (!empty($recentPosts)): ?>
        <section class="py-16 md:py-24 bg-white relative border-b border-brand-light/30">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="flex items-center justify-between mb-12 reveal-up">
                    <h2 class="text-3xl md:text-4xl font-black text-brand-dark font-heading">Recent Publications</h2>
                    <a href="/blogs?refresh=1" class="text-xs font-bold uppercase tracking-widest text-brand-slate hover:text-brand-red transition-colors flex items-center gap-1.5">
                        <i class="ph-bold ph-arrows-clockwise"></i> Sync Latest
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                    <?php foreach ($recentPosts as $index => $post): ?>
                        <?php
                            $postUrl = $post['url'] ?? 'blogs/post.php?slug=' . urlencode($post['slug']);
                            $fallbackBanner = ($index % 2 === 0) ? 'blogs/images/banner/blog-2-banner.webp' : 'blogs/images/banner/blog3.webp';
                            $postImg = $post['image'] !== '' ? $post['image'] : $fallbackBanner;
                        ?>
                        <a href="<?php echo htmlspecialchars($postUrl, ENT_QUOTES, 'UTF-8'); ?>" class="bg-brand-surface rounded-[2rem] border border-brand-light/30 overflow-hidden hover-card-depth group reveal-up cursor-pointer flex flex-col">
                            <div class="relative h-[240px] overflow-hidden bg-brand-dark shrink-0">
                                <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($postImg, ENT_QUOTES, 'UTF-8'); ?>" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-90" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.src='<?php echo $fallbackBanner; ?>'">
                                <div class="absolute top-4 left-4">
                                    <span class="bg-black/60 backdrop-blur-md text-white text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-full border border-white/20"><?php echo htmlspecialchars($post['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                            <div class="p-8 flex flex-col flex-grow">
                                <div class="flex items-center gap-3 mb-3">
                                    <?php if ($post['author'] !== ''): ?>
                                        <?php if ($post['author_image'] !== ''): ?>
                                            <img loading="lazy" decoding="async" src="<?php echo htmlspecialchars($post['author_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" class="w-6 h-6 rounded-full border border-brand-light/30 object-cover">
                                        <?php else: ?>
                                            <i class="ph-fill ph-user-circle text-brand-slate text-xl" aria-hidden="true"></i>
                                        <?php endif; ?>
                                        <span class="text-brand-dark font-bold text-[10px] uppercase tracking-widest"><?php echo htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                    <?php if ($post['formatted_date'] !== ''): ?>
                                        <span class="text-brand-slate text-[10px] font-bold uppercase tracking-widest ml-auto"><?php echo htmlspecialchars($post['formatted_date'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-xl font-black text-brand-dark font-heading leading-tight mb-4 group-hover:text-brand-red transition-colors"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="text-brand-slate text-sm font-medium leading-relaxed mb-6 line-clamp-3"><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>

                                <span class="mt-auto inline-flex items-center text-brand-red font-bold text-xs uppercase tracking-widest gap-2 group/link hover:opacity-80">
                                    Read Story <i class="ph-bold ph-arrow-right group-hover/link:translate-x-1 transition-transform"></i>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ================= 4. AUTO-MOVING VIDEO GALLERY (Swipeable + JS Auto-Scroll) ================= -->
        <section class="py-20 md:py-32 bg-brand-surface relative overflow-hidden border-b border-brand-light/30" id="video-gallery">
            <div class="text-center mb-10 md:mb-16 relative z-10 reveal-up px-4">
                <span class="text-brand-red font-bold text-xs tracking-[0.3em] uppercase block mb-4">Showcase</span>
                <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark tracking-tighter font-heading">Installations in <span class="text-brand-red italic underline decoration-brand-red/20 underline-offset-8 font-action">Action.</span></h3>
                <div class="md:hidden mt-2 text-[10px] text-brand-slate uppercase tracking-widest flex items-center justify-center gap-1"><i class="ph-bold ph-hand-swipe-left"></i> Auto-playing. Swipe to explore.</div>
            </div>

            <!-- Natively Swipeable + JS Auto Scroll Container -->
            <div class="w-full overflow-hidden relative">
                <div id="video-js-scroller" class="flex gap-4 md:gap-8 overflow-x-auto no-scrollbar pl-4 md:pl-8 py-4 cursor-grab active:cursor-grabbing" style="scroll-behavior: auto; -webkit-overflow-scrolling: touch;">

                    <!-- Inner Wrapper 1 -->
                    <div class="flex gap-4 md:gap-8 shrink-0 w-max" id="video-content-1">
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="Uf04wBXoneM" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/Uf04wBXoneM/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="1fUhSaKZgJw" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/1fUhSaKZgJw/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="iev8Pk5h5tI" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/iev8Pk5h5tI/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="tE7yokTKIfw" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/tE7yokTKIfw/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="_c7c-YNsOM4" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/_c7c-YNsOM4/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Inner Wrapper 2 (Clone for infinite loop) -->
                    <div class="flex gap-4 md:gap-8 shrink-0 pr-4 md:pr-8 w-max" id="video-content-2" aria-hidden="true">
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="Uf04wBXoneM" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/Uf04wBXoneM/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="1fUhSaKZgJw" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/1fUhSaKZgJw/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="iev8Pk5h5tI" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/iev8Pk5h5tI/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="tE7yokTKIfw" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/tE7yokTKIfw/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="w-[85vw] md:w-[450px] aspect-video rounded-[2rem] overflow-hidden shadow-glass border border-brand-light/30 relative group cursor-pointer bg-brand-dark shrink-0" data-vid="_c7c-YNsOM4" onclick="loadVideo(this)">
                            <img loading="lazy" decoding="async" src="https://img.youtube.com/vi/_c7c-YNsOM4/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center transition-colors duration-300 group-hover:bg-black/10">
                                <div class="w-16 h-16 rounded-full bg-brand-red flex items-center justify-center shadow-glow group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-play text-white text-2xl ml-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 4.5 NEWSLETTER SUBSCRIPTION ================= -->
        <section class="py-16 md:py-24 bg-white relative z-20 border-b border-brand-light/30" id="newsletter-section">
            <div class="max-w-5xl mx-auto px-6 lg:px-8">
                <div class="bg-brand-dark rounded-[2.5rem] p-10 md:p-16 relative overflow-hidden shadow-premium text-center reveal-up">

                    <!-- Decorative Background Elements -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-red/20 blur-[80px] rounded-full pointer-events-none z-0"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 blur-[80px] rounded-full pointer-events-none z-0"></div>

                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-md border border-white/20">
                            <i class="ph-fill ph-envelope-open text-brand-red text-3xl"></i>
                        </div>

                        <h2 class="text-3xl md:text-5xl font-black text-white font-heading mb-4 tracking-tighter">Stay Ahead of the Curve.</h2>
                        <p class="text-brand-light font-medium text-base md:text-lg mb-10 max-w-xl mx-auto leading-relaxed">
                            Join our newsletter to get the latest LED architecture insights, exclusive case studies, and visual tech trends delivered straight to your inbox.
                        </p>

                        <div id="newsletter-message" role="status" aria-live="polite" hidden></div>
                        <a id="newsletter-unsubscribe-link" class="hidden mt-4 text-brand-light underline underline-offset-4 text-xs font-bold" hidden></a>
                        <form id="newsletter-form" method="POST" action="#newsletter-section" novalidate class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                            <input type="email" name="newsletter_email" required maxlength="254" autocomplete="email" placeholder="Enter your email address" class="flex-grow px-6 py-4 rounded-full bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all backdrop-blur-md text-sm font-bold">
                            <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
                            <button type="submit" name="subscribe_newsletter" class="bg-brand-red text-white px-8 py-4 rounded-full font-bold uppercase tracking-widest text-xs hover:scale-105 transition-transform duration-300 shadow-glow flex-shrink-0 flex items-center justify-center gap-2">
                                Subscribe <i class="ph-bold ph-paper-plane-tilt"></i>
                            </button>
                        </form>

                        <p class="text-[10px] text-brand-slate uppercase tracking-widest font-bold mt-6 flex items-center justify-center gap-1.5">
                            <i class="ph-fill ph-shield-check text-brand-red"></i> No spam. Unsubscribe anytime.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 5. BOTTOM CTA SECTION ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse z-0"></div>

            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
                <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:32px_32px] opacity-50"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full overflow-hidden opacity-[0.03] pointer-events-none select-none">
                    <div class="marquee-container flex gap-10 text-[8rem] md:text-[12rem] font-black text-white whitespace-nowrap leading-none tracking-tighter font-heading">
                        <span>EMPOWER YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                        <span>EMPOWER YOUR SPACE</span>
                        <span>VISUAL EXCELLENCE</span>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-lightning text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black text-white mb-4 tracking-tighter leading-[1.1] uppercase font-heading">
                    Empower your <br>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block sm:inline-block mt-2 sm:mt-0">Space.</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    Our engineering team specializes in custom LED architecture. Let us build a bespoke visual experience tailored exactly to your environment.
                </p>

                <a href="/contact" class="bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Start Custom Project <i class="ph-bold ph-arrow-right text-lg"></i>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= PREMIUM FOOTER ================= -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- GSAP Scripts -->
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>
    <script src="/assets/js/newsletter.js?v=20261210" defer></script>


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
                if (isMenuOpen) {
                    mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                    menuIcon.classList.replace('ph-list', 'ph-x');
                    document.body.style.overflow = 'hidden';
                } else {
                    mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                    menuIcon.classList.replace('ph-x', 'ph-list');
                    document.body.style.overflow = 'auto';
                }
            }

            if (mobileBtn) {
                mobileBtn.addEventListener('click', toggleMenu);
            }
            document.querySelectorAll('.mobile-link').forEach(link => {
                link.addEventListener('click', toggleMenu);
            });

            // Mobile Accordion Logic
            window.toggleMobileAccordion = function(menuId, btnElement) {
                const menu = document.getElementById(menuId);
                const icon = btnElement.querySelector('i');
                if (!menu || !icon) return;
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

            // 3. Parallax Hero Effect
            window.addEventListener('scroll', () => {
                requestAnimationFrame(() => {
                    const scrolled = window.scrollY;
                    document.querySelectorAll('.parallax').forEach(el => {
                        const speed = el.getAttribute('data-speed');
                        if (speed) {
                            el.style.transform = `translateY(${scrolled * speed}px)`;
                        }
                    });
                });
            });

            // 4. GSAP Reveal Animations
            fdReveal('.reveal-up', null, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, 0.90);

            // 5. Video Gallery JS Auto-Scroller & Dragger
            const videoScroller = document.getElementById('video-js-scroller');
            const videoContent1 = document.getElementById('video-content-1');
            let vIsUserInteracting = false;
            let vIsDown = false;
            let vStartX, vScrollLeft;

            function autoScrollVideo() {
                if (!vIsUserInteracting && !window.isVideoPlaying && videoScroller && videoContent1) {
                    videoScroller.scrollLeft += 0.4;
                    if (videoScroller.scrollLeft >= videoContent1.offsetWidth) {
                        videoScroller.scrollLeft -= videoContent1.offsetWidth;
                    }
                }
                requestAnimationFrame(autoScrollVideo);
            }

            if (videoScroller && videoContent1) {
                autoScrollVideo();

                videoScroller.addEventListener('touchstart', () => vIsUserInteracting = true, {passive: true});
                videoScroller.addEventListener('touchend', () => vIsUserInteracting = false, {passive: true});

                videoScroller.addEventListener('mousedown', (e) => {
                    vIsUserInteracting = true;
                    vIsDown = true;
                    vStartX = e.pageX - videoScroller.offsetLeft;
                    vScrollLeft = videoScroller.scrollLeft;
                    videoScroller.classList.add('cursor-grabbing');
                });
                videoScroller.addEventListener('mouseleave', () => {
                    vIsUserInteracting = false;
                    vIsDown = false;
                    videoScroller.classList.remove('cursor-grabbing');
                });
                videoScroller.addEventListener('mouseup', () => {
                    vIsUserInteracting = false;
                    vIsDown = false;
                    videoScroller.classList.remove('cursor-grabbing');
                });
                videoScroller.addEventListener('mousemove', (e) => {
                    if (!vIsDown) return;
                    e.preventDefault();
                    const x = e.pageX - videoScroller.offsetLeft;
                    const walk = (x - vStartX) * 1.5;
                    videoScroller.scrollLeft = vScrollLeft - walk;
                });
            }
        });

        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

        var ytApiLoaded = false;
        window.isVideoPlaying = false;
        function onYouTubeIframeAPIReady() { ytApiLoaded = true; }

        function loadVideo(element) {
            const videoId = element.getAttribute('data-vid');
            element.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });

            const uniqueId = 'ytplayer-' + Math.random().toString(36).substr(2, 9);
            element.innerHTML = `<div id="${uniqueId}" class="absolute inset-0 w-full h-full z-30 rounded-[2rem]"></div>`;
            element.onclick = null;
            element.classList.remove('cursor-pointer', 'group');

            window.isVideoPlaying = true;

            if (ytApiLoaded) {
                new YT.Player(uniqueId, {
                    videoId: videoId,
                    playerVars: { 'autoplay': 1, 'rel': 0, 'modestbranding': 1, 'playsinline': 1 },
                    events: {
                        'onStateChange': function(event) {
                            if (event.data === YT.PlayerState.PLAYING || event.data === YT.PlayerState.BUFFERING) {
                                window.isVideoPlaying = true;
                            } else {
                                window.isVideoPlaying = false;
                            }
                        }
                    }
                });
            } else {
                element.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1&playsinline=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full z-30 rounded-[2rem]"></iframe>`;
            }
        }
    </script>
<?php include __DIR__ . '/includes/floating-contact.php'; ?>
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
