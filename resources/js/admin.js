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

/* Confirmation de suppression aux couleurs TOP INFO
   (sans JavaScript, le formulaire garde la confirmation du navigateur) */
(() => {
  const forms = document.querySelectorAll('form[data-adm-delete]');
  if (!forms.length) return;
  window.admConfirmDelete = true;

  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const modal = document.createElement('div');
  modal.className = 'adm-modal';
  modal.hidden = true;
  modal.innerHTML = `
    <div class="adm-modal-backdrop" data-close></div>
    <div class="adm-modal-box" role="alertdialog" aria-modal="true" aria-labelledby="adm-modal-title" aria-describedby="adm-modal-text">
      <div class="adm-modal-visual"></div>
      <h3 id="adm-modal-title" class="adm-modal-title"></h3>
      <p id="adm-modal-text" class="adm-modal-text"></p>
      <div class="adm-modal-actions">
        <button type="button" class="adm-modal-btn adm-modal-btn--cancel" data-close>Annuler</button>
        <button type="button" class="adm-modal-btn adm-modal-btn--danger" data-confirm>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
          <span>Oui, supprimer</span>
        </button>
      </div>
    </div>`;
  document.body.appendChild(modal);

  const visual = modal.querySelector('.adm-modal-visual');
  const title = modal.querySelector('.adm-modal-title');
  const text = modal.querySelector('.adm-modal-text');
  const cancelBtn = modal.querySelector('.adm-modal-btn--cancel');
  const confirmBtn = modal.querySelector('[data-confirm]');
  const trash = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6M10 11v6M14 11v6"/></svg>';
  let current = null;
  let opener = null;

  const close = () => {
    if (modal.hidden || confirmBtn.disabled) return;
    modal.classList.remove('is-open');
    document.body.classList.remove('adm-modal-lock');
    setTimeout(() => { modal.hidden = true; }, 200);
    if (opener) opener.focus();
    current = null;
  };

  const open = (form) => {
    current = form;
    opener = form.querySelector('button[type="submit"]');
    const { name, kind = 'cet élément', where, image } = form.dataset;
    visual.innerHTML = image
      ? `<span class="adm-modal-thumb"><img src="${esc(image)}" alt=""></span><span class="adm-modal-badge">${trash}</span>`
      : `<span class="adm-modal-icon">${trash}</span>`;
    title.innerHTML = `Supprimer « ${esc(name)} » ?`;
    text.textContent = `${kind.charAt(0).toUpperCase() + kind.slice(1)} sera supprimé${/^(cette)/.test(kind) ? 'e' : ''} définitivement`
      + (where ? ` et disparaîtra ${where}.` : '.') + ' Cette action est irréversible.';
    confirmBtn.disabled = false;
    confirmBtn.querySelector('span').textContent = 'Oui, supprimer';
    modal.hidden = false;
    document.body.classList.add('adm-modal-lock');
    requestAnimationFrame(() => modal.classList.add('is-open'));
    cancelBtn.focus();
  };

  forms.forEach((form) => form.addEventListener('submit', (e) => { e.preventDefault(); open(form); }));
  modal.querySelectorAll('[data-close]').forEach((el) => el.addEventListener('click', close));
  confirmBtn.addEventListener('click', () => {
    if (!current) return;
    confirmBtn.disabled = true;
    confirmBtn.querySelector('span').textContent = 'Suppression…';
    current.submit();
  });
  modal.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') { e.preventDefault(); close(); }
    if (e.key === 'Tab') {
      const f = [cancelBtn, confirmBtn];
      const i = f.indexOf(document.activeElement);
      e.preventDefault();
      f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
    }
  });
})();
