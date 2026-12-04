<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brick Breaker</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; overflow: hidden; }
        body {
            display: flex; flex-direction: column; align-items: center; gap: 8px;
            height: 100vh; height: 100dvh; padding: 40px 12px 28px;
            font-family: Georgia, serif; color: #e9f7ff; text-align: center;
            background: #1b1440;
        }
        p, button { position: relative; z-index: 1; }
        p { font-size: 1.2rem; text-shadow: 0 0 8px #1b1440, 0 2px 4px #1b1440; }
        #zone { flex: 1; min-height: 0; width: 100%; display: flex; align-items: center; justify-content: center; }
        /* Fond pixelisé, derrière tout le reste */
        #fond { position: fixed; top: 0; left: 0; z-index: -1; image-rendering: pixelated; }
        /* Voile sombre de l'effet obscurité */
        #voile { position: fixed; inset: 0; z-index: 5; background: #000; opacity: 0; pointer-events: none; transition: opacity .3s; }
        #voile.actif { opacity: .75; }
        /* Compte à rebours géant, au milieu de l'écran */
        #compte {
            position: fixed; inset: 0; z-index: 6; display: none; align-items: center; justify-content: center;
            font: bold min(40vh, 40vw) Georgia, serif; color: #e9f7ff; opacity: .85; pointer-events: none;
            text-shadow: 0 0 30px #6fdcff, 0 0 60px #1b1440, 0 6px 12px #1b1440;
        }
        #compte.pulse { animation: pulse .9s ease-out; }
        @keyframes pulse { from { transform: scale(1.5); opacity: 0; } to { transform: scale(1); opacity: .85; } }
        /* Flash blanc venu de la page précédente : il s'estompe pour révéler le jeu */
        #flash {
            position: fixed; inset: 0; z-index: 10; background: #fff; opacity: 1; pointer-events: none;
            transition: opacity 1.5s ease-out;   /* durée du fondu */
        }
        #flash.fondu { opacity: 0; }
        #jeu {
            display: block; border: 3px solid #6fdcff; border-radius: 14px;
            background: rgba(27,20,64,.72);   /* laisse deviner la grotte */
            box-shadow: 0 0 40px #120c30, 0 0 20px rgba(74,200,255,.55);
        }
        button {
            padding: 10px 32px; font: bold 1.1rem Georgia, serif; color: #14103a; cursor: pointer;
            background: linear-gradient(#a8f0ff, #3aa8e8); border: 2px solid #2b4fa8; border-radius: 8px;
        }
        button:disabled { opacity: .4; cursor: default; }
        /* Retour à la carte principale, en haut à gauche */
        #retour {
            position: fixed; top: 6px; left: 12px; z-index: 7;
            padding: 6px 14px; font: bold .95rem Georgia, serif; color: #14103a; text-decoration: none;
            background: linear-gradient(#a8f0ff, #3aa8e8); border: 2px solid #2b4fa8; border-radius: 8px;
        }
        #retour:hover { filter: brightness(1.1); }
        #retour:focus-visible { outline: 3px solid #ffd88a; outline-offset: 3px; }
    </style>
</head>
<body>
    <div id="flash"></div>
    <canvas id="fond"></canvas>
    <div id="voile"></div>
    <div id="compte"></div>
    <a id="retour" href="<?= site_url('/?depuis=grotte') ?>">← Retour à la carte</a>
    <p id="message">Prépare-toi...</p>
    <p id="score">Score : 0</p>
    <div id="zone"><canvas id="jeu" width="480" height="320"></canvas></div>
    <button id="bouton">Jouer</button>
 
<script>
(() => {
    const URL_CREER = "<?= site_url('brickbreaker/creer') ?>";
    const URL_JOUER = "<?= site_url('brickbreaker/jouer') ?>";
 
    // Mêmes valeurs que dans le contrôleur
    const LARGEUR = 480, HAUTEUR = 320, R = 6;
    const BARRE_L = 80, BARRE_Y = 300, BARRE_VITESSE = 8;
 
    const canvas = document.getElementById('jeu');
    const ctx = canvas.getContext('2d');
    const message = document.getElementById('message');
    const bouton = document.getElementById('bouton');
    const affichageScore = document.getElementById('score');
    const POINTS_BRIQUE = 10, BONUS = 5, PALIER = 10; // comme dans le contrôleur
    const valeurBrique = tick => POINTS_BRIQUE + Math.floor(tick / (60 * PALIER)) * BONUS;
 
    const RESISTANCE = 2; // comme dans le contrôleur
    const DUREE_OBSCURITE = 3 * 60;       // en images (60 = 1 seconde)
    const DUREE_BARRE_FANTOME = 8 * 60;
    const MONTRER_SPECIALES = true;       // cadre doré autour des briques à effet
    const voile = document.getElementById('voile');
    const compte = document.getElementById('compte');
    const flash = document.getElementById('flash');
    setTimeout(() => flash.classList.add('fondu'), 4000); // sécurité : le blanc finit toujours par partir
 
    let matieres, geo, etat, cible, positions, tickEnvoye, file, enCours = false, dernier, cumul;
 
    const PIXEL = 3; // taille d'un pixel (briques et fond) : augmente-la pour pixéliser davantage
 
    // L'image de fond est réduite, puis réagrandie sans lissage
    const fond = document.getElementById('fond');
    const imageFond = new Image();
    let tailleFond = PIXEL;
 
    // Palette limitée, tirée de l'image : c'est elle qui donne l'aspect pixel art
    const PALETTE = [
        '#01001f', '#07003b', '#130453', '#2c0e63', '#11167e', '#0c2ca6',
        '#53236f', '#3f228c', '#7f305d', '#054cd4', '#3d3cb9', '#7a42a4',
        '#0571f5', '#b253a1', '#05a8fd', '#536df0', '#08edff', '#e86ba4',
        '#9278f0', '#fdb38d', '#74d4ff', '#b39efc', '#f3a2ef', '#f6eee7'
    ].map(c => [1, 3, 5].map(i => parseInt(c.slice(i, i + 2), 16)));
    const CONTRASTE = 1.3;  // 1 = image d'origine
    const TRAME = 12;       // force du motif en damier entre deux teintes, 0 = aplats
 
    // Matrice de Bayer : un motif régulier, typique du pixel art
    const BAYER = [[0, 8, 2, 10], [12, 4, 14, 6], [3, 11, 1, 9], [15, 7, 13, 5]];
 
    function styliser(g, largeur, hauteur) {
        const image = g.getImageData(0, 0, largeur, hauteur);
        const d = image.data;
        for (let y = 0; y < hauteur; y++) {
            for (let x = 0; x < largeur; x++) {
                const i = (y * largeur + x) * 4;
                const decalage = (BAYER[y % 4][x % 4] / 16 - 0.47) * TRAME;
                const [r, v, b] = [0, 1, 2].map(k => borner((d[i + k] - 110) * CONTRASTE + 110 + decalage, 0, 255));
 
                // Chaque pixel prend la couleur la plus proche dans la palette
                let meilleure, ecart = Infinity;
                for (const c of PALETTE) {
                    const e = 2 * (r - c[0]) ** 2 + 4 * (v - c[1]) ** 2 + 3 * (b - c[2]) ** 2;
                    if (e < ecart) { ecart = e; meilleure = c; }
                }
                [d[i], d[i + 1], d[i + 2]] = meilleure;
            }
        }
        g.putImageData(image, 0, 0);
    }
 
    function dessinerFond() {
        if (!imageFond.complete || !imageFond.naturalWidth) return;
        fond.width = Math.ceil(window.innerWidth / tailleFond);
        fond.height = Math.ceil(window.innerHeight / tailleFond);
        fond.style.width = fond.width * tailleFond + 'px';
        fond.style.height = fond.height * tailleFond + 'px';
 
        // L'image couvre tout l'écran sans être déformée, et reste centrée
        const k = Math.max(fond.width / imageFond.naturalWidth, fond.height / imageFond.naturalHeight);
        const l = imageFond.naturalWidth * k, h = imageFond.naturalHeight * k;
        const g = fond.getContext('2d');
        g.imageSmoothingQuality = 'high';
        g.drawImage(imageFond, (fond.width - l) / 2, (fond.height - h) / 2, l, h);
        styliser(g, fond.width, fond.height);
    }
 
    // Le blanc ne part qu'une fois le fond prêt
    const fondPret = new Promise(fin => {
        imageFond.onload = () => { dessinerFond(); fin(); };
        imageFond.onerror = fin;
    });
    imageFond.src = "<?= base_url('img/grotte.jpeg') ?>";
 
    const borner = (v, min, max) => Math.max(min, Math.min(max, v));
 
    // Touches enfoncées : flèches gauche/droite ou Q/D
    const touches = new Set();
    const GAUCHE = ['arrowleft', 'q'], DROITE = ['arrowright', 'd'];
 
    document.addEventListener('keydown', ev => {
        const touche = ev.key.toLowerCase();
        if (GAUCHE.includes(touche) || DROITE.includes(touche)) {
            ev.preventDefault(); // évite que les flèches fassent défiler la page
            touches.add(touche);
        }
    });
    document.addEventListener('keyup', ev => touches.delete(ev.key.toLowerCase()));
    window.addEventListener('blur', () => touches.clear()); // évite une touche bloquée
 
    // Prépare la partie et affiche le plateau, sans la lancer
    async function preparer() {
        bouton.disabled = true;
        const reponse = await fetch(URL_CREER, { method: 'POST' });
        if (!reponse.ok) {
            message.textContent = 'Erreur serveur';
            bouton.disabled = false;
            return false;
        }
        const data = await reponse.json();
 
        geo = data.geometrie;
        etat = {
            matrice: data.matrice, effets: data.effets, events: data.events,
            balles: [{ x: 240, y: 250, vx: 2, vy: -3 }],
            barre: 200, tick: 0, score: 0, finObscurite: 0, finFantome: 0
        };
        matieres = tirerMatieres(data.matrice);
        affichageScore.textContent = 'Score : 0';
        cible = 200;
        positions = [];
        tickEnvoye = 0;
        file = Promise.resolve();
        dessiner(); // aperçu du plateau pendant le compte à rebours
        return true;
    }
 
    // Compte à rebours géant au milieu de l'écran, puis lancement de la partie
    async function compteARebours() {
        const pret = await preparer();
        await fondPret;
        flash.classList.add('fondu'); // le blanc s'estompe pendant que le compte à rebours démarre
        if (!pret) return;
        message.textContent = 'Prépare-toi : flèches ou Q / D pour déplacer la barre';
        compte.style.display = 'flex';
        for (let n = 3; n > 0; n--) {
            compte.textContent = n;
            compte.classList.remove('pulse');
            void compte.offsetWidth; // relance l'animation
            compte.classList.add('pulse');
            await new Promise(r => setTimeout(r, 1000));
        }
        compte.style.display = 'none';
        demarrer();
    }
 
    function demarrer() {
        enCours = true;
        cumul = 0;
        dernier = performance.now();
        message.textContent = 'Flèches ou Q / D pour déplacer la barre';
        requestAnimationFrame(boucle);
    }
 
    // Envoie les positions de la barre, un paquet après l'autre
    function envoyer() {
        const paquet = { tick: tickEnvoye, positions };
        tickEnvoye += positions.length;
        positions = [];
 
        file = file.then(async () => {
            const reponse = await fetch(URL_JOUER, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(paquet)
            });
            if (!reponse.ok) throw new Error();
            const data = await reponse.json();
            // Le score final est celui du serveur
            if (data.statut === 'perdu') {
                affichageScore.textContent = 'Score : ' + data.score;
                terminer('Perdu ! Score enregistré');
            }
        }).catch(() => terminer('Partie refusée par le serveur'));
    }
 
    function afficherScore() {
        affichageScore.textContent = 'Score : ' + etat.score + ' (brique : +' + valeurBrique(etat.tick) + ')';
    }
 
    function terminer(texte) {
        enCours = false;
        voile.classList.remove('actif');
        message.textContent = texte;
        bouton.disabled = false;
    }
 
    // Mêmes calculs que dans le contrôleur
    function nouvelleRangee(colonnes, events) {
        const rangee = Array(colonnes).fill(1), effets = Array(colonnes).fill(-1);
        if (events.length) {
            const [type, colonne] = events.pop();
            effets[colonne] = type;
            if (type === 1) rangee[colonne] = RESISTANCE;
        }
        return [rangee, effets];
    }
 
    function detruire(l, c) {
        const e = etat, effet = e.effets[l][c];
        e.matrice[l][c] = 0;
        e.effets[l][c] = -1;
        e.score += valeurBrique(e.tick);
 
        if (effet === 0) {            // explosion
            for (const [dl, dc] of [[-1, 0], [1, 0], [0, -1], [0, 1]]) {
                if (e.matrice[l + dl]?.[c + dc] > 0) detruire(l + dl, c + dc);
            }
        } else if (effet === 2) {     // obscurité
            e.finObscurite = e.tick + DUREE_OBSCURITE;
        } else if (effet === 3) {     // deuxième balle
            const x = geo.x0 + c * geo.pasX + Math.trunc(geo.largeur / 2);
            e.balles.push({
                x,
                y: geo.y0 + l * geo.pasY + Math.trunc(geo.hauteur / 2),
                vx: x < LARGEUR / 2 ? 2 : -2,
                vy: 3
            });
        } else if (effet === 4) {     // barre transparente
            e.finFantome = e.tick + DUREE_BARRE_FANTOME;
        }
    }
 
    // Renvoie true si la balle a rebondi sur la barre
    function deplacerBalle(b) {
        const e = etat;
        let rebond = false;
 
        // Position avant déplacement, pour savoir de quel côté la balle arrive
        const ax = b.x, ay = b.y;
        b.x += b.vx;
        b.y += b.vy;
 
        if (b.x - R <= 0) { b.x = R; b.vx = Math.abs(b.vx); }
        if (b.x + R >= LARGEUR) { b.x = LARGEUR - R; b.vx = -Math.abs(b.vx); }
        if (b.y - R <= 0) { b.y = R; b.vy = Math.abs(b.vy); }
 
        if (b.vy > 0 && ay + R <= BARRE_Y && b.y + R >= BARRE_Y
            && b.x + R >= e.barre && b.x - R <= e.barre + BARRE_L) {
            const zone = borner(Math.trunc((b.x - e.barre) * 4 / BARRE_L), 0, 3);
            b.vx = [-4, -2, 2, 4][zone];
            b.vy = -3;
            b.y = BARRE_Y - R;
            rebond = true;
        }
 
        chercher:
        for (let l = 0; l < e.matrice.length; l++) {
            for (let c = 0; c < e.matrice[l].length; c++) {
                const bx = geo.x0 + c * geo.pasX, by = geo.y0 + l * geo.pasY;
                if (e.matrice[l][c] > 0
                    && b.x + R >= bx && b.x - R <= bx + geo.largeur
                    && b.y + R >= by && b.y - R <= by + geo.hauteur) {
                    if (e.matrice[l][c] > 1) e.matrice[l][c]--;
                    else detruire(l, c);
 
                    // Rebond selon la face touchée, puis la balle ressort de la brique
                    if (ay + R < by) {                    // dessus
                        b.vy = -Math.abs(b.vy);
                        b.y = by - R - 1;
                    } else if (ay - R > by + geo.hauteur) { // dessous
                        b.vy = Math.abs(b.vy);
                        b.y = by + geo.hauteur + R + 1;
                    } else if (ax < bx + geo.largeur / 2) { // côté gauche
                        b.vx = -Math.abs(b.vx);
                        b.x = bx - R - 1;
                    } else {                                // côté droit
                        b.vx = Math.abs(b.vx);
                        b.x = bx + geo.largeur + R + 1;
                    }
                    break chercher;
                }
            }
        }
        return rebond;
    }
 
    // Même calcul que simuler() en PHP. Renvoie true quand la partie semble finie
    function simuler() {
        const e = etat;
        // -1 = gauche, 1 = droite, 0 = immobile
        const direction = (DROITE.some(t => touches.has(t)) ? 1 : 0)
                        - (GAUCHE.some(t => touches.has(t)) ? 1 : 0);
        cible = borner(e.barre + direction * BARRE_VITESSE, 0, LARGEUR - BARRE_L);
 
        e.barre = borner(e.barre + borner(cible - e.barre, -BARRE_VITESSE, BARRE_VITESSE), 0, LARGEUR - BARRE_L);
        positions.push(cible);
        e.tick++;
 
        // Une balle créée pendant cette image ne bougera qu'à la suivante
        let rebond = false;
        const nombre = e.balles.length;
        for (let i = 0; i < nombre; i++) {
            rebond = deplacerBalle(e.balles[i]) || rebond;
        }
 
        e.balles = e.balles.filter(b => b.y - R <= HAUTEUR);
        if (!e.balles.length) return true; // plus aucune balle
 
        const basBriques = geo.y0 + e.matrice.length * geo.pasY;
        const libre = Math.min(...e.balles.map(b => b.y)) - R > basBriques;
 
        if (libre && (rebond || e.balles.length > 1)) {
            for (let l = 0; l < e.matrice.length; l++) {
                if (e.matrice[l].every(b => b === 0)) {
                    const colonnes = e.matrice[l].length;
                    e.matrice.splice(l, 1);
                    e.effets.splice(l, 1);
                    const [rangee, effets] = nouvelleRangee(colonnes, e.events);
                    e.matrice.unshift(rangee);
                    e.effets.unshift(effets);
                    // Les textures descendent avec leurs briques
                    matieres.splice(l, 1);
                    matieres.unshift(tirerRangee(colonnes, matieres[0]));
                }
            }
        }
        return false;
    }
 
    // Le plateau prend la plus grande taille possible sans être déformé
    function redimensionner() {
        const zone = document.getElementById('zone');
        const echelle = Math.max(0.1, Math.min((zone.clientWidth - 6) / LARGEUR, (zone.clientHeight - 6) / HAUTEUR));
        const ratio = window.devicePixelRatio || 1;
 
        canvas.style.width = (LARGEUR * echelle + 6) + 'px';   // 6 = bordures
        canvas.style.height = (HAUTEUR * echelle + 6) + 'px';
        canvas.width = Math.round(LARGEUR * echelle * ratio);
        canvas.height = Math.round(HAUTEUR * echelle * ratio);
        // Les calculs du jeu restent en 480 x 320
        ctx.setTransform(canvas.width / LARGEUR, 0, 0, canvas.height / HAUTEUR, 0, 0);
        if (etat) dessiner();
 
        // Les pixels du fond ont la même taille à l'écran que ceux des briques
        tailleFond = Math.max(1, PIXEL * echelle);
        dessinerFond();
    }
 
    function rectangle(x, y, l, h, couleur) {
        ctx.fillStyle = couleur;
        ctx.fillRect(x, y, l, h);
    }
 
    // Roches et minerais : couleur de fond, couleur des détails, type de motif
    const MATIERES = [
        { fond: '#6e5f9e', detail: '#453a73', motif: 'grains' },   // granite
        { fond: '#37306b', detail: '#1f1a48', motif: 'fissures' }, // basalte
        { fond: '#a8678c', detail: '#7a4470', motif: 'strates' },  // grès rose
        { fond: '#55498a', detail: '#17123a', motif: 'pepites' },  // charbon
        { fond: '#55498a', detail: '#f29a8e', motif: 'pepites' },  // cuivre
        { fond: '#55498a', detail: '#ffd88a', motif: 'pepites' },  // or
        { fond: '#2f3f86', detail: '#5ff2d6', motif: 'cristaux' }, // turquoise
        { fond: '#2f3f86', detail: '#8fe6ff', motif: 'cristaux' }, // cristal bleu
        { fond: '#473478', detail: '#e58cff', motif: 'cristaux' }  // améthyste
    ];
 
    // Une rangée au hasard, sans répéter la voisine de gauche ni celle du dessous
    function tirerRangee(colonnes, dessous) {
        const rangee = [];
        for (let c = 0; c < colonnes; c++) {
            const choix = MATIERES.filter(m => m !== rangee[c - 1]?.type && m !== dessous?.[c].type);
            rangee.push({
                type: choix[Math.floor(Math.random() * choix.length)],
                graine: 1 + Math.floor(Math.random() * 1000000)
            });
        }
        return rangee;
    }
 
    function tirerMatieres(matrice) {
        const grille = [];
        for (let l = matrice.length - 1; l >= 0; l--) {
            grille.unshift(tirerRangee(matrice[l].length, grille[0]));
        }
        return grille;
    }
 
    // Texture en gros pixels, créée une seule fois par brique
    function creerTexture(m, graine, largeur, hauteur) {
        const image = document.createElement('canvas');
        const cols = image.width = Math.max(4, Math.round(largeur / PIXEL));
        const rangs = image.height = Math.max(3, Math.round(hauteur / PIXEL));
        const g = image.getContext('2d');
 
        // Hasard reproductible
        const hasard = () => (graine = (graine * 16807) % 2147483647) / 2147483647;
        const pixel = (x, y, couleur) => { g.fillStyle = couleur; g.fillRect(x, y, 1, 1); };
        const voile = (x, y, force) => pixel(x, y, force > 0 ? `rgba(255,255,255,${force})` : `rgba(0,0,0,${-force})`);
        const NUANCES = [-0.22, -0.1, 0, 0, 0.08, 0.16];
 
        // Base : chaque pixel a une nuance au hasard
        g.fillStyle = m.fond;
        g.fillRect(0, 0, cols, rangs);
        for (let y = 0; y < rangs; y++) {
            for (let x = 0; x < cols; x++) voile(x, y, NUANCES[Math.floor(hasard() * NUANCES.length)]);
        }
 
        if (m.motif === 'strates') {
            for (let y = 1; y < rangs; y += 3) {
                for (let x = 0; x < cols; x++) pixel(x, y + (hasard() < .2 ? 1 : 0), m.detail);
            }
        } else if (m.motif === 'fissures') {
            for (let i = 0; i < cols / 8; i++) {
                let x = Math.floor(hasard() * cols);
                for (let y = 0; y < rangs; y++) {
                    pixel(x, y, m.detail);
                    x += Math.floor(hasard() * 3) - 1;
                }
            }
        } else if (m.motif === 'grains') {
            for (let i = 0; i < cols * rangs / 6; i++) {
                pixel(Math.floor(hasard() * cols), Math.floor(hasard() * rangs), i % 3 ? m.detail : '#b9b3d8');
            }
        } else {
            // Minerais et cristaux : petits amas de pixels avec ombre et reflet
            const forme = [[0, 0], [1, 0], [0, 1], [1, 1], [2, 1], [-1, 1], [1, 2]];
            for (let i = 0; i < Math.max(2, cols / 8); i++) {
                const x = 1 + Math.floor(hasard() * (cols - 3)), y = Math.floor(hasard() * (rangs - 2));
                const taille = 3 + Math.floor(hasard() * 4);
                forme.slice(0, taille).forEach(([dx, dy]) => {
                    voile(x + dx, y + dy + 1, -0.35);
                    pixel(x + dx, y + dy, m.detail);
                });
                voile(x, y, 0.6);
            }
        }
 
        // Bords : clair en haut et à gauche, sombre en bas et à droite
        for (let x = 0; x < cols; x++) { voile(x, 0, 0.25); voile(x, rangs - 1, -0.4); }
        for (let y = 1; y < rangs - 1; y++) { voile(0, y, 0.18); voile(cols - 1, y, -0.3); }
        return image;
    }
 
    function dessinerBrique(l, c) {
        const cellule = matieres[l][c];
        cellule.image ??= creerTexture(cellule.type, cellule.graine, geo.largeur, geo.hauteur);
        ctx.imageSmoothingEnabled = false; // garde les pixels nets une fois agrandis
        ctx.drawImage(cellule.image, geo.x0 + c * geo.pasX, geo.y0 + l * geo.pasY, geo.largeur, geo.hauteur);
    }
 
    function dessiner() {
        ctx.clearRect(0, 0, LARGEUR, HAUTEUR);
 
        voile.classList.toggle('actif', enCours && etat.tick < etat.finObscurite);
 
        // Les briques sont construites à partir de la matrice
        etat.matrice.forEach((rangee, l) => rangee.forEach((brique, c) => {
            if (brique === 0) return;
            dessinerBrique(l, c);
 
            const x = geo.x0 + c * geo.pasX, y = geo.y0 + l * geo.pasY;
            const effet = etat.effets[l][c];
            if (effet === 1 && brique < RESISTANCE) {   // brique résistante fissurée
                for (let i = 0; i * 3 < geo.hauteur; i++) {
                    rectangle(x + geo.largeur / 2 + (i % 2 ? 3 : 0), y + i * 3, 3, 3, '#0d0926');
                }
            }
            if (MONTRER_SPECIALES && effet >= 0) {
                ctx.strokeStyle = '#ffd88a';
                ctx.lineWidth = 2;
                ctx.strokeRect(x + 1, y + 1, geo.largeur - 2, geo.hauteur - 2);
            }
        }));
 
        ctx.globalAlpha = etat.tick < etat.finFantome ? 0.25 : 1; // barre transparente
        // La barre : un cristal en gros pixels
        const tons = ['#3aa8e8', '#52bdf2', '#2f8fd0'];
        for (let i = 0; i < BARRE_L / 5; i++) {
            const x = etat.barre + i * 5;
            rectangle(x, BARRE_Y, 5, 5, i % 4 === 1 ? '#c9f6ff' : tons[i % 3]);
            rectangle(x, BARRE_Y + 5, 5, 5, tons[(i + 2) % 3]);
        }
        rectangle(etat.barre + 5, BARRE_Y, 5, 10, '#4b3a8c');   // attaches
        rectangle(etat.barre + BARRE_L - 10, BARRE_Y, 5, 10, '#4b3a8c');
 
        ctx.globalAlpha = 1;
 
        // Les balles : une lueur chaude, comme au fond de la grotte
        ctx.shadowColor = '#ffb36b';
        ctx.shadowBlur = 18;
        ctx.fillStyle = '#fff1cc';
        for (const b of etat.balles) {
            ctx.beginPath();
            ctx.arc(b.x, b.y, R, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.shadowBlur = 0;
    }
 
    // 60 images de jeu par seconde, quel que soit l'écran
    function boucle(maintenant) {
        if (!enCours) return;
        cumul += borner(maintenant - dernier, 0, 100);
        dernier = maintenant;
        afficherScore();
 
        while (cumul >= 1000 / 60) {
            cumul -= 1000 / 60;
            const fini = simuler();
            if (fini || positions.length >= 30) envoyer();
            if (fini) {
                dessiner();
                message.textContent = 'Vérification...';
                return;
            }
        }
        dessiner();
        requestAnimationFrame(boucle);
    }
 
    bouton.addEventListener('click', compteARebours);
    window.addEventListener('resize', redimensionner);
    redimensionner();
    compteARebours(); // lancement automatique dès l'ouverture de la page
})();
</script>
</body>
</html>
