<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<canvas id="jeu" width="480" height="320"></canvas>

<!-- Popup d'aide affichée à l'arrivée dans le musée -->
<div id="intro" role="dialog" aria-modal="true" aria-labelledby="intro-titre">
  <div class="intro-boite">
    <h2 id="intro-titre">Bienvenue au musée !</h2>
    <p>Pour afficher les détails d'une œuvre, approche-toi et appuie sur <kbd>E</kbd>.</p>
    <button type="button" id="intro-ok">C'est parti !</button>
  </div>
</div>

<!-- Popup de détail d'une œuvre -->
<div id="popup" class="modal cache" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="scrollableBodyDialogLabel">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content popup-boite">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="scrollableBodyDialogLabel"></h1>
        <button type="button" id="popup-lecture" aria-label="Lire la fiche produit à voix haute" aria-pressed="false">
          <svg class="ico-play" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 5 6 9H3v6h3l5 4z" fill="currentColor"/>
            <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
            <path d="M18.5 5.5a9 9 0 0 1 0 13"/>
          </svg>
          <svg class="ico-stop" viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true">
            <rect x="6" y="6" width="12" height="12" rx="1"/>
          </svg>
        </button>
        <button type="button" class="btn-close bg-warning" id="popup-fermer" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <img id="popup-image" class="img-fluid" alt="">
        <br/>
        <div id="popup-variantes"></div>
        <div id="popup-contenu"></div>
      </div>
    </div>
  </div>
</div>

<style>
 html, body { margin:0; padding:0; overflow:hidden; background:#000; }
 #jeu { position:fixed; inset:0; width:100vw; height:100vh; display:block; z-index:1;
        image-rendering:pixelated; image-rendering:crisp-edges; }

/* ===== Overlay ===== */
#popup { position:fixed; inset:0; background:rgba(8,14,28,.78);
         backdrop-filter:blur(3px);
         display:flex; align-items:center; justify-content:center; z-index:100; }
#popup.cache { display:none; }

/* ===== Boîte (variables communes) ===== */
.popup-boite {
  --clair:#d1e3e7;
  --fonce:#36496f;
  --encre:#0f1d38;
  position:relative; max-width:700px; width:90%; max-height:85vh; overflow:auto;
  padding:24px;
  border-width:6px; border-style:solid; border-radius:6px;
  font-family:system-ui, "Segoe UI", Roboto, Arial, sans-serif;
  font-size:1.125rem; line-height:1.65;
}

/* ===== Bouton fermer ===== */
#popup-fermer {
  position:absolute; top:10px; right:10px;
  width:50px; height:50px; padding:0;
  display:inline-flex; align-items:center; justify-content:center;
  background:transparent; filter:none; opacity:1;
  border:3px solid currentColor; border-radius:6px;
  color:var(--bord-fermer);
  font-size:1.6rem; line-height:1; cursor:pointer;
}
#popup-fermer::before { content:"✕"; }
#popup-fermer:hover { background:var(--bord-fermer); color:var(--fond-fermer); }
#popup-fermer:focus-visible { outline:4px solid #ffb000; outline-offset:3px; }

/* ===== Titre ===== */
.popup-boite .modal-title { padding-right:64px; line-height:1.25; font-weight:700; }

/* ===== Image principale ===== */
#popup-image { width:250px; height:250px; display:block; margin:0 auto 14px;
               background:#fff; border:3px solid var(--fonce); border-radius:4px; }

/* ===== Miniatures ===== */
#popup-variantes { display:flex; flex-wrap:wrap; gap:12px; justify-content:center; margin-bottom:25px; }
#popup-variantes img {
  width:80px !important; height:80px !important;
  background:#fff; padding:0; border:3px solid #7b8db0; border-radius:4px;
  transition:transform .15s;
}
#popup-variantes img:hover { transform:translateY(-2px); }
#popup-variantes img.border-primary {
  border-color:var(--sel) !important;
  box-shadow:0 0 0 3px var(--fond-sel), 0 0 0 6px var(--sel);
}

/* ===== Badge ===== */
.badge { display:inline-block; padding:5px 12px; font-size:.95rem; font-weight:700;
         letter-spacing:.05em; text-transform:uppercase; border-radius:3px; margin-bottom:10px; }

