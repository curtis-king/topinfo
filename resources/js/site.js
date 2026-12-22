/* ==========================================================================
   TOP INFO — Comportements du site public (sans dépendance)
   Règles : voir DESIGN.md §7 (mouvement) et §8 (gestes).
   ========================================================================== */

import { initFestive } from './festive.js';
import { initConstellation } from './constellation.js';

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/* ── APPARITIONS AU DÉFILEMENT (DESIGN.md §7.2) ─────────────────────────────
   - [data-reveal] : élément animé une seule fois à son entrée dans l'écran.
   - parent [data-reveal-stagger] : les enfants qui entrent ensemble
     s'enchaînent à 80 ms d'écart, plafonné à 480 ms.
   - Une fois l'animation finie, data-reveal est retiré pour que les
     transitions propres au composant (survol…) reprennent la main. */
function initReveal() {
  const items = document.querySelectorAll('[data-reveal]');
  const finish = (el) => {
    el.removeAttribute('data-reveal');
    el.classList.remove('is-visible');
    el.style.removeProperty('--reveal-delay');
  };

  if (reduceMotion.matches || !('IntersectionObserver' in window)) {
    items.forEach(finish);
    return;
  }

  const STEP = 80;
  const MAX_DELAY = 480;

  const observer = new IntersectionObserver((entries) => {
    const visible = entries.filter((e) => e.isIntersecting).map((e) => e.target);
    // Ordre du document, pour une cascade de gauche à droite / haut en bas.
    visible.sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1));

    const perParent = new Map();
    visible.forEach((el) => {
      const parent = el.parentElement;
      let delay = 0;
      if (parent?.hasAttribute('data-reveal-stagger')) {
        const index = perParent.get(parent) ?? 0;
        perParent.set(parent, index + 1);
        delay = Math.min(index * STEP, MAX_DELAY);
        el.style.setProperty('--reveal-delay', `${delay}ms`);
      }
      let done = false;
      const end = () => { if (!done) { done = true; finish(el); } };
      el.addEventListener('transitionend', function onEnd(event) {
        if (event.target !== el || event.propertyName !== 'opacity') return;
        el.removeEventListener('transitionend', onEnd);
        end();
      });
      // Secours si transitionend ne se déclenche pas (onglet en arrière-plan…).
      setTimeout(end, delay + 1200);
      el.classList.add('is-visible');
      observer.unobserve(el);
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -5% 0px' });

  items.forEach((el) => observer.observe(el));
}

/* ── HERO : MOT QUI CHANGE (DESIGN.md §6.8) ─────────────────────────────────
   Toutes les 2,8 s ; en pause quand le hero n'est pas à l'écran ou l'onglet
   caché. « Réduire les animations » : on reste sur le premier mot. */
function initRotator() {
  const rotator = document.querySelector('[data-rotator]');
  if (!rotator || reduceMotion.matches) return;
  const words = [...rotator.querySelectorAll('.hero-word')];
  if (words.length < 2) return;

  let index = 0;
  let timer = null;
  const next = () => {
    const current = words[index];
    index = (index + 1) % words.length;
    const incoming = words[index];
    current.classList.remove('is-active');
    current.classList.add('is-leaving');
    current.setAttribute('aria-hidden', 'true');
    incoming.classList.remove('is-leaving');
    incoming.classList.add('is-active');
    incoming.removeAttribute('aria-hidden');
    setTimeout(() => current.classList.remove('is-leaving'), 500);
  };
  const start = () => { if (!timer) timer = setInterval(next, 2800); };
  const stop = () => { clearInterval(timer); timer = null; };

  const hero = rotator.closest('.hero');
  new IntersectionObserver(([e]) => (e.isIntersecting && !document.hidden ? start() : stop())).observe(hero);
  document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
}

/* ── CHIFFRES CLÉS ANIMÉS (DESIGN.md §6.6) ──────────────────────────────────
   De 0 à la valeur en 1,2 s, une seule fois, quand le chiffre entre à l'écran. */
function initCounters() {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length || reduceMotion.matches || !('IntersectionObserver' in window)) return;

  const DURATION = 1200;
  const easeOut = (t) => 1 - Math.pow(1 - t, 4);
  const run = (el) => {
    const target = Number(el.dataset.count);
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const start = performance.now();
    const frame = (now) => {
      const t = Math.min(1, (now - start) / DURATION);
      el.textContent = `${prefix}${Math.round(target * easeOut(t))}${suffix}`;
      if (t < 1) requestAnimationFrame(frame);
    };
    requestAnimationFrame(frame);
  };
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      // Petit délai : le compteur démarre une fois son bloc apparu.
      setTimeout(() => run(e.target), 350);
      observer.unobserve(e.target);
    });
  }, { threshold: 0.6 });
  counters.forEach((el) => {
    // Départ à 0 dès maintenant (sinon la valeur finale clignote avant le comptage).
    el.textContent = `${el.dataset.prefix || ''}0${el.dataset.suffix || ''}`;
    observer.observe(el);
  });
}

