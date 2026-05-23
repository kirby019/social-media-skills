/* KICKZ Theme - Main JavaScript */
(function () {
  'use strict';

  /* ================================================
     HERO SLIDER
  ================================================ */
  const slider = {
    el:      document.getElementById('hero-slider'),
    slides:  [],
    current: 0,
    timer:   null,
    delay:   5000,

    init() {
      if (!this.el) return;
      this.slides = Array.from(this.el.querySelectorAll('.hero-slide'));
      if (this.slides.length < 2) return;

      document.getElementById('slider-prev')?.addEventListener('click', () => this.go(this.current - 1));
      document.getElementById('slider-next')?.addEventListener('click', () => this.go(this.current + 1));

      this.el.addEventListener('touchstart', e => { this._touchX = e.touches[0].clientX; }, { passive: true });
      this.el.addEventListener('touchend',   e => {
        const dx = e.changedTouches[0].clientX - this._touchX;
        if (Math.abs(dx) > 50) this.go(this.current + (dx < 0 ? 1 : -1));
      });

      this.startAuto();
    },

    go(idx) {
      const total = this.slides.length;
      const next  = ((idx % total) + total) % total;

      this.slides[this.current].classList.remove('active');
      this.slides[this.current].setAttribute('aria-hidden', 'true');

      this.current = next;
      this.slides[this.current].classList.add('active');
      this.slides[this.current].setAttribute('aria-hidden', 'false');

      const counter = document.getElementById('slider-current');
      if (counter) counter.textContent = this.current + 1;

      this.resetAuto();
    },

    startAuto() {
      this.timer = setInterval(() => this.go(this.current + 1), this.delay);
    },

    resetAuto() {
      clearInterval(this.timer);
      this.startAuto();
    },
  };

  /* ================================================
     PRODUCT CAROUSEL (New Arrivals)
  ================================================ */
  const arrivals = {
    grid:        document.getElementById('arrivals-grid'),
    prevBtn:     document.getElementById('arrivals-prev'),
    nextBtn:     document.getElementById('arrivals-next'),
    cards:       [],
    visibleCount: 4,
    startIdx:    0,

    init() {
      if (!this.grid) return;
      this.cards = Array.from(this.grid.querySelectorAll('.product-card'));
      if (this.cards.length <= this.visibleCount) {
        this.prevBtn?.remove();
        this.nextBtn?.remove();
        return;
      }
      this.prevBtn?.addEventListener('click', () => this.go(-1));
      this.nextBtn?.addEventListener('click', () => this.go(1));
      this.render();

      window.addEventListener('resize', () => {
        this.visibleCount = window.innerWidth < 768 ? 2 : 4;
        this.render();
      });
    },

    go(dir) {
      const max  = this.cards.length - this.visibleCount;
      this.startIdx = Math.max(0, Math.min(this.startIdx + dir * this.visibleCount, max));
      this.render();
    },

    render() {
      this.cards.forEach((card, i) => {
        const visible = i >= this.startIdx && i < this.startIdx + this.visibleCount;
        card.style.display = visible ? '' : 'none';
      });
    },
  };

  /* ================================================
     SEARCH OVERLAY
  ================================================ */
  const search = {
    overlay: document.getElementById('search-overlay'),
    toggle:  document.getElementById('search-toggle'),
    close:   document.getElementById('search-close'),

    init() {
      if (!this.overlay) return;
      this.toggle?.addEventListener('click',   () => this.open());
      this.close?.addEventListener('click',    () => this.shut());
      this.overlay.addEventListener('click', e => {
        if (e.target === this.overlay) this.shut();
      });
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') this.shut();
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); this.open(); }
      });
    },

    open() {
      this.overlay.classList.add('open');
      this.overlay.querySelector('input')?.focus();
      document.body.style.overflow = 'hidden';
    },

    shut() {
      this.overlay.classList.remove('open');
      document.body.style.overflow = '';
    },
  };

  /* ================================================
     MOBILE MENU
  ================================================ */
  const mobileMenu = {
    menu:        document.getElementById('mobile-menu'),
    overlay:     document.getElementById('mobile-overlay'),
    hamburger:   document.getElementById('hamburger'),
    closeBtn:    document.getElementById('mobile-menu-close'),

    init() {
      if (!this.menu) return;
      this.hamburger?.addEventListener('click', () => this.open());
      this.closeBtn?.addEventListener('click',  () => this.shut());
      this.overlay?.addEventListener('click',   () => this.shut());
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') this.shut();
      });
    },

    open() {
      this.menu.classList.add('open');
      this.overlay.classList.add('open');
      this.hamburger?.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    },

    shut() {
      this.menu.classList.remove('open');
      this.overlay.classList.remove('open');
      this.hamburger?.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    },
  };

  /* ================================================
     WISHLIST BUTTONS
  ================================================ */
  function initWishlist() {
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
      btn.addEventListener('click', async function (e) {
        e.preventDefault();
        const productId = this.dataset.productId;
        if (!productId || !window.kickzConfig) return;

        const body = new URLSearchParams({
          action:     'kickz_wishlist_toggle',
          product_id: productId,
          nonce:      kickzConfig.nonce,
        });

        try {
          const res  = await fetch(kickzConfig.ajaxUrl, { method: 'POST', body });
          const data = await res.json();
          if (data.success) {
            const icon = this.querySelector('i');
            if (data.data.active) {
              icon?.classList.replace('fa-regular', 'fa-solid');
              this.style.color = 'var(--pink)';
              this.setAttribute('aria-pressed', 'true');
            } else {
              icon?.classList.replace('fa-solid', 'fa-regular');
              this.style.color = '';
              this.setAttribute('aria-pressed', 'false');
            }
          }
        } catch (_) {/* silent */ }
      });
    });
  }

  /* ================================================
     ADD TO CART (AJAX)
  ================================================ */
  function initAddToCart() {
    document.querySelectorAll('.kickz-add-to-cart').forEach(btn => {
      btn.addEventListener('click', async function (e) {
        e.preventDefault();
        const productId = this.dataset.productId;
        if (!productId || !window.kickzConfig) return;

        this.disabled = true;
        const orig = this.innerHTML;
        this.innerHTML = '…';

        const body = new URLSearchParams({
          action:     'kickz_add_to_cart',
          product_id: productId,
          qty:        1,
          nonce:      kickzConfig.nonce,
        });

        try {
          const res  = await fetch(kickzConfig.ajaxUrl, { method: 'POST', body });
          const data = await res.json();
          if (data.success) {
            document.querySelectorAll('.cart-count').forEach(el => {
              el.textContent = data.data.count;
            });
            this.innerHTML = '✓ Added';
            this.style.background = 'var(--purple)';
            setTimeout(() => {
              this.innerHTML = orig;
              this.style.background = '';
              this.disabled = false;
            }, 1800);
          } else {
            this.innerHTML = orig;
            this.disabled = false;
          }
        } catch (_) {
          this.innerHTML = orig;
          this.disabled = false;
        }
      });
    });
  }

  /* ================================================
     COLOR SWATCHES (UI only - show selected)
  ================================================ */
  function initSwatches() {
    document.querySelectorAll('.product-colors').forEach(container => {
      container.querySelectorAll('.color-swatch').forEach(swatch => {
        swatch.addEventListener('click', function () {
          container.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
          this.classList.add('active');
        });
        swatch.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            this.click();
          }
        });
      });
    });
  }

  /* ================================================
     SCROLL ANIMATIONS (Intersection Observer)
  ================================================ */
  function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-fade-up');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.product-card, .category-card, .promo-banner, .trust-item').forEach(el => {
      observer.observe(el);
    });
  }

  /* ================================================
     STICKY HEADER SHADOW
  ================================================ */
  function initStickyHeader() {
    const header = document.getElementById('site-header');
    if (!header) return;
    const onScroll = () => {
      header.style.boxShadow = window.scrollY > 10 ? '0 4px 20px rgba(0,0,0,0.12)' : '0 2px 8px rgba(0,0,0,0.06)';
    };
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ================================================
     BRANDS SCROLL (auto-scroll on mobile)
  ================================================ */
  function initBrandsScroll() {
    const track = document.getElementById('brands-track');
    if (!track) return;
    if (window.innerWidth > 768) return;
    track.style.overflowX    = 'auto';
    track.style.scrollbarWidth = 'none';
    track.style.justifyContent = 'flex-start';
    track.style.paddingBottom  = '4px';
  }

  /* ================================================
     INIT
  ================================================ */
  document.addEventListener('DOMContentLoaded', () => {
    slider.init();
    arrivals.init();
    search.init();
    mobileMenu.init();
    initWishlist();
    initAddToCart();
    initSwatches();
    initScrollAnimations();
    initStickyHeader();
    initBrandsScroll();
  });

})();
