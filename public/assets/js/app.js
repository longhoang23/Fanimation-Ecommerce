import { GALLERY_PER_PAGE } from './core/constants.js';
import { state } from './core/state.js';
import { dom } from './core/dom.js';
import { renderProducts } from './features/products.js';
import { renderGallery, openGalleryModal } from './features/gallery.js';
import { renderReviews } from './features/reviews.js';
import { handleChatSubmit } from './features/chatbot.js';
import { bindMenuToggle } from './features/navigation.js';
import { startTicker, loadVisitorCounter } from './features/ticker.js';
import { httpGet } from './core/http.js';

function serializeForm(form) {
  const formData = new FormData(form);
  return Object.fromEntries(formData.entries());
}

async function loadProducts(filters = {}) {
  const params = new URLSearchParams(filters);
  const data = await httpGet(`/api/products?${params.toString()}`);
  state.products = data.data || [];
  state.categoryPages = {};
  renderProducts(state.products);
}

async function loadGallery() {
  const data = await httpGet(`/api/gallery`);
  state.gallery = data.data || [];
  renderGallery(state.gallery);
}

async function loadReviews() {
  const data = await httpGet(`/api/reviews`);
  state.reviews = data.data || [];
  renderReviews(state.reviews);
}

function bindFilters() {
  dom.filterForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const filters = serializeForm(dom.filterForm);
    state.filters = filters;
    await loadProducts(filters);
  });

  dom.resetFilters?.addEventListener('click', async () => {
    dom.filterForm.reset();
    state.filters = {};
    await loadProducts({});
  });
}

function bindGalleryControls() {
  dom.viewAllGallery?.addEventListener('click', openGalleryModal);
  dom.galleryPrev?.addEventListener('click', () => {
    if (state.galleryPage > 1) {
      state.galleryPage -= 1;
      renderGallery(state.gallery);
    }
  });
  dom.galleryNext?.addEventListener('click', () => {
    const totalPages = Math.max(1, Math.ceil((state.gallery || []).length / GALLERY_PER_PAGE));
    if (state.galleryPage < totalPages) {
      state.galleryPage += 1;
      renderGallery(state.gallery);
    }
  });
}

function initPageSpecificFeatures() {
  // Check which page we're on and load appropriate data
  const path = window.location.pathname;
  
  // Products page
  if (path === '/products' || path === '/') {
    if (dom.filterForm) {
      bindFilters();
    }
    // Load initial products if on products page
    if (window.__INITIAL_DATA__?.products) {
      state.products = window.__INITIAL_DATA__.products;
      renderProducts(state.products);
    }
  }
  
  // Gallery page
  if (path === '/gallery' || path === '/') {
    if (dom.galleryGrid) {
      bindGalleryControls();
      if (window.__INITIAL_DATA__?.gallery) {
        state.gallery = window.__INITIAL_DATA__.gallery;
        renderGallery(state.gallery);
      } else {
        loadGallery();
      }
    }
  }
  
  // Reviews page
  if (path === '/reviews' || path === '/') {
    if (dom.reviewList) {
      if (window.__INITIAL_DATA__?.reviews) {
        state.reviews = window.__INITIAL_DATA__.reviews;
        renderReviews(state.reviews);
      } else {
        loadReviews();
      }
    }
  }
  
  // Contact page (with chatbot)
  if (path === '/contact' || path === '/') {
    if (dom.chatForm) {
      dom.chatForm.addEventListener('submit', handleChatSubmit);
    }
  }
}

function init() {
  // Bind common features
  bindMenuToggle();
  
  // Start ticker and visitor counter (on all pages)
  startTicker();
  loadVisitorCounter();
  
  // Initialize page-specific features
  initPageSpecificFeatures();
}

document.addEventListener('DOMContentLoaded', init);
