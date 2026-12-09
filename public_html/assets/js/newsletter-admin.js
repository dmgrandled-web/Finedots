(() => {
    const tableBody = document.getElementById('newsletter-subscriber-rows');
    const status = document.getElementById('newsletter-admin-status');
    const loadMore = document.getElementById('newsletter-load-more');
    const exportLink = document.getElementById('newsletter-export');
    if (!tableBody || !status || !loadMore || !exportLink) return;

    let offset = 0;
    const limit = 100;

    function showAccessError(response) {
        status.textContent = response.status === 401 || response.status === 403
            ? 'Administrator sign-in required. Please sign in to the FineDots portal.'
            : 'Unable to load subscriber records. Please try again later.';
        exportLink.hidden = true;
        loadMore.hidden = true;
    }

    function formatDate(timestamp) {
        const value = Number(timestamp);
        if (!Number.isFinite(value) || value <= 0) return '—';
        return new Date(value).toLocaleString();
    }

    function addCell(row, value) {
        const cell = document.createElement('td');
        cell.className = 'px-4 py-3 border-b border-white/10 text-sm text-brand-light';
        cell.textContent = value;
        row.appendChild(cell);
    }

    async function loadSubscribers() {
        loadMore.disabled = true;
        status.textContent = 'Loading subscriber records...';
        try {
            const response = await fetch(`/portal/api/?path=admin/newsletter/list&limit=${limit}&offset=${offset}`, {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });
            let result = null;
            try {
                result = await response.json();
            } catch {
                showAccessError(response);
                return;
            }
            if (!response.ok || !result || result.ok !== true || !Array.isArray(result.entries)) {
                showAccessError(response);
                return;
            }

            result.entries.forEach((entry) => {
                const row = document.createElement('tr');
                addCell(row, String(entry.email || ''));
                addCell(row, formatDate(entry.subscribed_at));
                addCell(row, Number(entry.consent) === 1 ? 'Yes' : 'No');
                addCell(row, String(entry.status || ''));
                addCell(row, entry.unsubscribed_at ? formatDate(entry.unsubscribed_at) : '—');
                tableBody.appendChild(row);
            });

            offset += result.entries.length;
            status.textContent = offset === 0
                ? 'No newsletter subscribers yet.'
                : `${offset} subscriber record${offset === 1 ? '' : 's'} loaded.`;
            exportLink.hidden = false;
            loadMore.hidden = result.entries.length < limit;
        } catch {
            status.textContent = 'Unable to load subscriber records. Please try again later.';
            exportLink.hidden = true;
            loadMore.hidden = true;
        } finally {
            loadMore.disabled = false;
        }
    }

    loadMore.addEventListener('click', loadSubscribers);
    loadSubscribers();
})();
