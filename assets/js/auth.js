/**
 * Nasugbu Aquatica - Authentication Module (auth.js)
 * Handles authentication, form validation, and demo auto-fill.
 */
(function () {
  'use strict';

  const AquaticaAuth = {
    init: function () {
      this.initDemoAccounts();
      this.initFormValidation();
      this.initPhoneFormatting();
    },

    /**
     * Auto-fill credentials when clicking demo account boxes
     */
    initDemoAccounts: function () {
      const demoContainer = document.querySelector('.demo-accounts');
      const emailInput = document.getElementById('email');
      const passwordInput = document.getElementById('password');
      if (!demoContainer || !emailInput || !passwordInput) return;

      demoContainer.style.cursor = 'pointer';
      demoContainer.title = 'Click demo account to auto-fill';

      demoContainer.querySelectorAll('p').forEach((p) => {
        p.style.cursor = 'pointer';
        p.style.padding = '4px 8px';
        p.style.borderRadius = '6px';
        p.style.transition = 'background 0.2s, transform 0.15s';

        p.addEventListener('mouseenter', () => {
          p.style.background = 'rgba(14, 165, 168, 0.12)';
        });
        p.addEventListener('mouseleave', () => {
          p.style.background = 'transparent';
        });

        p.addEventListener('click', () => {
          const boldElements = p.querySelectorAll('b');
          if (boldElements.length >= 2) {
            emailInput.value = boldElements[0].innerText.trim();
            passwordInput.value = boldElements[1].innerText.trim();
            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
            passwordInput.dispatchEvent(new Event('input', { bubbles: true }));

            emailInput.style.backgroundColor = '#e0f7fa';
            passwordInput.style.backgroundColor = '#e0f7fa';
            setTimeout(() => {
              emailInput.style.backgroundColor = '';
              passwordInput.style.backgroundColor = '';
            }, 500);
          }
        });
      });
    },

    /**
     * Form validation on Login and Register forms
     */
    initFormValidation: function () {
      document.querySelectorAll('.auth-box form').forEach((form) => {
        form.addEventListener('submit', (e) => {
          const emailInput = form.querySelector('input[type="email"]');
          const passInput = form.querySelector('input[name="password"]');
          const phoneInput = form.querySelector('input[name="contact_number"]');
          const nameInput = form.querySelector('input[name="full_name"]');
          const submitBtn = form.querySelector('button[type="submit"]');

          let error = '';
          if (nameInput && nameInput.value.trim().length < 3) {
            error = 'Please enter a valid full name (at least 3 characters).';
          } else if (emailInput && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            error = 'Please enter a valid email address.';
          } else if (phoneInput && !/^(09|\+639)\d{9}$/.test(phoneInput.value.replace(/[\s-]/g, ''))) {
            error = 'Contact number must be an 11-digit Philippine number starting with 09.';
          } else if (passInput && passInput.value.length < 6) {
            error = 'Password must be at least 6 characters.';
          }

          if (error) {
            e.preventDefault();
            this.showError(form, error);
            return false;
          }

          if (submitBtn) {
            submitBtn.style.pointerEvents = 'none';
            submitBtn.innerText = 'Processing...';
            setTimeout(() => {
              if (submitBtn) submitBtn.disabled = true;
            }, 50);
            setTimeout(() => {
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.style.pointerEvents = '';
              }
            }, 6000);
          }
        });
      });
    },

    /**
     * Auto-format Philippine contact number to digits only
     */
    initPhoneFormatting: function () {
      const contact = document.getElementById('contact_number');
      if (contact) {
        contact.addEventListener('input', (e) => {
          let val = e.target.value.replace(/\D/g, '');
          if (val.length > 11) val = val.substring(0, 11);
          e.target.value = val;
        });
      }
    },

    showError: function (form, msg) {
      let box = form.querySelector('.auth-inline-alert');
      if (!box) {
        box = document.createElement('div');
        box.className = 'alert alert-error auth-inline-alert';
        form.insertBefore(box, form.firstChild);
      }
      box.textContent = msg;
    }
  };

  window.AquaticaAuth = AquaticaAuth;
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaAuth.init());
  } else {
    AquaticaAuth.init();
  }
})();

