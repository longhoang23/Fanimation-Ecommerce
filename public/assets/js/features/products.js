import { PRODUCTS_PER_PAGE } from '../core/constants.js';
import { state } from '../core/state.js';
import { dom } from '../core/dom.js';
import { translate, getLocalizedText, getLocalizedArray, getCategoryLabel } from '../core/i18n.js';
import { renderStarRating } from '../components/star-rating.js';
import { getReviewStatsForSku } from './review-stats.js';
import { loadReviewsForProduct, bindReviewForm } from './reviews.js';
import { httpGet } from '../core/http.js';

function formatCurrency(value) {
  return `${Number(value).toLocaleString('vi-VN')} đ`;
}

function mainProductCardTemplate(product) {
  const name = getLocalizedText(product, 'name') || product.name;
  const description = getLocalizedText(product, 'description') || product.description || '';
  const features = getLocalizedArray(product, 'features');
  const primaryFeature = features[0] || '';
  const ratingStats = getReviewStatsForSku(product.sku, product.rating);
  const ratingDisplay = renderStarRating(ratingStats.average, ratingStats.count, product.sku);

  return `
    <article class="product-card">
        <img src="${product.images?.[0] || ''}" alt="${name}">
        <div class="card-body">
            <h4 class="product-title">${name}</h4>
            <div class="product-meta">
                <span class="tag">${product.type}</span>
                <span class="tag">${product.brand}</span>
            </div>
            ${ratingDisplay}
            <p class="product-description">${description}</p>
            <p class="product-feature${primaryFeature ? '' : ' product-feature--empty'}">${primaryFeature}</p>
            <div class="product-price">${formatCurrency(product.price)}</div>
            <div class="product-actions">
                <button class="btn btn-primary" data-sku="${product.sku}">${translate('products.details')}</button>
                <button class="btn btn-outline add-to-cart-btn" data-sku="${product.sku}" data-product-id="${product.id}" title="${translate('products.addToCart') || 'Thêm vào giỏ'}">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                    </svg>
                </button>
            </div>
        </div>
    </article>
  `;
}

function modalProductCardTemplate(product) {
  const name = getLocalizedText(product, 'name') || product.name;
  const description = getLocalizedText(product, 'description') || product.description || '';
  const features = getLocalizedArray(product, 'features');
  const colors = getLocalizedArray(product, 'colors');
  const featureList = features.length ? `<ul class="feature-list">${features.map((item) => `<li>${item}</li>`).join('')}</ul>` : '';
  const colorTags = colors.length ? `<div class="product-meta">${colors.map((color) => `<span class="tag">${color}</span>`).join('')}</div>` : '';
  const ratingStats = getReviewStatsForSku(product.sku, product.rating);
  const ratingDisplay = renderStarRating(ratingStats.average, ratingStats.count, product.sku);

  return `
    <article class="product-card modal-variant">
        <img src="${product.images?.[0] || ''}" alt="${name}">
        <div class="card-body">
            <h4>${name}</h4>
            <div class="product-meta">
                <span class="tag">${product.type}</span>
                <span class="tag">${product.brand}</span>
            </div>
            ${ratingDisplay}
            <p>${description}</p>
            ${featureList}
            ${colorTags}
            <div class="product-price">${formatCurrency(product.price)}</div>
            <div class="product-actions">
                <button class="btn btn-primary" data-sku="${product.sku}">${translate('products.details')}</button>
                <button class="btn btn-outline add-to-cart-btn" data-sku="${product.sku}" data-product-id="${product.id}" title="${translate('products.addToCart') || 'Thêm vào giỏ'}">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                    </svg>
                </button>
            </div>
        </div>
    </article>
  `;
}

function buildProductCard(product) {
  return mainProductCardTemplate(product);
}

function renderProductList(container, products, templateFn = modalProductCardTemplate) {
  if (!container) return;
  container.innerHTML = (products || []).map((product) => templateFn(product)).join('');
  container
    .querySelectorAll('button[data-sku]:not(.add-to-cart-btn)')
    .forEach((button) =>
      button.addEventListener('click', (event) => {
        event.stopPropagation();
        openProductModal(button.dataset.sku);
      })
    );
  container
    .querySelectorAll('button.add-to-cart-btn')
    .forEach((button) => button.addEventListener('click', (e) => {
      e.stopPropagation();
      handleAddToCart(button.dataset.sku, button.dataset.productId);
    }));
}

