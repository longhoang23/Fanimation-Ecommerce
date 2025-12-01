const initialData = window.__INITIAL_DATA__ || {};

function normalizeInitialReviewStats(initialStats = {}) {
  if (!initialStats || typeof initialStats !== 'object') {
    return {};
  }

  return Object.entries(initialStats).reduce((acc, [sku, entry]) => {
    if (!entry || typeof entry !== 'object') {
      return acc;
    }
    const count = Number(entry.count ?? entry.review_count ?? 0) || 0;
    const hasTotal = typeof entry.total === 'number' && Number.isFinite(entry.total);
    const average = Number(entry.average ?? entry.avg ?? 0);
    const total = hasTotal ? entry.total : average * count;
    acc[sku] = {
      total: Number.isFinite(total) ? total : 0,
      count
    };
    return acc;
  }, {});
}

const state = {
  products: initialData.products || [],
  offers: initialData.offers || [],
  gallery: initialData.gallery || [],
  reviews: initialData.reviews || [],
  filters: {},
  tickerLocation: '',
  categoryPages: {},
  galleryPage: 1,
  reviewStats: normalizeInitialReviewStats(initialData.review_stats)
};

export { state, normalizeInitialReviewStats };