/* ── STATUT « OUVERT / FERMÉ » (heure de Brazzaville) ──────────────────────
   Horaires : lundi → vendredi, 8h00 → 16h00. Mis à jour chaque minute. */
function initOpenStatus() {
  const el = document.querySelector('[data-open-status]');
  if (!el) return;
  const label = el.querySelector('[data-open-label]');
  const OPEN = 8 * 60;
  const CLOSE = 16 * 60;
  const DAYS = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];

  const nowInBrazzaville = () => {
    const parts = new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Africa/Brazzaville', weekday: 'short', hour: '2-digit', minute: '2-digit', hour12: false,
    }).formatToParts(new Date());
    const get = (t) => parts.find((p) => p.type === t)?.value;
    const day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'));
    return { day, minutes: Number(get('hour')) % 24 * 60 + Number(get('minute')) };
  };
  const isWorkday = (d) => d >= 1 && d <= 5;

  const update = () => {
    const { day, minutes } = nowInBrazzaville();
    const open = isWorkday(day) && minutes >= OPEN && minutes < CLOSE;
    let text;
    if (open) {
      const left = CLOSE - minutes;
      text = left <= 60 ? `Ouvert · ferme dans ${left} min` : 'Ouvert maintenant';
    } else {
      // Prochaine ouverture
      let d = day;
      let offset = 0;
      if (isWorkday(day) && minutes < OPEN) {
        text = 'Fermé · ouvre aujourd\u2019hui à 8h00';
      } else {
        do { d = (d + 1) % 7; offset += 1; } while (!isWorkday(d));
        text = `Fermé · ouvre ${offset === 1 ? 'demain' : DAYS[d]} à 8h00`;
      }
    }
    el.classList.toggle('is-open', open);
    label.textContent = text;
    el.hidden = false;
  };
  update();
  setInterval(update, 60 * 1000);
}

/* ── NAVIGATION INTELLIGENTE (DESIGN.md §6.1) ───────────────────────────────
   1. En haut : transparente.  2. Après 24 px : effet verre.
   3. On descend (> 400 px) : elle se cache.  On remonte : elle revient.
   + lien actif qui suit la section visible, menu mobile plein écran. */
