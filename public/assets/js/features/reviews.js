import { dom } from '../core/dom.js';
import { state } from '../core/state.js';
import { translate, getCurrentLanguage } from '../core/i18n.js';
import { updateReviewStats, updateReviewStatsForSku } from './review-stats.js';
import { httpGet, httpPostJson } from '../core/http.js';

function setReviewCountText(count) {
  if (!dom.reviewCount) return;
  dom.reviewCount.dataset.i18nCount = count;
  dom.reviewCount.textContent = translate('reviews.count', { count });
}

function renderReviews(reviews) {
  if (!dom.reviewList) return;
  const list = reviews || [];
  if (list.length === 0) {
    dom.reviewList.innerHTML = `<p>${translate('reviews.none')}</p>`;
    if (dom.averageRating) {
      dom.averageRating.textContent = '0.0 ★';
    }
    setReviewCountText(0);
    updateReviewStats([]);
    return;
  }

  const average = list.reduce((sum, review) => sum + Number(review.rating || review.rating_value || 0), 0) / list.length;
  if (dom.averageRating) {
    dom.averageRating.textContent = `${average.toFixed(1)} ★`;
  }
  setReviewCountText(list.length);

  dom.reviewList.innerHTML = list
    .map((review) => `
      <article class="review-card">
          <div class="product-meta">
              <span class="tag">${review.rating} ★</span>
              <span class="tag">${review.product_name || review.product_sku || ''}</span>
          </div>
          <p class="quote">“${review.comment}”</p>
          <p><strong>${review.customer_name || review.name}</strong></p>
      </article>
    `)
    .join('');

  updateReviewStats(list);
}

async function loadReviewsForProduct(sku, container) {
  if (!container) return;
  try {
    const data = await httpGet(`/api/reviews?sku=${encodeURIComponent(sku)}`);
    if (!Array.isArray(data.data) || data.data.length === 0) {
      container.innerHTML = `<p>${translate('chatbot.review.none')}</p>`;
      updateReviewStatsForSku(sku, []);
      return;
    }

    container.innerHTML = data.data
      .map((review) => `
        <article class="review-card">
            <div class="product-meta">
                <span class="tag">${review.rating} ★</span>
                <span>${review.customer_name || review.name}</span>
            </div>
            <p class="quote">“${review.comment}”</p>
            <small>${new Date(review.created_at || Date.now()).toLocaleString(getCurrentLanguage() === 'en' ? 'en-US' : 'vi-VN')}</small>
        </article>
      `)
      .join('');
    updateReviewStatsForSku(sku, data.data);
  } catch (error) {
    console.error(error);
    container.innerHTML = `<p>${translate('chatbot.review.error')}</p>`;
  }
}

function bindReviewForm(form, messageContainer, sku) {
  if (!form) return;
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const formData = new FormData(form);
    let selectedRating = formData.get('rating');
    if (!selectedRating) {
      const firstChecked = form.querySelector('.rating-select input[name="rating"]:checked');
      selectedRating = firstChecked ? firstChecked.value : '5';
    }
    const entries = Object.fromEntries(formData.entries());
    entries.rating = selectedRating;

    try {
      await httpPostJson(`/api/reviews`, entries);
      {
        if (messageContainer) {
          messageContainer.innerHTML = `<div class="alert alert-success">${translate('chatbot.review.success')}</div>`;
        }
        form.reset();
        const defaultRatingInput = form.querySelector('.rating-select input[value="5"]');
        if (defaultRatingInput) {
          defaultRatingInput.checked = true;
        }
        loadReviewsForProduct(sku, form.parentElement.querySelector('#modalReviewList'));
      }
    } catch (error) {
      console.error(error);
      if (messageContainer) {
        messageContainer.innerHTML = `<div class="alert alert-error">${translate('chatbot.review.failure')}</div>`;
      }
    }
  });
}

export { renderReviews, loadReviewsForProduct, bindReviewForm };


