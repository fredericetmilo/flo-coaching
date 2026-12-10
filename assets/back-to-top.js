'use strict';

(() => {
  const link = document.querySelector('.back-to-top');
  const top = document.getElementById('haut-de-page');
  if (!link || !top) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function update() {
    link.hidden = window.scrollY < Math.max(480, window.innerHeight * 0.75)
      && document.activeElement !== link;
  }

  link.addEventListener('click', (event) => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    top.focus({ preventScroll: true });
    window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    update();
  });
  link.addEventListener('blur', update);
  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  window.addEventListener('pageshow', update);
  update();
})();