function renderProducts(products) {
  if (!dom.productGroups) return;
  if (!products || products.length === 0) {
    dom.productGroups.innerHTML = `<p class="empty-state">${translate('products.noData')}</p>`;
    return;
  }

  const groups = groupByCategory(products);
  ensureCategoryPagination(groups);
  const categories = orderCategories(Object.keys(groups));
  const fragments = categories.map((category) => {
    const label = getCategoryLabel(category);
    const totalPages = Math.max(1, Math.ceil(groups[category].length / PRODUCTS_PER_PAGE));
    const currentPage = state.categoryPages[category] || 1;
    const start = (currentPage - 1) * PRODUCTS_PER_PAGE;
    const pageItems = groups[category].slice(start, start + PRODUCTS_PER_PAGE).map(buildProductCard).join('');
    const paginationControls =
      totalPages > 1
        ? `
          <div class="pagination" data-category="${category}">
              <button class="btn btn-outline" data-page-action="prev" data-category="${category}" ${currentPage === 1 ? 'disabled' : ''}>
                  ${translate('pagination.prev')}
              </button>
              <span class="pagination-status">${translate('pagination.status', { current: currentPage, total: totalPages })}</span>
              <button class="btn btn-outline" data-page-action="next" data-category="${category}" ${currentPage === totalPages ? 'disabled' : ''}>
                  ${translate('pagination.next')}
              </button>
          </div>
        `
        : '';

    return `
      <div class="product-group">
          <h3>${label} <span class="tag">${translate('products.countLabel', { count: groups[category].length })}</span></h3>
          <div class="product-grid">${pageItems}</div>
          ${paginationControls}
          <div class="group-actions">
              <button class="btn btn-outline" data-category="${category}" data-action="view-all">
                  ${translate('products.viewAll') || 'Xem tất cả'}
              </button>
          </div>
      </div>
    `;
  });

  dom.productGroups.innerHTML = fragments.join('');
  dom.productGroups
    .querySelectorAll('button[data-sku]:not(.add-to-cart-btn)')
    .forEach((button) => button.addEventListener('click', () => openProductModal(button.dataset.sku)));
  dom.productGroups
    .querySelectorAll('button.add-to-cart-btn')
    .forEach((button) => button.addEventListener('click', (e) => {
      e.stopPropagation();
      handleAddToCart(button.dataset.sku, button.dataset.productId);
    }));
  dom.productGroups
    .querySelectorAll('button[data-action="view-all"]')
    .forEach((button) => button.addEventListener('click', () => openCategoryModal(button.dataset.category)));
  dom.productGroups
    .querySelectorAll('button[data-page-action]')
    .forEach((button) =>
      button.addEventListener('click', () => {
        const direction = button.dataset.pageAction === 'next' ? 1 : -1;
        changeCategoryPage(button.dataset.category, direction);
      })
    );
}

async function handleAddToCart(sku, productId) {
  try {
    const response = await fetch('/api/cart/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ sku, product_id: productId, quantity: 1 })
    });
    
    const data = await response.json();
    
    if (data.success) {
      // Hiển thị thông báo thành công
      showNotification('Đã thêm sản phẩm vào giỏ hàng', 'success');
      // Cập nhật số lượng giỏ hàng
      updateCartCount();
    } else {
      if (data.message && data.message.includes('đăng nhập')) {
        if (confirm('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng. Bạn có muốn chuyển đến trang đăng nhập?')) {
          window.location.href = '/login';
        }
      } else {
        showNotification(data.message || 'Không thể thêm sản phẩm vào giỏ hàng', 'error');
      }
    }
  } catch (error) {
    console.error('Error adding to cart:', error);
    showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
  }
}

