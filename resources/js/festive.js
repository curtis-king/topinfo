/* ==========================================================================
   TOP INFO — Décorations de fin d'année (DESIGN.md §7.5)
   - Noël       : 1er → 31 décembre  (neige, guirlande, message)
   - Nouvel an  : 1er → 10 janvier   (confettis à l'arrivée, étincelles dorées)
   La date est celle du visiteur : « Bonne année » apparaît à minuit chez lui.
   Aperçu : ?fete=noel | ?fete=nouvel-an | ?fete=aucune
   Le passage d'une saison à l'autre est automatique (aucun bouton).
   « Réduire les animations » ne garde que le décor fixe et le message.
   ========================================================================== */

const SEASONS = {
  noel: { from: [12, 1], to: [12, 31] },
  'nouvel-an': { from: [1, 1], to: [1, 10] },
};

const THEMES = {
  noel: {
    message: () => 'Joyeuses fêtes de fin d\u2019année !',
    short: () => 'Joyeuses fêtes !',
    bulbs: ['#EF4444', '#22C55E', '#F59E0B', '#60A5FA'],
  },
  'nouvel-an': {
    message: (y) => `Bonne année ${y} à tous nos clients !`,
    short: (y) => `Bonne année ${y} !`,
    bulbs: ['#F59E0B', '#FCD34D', '#FFFFFF', '#FBBF24'],
  },
};

const ICONS = {
  noel: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20M4.9 6.5l14.2 11M19.1 6.5 4.9 17.5"/><path d="m9 3 3 2 3-2M9 21l3-2 3 2M3.3 9.6l3.5.6-1.2 3.3M20.7 14.4l-3.5-.6 1.2-3.3M3.3 14.4l3.5-.6-1.2-3.3M20.7 9.6l-3.5.6 1.2 3.3"/></svg>',
  'nouvel-an': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.8L20 10l-5 3.9L16.6 20 12 16.6 7.4 20 9 13.9 4 10l6.1-1.2z"/></svg>',
};

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function currentSeason(now = new Date()) {
  const forced = new URLSearchParams(location.search).get('fete');
  if (forced === 'aucune') return null;
  if (forced && SEASONS[forced]) return forced;
  const m = now.getMonth() + 1;
  const d = now.getDate();
  for (const [name, { from, to }] of Object.entries(SEASONS)) {
    const afterStart = m > from[0] || (m === from[0] && d >= from[1]);
    const beforeEnd = m < to[0] || (m === to[0] && d <= to[1]);
    if (afterStart && beforeEnd) return name;
  }
  return null;
}

/* ── Message dans la barre utilitaire ───────────────────────────────────── */
function addMessage(season, theme, year) {
  const inner = document.querySelector('.topbar-inner');
  if (!inner) return null;
  const el = document.createElement('div');
  el.className = 'topbar-festive';
  el.innerHTML = `${ICONS[season]}<span class="tf-long"></span><span class="tf-short"></span>`;
  el.querySelector('.tf-long').textContent = theme.message(year);
  el.querySelector('.tf-short').textContent = theme.short(year);
  inner.insertBefore(el, inner.children[1] || null);
  return el;
}

/* ── Guirlande lumineuse sous la barre de navigation ────────────────────── */
function addGarland(theme) {
  const nav = document.getElementById('site-nav');
  if (!nav) return null;
  const garland = document.createElement('div');
  garland.className = 'festive-garland';
  garland.setAttribute('aria-hidden', 'true');
  nav.appendChild(garland);

  const SPACING = 46;
  const SAG = 7;
  const build = () => {
    const w = nav.clientWidth;
    const n = Math.max(6, Math.round(w / SPACING));
    const step = w / n;
    let path = 'M0 2';
    let bulbs = '';
    for (let i = 0; i < n; i++) {
      const x0 = i * step;
      const x1 = x0 + step;
      path += ` Q${x0 + step / 2} ${2 + SAG * 2} ${x1} 2`;
      const bx = x0 + step / 2;
      const color = theme.bulbs[i % theme.bulbs.length];
      const delay = ((i * 0.37) % 2.4).toFixed(2);
      bulbs += `<span class="fg-bulb" style="left:${bx}px;--c:${color};--d:-${delay}s"></span>`;
    }
    garland.innerHTML = `<svg class="fg-wire" width="${w}" height="20" viewBox="0 0 ${w} 20" preserveAspectRatio="none"><path d="${path}"/></svg>${bulbs}`;
  };
  build();
  let t;
  window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(build, 150); });
  return garland;
}

