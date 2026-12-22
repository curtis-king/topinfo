/**
 * Pages de connexion : constellation dans le panneau de marque (même effet que la
 * section Services du site), bouton « afficher le mot de passe », état d'envoi.
 */
import { initConstellation } from './constellation.js';

initConstellation();

// Afficher / masquer le mot de passe
document.querySelectorAll('[data-pass-toggle]').forEach((btn) => {
  const input = document.getElementById(btn.getAttribute('aria-controls'));
  if (!input) return;
  btn.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', String(show));
    btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    btn.querySelector('[data-eye]').hidden = show;
    btn.querySelector('[data-eye-off]').hidden = !show;
    input.focus();
  });
});

// Bouton « Se connecter » : état d'envoi (évite le double clic)
document.querySelectorAll('form[data-auth-form]').forEach((form) => {
  form.addEventListener('submit', () => {
    const btn = form.querySelector('.auth-submit');
    if (!btn) return;
    btn.classList.add('is-loading');
    btn.setAttribute('aria-busy', 'true');
    const label = btn.querySelector('[data-label]');
    if (label) label.textContent = label.dataset.loading || 'Connexion…';
  });
});

// Touche Entrée : elle valide toujours le formulaire, y compris quand le focus est sur
// le bouton « afficher le mot de passe » (la barre d'espace, elle, l'active toujours).
document.querySelectorAll('form[data-auth-form]').forEach((form) => {
  form.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' || e.isComposing) return;
    if (!e.target.closest('[data-pass-toggle]')) return; // ailleurs : comportement normal du navigateur
    e.preventDefault();
    form.requestSubmit();
  });
});
