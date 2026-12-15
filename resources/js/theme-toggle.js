/* Shared light/dark mode controller. Preference persists in this browser. */
(function () {
  const root = document.documentElement;
  let theme = 'light';
  try {
    const saved = localStorage.getItem('tbf-theme');
    if (saved === 'dark' || saved === 'light') theme = saved;
  } catch (_) { /* storage may be unavailable in private browsing */ }
  root.dataset.theme = theme;

  function applyTheme(value) {
    root.dataset.theme = value;
    if (document.body) {
      document.body.style.setProperty('background-color', 'var(--brand-page)', 'important');
      document.body.style.setProperty('color', 'var(--brand-text)', 'important');
    }
    try { localStorage.setItem('tbf-theme', value); } catch (_) {}
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      const dark = value === 'dark';
      button.innerHTML = dark ? '<span aria-hidden="true">☀</span><span>Light mode</span>' : '<span aria-hidden="true">☾</span><span>Dark mode</span>';
      button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
      button.setAttribute('aria-pressed', String(dark));
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    applyTheme(root.dataset.theme || 'light');
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      button.addEventListener('click', () => applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark'));
    });
  });
})();
