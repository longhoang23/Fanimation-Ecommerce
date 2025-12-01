const dom = {
  navLinks: Array.from(document.querySelectorAll('.primary-nav .nav-link')),
  menuToggle: document.querySelector('.menu-toggle'),
  primaryNav: document.getElementById('primaryNav'),
  filterForm: document.getElementById('filterForm'),
  resetFilters: document.getElementById('resetFilters'),
  productGroups: document.getElementById('productGroups'),
  offerList: document.getElementById('offerList'),
  galleryGrid: document.getElementById('galleryGrid'),
  reviewList: document.getElementById('reviewList'),
  averageRating: document.getElementById('averageRating'),
  reviewCount: document.getElementById('reviewCount'),
  visitorCounter: document.getElementById('visitor-counter'),
  bottomTicker: document.getElementById('bottomTicker'),
  chatForm: document.getElementById('chatForm'),
  chatWindow: document.getElementById('chatWindow'),
  langButtons: Array.from(document.querySelectorAll('.lang-btn')),
  viewAllGallery: document.getElementById('viewAllGallery'),
  galleryPrev: document.getElementById('galleryPrev'),
  galleryNext: document.getElementById('galleryNext'),
  galleryStatus: document.getElementById('galleryStatus')
};

export { dom };


