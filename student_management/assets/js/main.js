// EduManage SMS - Main JavaScript

document.addEventListener('DOMContentLoaded', function () {

  // Auto-hide flash alerts
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity .4s ease, max-height .4s ease';
      alert.style.opacity = '0';
      alert.style.maxHeight = '0';
      alert.style.overflow = 'hidden';
      alert.style.marginBottom = '0';
      setTimeout(() => alert.remove(), 400);
    }, 4000);
  });

  // Active nav highlight based on URL
  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item').forEach(function (link) {
    if (link.href && currentPath.includes(link.getAttribute('href'))) {
      link.classList.add('active');
    }
  });

  // Confirm delete buttons (generic)
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // Tooltip-like title on hover for icon buttons
  document.querySelectorAll('.btn[title]').forEach(function (btn) {
    btn.addEventListener('mouseenter', function () {
      btn.style.position = 'relative';
    });
  });

});

// Utility: format number with commas
function formatNumber(n) {
  return Number(n).toLocaleString();
}

// Utility: debounce
function debounce(fn, delay) {
  let t;
  return function (...args) {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), delay);
  };
}
