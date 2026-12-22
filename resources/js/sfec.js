/**
 * Page SFEC — améliorations (essai du 20/12/2026, DESIGN.md §6.16).
 * Chargé uniquement par sfec.blade.php, après site.js.
 */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Appelle cb(true/false) quand l'élément entre / sort de l'écran. */
function watch(el, cb, options = { threshold: 0.35 }) {
  if (!el) return;
  new IntersectionObserver(([e]) => cb(e.isIntersecting), options).observe(el);
}

/* 1. Hero : la facture se remplit, se fait tamponner « Certifiée SFEC » (une fois) */
function initInvoice() {
  const scene = document.querySelector('[data-inv]');
  if (!scene) return;
  if (reduceMotion) return; // le CSS affiche directement l'état final
  watch(scene, (visible) => { if (visible) scene.classList.add('is-playing'); }, { threshold: 0.3 });
}

/* 5. « C'est quoi » : un point lumineux suit la facture d'une étape à l'autre */
function initFlow() {
  const flow = document.querySelector('[data-flow]');
  if (!flow || reduceMotion) return;
  const seq = [...flow.children]; // étape, flèche, étape, flèche, étape
  let i = 0, timer = null;
  const reset = () => seq.forEach((el) => el.classList.remove('is-lit', 'is-flowing'));
  const tick = () => {
    if (i === 0) reset();
    const el = seq[i];
    if (el.classList.contains('flow-arrow')) {
      el.classList.remove('is-flowing'); void el.offsetWidth; el.classList.add('is-flowing');
    } else {
      el.classList.add('is-lit');
    }
    i = (i + 1) % seq.length;
    timer = setTimeout(tick, i === 0 ? 2600 : 650); // pause à la fin avant de recommencer
  };
  watch(flow, (visible) => {
    clearTimeout(timer);
    if (visible && !document.hidden) { i = 0; tick(); } else reset();
  });
}

/* 6. Badges « En vigueur » / « À venir » calculés d'après la date du jour */
function initLiveBadges() {
  const today = new Date(); today.setHours(0, 0, 0, 0);
  document.querySelectorAll('[data-since]').forEach((box) => {
    const badge = box.querySelector('.live-badge');
    if (!badge) return;
    const since = new Date(`${box.dataset.since}T00:00:00`);
    const days = Math.round((since - today) / 864e5);
    if (days > 0) {
      badge.classList.add('is-soon');
      badge.querySelector('span').textContent = days === 1 ? 'À venir · demain' : `À venir · dans ${days} jours`;
    }
    badge.hidden = false;
  });
}

/* 7. Étapes : la ligne se remplit au fil du défilement, les numéros s'allument */
function initSteps() {
  const wrap = document.querySelector('[data-steps]');
  if (!wrap) return;
  const steps = [...wrap.querySelectorAll('.step')];
  if (reduceMotion) { steps.forEach((s) => s.classList.add('is-on')); return; }
  let ticking = false;
  const update = () => {
    const r = wrap.getBoundingClientRect();
    const vh = window.innerHeight;
    // 0 quand le haut des étapes est à 80 % de l'écran, 1 quand il atteint 40 %
    const p = Math.min(1, Math.max(0, (vh * 0.8 - r.top) / (vh * 0.4)));
    wrap.style.setProperty('--p', p.toFixed(3));
    steps.forEach((s, i) => s.classList.toggle('is-on', p >= i / (steps.length - 1) - 0.001));
    ticking = false;
  };
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  window.addEventListener('resize', update);
  update();
}

/* 8. Références : filtre avec pastille qui glisse, cartes en fondu */
function initClients() {
  const bar = document.querySelector('.cl-filters');
  if (!bar) return;
  const pill = bar.querySelector('.cl-pill');
  const buttons = [...bar.querySelectorAll('.cl-filter')];
  const cards = [...document.querySelectorAll('.cl[data-solution]')];
  const movePill = (btn) => {
    if (!pill) return;
    pill.style.width = `${btn.offsetWidth}px`;
    pill.style.transform = `translateX(${btn.offsetLeft}px)`;
  };
  const apply = (btn) => {
    buttons.forEach((b) => { b.classList.toggle('active', b === btn); b.setAttribute('aria-pressed', String(b === btn)); });
    movePill(btn);
    const f = btn.dataset.filter;
    const show = (c) => f === '' || c.dataset.solution === f;
    if (reduceMotion) { cards.forEach((c) => { c.hidden = !show(c); }); return; }
    cards.filter((c) => !c.hidden && !show(c)).forEach((c) => c.classList.add('is-leaving'));
    setTimeout(() => {
      cards.forEach((c) => {
        const visible = show(c);
        const wasHidden = c.hidden;
        c.classList.remove('is-leaving');
        c.hidden = !visible;
        if (visible && wasHidden) { c.classList.remove('is-entering'); void c.offsetWidth; c.classList.add('is-entering'); }
      });
    }, 220);
  };
  buttons.forEach((b) => b.addEventListener('click', () => apply(b)));
  const init = () => movePill(bar.querySelector('.cl-filter.active') || buttons[0]);
  init();
  window.addEventListener('resize', init);
  document.fonts?.ready.then(init);
}