/* ── Toile animée (neige ou étincelles) dans le hero ────────────────────── */
function addHeroCanvas(season, selector = '.hero') {
  const hero = document.querySelector(selector);   // .hero ou .site-footer
  if (!hero) return null;
  const canvas = document.createElement('canvas');
  canvas.className = 'festive-canvas';
  canvas.setAttribute('aria-hidden', 'true');
  hero.appendChild(canvas);
  const ctx = canvas.getContext('2d');
  let w = 0;
  let h = 0;
  let dpr = 1;
  let particles = [];
  let raf = null;
  let visible = true;

  const make = () => {
    const count = season === 'noel' ? Math.min(90, Math.round(w / 16)) : Math.min(60, Math.round(w / 24));
    particles = Array.from({ length: count }, () => spawn(true));
  };
  const spawn = (anywhere) => (season === 'noel'
    ? { x: Math.random() * w, y: anywhere ? Math.random() * h : -6, r: 1 + Math.random() * 2.4, vy: 0.35 + Math.random() * 0.9, phase: Math.random() * Math.PI * 2, sway: 0.3 + Math.random() * 0.6, a: 0.45 + Math.random() * 0.45 }
    : { x: Math.random() * w, y: Math.random() * h, r: 0.8 + Math.random() * 1.8, phase: Math.random() * Math.PI * 2, speed: 0.015 + Math.random() * 0.03, vy: 0.1 + Math.random() * 0.25 });

  const resize = () => {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = hero.clientWidth;
    h = hero.clientHeight;
    canvas.width = w * dpr;
    canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    make();
  };

  const drawSnow = () => {
    ctx.fillStyle = '#fff';
    for (const p of particles) {
      p.phase += 0.01;
      p.y += p.vy;
      p.x += Math.sin(p.phase) * p.sway;
      if (p.y > h + 6) Object.assign(p, spawn(false));
      ctx.globalAlpha = p.a;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    }
  };
  const drawSparkles = () => {
    for (const p of particles) {
      p.phase += p.speed;
      p.y -= p.vy;
      if (p.y < -6) { p.y = h + 6; p.x = Math.random() * w; }
      const a = (Math.sin(p.phase) + 1) / 2;
      const s = p.r * (1.6 + a * 2.2);
      ctx.globalAlpha = 0.25 + a * 0.75;
      ctx.fillStyle = a > 0.7 ? '#FFF7D6' : '#FCD34D';
      // étoile à 4 branches
      ctx.beginPath();
      ctx.moveTo(p.x, p.y - s);
      ctx.quadraticCurveTo(p.x, p.y, p.x + s, p.y);
      ctx.quadraticCurveTo(p.x, p.y, p.x, p.y + s);
      ctx.quadraticCurveTo(p.x, p.y, p.x - s, p.y);
      ctx.quadraticCurveTo(p.x, p.y, p.x, p.y - s);
      ctx.fill();
    }
  };

  const frame = () => {
    ctx.clearRect(0, 0, w, h);
    (season === 'noel' ? drawSnow : drawSparkles)();
    ctx.globalAlpha = 1;
    raf = requestAnimationFrame(frame);
  };
  const play = () => { if (!raf && visible && !document.hidden) raf = requestAnimationFrame(frame); };
  const pause = () => { cancelAnimationFrame(raf); raf = null; };

  resize();
  let t;
  window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(resize, 150); });
  // On n'anime que si le hero est à l'écran et l'onglet visible (batterie, CPU).
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; visible ? play() : pause(); }).observe(hero);
  document.addEventListener('visibilitychange', () => (document.hidden ? pause() : play()));
  play();

  return { el: canvas, stop: () => { pause(); canvas.remove(); } };
}

