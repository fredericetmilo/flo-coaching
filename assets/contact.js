'use strict';

const motif = document.getElementById('motif');
const referral = document.getElementById('champ-parrain');
const sponsor = document.getElementById('parrain');

function updateReferral() {
  const active = motif.value === 'parrainage';
  referral.hidden = !active;
  sponsor.required = active;
  sponsor.disabled = !active;
}
motif.addEventListener('change', updateReferral);
updateReferral();

const toggle = document.querySelector('.menu-toggle');
const nav = document.getElementById('navigation');
function setMenu(open) {
  toggle.setAttribute('aria-expanded', String(open));
  toggle.querySelector('.menu-label').textContent = open ? 'Fermer' : 'Menu';
  nav.dataset.open = String(open);
}
document.documentElement.classList.add('js');
toggle.hidden = false;
toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
    setMenu(false);
    toggle.focus();
  }
});
nav.addEventListener('click', (event) => {
  if (event.target.closest('a[href]')) setMenu(false);
});
window.matchMedia('(max-width: 899px)').addEventListener('change', () => setMenu(false));
document.getElementById('resultat')?.focus();
