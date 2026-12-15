document.addEventListener('DOMContentLoaded', () => {
  const tokenField = document.getElementById('reset-token');
  if (tokenField && /^[a-f0-9]{64}$/i.test(location.hash.slice(1))) {
    tokenField.value = location.hash.slice(1);
    history.replaceState(null, '', location.pathname + location.search);
  }
});

document.addEventListener('click', (event) => {
  const zoomButton = event.target.closest('.gallery-zoom');
  if (zoomButton) {
    const lightbox = document.getElementById('photo-lightbox');
    const lightboxImage = lightbox?.querySelector('img');
    const lightboxCaption = lightbox?.querySelector('p');
    if (lightbox && lightboxImage && lightboxCaption) {
      lightboxImage.src = zoomButton.dataset.fullImage;
      lightboxImage.alt = zoomButton.querySelector('img')?.alt || zoomButton.dataset.caption || 'Ant photo';
      lightboxCaption.textContent = zoomButton.dataset.caption || '';
      lightbox.dataset.currentIndex = [...document.querySelectorAll('.gallery-zoom')].indexOf(zoomButton);
      lightbox.showModal();
    }
    return;
  }

  const closeButton = event.target.closest('.lightbox-close');
  if (closeButton) {
    closeButton.closest('dialog')?.close();
    return;
  }

  const lightbox = document.getElementById('photo-lightbox');
  if (lightbox?.open && event.target === lightbox) lightbox.close();
  if (lightbox?.open && event.target.closest('.lightbox-next, .lightbox-previous')) {
    const photos = [...document.querySelectorAll('.gallery-zoom')];
    const step = event.target.closest('.lightbox-next') ? 1 : -1;
    const index = (Number(lightbox.dataset.currentIndex) + step + photos.length) % photos.length;
    const nextPhoto = photos[index];
    lightbox.dataset.currentIndex = index;
    lightbox.querySelector('img').src = nextPhoto.dataset.fullImage;
    lightbox.querySelector('img').alt = nextPhoto.querySelector('img')?.alt || nextPhoto.dataset.caption || 'Ant photo';
    lightbox.querySelector('p').textContent = nextPhoto.dataset.caption || '';
  }

  const scrollButton = event.target.closest('[data-scroll]');
  if (scrollButton) {
    const carousel = document.getElementById('ant-photos');
    if (carousel) carousel.scrollBy({ left: (scrollButton.dataset.scroll === 'right' ? 1 : -1) * carousel.clientWidth * 0.8, behavior: 'smooth' });
  }
  const button = event.target.closest('.video button');
  if (!button) return;
  const shell = button.closest('.video');
  const id = shell.dataset.video;
  if (!/^[A-Za-z0-9_-]{11}$/.test(id || '')) return;
  const frame = document.createElement('iframe');
  frame.src = `https://www.youtube-nocookie.com/embed/${id}?autoplay=1`;
  frame.title = 'YouTube video player';
  frame.loading = 'lazy';
  frame.referrerPolicy = 'strict-origin-when-cross-origin';
  frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
  frame.allowFullscreen = true;
  button.replaceWith(frame);
});

document.addEventListener('keydown', (event) => {
  const lightbox = document.getElementById('photo-lightbox');
  if (!lightbox?.open || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
  event.preventDefault();
  lightbox.querySelector(event.key === 'ArrowRight' ? '.lightbox-next' : '.lightbox-previous')?.click();
});

document.addEventListener('submit', (event) => {
  const form = event.target.closest('[data-confirm]');
  if (form && !window.confirm(form.dataset.confirm)) event.preventDefault();
});
