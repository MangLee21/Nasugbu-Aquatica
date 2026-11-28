/**
 * Nasugbu Aquatica - Orders Module (orders.js)
 * Handles admin order management, status filtering, details modal, and customer checkout.
 */
(function () {
  'use strict';

  const AquaticaOrders = {
    init: function () {
      this.initOrderSearch();
      this.initCheckoutFulfillment();
    },

    /**
     * Populate and open Order Details modal (Admin)
     */
    openOrderModal: function (ord) {
      if (!ord) return;

      const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.value = val;
      };
      const setText = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
      };

      setVal('modalOrderId', ord.id || '');
      setText('modalOrderCode', ord.order_code || '');
      setText('modalCustName', ord.customer_name || 'N/A');
      setText('modalCustPhone', ord.customer_phone || 'N/A');
      setText('modalCustAddr', ord.delivery_address || 'Pickup at Store');

      const totalNum = parseFloat(ord.total || 0);
      setText('modalTotal', '₱' + totalNum.toLocaleString('en-PH', { minimumFractionDigits: 2 }));

      setVal('modalPayStatus', ord.payment_status || 'Unpaid');
      setVal('modalOrderStatus', ord.order_status || 'Pending');

      if (typeof window.openModal === 'function') {
        window.openModal('orderModal');
      }
    },

    /**
     * Filter orders table by status tab (Admin)
     */
    filterOrderTable: function (status, btn) {
      document.querySelectorAll('.order-tab-btn').forEach((b) => b.classList.remove('active'));
      if (btn) btn.classList.add('active');

      let visible = 0;
      document.querySelectorAll('#ordersTable tbody .order-row').forEach((row) => {
        const rowStatus = row.getAttribute('data-status') || '';
        const match = status === 'all' || rowStatus === status;
        row.style.display = match ? '' : 'none';
        if (match) visible++;
      });

      let noRow = document.getElementById('noOrdersRow');
      if (visible === 0) {
        if (!noRow) {
          noRow = document.createElement('tr');
          noRow.id = 'noOrdersRow';
          noRow.innerHTML = '<td colspan="9" style="text-align:center;padding:26px;color:#94a3b8;">No orders found in this status category.</td>';
          const tbody = document.querySelector('#ordersTable tbody');
          if (tbody) tbody.appendChild(noRow);
        } else {
          noRow.style.display = '';
        }
      } else if (noRow) {
        noRow.style.display = 'none';
      }
    },

    /**
     * Live search in admin orders table by Code, Name, or Phone
     */
    initOrderSearch: function () {
      const search = document.getElementById('orderSearch') || document.querySelector('.order-search-input');
      if (!search) return;

      search.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        document.querySelectorAll('#ordersTable tbody .order-row').forEach((row) => {
          const text = (row.textContent || '').toLowerCase();
          row.style.display = text.includes(query) ? '' : 'none';
        });
      });
    },

    /**
     * Customer Checkout: toggle delivery address and shipping fee
     */
    initCheckoutFulfillment: function () {
      const fulfillmentRadios = document.querySelectorAll('input[name="fulfillment_type"]');
      const addressBox = document.getElementById('deliveryAddressBox');
      const addressInput = document.getElementById('delivery_address');
      const shippingFeeEl = document.getElementById('checkoutShippingFee');
      const grandTotalEl = document.getElementById('checkoutGrandTotal');

      if (!fulfillmentRadios.length) return;

      const subtotal = parseFloat(document.getElementById('checkoutSubtotal')?.dataset.amount || 0);

      fulfillmentRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
          const isDelivery = radio.value === 'Delivery';
          if (addressBox) addressBox.style.display = isDelivery ? 'block' : 'none';
          if (addressInput) addressInput.required = isDelivery;

          const fee = isDelivery ? 50 : 0;
          if (shippingFeeEl) shippingFeeEl.textContent = '₱' + fee.toFixed(2);
          if (grandTotalEl) grandTotalEl.textContent = '₱' + (subtotal + fee).toFixed(2);
        });
      });
    }
  };

  // Expose global helpers
  window.openOrderModal = function (ord) {
    AquaticaOrders.openOrderModal(ord);
  };

  window.filterOrderTable = function (status, btn) {
    AquaticaOrders.filterOrderTable(status, btn);
  };

  window.AquaticaOrders = AquaticaOrders;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaOrders.init());
  } else {
    AquaticaOrders.init();
  }
})();

