// =====================================================================
// [MODUL 6 - LOADING & ERROR] Fungsi bantu tampilan: loading, pesan, dan error per field
// =====================================================================

/// [MODUL 6 - LOADING] tombol dikunci + teksnya berubah selama request berjalan
export function setButtonLoading(button, isLoading, loadingText) {
  if (isLoading) {
    button.dataset.label = button.textContent;
    button.textContent = loadingText;
    button.disabled = true;
  } else {
    button.textContent = button.dataset.label || button.textContent;
    button.disabled = false;
  }
}

// Kotak status: loading / error / kosong / sukses (+ tombol "Coba lagi" bila perlu)
export function showStatus(box, type, message, onRetry) {
  box.hidden = false;
  box.className = `status status-${type}`;
  box.replaceChildren();

  if (type === 'loading') {
    const spinner = document.createElement('span');
    spinner.className = 'spinner';
    box.append(spinner);
  }
  const text = document.createElement('span');
  text.textContent = message;
  box.append(text);

  if (onRetry) {
    const retry = document.createElement('button');
    retry.type = 'button';
    retry.className = 'btn btn-small';
    retry.textContent = 'Coba lagi';
    retry.addEventListener('click', onRetry);
    box.append(retry);
  }
}

export function hideStatus(box) {
  box.hidden = true;
}

export function showAlert(box, type, message) {
  box.hidden = false;
  box.className = `alert alert-${type}`;
  box.textContent = message;
}

export function clearFieldErrors(form) {
  form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
  form.querySelectorAll('.field-error').forEach((el) => {
    el.textContent = '';
    el.hidden = true;
  });
}

/// [MODUL 6 - ERROR] error 422 Laravel -> pesan di bawah input masing-masing
// errors = { "title": ["Judul media wajib diisi"], "genres.0": [...], "cover": [...] }
export function showFieldErrors(form, errors = {}) {
  Object.entries(errors).forEach(([key, messages]) => {
    const field = key.split('.')[0]; // "genres.0" -> "genres"
    const input = form.querySelector(`[name="${field}"]`);
    const errorText = form.querySelector(`[data-error-for="${field}"]`);
    if (input) input.classList.add('is-invalid');
    if (errorText && errorText.hidden) {
      errorText.textContent = messages[0];
      errorText.hidden = false;
    }
  });
  form.querySelector('.is-invalid')?.focus();
}

/// [MODUL 2 - DOM] membuat elemen dengan teks aman (textContent, bukan innerHTML -> aman dari XSS)
export function el(tag, className, text) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (text !== undefined && text !== null) node.textContent = text;
  return node;
}

export const TYPE_LABELS = {
  anime: 'Anime',
  drama: 'Drama',
  manga: 'Manga',
  light_novel: 'Light Novel',
};
