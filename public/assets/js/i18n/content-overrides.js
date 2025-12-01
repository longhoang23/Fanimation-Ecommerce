import { productTranslations } from '../product-translations.js';

const contentOverrides = {
  products: productTranslations,
  offers: {
    OF001: {
      en: {
        title: 'Ceiling fan + LED combo',
        description: 'Save 20% when buying a ceiling fan with a lighting kit.',
        tags: ['Combo', 'Saving'],
        conditions: 'Applies to online purchases and showrooms.'
      }
    },
    OF002: {
      en: {
        title: 'Free home installation',
        description: 'Complimentary installation for orders of two fans or more.',
        tags: ['Service', 'VIP'],
        conditions: 'Available in Hanoi, Ho Chi Minh City, and Da Nang.'
      }
    },
    OF003: {
      en: {
        title: 'Trade-in upgrade bonus',
        description: 'Turn in an old fan and get an extra 10% off AeroBreeze upgrades.',
        tags: ['Eco', 'Sustainable'],
        conditions: 'Old fan must still operate normally.'
      }
    }
  }
};

export { contentOverrides };


