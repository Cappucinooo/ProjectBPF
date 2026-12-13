(() => {
    if (
        !('IntersectionObserver' in window)
        || window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    const revealTargets = document.querySelectorAll('main section, main article, main .card, main .product-layout');

    if (revealTargets.length === 0) {
        return;
    }

    revealTargets.forEach((element, index) => {
        element.setAttribute('data-scroll-reveal', '');
        element.style.setProperty('--scroll-reveal-delay', `${(index % 4) * 90}ms`);
    });

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-scroll-revealed');
            currentObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -48px 0px',
    });

    document.documentElement.classList.add('customer-scroll-reveal-ready');
    revealTargets.forEach((element) => observer.observe(element));

    const footer = document.querySelector('.tahu-footer');

    if (!footer) {
        return;
    }

    const footerTextElements = footer.querySelectorAll(
        '.tahu-footer-brand, .tahu-footer-about p, .tahu-footer-heading, .tahu-footer-links a, .tahu-footer-links span, .tahu-footer-contact a, .tahu-footer-contact span, .tahu-footer-copyright',
    );
    footerTextElements.forEach((element) => {
        const text = element.textContent.replace(/\s+/g, ' ').trim();

        if (text === '') {
            return;
        }

        const fragment = document.createDocumentFragment();
        const textParts = text.match(/\s+|\S+/gu) || [];

        textParts.forEach((part) => {
            if (/^\s+$/.test(part)) {
                fragment.append(document.createTextNode(part));
                return;
            }

            const word = document.createElement('span');
            word.className = 'tahu-footer-letter-word';

            Array.from(part).forEach((character) => {
                const letter = document.createElement('span');
                letter.className = 'tahu-footer-letter';
                letter.textContent = character;
                word.append(letter);
            });

            fragment.append(word);
        });

        element.replaceChildren(fragment);
    });

    document.documentElement.classList.add('customer-footer-letters-ready');

    const footerObserver = new IntersectionObserver((entries, currentObserver) => {
        if (!entries.some((entry) => entry.isIntersecting)) {
            return;
        }

        footer.classList.add('is-letter-revealed');
        currentObserver.disconnect();
    }, {
        threshold: 0.02,
        rootMargin: '0px 0px -24px 0px',
    });

    footerObserver.observe(footer);
})();
