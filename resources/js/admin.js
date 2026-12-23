/* Back-office : compteurs animés (respecte « réduire les animations ») */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function countUp(el) {
  const target = parseInt(el.dataset.count, 10);
  if (!Number.isFinite(target) || target <= 0 || reduceMotion) return;
  const fmt = new Intl.NumberFormat('fr-FR');
  const dur = Math.min(1200, 500 + target * 8);
  const t0 = performance.now();
  const step = (t) => {
    const p = Math.min(1, (t - t0) / dur);
    el.textContent = fmt.format(Math.round(target * (1 - Math.pow(1 - p, 3))));
    if (p < 1) requestAnimationFrame(step);
  };
  el.textContent = '0';
  requestAnimationFrame(step);
}

document.querySelectorAll('[data-count]').forEach(countUp);

/* Recherche instantanée dans les listes */
document.querySelectorAll('[data-adm-search]').forEach((input) => {
  const page = input.closest('.adm-page') || document;
  const items = [...page.querySelectorAll('[data-adm-item]')];
  const count = page.querySelector('[data-adm-count]');
  const label = page.querySelector('[data-adm-count-label]');
  const none = page.querySelector('[data-adm-noresult]');
  const normalize = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

  input.addEventListener('input', () => {
    const q = normalize(input.value.trim());
    let shown = 0;
    items.forEach((el) => {
      const ok = !q || normalize(el.dataset.search || el.textContent).includes(q);
      el.hidden = !ok;
      if (ok) shown++;
    });
    if (count) count.textContent = shown;
    if (label) label.textContent = shown > 1 ? label.dataset.plural : label.dataset.singular;
    if (none) none.hidden = shown > 0;
  });
});
