'use strict';

document.querySelectorAll('.testimonials-carousel').forEach((carousel) => {
  const slides = [...carousel.querySelectorAll('.testimonials-slide')];
  if (slides.length < 2) return;

  const controls = carousel.querySelector('.testimonials-controls');
  const position = carousel.querySelector('.testimonials-position');
  const status = carousel.querySelector('.testimonials-status');
  let current = 0;

  function render(announce = false) {
    slides.forEach((slide, index) => {
      const active = index === current;
      slide.toggleAttribute('data-current', active);
      slide.inert = !active;
      if (active) slide.removeAttribute('aria-hidden');
      else slide.setAttribute('aria-hidden', 'true');
    });
    position.textContent = `Témoignage ${current + 1} sur ${slides.length}`;
    if (announce) {
      const slide = slides[current];
      const author = slide.querySelector('figcaption').textContent;
      const quote = [...slide.querySelectorAll('blockquote p')].map((p) => p.textContent).join(' ');
      status.textContent = `${position.textContent}. ${author} ${quote}`;
    }
  }

  controls.querySelectorAll('button[data-step]').forEach((button) => {
    button.addEventListener('click', () => {
      current = (current + Number(button.dataset.step) + slides.length) % slides.length;
      render(true);
    });
  });
  carousel.setAttribute('data-enhanced', '');
  render();
  controls.hidden = false;
});
