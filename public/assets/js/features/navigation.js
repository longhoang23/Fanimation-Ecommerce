import { dom } from '../core/dom.js';

// For MPA, active nav is handled server-side in header.php
// This file only handles mobile menu toggle

function bindNavHighlight() {
  // No longer needed for MPA - active state is set server-side
  // Keep function for backward compatibility but do nothing
}

function bindMenuToggle() {
  dom.menuToggle?.addEventListener('click', () => {
    dom.primaryNav?.classList.toggle('open');
  });
  
  // Close menu when clicking nav links
  dom.navLinks?.forEach((link) => {
    link.addEventListener('click', () => {
      dom.primaryNav?.classList.remove('open');
    });
  });
}

function setActiveNav(targetHash) {
  // No longer needed for MPA - kept for backward compatibility
}

export { bindNavHighlight, bindMenuToggle, setActiveNav };
