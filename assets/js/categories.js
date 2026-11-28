/**
 * Nasugbu Aquatica - Categories Module (categories.js)
 * Handles category modals, live icon preview, search filtering, and CRUD helpers.
 */
(function () {
  'use strict';

  const AquaticaCategories = {
    init: function () {
      this.initIconPreview();
      this.initSearchFilter();
    },

    /**
     * Populate and open Edit Category modal
     */
    editCategory: function (cat) {
      if (!cat) return;
      const idEl = document.getElementById('editCatId');
      const nameEl = document.getElementById('editCatName');
      const iconEl = document.getElementById('editCatIcon');
      const descEl = document.getElementById('editCatDesc');

      if (idEl) idEl.value = cat.id || '';
      if (nameEl) nameEl.value = cat.name || '';
      if (iconEl) iconEl.value = cat.icon || 'bi-tag';
      if (descEl) descEl.value = cat.description || '';

      this.updateIconDisplay(iconEl);

      if (typeof window.openModal === 'function') {
        window.openModal('editCategoryModal');
      }
    },

    /**
     * Populate and open Delete Category confirmation modal
     */
    confirmDeleteCat: function (id, name) {
      const idEl = document.getElementById('delCatId');
      const nameEl = document.getElementById('delCatName');

      if (idEl) idEl.value = id;
      if (nameEl) nameEl.textContent = name;

      if (typeof window.openModal === 'function') {
        window.openModal('deleteCategoryModal');
      }
    },

    /**
     * Live Bootstrap icon preview as user types icon class name
     */
    initIconPreview: function () {
      const iconInputs = document.querySelectorAll('#editCatIcon, input[name="icon"]');
      iconInputs.forEach((input) => {
        input.addEventListener('input', () => this.updateIconDisplay(input));
      });
    },

    updateIconDisplay: function (input) {
      if (!input) return;
      const val = (input.value || 'bi-tag').trim();
      let preview = input.parentElement.querySelector('.cat-icon-live-preview');
      if (!preview) {
        preview = document.createElement('span');
        preview.className = 'cat-icon-live-preview';
        preview.style.cssText = 'margin-left:8px;font-size:1.2rem;color:#0ea5e9;vertical-align:middle;';
        input.parentElement.appendChild(preview);
      }
      preview.innerHTML = '<i class="bi ' + (val.startsWith('bi-') ? val : 'bi-' + val) + '"></i>';
    },

    /**
     * Live search/filter for category cards
     */
    initSearchFilter: function () {
      const searchInput = document.getElementById('categorySearch') || document.querySelector('.category-search-input');
      if (!searchInput) return;

      searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.cat-card-adm, .cat-card-link, .cat-card');

        cards.forEach((card) => {
          const text = (card.textContent || '').toLowerCase();
          const match = text.includes(query);
          card.style.display = match ? '' : 'none';
        });
      });
    }
  };

  // Expose global helpers for inline onclick references
  window.editCategory = function (cat) {
    AquaticaCategories.editCategory(cat);
  };

  window.confirmDeleteCat = function (id, name) {
    AquaticaCategories.confirmDeleteCat(id, name);
  };

  window.AquaticaCategories = AquaticaCategories;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaCategories.init());
  } else {
    AquaticaCategories.init();
  }
})();

