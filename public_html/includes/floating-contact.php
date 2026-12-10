<!-- ================= FLOATING CONTACT BUTTONS ================= -->
<style>
    #floating-contact-container {
        right: max(1.5rem, env(safe-area-inset-right, 0px));
        bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));
    }

    #floating-contact-container.is-salesiq-aligned {
        right: auto;
        bottom: auto;
        left: var(--salesiq-left);
        top: var(--salesiq-top);
        width: var(--salesiq-width);
        height: var(--salesiq-height);
        gap: 0;
    }

    #floating-contact-container.is-salesiq-aligned #floating-toggle {
        width: 100%;
        height: 100%;
        flex-shrink: 0;
        box-sizing: border-box;
    }

    #floating-contact-container.is-chat-open {
        visibility: hidden;
        pointer-events: none;
    }
</style>

<div id="floating-contact-container" class="fixed bottom-6 right-6 z-[90] flex flex-col-reverse items-center gap-3">
    <!-- Main Toggle Button -->
    <button id="floating-toggle" type="button" aria-controls="floating-menu" aria-expanded="false" class="w-12 h-12 md:w-14 md:h-14 bg-brand-dark text-white rounded-full shadow-stack flex items-center justify-center transition-transform hover:bg-brand-red z-10 relative cursor-pointer outline-none border border-brand-light/20">
        <span id="floating-text" class="font-bold text-[8px] md:text-[9px] uppercase tracking-wide transition-all duration-300">Contact</span>
    </button>
    
    <!-- Expandable Icons Menu -->
    <div id="floating-menu" class="flex flex-col gap-3 transition-all duration-300 origin-bottom scale-0 opacity-0 pointer-events-none mb-1 items-center">

        <!-- Get Quote (Text inside Circle) -->
            <a href="https://in.bigin.online/org60043980393/forms/website-pop-up-form" target="_blank" class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full flex flex-col items-center justify-center shadow-lg hover:scale-110 transition-transform text-center no-underline">
                <span class="text-[8px] md:text-[9px] font-bold uppercase leading-tight tracking-wide">Get</span>
                <span class="text-[8px] md:text-[9px] font-bold uppercase leading-tight tracking-wide">Quote</span>
            </a>

        <!-- WhatsApp -->
        <a href="https://wa.me/918825521101" target="_blank" class="w-10 h-10 md:w-12 md:h-12 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
            <i class="ph-fill ph-whatsapp-logo text-xl md:text-2xl"></i>
        </a>
        <!-- Phone -->
        <a href="tel:+918825521101" class="w-10 h-10 md:w-12 md:h-12 bg-[#007BFF] text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
            <i class="ph-fill ph-phone text-xl md:text-2xl"></i>
        </a>
    </div>
</div>

