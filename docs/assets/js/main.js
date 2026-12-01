/* dev-expert · anti-slop: P5 H5 E5 S4 R5 V4 */
(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 移动端导航：开关 + 子栏目手风琴
  const navToggle = document.querySelector('.nav-toggle');
  const mainNav = document.getElementById('mainNav');

  if (navToggle && mainNav) {
    const closeNav = () => {
      navToggle.setAttribute('aria-expanded', 'false');
      mainNav.classList.remove('is-open');
    };

    navToggle.addEventListener('click', () => {
      const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!isOpen));
      mainNav.classList.toggle('is-open', !isOpen);
    });

    document.querySelectorAll('.nav-caret').forEach((caret) => {
      caret.addEventListener('click', () => {
        const item = caret.closest('.nav-item');
        if (!item) return;
        const expanded = item.classList.toggle('is-expanded');
        caret.setAttribute('aria-expanded', String(expanded));
      });
    });

    mainNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => closeNav());
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeNav();
    });
  }

  // 顶部二维码与语言浮层：点击 / 键盘可操作，点击外部关闭
  const popoverHosts = Array.from(document.querySelectorAll('.popover-host'));

  const closePopovers = (except) => {
    popoverHosts.forEach((host) => {
      if (host === except) return;
      const trigger = host.querySelector('[data-popover-trigger]');
      const panel = host.querySelector('[data-popover-panel]');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      if (panel) panel.hidden = true;
    });
  };

  popoverHosts.forEach((host) => {
    const trigger = host.querySelector('[data-popover-trigger]');
    const panel = host.querySelector('[data-popover-panel]');
    if (!trigger || !panel) return;

    trigger.addEventListener('click', (event) => {
      event.stopPropagation();
      const willOpen = panel.hidden;
      closePopovers(host);
      panel.hidden = !willOpen;
      trigger.setAttribute('aria-expanded', String(willOpen));
    });

    host.addEventListener('mouseenter', () => {
      if (window.matchMedia('(hover: hover)').matches) {
        closePopovers(host);
        panel.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
      }
    });

    host.addEventListener('mouseleave', () => {
      panel.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
    });
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.popover-host')) closePopovers();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closePopovers();
  });

  // 首页轮播：自动播放、左右切换、指示点、暂停与键盘操作
  const hero = document.querySelector('.hero');
  const slides = Array.from(document.querySelectorAll('.hero__slide'));
  const dots = Array.from(document.querySelectorAll('.hero__dot'));

  if (hero && slides.length > 0) {
    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
    let timer = null;
    const interval = 5000;

    const show = (next) => {
      current = (next + slides.length) % slides.length;
      slides.forEach((slide, index) => {
        const active = index === current;
        slide.classList.toggle('is-active', active);
        if (active) {
          slide.removeAttribute('aria-hidden');
          slide.removeAttribute('tabindex');
        } else {
          slide.setAttribute('aria-hidden', 'true');
          slide.setAttribute('tabindex', '-1');
        }
      });
      dots.forEach((dot, index) => {
        const active = index === current;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', String(active));
      });
    };

    const stop = () => {
      if (timer !== null) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    const start = () => {
      if (reduceMotion || slides.length < 2) return;
      stop();
      timer = window.setInterval(() => show(current + 1), interval);
    };

    document.querySelector('.hero__arrow--prev')?.addEventListener('click', () => show(current - 1));
    document.querySelector('.hero__arrow--next')?.addEventListener('click', () => show(current + 1));
    dots.forEach((dot) => {
      dot.addEventListener('click', () => show(Number(dot.dataset.index) || 0));
    });

    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    hero.addEventListener('focusout', start);
    hero.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') show(current - 1);
      if (event.key === 'ArrowRight') show(current + 1);
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) stop();
      else start();
    });

    start();
  }

  // 滚动进入动画：只动 transform / opacity
  const revealItems = Array.from(document.querySelectorAll('.reveal'));
  if (revealItems.length > 0 && 'IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px' });
    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }
})();
