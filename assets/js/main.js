/* ==========================================================
   arsalanahmed.online — animations
   GSAP 3.13 + ScrollTrigger + SplitText + Lenis
   ========================================================== */
(function () {
  gsap.registerPlugin(ScrollTrigger, SplitText);

  const $ = (s, c) => (c || document).querySelector(s);
  const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isHome = document.body.classList.contains('page-home');

  /* ---------- smooth scroll (Lenis) ---------- */
  let lenis = null;
  if (!reduce && window.Lenis) {
    lenis = new Lenis({ lerp: 0.09, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((t) => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);
  }

  /* ---------- nav: hide on scroll down, show on up ---------- */
  const nav = $('.nav');
  let lastY = 0;
  const onScroll = () => {
    const y = window.scrollY;
    nav.classList.toggle('is-scrolled', y > 40);
    nav.classList.toggle('is-hidden', y > lastY && y > 300 && !document.body.classList.contains('menu-open'));
    lastY = y;
  };
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- mobile menu ---------- */
  const burger = $('.nav-burger');
  burger.addEventListener('click', () => {
    const open = document.body.classList.toggle('menu-open');
    burger.setAttribute('aria-expanded', open);
    $('.menu').setAttribute('aria-hidden', !open);
    if (lenis) open ? lenis.stop() : lenis.start();
  });

  /* ---------- back to top ---------- */
  const toTop = $('.to-top');
  if (toTop) toTop.addEventListener('click', () => lenis ? lenis.scrollTo(0, { duration: 1.6 }) : window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- custom cursor + magnetic buttons ---------- */
  const cursor = $('.cursor');
  if (cursor && window.matchMedia('(hover: hover)').matches) {
    const label = $('.cursor-label');
    const xTo = gsap.quickTo(cursor, 'x', { duration: 0.35, ease: 'power3' });
    const yTo = gsap.quickTo(cursor, 'y', { duration: 0.35, ease: 'power3' });
    window.addEventListener('mousemove', (e) => { cursor.classList.add('is-on'); xTo(e.clientX); yTo(e.clientY); });

    $$('[data-cursor]').forEach((el) => {
      el.addEventListener('mouseenter', () => { label.textContent = el.dataset.cursor; cursor.classList.add('is-big'); });
      el.addEventListener('mouseleave', () => cursor.classList.remove('is-big'));
    });

    $$('.magnetic').forEach((el) => {
      const mx = gsap.quickTo(el, 'x', { duration: 0.5, ease: 'elastic.out(1, .4)' });
      const my = gsap.quickTo(el, 'y', { duration: 0.5, ease: 'elastic.out(1, .4)' });
      el.addEventListener('mousemove', (e) => {
        const r = el.getBoundingClientRect();
        mx((e.clientX - r.left - r.width / 2) * 0.3);
        my((e.clientY - r.top - r.height / 2) * 0.4);
      });
      el.addEventListener('mouseleave', () => { mx(0); my(0); });
    });
  }

  /* ---------- contact form ---------- */
  const form = $('.contact-form');
  if (form) {
    const ts = form.querySelector('[name=ts]');
    if (ts) ts.value = Date.now();
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const status = $('.form-status', form);
      if (!form.checkValidity()) { status.textContent = 'Please fill in your name, a valid email and project details.'; return; }
      status.textContent = 'Sending...';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
        const data = await res.json();
        status.textContent = data.msg;
        if (data.ok) { form.reset(); if (ts) ts.value = Date.now(); }
      } catch (err) {
        status.textContent = 'Could not send right now. Please email info@arsalanahmed.online directly.';
      }
    });
  }

  if (reduce) { const l = $('.loader'); if (l) l.remove(); return; }

  /* ==========================================================
     Animations start after fonts load (so text splits correctly)
     ========================================================== */
  document.fonts.ready.then(() => {
    if (isHome) runLoader(); else pageIntro();
    scrollAnimations();
  });

  /* ---------- home preloader ---------- */
  function runLoader() {
    const loader = $('.loader');
    if (!loader) { heroIntro(); return; }
    document.body.classList.add('is-loading');
    if (lenis) lenis.stop();
    const num = $('.loader-num');
    const words = $$('.loader-words span');
    const counter = { v: 0 };

    const tl = gsap.timeline({
      onComplete: () => {
        loader.remove();
        document.body.classList.remove('is-loading');
        if (lenis) lenis.start();
        ScrollTrigger.refresh();
      }
    });
    tl.to(counter, { v: 100, duration: 2.2, ease: 'power2.inOut', onUpdate: () => { num.textContent = Math.round(counter.v); } })
      .to('.loader-bar i', { width: '100%', duration: 2.2, ease: 'power2.inOut' }, 0)
      .to(words, { color: '#efefec', stagger: 0.5, duration: 0.25 }, 0.2)
      .to(loader, { yPercent: -100, duration: 1, ease: 'expo.inOut' }, '+=0.2')
      .add(heroIntro(), '-=0.45');
  }

  /* ---------- hero entrance ---------- */
  function heroIntro() {
    const tl = gsap.timeline();
    if (!$('.hero')) return tl;
    const words = $$('.hero-title .ht-word');
    tl.from('.hero-name .hn-line', { yPercent: 110, opacity: 0, duration: 1.4, ease: 'expo.out', stagger: 0.12 })
      .from('.hero-photo', { y: 120, opacity: 0, scale: 1.08, duration: 1.6, ease: 'expo.out' }, 0.1)
      .from('.hero-role', { y: 20, opacity: 0, duration: 0.8, ease: 'power3.out' }, 0.5)
      .from(words, { yPercent: 100, opacity: 0, rotate: 4, duration: 1, ease: 'expo.out', stagger: 0.1 }, 0.55)
      .from('.hero-right > *', { y: 30, opacity: 0, duration: 0.9, ease: 'power3.out', stagger: 0.1 }, 0.8)
      .from('.nav', { opacity: 0, duration: 0.8, ease: 'power2.out', clearProps: 'opacity' }, 0.8)
      .from('.hero-scroll', { opacity: 0, duration: 0.6 }, 1.2);
    return tl;
  }

  /* ---------- inner page entrance ---------- */
  function pageIntro() {
    $$('.split').forEach((el) => {
      const s = SplitText.create(el, { type: 'words', mask: 'words' });
      gsap.from(s.words, { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.04, delay: 0.15 });
    });
    gsap.from('.page-intro, .section-label', { y: 24, opacity: 0, duration: 0.9, ease: 'power3.out', delay: 0.5, stagger: 0.08 });
    gsap.from('.about-photo', { clipPath: 'inset(100% 0 0 0)', duration: 1.4, ease: 'expo.inOut', delay: 0.1 });
    gsap.from('.contact-form', { y: 60, opacity: 0, duration: 1.1, ease: 'expo.out', delay: 0.4 });
    gsap.from('.nav', { opacity: 0, duration: 0.8, ease: 'power2.out', clearProps: 'opacity' });
  }

  /* ---------- draw an SVG stroke ---------- */
  function prepDraw(el) {
    const len = el.getTotalLength ? el.getTotalLength() : 600;
    gsap.set(el, { strokeDasharray: len, strokeDashoffset: len });
    return len;
  }

  /* ==========================================================
     SCROLL ANIMATIONS
     ========================================================== */
  function scrollAnimations() {

    /* hero parallax: names split apart, photo sinks */
    if ($('.hero')) {
      const ht = gsap.timeline({ scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
      ht.to('.hero-name .hn-1', { xPercent: -18 }, 0)
        .to('.hero-name .hn-2', { xPercent: 18 }, 0)
        .to('.hero-photo', { y: 120, scale: 0.92 }, 0)
        .to('.hero-left, .hero-right', { y: -60, opacity: 0 }, 0);
    }

    /* marquee: loops, flips direction with scroll */
    const track = $('.marquee-track');
    if (track) {
      const loop = gsap.to(track, { xPercent: -50, duration: 22, ease: 'none', repeat: -1 });
      ScrollTrigger.create({
        onUpdate: (self) => {
          const dir = self.direction;
          gsap.to(loop, { timeScale: dir * (1 + Math.min(Math.abs(self.getVelocity()) / 600, 3)), duration: 0.3, overwrite: true });
          gsap.to(loop, { timeScale: dir, duration: 1, delay: 0.3 });
        }
      });
    }

    /* manifesto: words light up while scrolling */
    const man = $('.manifesto-text');
    if (man) {
      const s = SplitText.create(man, { type: 'words', wordsClass: 'word' });
      gsap.to(s.words, { color: '#efefec', stagger: 0.1, ease: 'none',
        scrollTrigger: { trigger: man, start: 'top 80%', end: 'bottom 45%', scrub: true } });
    }

    /* section titles: line-by-line reveal */
    $$('.section-title').forEach((el) => {
      const s = SplitText.create(el, { type: 'words', mask: 'words' });
      gsap.from(s.words, { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.04,
        scrollTrigger: { trigger: el, start: 'top 85%' } });
    });
    $$('.section-label').forEach((el) => {
      if (el.closest('.page-hero, .about-text, .contact-left')) return;
      gsap.from(el, { x: -20, opacity: 0, duration: 0.8, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
    });

    /* chapters: horizontal pinned scroll on desktop */
    const mm = gsap.matchMedia();
    mm.add('(min-width: 901px)', () => {
      const trackEl = $('.chapters-track');
      if (!trackEl) return;
      const chapters = $$('.chapter');
      const dist = () => trackEl.scrollWidth - window.innerWidth;
      const horiz = gsap.to(trackEl, {
        x: () => -dist(), ease: 'none',
        scrollTrigger: { trigger: '.chapters-pin', start: 'top top', end: () => '+=' + dist(), pin: true, scrub: 1, invalidateOnRefresh: true }
      });

      chapters.forEach((ch, i) => {
        const draws = $$('.draw', ch);
        draws.forEach(prepDraw);
        // first panel is already on screen when the pin starts, so it uses a normal trigger
        const st = i === 0
          ? { trigger: '.chapters-pin', start: 'top 60%' }
          : { trigger: ch, containerAnimation: horiz, start: 'left 70%' };
        gsap.to(draws, { strokeDashoffset: 0, duration: 1.6, ease: 'power2.inOut', stagger: 0.06, scrollTrigger: st });
        gsap.from($('.chapter-word', ch), { xPercent: 30, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: st });
        gsap.from($$('.chapter-body h3, .chapter-body p, .chapter-body li', ch), { y: 30, opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.06, scrollTrigger: st });
      });
    });
    mm.add('(max-width: 900px)', () => {
      $$('.chapter').forEach((ch) => {
        const draws = $$('.draw', ch);
        draws.forEach(prepDraw);
        gsap.to(draws, { strokeDashoffset: 0, duration: 1.6, ease: 'power2.inOut', stagger: 0.06, scrollTrigger: { trigger: ch, start: 'top 70%' } });
        gsap.from($$('.chapter-word, .chapter-body h3, .chapter-body p, .chapter-body li', ch), { y: 40, opacity: 0, duration: 0.9, ease: 'power3.out', stagger: 0.06, scrollTrigger: { trigger: ch, start: 'top 75%' } });
      });
    });

    /* routes: lines draw, then ships travel the routes */
    const routes = $$('.route');
    if (routes.length) {
      const svg = $('.routes-map svg');
      routes.forEach(prepDraw);
      const rt = gsap.timeline({ scrollTrigger: { trigger: '.routes-map', start: 'top 70%' } });
      rt.from('.pin', { scale: 0, transformOrigin: 'center', duration: 0.6, ease: 'back.out(2)', stagger: 0.1 })
        .to(routes, { strokeDashoffset: 0, duration: 1.8, ease: 'power2.inOut', stagger: 0.15 }, 0.2)
        .from('.map-label', { opacity: 0, y: 8, duration: 0.6, stagger: 0.06 }, 0.6)
        .add(() => {
          routes.forEach((path, i) => {
            const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dot.setAttribute('r', 4); dot.setAttribute('class', 'ship-dot');
            svg.appendChild(dot);
            const len = path.getTotalLength();
            const p = { t: 0 };
            gsap.to(p, { t: 1, duration: 4 + i * 0.6, ease: 'none', repeat: -1, delay: i * 0.4,
              onUpdate: () => { const pt = path.getPointAtLength(len * p.t); dot.setAttribute('cx', pt.x); dot.setAttribute('cy', pt.y); } });
          });
        });
    }

    /* process line + steps */
    if ($('.process-line')) {
      gsap.to('.process-line i', { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '.process-list', start: 'top 85%', end: 'bottom 60%', scrub: true } });
      gsap.from('.process-list li', { y: 50, opacity: 0, duration: 0.9, ease: 'power3.out', stagger: 0.1, scrollTrigger: { trigger: '.process-list', start: 'top 85%' } });
    }

    /* compare columns */
    if ($('.compare-grid')) {
      const ct = gsap.timeline({ scrollTrigger: { trigger: '.compare-grid', start: 'top 75%' } });
      ct.from('.compare-old', { x: -60, opacity: 0, duration: 1, ease: 'expo.out' })
        .from('.compare-new', { x: 60, opacity: 0, duration: 1, ease: 'expo.out' }, 0.1)
        .from('.compare-col li', { y: 20, opacity: 0, duration: 0.6, stagger: 0.05 }, 0.4);
    }

    /* services: big word lights up for the active block */
    $$('.svc').forEach((svc) => {
      ScrollTrigger.create({ trigger: svc, start: 'top 55%', end: 'bottom 45%', toggleClass: 'is-active' });
      gsap.from($$('.svc-main h2, .svc-lead, .svc-cols li', svc), { y: 30, opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.04, scrollTrigger: { trigger: svc, start: 'top 75%' } });
    });

    /* cards and grids */
    [['.markets-grid', '.market'], ['.values-grid', '.value'], ['.story', '.story-row']].forEach(([wrap, item]) => {
      if (!$(wrap)) return;
      gsap.from(item, { y: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.1, scrollTrigger: { trigger: wrap, start: 'top 80%' } });
    });

    /* about photo parallax */
    if ($('.about-photo-inner')) {
      gsap.fromTo('.about-photo-inner', { yPercent: -8 }, { yPercent: 0, ease: 'none', scrollTrigger: { trigger: '.about-photo', start: 'top bottom', end: 'bottom top', scrub: true } });
    }

    /* footer */
    const fb = $('.footer-big');
    if (fb) {
      gsap.from('.footer-big span', { yPercent: 60, opacity: 0, duration: 1.2, ease: 'expo.out', stagger: 0.1, scrollTrigger: { trigger: fb, start: 'top 85%' } });
      const fn = SplitText.create('.footer-name', { type: 'chars' });
      gsap.from(fn.chars, { yPercent: 100, duration: 1, ease: 'expo.out', stagger: 0.03, scrollTrigger: { trigger: '.footer-name', start: 'top 95%' } });
    }

    ScrollTrigger.refresh();
  }
})();
