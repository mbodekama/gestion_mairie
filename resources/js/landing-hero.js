/*
 * Hero de la page commerciale : « le cockpit fiscal prend vie ».
 * Chorégraphie GSAP (voir docs/cahier_animation_hero_regie_fiscale_locale.md).
 *
 * Principes :
 * - le contenu est visible par défaut ; GSAP ne pose les états de départ qu'au
 *   moment où la timeline est créée (le <head> masque brièvement les éléments
 *   [data-hero], avec un filet de sécurité à 2,5 s) ;
 * - les CTA restent cliquables dès le chargement (aucun blocage d'interaction) ;
 * - seuls transform, opacity et stroke-dashoffset sont animés ;
 * - prefers-reduced-motion : aucune animation, contenu affiché tel quel ;
 * - desktop / tablette-mobile : amplitudes, ordre et effets adaptés (gsap.matchMedia).
 */
import { gsap } from 'gsap';

const PROPS_ENTREE = 'transform,opacity,visibility';

export function animerHero() {
    const racine = document.documentElement;
    const liberer = () => racine.classList.remove('lp-hero-attente');

    const hero = document.querySelector('.lp-hero');
    if (!hero) {
        liberer();
        return;
    }

    const tous = (nom) => [...hero.querySelectorAll(`[data-hero="${nom}"]`)];
    const un = (nom) => hero.querySelector(`[data-hero="${nom}"]`);

    const titre = hero.querySelector('.lp-hero__titre');
    const visuel = hero.querySelector('[data-hero-visuel]');
    const scene = un('maquette');
    const ombre = un('ombre');
    const halo = un('halo');
    const pastilles = tous('pastille');
    const ctaPrincipal = hero.querySelector('[data-hero-magnetique]');
    const traits = [...tous('souligne'), ...tous('eclat'), ...tous('courbe')];

    // L'entrée ne se joue qu'une fois : un changement de point de rupture
    // (redimensionnement) réinstalle les effets sans rejouer la séquence.
    let entreeJouee = false;

    const mm = gsap.matchMedia();

    mm.add(
        {
            large: '(min-width: 961px)',
            etroit: '(max-width: 960px)',
            reduit: '(prefers-reduced-motion: reduce)',
            pointeurFin: '(hover: hover) and (pointer: fine)',
        },
        (ctx) => {
            const { large, reduit, pointeurFin } = ctx.conditions;

            if (reduit) {
                liberer();
                return undefined;
            }

            hero.classList.add('is-anime');
            const k = large ? 1 : 0.6; // amplitude des déplacements
            const nettoyages = [];
            const boucles = [];

            /* ---------- Traits dessinés à la main : prêts à être tracés ---------- */
            // Tiret de longueur 1 (pathLength="1") décalé au-delà du tracé : rien de visible,
            // pas même le point de la terminaison arrondie.
            gsap.set(traits, { strokeDasharray: '1 1.5', strokeDashoffset: 1.05, autoAlpha: 1 });

            /* ---------- Colonne de gauche ---------- */
            titre?.classList.add('is-masque');

            const tlTexte = gsap.timeline({
                defaults: { ease: 'power3.out' },
                onComplete: () => ctx.add(() => installerMagnetisme()),
            });

            tlTexte
                .from(un('badge'), { autoAlpha: 0, y: 16 * k, scale: 0.96, duration: 0.55, clearProps: PROPS_ENTREE }, 0.1)
                .from(
                    tous('titre-ligne'),
                    {
                        yPercent: 130,
                        autoAlpha: 0,
                        duration: 0.75,
                        stagger: 0.16,
                        clearProps: PROPS_ENTREE,
                        onComplete: () => titre?.classList.remove('is-masque'),
                    },
                    0.3,
                )
                .to(tous('souligne'), { strokeDashoffset: 0, duration: 0.75, stagger: 0.2, ease: 'power2.inOut' }, 0.95)
                .to(tous('eclat'), { strokeDashoffset: 0, duration: 0.6, ease: 'power2.out' }, 1.2)
                .from(un('description'), { autoAlpha: 0, y: 14 * k, duration: 0.65, clearProps: PROPS_ENTREE }, 1.0)
                .from(tous('cta'), { autoAlpha: 0, y: 10 * k, scale: 0.98, duration: 0.55, stagger: 0.1, clearProps: PROPS_ENTREE }, 1.2)
                .from(tous('preuve'), { autoAlpha: 0, x: -8 * k, duration: 0.45, stagger: 0.12, clearProps: PROPS_ENTREE }, 1.45)
                .from(
                    hero.querySelectorAll('[data-hero="preuve"] .lp-icone'),
                    { scale: 0.7, duration: 0.45, stagger: 0.12, ease: 'back.out(1.6)', clearProps: 'transform' },
                    1.45,
                );

            /* ---------- Maquette du tableau de bord ---------- */
            if (scene) gsap.set(scene, { transformPerspective: 1400, transformOrigin: '50% 50%' });

            const tlVisuel = gsap.timeline({
                defaults: { ease: 'power3.out' },
                paused: !large, // mobile : se joue quand la maquette entre dans l'écran
                onComplete: () => ctx.add(() => installerVieAmbiante()),
            });

            tlVisuel
                .from(halo, { autoAlpha: 0, scale: 0.9, duration: 1.2, ease: 'power2.out' }, 0)
                .from(
                    scene,
                    {
                        autoAlpha: 0,
                        x: large ? 44 : 0,
                        y: large ? 18 : 14,
                        scale: large ? 0.95 : 0.97,
                        rotationY: large ? -5 : 0,
                        duration: 1.05,
                    },
                    0.05,
                )
                .from(ombre, { autoAlpha: 0, scaleX: 0.7, duration: 1.05 }, 0.05)
                .from(pastilles, { autoAlpha: 0, y: 12 * k, scale: 0.94, duration: 0.55, stagger: 0.25 }, 0.85)
                .to(tous('courbe'), { strokeDashoffset: 0, duration: 1.4, ease: 'power2.inOut' }, 0.6);

            if (large) {
                // Démarre à 0,35 s, en parallèle du titre (cf. chronologie du cahier).
                tlVisuel.delay(0.3);
            } else {
                surEntreeDansEcran(visuel, () => tlVisuel.play(), nettoyages);
            }

            if (entreeJouee) {
                tlTexte.progress(1);
                tlVisuel.progress(1);
            }
            entreeJouee = true;

            // Les états de départ sont posés : on retire le masquage d'attente.
            liberer();

            /* ---------- Phase 2 : flottements, halo, profondeur ---------- */
            function installerVieAmbiante() {
                const flotte = (cible, vars) =>
                    boucles.push(gsap.to(cible, { ease: 'sine.inOut', yoyo: true, repeat: -1, ...vars }));

                flotte(scene, { y: -7 * k, duration: 4.2 });
                // L'ombre se resserre quand l'écran s'élève.
                flotte(ombre, { scaleX: 0.93, autoAlpha: 0.75, duration: 4.2 });
                // Pastilles déphasées : jamais synchronisées avec l'écran ni entre elles.
                pastilles.forEach((p, i) => flotte(p, { y: -4 * k, duration: 4 + i * 0.8, delay: 0.6 + i * 1.3 }));
                // Respiration lumineuse presque imperceptible.
                flotte(halo, { scale: 1.06, autoAlpha: 0.8, duration: 6.5 });

                pauserHorsEcran(hero, boucles, nettoyages);

                if (large && pointeurFin && visuel && scene) installerProfondeur();
            }

            // Inclinaison de ±2,5° maximum selon la position du pointeur (desktop uniquement).
            function installerProfondeur() {
                const versX = gsap.quickTo(scene, 'rotationX', { duration: 0.9, ease: 'power3.out' });
                const versY = gsap.quickTo(scene, 'rotationY', { duration: 0.9, ease: 'power3.out' });

                const bouger = (e) => {
                    const r = visuel.getBoundingClientRect();
                    const px = (e.clientX - r.left) / r.width - 0.5;
                    const py = (e.clientY - r.top) / r.height - 0.5;
                    versY(px * 5);
                    versX(-py * 4);
                };
                const repos = () => {
                    versX(0);
                    versY(0);
                };

                ecouter(visuel, 'pointermove', bouger, nettoyages);
                ecouter(visuel, 'pointerleave', repos, nettoyages);
            }

            // Bouton principal : attraction de 4 px maximum + élévation de 2 px (souris uniquement).
            function installerMagnetisme() {
                if (!large || !pointeurFin || !ctaPrincipal) return;

                const versX = gsap.quickTo(ctaPrincipal, 'x', { duration: 0.4, ease: 'power3.out' });
                const versY = gsap.quickTo(ctaPrincipal, 'y', { duration: 0.4, ease: 'power3.out' });
                const borne = gsap.utils.clamp(-4, 4);

                ecouter(
                    ctaPrincipal,
                    'pointermove',
                    (e) => {
                        const r = ctaPrincipal.getBoundingClientRect();
                        versX(borne((e.clientX - (r.left + r.width / 2)) * 0.12));
                        versY(borne((e.clientY - (r.top + r.height / 2)) * 0.2) - 2);
                    },
                    nettoyages,
                );
                ecouter(
                    ctaPrincipal,
                    'pointerleave',
                    () => {
                        versX(0);
                        versY(0);
                    },
                    nettoyages,
                );
            }

            // Nettoyage au changement de point de rupture (gsap.matchMedia revert les tweens).
            return () => {
                nettoyages.forEach((f) => f());
                hero.classList.remove('is-anime');
                titre?.classList.remove('is-masque');
            };
        },
    );
}

/* ---------- Utilitaires ---------- */

function ecouter(el, evt, fn, nettoyages) {
    el.addEventListener(evt, fn, { passive: true });
    nettoyages.push(() => el.removeEventListener(evt, fn));
}

function surEntreeDansEcran(el, rappel, nettoyages) {
    if (!el || !('IntersectionObserver' in window)) {
        rappel();
        return;
    }
    const obs = new IntersectionObserver(
        (entrees) => {
            if (!entrees.some((e) => e.isIntersecting)) return;
            obs.disconnect();
            rappel();
        },
        { threshold: 0.2 },
    );
    obs.observe(el);
    nettoyages.push(() => obs.disconnect());
}

// Les boucles infinies sont suspendues quand le hero sort de l'écran.
function pauserHorsEcran(el, boucles, nettoyages) {
    if (!('IntersectionObserver' in window)) return;
    const obs = new IntersectionObserver((entrees) => {
        const visible = entrees[entrees.length - 1].isIntersecting;
        boucles.forEach((t) => (visible ? t.resume() : t.pause()));
    });
    obs.observe(el);
    nettoyages.push(() => obs.disconnect());
}