function initNav() {
  const nav = document.getElementById('site-nav');
  if (!nav) return;
  const burger = document.getElementById('burger');
  const menu = document.getElementById('mobile-nav');

  const SCROLLED_AT = 24;
  const HIDE_AFTER = 400;
  const TOLERANCE = 6; // ignore les micro-mouvements (trackpad, rebond iOS)
  let lastY = window.scrollY;
  let ticking = false;

  const isMenuOpen = () => menu?.classList.contains('open');

  const update = () => {
    const y = window.scrollY;
    nav.classList.toggle('is-scrolled', y > SCROLLED_AT);

    if (!isMenuOpen() && !nav.contains(document.activeElement)) {
      if (y > HIDE_AFTER && y > lastY + TOLERANCE) nav.classList.add('is-hidden');
      else if (y < lastY - TOLERANCE || y <= HIDE_AFTER) nav.classList.remove('is-hidden');
    }
    if (Math.abs(y - lastY) > TOLERANCE) lastY = y;
    ticking = false;
  };
  window.addEventListener('scroll', () => {
    if (!ticking) { ticking = true; requestAnimationFrame(update); }
  }, { passive: true });
  // Navigation au clavier : la barre réapparaît dès qu'elle reçoit le focus.
  nav.addEventListener('focusin', () => nav.classList.remove('is-hidden'));
  update();

  /* Lien actif : la section qui occupe le milieu de l'écran. */
  const links = [...document.querySelectorAll('.nav-link[href^="#"], .nav-link-m[href^="#"]')];
  const byId = new Map();
  links.forEach((link) => {
    const id = link.getAttribute('href').slice(1);
    if (!byId.has(id)) byId.set(id, []);
    byId.get(id).push(link);
  });
  const setActive = (id) => {
    links.forEach((l) => { l.classList.remove('is-active'); l.removeAttribute('aria-current'); });
    (byId.get(id) || []).forEach((l) => { l.classList.add('is-active'); l.setAttribute('aria-current', 'true'); });
  };
  if ('IntersectionObserver' in window) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((e) => { if (e.isIntersecting) setActive(e.target.id); });
    }, { rootMargin: '-45% 0px -50% 0px' });
    byId.forEach((_, id) => { const s = document.getElementById(id); if (s) spy.observe(s); });
    // Tout en haut, aucun lien n'est actif.
    window.addEventListener('scroll', () => { if (window.scrollY < 200) setActive(null); }, { passive: true });
  }

  /* Menu mobile plein écran */
  if (!burger || !menu) return;
  const setOpen = (open) => {
    // Le menu commence juste sous la barre (la barre utilitaire peut être visible au-dessus).
    if (open) menu.style.top = `${Math.max(0, nav.getBoundingClientRect().bottom)}px`;
    menu.classList.toggle('open', open);
    menu.setAttribute('aria-hidden', String(!open));
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    document.body.classList.toggle('menu-open', open);
    if (open) {
      nav.classList.remove('is-hidden');
      menu.querySelector('a')?.focus({ preventScroll: true });
    }
  };
  burger.addEventListener('click', () => setOpen(!isMenuOpen()));
  menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isMenuOpen()) { setOpen(false); burger.focus(); }
  });
  // Passage en grand écran : on referme pour ne pas bloquer le défilement.
  window.matchMedia('(min-width: 1101px)').addEventListener('change', (e) => { if (e.matches) setOpen(false); });
}

/* ── VISIONNEUSE DE LA GALERIE ──────────────────────────────────────────────
   Les données viennent des attributs data-* (jamais de chaînes dans onclick). */
