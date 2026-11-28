/**
 * Nasugbu Aquatica - Products Module (products.js)
 * Handles admin product filtering, modals, image preview, status toggle, and delete confirm.
 */
(function () {
  'use strict';

  const AquaticaProducts = {
    init: function () {
      const s = document.getElementById('prodSearch');
      const c = document.getElementById('catFilter');
      const st = document.getElementById('statusFilter');
      if (s) s.addEventListener('input', () => this.filterProducts());
      if (c) c.addEventListener('change', () => this.filterProducts());
      if (st) st.addEventListener('change', () => this.filterProducts());
    },

    previewImg: function (inp, imgId) {
      const img = document.getElementById(imgId);
      if (!img || !inp.files || !inp.files[0]) return;
      const r = new FileReader();
      r.onload = (e) => {
        img.src = e.target.result;
        img.style.display = 'block';
        if (img.nextElementSibling) img.nextElementSibling.style.display = 'none';
      };
      r.readAsDataURL(inp.files[0]);
    },

    filterProducts: function () {
      const q = (document.getElementById('prodSearch')?.value || '').toLowerCase().trim();
      const cat = document.getElementById('catFilter')?.value || '';
      const st = document.getElementById('statusFilter')?.value || '';

      let visible = 0;
      document.querySelectorAll('#productsTable tbody .prod-row').forEach((row) => {
        const name = row.dataset.name || '';
        const rCat = row.dataset.category || '';
        const rSt = row.dataset.status || '';
        const rStk = row.dataset.stockType || '';

        let show = true;
        if (q && !name.includes(q)) show = false;
        if (cat && rCat !== cat) show = false;
        if (st === 'Active' && rSt !== 'Active') show = false;
        if (st === 'Inactive' && rSt !== 'Inactive') show = false;
        if (st === 'Low Stock' && rStk !== 'low') show = false;
        if (st === 'Out of Stock' && rStk !== 'out') show = false;

        row.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      const nr = document.getElementById('noResultsRow');
      if (nr) nr.style.display = visible === 0 ? '' : 'none';
      const cl = document.getElementById('productCountLabel');
      if (cl) cl.textContent = visible + ' product(s)';
    },
    viewProduct: function (p) {
      if (!p) return;
      const b = document.getElementById('viewProductBody');
      if (!b) return;

      const stClass = p.status === 'Active' ? 'prod-status-active' : 'prod-status-inactive';
      const stockBadge = p.stock === 0 ? ' <span class="badge-stock-pill badge-stock-out">Out of Stock</span>' : (p.stock <= 5 ? ' <span class="badge-stock-pill badge-stock-low">Low Stock</span>' : '');

      const thumb = p.image_url
        ? '<img src="' + p.image_url + '" style="width:120px;height:120px;object-fit:cover;border-radius:14px;">'
        : '<div style="width:120px;height:120px;border-radius:14px;background:#dbeafe;display:inline-flex;align-items:center;justify-content:center;font-size:3rem;">🐠</div>';

      b.innerHTML = '<div style="text-align:center;margin-bottom:14px;">' + thumb + '</div>' +
        '<h4 style="font-size:1.1rem;font-weight:700;margin:0 0 4px;text-align:center;">' + p.name + '</h4>' +
        '<p style="text-align:center;margin:0 0 14px;"><span class="prod-status-pill ' + stClass + '">' + p.status + '</span></p>' +
        '<div style="background:#f8fafc;border-radius:12px;padding:14px;display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:0.88rem;">' +
        '<div><strong>ID:</strong> ' + p.code + '</div><div><strong>Category:</strong> ' + p.category_name + '</div>' +
        '<div><strong>Price:</strong> ₱' + Number(p.price).toFixed(2) + '</div><div><strong>Stock:</strong> ' + p.stock + stockBadge + '</div>' +
        '</div>' + (p.description ? '<p style="margin-top:12px;font-size:0.88rem;color:#475569;">' + p.description + '</p>' : '');

      const editBtn = document.getElementById('viewToEditBtn');
      if (editBtn) {
        editBtn.onclick = () => {
          if (typeof window.closeModal === 'function') window.closeModal('viewProductModal');
          this.openEditModal(p);
        };
      }
      if (typeof window.openModal === 'function') window.openModal('viewProductModal');
    },

    openAddModal: function () {
      document.getElementById('addProductForm')?.reset();
      const img = document.getElementById('addImgPreview');
      if (img) {
        img.src = '';
        img.style.display = 'none';
        if (img.nextElementSibling) img.nextElementSibling.style.display = '';
      }
      if (typeof window.openModal === 'function') window.openModal('addProductModal');
    },

    openEditModal: function (p) {
      if (!p) return;
      const set = (id, v) => { const el = document.getElementById(id); if (el) el.value = v ?? ''; };
      set('editProdId', p.id);
      set('editProdName', p.name);
      set('editProdCategory', p.category_id);
      set('editProdPrice', p.price);
      set('editProdStock', p.stock);
      set('editProdStatus', p.status);
      set('editProdImage', p.image);
      set('editProdDesc', p.description);

      const img = document.getElementById('editImgPreview');
      if (img) {
        img.src = p.image_url || '';
        img.style.display = p.image_url ? 'block' : 'none';
        if (img.nextElementSibling) img.nextElementSibling.style.display = p.image_url ? 'none' : '';
      }
      if (typeof window.openModal === 'function') window.openModal('editProductModal');
    },

    toggleProductStatus: function (id, btn) {
      btn.disabled = true;
      const fd = new FormData();
      fd.append('id', id);

      fetch('process/toggle_status.php', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((r) => r.json())
        .then((data) => {
          btn.disabled = false;
          if (data.success) {
            if (typeof window.showToast === 'function') window.showToast(data.message, 'success');
            const row = document.getElementById('prod-row-' + id);
            if (row) {
              row.dataset.status = data.new_status;
              const isActive = data.new_status === 'Active';
              row.classList.toggle('row-inactive', !isActive);
              btn.classList.toggle('is-hidden', !isActive);
              btn.title = isActive ? 'Hide' : 'Show';
              const icon = btn.querySelector('i');
              if (icon) icon.className = isActive ? 'bi bi-eye' : 'bi bi-eye-slash';
              const pill = row.querySelector('.status-pill-el');
              if (pill) {
                pill.textContent = data.new_status;
                pill.className = 'prod-status-pill status-pill-el ' + (isActive ? 'prod-status-active' : 'prod-status-inactive');
              }
            }
            this.filterProducts();
          } else if (typeof window.showToast === 'function') {
            window.showToast(data.message || 'Error toggling status', 'error');
          }
        })
        .catch(() => {
          btn.disabled = false;
          if (typeof window.showToast === 'function') window.showToast('Network error', 'error');
        });
    },

    confirmDeleteProd: function (id, name, code) {
      const idEl = document.getElementById('delProdId');
      const nameEl = document.getElementById('delProdName');
      if (idEl) idEl.value = id;
      if (nameEl) nameEl.textContent = name + ' (' + code + ')';
      if (typeof window.openModal === 'function') window.openModal('deleteProductModal');
    }
  };

  window.previewImg = (inp, id) => AquaticaProducts.previewImg(inp, id);
  window.filterProducts = () => AquaticaProducts.filterProducts();
  window.viewProduct = (p) => AquaticaProducts.viewProduct(p);
  window.openAddModal = () => AquaticaProducts.openAddModal();
  window.openEditModal = (p) => AquaticaProducts.openEditModal(p);
  window.toggleProductStatus = (id, btn) => AquaticaProducts.toggleProductStatus(id, btn);
  window.confirmDeleteProd = (id, n, c) => AquaticaProducts.confirmDeleteProd(id, n, c);
  window.AquaticaProducts = AquaticaProducts;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaProducts.init());
  } else {
    AquaticaProducts.init();
  }
})();

