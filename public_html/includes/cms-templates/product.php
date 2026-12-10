<?php
/**
 * Product page for products created in the CMS (written product pages keep their own design).
 * Uses only classes that the written product pages already use, so it matches the site.
 */
$item = $GLOBALS['FDC_ITEM'];
$d = $item['data'];
$v = static fn(string $k): string => trim((string) ($d[$k] ?? ''));
$img = static fn(string $p): string => fdc_e(fdc_media_url($p));
$title = $v('title') ?: $item['title'];
$heading = $v('heading') ?: $title;
$fdcPageTitle = $v('seo_title') ?: $title . ' | FineDots Visual Technology';
$fdcMetaDesc = $v('meta_description') ?: $v('short_description');
$fdcHeadExtra = fdc_seo_extra(array_merge($item, ['imported' => null]));
// Like the written pages: the last words of the heading go on the red second line.
$words = preg_split('/\s+/', $heading);
$split = count($words) > 2 ? count($words) - 2 : (count($words) === 2 ? 1 : 0);
$headFirst = implode(' ', array_slice($words, 0, $split));
$headLast = implode(' ', array_slice($words, $split));
$specs = [];
foreach (['pixel_pitch' => 'Pixel Pitch Options', 'brightness' => 'Brightness', 'refresh_rate' => 'Refresh Rate', 'viewing_distance' => 'Viewing Distance', 'dimensions' => 'Dimensions', 'resolution' => 'Resolution', 'ip_rating' => 'IP Rating'] as $k => $label) {
    if ($v($k) !== '') {
        $specs[] = [$label, $v($k)];
    }
}
foreach ((array) ($d['specs'] ?? []) as $s) {
    if (trim((string) ($s['label'] ?? '')) !== '') {
        $specs[] = [(string) $s['label'], (string) ($s['value'] ?? '')];
    }
}
$gallery = array_values(array_filter((array) ($d['gallery'] ?? []), 'is_string'));
$embed = static function (string $url): string {
    if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#', $url, $m)) {
        return 'https://www.youtube.com/embed/' . $m[1];
    }
    if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $m)) {
        return 'https://player.vimeo.com/video/' . $m[1];
    }
    return '';
};
include __DIR__ . '/_top.php';
?>
    <main class="flex-grow flex flex-col bg-[#0a0a0a]" id="main-wrapper">

        <section class="relative w-full h-[100svh] min-h-[800px] flex items-center justify-center overflow-hidden bg-black" id="hero-section">
            <div class="absolute inset-0 z-0 w-full h-full" id="hero-img-container">
                <?php if ($v('hero_image') !== ''): ?>
                <img src="<?= $img($v('hero_image')) ?>" alt="<?= fdc_e($v('hero_alt') ?: $title) ?>" class="w-full h-[110%] object-cover object-center opacity-70 img-zoom hero-bg-parallax">
                <?php endif; ?>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-black/60 z-10"></div>
            <div class="absolute bottom-12 md:bottom-20 left-6 md:left-12 z-30 flex flex-col gap-4 items-start">
                <h1 class="text-4xl md:text-5xl lg:text-[5rem] font-black font-heading tracking-tighter leading-[0.9] text-white uppercase opacity-90 drop-shadow-xl">
                    <?php if ($headFirst !== ''): ?><?= fdc_e($headFirst) ?><br><?php endif; ?>
                    <span class="text-brand-red italic underline decoration-white/20 underline-offset-8 font-action block mt-2"><?= fdc_e($headLast) ?></span>
                </h1>
                <div class="gs-hero-fade flex flex-col md:flex-row gap-4 md:gap-6 items-start md:items-center mt-2">
                    <?php if ($v('subheading') !== ''): ?>
                    <div class="inline-flex items-center gap-3 px-5 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-full">
                        <div class="w-2 h-2 bg-brand-red rounded-full animate-pulse shadow-glow"></div>
                        <span class="text-white font-bold text-[10px] md:text-xs tracking-[0.2em] uppercase"><?= fdc_e($v('subheading')) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($v('tagline') !== ''): ?>
                    <p class="text-brand-red text-xs md:text-sm font-medium tracking-wide uppercase max-w-xs md:max-w-none border-l border-brand-red pl-4"><?= fdc_e($v('tagline')) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <?php if ($v('short_description') !== '' || $v('detailed_description') !== ''): ?>
        <section class="py-24 md:py-32 bg-white relative z-20">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                    <div class="w-full lg:w-5/12">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Overview</h2>
                        <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading"><?= fdc_e($title) ?></h3>
                        <?php if ($v('short_description') !== ''): ?>
                        <p class="text-brand-slate text-lg md:text-xl font-medium leading-relaxed mt-8"><?= nl2br(fdc_e($v('short_description'))) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="w-full lg:w-7/12 fdc-prose"><?= (string) ($d['detailed_description'] ?? '') /* sanitised by the CMS on save */ ?></div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($specs): ?>
        <section class="py-24 md:py-32 bg-white relative border-b border-brand-dark/5" id="specs">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-16 lg:gap-24">
                    <div class="w-full lg:w-7/12 flex flex-col justify-center">
                        <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-8">Specifications</h2>
                        <div class="space-y-6">
                            <?php foreach ($specs as [$label, $value]): ?>
                            <div class="flex justify-between items-center border-b border-brand-dark/10 pb-4 group gap-4">
                                <span class="text-brand-slate text-sm font-medium tracking-wide"><?= fdc_e($label) ?></span>
                                <span class="text-sm sm:text-base md:text-2xl font-black text-brand-dark font-heading group-hover:text-brand-red transition-colors text-right max-w-[60%]"><?= fdc_e($value) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if (count($gallery) >= 2): ?>
                    <div class="w-full lg:w-5/12 grid grid-cols-2 gap-4 h-[400px] md:h-[600px]">
                        <div class="rounded-3xl overflow-hidden group shadow-premium relative">
                            <img loading="lazy" decoding="async" src="<?= $img($gallery[0]) ?>" alt="<?= fdc_e($title) ?>" class="w-full h-full object-cover img-zoom  transition-all duration-500">
                        </div>
                        <div class="rounded-3xl overflow-hidden group shadow-premium relative mt-12">
                            <img loading="lazy" decoding="async" src="<?= $img($gallery[1]) ?>" alt="<?= fdc_e($title) ?>" class="w-full h-full object-cover img-zoom  transition-all duration-500">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php $features = array_values(array_filter((array) ($d['features'] ?? []), static fn($f) => trim((string) ($f['title'] ?? '')) !== '')); ?>
        <?php if ($features): ?>
        <section class="py-24 md:py-32 bg-red-50 relative overflow-hidden" id="visual-highlights">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Performance</h2>
                    <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">Key Features.</h3>
                </div>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8">
                    <?php foreach ($features as $f): ?>
                    <li class="mb-12 p-8 bg-white rounded-3xl border border-brand-light/20 shadow-sm hover-card-depth cursor-default">
                        <span class="flex items-start gap-3">
                            <i class="ph-bold ph-check-circle text-brand-dark mt-1"></i>
                            <span class="text-brand-dark font-bold text-sm"><?= fdc_e($f['title']) ?></span>
                        </span>
                        <?php if (trim((string) ($f['text'] ?? '')) !== ''): ?>
                        <span class="block text-brand-slate text-sm font-medium tracking-wide mt-4"><?= fdc_e($f['text']) ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>

        <?php $videos = array_values(array_filter(array_map(static fn($x) => $embed((string) ($x['url'] ?? '')), (array) ($d['videos'] ?? [])))); ?>
        <?php if ($videos || count($gallery) > 2): ?>
        <section class="py-24 md:py-32 bg-brand-surface relative z-20 border-t border-brand-dark/5">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 md:mb-24">
                    <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Gallery</h2>
                    <h3 class="text-4xl md:text-6xl font-black text-brand-dark tracking-tighter font-heading">In Action.</h3>
                </div>
                <div class="flex flex-col gap-6 lg:gap-10">
                    <?php foreach ($videos as $src): ?>
                    <iframe class="fdc-video shadow-premium" src="<?= fdc_e($src) ?>" title="<?= fdc_e($title) ?> video" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    <?php endforeach; ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                        <?php foreach (array_slice($gallery, count($gallery) > 2 ? 2 : 0) as $g): ?>
                        <div class="relative h-[40vh] md:h-[50vh] rounded-[2rem] overflow-hidden group shadow-premium">
                            <img loading="lazy" decoding="async" src="<?= $img($g) ?>" alt="<?= fdc_e($title) ?>" class="w-full h-full object-cover img-zoom">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <?php $apps = array_values(array_filter(array_map('strval', (array) ($d['applications'] ?? [])), static fn($a) => trim($a) !== '')); ?>
        <section class="py-24 md:py-32 bg-white relative z-20">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <?php if ($apps): ?>
                <h2 class="text-brand-red font-bold text-[10px] tracking-[0.3em] uppercase mb-4">Applications</h2>
                <div class="flex flex-wrap justify-center gap-4 mb-16">
                    <?php foreach ($apps as $a): ?>
                    <span class="inline-flex items-center gap-3 px-5 py-2 bg-brand-surface border border-brand-light/20 rounded-full text-brand-dark font-bold text-sm"><?= fdc_e($a) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="<?= fdc_e($v('cta_url') ?: '/contact') ?>" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                        <?= fdc_e($v('cta_text') ?: 'Contact Us') ?> <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <?php if ($v('brochure') !== ''): ?>
                    <a href="<?= $img($v('brochure')) ?>" target="_blank" rel="noopener" class="cursor-hover inline-flex items-center justify-center gap-3 bg-brand-dark text-white px-8 py-4 rounded-full font-bold text-sm tracking-widest uppercase transition-all duration-300 hover:bg-brand-red shadow-lg hover:shadow-glow group">
                        Download Brochure <i class="ph-bold ph-download-simple"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/_bottom.php';
