/**
 * Nasugbu Aquatica - Shopping Cart Module (cart.js)
 * Handles AJAX add-to-cart, real-time quantity adjustments, badge sync, and totals.
 */
(function () {
  'use strict';

  const AquaticaCart = {
    init: function () {
      this.initAjaxAddToCart();
      this.initCartPage();
      this.syncCartBadge();
    },

    /**
     * Intercept Add to Cart form submissions for smooth AJAX experience
     */
    initAjaxAddToCart: function () {
      document.addEventListener('submit', (e) => {
        const form = e.target.closest('form[action*="add_to_cart.php"]');
        if (!form) return;

        e.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"], .btn-cart');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Adding...';
        }

        const formData = new FormData(form);
        fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
          .then((res) => res.json().catch(() => ({ success: true, message: 'Item added to cart!' })))
          .then((data) => {
            if (data && data.redirect) {
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
              }
              const msg = data.message || 'Please log in to continue.';
              if (typeof window.showAquaticaToast === 'function') {
                window.showAquaticaToast(msg, 'error');
              } else if (typeof window.showToast === 'function') {
                window.showToast(msg, 'error');
              } else {
                this.showCartToast(msg);
              }
              setTimeout(() => { window.location.href = data.redirect; }, 1200);
              return;
            }

            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Added!';
              setTimeout(() => { submitBtn.innerHTML = originalText; }, 1800);
            }

            if (data.cart_count !== undefined) {
              this.updateBadge(data.cart_count);
            } else {
              this.incrementBadge();
            }

            const msg = data.message || 'Item added to your shopping cart!';
            if (typeof window.showToast === 'function') {
              window.showToast(msg, data.success !== false ? 'success' : 'error');
            } else {
              this.showCartToast(msg);
            }
          })
          .catch(() => {
            form.submit();
          });
      });
    },

    /**
     * Quantity adjustment and item removal on Cart page (cart.php)
     */
    initCartPage: function () {
      const table = document.querySelector('.cart-table-card table');
      if (!table) return;

      table.addEventListener('change', (e) => {
        const input = e.target.closest('.cart-qty-input');
        if (input) this.handleQuantityChange(input);
      });

      this.recalculateTotals();
    },

    handleQuantityChange: function (input) {
      const row = input.closest('tr');
      const qty = parseInt(input.value, 10);
      if (isNaN(qty) || qty < 1) {
        input.value = 1;
        return;
      }
      const price = parseFloat(row.dataset.price || 0);
      const totalCell = row.querySelector('.cart-item-total');
      if (totalCell && price > 0) {
        totalCell.textContent = '₱' + (price * qty).toFixed(2);
      }
      this.recalculateTotals();
    },

    recalculateTotals: function () {
      let subtotal = 0;
      document.querySelectorAll('.cart-table-card tbody tr').forEach((row) => {
        const price = parseFloat(row.dataset.price || 0);
        const qtyInput = row.querySelector('.cart-qty-input');
        const qty = qtyInput ? parseInt(qtyInput.value, 10) : 1;
        if (price > 0 && !isNaN(qty)) subtotal += price * qty;
      });

      const subtotalEl = document.getElementById('cart-subtotal');
      const totalEl = document.getElementById('cart-grand-total');
      if (subtotalEl) subtotalEl.textContent = '₱' + subtotal.toFixed(2);
      if (totalEl) totalEl.textContent = '₱' + subtotal.toFixed(2);
    },

    updateBadge: function (count) {
      document.querySelectorAll('#cart-count, .cart-badge').forEach((badge) => {
        badge.textContent = count;
        badge.style.transform = 'scale(1.25)';
        setTimeout(() => { badge.style.transform = 'scale(1)'; }, 200);
      });
      try { localStorage.setItem('aquatica_cart_count', count); } catch (e) {}
    },

    incrementBadge: function () {
      const badge = document.getElementById('cart-count');
      if (badge) {
        const cur = parseInt(badge.textContent, 10) || 0;
        this.updateBadge(cur + 1);
      }
    },

    syncCartBadge: function () {
      window.addEventListener('storage', (e) => {
        if (e.key === 'aquatica_cart_count' && e.newValue !== null) {
          this.updateBadge(e.newValue);
        }
      });
    },

    showCartToast: function (msg) {
      let c = document.querySelector('.aquatica-toast-container');
      if (!c) {
        c = document.createElement('div');
        c.className = 'aquatica-toast-container';
        document.body.appendChild(c);
      }
      const t = document.createElement('div');
      t.className = 'aquatica-toast';
      t.style.cssText = 'background:#15803d;color:#fff;padding:12px 20px;border-radius:8px;margin-bottom:10px;font-weight:500;';
      t.innerHTML = '<i class="bi bi-cart-check-fill me-2"></i>' + msg;
      c.appendChild(t);
      setTimeout(() => {
        t.style.opacity = '0';
        setTimeout(() => t.remove(), 400);
      }, 3000);
    }
  };

  window.AquaticaCart = AquaticaCart;
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaCart.init());
  } else {
    AquaticaCart.init();
  }
})();

