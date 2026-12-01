import './bootstrap';
import { createIcons, icons } from 'lucide';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const initIcons = () => {
    createIcons({ icons });
};

window.voidInitIcons = initIcons;

document.addEventListener('DOMContentLoaded', () => {
    initIcons();

    // Respect reduced motion preferences
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion) {
        // Hero entrance choreography
        const heroItems = document.querySelectorAll('.hero-reveal');
        if (heroItems.length) {
            gsap.fromTo(
                heroItems,
                { y: 26, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.95,
                    stagger: 0.12,
                    ease: 'power3.out',
                    clearProps: 'transform'
                }
            );
        }

        // Scroll-triggered reveal animations
        document.querySelectorAll('.reveal-up').forEach((el) => {
            gsap.fromTo(
                el,
                { y: 28, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.8,
                    ease: 'power2.out',
                    clearProps: 'transform',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    }
                }
            );
        });

        // Subtle parallax on editorial campaign image
        document.querySelectorAll('.campaign-parallax').forEach((el) => {
            gsap.fromTo(
                el,
                { scale: 1.08 },
                {
                    scale: 1,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: true
                    }
                }
            );
        });
    }

    // Navbar scroll state
    const navbar = document.getElementById('void-navbar');
    if (navbar) {
        const handleScroll = () => {
            if (window.scrollY > 36) {
                navbar.classList.add('shadow-sm', 'border-b', 'border-[#E5D9C5]/15');
            } else {
                navbar.classList.remove('shadow-sm', 'border-b', 'border-[#E5D9C5]/15');
            }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
    }

    // Mobile navigation drawer
    const mobileMenuBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    const mobileBackdrop = document.getElementById('mobile-nav-backdrop');

    const toggleMobileMenu = (open) => {
        if (!mobileDrawer || !mobileBackdrop) return;
        if (open) {
            mobileDrawer.classList.remove('-translate-x-full');
            mobileBackdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        } else {
            mobileDrawer.classList.add('-translate-x-full');
            mobileBackdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    };

    mobileMenuBtn?.addEventListener('click', () => toggleMobileMenu(true));
    mobileMenuClose?.addEventListener('click', () => toggleMobileMenu(false));
    mobileBackdrop?.addEventListener('click', () => toggleMobileMenu(false));

    // Search overlay
    const searchToggle = document.getElementById('search-overlay-toggle');
    const searchMobileToggle = document.getElementById('search-overlay-toggle-mobile');
    const searchClose = document.getElementById('search-overlay-close');
    const searchOverlay = document.getElementById('search-overlay');
    const searchInput = document.getElementById('search-overlay-input');

    const toggleSearch = (open) => {
        if (!searchOverlay) return;
        if (open) {
            searchOverlay.classList.remove('hidden');
            setTimeout(() => searchInput?.focus(), 60);
            document.body.classList.add('overflow-hidden');
        } else {
            searchOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    };

    searchToggle?.addEventListener('click', () => toggleSearch(true));
    searchMobileToggle?.addEventListener('click', () => toggleSearch(true));
    searchClose?.addEventListener('click', () => toggleSearch(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            toggleSearch(false);
            toggleMobileMenu(false);
        }
    });

    // Toast notification helper
    window.voidToast = (message, isError = false) => {
        const container = document.getElementById('void-toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `px-5 py-3.5 text-xs tracking-[0.12em] uppercase border transition-all duration-300 flex items-center gap-3 ${
            isError
                ? 'bg-[#743B45] text-[#E5D9C5] border-[#E5D9C5]/30'
                : 'bg-[#302621] text-[#E5D9C5] border-[#A18B78]/40'
        }`;
        toast.innerHTML = `<span>${message}</span>`;
        container.appendChild(toast);

        if (!prefersReducedMotion) {
            gsap.fromTo(toast, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, ease: 'power2.out' });
        }

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            setTimeout(() => toast.remove(), 300);
        }, 3200);
    };

    // Bag count update & pulse
    window.voidUpdateBagCount = (count) => {
        document.querySelectorAll('[data-bag-count]').forEach((el) => {
            el.textContent = count;
            if (!prefersReducedMotion) {
                gsap.fromTo(el, { scale: 1.35 }, { scale: 1, duration: 0.35, ease: 'back.out(2)' });
            }
        });
    };

    // Quick Add Ajax Handler
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('[data-ajax-cart]');
        if (!form) return;
        e.preventDefault();

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'ADDING...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: new FormData(form)
            });

            const data = await response.json();
            if (response.ok && data.success) {
                window.voidUpdateBagCount(data.bag_count);
                window.voidToast(data.message || 'ADDED TO ARCHIVE BAG');
            } else {
                window.voidToast(data.message || 'Unable to add item.', true);
            }
        } catch (err) {
            window.voidToast('Network error while adding to bag.', true);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                initIcons();
            }
        }
    });

    // Newsletter Ajax Form
    const newsletterForm = document.getElementById('void-newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const feedback = document.getElementById('newsletter-feedback');
            const emailInput = newsletterForm.querySelector('input[name="email"]');
            const btn = newsletterForm.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const res = await fetch(newsletterForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: new FormData(newsletterForm)
                });
                const data = await res.json();
                if (feedback) {
                    feedback.textContent = data.message;
                    feedback.classList.remove('hidden', 'text-[#743B45]', 'text-[#302621]');
                    feedback.classList.add(res.ok ? 'text-[#302621]' : 'text-[#743B45]');
                }
                if (res.ok && emailInput) {
                    emailInput.value = '';
                }
            } catch {
                if (feedback) {
                    feedback.textContent = 'Connection error. Please try again.';
                    feedback.classList.remove('hidden');
                }
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    }
});
