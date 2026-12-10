<?php require_once __DIR__ . '/includes/perf.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">
    <title>Unsubscribe | FineDots Visual Technology</title>
    <link rel="stylesheet" href="/assets/css/site.min.css?v=20261210">
</head>
<body class="bg-white text-brand-dark">
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="min-h-[65vh] flex items-center justify-center px-6 py-20">
        <section class="w-full max-w-xl rounded-3xl bg-brand-dark p-8 md:p-12 text-center text-white shadow-premium">
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-6 border border-white/20">
                <i class="ph-fill ph-envelope-open text-brand-red text-3xl" aria-hidden="true"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-black font-heading tracking-tight mb-4">Newsletter preferences</h1>
            <p class="text-brand-light mb-8">Confirm if you would like to stop receiving FineDots newsletter updates.</p>
            <div id="newsletter-unsubscribe-message" role="status" aria-live="polite" hidden></div>
            <form id="newsletter-unsubscribe-form" hidden>
                <button type="submit" class="bg-brand-red text-white px-8 py-4 rounded-full font-bold uppercase tracking-widest text-xs transition-transform duration-300 hover:scale-105 shadow-glow">
                    Confirm unsubscribe
                </button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>
    <script src="/assets/js/newsletter.js?v=20261210" defer></script>
</body>
</html>
