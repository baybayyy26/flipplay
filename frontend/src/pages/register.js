// =====================================================================
// Halaman register: POST /api/auth/register -> lalu login otomatis
// =====================================================================
// Role tidak dipilih di form: akun baru selalu role "user" (default di API).
import '../style.css';
import { apiRequest, errorMessage } from '../api.js';
import { renderNav, showPageMessages } from '../nav.js';
import { saveSession, setFlash } from '../session.js';
import { clearFieldErrors, setButtonLoading, showAlert, showFieldErrors } from '../ui.js';

const form = document.getElementById('register-form');
const submitBtn = document.getElementById('register-btn');
const alertBox = document.getElementById('form-alert');

/// [MODUL 6 - ERROR] register: 201 sukses, 422 tampil per field (email/username sudah dipakai, password < 8) line 16 - 62
form.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearFieldErrors(form);
  alertBox.hidden = true;
  setButtonLoading(submitBtn, true, 'Mendaftarkan...');

  const body = {
    name: form.name.value.trim(),
    username: form.username.value.trim(),
    email: form.email.value.trim(),
    password: form.password.value,
  };

  try {
    const result = await apiRequest('/auth/register', { method: 'POST', auth: false, body });

    if (result.status === 422) {
      showFieldErrors(form, result.data.errors);
      showAlert(alertBox, 'error', 'Pendaftaran gagal. Periksa isian yang ditandai merah.');
      return;
    }
    if (!result.ok) {
      showAlert(alertBox, 'error', errorMessage(result));
      return;
    }

    // 201 -> langsung login supaya dapat token
    submitBtn.textContent = 'Masuk...';
    const login = await apiRequest('/auth/login', {
      method: 'POST',
      auth: false,
      body: { email: body.email, password: body.password },
    });
    if (!login.ok) {
      setFlash('success', 'Akun berhasil dibuat. Silakan login.');
      window.location.href = '/login.html';
      return;
    }
    saveSession(login.data.token, login.data.user);
    setFlash('success', `Akun @${login.data.user.username} berhasil dibuat (role: ${login.data.user.role}).`);
    window.location.href = '/index.html';
  } catch (error) {
    showAlert(alertBox, 'error', error.message);
  } finally {
    setButtonLoading(submitBtn, false);
  }
});

renderNav('register');
showPageMessages();
