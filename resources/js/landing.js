/*
 * Page commerciale « Régie Fiscale Locale » — comportements légers.
 * - hero et parcours fiscal : chorégraphies GSAP (landing-hero.js, landing-parcours.js) ;
 * - navbar : fond au défilement, menu mobile, lien actif selon la section visible ;
 * - révélation des éléments [data-lp-reveal] à l'entrée dans l'écran.
 */
import { animerHero } from './landing-hero.js';
import { animerParcours } from './landing-parcours.js';

document.documentElement.classList.add('lp-js');

/* ---------- Hero : chorégraphie d'entrée (GSAP) ---------- */
animerHero();

/* ---------- Parcours fiscal : révélations au défilement (GSAP + ScrollTrigger) ---------- */
animerParcours();

const nav = document.querySelector('[data-lp-nav]');
const toggle = document.querySelector('[data-lp-nav-toggle]');
const menu = document.querySelector('[data-lp-nav-menu]');

/* ---------- Navbar : fond au défilement ---------- */
if (nav) {
    const majFond = () => nav.classList.toggle('is-scrolled', window.scrollY > 12);
    majFond();
    window.addEventListener('scroll', majFond, { passive: true });
}

/* ---------- Navbar : menu mobile ---------- */
if (toggle && menu) {
    const fermer = () => {
        menu.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Ouvrir le menu');
    };

    toggle.addEventListener('click', () => {
        const ouvert = menu.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(ouvert));
        toggle.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
    });

    menu.querySelectorAll('a').forEach((lien) => lien.addEventListener('click', fermer));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && fermer());
}

/* ---------- Navbar : lien actif selon la section visible ---------- */
const liensNav = [...document.querySelectorAll('.lp-nav__lien[href^="#"]')];
const sections = liensNav
    .map((lien) => document.querySelector(lien.getAttribute('href')))
    .filter(Boolean);

if ('IntersectionObserver' in window && sections.length) {
    const observateurSections = new IntersectionObserver(
        (entrees) => {
            entrees.forEach((entree) => {
                if (!entree.isIntersecting) return;
                liensNav.forEach((lien) =>
                    lien.classList.toggle('is-active', lien.getAttribute('href') === `#${entree.target.id}`),
                );
            });
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );
    sections.forEach((section) => observateurSections.observe(section));
}

/* ---------- Révélation au défilement ---------- */
const aReveler = document.querySelectorAll('[data-lp-reveal]');

if ('IntersectionObserver' in window) {
    const observateurReveal = new IntersectionObserver(
        (entrees, obs) => {
            entrees.forEach((entree) => {
                if (!entree.isIntersecting) return;
                entree.target.classList.add('is-visible');
                obs.unobserve(entree.target);
            });
        },
        { threshold: 0.15 },
    );
    aReveler.forEach((el) => observateurReveal.observe(el));
} else {
    aReveler.forEach((el) => el.classList.add('is-visible'));
}

/* ---------- Compteurs du bandeau de chiffres ---------- */
const reduireAnimations = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const compteurs = document.querySelectorAll('[data-lp-compteur]');

if (!reduireAnimations && 'IntersectionObserver' in window) {
    const formater = new Intl.NumberFormat('fr-FR');
    const animer = (el) => {
        const cible = Number(el.dataset.lpCompteur);
        const duree = 1200;
        const debut = performance.now();
        const pas = (t) => {
            const p = Math.min((t - debut) / duree, 1);
            const adouci = 1 - Math.pow(1 - p, 3);
            el.textContent = formater.format(Math.round(cible * adouci));
            if (p < 1) requestAnimationFrame(pas);
        };
        requestAnimationFrame(pas);
    };
    const observateurCompteurs = new IntersectionObserver(
        (entrees, obs) => {
            entrees.forEach((entree) => {
                if (!entree.isIntersecting) return;
                animer(entree.target);
                obs.unobserve(entree.target);
            });
        },
        { threshold: 0.6 },
    );
    compteurs.forEach((el) => observateurCompteurs.observe(el));
}

/* ---------- Formulaire de démo : focus sur le message (succès ou erreurs) au retour ---------- */
const aFocaliser = document.querySelector('[data-lp-focus]');
if (aFocaliser) {
    aFocaliser.focus({ preventScroll: true });
    const premiereErreur = document.querySelector('.lp-champ--erreur input, .lp-champ--erreur textarea');
    if (premiereErreur) premiereErreur.focus({ preventScroll: true });
}

/* Empêche le double envoi du formulaire. */
document.querySelectorAll('.lp-form').forEach((form) => {
    form.addEventListener('submit', () => {
        const bouton = form.querySelector('[type="submit"]');
        if (bouton) {
            bouton.disabled = true;
            bouton.setAttribute('aria-busy', 'true');
        }
    });
});
