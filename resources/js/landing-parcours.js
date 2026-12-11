/*
 * Section « Le parcours fiscal » : révélations au défilement et fil conducteur.
 * Voir docs/refonte_section_parcours_fiscal.md.
 *
 * Principes :
 * - le contenu est lisible par défaut ; les états de départ ne sont posés qu'à
 *   l'initialisation de chaque animation (aucun masquage préalable en CSS) ;
 * - pas d'épinglage : le défilement reste libre ; seules la ligne et le curseur
 *   suivent le scroll (scrub), les scènes se révèlent une seule fois ;
 * - l'étape active est celle dont le marqueur a franchi la ligne de lecture
 *   (60 % de la hauteur d'écran), exactement là où se trouve le curseur ;
 * - prefers-reduced-motion : aucune animation, toutes les étapes accentuées.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const PROPS_ENTREE = 'transform,opacity,visibility';
const LIGNE_LECTURE = '60%';

export function animerParcours() {
    const section = document.querySelector('[data-parcours]');
    if (!section) return;

    const tous = (cle, racine = section) => [...racine.querySelectorAll(`[data-p="${cle}"]`)];
    const un = (cle, racine = section) => racine.querySelector(`[data-p="${cle}"]`);
    const visu = (cle, racine) => [...racine.querySelectorAll(`[data-v="${cle}"]`)];
    const unefois = (trigger, start) => ({ trigger, start, once: true });

    const mm = gsap.matchMedia();

    mm.add(
        { large: '(min-width: 861px)', reduit: '(prefers-reduced-motion: reduce)' },
        (ctx) => {
            const { large, reduit } = ctx.conditions;
            if (reduit) return undefined;

            section.classList.add('is-anime');
            const k = large ? 1 : 0.55; // amplitude des déplacements

            /* ---------- Zone 1 : introduction ---------- */
            const intro = section.querySelector('[data-parcours-intro]');
            const titre = intro.querySelector('.lp-parcours__titre');
            titre.classList.add('is-masque');

            gsap.timeline({ defaults: { ease: 'power3.out' }, scrollTrigger: unefois(intro, 'top 78%') })
                .from(un('kicker', intro), { autoAlpha: 0, y: 18 * k, duration: 0.6, clearProps: PROPS_ENTREE })
                .from(
                    tous('titre-ligne', intro),
                    {
                        yPercent: 120,
                        autoAlpha: 0,
                        duration: 0.85,
                        stagger: 0.14,
                        clearProps: PROPS_ENTREE,
                        onComplete: () => titre.classList.remove('is-masque'),
                    },
                    0.1,
                )
                .from(tous('intro-texte', intro), { autoAlpha: 0, y: 16 * k, duration: 0.7, stagger: 0.12, clearProps: PROPS_ENTREE }, 0.45)
                .from(un('trait', intro), { scaleX: 0, transformOrigin: '0% 50%', duration: 1.2, ease: 'power2.inOut', clearProps: 'transform' }, 0.55);

            /* ---------- Zone 2 : fil conducteur synchronisé au défilement ---------- */
            const liste = section.querySelector('[data-parcours-etapes]');
            const rail = un('rail');

            gsap.timeline({
                defaults: { ease: 'none' },
                scrollTrigger: {
                    trigger: liste,
                    start: `top ${LIGNE_LECTURE}`,
                    end: `bottom ${LIGNE_LECTURE}`,
                    scrub: 0.6,
                    invalidateOnRefresh: true,
                },
            })
                .fromTo(un('rail-actif'), { scaleY: 0 }, { scaleY: 1 }, 0)
                .fromTo(un('rail-curseur'), { y: 0 }, { y: () => rail.offsetHeight }, 0);

            /* ---------- Zone 2 : étapes ---------- */
            const etapes = tous('etape');

            etapes.forEach((etape, i) => {
                const marqueur = un('marqueur', etape);
                const suivant = etapes[i + 1] ? un('marqueur', etapes[i + 1]) : null;

                // État actif / parcouru selon la position du marqueur sur la ligne de lecture.
                ScrollTrigger.create({
                    trigger: marqueur,
                    start: `center ${LIGNE_LECTURE}`,
                    endTrigger: suivant || liste,
                    end: suivant ? `center ${LIGNE_LECTURE}` : `bottom ${LIGNE_LECTURE}`,
                    onToggle: (st) => etape.classList.toggle('is-active', st.isActive),
                    onLeave: () => etape.classList.add('is-parcourue'),
                    onEnterBack: () => etape.classList.remove('is-parcourue'),
                    onLeaveBack: () => etape.classList.remove('is-parcourue'),
                });
                // La dernière étape reste active une fois le parcours terminé.
                if (!suivant) {
                    ScrollTrigger.create({
                        trigger: liste,
                        start: `bottom ${LIGNE_LECTURE}`,
                        onEnter: () => etape.classList.add('is-active'),
                    });
                }

                // Révélation de la scène (une seule fois).
                const inverse = etape.classList.contains('lp-etape--inverse');
                const copie = un('copie', etape);
                const scene = un('visu', etape);

                const tl = gsap.timeline({ defaults: { ease: 'power3.out' }, scrollTrigger: unefois(etape, 'top 72%') });

                tl.from(copie.children, { autoAlpha: 0, y: 26 * k, duration: 0.7, stagger: 0.09, clearProps: PROPS_ENTREE })
                    .from(
                        scene,
                        {
                            autoAlpha: 0,
                            x: (large ? (inverse ? -36 : 36) : 0),
                            y: 20 * k,
                            scale: 0.97,
                            duration: 0.95,
                            clearProps: PROPS_ENTREE,
                        },
                        0.15,
                    );

                const choregraphie = SCENES[scene.dataset.visu];
                if (choregraphie) choregraphie(tl, scene, visu, k);
            });

            /* ---------- Zone 3 : garanties ---------- */
            const bande = section.querySelector('[data-parcours-garanties]');
            const items = tous('garantie', bande);
            const icones = items.map((it) => it.querySelector('svg'));
            const traits = icones.flatMap((svg) => preparerTrace(svg));

            gsap.timeline({ defaults: { ease: 'power3.out' }, scrollTrigger: unefois(bande, 'top 82%') })
                .from(un('garantie-kicker', bande), { autoAlpha: 0, y: 12 * k, duration: 0.5, clearProps: PROPS_ENTREE })
                .from(items.map((it) => it.querySelector('strong')), { autoAlpha: 0, y: 14 * k, duration: 0.55, stagger: 0.12, clearProps: PROPS_ENTREE }, 0.15)
                .from(items.map((it) => it.querySelector('span')), { autoAlpha: 0, y: 10 * k, duration: 0.55, stagger: 0.12, clearProps: PROPS_ENTREE }, 0.3)
                .to(traits, { strokeDashoffset: 0, duration: 0.9, stagger: 0.04, ease: 'power2.inOut' }, 0.05);

            return () => {
                section.classList.remove('is-anime');
                titre.classList.remove('is-masque');
                etapes.forEach((e) => e.classList.remove('is-active', 'is-parcourue'));
            };
        },
    );
}

