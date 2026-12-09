<?php
// Compute path prefix based on file existence to ensure proper linking regardless of page location or hosting directory
$path_prefix = '';
if (file_exists('index.php')) {
    $path_prefix = '';
} elseif (file_exists('../index.php')) {
    $path_prefix = '../';
} elseif (file_exists('../../index.php')) {
    $path_prefix = '../../';
}
?>

        <!-- ================= FOOTER ================= -->
        <footer class="bg-brand-dark pt-10 lg:pt-16 pb-8 px-6 lg:px-8 relative overflow-hidden z-30 border-t border-white/5">
            <div class="absolute bottom-0 left-0 w-full text-center pointer-events-none select-none overflow-hidden translate-y-1/4">
                <span class="text-[16vw] font-black text-white/[0.03] leading-none tracking-tighter font-heading">FINEDOTS</span>
            </div>

            <div class="max-w-7xl mx-auto relative z-10">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-x-4 gap-y-8 lg:gap-8 mb-10 lg:mb-16">
                    <!-- Column 1: Logo & Info (centered while it spans the full width, below lg) -->
                    <div class="col-span-2 md:col-span-4 lg:col-span-2 flex flex-col items-center text-center lg:block lg:text-left">
                        <a href="<?php echo $path_prefix; ?>index.php" class="flex items-center gap-2 mb-4 lg:mb-6 group hover:opacity-80 transition-opacity">
                            <img src="<?php echo $path_prefix; ?>assets/images/Logos/FineDots-white-logo.png" alt="FineDots Logo" class="h-8 w-auto object-contain" loading="lazy" decoding="async" onerror="this.style.display='none'">
                            <span class="text-2xl lg:text-3xl font-black tracking-tight text-white font-heading">FineDots</span>
                        </a>
                        <p class="text-brand-slate text-xs lg:text-base font-medium leading-relaxed mb-6 lg:mb-8 max-w-sm">
                            Way Of Excellence
                        </p>
                        <div class="flex gap-4">
                            <a href="https://www.facebook.com/share/1EPGgBhMWs/" target="_blank" aria-label="Facebook" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-all"><i class="ph-fill ph-facebook-logo text-lg lg:text-xl"></i></a>
                            <a href="https://www.instagram.com/grandledofficial?igsh=MWE5ZjB0aXBxcXczeA%3D%3D" target="_blank" aria-label="Instagram" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-all"><i class="ph-fill ph-instagram-logo text-lg lg:text-xl"></i></a>
                            <a href="https://wa.me/918825521101" target="_blank" aria-label="WhatsApp" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-all"><i class="ph-fill ph-whatsapp-logo text-lg lg:text-xl"></i></a>
                            <a href="https://www.youtube.com/@Grandled_FineDots" target="_blank" aria-label="YouTube" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-all"><i class="ph-fill ph-youtube-logo text-lg lg:text-xl"></i></a>
                            <a href="https://whatsapp.com/channel/0029VbDOYsl1yT24B4l7Ga2R" aria-label="Communities" class="w-10 h-10 lg:w-12 lg:h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-brand-red hover:border-brand-red transition-all"><i class="ph-fill ph-users-three text-lg lg:text-xl"></i></a>
                        </div>

                        <!-- Latest Instagram posts (FineDots FeedSnap feed, loaded when the footer nears the viewport) -->
                        <div id="footer-instagram" class="footer-ig" data-feed-id="RRpjPfvt">
                            <p class="footer-ig__title">Latest on Instagram</p>
                            <ul class="footer-ig__grid" aria-label="Latest Instagram posts">
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                                <li class="footer-ig__tile is-placeholder" aria-hidden="true"></li>
                            </ul>
                        </div>
                    </div>
                                                                                                                                                                                    
                    <!-- Column 2: Quick Links -->
                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                        <h4 class="text-white font-bold mb-3 lg:mb-4 uppercase tracking-widest text-[10px] lg:text-[11px]">Quick Links</h4>
                        <ul class="space-y-3">
                            <li><a href="<?php echo $path_prefix; ?>index.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Home</a></li>
                            <li><a href="<?php echo $path_prefix; ?>about.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">About Us</a></li>
                            <li><a href="<?php echo $path_prefix; ?>blogs.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Blogs</a></li>
                            <li><a href="<?php echo $path_prefix; ?>downloads.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Downloads</a></li>
                            <li><a href="<?php echo $path_prefix; ?>index.html" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Portal</a></li>
                            <li><a href="https://finedots.in/privacy-policy" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Privacy Policy</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Portals -->
                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                        <h4 class="text-white font-bold mb-3 lg:mb-4 uppercase tracking-widest text-[10px] lg:text-[11px]">Portals</h4>
                        <ul class="space-y-3">
                            <li><a href="<?php echo $path_prefix; ?>join.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Join Us</a></li>
                            <li><a href="https://career.finedots.in/jobs/Careers" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Careers</a></li>
                            <li><a href="<?php echo $path_prefix; ?>signin.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Sign In</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Products -->
                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                        <h4 class="text-white font-bold mb-3 lg:mb-4 uppercase tracking-widest text-[10px] lg:text-[11px]">Products</h4>
                        <ul class="space-y-3">
                            <li><a href="<?php echo $path_prefix; ?>products/indoor-video-walls.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Indoor Video Walls</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products/outdoor-video-walls.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Outdoor Video Walls</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products/creative-displays.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Creative Displays</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products/vehicle-advertising-displays.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Vehicle Advertising</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products/3d-video-walls.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">3D Video Walls</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products/industrial-displays.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Industrial Displays</a></li>
                            <li><a href="<?php echo $path_prefix; ?>products.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">View all Products</a></li>
                        </ul>
                    </div>
                    
                    <!-- Column 5: Solutions -->
                    <div class="col-span-1 md:col-span-1 lg:col-span-1">
                        <h4 class="text-white font-bold mb-3 lg:mb-4 uppercase tracking-widest text-[10px] lg:text-[11px]">Solutions</h4>
                        <ul class="space-y-3">
                            <li><a href="<?php echo $path_prefix; ?>solutions/advertising-solutions.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Advertising</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/bus-solutions.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Bus Solutions</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/educational-institution.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Educational Institutions</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/hospitals-video-walls.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Hospitals Video Walls</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/highways-traffic.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Highways & Traffic</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/retail-solutions.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Retail Solutions</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/restaurants-pubs.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Restaurants & Pubs</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/media-entertainment.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Media & Entertainment</a></li>
                            <li><a href="<?php echo $path_prefix; ?>solutions/worship-solutions.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">Worship Solutions</a></li>                                                                                                               
                            <li><a href="<?php echo $path_prefix; ?>solutions.php" class="text-brand-slate hover:text-white transition-colors font-medium text-xs lg:text-sm">View all Solutions</a></li>
                        </ul>
                    </div>
                    
                    <!-- Column 6: Contact -->
                    <div class="col-span-2 md:col-span-4 lg:col-span-2">
                        <h4 class="text-white font-bold mb-3 lg:mb-4 uppercase tracking-widest text-[10px] lg:text-[11px]">Contact</h4>
                        <ul class="space-y-3 text-brand-slate font-medium text-xs lg:text-sm">
                            <li class="flex items-start gap-3">
                                <i class="ph-fill ph-map-pin text-brand-red text-base lg:text-lg mt-0.5 shrink-0"></i>
                                <span class="leading-relaxed"> 3/343, MK Nagar<br>behind Dharan Hospital,<br>Seelanaickenpatti, Salem,<br>Tamil Nadu 636201</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="ph-fill ph-phone text-brand-red text-base lg:text-lg shrink-0"></i>
                                <a href="tel:+918825521101" class="hover:text-white transition-colors whitespace-nowrap">+91 8825521101</a>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="ph-fill ph-envelope-simple text-brand-red text-base lg:text-lg shrink-0"></i>
                                <a href="mailto:info@finedots.in" class="hover:text-white transition-colors whitespace-nowrap">info@finedots.in</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Bottom Footer Strip -->
                <div class="border-t border-white/10 pt-6 flex flex-col gap-6">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
                        <p class="text-brand-slate text-[9px] lg:text-[11px] font-bold tracking-wider uppercase">&copy; 2026 FineDots Visual Technology. All rights reserved.</p>
                        
                        <div class="flex items-center gap-2 text-brand-red text-[9px] lg:text-[11px] font-bold tracking-wider uppercase">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Way of Excellence
                        </div>
                    </div>

                    <div class="flex justify-center items-center">
                        <a href="https://www.strixova.com" target="_blank" class="text-brand-slate hover:text-brand-light text-[9px] lg:text-[11px] font-bold tracking-wider uppercase transition-colors flex items-center justify-center gap-1 group">
                            Designed and Developed By <span class="text-white group-hover:text-brand-red transition-colors ml-1">STRIXOVA</span>
                            <i class="ph-bold ph-arrow-up-right text-brand-red group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform text-xs lg:text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
            
        </footer>

        <?php if (!defined('FINEDOTS_FOOTER_INSTAGRAM')) { define('FINEDOTS_FOOTER_INSTAGRAM', true); ?>
        <script>
            (function () {
                var root = document.getElementById('footer-instagram');
                if (!root || !window.fetch) return;

                var feedId = root.getAttribute('data-feed-id');
                var apiBase = 'https://feedsnap.app';
                var cacheKey = 'fd-footer-ig:' + feedId;
                var cacheTtl = 15 * 60 * 1000;
                var postLimit = 6;
                var started = false;

                function absolute(url) {
                    if (!url) return '';
                    return url.charAt(0) === '/' ? apiBase + url : url;
                }

                // FeedSnap serves resizable images from its own API paths; request a small thumbnail.
                function thumbnail(url) {
                    url = absolute(url);
                    if (/\/api\/(media|feed\/img|post\/img)\//.test(url)) {
                        url += (url.indexOf('?') === -1 ? '?' : '&') + 'w=320';
                    }
                    return url;
                }

                function safeLink(url) {
                    return /^https:\/\//i.test(url || '') ? url : '';
                }

                function normalise(posts) {
                    var items = [];
                    for (var i = 0; i < posts.length && items.length < postLimit; i++) {
                        var post = posts[i] || {};
                        var image = post.image_url || (post.children && post.children[0] && post.children[0].image_url);
                        var href = safeLink(post.permalink) || safeLink(post.link_url);
                        if (!image || !href) continue;
                        items.push({
                            href: href,
                            image: thumbnail(image),
                            type: post.media_type === 'VIDEO' ? 'video'
                                : (post.media_type === 'CAROUSEL_ALBUM' ? 'carousel' : 'image'),
                            caption: String(post.caption || '').replace(/\s+/g, ' ').trim().slice(0, 90)
                        });
                    }
                    return items;
                }

                function readCache() {
                    try {
                        var cached = JSON.parse(sessionStorage.getItem(cacheKey) || 'null');
                        if (cached && Date.now() - cached.time < cacheTtl && cached.items && cached.items.length) {
                            return cached.items;
                        }
                    } catch (e) {}
                    return null;
                }

                function writeCache(items) {
                    try {
                        sessionStorage.setItem(cacheKey, JSON.stringify({ time: Date.now(), items: items }));
                    } catch (e) {}
                }

                var icons = {
                    video: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11.04-6.86a1 1 0 0 0 0-1.72L9.5 4.28A1 1 0 0 0 8 5.14Z"/></svg>',
                    carousel: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 3h11a3 3 0 0 1 3 3v11a1 1 0 0 1-2 0V6a1 1 0 0 0-1-1H7a1 1 0 0 1 0-2Zm-1 4h9a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/></svg>'
                };

                function render(items) {
                    var grid = root.querySelector('.footer-ig__grid');
                    var fragment = document.createDocumentFragment();
                    items.forEach(function (item) {
                        var tile = document.createElement('li');
                        tile.className = 'footer-ig__tile';

                        var link = document.createElement('a');
                        link.href = item.href;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        link.className = 'footer-ig__link';
                        link.setAttribute('aria-label', (item.type === 'video' ? 'Instagram reel' : 'Instagram post') + (item.caption ? ': ' + item.caption : '') + ' (opens in a new tab)');

                        var img = document.createElement('img');
                        img.src = item.image;
                        img.alt = '';
                        img.loading = 'lazy';
                        img.decoding = 'async';
                        img.width = 160;
                        img.height = 160;
                        img.addEventListener('error', function () { tile.classList.add('is-broken'); });
                        link.appendChild(img);

                        if (icons[item.type]) {
                            var badge = document.createElement('span');
                            badge.className = 'footer-ig__badge';
                            badge.innerHTML = icons[item.type];
                            link.appendChild(badge);
                        }

                        var hover = document.createElement('span');
                        hover.className = 'footer-ig__hover';
                        hover.setAttribute('aria-hidden', 'true');
                        hover.innerHTML = '<i class="ph-fill ph-instagram-logo"></i>';
                        link.appendChild(hover);

                        tile.appendChild(link);
                        fragment.appendChild(tile);
                    });
                    grid.replaceChildren(fragment);
                    root.classList.add('is-loaded');
                }

                function fail() {
                    root.hidden = true;
                }

                function load() {
                    if (started) return;
                    started = true;

                    var cached = readCache();
                    if (cached) { render(cached); return; }

                    var controller = 'AbortController' in window ? new AbortController() : null;
                    var timer = controller ? setTimeout(function () { controller.abort(); }, 10000) : 0;
                    fetch(apiBase + '/api/feed/' + encodeURIComponent(feedId), controller ? { signal: controller.signal } : {})
                        .then(function (response) {
                            if (!response.ok) throw new Error('Feed request failed');
                            return response.json();
                        })
                        .then(function (data) {
                            clearTimeout(timer);
                            var items = normalise((data && (data.all_posts || data.posts)) || []);
                            if (!items.length) { fail(); return; }
                            writeCache(items);
                            render(items);
                        })
                        .catch(function () {
                            clearTimeout(timer);
                            fail();
                        });
                }

                if ('IntersectionObserver' in window) {
                    var observer = new IntersectionObserver(function (entries) {
                        if (entries.some(function (entry) { return entry.isIntersecting; })) {
                            observer.disconnect();
                            load();
                        }
                    }, { rootMargin: '600px 0px' });
                    observer.observe(root);
                } else {
                    window.addEventListener('load', load);
                }
            })();
        </script>
        <?php } ?>

        <?php
        $salesIqRequestPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $salesIqPageName = basename($salesIqRequestPath);
        $salesIqIsExcludedPage = $salesIqPageName === 'newsletter-admin.php'
            || strpos($salesIqRequestPath, '/portal/') !== false;

        if (!$salesIqIsExcludedPage && !defined('FINEDOTS_SALESIQ_EMBEDDED')) {
            define('FINEDOTS_SALESIQ_EMBEDDED', true);
        ?>
            <script>
                (function () {
                    var pageBody = document.body;
                    if (!pageBody
                        || document.documentElement.hasAttribute('data-no-tracking')
                        || pageBody.hasAttribute('data-no-tracking')
                        || document.getElementById('zsiqscript')) {
                        return;
                    }

                    window.$zoho = window.$zoho || {};
                    window.$zoho.salesiq = window.$zoho.salesiq || { ready: function () {} };

                    var salesIqScript = document.createElement('script');
                    salesIqScript.id = 'zsiqscript';
                    salesIqScript.src = 'https://salesiq.zohopublic.in/widget?wc=siqc9c77b5a49e1315dacedd1a0f23ffb0fa0b672d449cd2ad3d666bc7888c439cac5c65c729eaf00fcb9da78c00018f364';
                    salesIqScript.defer = true;
                    salesIqScript.async = true;
                    pageBody.appendChild(salesIqScript);
                })();
            </script>
        <?php
        }
        ?>
