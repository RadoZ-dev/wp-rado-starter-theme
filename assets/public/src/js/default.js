// Import theme styles (Vite extracts this to dist/css/theme.min.css)
import '../scss/theme.scss';

// =============================================================================
// Theme JavaScript
// =============================================================================

(() => {
  window.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenu = document.querySelector('#primary-menu');

    if (menuToggle && primaryMenu) {
      menuToggle.addEventListener('click', () => {
        const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', String(!expanded));
        primaryMenu.classList.toggle('is-open');
      });
    }
  });
})();