/* ── Neige posée sur le bord haut du pied de page (Noël) ─────────────────── */
function addSnowcap() {
  const footer = document.querySelector('.site-footer');
  if (!footer) return;
  const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
  svg.setAttribute('class', 'footer-snowcap');
  svg.setAttribute('viewBox', '0 0 1200 14');
  svg.setAttribute('preserveAspectRatio', 'none');
  svg.setAttribute('aria-hidden', 'true');
  // bord ondulé irrégulier : petites congères
  let d = 'M0 0 H1200 V5';
  for (let x = 1200; x > 0; x -= 40) {
    const y = 6 + ((x * 7) % 9);
    d += ` Q${x - 20} ${y + 4} ${x - 40} ${5 + ((x * 3) % 4)}`;
  }
  svg.innerHTML = `<path d="${d} Z" fill="currentColor"/>`;
  footer.prepend(svg);
}

/* ── Confettis à l'arrivée (Nouvel an, une fois par visite) ─────────────── */
function burstConfetti() {
  if (sessionStorage.getItem('ti-confetti-done')) return;
  sessionStorage.setItem('ti-confetti-done', '1');

  const canvas = document.createElement('canvas');
  canvas.className = 'festive-confetti';
  canvas.setAttribute('aria-hidden', 'true');
  document.body.appendChild(canvas);
  const ctx = canvas.getContext('2d');
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const w = window.innerWidth;
  const h = window.innerHeight;
  canvas.width = w * dpr;
  canvas.height = h * dpr;
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

  const colors = ['#F59E0B', '#FCD34D', '#2563EB', '#60A5FA', '#FFFFFF', '#1E7A3C'];
  const count = Math.min(160, Math.round(w / 8));
  const parts = Array.from({ length: count }, (_, i) => {
    const fromLeft = i % 2 === 0;
    const angle = (fromLeft ? -60 : -120) + (Math.random() * 30 - 15);
    const speed = 9 + Math.random() * 7;
    return {
      x: fromLeft ? 0 : w, y: h * 0.75,
      vx: Math.cos((angle * Math.PI) / 180) * speed,
      vy: Math.sin((angle * Math.PI) / 180) * speed,
      size: 5 + Math.random() * 6, rot: Math.random() * 360, vr: Math.random() * 12 - 6,
      color: colors[i % colors.length], shape: Math.random() > 0.5 ? 'rect' : 'circle',
    };
  });

  const start = performance.now();
  const DURATION = 3600;
  const frame = (now) => {
    const t = now - start;
    ctx.clearRect(0, 0, w, h);
    ctx.globalAlpha = t > DURATION - 800 ? Math.max(0, (DURATION - t) / 800) : 1;
    for (const p of parts) {
      p.vy += 0.28;  // gravité
      p.vx *= 0.985; // frottement de l'air
      p.x += p.vx;
      p.y += p.vy;
      p.rot += p.vr;
      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate((p.rot * Math.PI) / 180);
      ctx.fillStyle = p.color;
      if (p.shape === 'rect') ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
      else { ctx.beginPath(); ctx.arc(0, 0, p.size / 3, 0, Math.PI * 2); ctx.fill(); }
      ctx.restore();
    }
    if (t < DURATION) requestAnimationFrame(frame);
    else canvas.remove();
  };
  requestAnimationFrame(frame);
}

export function initFestive() {
  const season = currentSeason();
  if (!season) return;
  const theme = THEMES[season];
  const now = new Date();
  // En aperçu « nouvel-an » en décembre, on affiche l'année qui arrive.
  const year = now.getFullYear() + (season === 'nouvel-an' && now.getMonth() === 11 ? 1 : 0);
  document.documentElement.dataset.festive = season;

  addMessage(season, theme, year);
  addGarland(theme);
  if (season === 'noel') addSnowcap();
  // « Réduire les animations » : on garde le message et la guirlande fixe.
  if (!reduceMotion.matches) {
    addHeroCanvas(season, '.hero, .s-hero');   // accueil ou page SFEC
    addHeroCanvas(season, '.site-footer');
    if (season === 'nouvel-an') burstConfetti();
  }
}
