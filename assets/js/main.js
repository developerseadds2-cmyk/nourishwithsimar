document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('siteHeader');
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');

    // Add shadow to header on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Mobile menu toggle
    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            mobileToggle.classList.toggle('active', isOpen);
            document.body.classList.toggle('menu-open', isOpen);
            mobileToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Dropdown toggles
    dropdownItems.forEach((item) => {
        const toggleBtn = item.querySelector('.dropdown-toggle');
        if (!toggleBtn) return;

        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isCurrentlyOpen = item.classList.contains('open');

            // Close other open dropdowns
            dropdownItems.forEach((other) => {
                if (other !== item) {
                    other.classList.remove('open');
                    const otherBtn = other.querySelector('.dropdown-toggle');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                }
            });

            item.classList.toggle('open', !isCurrentlyOpen);
            toggleBtn.setAttribute('aria-expanded', String(!isCurrentlyOpen));
        });
    });

    // Close dropdowns and mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.site-header')) {
            dropdownItems.forEach((item) => {
                item.classList.remove('open');
                const btn = item.querySelector('.dropdown-toggle');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });

            if (mainNav && mainNav.classList.contains('open')) {
                mainNav.classList.remove('open');
                mobileToggle.classList.remove('active');
                document.body.classList.remove('menu-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // Close menus on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdownItems.forEach((item) => {
                item.classList.remove('open');
                const btn = item.querySelector('.dropdown-toggle');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });

            if (mainNav && mainNav.classList.contains('open')) {
                mainNav.classList.remove('open');
                mobileToggle.classList.remove('active');
                document.body.classList.remove('menu-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // Scroll Reveal Animations (In & Out on Scroll Up/Down)
    const revealGroups = [
        { selector: '.hero-content', extraClass: 'reveal-left' },
        { selector: '.hero-visual', extraClass: 'reveal-right' },
        { selector: '.decorated-heading', extraClass: '' },
        { selector: '.focus-card', stagger: true },
        { selector: '.about-bowl-wrap', extraClass: 'reveal-left' },
        { selector: '.about-content', extraClass: '' },
        { selector: '.about-stats-card', extraClass: 'reveal-right' },
        { selector: '.step-card', stagger: true },
        { selector: '.program-card', stagger: true },
        { selector: '.testimonial-card', stagger: true },
        { selector: '.cta-banner', extraClass: 'reveal-scale' }
    ];

    const revealElements = [];

    revealGroups.forEach(({ selector, extraClass, stagger }) => {
        document.querySelectorAll(selector).forEach((el, index) => {
            el.classList.add('reveal');
            if (extraClass) el.classList.add(extraClass);
            if (stagger) {
                const delayIndex = (index % 4) + 1;
                el.classList.add(`reveal-delay-${delayIndex}`);
            }
            revealElements.push(el);
        });
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    } else {
                        entry.target.classList.remove('is-visible');
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -30px 0px'
            }
        );

        revealElements.forEach((el) => observer.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    }
});
