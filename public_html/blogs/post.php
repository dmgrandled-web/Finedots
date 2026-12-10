<?php require_once __DIR__ . '/../includes/cms.php'; ?>
<?php
// The article: from the FineDots CMS (native blogs), or the Zoho Sites feed while the blog source
// is still 'zoho' (see includes/blog-native.php). Sends 301/404/410 for moved or removed articles.
require_once __DIR__ . '/../includes/blog-native.php';
$post = fdb_article_for_request($GLOBALS['FDB_DISPATCHED'] ?? null);
$blogAuthorName = $post['author'];
$blogAuthorImage = $post['author_image'];
$blogAuthorDesignation = $post['author_designation'] ?? '';
$blogAuthorBio = $post['author_bio'] ?? '';
$displayAuthorName = $post['author'] !== '' ? $post['author'] : 'Author information unavailable';
$heroImage = $post['image'] !== '' ? $post['image'] : '../blogs/images/banner/blog-1-banner.webp';
$pageDescription = isset($post['cms']) ? fdb_description($post) : ($post['excerpt'] !== '' ? $post['excerpt'] : ($post['title'] . ' by FineDots Visual Technology.'));
$pageTitle = isset($post['cms']) ? fdb_title($post) : $post['title'] . ' | FineDots Blog';
$blogCommentArticleSlug = $post['slug'];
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
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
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
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/images/Logos/FineDots-Logo.ico">

    <!-- Google Fonts -->
    <link rel="preload" href="/assets/fonts/PlusJakartaSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/css/site.min.css">
    <link rel="stylesheet" href="/assets/css/blog-comments.css?v=1">

    <!-- Tailwind CSS -->


    <!-- Phosphor Icons -->


    <!-- Tailwind Configuration -->
    

    <style>
        /* ---------------- Typography ---------------- */
        @font-face {
            font-family: 'Zoho Puvi';
            src: url('../assets/zoho%20puvi%20fonts/Zoho%20Puvi%20Semibold.ttf') format('truetype');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Zoho Puvi Extrablack';
            src: url('../assets/zoho%20puvi%20fonts/Zoho%20Puvi%20Extrablack.ttf') format('truetype');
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

        /* ---------------- Editorial Content Styles ---------------- */
        .editorial-content p { margin-bottom: 1.5rem; line-height: 1.8; font-size: 1.125rem; color: #7b7a84; font-weight: 500; text-align: left; }
        .editorial-content h2 { font-family: 'Zoho Puvi', sans-serif; font-size: 2rem; font-weight: 900; color: #111111; margin-top: 2.75rem; margin-bottom: 1.25rem; letter-spacing: -0.02em; text-align: left; }
        .editorial-content h3 { font-family: 'Zoho Puvi', sans-serif; font-size: 1.375rem; font-weight: 800; color: #111111; margin-top: 2rem; margin-bottom: 0.75rem; text-align: left; }
        .editorial-content ul { list-style-type: none; padding-left: 0; margin-bottom: 2rem; margin-top: 1.25rem; }
        .editorial-content ul li { position: relative; padding-left: 2rem; margin-bottom: 0.85rem; font-size: 1.0625rem; color: #111111; font-weight: 600; text-align: left; }
        .editorial-content ul li::before {
            content: '→';
            position: absolute;
            left: 0;
            top: 0;
            color: #be0509;
            font-size: 1.15rem;
        }
        .editorial-content img {
            max-width: 100%;
            height: auto;
            border-radius: 1.5rem;
            margin: 2rem 0;
            box-shadow: 0 20px 40px -10px rgba(17, 17, 17, 0.08);
            border: 1px solid rgba(194, 194, 194, 0.35);
        }
        .editorial-content a { color: #be0509; font-weight: 700; text-decoration: underline; }
        .editorial-content blockquote {
            border-left: 4px solid #be0509;
            padding-left: 1.5rem;
            margin: 2.5rem 0;
            font-size: 1.35rem;
            font-weight: 700;
            color: #111111;
            font-style: italic;
            line-height: 1.4;
        }
        /* Initial Hide for GSAP Reveal */
        .reveal-up { opacity: 0; transform: translateY(30px); }
    </style>
    <link rel="stylesheet" href="/assets/css/blog-content.css?v=1">
<?= fdb_head($post) ?>
</head>
<body class="selection:bg-brand-red selection:text-white relative bg-white flex flex-col min-h-screen">

    <!-- ================= FLOATING NAVIGATION ================= -->
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="flex-grow flex flex-col bg-white" id="main-wrapper">

        <!-- ================= 1. ARTICLE HERO ================= -->
        <section class="relative pt-40 pb-20 md:pt-48 md:pb-24 overflow-hidden min-h-[60vh] flex items-end">
            <div class="absolute inset-0 z-0 bg-brand-dark">
                <img
                    src="<?php echo htmlspecialchars($heroImage, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($post['image_alt'] ?? $post['title'], ENT_QUOTES, 'UTF-8'); ?>"
                    class="w-full h-full object-cover opacity-50 parallax"
                    data-speed="0.2"
                    onerror="this.src='../blogs/images/banner/blog-1-banner.webp'"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-brand-dark/90 via-transparent to-transparent"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
                <!-- Breadcrumb -->
                <div class="flex items-center gap-3 mb-6 reveal-up">
                    <a href="../index.php" class="text-white/60 hover:text-white font-bold text-[10px] uppercase tracking-widest transition-colors flex items-center gap-2">
                        <i class="ph-bold ph-arrow-left"></i> Home
                    </a>
                    <span class="text-white/30">•</span>
                    <a href="../blogs.php" class="bg-brand-red text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full hover:opacity-90 transition-opacity">Blogs</a>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-[4.5rem] font-black text-white font-heading tracking-tighter leading-[1.05] mb-6 max-w-5xl reveal-up" style="transition-delay: 0.1s;">
                    <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                </h1>

                <div class="flex flex-wrap items-center gap-6 text-brand-light font-bold text-xs uppercase tracking-widest reveal-up" style="transition-delay: 0.2s;">
                    <?php if ($post['formatted_date'] !== ''): ?>
                        <div class="flex items-center gap-2">
                            <i class="ph-bold ph-calendar-blank text-brand-red text-lg"></i> <?php echo htmlspecialchars($post['formatted_date'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center gap-2">
                        <i class="ph-bold ph-clock text-brand-red text-lg"></i> <?php echo htmlspecialchars($post['read_time'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ph-bold ph-user text-brand-red text-lg"></i> <?php echo htmlspecialchars($displayAuthorName, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= 2. CONTENT & SIDEBAR ================= -->
        <section class="py-16 md:py-24 relative bg-white z-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-16 lg:gap-24 relative">

                    <!-- Left: Main Article Content -->
                    <div class="w-full lg:w-[65%] editorial-content">
                        <div class="reveal-up">
                            <?php echo fdb_render_content($post); ?>
                        </div>

                        <?php include __DIR__ . '/../includes/blog-author.php'; ?>

                        <!-- Share Component -->
                        <div class="mt-16 pt-8 border-t border-brand-light/30 flex items-center justify-between reveal-up">
                            <span class="text-brand-dark font-bold uppercase tracking-widest text-xs">Share this post</span>
                            <div class="flex gap-3">
                                <button type="button" onclick="sharePost('twitter')" aria-label="Share on X" class="w-10 h-10 rounded-full border border-brand-light/60 flex items-center justify-center text-brand-dark hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-twitter-logo text-lg"></i></button>
                                <button type="button" onclick="sharePost('linkedin')" aria-label="Share on LinkedIn" class="w-10 h-10 rounded-full border border-brand-light/60 flex items-center justify-center text-brand-dark hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-linkedin-logo text-lg"></i></button>
                                <button type="button" onclick="sharePost('copy', this)" aria-label="Copy link" class="w-10 h-10 rounded-full border border-brand-light/60 flex items-center justify-center text-brand-dark hover:bg-brand-red hover:text-white hover:border-brand-red transition-all"><i class="ph-fill ph-link text-lg"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Sticky Sidebar -->
                    <div class="w-full lg:w-[35%] relative">
                        <div class="sticky top-32 reveal-up space-y-6">
                            <div class="bg-brand-surface border border-brand-light/30 rounded-[2rem] p-8 lg:p-10 shadow-glass">
                                <h3 class="text-xl font-black text-brand-dark font-heading mb-6 flex items-center gap-3">
                                    <i class="ph-fill ph-target text-brand-red text-2xl"></i> FineDots LED Solutions
                                </h3>

                                <div class="space-y-6">
                                    <div class="pb-6 border-b border-brand-light/30">
                                        <p class="text-brand-slate text-[10px] font-bold uppercase tracking-widest mb-1">Display Grade</p>
                                        <p class="text-brand-dark font-black text-lg">Indoor &amp; Outdoor LED Walls</p>
                                    </div>
                                    <div class="pb-6 border-b border-brand-light/30">
                                        <p class="text-brand-slate text-[10px] font-bold uppercase tracking-widest mb-1">Support</p>
                                        <p class="text-brand-dark font-black text-lg">End-to-End Consultation &amp; Setup</p>
                                    </div>
                                    <div>
                                        <p class="text-brand-slate text-[10px] font-bold uppercase tracking-widest mb-1">Explore</p>
                                        <div class="flex flex-wrap gap-2 mt-2">
                                            <a href="<?= fdc_href('product', 'indoor-video-walls', '../products/indoor-video-walls.php', '../') ?>" class="bg-white border border-brand-light/40 text-brand-dark hover:border-brand-red hover:text-brand-red text-[10px] font-bold px-3 py-1 rounded-full transition-colors">Indoor Walls</a>
                                            <a href="<?= fdc_href('product', 'outdoor-video-walls', '../products/outdoor-video-walls.php', '../') ?>" class="bg-white border border-brand-light/40 text-brand-dark hover:border-brand-red hover:text-brand-red text-[10px] font-bold px-3 py-1 rounded-full transition-colors">Outdoor Walls</a>
                                            <a href="<?= fdc_href('product', '3d-video-walls', '../products/3d-video-walls.php', '../') ?>" class="bg-white border border-brand-light/40 text-brand-dark hover:border-brand-red hover:text-brand-red text-[10px] font-bold px-3 py-1 rounded-full transition-colors">3D Video Walls</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-10 space-y-3">
                                    <a href="../contact.php" class="w-full bg-brand-dark text-white py-4 rounded-full font-bold text-xs tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg flex items-center justify-center gap-2 group">
                                        Get a Custom Quote <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <a href="../blogs.php" class="w-full bg-white border border-brand-light/50 text-brand-dark py-3.5 rounded-full font-bold text-xs tracking-widest uppercase transition-all duration-300 hover:border-brand-dark flex items-center justify-center gap-2">
                                        <i class="ph-bold ph-arrow-left"></i> All Blogs
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php include __DIR__ . '/../includes/blog-comments.php'; ?>

        <!-- ================= 3. BOTTOM CTA SECTION ================= -->
        <section id="contact" class="py-16 md:py-24 relative bg-brand-dark overflow-hidden text-center rounded-t-[2.5rem] md:rounded-t-[4rem] z-20 shadow-[0_-20px_50px_rgba(0,0,0,0.2)]">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-brand-red/30 blur-[80px] md:blur-[120px] rounded-full pointer-events-none animate-pulse"></div>

            <div class="max-w-4xl mx-auto px-6 relative z-10 flex flex-col items-center reveal-up">
                <i class="ph-bold ph-lightning text-4xl text-brand-red mb-6 animate-bounce"></i>
                <h2 class="text-4xl md:text-5xl lg:text-[4rem] font-black text-white mb-4 tracking-tighter leading-[1.1] uppercase font-heading">
                    Empower your <br>
                    <span class="text-brand-slate">Space.</span>
                </h2>
                <p class="text-base md:text-lg text-brand-light mb-8 font-medium max-w-2xl leading-relaxed">
                    Our engineering team specializes in custom LED architecture. Let us build a bespoke visual experience tailored exactly to your environment.
                </p>

                <a href="../contact.php" class="bg-brand-red text-white px-8 py-4 lg:px-10 lg:py-5 rounded-full font-black tracking-widest uppercase text-sm transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(190,5,9,0.4)] flex items-center gap-3">
                    Start Custom Project <i class="ph-bold ph-arrow-right text-lg"></i>
                </a>
            </div>
        </section>

    </main>

    <!-- ================= PREMIUM FOOTER ================= -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- GSAP Scripts -->
    <script src="/assets/js/vendor.min.js" defer></script>


    <script>
        function sharePost(platform, btn) {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            if (platform === 'twitter') {
                window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank', 'noopener');
            } else if (platform === 'linkedin') {
                window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'noopener');
            } else if (platform === 'copy' && navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    if (btn) {
                        const icon = btn.querySelector('i');
                        if (icon) {
                            icon.classList.replace('ph-link', 'ph-check');
                            setTimeout(() => icon.classList.replace('ph-check', 'ph-link'), 1500);
                        }
                    }
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // Reveal header
            gsap.to("#header", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 });

            // 1. Navbar Scroll Logic
            const header = document.getElementById('header');
            const navbar = document.getElementById('navbar');

            window.addEventListener('scroll', () => {
                if (header && navbar) {
                    if (window.scrollY > 50) {
                        header.classList.add('pt-2');
                        header.classList.remove('pt-4');
                        navbar.classList.add('py-2', 'bg-white/95', 'shadow-sm');
                        navbar.classList.remove('py-3', 'bg-white/85');
                    } else {
                        header.classList.add('pt-4');
                        header.classList.remove('pt-2');
                        navbar.classList.add('py-3', 'bg-white/85');
                        navbar.classList.remove('py-2', 'bg-white/95', 'shadow-sm');
                    }
                }
            });

            // 2. Mobile Menu Toggle
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            let isMenuOpen = false;

            function toggleMenu() {
                if (!mobileMenu || !menuIcon) return;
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
            gsap.utils.toArray('.reveal-up').forEach(elem => {
                gsap.fromTo(elem,
                    { opacity: 0, y: 30 },
                    {
                        scrollTrigger: {
                            trigger: elem,
                            start: "top 90%"
                        },
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: "power3.out"
                    }
                );
            });
        });
    </script>
<?php include __DIR__ . '/../includes/floating-contact.php'; ?>
</body>

</html>
