document.documentElement.classList.add('js');

const menuButton = document.querySelector('.menu-toggle');
const navigation = document.getElementById('navigation');
const mobileViewport = window.matchMedia('(max-width: 899px)');

function setMenu(open, restoreFocus = false) {
  menuButton.setAttribute('aria-expanded', String(open));
  menuButton.querySelector('.menu-label').textContent = open ? 'Fermer' : 'Menu';
  navigation.dataset.open = String(open);
  if (restoreFocus) menuButton.focus();
}

menuButton.hidden = false;
menuButton.addEventListener('click', () => {
  setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
});

navigation.addEventListener('click', (event) => {
  const link = event.target.closest('a[href]');
  if (link) {
    const wasOpen = menuButton.getAttribute('aria-expanded') === 'true';
    setMenu(false);
    const href = link.getAttribute('href');
    if (wasOpen && href.startsWith('#')) {
      document.getElementById(href.slice(1))?.focus({ preventScroll: true });
    }
  }
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
    setMenu(false, true);
  }
});

mobileViewport.addEventListener('change', () => setMenu(false));
