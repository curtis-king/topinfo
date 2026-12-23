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
