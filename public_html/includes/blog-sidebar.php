<?php
/**
 * The one "Explore" sidebar shown on every FineDots blog article.
 *
 * Included by blogs/post.php (every article written in the WMS, and every migrated article),
 * by the two hand-written articles in blogs/, and by includes/cms-templates/blog.php.
 * Change the product buttons or the CTA here only: nothing about this sidebar is stored
 * per article or in the database.
 *
 * Product links resolve through the CMS (fdc_url), so a product renamed in the WMS keeps
 * working, and a product unpublished there drops out instead of linking to a dead page.
 */
require_once __DIR__ . '/cms.php';

if (!defined('FD_BLOG_SIDEBAR')) {
    define('FD_BLOG_SIDEBAR', [
        // [label, product file slug, optional #anchor on that product page]
        'products' => [
            ['Indoor Video Walls', 'indoor-video-walls', ''],
            ['Outdoor Video Walls', 'outdoor-video-walls', ''],
            ['Digital Out of Home', 'outdoor-video-walls', ''],      // DOOH screens live on the outdoor page (same as the homepage hero)
            ['Vehicle Advertising Displays', 'vehicle-advertising-displays', ''],
            ['Creative Displays', 'creative-displays', ''],
            ['Curved Displays', 'creative-displays', '#flexible'],   // the Flexible / curved LED section
        ],
        'cta_label' => 'Get a Custom Quote',
        'cta_url' => 'https://cpq.finedots.in',
        'all_blogs_url' => '/blogs',
    ]);
}
$fdSidebar = FD_BLOG_SIDEBAR;
?>
<!-- Right: Sticky Explore Sidebar (shared: includes/blog-sidebar.php) -->
<aside class="w-full lg:w-[35%] relative fd-explore-col" aria-label="Explore FineDots products">
    <div class="sticky top-32 reveal-up fd-explore-sticky">
        <style>
            .fd-explore{background:#f9f9f9;border:1px solid rgba(194,194,194,.3);border-radius:2rem;padding:2rem}
            .fd-explore-title{font-size:1.5rem;font-weight:900;color:#111;margin:0 0 1.25rem;letter-spacing:-.01em;line-height:1.2}
            .fd-explore-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:.625rem}
            .fd-explore-link{display:flex;align-items:center;justify-content:space-between;gap:1rem;width:100%;min-height:3.25rem;padding:.75rem 1.125rem;background:#fff;border:1px solid #e2e2e2;border-radius:.875rem;color:#111;font-size:.9375rem;font-weight:700;line-height:1.3;text-align:left;text-decoration:none;transition:background-color .25s ease,border-color .25s ease,color .25s ease,box-shadow .25s ease}
            .fd-explore-link i{color:#be0509;font-size:1rem;flex-shrink:0;transition:transform .25s ease}
            .fd-explore-link:hover,.fd-explore-link:focus-visible{background:#fff5f5;border-color:#be0509;color:#be0509;box-shadow:0 6px 18px -10px rgba(190,5,9,.45)}
            .fd-explore-link:hover i,.fd-explore-link:focus-visible i{transform:translateX(3px)}
            .fd-explore-link:focus-visible,.fd-explore-cta:focus-visible,.fd-explore-back:focus-visible{outline:2px solid #be0509;outline-offset:2px}
            .fd-explore-actions{margin-top:1.5rem;display:flex;flex-direction:column;gap:.75rem}
            .fd-explore-cta{display:flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:1rem 1.25rem;background:#be0509;color:#fff;border-radius:9999px;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;box-shadow:0 0 22px rgba(190,5,9,.35);transition:background-color .3s ease,box-shadow .3s ease}
            .fd-explore-cta:hover{background:#000;color:#fff;box-shadow:0 0 26px rgba(190,5,9,.5)}
            .fd-explore-cta i{transition:transform .3s ease}
            .fd-explore-cta:hover i{transform:translateX(4px)}
            .fd-explore-back{display:flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:.875rem 1.25rem;background:#fff;border:1px solid rgba(194,194,194,.5);color:#111;border-radius:9999px;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;transition:border-color .3s ease}
            .fd-explore-back:hover{border-color:#111}
            @media (min-width:1024px){
                .fd-explore{padding:2.25rem}
                /* stay clear of the floating navbar; never taller than the screen */
                .fd-explore-sticky{max-height:calc(100vh - 9rem);overflow-y:auto;scrollbar-width:none}
                .fd-explore-sticky::-webkit-scrollbar{display:none}
            }
            @media (max-width:1023px){
                .fd-explore-col{margin-top:-1.5rem} /* tighter gap under the article on phones */
                .fd-explore{padding:1.5rem;border-radius:1.5rem}
                .fd-explore-link{min-height:3.5rem;font-size:1rem}
            }
        </style>
        <div class="fd-explore">
            <h3 class="fd-explore-title font-heading">Explore</h3>
            <ul class="fd-explore-list">
                <?php foreach ($fdSidebar['products'] as [$fdLabel, $fdSlug, $fdAnchor]): ?>
                    <?php if (!fdc_visible('product', $fdSlug)) { continue; } ?>
                    <li>
                        <a class="fd-explore-link" href="<?= fdc_e(fdc_url('product', $fdSlug) . $fdAnchor) ?>">
                            <span><?= fdc_e($fdLabel) ?></span>
                            <i class="ph-bold ph-arrow-right" aria-hidden="true"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="fd-explore-actions">
                <a class="fd-explore-cta" href="<?= fdc_e($fdSidebar['cta_url']) ?>">
                    <?= fdc_e($fdSidebar['cta_label']) ?> <i class="ph-bold ph-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="fd-explore-back" href="<?= fdc_e($fdSidebar['all_blogs_url']) ?>">
                    <i class="ph-bold ph-arrow-left" aria-hidden="true"></i> All Blogs
                </a>
            </div>
        </div>
    </div>
</aside>
