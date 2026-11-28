/**
 * Nasugbu Aquatica - Core Application Framework (main.js)
 * Global utilities: sidebar toggle, modal handling, toast system, and formatters.
 */
(function () {
  'use strict';

  // Global Modal System
  window.openModal = function (id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.add('active');
      document.body.style.overflow = 'hidden';
      const input = el.querySelector('input:not([type="hidden"]), select, textarea');
      if (input) setTimeout(() => input.focus(), 100);
    }
  };

  window.closeModal = function (id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  // Close modals on backdrop click or ESC
  document.addEventListener('click', (e) => {
    if (e.target && e.target.classList.contains('modal-overlay')) {
      e.target.classList.remove('active');
      document.body.style.overflow = '';
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.active').forEach((modal) => {
        modal.classList.remove('active');
      });
      if (typeof window.toggleSidebar === 'function') window.toggleSidebar(false);
      document.body.style.overflow = '';
    }
  });

  // Global Toast Notification System
  window.showToast = function (msg, type, duration) {
    type = type || 'success';
    duration = duration || 3500;

    let c = document.getElementById('toastContainer');
    if (c) {
      const t = document.createElement('div');
      t.className = 'adm-toast toast-' + type;
      const icon = type === 'error' ? 'bi-x-circle-fill' : (type === 'warning' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill');
      t.innerHTML = '<i class="bi ' + icon + '"></i><span>' + msg + '</span>';
      c.appendChild(t);
      requestAnimationFrame(() => t.classList.add('show'));
      setTimeout(() => {
        t.classList.remove('show');
        setTimeout(() => t.remove(), 400);
      }, duration);
      return;
    }

    let cust = document.querySelector('.aquatica-toast-container');
    if (!cust) {
      cust = document.createElement('div');
      cust.className = 'aquatica-toast-container';
      document.body.appendChild(cust);
    }
    const toast = document.createElement('div');
    toast.className = 'aquatica-toast';
    const bg = type === 'error' ? '#dc2626' : (type === 'warning' ? '#d97706' : '#15803d');
    toast.style.cssText = 'background:' + bg + ' !important;color:#fff;padding:12px 20px;border-radius:6px;margin-bottom:8px;font-weight:500;box-shadow:0 8px 24px rgba(0,0,0,0.15);display:flex;align-items:center;gap:10px;';
    toast.innerHTML = '<i class="bi bi-info-circle-fill"></i><span>' + msg + '</span>';
    cust.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 400);
    }, duration);
  };

  // Unified Sidebar Controller
  window.toggleSidebar = function (forcedState) {
    const sidebar = document.getElementById('adminSidebar') || document.querySelector('.sidebar, .admin-sidebar');
    const overlay = document.getElementById('sidebarOverlay') || document.querySelector('.sidebar-backdrop, .sidebar-overlay');
    if (!sidebar) return;

    const isMobile = window.innerWidth <= 768;
    if (isMobile) {
      const willShow = typeof forcedState === 'boolean' ? forcedState : !sidebar.classList.contains('show');
      if (willShow) {
        sidebar.classList.add('show', 'open', 'active');
        if (overlay) overlay.classList.add('active', 'show');
        document.body.classList.add('sidebar-mobile-open', 'sidebar-open');
      } else {
        sidebar.classList.remove('show', 'open', 'active');
        if (overlay) overlay.classList.remove('active', 'show');
        document.body.classList.remove('sidebar-mobile-open', 'sidebar-open');
      }
    } else {
      const isCollapsed = typeof forcedState === 'boolean' ? !forcedState : !document.body.classList.contains('sidebar-collapsed');
      if (isCollapsed) {
        document.body.classList.add('sidebar-collapsed');
        try { localStorage.setItem('adminSidebarCollapsed', 'true'); } catch (e) {}
      } else {
        document.body.classList.remove('sidebar-collapsed');
        try { localStorage.setItem('adminSidebarCollapsed', 'false'); } catch (e) {}
      }
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    try {
      if (window.innerWidth > 768 && localStorage.getItem('adminSidebarCollapsed') === 'true') {
        document.body.classList.add('sidebar-collapsed');
      }
    } catch (e) {}

    const toggleBtns = document.querySelectorAll('#sidebarToggle, .menu-toggle, .hamburger-btn, [data-toggle="sidebar"]');
    toggleBtns.forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        window.toggleSidebar();
      });
    });

    document.querySelectorAll('.admin-sidebar a, .sidebar a').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 768) window.toggleSidebar(false);
      });
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (sidebar) sidebar.classList.remove('show');
        if (overlay) overlay.classList.remove('active');
        document.body.classList.remove('sidebar-mobile-open');
      }
    });
  });

  window.AquaticaMain = {
    formatCurrency: function (num) {
      return '₱' + Number(num || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 });
    },
    debounce: function (fn, delay) {
      let timeout;
      return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn.apply(this, args), delay || 300);
      };
    }
  };
})();