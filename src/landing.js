const menuButton = document.querySelector('#menu-toggle');
const menu = document.querySelector('#nav-menu');
menuButton.addEventListener('click', () => {
  const expanded = menuButton.getAttribute('aria-expanded') !== 'true';
  menuButton.setAttribute('aria-expanded', String(expanded));
  menu.classList.toggle('hidden', !expanded);
  menu.classList.toggle('flex', expanded);
});

const form = document.querySelector('#contact-form');
const feedback = document.querySelector('#form-feedback');
form.addEventListener('submit', (event) => {
  event.preventDefault();
  const name = form.elements.name.value.trim();
  const email = form.elements.email;
  if (!name || !email.value.trim()) {
    feedback.textContent = 'Nama dan email wajib diisi.';
    (!name ? form.elements.name : email).focus();
    return;
  }
  if (!email.validity.valid) {
    feedback.textContent = 'Format email belum valid.';
    email.focus();
    return;
  }
  feedback.textContent = `Terima kasih, ${name}. Form valid; ini simulasi tanpa pengiriman data.`;
});
