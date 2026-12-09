(() => {
    const apiUrl = (path) => `/portal/api/?path=${encodeURIComponent(path)}`;

    async function postJson(path, data) {
        const response = await fetch(apiUrl(path), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        let result = null;
        try {
            result = await response.json();
        } catch {
            // The caller displays a generic error if the API did not return JSON.
        }
        return { response, result };
    }

    function showMessage(element, kind, text) {
        element.replaceChildren();
        element.className = kind === 'success'
            ? 'bg-green-500/10 border border-green-500/20 text-green-400 px-6 py-4 rounded-2xl max-w-lg mx-auto flex items-center justify-center gap-3 animate-pulse'
            : 'bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-4 rounded-2xl max-w-lg mx-auto flex items-center justify-center gap-3';
        element.hidden = false;

        const icon = document.createElement('i');
        icon.className = kind === 'success'
            ? 'ph-fill ph-check-circle text-2xl'
            : 'ph-fill ph-warning-circle text-2xl';
        icon.setAttribute('aria-hidden', 'true');

        const label = document.createElement('span');
        label.className = 'font-bold text-sm tracking-widest normal-case';
        label.textContent = text;

        element.append(icon, label);
    }

    function initNewsletterForms() {
        const subscribeForm = document.getElementById('newsletter-form');
        if (subscribeForm) {
            const emailInput = subscribeForm.querySelector('input[name="newsletter_email"]');
            const honeypot = subscribeForm.querySelector('input[name="website"]');
            const button = subscribeForm.querySelector('button[type="submit"]');
            const message = document.getElementById('newsletter-message');
            const unsubscribeLink = document.getElementById('newsletter-unsubscribe-link');
            const buttonMarkup = button.innerHTML;

            subscribeForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                unsubscribeLink.hidden = true;
                unsubscribeLink.classList.add('hidden');

                if (!emailInput.value.trim() || !emailInput.validity.valid) {
                    emailInput.setAttribute('aria-invalid', 'true');
                    showMessage(message, 'error', 'Please enter a valid email address.');
                    emailInput.focus();
                    return;
                }
                emailInput.removeAttribute('aria-invalid');

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.textContent = 'Subscribing...';
                message.hidden = true;

                try {
                    const { response, result } = await postJson('newsletter/subscribe', {
                        email: emailInput.value.trim(),
                        consent: true,
                        website: honeypot.value
                    });
                    if (result && result.error === 'invalid_email') {
                        showMessage(message, 'error', 'Please enter a valid email address.');
                        return;
                    }
                    if (result && result.error === 'duplicate_email') {
                        showMessage(message, 'error', 'You are already subscribed to our newsletter.');
                        return;
                    }
                    if (!response.ok || !result || result.ok !== true
                        || typeof result.unsubscribeToken !== 'string'
                        || !/^[a-f0-9]{64}$/.test(result.unsubscribeToken)) {
                        showMessage(message, 'error', 'Unable to subscribe right now. Please try again later.');
                        return;
                    }

                    showMessage(message, 'success', 'Thank you for subscribing! Stay tuned for our latest updates.');
                    emailInput.value = '';
                    unsubscribeLink.href = `/newsletter-unsubscribe.php#${result.unsubscribeToken}`;
                    unsubscribeLink.textContent = 'Unsubscribe';
                    unsubscribeLink.hidden = false;
                    unsubscribeLink.classList.remove('hidden');
                } catch {
                    showMessage(message, 'error', 'Unable to subscribe right now. Please try again later.');
                } finally {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                    button.innerHTML = buttonMarkup;
                }
            });
        }

        const unsubscribeForm = document.getElementById('newsletter-unsubscribe-form');
        if (unsubscribeForm) {
            const message = document.getElementById('newsletter-unsubscribe-message');
            const button = unsubscribeForm.querySelector('button[type="submit"]');
            const buttonLabel = button.textContent;
            const token = window.location.hash.slice(1).trim();

            if (!/^[a-f0-9]{64}$/.test(token)) {
                showMessage(message, 'error', 'This unsubscribe link is invalid or expired.');
                button.disabled = true;
            } else {
                unsubscribeForm.hidden = false;
            }

            unsubscribeForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (!/^[a-f0-9]{64}$/.test(token)) return;
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.textContent = 'Updating...';
                message.hidden = true;

                try {
                    const { response, result } = await postJson('newsletter/unsubscribe', { token });
                    if (!response.ok || !result || result.ok !== true) {
                        showMessage(message, 'error', 'Unable to update your subscription right now. Please try again later.');
                        return;
                    }
                    showMessage(message, 'success', 'You have been unsubscribed from our newsletter.');
                    window.history.replaceState(null, '', window.location.pathname);
                    unsubscribeForm.hidden = true;
                } catch {
                    showMessage(message, 'error', 'Unable to update your subscription right now. Please try again later.');
                } finally {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                    button.textContent = buttonLabel;
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNewsletterForms, { once: true });
    } else {
        initNewsletterForms();
    }
})();
