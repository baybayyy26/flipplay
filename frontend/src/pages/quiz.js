/// UAP: Logika halaman kuis: ambil soal, kirim jawaban (media_id), tampilkan hasil & skor lewat API
/// Kebutuhan 1 (ambil soal kapan saja), 2 (jawab), 3 (skor), Aturan 3 (frontend tidak menilai, hanya menampilkan hasil backend)
// =====================================================================
// [UAP - KUIS] Halaman kuis tebak judul (wajib login)
// =====================================================================
import '../style.css';
import { apiRequest, errorMessage } from '../api.js';
import { CONFIG_ERROR } from '../config.js';
import { refreshUser, renderNav, showPageMessages } from '../nav.js';
import { getUser } from '../session.js';
import { el, hideStatus, setButtonLoading, showAlert, showStatus, TYPE_LABELS } from '../ui.js';

const guard = document.getElementById('quiz-guard');
const quiz = document.getElementById('quiz');
const scoreBox = document.getElementById('quiz-score');
const alertBox = document.getElementById('quiz-alert');
const statusBox = document.getElementById('quiz-status');
const card = document.getElementById('quiz-card');
const synopsis = document.getElementById('quiz-synopsis');
const optionsBox = document.getElementById('quiz-options');
const resultBox = document.getElementById('quiz-result');
const newBtn = document.getElementById('new-question');

/// GET /api/quiz/score -> skor = jumlah soal yang dijawab benar (milik user login)
async function loadScore() {
  try {
    const result = await apiRequest('/quiz/score');  // ⭐ Kebutuhan 3: GET /quiz/score
    if (result.ok) {
      const s = result.data.data;
      scoreBox.textContent = `Skor: ${s.score} benar dari ${s.answered} dijawab`;
    } else {
      scoreBox.textContent = `Skor: gagal dimuat (${result.status})`;
    }
  } catch (error) {
    scoreBox.textContent = 'Skor: server tidak bisa dihubungi';
  }
}

/// POST /api/quiz/questions -> soal baru. Boleh walau soal sebelumnya belum dijawab.
async function fetchQuestion() {
  alertBox.hidden = true;
  setButtonLoading(newBtn, true, 'Mengambil soal...');
  showStatus(statusBox, 'loading', 'Mengambil soal dari server...');
  try {
    const result = await apiRequest('/quiz/questions', { method: 'POST' });  // ⭐ POIN 2-1 FRONTEND: Ambil Soal -> POST /quiz/questions (Kebutuhan 1)
    if (result.status !== 201) {
      showStatus(statusBox, 'error', errorMessage(result), fetchQuestion);
      return;
    }
    hideStatus(statusBox);
    renderQuestion(result.data.data);
  } catch (error) {
    showStatus(statusBox, 'error', error.message, fetchQuestion);
  } finally {
    setButtonLoading(newBtn, false);
  }
}

/// sebelum dijawab: hanya sinopsis + 4 tombol judul. Frontend TIDAK tahu mana yang benar.
function renderQuestion(question) {
  card.hidden = false;
  resultBox.hidden = true;
  resultBox.replaceChildren();
  synopsis.textContent = question.synopsis;
  optionsBox.replaceChildren();
  question.options.forEach((option) => {
    const btn = el('button', 'btn quiz-option', option.title);
    btn.type = 'button';
    btn.dataset.id = option.id;
    btn.addEventListener('click', () => submitAnswer(question.id, option.id, btn));
    optionsBox.append(btn);
  });
}

/// POST /api/quiz/questions/{id}/answer { media_id } -> backend yang menentukan benar/salah
async function submitAnswer(questionId, mediaId, button) {
  const buttons = optionsBox.querySelectorAll('button');
  buttons.forEach((b) => { b.disabled = true; });
  button.classList.add('is-picked');
  try {
    const result = await apiRequest(`/quiz/questions/${questionId}/answer`, {
      method: 'POST',
      body: { media_id: mediaId },  // ⭐ POIN 2-1 FRONTEND: jawaban dikirim sebagai media_id (Teknis 4)
    });
    if (!result.ok) {
      showAlert(alertBox, 'error', errorMessage(result)); // 403 / 409 / 422
      if (result.status !== 409) buttons.forEach((b) => { b.disabled = false; });
      return;
    }
    renderResult(result.data);
    loadScore();
  } catch (error) {
    showAlert(alertBox, 'error', error.message);
    buttons.forEach((b) => { b.disabled = false; });
  }
}

/// setelah dijawab: baru tampil hasil, judul yang benar, dan cover-nya (dikirim backend)
function renderResult(payload) {
  const r = payload.data;
  optionsBox.querySelectorAll('button').forEach((b) => {
    if (Number(b.dataset.id) === r.correct_answer.id) b.classList.add('is-correct');
    else if (Number(b.dataset.id) === r.your_answer.id) b.classList.add('is-wrong');
  });

  resultBox.replaceChildren();
  resultBox.hidden = false;
  resultBox.className = `quiz-result ${r.is_correct ? 'is-correct' : 'is-wrong'}`;

  const cover = el('div', 'media-cover quiz-cover');
  if (r.correct_answer.cover_url) {  // ⭐ Teknis 5: cover baru tampil SETELAH dijawab
    const img = document.createElement('img');
    img.src = r.correct_answer.cover_url;
    img.alt = `Cover ${r.correct_answer.title}`;
    cover.append(img);
  } else {
    cover.append(el('span', 'cover-initial', r.correct_answer.title.charAt(0).toUpperCase()));
  }

  const text = el('div', 'quiz-result-text');
  text.append(el('strong', '', payload.message));
  text.append(el('p', '', `Jawaban benar: ${r.correct_answer.title} (${TYPE_LABELS[r.correct_answer.type] ?? r.correct_answer.type})`));
  if (!r.is_correct) text.append(el('p', 'muted', `Jawabanmu: ${r.your_answer.title}`));
  resultBox.append(cover, text);
}

async function init() {
  renderNav('quiz');
  if (CONFIG_ERROR) return showPageMessages();
  await refreshUser();
  showPageMessages();
  renderNav('quiz');

  if (!getUser()) {
    guard.hidden = false;
    quiz.hidden = true;
    return;
  }
  guard.hidden = true;
  quiz.hidden = false;
  newBtn.addEventListener('click', fetchQuestion);
  loadScore();
  fetchQuestion();
}

init();
