/* global wp */
/**
 * Live-preview bindings for Customizer settings that use the
 * postMessage transport (see src/ThemeSettings/Customizer.php).
 */
(() => {
  // Site title.
  wp.customize('blogname', (value) => {
    value.bind((to) => {
      document.querySelectorAll('.site-title a').forEach((el) => {
        el.textContent = to;
      });
    });
  });

  // Site tagline.
  wp.customize('blogdescription', (value) => {
    value.bind((to) => {
      document.querySelectorAll('.site-description').forEach((el) => {
        el.textContent = to;
      });
    });
  });

  // Header text color.
  wp.customize('header_textcolor', (value) => {
    value.bind((to) => {
      const els = document.querySelectorAll('.site-title a, .site-description');

      if (to === 'blank') {
        els.forEach((el) => {
          el.style.clip = 'rect(1px, 1px, 1px, 1px)';
          el.style.position = 'absolute';
        });
      } else {
        els.forEach((el) => {
          el.style.clip = 'auto';
          el.style.position = 'relative';
          el.style.color = to;
        });
      }
    });
  });
})();
