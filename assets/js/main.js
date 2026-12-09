document.addEventListener('DOMContentLoaded', () => {
    const pageLoader = document.getElementById('pageLoader');
    const hideLoader = () => {
        if (pageLoader && !pageLoader.classList.contains('loaded')) {
            pageLoader.classList.add('loaded');
        }
    };

    window.addEventListener('load', () => {
        setTimeout(hideLoader, 250);
    });
    setTimeout(hideLoader, 2500);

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
        { selector: '.transformation-card', stagger: true },
        { selector: '.testimonial-card', stagger: true },
        { selector: '.cta-banner', extraClass: 'reveal-scale' },
        { selector: '.wm-breadcrumb', extraClass: 'reveal-left' },
        { selector: '.wm-hero-header', extraClass: '' },
        { selector: '.wm-collage-card', stagger: true },
        { selector: '.wm-hero-footer', extraClass: '' },
        { selector: '.wm-approach-grid', extraClass: '' },
        { selector: '.wm-interactive-box', extraClass: 'reveal-scale' },
        { selector: '.wm-philosophy-intro', extraClass: 'reveal-left' },
        { selector: '.wm-plate-diagram', extraClass: 'reveal-right' },
        { selector: '.wm-day-intro', extraClass: 'reveal-left' },
        { selector: '.wm-day-card', stagger: true },
        { selector: '.wm-progress-left', extraClass: 'reveal-left' },
        { selector: '.wm-progress-list li', stagger: true },
        { selector: '.wm-faq-intro', extraClass: 'reveal-left' },
        { selector: '.wm-faq-item', stagger: true },
        { selector: '.wm-cta-banner', extraClass: 'reveal-scale' }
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

    // Transformations Slider
    const transTrack = document.getElementById('transformationsTrack');
    const transPrev = document.getElementById('transPrev');
    const transNext = document.getElementById('transNext');

    if (transTrack && transPrev && transNext) {
        let isTransitioning = false;
        let transitionFallback = null;
        let direction = 0; // 1 = next, -1 = prev

        const getStepWidth = () => {
            const firstCard = transTrack.firstElementChild;
            if (!firstCard) return 0;
            return firstCard.getBoundingClientRect().width + 24;
        };

        const finishNext = () => {
            transTrack.style.transition = 'none';
            transTrack.appendChild(transTrack.firstElementChild);
            transTrack.style.transform = 'translateX(0px)';
            isTransitioning = false;
            direction = 0;
        };

        const finishPrev = () => {
            isTransitioning = false;
            direction = 0;
        };

        const slideNext = () => {
            if (window.innerWidth <= 680 || isTransitioning) return;
            if (transTrack.style.transition === 'none') {
                void transTrack.offsetHeight;
                transTrack.style.transition = '';
            }
            isTransitioning = true;
            direction = 1;
            clearTimeout(transitionFallback);
            transTrack.style.transform = `translateX(-${getStepWidth()}px)`;
            transitionFallback = setTimeout(() => {
                if (direction === 1) finishNext();
            }, 520);
        };

        const slidePrev = () => {
            if (window.innerWidth <= 680 || isTransitioning) return;
            isTransitioning = true;
            direction = -1;
            clearTimeout(transitionFallback);
            transTrack.style.transition = 'none';
            transTrack.insertBefore(transTrack.lastElementChild, transTrack.firstElementChild);
            transTrack.style.transform = `translateX(-${getStepWidth()}px)`;
            void transTrack.offsetHeight;
            transTrack.style.transition = '';
            transTrack.style.transform = 'translateX(0px)';
            transitionFallback = setTimeout(() => {
                if (direction === -1) finishPrev();
            }, 520);
        };

        transTrack.addEventListener('transitionend', (e) => {
            if (e.target !== transTrack || e.propertyName !== 'transform') return;
            clearTimeout(transitionFallback);
            if (direction === 1) {
                finishNext();
            } else if (direction === -1) {
                finishPrev();
            }
        });

        let transAutoTimer = null;

        const startTransAutoPlay = () => {
            clearInterval(transAutoTimer);
            transAutoTimer = setInterval(() => {
                slideNext();
            }, 1000);
        };

        transPrev.addEventListener('click', () => {
            slidePrev();
            startTransAutoPlay();
        });

        transNext.addEventListener('click', () => {
            slideNext();
            startTransAutoPlay();
        });

        const sliderWrap = document.querySelector('.transformations-slider-wrap');
        if (sliderWrap) {
            sliderWrap.addEventListener('mouseenter', () => clearInterval(transAutoTimer));
            sliderWrap.addEventListener('mouseleave', startTransAutoPlay);
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth <= 680) {
                transTrack.style.transition = '';
                transTrack.style.transform = '';
                isTransitioning = false;
                direction = 0;
            }
        });

        transPrev.disabled = false;
        transNext.disabled = false;
        startTransAutoPlay();
    }

    // Weight Management: Interactive "What brings you here?" Tabs
    const wmTabBtns = document.querySelectorAll('.wm-tab-btn');
    const wmTabImg = document.getElementById('wmTabImg');
    const wmTabNum = document.getElementById('wmTabNum');
    const wmTabTitle = document.getElementById('wmTabTitle');
    const wmTabDesc = document.getElementById('wmTabDesc');

    if (wmTabBtns.length && wmTabImg && wmTabNum && wmTabTitle && wmTabDesc) {
        let activeTabIndex = 0;

        const activateTab = (index) => {
            const btn = wmTabBtns[index];
            if (!btn) return;
            wmTabBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            wmTabNum.textContent = btn.dataset.step || '01';
            wmTabTitle.textContent = btn.dataset.title || '';
            wmTabDesc.textContent = btn.dataset.desc || '';
            if (btn.dataset.img) wmTabImg.src = btn.dataset.img;
            activeTabIndex = index;
        };

        let autoPlayTimer = null;

        const startAutoPlay = () => {
            clearInterval(autoPlayTimer);
            autoPlayTimer = setInterval(() => {
                const selection = window.getSelection ? window.getSelection().toString() : '';
                if (selection.length > 0) return;
                activateTab((activeTabIndex + 1) % wmTabBtns.length);
            }, 4000);
        };

        startAutoPlay();

        const interactiveBox = document.querySelector('.wm-interactive-box');
        if (interactiveBox) {
            interactiveBox.addEventListener('mouseenter', () => clearInterval(autoPlayTimer));
            interactiveBox.addEventListener('mouseleave', startAutoPlay);
        }

        wmTabBtns.forEach((btn, idx) => {
            btn.addEventListener('click', () => {
                activateTab(idx);
                startAutoPlay();
            });
        });
    }

    // Weight Management: FAQ Accordion
    const faqItems = document.querySelectorAll('.wm-faq-item');
    faqItems.forEach((item) => {
        const qBtn = item.querySelector('.wm-faq-question');
        if (!qBtn) return;
        qBtn.addEventListener('click', () => {
            const isOpen = item.classList.toggle('open');
            qBtn.setAttribute('aria-expanded', String(isOpen));
            const icon = qBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-plus', !isOpen);
                icon.classList.toggle('fa-minus', isOpen);
            }
        });
    });

    // Scroll-Linked Parallax on Weight Management Images
    const parallaxImgs = document.querySelectorAll(
        '.wm-collage-card img, .wm-day-img-wrap img'
    );

    if (parallaxImgs.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        let ticking = false;

        const updateParallax = () => {
            const vh = window.innerHeight;
            parallaxImgs.forEach((img) => {
                const rect = img.parentElement.getBoundingClientRect();
                if (rect.bottom > 0 && rect.top < vh) {
                    const progress = (rect.top + rect.height / 2 - vh / 2) / vh;
                    const offset = Math.max(-24, Math.min(24, progress * -32));
                    img.style.transform = `translateY(${offset.toFixed(1)}px) scale(1.08)`;
                }
            });
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });

        updateParallax();
    }

    // Plans Page: Interactive Programme Spotlight
    const planIndexBtns = document.querySelectorAll('.plan-index-btn');
    const spotlightNum = document.getElementById('spotlightNum');
    const spotlightTitle = document.getElementById('spotlightTitle');
    const spotlightDesc = document.getElementById('spotlightDesc');
    const spotlightIcon = document.getElementById('spotlightIcon');
    const spotlightCta = document.getElementById('spotlightCta');
    const progGoalMap = {
        '01': 'prog-weight',
        '02': 'prog-diabetes',
        '03': 'prog-heart',
        '04': 'prog-renal',
        '05': 'prog-therapeutic',
        '06': 'prog-hormonal',
        '07': 'prog-fertility',
        '08': 'prog-motherhood',
        '09': 'prog-gut',
        '10': 'prog-skin-hair',
        '11': 'prog-bridal',
        '12': 'prog-immunity'
    };

    if (planIndexBtns.length && spotlightNum && spotlightTitle && spotlightDesc && spotlightIcon) {
        planIndexBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                planIndexBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const num = btn.dataset.num || '01';
                spotlightNum.textContent = num;
                spotlightTitle.textContent = btn.dataset.title || '';
                spotlightDesc.textContent = btn.dataset.desc || '';
                spotlightIcon.className = `fa-solid ${btn.dataset.icon || 'fa-seedling'}`;
                if (spotlightCta && progGoalMap[num]) {
                    spotlightCta.href = `contact?goal=${progGoalMap[num]}`;
                }
            });
        });
    }

    // Contact Form AJAX Submit + Loader (No Page Refresh)
    const contactForm = document.querySelector('.contact-form-card');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!contactForm.checkValidity()) {
                contactForm.reportValidity();
                return;
            }

            const submitBtn = contactForm.querySelector('.form-submit-btn');
            const alertContainer = document.getElementById('formAlertContainer');
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>Sending...</span>';
            }

            try {
                const response = await fetch('contact', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(contactForm),
                });
                const data = await response.json();

                if (alertContainer) {
                    if (data.success) {
                        alertContainer.innerHTML = `<div class="form-alert form-alert-success" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>${data.message}</span></div>`;
                        contactForm.reset();
                    } else {
                        const listItems = (data.errors || ['Something went wrong. Please try again.'])
                            .map((err) => `<li>${err}</li>`)
                            .join('');
                        alertContainer.innerHTML = `<div class="form-alert form-alert-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><ul>${listItems}</ul></div>`;
                    }
                }
            } catch (err) {
                if (alertContainer) {
                    alertContainer.innerHTML = '<div class="form-alert form-alert-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><span>Network error. Please try again.</span></div>';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            }
        });
    }

    // Gallery lightbox
    const galleryLightbox = document.getElementById('galleryLightbox');
    const galleryLightboxImage = document.getElementById('galleryLightboxImage');
    const galleryLightboxClose = document.getElementById('galleryLightboxClose');
    const galleryLightboxPrev = document.getElementById('galleryLightboxPrev');
    const galleryLightboxNext = document.getElementById('galleryLightboxNext');
    const galleryLightboxCounter = document.getElementById('galleryLightboxCounter');
    const galleryImages = document.querySelectorAll('.gallery-card img');

    if (galleryLightbox && galleryLightboxImage && galleryLightboxClose && galleryLightboxPrev && galleryLightboxNext && galleryImages.length) {
        let galleryIndex = 0;

        const showGalleryImage = (index) => {
            galleryIndex = (index + galleryImages.length) % galleryImages.length;
            const image = galleryImages[galleryIndex];
            galleryLightboxImage.src = image.src;
            galleryLightboxImage.alt = image.alt;
            galleryLightboxCounter.textContent = `${galleryIndex + 1} / ${galleryImages.length}`;
        };

        const closeGalleryLightbox = () => {
            galleryLightbox.hidden = true;
            galleryLightboxImage.removeAttribute('src');
            document.body.classList.remove('menu-open');
        };

        galleryImages.forEach((image, index) => {
            image.addEventListener('click', () => {
                showGalleryImage(index);
                galleryLightbox.hidden = false;
            });
        });

        galleryLightboxPrev.addEventListener('click', () => showGalleryImage(galleryIndex - 1));
        galleryLightboxNext.addEventListener('click', () => showGalleryImage(galleryIndex + 1));
        galleryLightboxClose.addEventListener('click', closeGalleryLightbox);
        galleryLightbox.addEventListener('click', (event) => {
            if (event.target === galleryLightbox) closeGalleryLightbox();
        });
        document.addEventListener('keydown', (event) => {
            if (galleryLightbox.hidden) return;
            if (event.key === 'Escape') closeGalleryLightbox();
            if (event.key === 'ArrowLeft') showGalleryImage(galleryIndex - 1);
            if (event.key === 'ArrowRight') showGalleryImage(galleryIndex + 1);
        });
    }
});
