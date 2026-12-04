<script>
(() => {
    'use strict';

    const dataEl = document.getElementById('demineur-data');
    const grilleEl = document.getElementById('grille');
    if (!dataEl || !grilleEl) return;

    const config = JSON.parse(dataEl.textContent);
    const grille = config.grille;
    const largeur = Number(config.largeur);
    const hauteur = Number(config.hauteur);
    const nbMines = Number(config.mines);
    const sections = Array.isArray(config.sections) ? config.sections : [];
    const tailleSection = Number(config.taille_section) || 5;
    const nbSections = Number(config.nb_sections) || sections.length;
    const nbTypes = Number(config.nb_types) || 4;
    const total = largeur * hauteur;
    const assetsBase = typeof config.assets_base === 'string' ? config.assets_base : '';
    const codeParams = config.code_params && typeof config.code_params === 'object'
        ? config.code_params
        : { mines: 97, index: 61, centre: 43, erreurs: 29, base: 7, mod: 1000 };

    const etat = {
        revelees: new Uint8Array(total),
        drapeaux: new Uint8Array(total),
        eligibles: new Uint8Array(total),
        nbRevelees: 0,
        nbDrapeaux: 0,
        minesRevelees: 0,
        commence: false,
        finie: false,
        chrono: 0,
        interval: null,
        modeDrapeau: false,
        appuiLong: null,
        dernierAppuiLong: 0,
        sectionsCompletees: new Set(),
        codesSaisis: ['', '', '', ''],
        erreurs: new Int16Array(nbSections),
        derniereCase: 0,
        pingouinCase: 0,
        pingouinDir: 'face',
        fissures: 0,
        sauvegardeActivee: false,
        partieResolue: false,
        verificationEnCours: false,
    };

    const cases = new Array(total);
    const contenus = new Array(total);
    const sectionsParIndex = new Array(nbSections);
    const cadresParIndex = new Array(nbSections);
    const sectionParCase = new Int16Array(total).fill(-1);

    for (const section of sections) {
        sectionsParIndex[section.index] = section;

        for (let dx = 0; dx < tailleSection; dx++) {
            for (let dy = 0; dy < tailleSection; dy++) {
                const x = section.x + dx;
                const y = section.y + dy;

                if (x >= 0 && x < largeur && y >= 0 && y < hauteur) {
                    sectionParCase[y * largeur + x] = section.index;
                }
            }
        }
    }

    const elMines = document.getElementById('mines-restantes');
    const elPileMalus = document.getElementById('pile-malus');
    const elJaugeMalus = document.getElementById('jauge-malus');
    const elPileBonus = document.getElementById('pile-bonus');
    const elJaugeBonus = document.getElementById('jauge-bonus');
    const lienAccueil = document.getElementById('retour-accueil');
    const elTemps = document.getElementById('temps');
    const elMessage = document.getElementById('message');
    const elFissures = document.getElementById('fissures');
    const elFissuresCompteur = document.getElementById('fissures-compteur');
    const elExplosion = document.getElementById('explosion');
    const elCadre = document.querySelector('.mine-cadre');
    const btnDrapeau = document.getElementById('mode-drapeau');
    const elPanneauCodes = document.getElementById('panneau-codes');
    const elFormCodes = document.getElementById('form-codes');
    const elCodesMessage = document.getElementById('codes-message');
    const elValiderCodes = document.getElementById('valider-codes');
    const elSectionsCompletes = document.getElementById('sections-completes');
    const elTypesComplets = document.getElementById('types-complets');
    const champsCodes = [...document.querySelectorAll('#form-codes input[data-code]')];

    let elPingouin = null;
    let imgPingouin = null;
    let pingouinFrame = 1;
    const spritesPingouin = [];
    let messageTimeout = null;
    let fileEvenements = Promise.resolve();
    let sauvegardeTimer = null;
    let sauvegardeEnCours = false;
    let sauvegardeEnAttente = false;
    let secousseTimer = null;

    const chemin = window.location.pathname;
    const baseApi = chemin.replace(/\/demineur(?:\/.*)?\/?$/, '/demineur/tableau');
    const urlEvenementPost = chemin.replace(/\/demineur(?:\/.*)?\/?$/, '/demineur/evenement');
    const urlEvenementGet = baseApi + '?evenement=';
    const urlSauvegarde = baseApi + '?sauvegarde=';
    const urlVerification = baseApi + '?verifier_codes=1';
    const urlBrickbreaker = chemin.replace(/\/demineur(?:\/.*)?\/?$/, '/brickbreaker');
    const urlNouvellePartie = window.location.pathname + '?nouvelle=1';

    const idx = (x, y) => y * largeur + x;
    const dedans = (x, y) => x >= 0 && x < largeur && y >= 0 && y < hauteur;
    // Orthogonaux : cases creusables à la main. Les 8 autour : cascade et clic sur un chiffre.
    const VOISINS_ORTHO = [[1, 0], [-1, 0], [0, 1], [0, -1]];
    const VOISINS_HUIT = [...VOISINS_ORTHO, [1, 1], [1, -1], [-1, 1], [-1, -1]];

    function encoderBits(bits) {
        const octets = new Uint8Array(Math.ceil(total / 8));

        for (let i = 0; i < total; i++) {
            if (bits[i]) octets[i >> 3] |= 1 << (i & 7);
        }

        let chaine = '';
        for (let i = 0; i < octets.length; i++) {
            chaine += String.fromCharCode(octets[i]);
        }

        return btoa(chaine);
    }

    function decoderBits(texte) {
        const bits = new Uint8Array(total);

        if (typeof texte !== 'string') return bits;

        let chaine;
        try {
            chaine = atob(texte);
        } catch (e) {
            return bits;
        }

        for (let i = 0; i < total; i++) {
            const octet = chaine.charCodeAt(i >> 3);
            if (Number.isNaN(octet)) break;
            if ((octet >> (i & 7)) & 1) bits[i] = 1;
        }

        return bits;
    }

    function envoyerEvenements(nombre) {
        if (nombre < 1) return;

        fileEvenements = fileEvenements.then(async () => {
            try {
                const reponse = await fetch(urlEvenementPost, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nombre }),
                    credentials: 'same-origin',
                });

                if (!reponse.ok) {
                    await fetch(urlEvenementGet + nombre + '&_=' + Date.now(), {
                        credentials: 'same-origin',
                        cache: 'no-store',
                    });
                }
            } catch (e) {
                // L'enregistrement ne doit jamais bloquer le jeu.
            }
        });
    }

    function construireEtatSauvegarde() {
        return {
            i: config.jeu_id,
            r: encoderBits(etat.revelees),
            d: encoderBits(etat.drapeaux),
            a: encoderBits(etat.eligibles),
            t: etat.chrono,
            c: etat.codesSaisis.slice(0, 4),
            e: Array.from(etat.erreurs),
            p: etat.derniereCase,
        };
    }

    function sauvegarder() {
        if (!etat.sauvegardeActivee || etat.partieResolue) return;

        if (sauvegardeEnCours) {
            sauvegardeEnAttente = true;
            return;
        }

        sauvegardeEnCours = true;
        const donnees = JSON.stringify(construireEtatSauvegarde());

        fetch(urlSauvegarde + encodeURIComponent(donnees), {
            credentials: 'same-origin',
            cache: 'no-store',
            keepalive: true,
        }).catch(() => {
            // Une sauvegarde ratée ne doit pas bloquer le jeu.
        }).finally(() => {
            sauvegardeEnCours = false;
            if (sauvegardeEnAttente) {
                sauvegardeEnAttente = false;
                sauvegarder();
            }
        });
    }

    function planifierSauvegarde(delai = 1200) {
        if (!etat.sauvegardeActivee || etat.partieResolue) return;

        window.clearTimeout(sauvegardeTimer);
        sauvegardeTimer = window.setTimeout(sauvegarder, delai);
    }

    // Envoie les derniers malus et la sauvegarde avant de quitter la page.
    async function quitterVers(url) {
        window.clearTimeout(sauvegardeTimer);

        const envoi = fileEvenements.then(() => {
            if (!etat.sauvegardeActivee || etat.partieResolue) return null;

            return fetch(urlSauvegarde + encodeURIComponent(JSON.stringify(construireEtatSauvegarde())), {
                credentials: 'same-origin',
                cache: 'no-store',
                keepalive: true,
            });
        }).catch(() => {});

        await Promise.race([envoi, new Promise((resoudre) => window.setTimeout(resoudre, 1500))]);
        window.location.href = url;
    }

    function afficherMessage(texte) {
        if (!elMessage) return;

        elMessage.textContent = texte;
        window.clearTimeout(messageTimeout);
        messageTimeout = window.setTimeout(() => {
            elMessage.textContent = '';
        }, 3400);
    }

    function afficherMessageCodes(texte, erreur = false) {
        if (!elCodesMessage) return;

        elCodesMessage.textContent = texte;
        elCodesMessage.classList.toggle('erreur', Boolean(erreur));
    }

    function remplirChampsCodes() {
        champsCodes.forEach((champ, index) => {
            champ.value = etat.codesSaisis[index] || '';
        });
    }

    function activerPanneauCodes(pret) {
        if (!elPanneauCodes) return;
        elPanneauCodes.classList.toggle('pret', Boolean(pret));
    }

    function classeTerrain(x, y) {
        const sectionIndex = sectionParCase[idx(x, y)];
        const bruit = (x * 37 + y * 61 + (sectionIndex + 1) * 19 + ((x * y) % 17)) % 100;

        if (bruit < 11) return 'terrain-roche';
        if (bruit < 40) return 'terrain-terre-2';
        if (bruit < 72) return 'terrain-terre-1';
        return 'terrain-terre-3';
    }

    function creerGrille() {
        const fragment = document.createDocumentFragment();

        for (let y = 0; y < hauteur; y++) {
            for (let x = 0; x < largeur; x++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'case ' + classeTerrain(x, y);
                btn.dataset.x = String(x);
                btn.dataset.y = String(y);
                btn.setAttribute('aria-label', `Case ${x + 1}, ${y + 1}`);

                const contenu = document.createElement('span');
                contenu.className = 'case-contenu';
                btn.appendChild(contenu);

                btn.addEventListener('click', () => clicGauche(x, y));
                btn.addEventListener('contextmenu', (e) => {
                    e.preventDefault();
                    basculerDrapeau(x, y);
                });
                btn.addEventListener('keydown', (e) => toucheCase(e, x, y));
                btn.addEventListener('pointerdown', (e) => demarrerAppuiLong(e, x, y));
                btn.addEventListener('pointerup', annulerAppuiLong);
                btn.addEventListener('pointerleave', annulerAppuiLong);
                btn.addEventListener('pointercancel', annulerAppuiLong);

                cases[idx(x, y)] = btn;
                contenus[idx(x, y)] = contenu;
                fragment.appendChild(btn);
            }
        }

        grilleEl.replaceChildren(fragment);
        creerCalqueSections();
        creerPingouin();
    }

    function creerCalqueSections() {
        const calque = document.createElement('div');
        calque.className = 'sections-calque';
        calque.setAttribute('aria-hidden', 'true');

        for (const section of sections) {
            const cadre = document.createElement('div');
            cadre.className = `section-cadre type-${section.type}`;
            cadre.style.gridColumn = `${section.x + 1} / span ${tailleSection}`;
            cadre.style.gridRow = `${section.y + 1} / span ${tailleSection}`;
            cadre.dataset.section = String(section.index);

            cadresParIndex[section.index] = cadre;
            calque.appendChild(cadre);
        }

        grilleEl.appendChild(calque);
    }

    function creerPingouin() {
        elPingouin = document.createElement('div');
        elPingouin.className = 'pingouin';
        elPingouin.setAttribute('aria-hidden', 'true');

        imgPingouin = document.createElement('img');
        imgPingouin.alt = '';
        imgPingouin.draggable = false;
        elPingouin.appendChild(imgPingouin);
        grilleEl.appendChild(elPingouin);

        for (const direction of ['face', 'dos', 'gauche', 'droite']) {
            for (const frame of [1, 2]) {
                const sprite = new Image();
                sprite.src = `${assetsBase}pingu_${direction}_${frame}.png`;
                spritesPingouin.push(sprite);
            }
        }

        window.setInterval(animerPingouin, 480);
        window.addEventListener('resize', () => placerPingouin(etat.pingouinCase, false));
    }

    function animerPingouin() {
        pingouinFrame = pingouinFrame === 1 ? 2 : 1;
        majSpritePingouin();
    }

    function majSpritePingouin() {
        if (!imgPingouin) return;

        const source = `${assetsBase}pingu_${etat.pingouinDir}_${pingouinFrame}.png`;
        if (imgPingouin.getAttribute('src') !== source) {
            imgPingouin.src = source;
        }
    }

    function placerPingouin(i, forceFace = false) {
        if (!elPingouin || !cases[i]) return;

        const x = i % largeur;
        const y = Math.floor(i / largeur);
        const precedent = etat.pingouinCase;
        let direction = etat.pingouinDir;

        if (forceFace) {
            direction = 'face';
        } else {
            const px = precedent % largeur;
            const py = Math.floor(precedent / largeur);
            const dx = x - px;
            const dy = y - py;

            if (dx !== 0 || dy !== 0) {
                if (Math.abs(dx) >= Math.abs(dy)) {
                    direction = dx > 0 ? 'droite' : 'gauche';
                } else {
                    direction = dy > 0 ? 'face' : 'dos';
                }
            }
        }

        etat.pingouinDir = direction;
        etat.pingouinCase = i;
        etat.derniereCase = i;

        const grilleRect = grilleEl.getBoundingClientRect();
        const caseRect = cases[i].getBoundingClientRect();
        // Petit et décalé dans le coin bas-droit, pour laisser le chiffre lisible.
        const taille = Math.max(8, caseRect.width * 0.65);

        elPingouin.style.width = `${taille}px`;
        elPingouin.style.height = `${taille}px`;
        elPingouin.style.left = `${caseRect.left - grilleRect.left - grilleEl.clientLeft + caseRect.width}px`;
        elPingouin.style.top = `${caseRect.top - grilleRect.top - grilleEl.clientTop + caseRect.height}px`;

        majSpritePingouin();
    }

    function sectionComplete(section) {
        if (!section) return false;

        for (let dx = 0; dx < tailleSection; dx++) {
            for (let dy = 0; dy < tailleSection; dy++) {
                const x = section.x + dx;
                const y = section.y + dy;

                if (!dedans(x, y)) continue;
                if (grille[x][y] === -1) continue;
                if (!etat.revelees[idx(x, y)]) return false;
            }
        }

        return true;
    }

    function codeSection(section) {
        const erreurs = Math.max(0, Math.min(999, etat.erreurs[section.index] || 0));
        const valeur = (
            section.mines * codeParams.mines
            + section.index * codeParams.index
            + section.centre_valeur * codeParams.centre
            + erreurs * codeParams.erreurs
            + codeParams.base
        ) % codeParams.mod;

        return String(valeur).padStart(3, '0');
    }

    function afficherCodeSection(section) {
        const cx = section.x + Math.floor(tailleSection / 2);
        const cy = section.y + Math.floor(tailleSection / 2);

        if (!dedans(cx, cy)) return;

        const cell = cases[idx(cx, cy)];
        if (!cell || cell.querySelector('.section-code')) return;

        const code = codeSection(section);
        const erreurs = etat.erreurs[section.index] || 0;
        const badge = document.createElement('span');
        badge.className = 'section-code';
        badge.dataset.type = String(section.type);
        badge.textContent = code;
        badge.title = `Type ${section.type} · ${section.mines} mines · centre ${section.centre_valeur} · ${erreurs} erreur(s) · sous-code ${code}`;

        cell.appendChild(badge);
        cell.classList.add('a-code');
    }

    function majSections() {
        let completes = 0;

        for (const section of sections) {
            if (sectionComplete(section)) {
                completes++;

                if (!etat.sectionsCompletees.has(section.index)) {
                    etat.sectionsCompletees.add(section.index);
                    afficherCodeSection(section);
                }
            }
        }

        let typesTermines = 0;
        for (let type = 1; type <= nbTypes; type++) {
            const sectionsType = sections.filter((section) => section.type === type);
            if (sectionsType.length > 0 && sectionsType.every((section) => etat.sectionsCompletees.has(section.index))) {
                typesTermines++;
            }
        }

        if (elSectionsCompletes) {
            elSectionsCompletes.textContent = `${completes} / ${nbSections}`;
        }
        if (elTypesComplets) {
            elTypesComplets.textContent = `${typesTermines} / ${nbTypes}`;
        }

        activerPanneauCodes(completes === nbSections);
        majPiles();

        return completes;
    }

    function majCompteurMines() {
        const restantes = Math.max(0, nbMines - etat.nbDrapeaux - etat.minesRevelees);

        if (elMines) {
            elMines.textContent = String(restantes);
        }
        majPiles();
    }

    function compterBonus() {
        let bonus = 0;

        for (let i = 0; i < total; i++) {
            if (etat.eligibles[i] && etat.drapeaux[i] && etat.sectionsCompletees.has(sectionParCase[i])) {
                bonus++;
            }
        }

        return bonus;
    }

    function majPile(elValeur, elJauge, valeur) {
        if (elValeur) elValeur.textContent = String(valeur);
        if (elJauge) elJauge.style.width = `${nbMines > 0 ? (valeur / nbMines) * 100 : 0}%`;
    }

    function majPiles() {
        majPile(elPileMalus, elJaugeMalus, etat.minesRevelees);
        majPile(elPileBonus, elJaugeBonus, compterBonus());
    }

    function demarrerAppuiLong(e, x, y) {
        if (e.pointerType === 'mouse' || etat.finie) return;

        annulerAppuiLong();
        etat.appuiLong = window.setTimeout(() => {
            etat.appuiLong = null;
            etat.dernierAppuiLong = Date.now();
            basculerDrapeau(x, y);
            if (navigator.vibrate) navigator.vibrate(20);
            cases[idx(x, y)].classList.add('pulse');
            window.setTimeout(() => cases[idx(x, y)].classList.remove('pulse'), 180);
        }, 420);
    }

    function annulerAppuiLong() {
        if (etat.appuiLong !== null) {
            window.clearTimeout(etat.appuiLong);
            etat.appuiLong = null;
        }
    }

    function clicGauche(x, y) {
        if (Date.now() - etat.dernierAppuiLong < 600) return;
        if (etat.finie) return;

        const i = idx(x, y);

        if (etat.modeDrapeau) {
            basculerDrapeau(x, y);
            return;
        }

        if (etat.revelees[i]) {
            if (grille[x][y] > 0) ouvrirVoisins(x, y);
            return;
        }

        if (etat.drapeaux[i]) return;

        if (!estJouable(x, y)) {
            refuserCase(i, 'Creusez uniquement une case adjacente (haut, bas, gauche, droite) à une case déjà révélée.');
            return;
        }

        const mines = revelerCase(x, y, false);
        if (mines > 0) envoyerEvenements(mines);
        majDisponibilites();
        planifierSauvegarde();
    }

    function toucheCase(e, x, y) {
        if (e.key === 'f' || e.key === 'F') {
            e.preventDefault();
            basculerDrapeau(x, y);
            return;
        }

        const deplacements = {
            ArrowUp: [0, -1],
            ArrowDown: [0, 1],
            ArrowLeft: [-1, 0],
            ArrowRight: [1, 0],
        };

        if (!deplacements[e.key]) return;
        e.preventDefault();

        const [dx, dy] = deplacements[e.key];
        if (dedans(x + dx, y + dy)) cases[idx(x + dx, y + dy)].focus();
    }

    function estJouable(x, y) {
        const i = idx(x, y);
        if (etat.revelees[i] || etat.drapeaux[i]) return false;

        return VOISINS_ORTHO.some(([dx, dy]) => {
            const nx = x + dx;
            const ny = y + dy;
            return dedans(nx, ny) && etat.revelees[idx(nx, ny)] === 1;
        });
    }

    function majDisponibilites() {
        for (let x = 0; x < largeur; x++) {
            for (let y = 0; y < hauteur; y++) {
                const i = idx(x, y);
                const jouable = !etat.finie
                    && !etat.revelees[i]
                    && !etat.drapeaux[i]
                    && estJouable(x, y);

                cases[i].classList.toggle('jouable', jouable);
            }
        }
    }

    function refuserCase(i, texte) {
        const btn = cases[i];
        btn.classList.remove('refusee');
        void btn.offsetWidth;
        btn.classList.add('refusee');
        window.setTimeout(() => btn.classList.remove('refusee'), 300);
        afficherMessage(texte);
    }

    function incrementerErreur(i) {
        const sectionIndex = sectionParCase[i];
        if (sectionIndex < 0) return false;

        const section = sectionsParIndex[sectionIndex];
        if (!section) return false;

        // Le code d'une section est figé dès que toutes ses cases sûres sont révélées.
        if (etat.sectionsCompletees.has(sectionIndex) || sectionComplete(section)) return false;

        etat.erreurs[sectionIndex] = Math.min(999, (etat.erreurs[sectionIndex] || 0) + 1);

        const cadre = cadresParIndex[sectionIndex];
        if (cadre) {
            cadre.classList.remove('erreur');
            void cadre.offsetWidth;
            cadre.classList.add('erreur');
            window.setTimeout(() => cadre.classList.remove('erreur'), 450);
        }

        return true;
    }

    function revelerCase(x, y, initiale) {
        if (etat.finie) return 0;

        const i = idx(x, y);
        if (etat.revelees[i] || etat.drapeaux[i]) return 0;

        if (!initiale) demarrerChrono();

        if (grille[x][y] === -1) {
            revelerMine(i, x, y);
            return 1;
        }

        let revele = false;
        const pile = [[x, y]];

        while (pile.length > 0) {
            const [cx, cy] = pile.pop();
            if (!dedans(cx, cy)) continue;

            const ci = idx(cx, cy);
            if (etat.revelees[ci] || etat.drapeaux[ci]) continue;

            const valeur = grille[cx][cy];
            if (valeur === -1) continue;

            etat.revelees[ci] = 1;
            etat.nbRevelees++;
            revele = true;
            afficherCase(ci, cx, cy, valeur);

            if (valeur === 0) {
                for (const [dx, dy] of VOISINS_HUIT) {
                    pile.push([cx + dx, cy + dy]);
                }
            }
        }

        if (revele) placerPingouin(etat.derniereCase);
        majSections();
        verifierFin();
        return 0;
    }

    function afficherCase(i, x, y, valeur) {
        const btn = cases[i];
        btn.classList.remove('drapeau', 'jouable');
        btn.classList.add('revelee');
        btn.dataset.val = String(valeur);
        contenus[i].textContent = valeur > 0 ? String(valeur) : '';

        etat.derniereCase = i;

        let label = `Case ${x + 1}, ${y + 1}, `;
        if (valeur === 0) {
            label += 'vide';
        } else {
            label += valeur + (valeur > 1 ? ' mines autour' : ' mine autour');
        }
        btn.setAttribute('aria-label', label);
    }

    function afficherMine(i, x, y) {
        const btn = cases[i];
        btn.classList.remove('drapeau', 'jouable');
        btn.classList.add('revelee', 'mine', 'explosee');
        contenus[i].textContent = '💣';
        btn.dataset.val = '-1';
        btn.setAttribute('aria-label', `Case ${x + 1}, ${y + 1}, mine révélée`);

        etat.derniereCase = i;
    }

    function revelerMine(i, x, y) {
        const erreur = incrementerErreur(i);

        etat.revelees[i] = 1;
        etat.minesRevelees++;

        afficherMine(i, x, y);
        placerPingouin(i);
        majCompteurMines();

        if (erreur) {
            afficherMessage('Mine révélée : une erreur compte dans cette section.');
        }

        majSections();
        verifierFin();
    }

    function afficherDrapeau(i, x, y) {
        const btn = cases[i];
        btn.classList.add('drapeau');
        contenus[i].textContent = '🚩';
        btn.setAttribute('aria-label', `Case ${x + 1}, ${y + 1}, drapeau`);
    }

    function retirerDrapeau(i, x, y) {
        const btn = cases[i];
        btn.classList.remove('drapeau');
        contenus[i].textContent = '';
        btn.setAttribute('aria-label', `Case ${x + 1}, ${y + 1}, cachée`);
    }

    function basculerDrapeau(x, y) {
        if (etat.finie) return;

        const i = idx(x, y);
        if (etat.revelees[i]) return;

        if (!etat.drapeaux[i] && etat.nbDrapeaux + etat.minesRevelees >= nbMines) {
            if (elMines) {
                elMines.classList.add('limite');
                window.setTimeout(() => elMines.classList.remove('limite'), 350);
            }
            afficherMessage('Toutes les mines sont déjà marquées ou révélées.');
            return;
        }

        etat.drapeaux[i] = etat.drapeaux[i] ? 0 : 1;
        etat.nbDrapeaux += etat.drapeaux[i] ? 1 : -1;

        const terminee = etat.sectionsCompletees.has(sectionParCase[i]);

        if (etat.drapeaux[i]) {
            afficherDrapeau(i, x, y);

            // Seul un drapeau posé avant la fin de la section peut rapporter un bonus :
            // ensuite, toutes les cases cachées sont forcément des mines.
            if (!terminee) {
                etat.eligibles[i] = grille[x][y] === -1 ? 1 : 0;
            } else if (!etat.eligibles[i]) {
                afficherMessage('Section déjà terminée : ce drapeau ne rapporte pas de bonus.');
            }
        } else {
            retirerDrapeau(i, x, y);

            if (!terminee) {
                etat.eligibles[i] = 0;
            } else if (etat.eligibles[i]) {
                afficherMessage('Drapeau bien placé retiré : un bonus en moins.');
            }
        }

        majCompteurMines();
        demarrerChrono();
        majDisponibilites();
        planifierSauvegarde();
    }

    function lancerIntervalleChrono() {
        if (etat.interval !== null) return;

        etat.interval = window.setInterval(() => {
            etat.chrono++;
            if (elTemps) elTemps.textContent = formaterTemps(etat.chrono);

            if (etat.chrono % 15 === 0) {
                planifierSauvegarde(0);
            }
        }, 1000);
    }

    function demarrerChrono() {
        if (etat.commence || etat.finie) return;

        etat.commence = true;
        lancerIntervalleChrono();
    }

    function stopperChrono() {
        if (etat.interval !== null) {
            window.clearInterval(etat.interval);
            etat.interval = null;
        }
    }

    function formaterTemps(secondes) {
        const minutes = Math.floor(secondes / 60);
        return String(minutes).padStart(2, '0') + ':' + String(secondes % 60).padStart(2, '0');
    }

    function marquerMinesRestantes() {
        for (let x = 0; x < largeur; x++) {
            for (let y = 0; y < hauteur; y++) {
                const i = idx(x, y);
                if (grille[x][y] === -1 && !etat.revelees[i] && !etat.drapeaux[i]) {
                    etat.drapeaux[i] = 1;
                    etat.nbDrapeaux++;
                    afficherDrapeau(i, x, y);
                }
            }
        }
    }

    function verifierFin() {
        if (etat.finie) return;

        if (etat.nbRevelees === total - nbMines) {
            etat.finie = true;
            stopperChrono();
            marquerMinesRestantes();
            majDisponibilites();
            majCompteurMines();
            if (elMines) elMines.textContent = '0';
            afficherMessage('Les 12 sections sont complètes ! Assemble les 4 codes et valide-les.');
            activerPanneauCodes(true);
            planifierSauvegarde(300);
        } else if (etat.minesRevelees === nbMines) {
            afficherMessage('Toutes les mines sont révélées ! Continue pour compléter les sections.');
            planifierSauvegarde(300);
        }
    }

    function ouvrirVoisins(x, y) {
        if (etat.finie) return;

        const i = idx(x, y);
        if (!etat.revelees[i]) return;

        const valeur = grille[x][y];
        if (valeur <= 0) return;

        let drapeaux = 0;
        for (let dx = -1; dx <= 1; dx++) {
            for (let dy = -1; dy <= 1; dy++) {
                if (dx === 0 && dy === 0) continue;
                if (!dedans(x + dx, y + dy)) continue;

                if (etat.drapeaux[idx(x + dx, y + dy)]) drapeaux++;
            }
        }

        let cachees = 0;
        for (const [dx, dy] of VOISINS_HUIT) {
            const nx = x + dx;
            const ny = y + dy;
            if (!dedans(nx, ny)) continue;

            const ni = idx(nx, ny);
            if (!etat.revelees[ni] && !etat.drapeaux[ni]) cachees++;
        }

        if (cachees === 0) return;

        if (drapeaux !== valeur) {
            const erreur = incrementerErreur(i);
            refuserCase(
                i,
                erreur
                    ? 'Le nombre de drapeaux autour de cette case ne correspond pas. Une erreur compte dans cette section.'
                    : 'Le nombre de drapeaux autour de cette case ne correspond pas.'
            );
            planifierSauvegarde();
            return;
        }

        let mines = 0;
        for (const [dx, dy] of VOISINS_HUIT) {
            const nx = x + dx;
            const ny = y + dy;
            if (!dedans(nx, ny)) continue;

            const ni = idx(nx, ny);
            if (!etat.revelees[ni] && !etat.drapeaux[ni]) {
                mines += revelerCase(nx, ny, false);
                if (etat.finie) break;
            }
        }

        if (mines > 0) envoyerEvenements(mines);
        majDisponibilites();
        planifierSauvegarde();
    }

    function basculerModeDrapeau() {
        etat.modeDrapeau = !etat.modeDrapeau;
        btnDrapeau.setAttribute('aria-pressed', String(etat.modeDrapeau));
        btnDrapeau.classList.toggle('actif', etat.modeDrapeau);
        grilleEl.classList.toggle('mode-drapeau', etat.modeDrapeau);
    }

    function majFissures(niveau, secouer = true) {
        const n = Math.max(0, Math.min(4, Number(niveau) || 0));
        etat.fissures = n;

        if (elFissures) {
            elFissures.dataset.etape = String(n);
            elFissures.querySelectorAll('.fissure').forEach((groupe) => {
                const index = Number(groupe.dataset.fissure || 0);
                groupe.classList.toggle('visible', index > 0 && index <= n);
            });
        }

        if (elFissuresCompteur) {
            elFissuresCompteur.textContent = `${n} / 4`;
        }

        if (secouer && n > 0 && elCadre) {
            window.clearTimeout(secousseTimer);
            elCadre.classList.remove('secousse-fissure');
            void elCadre.offsetWidth;
            elCadre.classList.add('secousse-fissure');
            secousseTimer = window.setTimeout(() => elCadre.classList.remove('secousse-fissure'), 520);
        }
    }

    function secouerPanneau() {
        if (!elPanneauCodes) return;

        elPanneauCodes.classList.remove('refusee');
        void elPanneauCodes.offsetWidth;
        elPanneauCodes.classList.add('refusee');
        window.setTimeout(() => elPanneauCodes.classList.remove('refusee'), 420);
    }

    function appliquerResultatCodes(corrects) {
        champsCodes.forEach((champ, index) => {
            const correct = Boolean(corrects && corrects[index]);
            champ.classList.toggle('correct', correct);
            champ.classList.toggle('incorrect', !correct);
        });
    }

    function creerDebris() {
        if (!elExplosion) return;

        elExplosion.querySelectorAll('.debris').forEach((debris) => debris.remove());

        for (let i = 0; i < 30; i++) {
            const debris = document.createElement('span');
            const angle = Math.random() * Math.PI * 2;
            const distance = 22 + Math.random() * 58;

            debris.className = 'debris';
            debris.style.setProperty('--dx', `${Math.cos(angle) * distance}vmin`);
            debris.style.setProperty('--dy', `${Math.sin(angle) * distance}vmin`);
            debris.style.setProperty('--rot', `${Math.random() * 720 - 360}deg`);
            debris.style.setProperty('--taille', `${4 + Math.random() * 10}px`);
            debris.style.setProperty('--delai', `${Math.random() * 0.18}s`);
            elExplosion.appendChild(debris);
        }
    }

    function lancerExplosion() {
        etat.partieResolue = true;
        etat.sauvegardeActivee = false;
        stopperChrono();

        champsCodes.forEach((champ) => {
            champ.disabled = true;
        });
        if (elValiderCodes) elValiderCodes.disabled = true;

        document.body.classList.add('explosion-finale');
        creerDebris();

        if (elExplosion) {
            elExplosion.hidden = false;
        }

        window.setTimeout(() => {
            window.location.href = urlBrickbreaker;
        }, 1900);
    }

    async function soumettreCodes() {
        if (etat.verificationEnCours || etat.partieResolue) return;

        const codes = etat.codesSaisis.map((code) => String(code || '').trim());

        if (codes.some((code) => !/^\d{9}$/.test(code))) {
            afficherMessageCodes('Chaque code doit contenir exactement 9 chiffres.', true);
            secouerPanneau();
            return;
        }

        if (etat.sectionsCompletees.size < nbSections) {
            afficherMessageCodes('Complète les 12 sections avant de valider les codes.', true);
            secouerPanneau();
            return;
        }

        etat.verificationEnCours = true;
        if (elValiderCodes) elValiderCodes.disabled = true;
        afficherMessageCodes('Vérification…');

        try {
            const url = new URL(urlVerification, window.location.href);
            codes.forEach((code) => url.searchParams.append('codes[]', code));
            url.searchParams.set('etat', JSON.stringify(construireEtatSauvegarde()));

            const reponse = await fetch(url.toString(), {
                credentials: 'same-origin',
                cache: 'no-store',
            });
            const resultat = await reponse.json();

            if (resultat.ok) {
                appliquerResultatCodes([true, true, true, true]);
                majFissures(4);
                afficherMessageCodes('Les 4 codes sont corrects. La grotte s\'effondre…');
                etat.partieResolue = true;
                etat.sauvegardeActivee = false;
                window.setTimeout(lancerExplosion, 520);
                return;
            }

            if (Array.isArray(resultat.corrects)) {
                appliquerResultatCodes(resultat.corrects);
                const nombreCorrects = resultat.corrects.filter(Boolean).length;

                if (nombreCorrects > 0) {
                    majFissures(Math.max(etat.fissures, nombreCorrects));
                } else {
                    secouerPanneau();
                }
            } else {
                secouerPanneau();
            }

            afficherMessageCodes(resultat.message || 'Les codes ne sont pas valides.', true);
        } catch (e) {
            afficherMessageCodes('Impossible de vérifier les codes. Réessaie.', true);
        } finally {
            etat.verificationEnCours = false;
            if (elValiderCodes) elValiderCodes.disabled = false;
        }
    }

    function nouvellePartie() {
        stopperChrono();

        etat.revelees = new Uint8Array(total);
        etat.drapeaux = new Uint8Array(total);
        etat.eligibles = new Uint8Array(total);
        etat.nbRevelees = 0;
        etat.nbDrapeaux = 0;
        etat.minesRevelees = 0;
        etat.commence = false;
        etat.finie = false;
        etat.chrono = 0;
        etat.erreurs = new Int16Array(nbSections);
        etat.derniereCase = 0;
        etat.pingouinCase = 0;
        etat.pingouinDir = 'face';
        etat.fissures = 0;
        etat.sectionsCompletees.clear();
        etat.codesSaisis = ['', '', '', ''];
        etat.partieResolue = false;
        etat.verificationEnCours = false;

        for (let x = 0; x < largeur; x++) {
            for (let y = 0; y < hauteur; y++) {
                const i = idx(x, y);
                const btn = cases[i];

                btn.className = 'case ' + classeTerrain(x, y);
                delete btn.dataset.val;
                contenus[i].textContent = '';
                btn.setAttribute('aria-label', `Case ${x + 1}, ${y + 1}, cachée`);

                btn.querySelectorAll('.section-code').forEach((badge) => badge.remove());
            }
        }

        if (elMines) elMines.textContent = String(nbMines);
        if (elTemps) elTemps.textContent = '00:00';
        if (elExplosion) elExplosion.hidden = true;
        document.body.classList.remove('explosion-finale');
        if (elCadre) elCadre.classList.remove('secousse-fissure');
        if (elPanneauCodes) elPanneauCodes.classList.remove('refusee');

        champsCodes.forEach((champ) => {
            champ.disabled = false;
            champ.classList.remove('correct', 'incorrect');
        });
        if (elValiderCodes) elValiderCodes.disabled = false;

        majFissures(0, false);
        activerPanneauCodes(false);
        afficherMessageCodes('');
        remplirChampsCodes();
        majSections();
        majCompteurMines();

        revelerCase(0, 0, true);
        placerPingouin(0, true);
        majDisponibilites();

        etat.sauvegardeActivee = true;
        planifierSauvegarde(500);
    }

    function restaurerPartie() {
        const progression = config.progression;

        if (!progression || typeof progression !== 'object' || !progression.r) {
            nouvellePartie();
            return;
        }

        etat.revelees = decoderBits(progression.r);
        etat.drapeaux = decoderBits(progression.d);
        etat.eligibles = decoderBits(progression.a);
        etat.chrono = Math.max(0, parseInt(progression.t, 10) || 0);
        etat.codesSaisis = Array.isArray(progression.c)
            ? progression.c.slice(0, 4).map((code) => String(code || '').replace(/\D/g, '').slice(0, 9))
            : ['', '', '', ''];

        while (etat.codesSaisis.length < 4) {
            etat.codesSaisis.push('');
        }

        etat.erreurs = new Int16Array(nbSections);
        if (Array.isArray(progression.e)) {
            for (let i = 0; i < nbSections; i++) {
                const valeur = Number(progression.e[i] || 0);
                etat.erreurs[i] = Number.isFinite(valeur) ? Math.max(0, Math.min(999, valeur)) : 0;
            }
        }

        const derniereSauvee = Math.max(0, Math.min(total - 1, parseInt(progression.p, 10) || 0));
        etat.derniereCase = derniereSauvee;
        etat.pingouinCase = derniereSauvee;

        for (let x = 0; x < largeur; x++) {
            for (let y = 0; y < hauteur; y++) {
                const i = idx(x, y);

                if (etat.revelees[i]) {
                    etat.drapeaux[i] = 0;

                    if (grille[x][y] === -1) {
                        etat.minesRevelees++;
                        afficherMine(i, x, y);
                    } else {
                        etat.nbRevelees++;
                        afficherCase(i, x, y, grille[x][y]);
                    }
                } else if (etat.drapeaux[i]) {
                    etat.nbDrapeaux++;
                    afficherDrapeau(i, x, y);
                }
            }
        }

        if (etat.nbRevelees === 0) {
            nouvellePartie();
            return;
        }

        if (!etat.revelees[derniereSauvee]) {
            etat.derniereCase = 0;
            for (let i = 0; i < total; i++) {
                if (etat.revelees[i]) {
                    etat.derniereCase = i;
                    break;
                }
            }
        } else {
            etat.derniereCase = derniereSauvee;
        }

        majCompteurMines();
        if (elTemps) elTemps.textContent = formaterTemps(etat.chrono);
        remplirChampsCodes();
        majSections();
        verifierFin();
        placerPingouin(etat.derniereCase, true);
        majDisponibilites();

        if (!etat.finie && etat.chrono > 0) {
            etat.commence = true;
            lancerIntervalleChrono();
        }

        etat.sauvegardeActivee = true;
    }

    btnDrapeau.addEventListener('click', basculerModeDrapeau);
    document.getElementById('recommencer').addEventListener('click', () => {
        quitterVers(urlNouvellePartie);
    });

    if (lienAccueil) {
        lienAccueil.addEventListener('click', (e) => {
            if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) return;
            e.preventDefault();
            quitterVers(lienAccueil.href);
        });
    }

    elFormCodes.addEventListener('submit', (e) => {
        e.preventDefault();
        soumettreCodes();
    });

    champsCodes.forEach((champ, index) => {
        champ.addEventListener('input', () => {
            const valeur = champ.value.replace(/\D/g, '').slice(0, 9);
            champ.value = valeur;
            etat.codesSaisis[index] = valeur;
            champ.classList.remove('correct', 'incorrect');
            planifierSauvegarde();

            if (valeur.length === 9 && index < champsCodes.length - 1) {
                champsCodes[index + 1].focus();
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        const actif = document.activeElement;
        const saisie = actif && ['INPUT', 'TEXTAREA', 'SELECT'].includes(actif.tagName);
        if (saisie) return;

        if (e.key === 'Escape' && etat.modeDrapeau) {
            basculerModeDrapeau();
        } else if ((e.key === 'f' || e.key === 'F') && !actif?.classList.contains('case')) {
            basculerModeDrapeau();
        }
    });

    grilleEl.addEventListener('contextmenu', (e) => e.preventDefault());

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') sauvegarder();
    });
    window.addEventListener('pagehide', sauvegarder);
    window.setInterval(() => {
        if (etat.sauvegardeActivee && !etat.partieResolue) sauvegarder();
    }, 15000);

    creerGrille();
    if (elMines) elMines.textContent = String(nbMines);

    if (config.progression) {
        restaurerPartie();
    } else {
        nouvellePartie();
    }

    majDisponibilites();

    if (new URLSearchParams(window.location.search).has('nouvelle')) {
        window.history.replaceState(null, '', window.location.pathname);
    }
})();
</script>
