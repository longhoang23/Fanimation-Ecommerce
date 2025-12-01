import { GALLERY_PER_PAGE } from '../core/constants.js';
import { state } from '../core/state.js';
import { dom } from '../core/dom.js';
import { translate, getLocalizedText } from '../core/i18n.js';

function buildGalleryCard(item, index = 0, { mode = 'preview' } = {}) {
  const isModal = mode === 'modal';
  const buttonClass = isModal ? 'btn btn-outline' : 'btn btn-outline';
  const title = getLocalizedText(item, 'title') || item.title || '';
  const description = getLocalizedText(item, 'description') || item.description || '';
  return `
    <article class="gallery-card">
        <img src="${item.image}" alt="${title}">
        <figcaption>
            <h4>${title}</h4>
            <p>${description}</p>
            <div class="gallery-card-actions">
                <button class="${buttonClass} gallery-card-btn" data-gallery-index="${index}">
                    ${translate('gallery.details')}
                </button>
            </div>
        </figcaption>
    </article>
  `;
}

function renderGallery(items) {
  if (!dom.galleryGrid) return;
  const list = items || [];
  const totalPages = Math.max(1, Math.ceil(list.length / GALLERY_PER_PAGE));
  state.galleryPage = Math.min(Math.max(state.galleryPage, 1), totalPages);
  const start = (state.galleryPage - 1) * GALLERY_PER_PAGE;
  const preview = list.slice(start, start + GALLERY_PER_PAGE);

  dom.galleryGrid.innerHTML = preview.map((item, index) => buildGalleryCard(item, start + index, { mode: 'preview' })).join('');
  dom.galleryGrid.querySelectorAll('.gallery-card-btn').forEach((button) => {
    button.addEventListener('click', () => {
      const idx = Number(button.dataset.galleryIndex);
      const target = list[idx];
      if (target) {
        openGalleryDetail(target);
      }
    });
  });

  if (dom.galleryStatus) {
    dom.galleryStatus.textContent = translate('gallery.pagination', { current: state.galleryPage, total: totalPages });
  }
  if (dom.galleryPrev) {
    dom.galleryPrev.disabled = state.galleryPage === 1;
  }
  if (dom.galleryNext) {
    dom.galleryNext.disabled = state.galleryPage === totalPages;
  }
}

function openGalleryModal() {
  const items = state.gallery || [];
  if (!items.length) return;

  const modal = document.createElement('div');
  modal.className = 'modal';
  modal.innerHTML = `
    <div class="modal-content gallery-modal">
        <button class="modal-close">×</button>
        <h2>${translate('gallery.title')} <span class="tag">${items.length}</span></h2>
        <div class="gallery-modal-grid"></div>
    </div>
  `;

  modal.querySelector('.modal-close').addEventListener('click', () => modal.remove());
  modal.addEventListener('click', (event) => {
    if (event.target === modal) modal.remove();
  });

  document.body.appendChild(modal);
  const grid = modal.querySelector('.gallery-modal-grid');
  grid.innerHTML = items.map((item, index) => buildGalleryCard(item, index, { mode: 'modal' })).join('');
  grid.querySelectorAll('.gallery-card-btn').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.stopPropagation();
      const idx = Number(button.dataset.galleryIndex);
      openGalleryDetail(items[idx]);
    });
  });
}

function openGalleryDetail(item) {
  if (!item) return;
  const title = getLocalizedText(item, 'title') || item.title || '';
  const description = getLocalizedText(item, 'description') || item.description || '';
  const modal = document.createElement('div');
  modal.className = 'modal';
  modal.innerHTML = `
    <div class="modal-content gallery-detail-modal">
        <button class="modal-close">×</button>
        <img src="${item.image}" alt="${title}">
        <h2>${title}</h2>
        <p>${description}</p>
    </div>
  `;

  modal.querySelector('.modal-close').addEventListener('click', () => modal.remove());
  modal.addEventListener('click', (event) => {
    if (event.target === modal) modal.remove();
  });

  document.body.appendChild(modal);
}

export { renderGallery, openGalleryModal, openGalleryDetail, buildGalleryCard };


