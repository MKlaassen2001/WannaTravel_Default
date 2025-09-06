document.addEventListener('DOMContentLoaded', () => {
  const forms = document.querySelectorAll('form[data-loading]');
  forms.forEach(f => {
    f.addEventListener('submit', () => {
      const btn = f.querySelector('button[type="submit"]');
      if (btn) { btn.disabled = true; btn.textContent = 'Verwerken…'; }
    });
  });
});
