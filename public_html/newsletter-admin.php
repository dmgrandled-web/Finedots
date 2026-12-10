<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="same-origin">
    <title>Newsletter Subscribers | FineDots Administration</title>
    <link rel="stylesheet" href="/assets/css/site.min.css?v=20261210">
</head>
<body class="bg-brand-dark text-white">
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="min-h-[65vh] px-6 py-16 md:py-24">
        <section class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-8">
                <div>
                    <p class="text-brand-red text-xs font-bold uppercase tracking-widest mb-3">FineDots Administration</p>
                    <h1 class="text-3xl md:text-5xl font-black font-heading tracking-tight">Newsletter subscribers</h1>
                    <p class="text-brand-light mt-3">Subscriber data is available only to signed-in administrators.</p>
                </div>
                <a id="newsletter-export" href="/portal/api/?path=admin/newsletter/export" hidden class="bg-brand-red text-white px-6 py-4 rounded-full font-bold uppercase tracking-widest text-xs text-center shadow-glow">
                    Export CSV
                </a>
            </div>

            <p id="newsletter-admin-status" role="status" aria-live="polite" class="text-brand-light mb-4">Loading subscriber records...</p>
            <div class="overflow-x-auto rounded-2xl border border-white/10">
                <table class="w-full min-w-[720px] text-left">
                    <thead class="bg-white/5 text-white text-xs uppercase tracking-widest">
                        <tr>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Subscribed</th>
                            <th class="px-4 py-3">Consent</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Unsubscribed</th>
                        </tr>
                    </thead>
                    <tbody id="newsletter-subscriber-rows"></tbody>
                </table>
            </div>
            <button id="newsletter-load-more" type="button" hidden class="mt-6 bg-white/10 text-white px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest disabled:opacity-50">
                Load more
            </button>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/assets/js/vendor.min.js?v=20261210" defer></script>
    <script src="/assets/js/newsletter-admin.js?v=20261210" defer></script>
</body>
</html>
