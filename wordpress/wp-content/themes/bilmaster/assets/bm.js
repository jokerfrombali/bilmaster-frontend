/* BilMaster: мега-меню каталога, переход к вкладке характеристик */
(() => {
  const btn = document.querySelector('[data-bm-toggle]');
  if (btn) {
    const panel = document.getElementById(btn.dataset.bmToggle);
    const set = (open) => { panel.hidden = !open; btn.setAttribute('aria-expanded', String(open)); };
    btn.addEventListener('click', () => set(panel.hidden));
    document.addEventListener('click', (e) => { if (!panel.hidden && !e.target.closest('#' + panel.id + ',[data-bm-toggle]')) set(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
  }
  document.querySelectorAll('[data-bm-tab]').forEach((a) => a.addEventListener('click', (e) => {
    const tab = document.querySelector('#tab-title-' + a.dataset.bmTab + ' a');
    if (tab) { e.preventDefault(); tab.click(); tab.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
  }));
})();