function initLightbox() {
  const backdrop = document.getElementById('lb-backdrop');
  if (!backdrop) return;
  const img = document.getElementById('lb-img');
  const title = document.getElementById('lb-title');
  const desc = document.getElementById('lb-desc');
  const count = document.getElementById('lb-count');
  const closeBtn = backdrop.querySelector('.lb-close');
  const prevBtn = backdrop.querySelector('.lb-prev');
  const nextBtn = backdrop.querySelector('.lb-next');
  const items = [...document.querySelectorAll('.galerie-item[data-src]')];
  let index = 0, lastTrigger = null;

  const fill = (i) => {
    const item = items[i];
    img.src = item.dataset.src;
    img.alt = item.dataset.title || '';
    title.textContent = item.dataset.title || '';
    desc.textContent = item.dataset.desc || '';
    count.textContent = items.length > 1 ? `${String(i + 1).padStart(2, '0')} / ${String(items.length).padStart(2, '0')}` : '';
  };
  // Changement de photo : fondu court (DESIGN.md §6.12), instantané si animations réduites
  const show = (i) => {
    index = (i + items.length) % items.length;
    if (reduceMotion.matches || !backdrop.classList.contains('open')) { fill(index); return; }
    img.classList.add('is-changing');
    setTimeout(() => { fill(index); img.classList.remove('is-changing'); }, 180);
  };
  const open = (item) => {
    lastTrigger = item;
    fill(index = items.indexOf(item));
    prevBtn.hidden = nextBtn.hidden = items.length < 2;
    backdrop.classList.add('open');
    backdrop.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  };
  const close = () => {
    if (!backdrop.classList.contains('open')) return;
    backdrop.classList.remove('open');
    backdrop.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    lastTrigger?.focus();
  };

  items.forEach((item) => {
    item.addEventListener('click', () => open(item));
    item.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(item); }
    });
  });
  closeBtn.addEventListener('click', close);
  prevBtn.addEventListener('click', () => show(index - 1));
  nextBtn.addEventListener('click', () => show(index + 1));
  backdrop.addEventListener('click', (e) => { if (e.target === backdrop) close(); });

  document.addEventListener('keydown', (e) => {
    if (!backdrop.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') show(index - 1);
    else if (e.key === 'ArrowRight') show(index + 1);
    else if (e.key === 'Tab') {                    // le focus reste dans la visionneuse
      const f = [...backdrop.querySelectorAll('button:not([hidden])')];
      const first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // Balayage au doigt (DESIGN.md §8) : gauche = suivante, droite = précédente
  let x0 = null, y0 = 0;
  const stage = backdrop.querySelector('.lb-stage');
  stage.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
  stage.addEventListener('touchend', (e) => {
    if (x0 === null) return;
    const dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(index + (dx < 0 ? 1 : -1));
    x0 = null;
  });
}

/* ── Halo qui suit la souris sur les cartes [data-spotlight] (DESIGN.md §6.3) ── */
function initSpotlight() {
  if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  document.querySelectorAll('[data-spotlight]').forEach((card) => {
    card.addEventListener('pointermove', (e) => {
      const r = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - r.left}px`);
      card.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
  });
}

/* ── Retour en haut (DESIGN.md §6.15) : visible après 600 px, anneau = progression ── */
/* Grand mot du pied de page : tracé à l’arrivée + lueur qui suit la souris (DESIGN.md §6.13) */
function initWordmark() {
  const wm = document.querySelector('[data-wordmark]');
  if (!wm) return;
  const svg = wm.querySelector('svg');
  const spot = wm.querySelector('#fwm-spot');
  new IntersectionObserver((entries, obs) => {
    if (entries[0].isIntersecting) { wm.classList.add('is-drawn'); obs.disconnect(); }
  }, { threshold: 0.25 }).observe(wm);
  if (reduceMotion.matches || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  const footer = wm.closest('footer');
  let raf = 0, tx = 820, ty = 140, x = 820, y = 140;
  const tick = () => {
    x += (tx - x) * 0.12; y += (ty - y) * 0.12;
    spot.setAttribute('cx', x.toFixed(1)); spot.setAttribute('cy', y.toFixed(1));
    raf = (Math.abs(tx - x) > 0.5 || Math.abs(ty - y) > 0.5) ? requestAnimationFrame(tick) : 0;
  };
  const go = () => { if (!raf) raf = requestAnimationFrame(tick); };
  footer.addEventListener('pointermove', (e) => {
    const r = svg.getBoundingClientRect();
    tx = (e.clientX - r.left) / r.width * 1200;
    ty = (e.clientY - r.top) / r.height * 230;
    go();
  });
  footer.addEventListener('pointerleave', () => { tx = 820; ty = 140; go(); });
}

function initToTop() {
  const btn = document.getElementById('to-top');
  if (!btn) return;
  let ticking = false;
  const update = () => {
    const y = window.scrollY;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    btn.classList.toggle('is-visible', y > 600);
    btn.style.setProperty('--progress', max > 0 ? Math.min(1, y / max).toFixed(3) : 0);
    ticking = false;
  };
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
    document.querySelector('.site-nav a')?.focus({ preventScroll: true });
  });
  update();
}

initReveal();
initRotator();
initCounters();
initOpenStatus();
initNav();
initLightbox();
initSpotlight();
initToTop();
initWordmark();
initConstellation();
initFestive();

// Signale au <head> que le script a bien démarré (voir le filet de sécurité).
window.__tiReady = true;
