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

/* Zones d'envoi : aperçu immédiat, glisser-déposer, contrôle du poids */
document.querySelectorAll('[data-adm-drop]').forEach((drop) => {
  const input = drop.querySelector('input[type="file"]');
  const preview = drop.querySelector('[data-adm-preview]');
  const title = drop.querySelector('[data-adm-drop-title]');
  const meta = drop.querySelector('[data-adm-drop-meta]');
  const or = drop.querySelector('.adm-drop-or');
  const hint = meta.textContent;
  const maxMo = parseFloat(drop.dataset.max || '5');
  const isVideo = drop.dataset.kind === 'video';
  let url = null;

  const show = (file) => {
    preview.querySelectorAll('img, video').forEach((el) => el.remove());
    if (url) URL.revokeObjectURL(url);
    url = URL.createObjectURL(file);
    const el = document.createElement(isVideo ? 'video' : 'img');
    el.src = url;
    if (isVideo) { el.muted = true; el.preload = 'metadata'; } else { el.alt = ''; }
    preview.prepend(el);

    const mo = file.size / 1048576;
    const size = mo >= 1 ? `${mo.toFixed(1).replace('.', ',')} Mo` : `${Math.max(1, Math.round(file.size / 1024))} Ko`;
    const tooBig = mo > maxMo;
    drop.classList.add('has-file');
    drop.classList.toggle('is-invalid', tooBig);
    title.textContent = file.name;
    if (or) or.textContent = 'Cliquez pour choisir un autre fichier';
    meta.textContent = tooBig ? `${size} : trop lourd (${maxMo} Mo maximum). Choisissez un fichier plus léger.` : `${size} · prêt à être envoyé`;
    meta.classList.toggle('is-error', tooBig);
    input.setCustomValidity(tooBig ? `Fichier trop lourd : ${maxMo} Mo maximum.` : '');
  };

  input.addEventListener('change', () => {
    if (input.files[0]) show(input.files[0]);
    else { meta.textContent = hint; meta.classList.remove('is-error'); input.setCustomValidity(''); }
  });
  ['dragenter', 'dragover'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add('is-over'); }));
  ['dragleave', 'dragend'].forEach((ev) => drop.addEventListener(ev, () => drop.classList.remove('is-over')));
  drop.addEventListener('drop', (e) => {
    e.preventDefault();
    drop.classList.remove('is-over');
    const file = e.dataTransfer.files[0];
    if (!file) return;
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    show(file);
  });
});

/* Bouton d'envoi : « Enregistrement… » et pas de double clic */
document.querySelectorAll('form[data-adm-form]').forEach((form) => {
  form.addEventListener('submit', (e) => {
    const btn = form.querySelector('[data-adm-submit]');
    if (!btn) return;
    if (btn.classList.contains('is-loading')) { e.preventDefault(); return; }
    btn.classList.add('is-loading');
    btn.setAttribute('aria-busy', 'true');
    btn.innerHTML = '<span class="adm-spin" aria-hidden="true"></span><span>Enregistrement…</span>';
  });
});
/* Retour arrière du navigateur : on rend le bouton de nouveau utilisable */
window.addEventListener('pageshow', (e) => {
  if (!e.persisted) return;
  document.querySelectorAll('[data-adm-submit].is-loading').forEach((btn) => window.location.reload());
});

/* Message de confirmation : disparaît après 5 s (pause au survol) */
document.querySelectorAll('[data-adm-toast]').forEach((toast) => {
  const bar = toast.querySelector('.adm-toast-bar');
  const leave = () => {
    if (toast.classList.contains('is-leaving')) return;
    toast.classList.add('is-leaving');
    setTimeout(() => toast.remove(), 320);
  };
  toast.querySelector('[data-adm-toast-close]').addEventListener('click', leave);
  if (bar && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    bar.addEventListener('animationend', leave);
  } else {
    let t = setTimeout(leave, 6000);
    toast.addEventListener('mouseenter', () => clearTimeout(t));
    toast.addEventListener('mouseleave', () => { t = setTimeout(leave, 3000); });
  }
});

/* Courbe : repère vertical + infobulle (souris, doigt ou flèches du clavier) */
document.querySelectorAll('[data-adm-area]').forEach((chart) => {
  const pts = JSON.parse(chart.dataset.points || '[]');
  const yMax = parseFloat(chart.dataset.ymax) || 1;
  if (!pts.length) return;
  const plot = chart.querySelector('.ch-area-plot');
  const cross = chart.querySelector('.ch-cross');
  const dv = chart.querySelector('.ch-dot--visits');
  const dp = chart.querySelector('.ch-dot--views');
  const tip = chart.querySelector('.ch-tip');
  const fmt = (n) => n.toLocaleString('fr-FR');
  let idx = null;

  const show = (i) => {
    idx = Math.max(0, Math.min(pts.length - 1, i));
    const p = pts[idx];
    const xPct = pts.length > 1 ? (idx / (pts.length - 1)) * 100 : 50;
    [cross, dv, dp, tip].forEach((el) => { el.hidden = false; });
    cross.style.left = `${xPct}%`;
    dv.style.left = dp.style.left = `${xPct}%`;
    dv.style.top = `${100 - (p.visits / yMax) * 100}%`;
    dp.style.top = `${100 - (p.views / yMax) * 100}%`;
    tip.innerHTML = `<b>${p.label}</b>`
      + `<span><i style="background:#2563EB"></i>Visites<strong>${fmt(p.visits)}</strong></span>`
      + `<span><i style="background:#0E9FB2"></i>Pages vues<strong>${fmt(p.views)}</strong></span>`;
    const w = plot.clientWidth;
    const tw = tip.offsetWidth;
    let left = (xPct / 100) * w + 14;
    if (left + tw > w) left = (xPct / 100) * w - tw - 14;
    tip.style.left = `${Math.max(0, left)}px`;
  };
  const hide = () => { [cross, dv, dp, tip].forEach((el) => { el.hidden = true; }); };
  const fromEvent = (e) => {
    const r = plot.getBoundingClientRect();
    return Math.round(((e.clientX - r.left) / r.width) * (pts.length - 1));
  };

  plot.addEventListener('pointermove', (e) => show(fromEvent(e)));
  plot.addEventListener('pointerdown', (e) => show(fromEvent(e)));
  plot.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') hide(); });
  plot.addEventListener('focus', () => show(idx ?? pts.length - 1));
  plot.addEventListener('blur', hide);
  plot.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') { e.preventDefault(); show((idx ?? pts.length) - 1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); show((idx ?? -1) + 1); }
    if (e.key === 'Home') { e.preventDefault(); show(0); }
    if (e.key === 'End') { e.preventDefault(); show(pts.length - 1); }
    if (e.key === 'Escape') hide();
  });
});

/* Anneaux : survoler une ligne de la légende met sa part en avant */
document.querySelectorAll('[data-adm-donut]').forEach((donut) => {
  const on = (i) => {
    donut.classList.add('has-focus');
    donut.querySelectorAll('[data-i]').forEach((el) => el.classList.toggle('is-on', el.dataset.i === i));
  };
  const off = () => {
    donut.classList.remove('has-focus');
    donut.querySelectorAll('.is-on').forEach((el) => el.classList.remove('is-on'));
  };
  donut.querySelectorAll('[data-i]').forEach((el) => {
    el.addEventListener('mouseenter', () => on(el.dataset.i));
    el.addEventListener('focus', () => on(el.dataset.i));
    el.addEventListener('mouseleave', off);
    el.addEventListener('blur', off);
  });
});
