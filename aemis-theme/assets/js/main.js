/* ÆMIS — main.js */
(function () {
  'use strict';

  /* ── HEADER scroll state ──────────────────────── */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 20);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ── Mobile nav toggle ────────────────────────── */
  const toggle = document.querySelector('.nav-toggle');
  const nav    = document.querySelector('.nav-primary');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    });
  }

  /* ── Academy: Table of Contents auto-build ───── */
  const article = document.querySelector('.article-content');
  const tocList = document.querySelector('.toc-list');
  if (article && tocList) {
    const headings = article.querySelectorAll('h2, h3');
    headings.forEach((h, i) => {
      if (!h.id) h.id = `section-${i}`;
      const li = document.createElement('li');
      const a  = document.createElement('a');
      a.href = `#${h.id}`;
      a.textContent = h.textContent;
      if (h.tagName === 'H3') li.style.paddingLeft = '.75rem';
      li.appendChild(a);
      tocList.appendChild(li);
    });

    // Highlight active heading
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const link = tocList.querySelector(`a[href="#${entry.target.id}"]`);
          if (link) link.classList.toggle('active', entry.isIntersecting);
        });
      },
      { rootMargin: '-64px 0px -70% 0px' }
    );
    headings.forEach((h) => io.observe(h));
  }

  /* ── Academy: filter pills ────────────────────── */
  const pills = document.querySelectorAll('.academy-nav-pill[data-filter]');
  const cards = document.querySelectorAll('.resource-card[data-type]');
  pills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const filter = pill.dataset.filter;
      pills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      cards.forEach((card) => {
        const visible = filter === 'all' || card.dataset.type === filter;
        card.style.display = visible ? '' : 'none';
      });
    });
  });

  /* ── Animate-in on scroll ─────────────────────── */
  const animated = document.querySelectorAll('.animate-in');
  if (animated.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            e.target.style.animationPlayState = 'running';
            observer.unobserve(e.target);
          }
        });
      },
      { threshold: 0.1 }
    );
    animated.forEach((el) => {
      el.style.animationPlayState = 'paused';
      observer.observe(el);
    });
  }

  /* ── Stats counter animation ──────────────────── */
  const stats = document.querySelectorAll('.stat-number[data-target]');
  if (stats.length && 'IntersectionObserver' in window) {
    const countUp = (el) => {
      const target = parseFloat(el.dataset.target);
      const suffix = el.dataset.suffix || '';
      const duration = 1400;
      const start = performance.now();
      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = (target % 1 === 0
          ? Math.round(eased * target)
          : (eased * target).toFixed(1)) + suffix;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => { if (e.isIntersecting) { countUp(e.target); io.unobserve(e.target); } });
      },
      { threshold: 0.5 }
    );
    stats.forEach((s) => io.observe(s));
  }
})();
