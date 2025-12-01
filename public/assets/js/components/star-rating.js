import { translate } from '../core/i18n.js';

function renderStarRating(value, count = 0, sku) {
  const rating = Math.max(0, Math.min(5, Number(value) || 0));
  const showStars = count > 0 || rating > 0;
  const stars = [];
  if (showStars) {
    for (let i = 1; i <= 5; i += 1) {
      if (rating >= i) {
        stars.push('<span class="star star--filled">★</span>');
      } else if (rating >= i - 0.5) {
        stars.push('<span class="star star--half">★</span>');
      } else {
        stars.push('<span class="star">★</span>');
      }
    }
  }

  const dataAttr = sku ? ` data-product-rating="${sku}"` : '';
  const valueText = showStars ? rating.toFixed(1) : translate('reviews.none');
  const countText = count ? ` (${count})` : showStars ? '' : '';
  const starsHtml = showStars ? `<div class="stars">${stars.join('')}</div>` : '';
  return `
    <div class="star-rating"${dataAttr} aria-label="${valueText}${count ? ` / ${count}` : ''}">
        ${starsHtml}
        <span class="star-rating-value">${valueText}${countText}</span>
    </div>
  `;
}

export { renderStarRating };


