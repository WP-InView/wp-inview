(function () {
  'use strict';

  /* ==========================================================
   * Guards – do nothing in admin / editor
   * ========================================================== */
  if (
    document.body?.classList.contains('wp-admin') ||
    document.body?.classList.contains('block-editor-page')
  ) {
    return;
  }

  /* ==========================================================
   * Selector – only our block output
   * ========================================================== */
  const SELECTOR = '.sf-anim[data-sf-anim-preset]';

  /* ==========================================================
   * Reduced motion
   * ========================================================== */
  if (
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    return;
  }

  /* ==========================================================
   * Globals
   * ========================================================== */
  const GLOBALS = window.SF_ANIM_GLOBALS;

  if (
    !GLOBALS ||
    !GLOBALS.presets ||
    !GLOBALS.presets.move ||
    !GLOBALS.presets.move.enabled
  ) {
    return;
  }

  /* ==========================================================
   * Utils
   * ========================================================== */
  const clamp = (n, min, max) => Math.min(max, Math.max(min, n));

  const num = (v) => {
    const n = Number(v);
    return Number.isFinite(n) ? n : null;
  };

  const bool = (v) => {
    if (v === null || v === undefined) return null;
    if (v === true || v === false) return v;
    const s = String(v).toLowerCase();
    if (s === '1' || s === 'true') return true;
    if (s === '0' || s === 'false') return false;
    return null;
  };

  const attr = (el, name) =>
    el.getAttribute(`data-sf-anim-${name}`);

  /* ==========================================================
   * Config resolution
   * ========================================================== */
  const resolveConfig = (el) => {
    const base = GLOBALS.presets.move;

    const cfg = {
      direction: base.direction,
      distance: base.distance,
      opacityFrom: base.opacityFrom,
      duration: base.duration,
      delay: base.delay,
      easing: base.easing,
      once: base.once,
      threshold: base.threshold,
      rootMargin: base.rootMargin,
    };

    const d = attr(el, 'direction');
    if (['up', 'down', 'left', 'right'].includes(d)) {
      cfg.direction = d;
    }

    const distance = num(attr(el, 'distance'));
    if (distance !== null) cfg.distance = clamp(distance, 0, 160);

    const opacityFrom = num(attr(el, 'opacity-from'));
    if (opacityFrom !== null) cfg.opacityFrom = clamp(opacityFrom, 0, 1);

    const duration = num(attr(el, 'duration'));
    if (duration !== null) cfg.duration = clamp(duration, 100, 2000);

    const delay = num(attr(el, 'delay'));
    if (delay !== null) cfg.delay = clamp(delay, 0, 2000);

    const easing = attr(el, 'easing');
    if (easing) cfg.easing = easing;

    const once = bool(attr(el, 'once'));
    if (once !== null) cfg.once = once;

    const threshold = num(attr(el, 'threshold'));
    if (threshold !== null) cfg.threshold = clamp(threshold, 0, 1);

    const rootMargin = attr(el, 'rootmargin');
    if (rootMargin) cfg.rootMargin = rootMargin;

    return cfg;
  };

  /* ==========================================================
   * CSS variables
   * ========================================================== */
  const applyVars = (el, cfg) => {
    el.style.setProperty('--sf-anim-duration', `${cfg.duration}ms`);
    el.style.setProperty('--sf-anim-delay', `${cfg.delay}ms`);
    el.style.setProperty('--sf-anim-easing', cfg.easing);
    el.style.setProperty('--sf-anim-opacity-from', cfg.opacityFrom);
    el.style.setProperty('--sf-anim-distance', `${cfg.distance}px`);

    let x = 0;
    let y = 0;

    if (cfg.direction === 'up') y = cfg.distance;
    if (cfg.direction === 'down') y = -cfg.distance;
    if (cfg.direction === 'left') x = cfg.distance;
    if (cfg.direction === 'right') x = -cfg.distance;

    el.style.setProperty('--sf-anim-x', `${x}px`);
    el.style.setProperty('--sf-anim-y', `${y}px`);
  };

  /* ==========================================================
   * Init
   * ========================================================== */
  const init = () => {
    const elements = Array.from(document.querySelectorAll(SELECTOR));
    if (!elements.length) return;

    const groups = new Map();

    elements.forEach((el) => {
      const top = el.closest(SELECTOR);
      if (top && top !== el) return;

      const cfg = resolveConfig(el);
      applyVars(el, cfg);
      el.classList.remove('is-inview');

      const key = `${cfg.threshold}|${cfg.rootMargin}`;
      if (!groups.has(key)) {
        groups.set(key, { cfg, els: [] });
      }
      groups.get(key).els.push({ el, cfg });
    });

    groups.forEach(({ cfg, els }) => {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            const el = entry.target;

           if (entry.isIntersecting) {
                // Ensure initial state is painted before switching to final state,
                // otherwise delay/transition may be skipped for above-the-fold elements.
                el.classList.remove('is-inview');
                void el.offsetHeight;

                requestAnimationFrame(() => {
                  el.classList.add('is-inview');
                  if (cfg.once) observer.unobserve(el);
                });
              } else if (!cfg.once) {
                el.classList.remove('is-inview');
}
          });
        },
        {
          threshold: cfg.threshold,
          rootMargin: cfg.rootMargin,
        }
      );

      els.forEach(({ el }) => observer.observe(el));
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
