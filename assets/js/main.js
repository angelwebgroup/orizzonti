'use strict';

(() => {
  // 1. Sticky Header Scroll Shadow & Back-to-Top Button
  const header = document.querySelector('.site-header');
  const backToTop = document.querySelector('.back-to-top');

  const onScroll = () => {
    const y = window.scrollY;
    if (header) header.classList.toggle('is-scrolled', y > 16);
    if (backToTop) backToTop.classList.toggle('is-visible', y > 400);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backToTop) {
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 2. Mobile Navigation Drawer
  const navToggle = document.querySelector('[data-nav-toggle]');
  const drawer = document.querySelector('[data-mobile-drawer]');
  const drawerBackdrop = document.querySelector('[data-drawer-backdrop]');
  const drawerClose = document.querySelector('[data-drawer-close]');

  const setDrawerOpen = (open) => {
    if (!drawer || !drawerBackdrop) return;
    drawer.classList.toggle('is-open', open);
    drawerBackdrop.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (navToggle) navToggle.setAttribute('aria-expanded', String(open));
  };

  if (navToggle) navToggle.addEventListener('click', () => setDrawerOpen(true));
  if (drawerClose) drawerClose.addEventListener('click', () => setDrawerOpen(false));
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => setDrawerOpen(false));

  // 3. Hero Carousel
  const hero = document.querySelector('[data-hero-slider]');
  if (hero) {
    const slides = Array.from(hero.querySelectorAll('.hero__slide'));
    const dots = Array.from(hero.querySelectorAll('.hero__dot'));
    const prevBtn = hero.querySelector('[data-hero-prev]');
    const nextBtn = hero.querySelector('[data-hero-next]');
    let index = 0;
    let timer = null;

    const showSlide = (nextIdx) => {
      index = (nextIdx + slides.length) % slides.length;
      slides.forEach((s, i) => {
        const active = i === index;
        s.classList.toggle('is-active', active);
        s.setAttribute('aria-hidden', String(!active));
      });
      dots.forEach((d, i) => {
        d.classList.toggle('is-active', i === index);
        d.setAttribute('aria-current', i === index ? 'true' : 'false');
      });
    };

    const startAuto = () => {
      stopAuto();
      timer = window.setInterval(() => showSlide(index + 1), 5500);
    };
    const stopAuto = () => {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    if (prevBtn) prevBtn.addEventListener('click', () => { showSlide(index - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { showSlide(index + 1); startAuto(); });
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => { showSlide(i); startAuto(); });
    });

    hero.addEventListener('mouseenter', stopAuto);
    hero.addEventListener('mouseleave', startAuto);

    // Basic touch swipe
    let touchStartX = 0;
    hero.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 45) {
        showSlide(dx < 0 ? index + 1 : index - 1);
        startAuto();
      }
    }, { passive: true });

    startAuto();
  }

  // 4. Category Filter & Search (Scarves page)
  const filterButtons = Array.from(document.querySelectorAll('[data-filter-btn]'));
  const searchInput = document.querySelector('[data-catalog-search]');
  const filterableCards = Array.from(document.querySelectorAll('[data-filter-item]'));
  const emptyNotice = document.querySelector('[data-filter-empty]');

  if (filterableCards.length > 0 && (filterButtons.length > 0 || searchInput)) {
    let activeCategory = 'all';

    const applyFilters = () => {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      let visibleCount = 0;

      filterableCards.forEach((card) => {
        const cat = (card.dataset.category || 'all').toLowerCase();
        const text = (card.dataset.searchText || '').toLowerCase();
        const matchCat = activeCategory === 'all' || cat === activeCategory;
        const matchQuery = !q || text.includes(q);
        const visible = matchCat && matchQuery;
        card.classList.toggle('is-hidden', !visible);
        if (visible) visibleCount++;
      });

      if (emptyNotice) {
        emptyNotice.hidden = visibleCount > 0;
      }
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCategory = btn.dataset.filterBtn || 'all';
        filterButtons.forEach((b) => b.classList.toggle('is-active', b === btn));
        applyFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilters);
    }
  }

  // 5. Bag Flip Card Touch / Button Toggle
  document.querySelectorAll('[data-flip-toggle]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const stage = btn.closest('.flip-stage');
      if (stage) {
        const flipped = stage.classList.toggle('is-flipped');
        btn.setAttribute('aria-pressed', String(flipped));
      }
    });
  });

  // 6. Global Product Lightbox
  const lightbox = document.querySelector('[data-lightbox]');
  const triggers = Array.from(document.querySelectorAll('[data-lightbox-trigger]'));

  if (lightbox && triggers.length > 0) {
    const lbImg = lightbox.querySelector('[data-lb-img]');
    const lbCode = lightbox.querySelector('[data-lb-code]');
    const lbTitle = lightbox.querySelector('[data-lb-title]');
    const lbMeta = lightbox.querySelector('[data-lb-meta]');
    const lbEnquire = lightbox.querySelector('[data-lb-enquire]');
    const lbSwitch = lightbox.querySelector('[data-lb-switch]');
    const lbFrontBtn = lightbox.querySelector('[data-lb-front]');
    const lbBackBtn = lightbox.querySelector('[data-lb-back]');
    const lbClose = lightbox.querySelector('[data-lb-close]');
    const lbPrev = lightbox.querySelector('[data-lb-prev]');
    const lbNext = lightbox.querySelector('[data-lb-next]');

    let currentIdx = 0;
    let currentFront = '';
    let currentBack = '';

    const setSide = (side) => {
      if (!lbImg) return;
      if (side === 'back' && currentBack) {
        lbImg.src = currentBack;
        lbFrontBtn?.classList.remove('is-active');
        lbBackBtn?.classList.add('is-active');
      } else {
        lbImg.src = currentFront;
        lbFrontBtn?.classList.add('is-active');
        lbBackBtn?.classList.remove('is-active');
      }
    };

    const openAt = (idx) => {
      const visibleTriggers = triggers.filter((el) => !el.closest('.is-hidden'));
      if (!visibleTriggers.length) return;
      currentIdx = ((idx % visibleTriggers.length) + visibleTriggers.length) % visibleTriggers.length;
      const el = visibleTriggers[currentIdx];

      currentFront = el.dataset.full || '';
      currentBack = el.dataset.back || '';

      if (lbCode) lbCode.textContent = el.dataset.code || '';
      if (lbTitle) lbTitle.textContent = el.dataset.title || '';
      if (lbMeta) lbMeta.textContent = el.dataset.meta || '';
      if (lbImg) lbImg.alt = el.dataset.title || 'Product preview';
      if (lbEnquire) {
        const label = [el.dataset.code, el.dataset.title].filter(Boolean).join(' - ');
        lbEnquire.href = 'enquiry.php?product=' + encodeURIComponent(label);
      }

      if (lbSwitch) {
        lbSwitch.hidden = !currentBack;
      }
      setSide('front');

      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeLb = () => {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    triggers.forEach((el) => {
      el.addEventListener('click', () => {
        const visibleTriggers = triggers.filter((t) => !t.closest('.is-hidden'));
        const idx = visibleTriggers.indexOf(el);
        openAt(idx >= 0 ? idx : 0);
      });
    });

    lbFrontBtn?.addEventListener('click', () => setSide('front'));
    lbBackBtn?.addEventListener('click', () => setSide('back'));
    lbClose?.addEventListener('click', closeLb);
    lbPrev?.addEventListener('click', () => openAt(currentIdx - 1));
    lbNext?.addEventListener('click', () => openAt(currentIdx + 1));

    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLb();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (lightbox.classList.contains('is-open')) closeLb();
        setDrawerOpen(false);
      }
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'ArrowLeft') openAt(currentIdx - 1);
      if (e.key === 'ArrowRight') openAt(currentIdx + 1);
    });
  } else {
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setDrawerOpen(false);
    });
  }

  // 7. Progressive AJAX Enquiry Form Submission
  document.querySelectorAll('[data-enquiry-form]').forEach((form) => {
    const statusBox = form.querySelector('[data-form-status]');
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (statusBox) {
        statusBox.hidden = true;
        statusBox.className = 'alert';
      }

      const originalText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending Enquiry...';
      }

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json' },
          body: new FormData(form),
        });
        const data = await res.json();

        if (statusBox) {
          statusBox.hidden = false;
          statusBox.classList.add(data.success ? 'alert--success' : 'alert--error');
          statusBox.textContent = data.message || (data.success ? 'Thank you! Your enquiry has been received.' : 'Please review your form entries.');
        }

        if (data.success) {
          form.reset();
          if (data.csrf_token) {
            const csrfInput = form.querySelector('input[name="csrf_token"]');
            if (csrfInput) csrfInput.value = data.csrf_token;
          }
        }
      } catch (_err) {
        if (statusBox) {
          statusBox.hidden = false;
          statusBox.classList.add('alert--error');
          statusBox.textContent = 'Unable to submit right now. Please email info@orizzonti.co.in directly.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  });
})();
