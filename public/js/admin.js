document.querySelectorAll('form[title]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    if (!window.confirm(form.title)) event.preventDefault();
  });
});

document.querySelectorAll('input[name="video"]').forEach((input) => {
  input.addEventListener('change', () => {
    const file = input.files[0];
    input.setCustomValidity('');
    if (!file) return;
    const maxBytes = 4294967296;
    if (maxBytes > 0 && file.size > maxBytes) {
      input.setCustomValidity('Размер видео не должен превышать 4 ГБ.');
      input.reportValidity();
      return;
    }
    const video = document.createElement('video');
    const url = URL.createObjectURL(file);
    video.preload = 'metadata';
    video.onloadedmetadata = () => {
      if (Number.isFinite(video.duration) && video.duration > 0) input.form.querySelector('[name="duration_seconds"]').value = Math.ceil(video.duration);
      URL.revokeObjectURL(url);
    };
    video.onerror = () => URL.revokeObjectURL(url);
    video.src = url;
  });
});

document.querySelectorAll('.js-title-type').forEach((select) => {
  const form = select.closest('form');
  const updateType = () => {
    const series = select.value === 'series';
    form.querySelectorAll('.js-series-only, .js-movie-only').forEach((section) => {
      section.hidden = section.classList.contains('js-series-only') ? !series : series;
      section.querySelectorAll('input').forEach((input) => { input.disabled = section.hidden; });
    });
  };
  select.addEventListener('change', updateType);
  updateType();
});

document.querySelectorAll('.js-image-input').forEach((input) => {
  let objectUrl;
  input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return;
    const preview = input.closest('section').querySelector('.js-image-preview');
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = URL.createObjectURL(file);
    const image = document.createElement('img');
    image.src = objectUrl;
    image.alt = 'Предпросмотр выбранного изображения';
    preview.replaceChildren(image);
  });
});
