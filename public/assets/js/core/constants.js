const API_BASE = '';
const PRODUCTS_PER_PAGE = 4;
const GALLERY_PER_PAGE = 4;
const currentYear = new Date().getFullYear();

const categoryLabels = {
  vi: {
    ceiling: 'Quạt trần',
    pedestal: 'Quạt đứng',
    wall: 'Quạt treo tường',
    exhaust: 'Quạt hút',
    accessories: 'Phụ kiện',
    others: 'Khác'
  },
  en: {
    ceiling: 'Ceiling fans',
    pedestal: 'Pedestal fans',
    wall: 'Wall fans',
    exhaust: 'Exhaust fans',
    accessories: 'Accessories',
    others: 'Others'
  }
};

export { API_BASE, PRODUCTS_PER_PAGE, GALLERY_PER_PAGE, categoryLabels, currentYear };


