(() => {
    'use strict';

    const boutonMenu = document.querySelector('.menu-burger');
    const liensNavigation = document.querySelector('.navigation ul');

    if (boutonMenu && liensNavigation) {
        boutonMenu.addEventListener('click', () => {
            const menuOuvert = liensNavigation.classList.toggle('menu-ouvert');
            boutonMenu.setAttribute('aria-expanded', String(menuOuvert));
            boutonMenu.setAttribute('aria-label', menuOuvert ? 'Fermer le menu' : 'Ouvrir le menu');
        });

        liensNavigation.querySelectorAll('a').forEach((lien) => {
            lien.addEventListener('click', () => {
                liensNavigation.classList.remove('menu-ouvert');
                boutonMenu.setAttribute('aria-expanded', 'false');
                boutonMenu.setAttribute('aria-label', 'Ouvrir le menu');
            });
        });
    }

    const curseurPrix = document.getElementById('prix_max');
    const affichagePrix = document.getElementById('prix_max_affiche');

    if (curseurPrix && affichagePrix) {
        const afficherPrix = () => {
            affichagePrix.value = `${Number(curseurPrix.value).toLocaleString('fr-FR')} FCFA`;
            affichagePrix.textContent = affichagePrix.value;
        };

        curseurPrix.addEventListener('input', afficherPrix);
        afficherPrix();
    }

    document.querySelector('[data-reinitialiser-filtres]')?.addEventListener('click', () => {
        window.location.href = 'annonces.php';
    });

    const elementsAuDefilement = document.querySelectorAll('main section:not(.hero), .logement, .detail-produit');
    const animationsReduites = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!animationsReduites && 'IntersectionObserver' in window) {
        const observateurDefilement = new IntersectionObserver((entrees, observateur) => {
            entrees.forEach((entree) => {
                if (entree.isIntersecting) {
                    entree.target.classList.add('apparition-visible');
                    observateur.unobserve(entree.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px',
        });

        elementsAuDefilement.forEach((element, index) => {
            element.classList.add('apparition-defilement');
            element.style.setProperty('--delai-apparition', `${(index % 4) * 75}ms`);
            observateurDefilement.observe(element);
        });
    }

    const photoPrincipale = document.querySelector('.photo-principale');

    if (photoPrincipale) {
        document.querySelectorAll('.vignette-bien').forEach((vignette) => {
            vignette.addEventListener('click', () => {
                photoPrincipale.src = vignette.dataset.photo;
                photoPrincipale.alt = vignette.dataset.description;

                document.querySelectorAll('.vignette-bien').forEach((autreVignette) => {
                    const vignetteActive = autreVignette === vignette;
                    autreVignette.classList.toggle('vignette-active', vignetteActive);
                    autreVignette.setAttribute('aria-pressed', String(vignetteActive));
                });
            });
        });
    }

    const pageAnnonces = document.querySelector('.page-annonces');
    const requetesMobiles = window.matchMedia('(max-width: 782px)');

    if (pageAnnonces) {
        const logements = [...pageAnnonces.querySelectorAll('.catalogue .logement')];
        const paginationOrdinateur = pageAnnonces.querySelector('.pagination');
        const paginationMobile = pageAnnonces.querySelector('.pagination-mobile');
        let nombreParListe = requetesMobiles.matches ? 3 : 6;
        let numeroListe = 1;

        const afficherLogements = (nouveauNumero = numeroListe) => {
            const nombreListes = Math.max(1, Math.ceil(logements.length / nombreParListe));
            numeroListe = Math.min(Math.max(1, nouveauNumero), nombreListes);
            const premierLogement = (numeroListe - 1) * nombreParListe;

            logements.forEach((logement, index) => {
                logement.hidden = index < premierLogement || index >= premierLogement + nombreParListe;
            });

            const paginationActive = requetesMobiles.matches ? paginationMobile : paginationOrdinateur;
            [paginationOrdinateur, paginationMobile].forEach((pagination) => {
                if (!pagination) return;

                pagination.querySelectorAll('[data-page]').forEach((bouton) => {
                    const estActif = pagination === paginationActive && Number(bouton.dataset.page) === numeroListe;
                    bouton.classList.toggle('page-active', estActif);
                    if (estActif) bouton.setAttribute('aria-current', 'page');
                    else bouton.removeAttribute('aria-current');
                });
            });
        };

        [paginationOrdinateur, paginationMobile].forEach((pagination) => {
            pagination?.querySelectorAll('[data-page]').forEach((bouton) => {
                bouton.addEventListener('click', () => afficherLogements(Number(bouton.dataset.page)));
            });
        });

        afficherLogements(1);
        requetesMobiles.addEventListener('change', (evenement) => {
            const premierLogementVisible = (numeroListe - 1) * nombreParListe;
            nombreParListe = evenement.matches ? 3 : 6;
            afficherLogements(Math.floor(premierLogementVisible / nombreParListe) + 1);
        });
    }
})();