/* 10. Guide « Quelle solution pour moi ? » */
function initGuide() {
  const guide = document.querySelector('[data-guide]');
  if (!guide) return;
  const qErp = guide.querySelector('[data-q="erp"]');
  const qPdv = guide.querySelector('[data-q="pdv"]');
  const result = guide.querySelector('.guide-result');
  const nameEl = guide.querySelector('[data-guide-name]');
  const see = guide.querySelector('[data-guide-see]');
  const grid = document.querySelector('.prod-grid');
  const NAMES = { factura: 'Factura', tconnector: 'T-Connector', tpe: 'Terminaux TPE' };

  const press = (group, btn) => group.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
  const show = (key) => {
    nameEl.textContent = NAMES[key];
    see.setAttribute('href', `#sol-${key}`);
    result.hidden = false;
    grid.classList.add('has-match');
    grid.querySelectorAll('.prod').forEach((p) => p.classList.toggle('is-match', p.dataset.sol === key));
  };
  const clear = () => {
    result.hidden = true;
    grid.classList.remove('has-match');
    grid.querySelectorAll('.prod').forEach((p) => p.classList.remove('is-match'));
  };

  guide.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', 'false'));
  qErp.addEventListener('click', (e) => {
    const btn = e.target.closest('button'); if (!btn) return;
    press(qErp, btn); clear();
    if (btn.dataset.a === 'oui') { qPdv.hidden = true; show('tconnector'); }
    else { qPdv.hidden = false; press(qPdv, null); qPdv.querySelector('button').focus({ preventScroll: true }); }
  });
  qPdv.addEventListener('click', (e) => {
    const btn = e.target.closest('button'); if (!btn) return;
    press(qPdv, btn);
    show(btn.dataset.a === 'oui' ? 'tpe' : 'factura');
  });
  guide.querySelector('[data-guide-reset]').addEventListener('click', () => {
    clear(); qPdv.hidden = true; press(qErp, null); press(qPdv, null);
    qErp.querySelector('button').focus({ preventScroll: true });
  });
  see.addEventListener('click', (e) => {
    const target = document.querySelector(see.getAttribute('href'));
    if (!target) return;
    e.preventDefault();
    target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
  });
}

/* 11. Formulaire d'audit → WhatsApp, avec messages d'erreur clairs */
function initForm() {
  const form = document.getElementById('audit-form');
  if (!form) return;
  const done = form.querySelector('.f-done');
  const checks = {
    nom: (v) => v.length >= 2,
    entreprise: (v) => v.length >= 2,
    tel: (v) => v.replace(/\D/g, '').length >= 9,
  };
  const validate = (input) => {
    const ok = checks[input.name] ? checks[input.name](input.value.trim()) : true;
    const err = document.getElementById(input.getAttribute('aria-describedby'));
    input.setAttribute('aria-invalid', String(!ok));
    if (err) err.textContent = ok ? '' : err.dataset.msg;
    return ok;
  };
  const required = [...form.querySelectorAll('[required]')];
  // On corrige en direct seulement un champ déjà signalé.
  required.forEach((i) => i.addEventListener('input', () => { if (i.getAttribute('aria-invalid') === 'true') validate(i); }));

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const invalid = required.filter((i) => !validate(i));
    if (invalid.length) {
      invalid[0].focus();
      if (!reduceMotion) { form.classList.remove('is-shaking'); void form.offsetWidth; form.classList.add('is-shaking'); }
      return;
    }
    const v = (name) => form.elements[name].value.trim();
    const lines = [
      'Bonjour TOP INFO, je souhaite un audit gratuit SFEC.',
      '',
      'Nom : ' + v('nom'),
      'Entreprise : ' + v('entreprise'),
      'Téléphone : ' + v('tel'),
      'Solution : ' + v('produit'),
      'Catégorie : ' + v('categorie'),
      'Outil actuel : ' + v('systeme'),
    ];
    if (v('message')) lines.push('Message : ' + v('message'));
    window.topinfoTrack?.('audit_whatsapp', v('produit'));
    window.open('https://wa.me/242061062323?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
    if (done) done.hidden = false;
  });
}

/* 12. Barre fixe mobile : visible après le hero, cachée sur le formulaire et le pied de page */
function initSfecBar() {
  const bar = document.getElementById('sfec-bar');
  const hero = document.querySelector('.s-hero');
  if (!bar || !hero) return;
  const state = { pastHero: false, onAudit: false, onFooter: false };
  const links = bar.querySelectorAll('a');
  const update = () => {
    const show = state.pastHero && !state.onAudit && !state.onFooter;
    bar.classList.toggle('is-visible', show);
    bar.setAttribute('aria-hidden', String(!show));
    links.forEach((a) => (show ? a.removeAttribute('tabindex') : a.setAttribute('tabindex', '-1')));
    document.body.classList.toggle('has-sfec-bar', show);
  };
  watch(hero, (v) => { state.pastHero = !v; update(); }, { threshold: 0 });
  watch(document.getElementById('audit'), (v) => { state.onAudit = v; update(); }, { threshold: 0 });
  watch(document.querySelector('.site-footer'), (v) => { state.onFooter = v; update(); }, { threshold: 0 });
}

initInvoice();
initFlow();
initLiveBadges();
initSteps();
initClients();
initGuide();
initForm();
initSfecBar();
