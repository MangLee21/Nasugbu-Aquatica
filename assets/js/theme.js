/**
 * Nasugbu Aquatica - Theme Manager (JavaScript)
 *
 * Provides:
 * - function currentTheme(): Returns current theme ('dark' or 'light')
 * - function setTheme(theme): Updates theme across DOM, localStorage, cookie, and UI
 * - function toggleTheme(): Convenient toggle between light and dark
 */

(function (window, document) {
  'use strict';

  /**
   * Get the current active theme ('dark' or 'light').
   * Checks DOM attribute first, then localStorage, then cookie, defaulting to 'light'.
   * @returns {string} 'dark' | 'light'
   */
  function currentTheme() {
    // 1. Check HTML data-theme attribute
    const htmlTheme = document.documentElement.getAttribute('data-theme');
    if (htmlTheme === 'dark' || htmlTheme === 'light') {
      return htmlTheme;
    }

    // 2. Check localStorage
    try {
      const stored = localStorage.getItem('nasugbu_theme');
      if (stored === 'dark' || stored === 'light') {
        return stored;
      }
    } catch (e) {}

    // 3. Check Cookie
    const match = document.cookie.match(/(?:^|;\s*)nasugbu_theme=([^;]+)/);
    if (match && (match[1] === 'dark' || match[1] === 'light')) {
      return match[1];
    }

    return 'light';
  }

  /**
   * Set and apply the active theme.
   * Updates data-theme and data-bs-theme on <html> and <body>,
   * stores preference in localStorage & cookies, and synchronizes all UI switches.
   *
   * @param {string} theme - 'dark' | 'light'
   * @returns {string} The applied theme
   */
  function setTheme(theme) {
    const validTheme = (String(theme).toLowerCase().trim() === 'dark') ? 'dark' : 'light';

    // Apply attribute to document element and body for CSS targeting
    document.documentElement.setAttribute('data-theme', validTheme);
    document.documentElement.setAttribute('data-bs-theme', validTheme);
    if (document.body) {
      document.body.setAttribute('data-theme', validTheme);
    }

    // Save to localStorage
    try {
      localStorage.setItem('nasugbu_theme', validTheme);
    } catch (e) {}

    // Save to cookie for PHP access on subsequent page loads
    document.cookie = 'nasugbu_theme=' + encodeURIComponent(validTheme) + '; path=/; max-age=' + (86400 * 30) + '; SameSite=Lax';

    // Synchronize all toggle elements in the UI
    updateThemeUI(validTheme);

    // Asynchronously notify server endpoint (non-blocking)
    try {
      let endpoint = 'customer/process/set_theme.php';
      const path = window.location.pathname;
      const marker = '/NasugbuAquatica1';
      const idx = path.indexOf(marker);
      if (idx !== -1) {
        endpoint = marker + '/customer/process/set_theme.php';
      } else if (path.includes('/admin/products/') || path.includes('/admin/categories/') || path.includes('/admin/orders/') || path.includes('/admin/customers/') || path.includes('/admin/monitoring/') || path.includes('/admin/reports/') || path.includes('/admin/settings/')) {
        endpoint = '../../customer/process/set_theme.php';
      } else if (path.includes('/admin/') || path.includes('/authentication/')) {
        endpoint = '../customer/process/set_theme.php';
      } else if (path.includes('/customer/')) {
        endpoint = 'process/set_theme.php';
      }

      if (typeof fetch === 'function') {
        fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: 'theme=' + encodeURIComponent(validTheme) + '&ajax=1'
        }).catch(function () {});
      }
    } catch (e) {}

    // Emit custom event
    try {
      window.dispatchEvent(new CustomEvent('aquatica:themechange', {
        detail: { theme: validTheme }
      }));
    } catch (e) {}

    return validTheme;
  }

  /**
   * Toggle between 'light' and 'dark' theme.
   * @returns {string} The new theme
   */
  function toggleTheme() {
    const next = (currentTheme() === 'dark') ? 'light' : 'dark';
    return setTheme(next);
  }

  /**
   * Synchronize visual state of theme buttons, icons, and switches across the page.
   * @param {string} theme
   */
  function updateThemeUI(theme) {
    const isDark = (theme === 'dark');

    // Update segmented theme-mode-toggle controls
    const toggleGroups = document.querySelectorAll('.theme-mode-toggle');
    toggleGroups.forEach(function (group) {
      group.setAttribute('data-theme', theme);
      const lightBtn = group.querySelector('.theme-mode-light');
      const darkBtn = group.querySelector('.theme-mode-dark');

      if (lightBtn) {
        lightBtn.classList.toggle('is-active', !isDark);
        lightBtn.setAttribute('aria-pressed', !isDark ? 'true' : 'false');
      }
      if (darkBtn) {
        darkBtn.classList.toggle('is-active', isDark);
        darkBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      }
    });

    // Update toggle buttons with dynamic sun/moon icon
    const buttons = document.querySelectorAll('.theme-toggle-btn, .theme-floating-btn, [data-action="toggle-theme"]');
    buttons.forEach(function (btn) {
      btn.setAttribute('aria-label', isDark ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode');
      btn.setAttribute('title', isDark ? 'Dark Mode active — Click to switch to Light Mode' : 'Light Mode active — Click to switch to Dark Mode');

      // Update state classes
      btn.classList.toggle('is-dark', isDark);
      btn.classList.toggle('is-light', !isDark);

      // Dynamic switch animation and icon class update
      const icon = btn.querySelector('.theme-toggle-icon, .theme-icon-circle i, i');
      if (icon) {
        // Trigger CSS keyframe spin/scale animation
        icon.classList.remove('theme-icon-spin');
        void icon.offsetWidth; // Force DOM reflow to re-trigger animation
        icon.classList.add('theme-icon-spin');

        if (isDark) {
          icon.className = 'theme-toggle-icon bi bi-moon-stars-fill theme-icon-dark theme-icon-spin';
        } else {
          icon.className = 'theme-toggle-icon bi bi-sun-fill theme-icon-light theme-icon-spin';
        }
      }

      // Update text label if present
      const label = btn.querySelector('.theme-label-text, .theme-switch-label');
      if (label) {
        label.textContent = isDark ? 'Dark Mode' : 'Light Mode';
      }
    });

    // Update checkbox switches if present
    document.querySelectorAll('.theme-switch-checkbox').forEach(function (chk) {
      chk.checked = isDark;
    });

    // Update slider position for floating pill
    const switcher = document.getElementById('aquaticaThemeSwitcher');
    if (switcher) {
      switcher.classList.toggle('is-dark', isDark);
    }
  }

  // Expose global functions as requested
  window.currentTheme = currentTheme;
  window.setTheme = setTheme;
  window.toggleTheme = toggleTheme;

  // Immediate execution before full load to prevent flash
  (function init() {
    const active = currentTheme();
    document.documentElement.setAttribute('data-theme', active);
    document.documentElement.setAttribute('data-bs-theme', active);

    // Global delegated click listener for theme toggle buttons
    document.addEventListener('click', function (e) {
      const toggle = e.target.closest('.theme-mode-toggle');
      if (toggle) {
        const lightBtn = e.target.closest('.theme-mode-light');
        const darkBtn = e.target.closest('.theme-mode-dark');

        if (lightBtn) {
          e.preventDefault();
          setTheme('light');
        } else if (darkBtn) {
          e.preventDefault();
          setTheme('dark');
        } else {
          e.preventDefault();
          toggleTheme();
        }
        return;
      }

      const toggleBtn = e.target.closest('.theme-toggle-btn, .theme-floating-btn, [data-action="toggle-theme"]');
      if (toggleBtn && !toggleBtn.getAttribute('onclick')) {
        e.preventDefault();
        toggleTheme();
      }
    });

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function () {
        updateThemeUI(active);
      });
    } else {
      updateThemeUI(active);
    }
  })();
})(window, document);
