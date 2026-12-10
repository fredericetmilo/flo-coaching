/* V2.5 — amélioration progressive. Aucun contenu masqué par défaut. */
(() => {
  'use strict';
  // Paramètres des apparitions et du tracé ; survols dans motion.css.
  const settings = Object.freeze({
    titleDuration: 800, titleOffset: 12,
    cardDuration: 500, cardOffset: 8, cardStagger: 90,
    borderDuration: 1600,
    titleViewportPosition: 0.75, cardViewportPosition: 0.68,
    easing: 'cubic-bezier(.22, 1, .36, 1)',
    borderEasing: 'ease-in-out'
  });
  const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (preference.matches || !('IntersectionObserver' in window) ||
      typeof Element.prototype.animate !== 'function') return;

  const cards = [...document.querySelectorAll('.monthly-plan')];
  const targets = [...document.querySelectorAll(
    '#editorial-title, #florence-title, #bach-title, #massage-title'
  ), ...cards];
  if (!targets.length) return;
  const running = new Map();
  const seen = new WeakSet();
  let stopped = false;
  let observers = [];
  let borderCleanup = null;

  function show(target) {
    target.classList.remove('motion-pending', 'motion-border-pending');
  }
  function drawBorder(card) {
    if (stopped || preference.matches || typeof ResizeObserver !== 'function') {
      show(card);
      return;
    }
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    const rect = document.createElementNS(svg.namespaceURI, 'rect');
    svg.classList.add('motion-border');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    rect.setAttribute('pathLength', '100');
    rect.setAttribute('stroke-dasharray', '100');
    rect.setAttribute('stroke-dashoffset', '100');
    svg.append(rect);
    let resize;
    let animation;
    let cleaned = false;
    const cleanup = () => {
      if (cleaned) return;
      cleaned = true;
      resize?.disconnect();
      animation?.cancel();
      card.classList.remove('motion-border-active', 'motion-border-pending');
      svg.remove();
      borderCleanup = null;
    };
    try {
      card.append(svg);
      const size = () => {
        const width = card.offsetWidth + 2;
        const height = card.offsetHeight + 2;
        const radius = parseFloat(getComputedStyle(card).borderTopLeftRadius) || 0;
        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        rect.setAttribute('x', '1');
        rect.setAttribute('y', '1');
        rect.setAttribute('width', String(width - 2));
        rect.setAttribute('height', String(height - 2));
        rect.setAttribute('rx', String(Math.max(0, radius - 1)));
      };
      size();
      resize = new ResizeObserver(size);
      resize.observe(card);
      animation = rect.animate([
        { strokeDashoffset: '100' }, { strokeDashoffset: '0' }
      ], { duration: settings.borderDuration, easing: settings.borderEasing, fill: 'forwards' });
      card.classList.add('motion-border-active');
      borderCleanup = cleanup;
      animation.finished.then(cleanup, cleanup);
    } catch (_) { cleanup(); }
  }

  function reveal(target) {
    if (seen.has(target) || stopped) return;
    seen.add(target);
    observers.forEach(observer => observer.unobserve(target));
    const index = cards.indexOf(target);
    const isCard = index !== -1;
    const delay = isCard && window.matchMedia('(min-width: 900px)').matches
      ? index * settings.cardStagger : 0;
    const offset = isCard ? settings.cardOffset : settings.titleOffset;
    // Ne jamais masquer un élément dans lequel le clavier est déjà actif.
    if (target.contains(document.activeElement)) { show(target); return; }
    try {
      const animation = target.animate([
        { opacity: 0, transform: `translateY(${offset}px)` },
        { opacity: 1, transform: 'translateY(0)' }
      ], {
        duration: isCard ? settings.cardDuration : settings.titleDuration,
        delay, easing: settings.easing, fill: 'backwards'
      });
      target.classList.remove('motion-pending');
      running.set(target, animation);
      animation.finished.then(() => {
        running.delete(target);
        if (target.classList.contains('monthly-plan-featured')) drawBorder(target);
      }, () => { running.delete(target); show(target); });
    } catch (_) { show(target); }
  }
  // Marges en pixels : les pourcentages rootMargin dépendent de la largeur,
  // pas de la hauteur. Recalcul uniquement lors d'un redimensionnement.
  function observePending() {
    observers.forEach(observer => observer.disconnect());
    observers = [];
    if (stopped) return;
    try {
      const groups = [
        { elements: targets.filter(target => !cards.includes(target)), position: settings.titleViewportPosition },
        { elements: cards, position: settings.cardViewportPosition }
      ];
      groups.forEach(group => {
        const pending = group.elements.filter(target => !seen.has(target));
        if (!pending.length) return;
        const bottomMargin = Math.round(window.innerHeight * (1 - group.position));
        const observer = new IntersectionObserver(entries => {
          entries.forEach(entry => { if (entry.isIntersecting) reveal(entry.target); });
        }, { threshold: 0, rootMargin: `0px 0px -${bottomMargin}px 0px` });
        observers.push(observer);
        pending.forEach(target => observer.observe(target));
      });
      // Masquage seulement après création et enregistrement des observateurs.
      targets.forEach(target => {
        if (seen.has(target)) return;
        if (target.contains(document.activeElement)) {
          seen.add(target);
          observers.forEach(observer => observer.unobserve(target));
          show(target);
          return;
        }
        target.classList.add('motion-pending');
        if (target.classList.contains('monthly-plan-featured')) {
          target.classList.add('motion-border-pending');
        }
      });
    } catch (_) {
      targets.forEach(show);
      observers.forEach(observer => observer.disconnect());
      observers = [];
      // Rétablir immédiatement les contenus si l’observation échoue.
    }
  }
  observePending();
  window.addEventListener('resize', observePending, { passive: true });

  document.addEventListener('focusin', event => {
    targets.forEach(target => {
      if (!target.contains(event.target)) return;
      seen.add(target);
      observers.forEach(observer => observer.unobserve(target));
      running.get(target)?.cancel();
      show(target);
    });
  });
  const reduce = () => {
    if (!preference.matches) return;
    stopped = true;
    observers.forEach(observer => observer.disconnect());
    window.removeEventListener('resize', observePending);
    running.forEach(animation => animation.cancel());
    running.clear();
    borderCleanup?.();
    targets.forEach(show);
  };
  if (preference.addEventListener) preference.addEventListener('change', reduce);
  else preference.addListener(reduce);
})();
