import { state } from '../core/state.js';
import { renderStarRating } from '../components/star-rating.js';

function getReviewSku(review) {
  if (!review) return null;
  if (review.product_sku) return review.product_sku;
  if (review.productSku) return review.productSku;
  if (review.sku) return review.sku;
  if (typeof review.product === 'string') return review.product;
  if (review.product && typeof review.product === 'object' && review.product.sku) {
    return review.product.sku;
  }
  return null;
}

function getReviewRatingValue(review) {
  const value = review.rating ?? review.rating_value ?? review.score ?? review.stars;
  return Number(value);
}

function computeReviewStatsMap(reviews = []) {
  return reviews.reduce((acc, review) => {
    const sku = getReviewSku(review);
    const rating = getReviewRatingValue(review);
    if (!sku || Number.isNaN(rating)) {
      return acc;
    }
    if (!acc[sku]) {
      acc[sku] = { total: 0, count: 0 };
    }
    acc[sku].total += rating;
    acc[sku].count += 1;
    return acc;
  }, {});
}

function updateReviewStats(reviews = []) {
  state.reviewStats = computeReviewStatsMap(reviews);
}

function getReviewStatsForSku(sku, fallbackRating = 0) {
  const stats = state.reviewStats?.[sku];
  if (stats && stats.count > 0) {
    return { average: stats.total / stats.count, count: stats.count };
  }
  const fallback = Number(fallbackRating) || 0;
  if (fallback > 0) {
    return { average: fallback, count: 0 };
  }
  return { average: 0, count: 0 };
}

function updateReviewStatsForSku(sku, reviews = []) {
  if (!sku) return;
  if (!state.reviewStats) {
    state.reviewStats = {};
  }
  const map = computeReviewStatsMap(reviews);
  if (map[sku]) {
    state.reviewStats[sku] = map[sku];
  } else {
    delete state.reviewStats[sku];
  }
  updateProductRatingElements(sku);
}

function updateProductRatingElements(sku) {
  if (!sku) return;
  const product = state.products.find((item) => item.sku === sku);
  const fallback = product ? product.rating : 0;
  const { average, count } = getReviewStatsForSku(sku, fallback);
  const replacement = renderStarRating(average, count, sku);
  document.querySelectorAll(`[data-product-rating="${sku}"]`).forEach((node) => {
    node.outerHTML = replacement;
  });
}

export {
  getReviewSku,
  getReviewRatingValue,
  computeReviewStatsMap,
  updateReviewStats,
  getReviewStatsForSku,
  updateReviewStatsForSku,
  updateProductRatingElements
};


