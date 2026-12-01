(() => {
  'use strict';

  const sidebar = document.getElementById('adminSidebar');
  const menuToggle = document.querySelector('.admin-menu-toggle');

  if (sidebar && menuToggle) {
    menuToggle.addEventListener('click', () => {
      const open = sidebar.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(open));
    });
    sidebar.addEventListener('click', (event) => {
      if (event.target.closest('a') && window.innerWidth <= 900) {
        sidebar.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
      if (!window.confirm(button.dataset.confirm || '确定执行此操作吗？')) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('[data-image-preview]').forEach((input) => {
    const target = document.querySelector(input.dataset.imagePreview);
    if (!target) return;
    const update = () => { target.src = input.value.trim() || target.dataset.placeholder || ''; };
    input.addEventListener('input', update);
    update();
  });

  document.querySelectorAll('.admin-alert').forEach((alert) => {
    window.setTimeout(() => {
      alert.style.transition = 'opacity 200ms';
      alert.style.opacity = '0';
      window.setTimeout(() => alert.remove(), 220);
    }, 4200);
  });
})();