function showNotification(message, type = 'success') {
  // Tạo thông báo tạm thời
  const notification = document.createElement('div');
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    background: ${type === 'success' ? '#10b981' : '#ef4444'};
    color: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 100001;
    animation: slideIn 0.3s ease;
  `;
  notification.textContent = message;
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

async function updateCartCount() {
  try {
    const response = await fetch('/api/cart/count');
    const data = await response.json();
    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
      cartCountEl.textContent = data.count || 0;
      cartCountEl.style.display = data.count > 0 ? 'flex' : 'none';
    }
  } catch (error) {
    console.error('Error updating cart count:', error);
  }
}

function groupByCategory(products) {
  return products.reduce((groups, product) => {
    const category = product.category || 'others';
    if (!groups[category]) {
      groups[category] = [];
    }
    groups[category].push(product);
    return groups;
  }, {});
}

function orderCategories(categories) {
  const priority = ['pedestal', 'wall', 'ceiling', 'exhaust', 'accessories', 'others'];
  const indexOf = (value) => {
    const idx = priority.indexOf(value);
    return idx === -1 ? priority.length : idx;
  };
  return [...categories].sort((a, b) => indexOf(a) - indexOf(b));
}

function ensureCategoryPagination(groups) {
  const categories = Object.keys(groups);
  categories.forEach((category) => {
    const totalPages = Math.max(1, Math.ceil(groups[category].length / PRODUCTS_PER_PAGE));
    const currentPage = state.categoryPages[category] || 1;
    state.categoryPages[category] = Math.min(Math.max(currentPage, 1), totalPages);
  });
  Object.keys(state.categoryPages).forEach((category) => {
    if (!groups[category]) {
      delete state.categoryPages[category];
    }
  });
}

function changeCategoryPage(category, delta) {
  const groups = groupByCategory(state.products);
  if (!groups[category]) return;
  const totalPages = Math.max(1, Math.ceil(groups[category].length / PRODUCTS_PER_PAGE));
  const currentPage = state.categoryPages[category] || 1;
  const nextPage = Math.min(Math.max(currentPage + delta, 1), totalPages);
  if (nextPage === currentPage) return;
  state.categoryPages[category] = nextPage;
  renderProducts(state.products);
}

function openProductModal(sku) {
  const product = state.products.find((item) => item.sku === sku);
  if (!product) return;
  const name = getLocalizedText(product, 'name') || product.name;
  const description = getLocalizedText(product, 'description') || product.description || '';
  const features = getLocalizedArray(product, 'features');
  const colors = getLocalizedArray(product, 'colors');
  const ratingStats = getReviewStatsForSku(product.sku, product.rating);
  const detailRatingDisplay = renderStarRating(ratingStats.average, ratingStats.count, product.sku);

  const modal = document.createElement('div');
  modal.className = 'modal';
  modal.innerHTML = `
    <div class="modal-content">
        <button class="modal-close">×</button>
        <div class="modal-gallery">
            ${product.images?.map((img) => `<img src="${img}" alt="${name}">`).join('') || ''}
        </div>
        <div>
            <h2>${name}</h2>
            <div class="product-meta">
                <span class="tag">${product.type}</span>
                <span class="tag">${product.brand}</span>
            </div>
            ${detailRatingDisplay}
            <p>${description}</p>
            <h4>${translate('products.modal.features')}</h4>
            <ul class="feature-list">
                ${features.map((feature) => `<li>${feature}</li>`).join('')}
            </ul>
            <h4>${translate('products.modal.colors')}</h4>
            <div class="product-meta">
                ${colors.map((color) => `<span class="tag">${color}</span>`).join('')}
            </div>
            <p class="product-price">${formatCurrency(product.price)}</p>
            <div class="product-actions" style="margin-top: 1rem;">
                <button class="btn btn-outline add-to-cart-btn" data-sku="${product.sku}" data-product-id="${product.id}">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                    </svg>
                    ${translate('products.addToCart') || 'Thêm vào giỏ'}
                </button>
            </div>
        </div>
        <div>
            <h3>${translate('chatbot.review.listTitle')}</h3>
            <div class="review-list" id="modalReviewList">${translate('chatbot.review.loading')}</div>
        </div>
        <div id="reviewFormContainer">
            <div id="reviewFormLoading" style="text-align: center; padding: 1rem; color: #61708a;">
                ${translate('chatbot.review.loading') || 'Đang kiểm tra...'}
            </div>
        </div>
    </div>
  `;

  modal.querySelector('.modal-close').addEventListener('click', () => modal.remove());
  modal.addEventListener('click', (event) => {
    if (event.target === modal) modal.remove();
  });

  document.body.appendChild(modal);
  loadReviewsForProduct(sku, modal.querySelector('#modalReviewList'));
  
  // Kiểm tra xem user đã mua sản phẩm chưa và hiển thị form đánh giá
  checkPurchaseAndShowReviewForm(sku, modal);
  
  // Bind add to cart button in modal
  const addToCartBtn = modal.querySelector('.add-to-cart-btn');
  if (addToCartBtn) {
    addToCartBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      handleAddToCart(addToCartBtn.dataset.sku, addToCartBtn.dataset.productId);
    });
  }
}

async function checkPurchaseAndShowReviewForm(sku, modal) {
  const formContainer = modal.querySelector('#reviewFormContainer');
  const loadingEl = modal.querySelector('#reviewFormLoading');
  
  try {
    const data = await httpGet(`/api/reviews/check-purchase?sku=${encodeURIComponent(sku)}`);
    
    if (data.can_review) {
      // Hiển thị form đánh giá
      formContainer.innerHTML = `
        <form class="review-form" id="reviewForm">
            <h4>${translate('chatbot.review.formTitle')}</h4>
            <input type="hidden" name="sku" value="${sku}">
            <label>${translate('chatbot.review.ratingLabel')}</label>
            <div class="rating-select" role="radiogroup" aria-label="${translate('chatbot.review.ratingLabel')}">
                ${[5, 4, 3, 2, 1]
                  .map(
                    (value) => `
                        <input type="radio" name="rating" id="modal-rating-${value}" value="${value}" ${value === 5 ? 'checked' : ''}>
                        <label for="modal-rating-${value}" aria-label="${value} ${translate('chatbot.review.ratingLabel')}">
                            ★
                        </label>
                    `
                  )
                  .join('')}
            </div>
            <label>${translate('chatbot.review.commentLabel')}</label>
            <textarea name="comment" rows="4" required placeholder="${translate('chatbot.review.placeholder')}"></textarea>
            <button class="btn btn-primary" type="submit">${translate('chatbot.review.submit')}</button>
            <div id="reviewMessage"></div>
        </form>
      `;
      bindReviewForm(modal.querySelector('#reviewForm'), modal.querySelector('#reviewMessage'), sku);
    } else {
      // Hiển thị thông báo cần mua hàng
      formContainer.innerHTML = `
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 1.5rem; text-align: center; color: #b91c1c;">
          <p style="margin: 0; font-weight: 600;">${data.message || 'Bạn cần mua sản phẩm này trước khi đánh giá'}</p>
        </div>
      `;
    }
  } catch (error) {
    console.error('Error checking purchase:', error);
    formContainer.innerHTML = `
      <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 1.5rem; text-align: center; color: #b91c1c;">
        <p style="margin: 0;">Có lỗi xảy ra khi kiểm tra quyền đánh giá</p>
      </div>
    `;
  }
}

function openCategoryModal(category) {
  const groups = groupByCategory(state.products);
  const products = groups[category] || [];
  if (products.length === 0) return;

  const modal = document.createElement('div');
  modal.className = 'modal';
  modal.innerHTML = `
    <div class="modal-content category-modal">
        <button class="modal-close">×</button>
        <h2>${getCategoryLabel(category)} <span class="tag">${products.length}</span></h2>
        <div class="product-list category-product-list"></div>
    </div>
  `;

  modal.querySelector('.modal-close').addEventListener('click', () => modal.remove());
  modal.addEventListener('click', (event) => {
    if (event.target === modal) modal.remove();
  });

  document.body.appendChild(modal);
  const listContainer = modal.querySelector('.category-product-list');
  renderProductList(listContainer, products, buildProductCard);
}

export { renderProducts, changeCategoryPage, openCategoryModal, openProductModal, formatCurrency };


