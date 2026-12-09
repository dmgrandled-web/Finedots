<?php
$blogAuthorName = isset($blogAuthorName) && is_string($blogAuthorName) ? trim($blogAuthorName) : '';
$blogAuthorImage = isset($blogAuthorImage) && is_string($blogAuthorImage) ? trim($blogAuthorImage) : '';
$blogAuthorDisplayName = $blogAuthorName !== '' ? $blogAuthorName : 'Author information unavailable';
?>
<section class="mt-12 flex items-center gap-4 border-y border-brand-light/40 py-6 reveal-up" aria-label="Article author">
    <div class="relative flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full border border-brand-light/40 bg-brand-surface" aria-hidden="true">
        <svg class="h-9 w-9 text-brand-slate" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"></circle>
            <path d="M5 20c.7-3.5 3.2-5.3 7-5.3s6.3 1.8 7 5.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
        </svg>
        <?php if ($blogAuthorImage !== ''): ?>
            <img
                src="<?php echo htmlspecialchars($blogAuthorImage, ENT_QUOTES, 'UTF-8'); ?>"
                alt=""
                loading="lazy"
                decoding="async"
                class="absolute inset-0 h-full w-full rounded-full object-cover"
                onerror="this.style.display='none'"
            >
        <?php endif; ?>
    </div>
    <div class="min-w-0">
        <div class="mb-1 text-[10px] font-extrabold tracking-[0.2em] uppercase text-brand-red">AUTHOR</div>
        <div class="break-words text-lg font-black leading-snug text-brand-dark"><?php echo htmlspecialchars($blogAuthorDisplayName, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</section>
