import { categoryLabels } from './constants.js';
import { translations } from '../i18n/dictionary.js';
import { contentOverrides } from '../i18n/content-overrides.js';
import { state } from './state.js';

let currentLanguage = localStorage.getItem('lang') || 'vi';

function getCurrentLanguage() {
  return currentLanguage;
}

function setCurrentLanguage(lang) {
  if (!translations[lang]) {
    lang = 'vi';
  }
  currentLanguage = lang;
  localStorage.setItem('lang', lang);
  return currentLanguage;
}

function translate(key, params = {}) {
  const dict = translations[currentLanguage] || translations.vi;
  let text = dict[key];
  if (text === undefined) {
    text = translations.vi[key] ?? '';
  }
  if (typeof text !== 'string') return text;
  return text.replace(/\{(\w+)\}/g, (_, token) => (params[token] !== undefined ? params[token] : `{${token}}`));
}

function applyTranslations() {
  document.querySelectorAll('[data-i18n-key]').forEach((el) => {
    if (el.id === 'bottomTicker' && state.tickerLocation) {
      return;
    }
    const key = el.dataset.i18nKey;
    const count = el.dataset.i18nCount;
    const text = translate(key, { count });
    if (text) {
      el.textContent = text;
    }
  });

  document.querySelectorAll('[data-i18n-placeholder-key]').forEach((el) => {
    const text = translate(el.dataset.i18nPlaceholderKey);
    if (text) {
      el.placeholder = text;
    }
  });
}

function getCategoryLabel(category) {
  const labels = categoryLabels[currentLanguage] || categoryLabels.vi;
  return labels[category] || labels.others || category;
}

function resolveOverride(entity, field) {
  if (!entity) return undefined;
  if (entity.sku) {
    return contentOverrides.products?.[entity.sku]?.[currentLanguage]?.[field];
  }
  if (entity.code) {
    return contentOverrides.offers?.[entity.code]?.[currentLanguage]?.[field];
  }
  return undefined;
}

function getLocalizedText(entity, field) {
  if (!entity || !field) return '';
  const override = resolveOverride(entity, field);
  if (override !== undefined && override !== null) {
    return override;
  }
  const localized = entity.translations?.[currentLanguage]?.[field];
  if (localized !== undefined && localized !== null) {
    return localized;
  }
  return entity[field];
}

function getLocalizedArray(entity, field) {
  if (!entity || !field) return [];
  const override = resolveOverride(entity, field);
  if (Array.isArray(override)) {
    return override;
  }
  const localized = entity.translations?.[currentLanguage]?.[field];
  if (Array.isArray(localized)) {
    return localized;
  }
  const fallback = entity[field];
  return Array.isArray(fallback) ? fallback : [];
}

export {
  getCurrentLanguage,
  setCurrentLanguage,
  translate,
  applyTranslations,
  getCategoryLabel,
  getLocalizedText,
  getLocalizedArray
};


