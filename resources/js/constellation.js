/**
 * Constellation — fond animé de la section Services (DESIGN.md §6.3, essai).
 * Des points dérivent lentement et se relient par des lignes quand ils sont proches ;
 * le curseur attire légèrement les points voisins et se relie à eux.
 * Pour revenir en arrière : retirer l'attribut data-constellation de la section.
 */
const LINK = 130;      // distance max (px) pour relier deux points
const CURSOR = 190;    // rayon d'influence du curseur
const COLOR = '147, 197, 253'; // --ti-accent-dark

export function initConstellation() {
  const section = document.querySelector('[data-constellation]');
  if (!section) return;

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  const canvas = document.createElement('canvas');
  canvas.className = 'constellation';
  canvas.setAttribute('aria-hidden', 'true');
  section.prepend(canvas);
  section.classList.add('has-constellation');
  const ctx = canvas.getContext('2d');

  let w = 0, h = 0, dpr = 1, points = [], raf = 0, visible = false;
  const mouse = { x: -9999, y: -9999, on: false };

  function resize() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = section.clientWidth; h = section.clientHeight;
    canvas.width = w * dpr; canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.min(finePointer ? 110 : 45, Math.round((w * h) / 14000));
    points = Array.from({ length: n }, () => ({
      x: Math.random() * w, y: Math.random() * h,
      vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35,
      r: Math.random() * 1.4 + .8,
    }));
  }

  function step() {
    ctx.clearRect(0, 0, w, h);
    for (const p of points) {
      if (!reduce) {
        p.x += p.vx; p.y += p.vy;
        if (p.x < 0 || p.x > w) p.vx *= -1;
        if (p.y < 0 || p.y > h) p.vy *= -1;
        if (mouse.on) {                        // légère attraction vers le curseur
          const dx = mouse.x - p.x, dy = mouse.y - p.y, d = Math.hypot(dx, dy);
          if (d < CURSOR && d > 1) { p.x += dx / d * .25; p.y += dy / d * .25; }
        }
      }
    }
    // lignes entre points proches
    for (let i = 0; i < points.length; i++) {
      const a = points[i];
      for (let j = i + 1; j < points.length; j++) {
        const b = points[j], d = Math.hypot(a.x - b.x, a.y - b.y);
        if (d < LINK) {
          ctx.strokeStyle = `rgba(${COLOR}, ${(1 - d / LINK) * .22})`;
          ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
        }
      }
      // lignes vers le curseur, plus visibles
      if (mouse.on) {
        const d = Math.hypot(a.x - mouse.x, a.y - mouse.y);
        if (d < CURSOR) {
          ctx.strokeStyle = `rgba(${COLOR}, ${(1 - d / CURSOR) * .55})`;
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke();
        }
      }
    }
    for (const p of points) {
      const near = mouse.on && Math.hypot(p.x - mouse.x, p.y - mouse.y) < CURSOR;
      ctx.fillStyle = `rgba(${COLOR}, ${near ? .95 : .55})`;
      ctx.beginPath(); ctx.arc(p.x, p.y, near ? p.r + .6 : p.r, 0, Math.PI * 2); ctx.fill();
    }
    raf = (!reduce && visible && !document.hidden) ? requestAnimationFrame(step) : 0;
  }

  const start = () => { if (!raf) raf = requestAnimationFrame(step); };

  if (finePointer) {
    section.addEventListener('pointermove', (e) => {
      const r = section.getBoundingClientRect();
      mouse.x = e.clientX - r.left; mouse.y = e.clientY - r.top; mouse.on = true;
      if (reduce) step();
    });
    section.addEventListener('pointerleave', () => { mouse.on = false; if (reduce) step(); });
  }

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) start();
  }).observe(section);
  document.addEventListener('visibilitychange', () => { if (!document.hidden && visible) start(); });

  let t;
  new ResizeObserver(() => { clearTimeout(t); t = setTimeout(() => { resize(); step(); }, 150); }).observe(section);
  resize(); step();
}