<!-- ================= FLOATING MENU SCRIPT ================= -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fContainer = document.getElementById('floating-contact-container');
        const fToggle = document.getElementById('floating-toggle');
        const fMenu = document.getElementById('floating-menu');
        const fText = document.getElementById('floating-text');
        
        // Only run if the elements exist on the page
        if(fContainer && fToggle && fMenu && fText) {
            let fOpen = false;

            const setMenuOpen = (open) => {
                fOpen = open;
                if(fOpen) {
                    fMenu.classList.remove('scale-0', 'opacity-0', 'pointer-events-none');
                    fMenu.classList.add('scale-100', 'opacity-100', 'pointer-events-auto');
                    fText.innerHTML = '<i class="ph-bold ph-x text-lg md:text-xl"></i>';
                } else {
                    fMenu.classList.add('scale-0', 'opacity-0', 'pointer-events-none');
                    fMenu.classList.remove('scale-100', 'opacity-100', 'pointer-events-auto');
                    fText.innerHTML = 'Contact';
                }
                fToggle.setAttribute('aria-expanded', String(fOpen));
            };

            fToggle.addEventListener('click', () => {
                setMenuOpen(!fOpen);
            });

            const clearSalesIqPosition = () => {
                fContainer.classList.remove('is-salesiq-aligned', 'is-chat-open');
                fContainer.style.removeProperty('--salesiq-left');
                fContainer.style.removeProperty('--salesiq-top');
                fContainer.style.removeProperty('--salesiq-width');
                fContainer.style.removeProperty('--salesiq-height');
                fContainer.removeAttribute('aria-hidden');
            };

            const isVisible = (element, rect) => {
                if (!element || !rect || rect.width <= 0 || rect.height <= 0) {
                    return false;
                }

                const style = window.getComputedStyle(element);
                return style.display !== 'none' && style.visibility !== 'hidden';
            };

            const updateSalesIqPosition = () => {
                const launcher = document.getElementById('zsiq_float');
                const chatWindow = document.getElementById('zsiq_chat_wrap');
                const launcherRect = launcher ? launcher.getBoundingClientRect() : null;
                const chatRect = chatWindow ? chatWindow.getBoundingClientRect() : null;
                const chatOpen = chatWindow && (
                    chatWindow.classList.contains('chat-iframe-open')
                    || isVisible(chatWindow, chatRect)
                );

                if (chatOpen) {
                    if (fOpen) {
                        setMenuOpen(false);
                    }
                    fContainer.classList.add('is-chat-open');
                    fContainer.setAttribute('aria-hidden', 'true');
                    return;
                }

                fContainer.classList.remove('is-chat-open');
                fContainer.removeAttribute('aria-hidden');

                if (!isVisible(launcher, launcherRect)) {
                    clearSalesIqPosition();
                    return;
                }

                const gap = 14;
                fContainer.style.setProperty('--salesiq-left', `${launcherRect.left}px`);
                fContainer.style.setProperty(
                    '--salesiq-top',
                    `${Math.max(0, launcherRect.top - launcherRect.height - gap)}px`
                );
                fContainer.style.setProperty('--salesiq-width', `${launcherRect.width}px`);
                fContainer.style.setProperty('--salesiq-height', `${launcherRect.height}px`);
                fContainer.classList.add('is-salesiq-aligned');
            };

            let updateScheduled = false;
            const scheduleUpdate = () => {
                if (!updateScheduled) {
                    updateScheduled = true;
                    window.requestAnimationFrame(() => {
                        updateScheduled = false;
                        updateSalesIqPosition();
                    });
                }
            };

            const observedElements = new WeakSet();
            // Runs on every DOM change in the page (counters, carousels, Instagram feed...), so it
            // only does work when a SalesIQ element appears; the element observers handle the rest.
            const observeSalesIqElements = (records) => {
                const launcher = document.getElementById('zsiq_float');
                const chatWindow = document.getElementById('zsiq_chat_wrap');
                let foundNew = !records || records.some((record) => record.type === 'attributes');
                [launcher, chatWindow].forEach((element) => {
                    if (element && !observedElements.has(element)) {
                        foundNew = true;
                        observedElements.add(element);
                        widgetMutationObserver.observe(element, {
                            attributes: true,
                            attributeFilter: ['class', 'style', 'hidden']
                        });
                        if (widgetResizeObserver) {
                            widgetResizeObserver.observe(element);
                        }
                    }
                });
                if (foundNew) {
                    scheduleUpdate();
                }
            };

            const widgetMutationObserver = new MutationObserver(observeSalesIqElements);
            const widgetResizeObserver = typeof ResizeObserver === 'undefined'
                ? null
                : new ResizeObserver(scheduleUpdate);

            widgetMutationObserver.observe(document.body, { childList: true, subtree: true });
            observeSalesIqElements();
            window.addEventListener('resize', scheduleUpdate, { passive: true });
            window.addEventListener('scroll', scheduleUpdate, { passive: true });
            if (window.visualViewport) {
                window.visualViewport.addEventListener('resize', scheduleUpdate, { passive: true });
                window.visualViewport.addEventListener('scroll', scheduleUpdate, { passive: true });
            }
        }
    });
</script>