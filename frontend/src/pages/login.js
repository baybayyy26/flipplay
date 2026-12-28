// =====================================================================
// Halaman login: POST /api/auth/login -> simpan token (modul 2.1)
// =====================================================================
import '../style.css';
import { apiRequest, errorMessage } from '../api.js';
import { CONFIG_ERROR } from '../config.js';
import { renderNav, showPageMessages } from '../nav.js';
import { isLoggedIn, saveSession, setFlash } from '../session.js';
import { clearFieldErrors, setButtonLoading, showAlert, showFieldErrors } from '../ui.js';

const form = document.getElementById('login-form');
const submitBtn = document.getElementById('login-btn');
const alertBox = document.getElementById('form-alert');

/// [MODUL 6 - JWT] login berhasil -> token & user disimpan, lalu menu menyesuaikan role line 16 - 48
form.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearFieldErrors(form);
  alertBox.hidden = true;
  setButtonLoading(submitBtn, true, 'Memeriksa...');

  try {
    const result = await apiRequest('/auth/login', {
      method: 'POST',
      auth: false,
      body: { email: form.email.value.trim(), password: form.password.value },
    });

    if (result.status === 422) {
      showFieldErrors(form, result.data.errors);
      showAlert(alertBox, 'error', 'Periksa lagi isian yang ditandai merah.');
      return;
    }
    if (!result.ok) {
      showAlert(alertBox, 'error', errorMessage(result)); // 401: email/password salah
      return;
    }

    saveSession(result.data.token, result.data.user); // <- token disimpan di localStorage
    const { username, role } = result.data.user;
    setFlash('success', `Halo @${username}! Kamu login sebagai ${role}.`);
    window.location.href = '/index.html';
  } catch (error) {
    showAlert(alertBox, 'error', error.message);
  } finally {
    setButtonLoading(submitBtn, false);
  }
});

// Isi cepat akun demo (dari seeder)
document.querySelectorAll('[data-demo-email]').forEach((button) => {
  button.addEventListener('click', () => {
    form.email.value = button.dataset.demoEmail;
    form.password.value = 'password';
    form.password.focus();
  });
});

renderNav('login');
showPageMessages();
if (!CONFIG_ERROR && isLoggedIn()) {
  showAlert(alertBox, 'info', 'Kamu sudah login. Logout dulu kalau ingin masuk dengan akun lain.');
}
