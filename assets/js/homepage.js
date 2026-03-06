/* ================================================
   RESILIENT CAR TINT & UPHOLSTERY — Homepage JS
   Handles: Navbar scroll, Mobile menu, Car slider,
            Scroll reveal animations, Smooth scrolling
   ================================================ */

(function () {
    'use strict';

    // ─── DOM References ────────────────────────────────
    const navbar = document.querySelector('.hp-navbar');
    const navLinks = document.querySelectorAll('.hp-nav-links a, .hp-mobile-menu a');
    const hamburger = document.querySelector('.hp-hamburger');
    const mobileMenu = document.querySelector('.hp-mobile-menu');
    const mobileOverlay = document.querySelector('.hp-mobile-overlay');
    const sliderTrack = document.querySelector('.hp-slider__track');
    const sliderDots = document.querySelectorAll('.hp-slider__dot');
    const sliderPrev = document.querySelector('.hp-slider__btn--prev');
    const sliderNext = document.querySelector('.hp-slider__btn--next');
    const reveals = document.querySelectorAll('.hp-reveal');


    // ════════════════════════════════════════════════════
    //  NAVBAR — Scroll Effect
    // ════════════════════════════════════════════════════

    let lastScrollY = 0;

    function handleNavbarScroll() {
        const scrollY = window.scrollY;

        if (scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        lastScrollY = scrollY;
    }

    window.addEventListener('scroll', handleNavbarScroll, { passive: true });


    // ════════════════════════════════════════════════════
    //  NAVBAR — Active Link Tracking
    // ════════════════════════════════════════════════════

    const sections = document.querySelectorAll('section[id]');

    function updateActiveLink() {
        const scrollY = window.scrollY + 150;

        sections.forEach(function (section) {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');

            if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                navLinks.forEach(function (link) {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + sectionId) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', updateActiveLink, { passive: true });


    // ════════════════════════════════════════════════════
    //  MOBILE MENU
    // ════════════════════════════════════════════════════

    function toggleMobileMenu() {
        hamburger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        mobileOverlay.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    }

    function closeMobileMenu() {
        hamburger.classList.remove('active');
        mobileMenu.classList.remove('active');
        mobileOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (hamburger) {
        hamburger.addEventListener('click', toggleMobileMenu);
    }

    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', closeMobileMenu);
    }

    // Close menu when a nav link is clicked
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (mobileMenu && mobileMenu.classList.contains('active')) {
                closeMobileMenu();
            }
        });
    });


    // ════════════════════════════════════════════════════
    //  SMOOTH SCROLL for Nav Links
    // ════════════════════════════════════════════════════

    navLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });


    // ════════════════════════════════════════════════════
    //  CAR SLIDER
    // ════════════════════════════════════════════════════

    let currentSlide = 0;
    const totalSlides = sliderDots ? sliderDots.length : 0;
    let sliderInterval;
    let isAutoPlaying = true;

    function goToSlide(index) {
        if (!sliderTrack || totalSlides === 0) return;

        currentSlide = index;

        if (currentSlide < 0) currentSlide = totalSlides - 1;
        if (currentSlide >= totalSlides) currentSlide = 0;

        sliderTrack.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';

        // Update dots
        sliderDots.forEach(function (dot, i) {
            dot.classList.toggle('active', i === currentSlide);
        });
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function prevSlide() {
        goToSlide(currentSlide - 1);
    }

    // Auto-play
    function startAutoPlay() {
        sliderInterval = setInterval(nextSlide, 5000);
        isAutoPlaying = true;
    }

    function stopAutoPlay() {
        clearInterval(sliderInterval);
        isAutoPlaying = false;
    }

    function resetAutoPlay() {
        stopAutoPlay();
        startAutoPlay();
    }

    // Event listeners for slider
    if (sliderPrev) {
        sliderPrev.addEventListener('click', function () {
            prevSlide();
            resetAutoPlay();
        });
    }

    if (sliderNext) {
        sliderNext.addEventListener('click', function () {
            nextSlide();
            resetAutoPlay();
        });
    }

    sliderDots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            goToSlide(i);
            resetAutoPlay();
        });
    });

    // Touch/Swipe support for slider
    if (sliderTrack) {
        let touchStartX = 0;
        let touchEndX = 0;

        sliderTrack.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoPlay();
        }, { passive: true });

        sliderTrack.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            }
            startAutoPlay();
        }, { passive: true });
    }


    // ════════════════════════════════════════════════════
    //  HELP DROPDOWN — Click Toggle
    // ════════════════════════════════════════════════════

    var helpWrapper = document.querySelector('.hp-nav-help-wrapper');
    var helpTrigger = document.querySelector('.hp-nav-help-trigger');

    if (helpTrigger && helpWrapper) {
        helpTrigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            helpWrapper.classList.toggle('open');
        });

        // Close when clicking a dropdown link (after scroll starts)
        var helpDropdownLinks = helpWrapper.querySelectorAll('.hp-help-dropdown a');
        helpDropdownLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                helpWrapper.classList.remove('open');
            });
        });

        // Close when clicking outside
        document.addEventListener('click', function (e) {
            if (!helpWrapper.contains(e.target)) {
                helpWrapper.classList.remove('open');
            }
        });
    }


    // ════════════════════════════════════════════════════
    //  FAQ Accordion
    // ════════════════════════════════════════════════════

    var faqQuestions = document.querySelectorAll('.hp-faq-question');

    faqQuestions.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = this.closest('.hp-faq-item');
            var isOpen = item.classList.contains('open');

            // Close all other FAQ items
            document.querySelectorAll('.hp-faq-item.open').forEach(function (openItem) {
                openItem.classList.remove('open');
            });

            // Toggle current
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });

    // Start auto-play 
    if (totalSlides > 0) {
        startAutoPlay();
    }


    // ════════════════════════════════════════════════════
    //  SCROLL REVEAL ANIMATION
    // ════════════════════════════════════════════════════

    function revealOnScroll() {
        reveals.forEach(function (el) {
            const rect = el.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            if (rect.top < windowHeight - 80) {
                el.classList.add('visible');
            }
        });
    }

    window.addEventListener('scroll', revealOnScroll, { passive: true });
    window.addEventListener('load', revealOnScroll);


    // ════════════════════════════════════════════════════
    //  HERO PARTICLES (Dynamic Generation)
    // ════════════════════════════════════════════════════

    var particlesContainer = document.querySelector('.hp-hero__particles');

    if (particlesContainer) {
        for (var i = 0; i < 20; i++) {
            var particle = document.createElement('div');
            particle.classList.add('hp-hero__particle');
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 8 + 's';
            particle.style.animationDuration = (6 + Math.random() * 6) + 's';
            particle.style.width = (2 + Math.random() * 3) + 'px';
            particle.style.height = particle.style.width;
            particlesContainer.appendChild(particle);
        }
    }


    // ════════════════════════════════════════════════════
    //  SCROLL INDICATOR CLICK
    // ════════════════════════════════════════════════════

    var scrollIndicator = document.querySelector('.hp-hero__scroll');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function () {
            var aboutSection = document.querySelector('#about');
            if (aboutSection) {
                aboutSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

})();