/* ===== Texte ===== */
#popup-contenu p { margin:0 0 .9rem; max-width:65ch; white-space:pre-line; }

/* ===== OBJET ORDINAIRE ===== */
.popup-boite.ordinaire {
  --bord-fermer:var(--fonce); --fond-fermer:var(--clair);
  --sel:var(--fonce); --fond-sel:var(--clair);
  background:var(--clair);
  border-color:var(--fonce);
  color:var(--encre);
  box-shadow:
    0 0 0 3px var(--clair),
    0 0 18px 4px rgba(209,227,231,.55),
    0 0 48px 10px rgba(209,227,231,.30);
}
.popup-boite.ordinaire .modal-title,
.popup-boite.ordinaire h1,
.popup-boite.ordinaire h3 { color:var(--fonce); }
.popup-boite.ordinaire .badge { background:var(--fonce); color:#fff; }

/* ===== OBJET TECHNIQUE ===== */
.popup-boite.technique {
  --bord-fermer:var(--clair); --fond-fermer:var(--fonce);
  --sel:var(--clair); --fond-sel:var(--fonce);
  background-color:var(--fonce);
  background-image:
    linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
  background-size:16px 16px;
  border-color:var(--clair);
  color:#fff;
  font-family:ui-monospace, "Cascadia Mono", Consolas, monospace;
  box-shadow:0 0 0 3px var(--fonce), 0 0 30px rgba(209,227,231,.45);
}
.popup-boite.technique .modal-title,
.popup-boite.technique h1,
.popup-boite.technique h3 { color:#fff; text-shadow:none; letter-spacing:.03em; }
.popup-boite.technique h3 { margin:1.2rem 0 .6rem; padding-bottom:.4rem;
                            border-bottom:2px solid var(--clair); }
.popup-boite.technique .badge { background:var(--clair); color:var(--fonce); }
.popup-boite.technique table { width:100%; border-collapse:collapse; margin-top:10px; }
.popup-boite.technique td { border:1px solid var(--clair); padding:8px 10px; vertical-align:top; }
.popup-boite.technique td:first-child { width:35%; color:#e6f2f5; font-weight:700; }
.popup-boite.technique tr:nth-child(even) td { background:rgba(255,255,255,.07); }

/* ===== Accessibilité ===== */
@media (prefers-reduced-motion:reduce) { #popup-variantes img { transition:none; } }
@media (forced-colors:active) { .popup-boite, #popup-fermer { border-color:CanvasText; } }
@media (max-width:576px) {
  .popup-boite { padding:16px; font-size:1.05rem; }
  .popup-boite.technique td { display:block; width:100% !important; }
}
#popup-lecture {
  position:absolute; top:68px; right:10px;
  width:50px; height:50px; padding:0;
  display:inline-flex; align-items:center; justify-content:center;
  background:transparent;
  border:3px solid var(--bord-fermer); border-radius:6px;
  color:var(--bord-fermer);
  cursor:pointer;
}
#popup-lecture:hover,
#popup-lecture[aria-pressed="true"] { background:var(--bord-fermer); color:var(--fond-fermer); }
#popup-lecture:focus-visible { outline:4px solid #ffb000; outline-offset:3px; }

/* ===== Popup d'aide (arrivée) ===== */
#intro { position:fixed; inset:0; background:rgba(8,14,28,.6);
         display:flex; align-items:center; justify-content:center; z-index:90; }
#intro.cache { display:none; }
.intro-boite { background:#d1e3e7; color:#0f1d38; border:6px solid #36496f; border-radius:6px;
               box-shadow:0 0 0 3px #d1e3e7, 0 0 30px rgba(209,227,231,.45);
               max-width:460px; width:90%; padding:24px; text-align:center;
               font-family:system-ui, "Segoe UI", Roboto, Arial, sans-serif; font-size:1.15rem; line-height:1.6; }
.intro-boite h2 { margin:0 0 .6rem; color:#36496f; font-weight:700; }
.intro-boite kbd { display:inline-block; min-width:1.8em; padding:2px 8px; background:#36496f; color:#fff;
                   border-radius:4px; box-shadow:0 3px 0 #0f1d38; font-weight:700; }
#intro-ok { margin-top:14px; padding:10px 22px; background:#36496f; color:#fff; border:3px solid #0f1d38;
            border-radius:6px; font-weight:700; font-size:1rem; cursor:pointer; }
#intro-ok:hover { background:#0f1d38; }
#intro-ok:focus-visible { outline:4px solid #ffb000; outline-offset:3px; }

#popup-lecture .ico-stop { display:none; }
#popup-lecture[aria-pressed="true"] .ico-play { display:none; }
#popup-lecture[aria-pressed="true"] .ico-stop { display:block; }
</style>

<script>
/* ==================================================================
 *  1. CONFIGURATION
 * ================================================================== */
const CONFIG = {
  // Le décor est cherché d'abord sur votre serveur (dossier public/), puis à l'URL de secours
  fond: 'assets/musee/interieur_musee.png',
  fondSecours: 'https://nuit-info.univ-brest.fr/~team1/musee/interieur_musee.png',

  // Zone utile de l'image (sans les marges blanches) : x, y, largeur, hauteur
  rognage: { x: 22, y: 40, w: 1151, h: 770 },

  vitesse: 4,                                   // pixels de l'image par image affichée

  pingouin: {
    images: {
      haut:   ['assets/pingu_dos_1.png',    'assets/pingu_dos_2.png'],
      bas:    ['assets/pingu_face_1.png',   'assets/pingu_face_2.png'],
      gauche: ['assets/pingu_gauche_1.png', 'assets/pingu_gauche_2.png'],
      droite: ['assets/pingu_droite_1.png', 'assets/pingu_droite_2.png'],
    },
    w: 44, h: 66,
    vitesseAnim: 0.11,
    depart: { x: 608, y: 735 },
  },

  tailleZone: 76,               // taille de la zone cliquable autour de chaque objet
  distanceInteraction: 150,     // distance pour ouvrir avec [E] (les blocs gardent le pingouin à distance)
  debug: false,                 // true = affiche les obstacles en rouge
};

/* ------------------------------------------------------------------
 *  CARTE DES ŒUVRES
 *  Coordonnées relevées sur l'image ORIGINALE (1200x965) ; elles sont
 *  converties automatiquement vers la zone rognée.
 *  L'ordre = l'ordre des œuvres renvoyées par la base de données :
 *  la 1re œuvre va sur le 1er emplacement, etc.
 * ------------------------------------------------------------------ */
const EMPLACEMENTS_IMAGE = [
  // Plateforme en haut à gauche
  { nom: 'Gants',        id:13,    x: 245,  y: 145 },
  { nom: 'Partition',     id: 7,  x: 372,  y: 145 },
  { nom: 'Casque audio',   id:8,  x: 512,  y: 140 },
  // Plateforme en haut à droite
  { nom: 'Casque VR',    id:9,    x: 797,  y: 190 },
  // Colonne de gauche
  { nom: 'Cornet / foret', id:15,   x: 52,   y: 170 },
  { nom: 'Bouteille',     id:18,   x: 50,   y: 285 },
  { nom: 'Câble',         id:4,   x: 48,   y: 400 },
  // Plateforme du milieu
  { nom: 'Casque moto',  id:6,    x: 196,  y: 350 },
  { nom: 'Ordinateur',    id:5,   x: 306,  y: 352 },
  { nom: 'Cerveau',     id:17,     x: 412,  y: 348 },
  { nom: 'Code',        id:12,     x: 531,  y: 350 },
  // Petite plateforme
  { nom: 'Livre ouvert',  id:20,   x: 309,  y: 555 },
  { nom: 'T-shirt',     id:3,     x: 431,  y: 555 },
  // Plateforme du bas
  { nom: 'Chaussettes',   id:1,   x: 191,  y: 658 },
  { nom: 'Seringue',       id:11,  x: 305,  y: 652 },
  { nom: 'Pile de livres',  id:19, x: 431,  y: 659 },
  { nom: 'Vélo',         id:2,    x: 536,  y: 659 },
  // Plateforme en bas à droite
  { nom: 'Roche lunaire',  id:10,  x: 925,  y: 657 },
  { nom: 'Journal',      id:16,    x: 1023, y: 662 },
  { nom: 'Soleil',     id:14,      x: 1133, y: 660 },
];

const R = CONFIG.rognage;
const SW = R.w, SH = R.h;                                   // taille du monde
const enMonde = (x, y) => ({ x: x - R.x, y: y - R.y });

// Obstacles : les blocs qui portent les objets, les meubles et le mur du haut.
// Coordonnées de l'image ORIGINALE (1200x965) : x, y, w, h
const OBSTACLES = [
  // Plateforme en haut à gauche (en deux morceaux, car elle a un décrochement)
  { nom: 'Haut gauche (haut)',   x: 185, y: 80,  w: 415, h: 55  },
  { nom: 'Haut gauche (bas)',    x: 133, y: 130, w: 522, h: 117 },
  // Plateforme en haut à droite (casque VR)
  { nom: 'Haut droite',          x: 708, y: 130, w: 419, h: 170 },
  { nom: 'Mur haut droite',      x: 700, y: 40,  w: 473, h: 90  },
  // Colonne de gauche (cornet, bouteille, câble)
  { nom: 'Colonne gauche',       x: 25,  y: 80,  w: 53,  h: 425 },
  // Plateforme du milieu (casque moto, ordinateur, cerveau, code)
  { nom: 'Milieu',               x: 133, y: 290, w: 468, h: 167 },
  // Petite plateforme (livre, T-shirt) + plateforme du bas
  { nom: 'Petite plateforme',    x: 238, y: 500, w: 259, h: 105 },
  { nom: 'Bas gauche',           x: 133, y: 603, w: 468, h: 167 },
  // Plateforme en bas à droite (roche, journal, soleil)
  { nom: 'Bas droite',           x: 866, y: 603, w: 307, h: 167 },
  // Meubles autour du grand trou noir
  { nom: 'Trou noir',            x: 657, y: 330, w: 258, h: 225 },
  { nom: 'Banc jaune bas',       x: 657, y: 560, w: 155, h: 160 },
  { nom: 'Meuble droite',        x: 1130, y: 330, w: 43, h: 190 },
].map(o => ({ ...o, x: o.x - R.x, y: o.y - R.y }));

// Porte de sortie sur le côté GAUCHE de la salle (coordonnées du monde rogné)
// Le pingouin sort en marchant vers la gauche, dans le couloir sous la colonne.
const SORTIES = [
  { x: 0, y: 500, w: 28, h: 230, url: <?= json_encode(site_url('/?depuis=musee')) ?> },
];

// Œuvres venant de la base de données (Controller → vue)
const OEUVRES  = <?= json_encode(array_values($oeuvres), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
const BASE_URL = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;


/* ==================================================================
 *  2. CHARGEMENT DES IMAGES
 * ================================================================== */
const url = u => !u ? null : (/^https?:\/\//.test(u) ? u : BASE_URL + u.replace(/^\//, ''));
const DOSSIER_OEUVRES = 'assets/oeuvres/';
const urlOeuvre = u => {
  if (!u) return null;
  if (/^https?:\/\//.test(u)) return u;                       // serveur Decathlon : inchangé
  if (u.startsWith('assets/')) return url(u);                  // chemin déjà complet
  return url(DOSSIER_OEUVRES + u.replace(/^\//, ''));          // nom seul -> assets/oeuvres/nom
};

function charger(src) {
  const img = new Image();
  img.ok = false;
  if (src) {
    img.onload  = () => img.ok = true;
    img.onerror = () => console.warn('Image introuvable :', url(src));
    img.src = url(src);
  }
  return img;
}

// Décor : essaie chaque source jusqu'à ce qu'une fonctionne
const fond = new Image();
fond.ok = false; fond.echec = false;
const sourcesFond = [url(CONFIG.fond), CONFIG.fondSecours].filter(Boolean);
let essaiFond = 0;
function essayerFond() {
  if (essaiFond >= sourcesFond.length) { fond.echec = true; return; }
  fond.src = sourcesFond[essaiFond++];
}
fond.onload  = () => fond.ok = true;
fond.onerror = () => { console.warn('Décor introuvable :', fond.src); essayerFond(); };
essayerFond();

const IMG = {
  fond,
  pingouin: Object.fromEntries(
    Object.entries(CONFIG.pingouin.images).map(([dir, liste]) => [dir, liste.map(charger)])
  ),
};

// Une zone cliquable par emplacement, reliée à son œuvre par l'id
const zones = EMPLACEMENTS_IMAGE.map(e => {
  const oeuvre = OEUVRES.find(o => String(o.id) === String(e.id));
  if (!oeuvre) {
    console.warn("Aucune œuvre avec l'id", e.id, 'pour', e.nom);
    return null;
  }
  return { ...enMonde(e.x, e.y), nom: e.nom, oeuvre };
}).filter(Boolean);


/* ==================================================================
 *  3. CANVAS PLEIN ÉCRAN + CAMÉRA
 * ================================================================== */
const canvas = document.getElementById('jeu');
const ctx = canvas.getContext('2d');
let W = 0, H = 0, echelle = 1, camX = 0, camY = 0;

function redimensionner() {
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
  ctx.imageSmoothingEnabled = false;
}
addEventListener('resize', redimensionner);
redimensionner();

// Le décor remplit tout l'écran (mode "cover") ; la caméra suit le pingouin
function majCamera() {
  echelle = Math.max(W / SW, H / SH);
  const maxX = SW * echelle - W, maxY = SH * echelle - H;
  camX = Math.max(0, Math.min(joueur.x * echelle - W / 2, maxX));
  camY = Math.max(0, Math.min((joueur.y - 30) * echelle - H / 2, maxY));
}


/* ==================================================================
 *  4. ÉTAT DU JEU + CLAVIER
 * ================================================================== */
const joueur = { x: CONFIG.pingouin.depart.x, y: CONFIG.pingouin.depart.y, dir: 'haut', anim: 0, bouge: false };
const touches = {};

addEventListener('keydown', e => {
  if (introOuverte()) {                                   // popup d'aide : Entrée, Espace, E ou Échap la ferme
    if (['enter', ' ', 'e', 'escape'].includes(e.key.toLowerCase())) { e.preventDefault(); fermerIntro(); }
    return;
  }
  if (popupOuverte()) { if (e.key === 'Escape') fermerPopup(); return; }
  touches[e.key.toLowerCase()] = true;
  if (['e', 'enter', ' '].includes(e.key.toLowerCase()) && zoneProche()) ouvrirPopup(zoneProche().oeuvre);
  if (e.key.startsWith('Arrow') || e.key === ' ') e.preventDefault();
});
addEventListener('keyup', e => touches[e.key.toLowerCase()] = false);
const appuye = (...k) => k.some(t => touches[t]);

const dans = (x, y, r) => x > r.x && x < r.x + r.w && y > r.y && y < r.y + r.h;

// Zone des pieds du pingouin (x, y = point entre ses pieds)
const PIEDS = { w: 30, h: 14 };

function bloque(x, y) {
  if (x < 14 || x > SW - 14 || y < 30 || y > SH - 1) return true;
  const px = x - PIEDS.w / 2, py = y - PIEDS.h, pw = PIEDS.w, ph = PIEDS.h;
  return OBSTACLES.some(o => px < o.x + o.w && px + pw > o.x && py < o.y + o.h && py + ph > o.y);
}

function deplacer() {
  let dx = 0, dy = 0;
  if (appuye('arrowleft', 'q', 'a'))  { dx = -1; joueur.dir = 'gauche'; }
  if (appuye('arrowright', 'd'))      { dx =  1; joueur.dir = 'droite'; }
  if (appuye('arrowup', 'z', 'w'))    { dy = -1; joueur.dir = 'haut'; }
  if (appuye('arrowdown', 's'))       { dy =  1; joueur.dir = 'bas'; }
  if (dx && dy) { dx *= 0.707; dy *= 0.707; }

  joueur.bouge = !!(dx || dy);
  const nx = joueur.x + dx * CONFIG.vitesse, ny = joueur.y + dy * CONFIG.vitesse;
  if (!bloque(nx, joueur.y)) joueur.x = nx;
  if (!bloque(joueur.x, ny)) joueur.y = ny;
  joueur.anim = joueur.bouge ? joueur.anim + CONFIG.pingouin.vitesseAnim : 0;

  const sortie = SORTIES.find(s => dans(joueur.x, joueur.y, s));
  if (sortie) window.location.href = sortie.url;
}

function zoneProche() {
  let best = null, dmin = CONFIG.distanceInteraction;
  for (const z of zones) {
    const d = Math.hypot(joueur.x - z.x, (joueur.y - CONFIG.pingouin.h / 2) - z.y);
    if (d < dmin) { dmin = d; best = z; }
  }
  return best;
}


/* ==================================================================
 *  5. DESSIN
 * ================================================================== */
function dessinerPingouin() {
  const frames = IMG.pingouin[joueur.dir];
  const i = joueur.bouge ? Math.floor(joueur.anim) % frames.length : 0;
  const img = frames[i];

  // 70x70 pixels à l'écran, comme dans le village, quelle que soit la taille de la fenêtre
  const taille = 70 / echelle;
  const x = joueur.x - taille / 2;   // centré horizontalement sur le joueur
  const y = joueur.y - taille;       // les pieds sont sur joueur.y

  if (img && img.ok) ctx.drawImage(img, x, y, taille, taille);
  else { ctx.fillStyle = '#1d1d2b'; ctx.fillRect(x, y, taille, taille); }
}

// Simple cadre doré autour de l'objet proche (plus de bulle blanche)
function dessinerSurbrillance(z) {
  const t = CONFIG.tailleZone;
  ctx.save();
  ctx.globalAlpha = 0.65 + 0.35 * Math.sin(performance.now() / 180);
  ctx.strokeStyle = '#ffd54a';
  ctx.lineWidth = 4;
  ctx.strokeRect(z.x - t / 2, z.y - t / 2, t, t);
  ctx.restore();
}

function boucle() {
  if (!popupOuverte() && !introOuverte()) deplacer();
  majCamera();

  ctx.setTransform(1, 0, 0, 1, 0, 0);
  ctx.fillStyle = '#10141f';
  ctx.fillRect(0, 0, W, H);

  // Décor rogné, étiré sur tout l'écran
  ctx.setTransform(echelle, 0, 0, echelle, -camX, -camY);
  ctx.imageSmoothingEnabled = false;
  if (IMG.fond.ok) ctx.drawImage(IMG.fond, R.x, R.y, R.w, R.h, 0, 0, SW, SH);
  else {
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.fillStyle = '#fff'; ctx.font = '16px monospace'; ctx.textAlign = 'center';
    if (IMG.fond.echec) {
      ctx.fillText('Image du décor introuvable :', W / 2, H / 2 - 12);
      sourcesFond.forEach((u, i) => ctx.fillText(u, W / 2, H / 2 + 12 + i * 20));
    } else ctx.fillText('Chargement…', W / 2, H / 2);
    ctx.setTransform(echelle, 0, 0, echelle, -camX, -camY);
  }

  // Porte de gauche
  SORTIES.forEach(p => {
    ctx.fillStyle = '#2b1a0d';
    ctx.fillRect(0, p.y, 12, p.h);
    ctx.strokeStyle = '#ffd54a'; ctx.lineWidth = 3;
    ctx.strokeRect(1.5, p.y + 1.5, 9, p.h - 3);
  });

  if (CONFIG.debug) {
    ctx.fillStyle = 'rgba(255,0,0,.35)';
    OBSTACLES.forEach(o => ctx.fillRect(o.x, o.y, o.w, o.h));
  }

  const proche = zoneProche();
  if (proche && !popupOuverte() && !introOuverte()) dessinerSurbrillance(proche);
  dessinerPingouin();

  requestAnimationFrame(boucle);
}


/* ==================================================================
 *  6. CLIC SUR UNE ŒUVRE
 * ================================================================== */
function zoneSousSouris(e) {
  const mx = (e.clientX + camX) / echelle;
  const my = (e.clientY + camY) / echelle;
  const t = CONFIG.tailleZone / 2;
  return zones.find(z => Math.abs(mx - z.x) < t && Math.abs(my - z.y) < t);
}
canvas.addEventListener('click', e => { if (introOuverte()) return; const z = zoneSousSouris(e); if (z) ouvrirPopup(z.oeuvre); });
canvas.addEventListener('mousemove', e => canvas.style.cursor = zoneSousSouris(e) ? 'pointer' : 'default');


/* ==================================================================
 *  7. POPUP
 * ================================================================== */
// Popup d'aide affichée à l'arrivée
const intro = document.getElementById('intro');
const introOuverte = () => !intro.classList.contains('cache');
function fermerIntro() {
  intro.classList.add('cache');
  Object.keys(touches).forEach(k => touches[k] = false);
  canvas.focus();
}
document.getElementById('intro-ok').addEventListener('click', fermerIntro);
intro.addEventListener('click', e => { if (e.target === intro) fermerIntro(); });
document.getElementById('intro-ok').focus();

const popup = document.getElementById('popup');
const popupOuverte = () => !popup.classList.contains('cache');

const el = (tag, texte, classe) => {
  const e = document.createElement(tag);
  if (texte != null) e.textContent = texte;
  if (classe) e.className = classe;
  return e;
};

// =====================================================
//  LECTURE VOCALE
// =====================================================
const btnLecture   = document.getElementById('popup-lecture');
const lectureDispo = 'speechSynthesis' in window;
let uCourante = null;

const VOIX_PREFEREES = [
  'Denise', 'Henri',
  'Hortense', 'Paul',
  'Amélie', 'Thomas', 'Audrey',
  'Google français'
];
const VITESSE = 0.95;
const HAUTEUR = 1;
const VOLUME  = 1;

function choisirVoix() {
  const fr = speechSynthesis.getVoices()
    .filter(v => v.lang.toLowerCase().startsWith('fr'));
  for (const nom of VOIX_PREFEREES) {
    const trouvee = fr.find(v => v.name.includes(nom));
    if (trouvee) return trouvee;
  }
  return fr[0] || null;
}

if (lectureDispo) speechSynthesis.onvoiceschanged = () => speechSynthesis.getVoices();

function texteFiche() {
  const parties = [document.getElementById('scrollableBodyDialogLabel').textContent];


  document.getElementById('popup-contenu').childNodes.forEach(n => {
    if (n.tagName === 'TABLE') {
      n.querySelectorAll('tr').forEach(tr => {
        const [k, v] = tr.children;
        parties.push(k.textContent + ' : ' + v.textContent);
      });
    } else if (n.textContent.trim()) {
      parties.push(n.textContent);
    }
  });

  return parties.join('. ')
    .replace(/\p{Extended_Pictographic}/gu, '')
    .replace(/(\d)\/5/g, '$1 sur 5')
    .replace(/CO₂e/g, 'CO2 équivalent')
    .replace(/(\d)\.(\d)/g, '$1,$2')
    .replace(/\s+/g, ' ')
    .trim();
}

function etatLecture(actif) {
  btnLecture.setAttribute('aria-pressed', actif ? 'true' : 'false');
  btnLecture.setAttribute('aria-label',
    actif ? 'Arrêter la lecture' : 'Lire la fiche produit à voix haute');
}

function arreterLecture() {
  if (!lectureDispo) return;
  uCourante = null;
  speechSynthesis.cancel();
  etatLecture(false);
}

function lireFiche() {
  if (!lectureDispo) return;

  if (btnLecture.getAttribute('aria-pressed') === 'true') { arreterLecture(); return; }

  const texte = texteFiche();
  if (!texte) return;

  speechSynthesis.cancel();
  const u = new SpeechSynthesisUtterance(texte);
  u.lang   = 'fr-FR';
  u.rate   = VITESSE;
  u.pitch  = HAUTEUR;
  u.volume = VOLUME;

  const voix = choisirVoix();
  if (voix) u.voice = voix;

  uCourante = u;
  u.onend = u.onerror = () => { if (uCourante === u) arreterLecture(); };

  etatLecture(true);
  speechSynthesis.speak(u);
}

if (lectureDispo) btnLecture.addEventListener('click', lireFiche);
else btnLecture.hidden = true;

// =====================================================
//  POPUP
// =====================================================
function ouvrirPopup(o) {
  arreterLecture();
  Object.keys(touches).forEach(k => touches[k] = false);

  const technique = o.categorie === 'technique';
  const boite = document.querySelector('.popup-boite');
  boite.classList.remove('technique', 'ordinaire');
  boite.classList.add(technique ? 'technique' : 'ordinaire');
  document.getElementById('popup-fermer').classList.toggle('btn-close-white', technique);

  const principale = document.getElementById('popup-image');
  const srcPrincipale = urlOeuvre(o.image) || '';
  principale.src = srcPrincipale;
  principale.alt = o.titre || '';

  const conteneur = document.getElementById('popup-variantes');
  conteneur.innerHTML = '';

  let variantes = o.images;
  if (typeof variantes === 'string') {
    try { variantes = JSON.parse(variantes); } catch { variantes = []; }
  }
  if (!Array.isArray(variantes)) variantes = [];

  if (variantes.length > 0) {
    const toutes = [...new Set([srcPrincipale, ...variantes].filter(Boolean))];

    toutes.forEach((src, i) => {
      const mini = document.createElement('img');
      mini.src = src;
      mini.alt = 'Variante ' + (i + 1);
      mini.loading = 'lazy';
      mini.className = 'img-thumbnail';
      mini.style.cssText = 'width:70px;height:70px;object-fit:cover;cursor:pointer;';
      if (src === srcPrincipale) mini.classList.add('border-primary');

      mini.addEventListener('click', () => {
        principale.src = src;
        conteneur.querySelectorAll('img').forEach(m => m.classList.remove('border-primary'));
        mini.classList.add('border-primary');
      });

      conteneur.appendChild(mini);
    });
  }

  document.getElementById('scrollableBodyDialogLabel').textContent = o.titre || '';

  const contenu = document.getElementById('popup-contenu');
  contenu.innerHTML = '';

  contenu.appendChild(el('span', technique ? '⚙ Objet technique' : '🧦 Objet ordinaire', 'badge'));

  if (!technique) {
    if (o.artiste)      contenu.appendChild(el('p', 'Par ' + o.artiste));
    if (o.annee_crea)   contenu.appendChild(el('p', '📅 Année de création : ' + o.annee_crea));
    if (o.accroche)     contenu.appendChild(el('p', o.accroche));
    if (o.description)  contenu.appendChild(el('p', o.description));
    if (o.prix != null) contenu.appendChild(el('p', '💰 ' + o.prix + ' €'));
    if (o.note != null) contenu.appendChild(el('p', '⭐ ' + o.note + '/5'));
  } else {
    if (o.accroche) contenu.appendChild(el('p', o.accroche));
    const descriptif = o.descriptif ?? o.description;
    if (descriptif) contenu.appendChild(el('p', descriptif));

    const lignes = [
      ['Fabricant', o.artiste],
      ['Année de création', o.annee_crea],
      ['Type',      o.nature],
      ['Prix',      o.prix != null ? o.prix + ' €' : null],
      ['Note',      o.note != null ? o.note + '/5 (' + (o.nbAvis ?? o.nb_avis ?? 0) + ' avis)' : null],
      ['Empreinte carbone', o.co2 != null ? o.co2 + ' kg CO₂e' : null],
      ['Couleurs',  (o.couleurs || []).join(', ')],
      ['Usages',    (o.sports || []).join(', ')],
      ...(o.avantages || []).map(a => [a.titre, a.texte]),
    ].filter(([, v]) => v);

    const table = el('table', null, 'table table-sm');
    lignes.forEach(([k, v]) => {
      const tr = el('tr');
      tr.appendChild(el('td', k));
      tr.appendChild(el('td', v));
      table.appendChild(tr);
    });

    contenu.appendChild(el('h3', 'Fiche technique'));
    contenu.appendChild(table);
  }

  popup.classList.remove('cache');
}

function fermerPopup() {
  arreterLecture();
  popup.classList.add('cache');
}

document.getElementById('popup-fermer').onclick = fermerPopup;
popup.addEventListener('click', e => { if (e.target === popup) fermerPopup(); });

boucle();
</script>

<?= $this->endSection() ?>