/* ---------- Chorégraphies propres à chaque visualisation ---------- */
const SCENES = {
    // 01 : zones, repères, fiches puis liaisons entre repères et fiches.
    recensement(tl, scene, visu, k) {
        const liens = visu('lien', scene);
        gsap.set(liens, { strokeDasharray: '1 1.5', strokeDashoffset: 1.05 });

        tl.from(visu('zone', scene), { autoAlpha: 0, duration: 0.6, stagger: 0.08, ease: 'power1.out', clearProps: 'opacity,visibility' }, 0.45)
            .from(visu('pin', scene), { autoAlpha: 0, scale: 0.3, duration: 0.45, stagger: 0.12, ease: 'power2.out', clearProps: PROPS_ENTREE }, 0.7)
            .from(visu('fiche', scene), { autoAlpha: 0, x: 16 * k, duration: 0.55, stagger: 0.14, clearProps: PROPS_ENTREE }, 0.95)
            .to(liens, { strokeDashoffset: 0, duration: 0.7, stagger: 0.14, ease: 'power2.inOut' }, 1.15);
    },

    // 02 : paramètres ligne par ligne, barre de calcul, montant, avis en arrière-plan.
    emission(tl, scene, visu, k) {
        tl.from(visu('ligne', scene), { autoAlpha: 0, y: 8 * k, duration: 0.45, stagger: 0.1, clearProps: PROPS_ENTREE }, 0.5)
            .from(visu('barre', scene), { scaleX: 0, duration: 0.8, ease: 'power2.inOut', clearProps: 'transform' }, 1.0)
            .from(visu('montant', scene), { autoAlpha: 0, scale: 0.94, duration: 0.6, clearProps: PROPS_ENTREE }, 1.6)
            .from(visu('avis', scene), { autoAlpha: 0, y: 24 * k, duration: 0.8, clearProps: PROPS_ENTREE }, 1.75);
    },

    // 03 : quittance, lien émission → règlement, statut, solde, piste d'événements.
    recouvrement(tl, scene, visu, k) {
        const lien = visu('lien', scene);
        // Le lien est en pointillés : on le révèle par un masque d'échelle plutôt qu'au dashoffset.
        tl.from(visu('quittance', scene), { autoAlpha: 0, y: 18 * k, duration: 0.65, clearProps: PROPS_ENTREE }, 0.45)
            .from(visu('noeud', scene)[0], { autoAlpha: 0, x: -10 * k, duration: 0.45, clearProps: PROPS_ENTREE }, 0.75)
            .from(lien, { scaleY: 0, transformOrigin: '50% 0%', duration: 0.5, ease: 'power2.inOut', clearProps: 'transform' }, 0.95)
            .from(visu('noeud', scene)[1], { autoAlpha: 0, x: -10 * k, duration: 0.45, clearProps: PROPS_ENTREE }, 1.25)
            .from(visu('statut', scene), { autoAlpha: 0, scale: 0.9, duration: 0.45, clearProps: PROPS_ENTREE }, 1.5)
            .from(visu('solde', scene), { autoAlpha: 0, y: 8 * k, duration: 0.45, clearProps: PROPS_ENTREE }, 1.6)
            .from(visu('jauge', scene), { scaleX: 0, duration: 0.8, ease: 'power2.inOut', clearProps: 'transform' }, 1.7)
            .from(visu('evenement', scene), { autoAlpha: 0, x: -8 * k, duration: 0.45, stagger: 0.14, clearProps: PROPS_ENTREE }, 1.85);
    },
};

/* ---------- Utilitaires ---------- */

// Prépare les tracés d'une icône SVG pour un effet « dessiné » : longueur réelle
// de chaque forme (pas de valeur normalisée supposée), tracé masqué au départ.
function preparerTrace(svg) {
    if (!svg) return [];
    return [...svg.querySelectorAll('path, rect, circle, line, polyline')]
        .filter((f) => typeof f.getTotalLength === 'function')
        .map((forme) => {
            const longueur = Math.ceil(forme.getTotalLength()) + 1;
            gsap.set(forme, { strokeDasharray: longueur, strokeDashoffset: longueur });
            return forme;
        });
}
