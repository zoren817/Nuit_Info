<!DOCTYPE html>
<html>
<meta charset="utf-8">
    <style>
        #body {
    background-color: #c5edfa;
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    align-items:center;
}

#entete {
    width: 100%;
    height: 150px;
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    align-items: center;

}

h1 {
    font-family: NSimSun;
    font-size: 60px;
}
h2 {
    font-family: NSimSun;
    font-size: 45px;
}

#titre{

    width: 100%;
    height: 290px;
    display:flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
}

#colonne{
    display: flex;
    flex-direction: column;
    align-items: center;
}

#sommaire {
    list-style-type: none;
    font-family: NSimSun;
    width: 85%;
    height: 22px;
    display:flex;
    flex-direction:row;
    justify-content:space-around;
    align-items:center;
    border:1px solid black;
    background-color:#66b4f3;
    border-radius: 5px;
}

#imp {
    font-weight: bold;
    font-size: 20px;
}

#iles {
    width: 75%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}

@media only screen and (max-width: 600px) {
    body {
        font-size: 10px;
    }
    h1 {
        font-size:40px
    }
    img {
        width: 25%;
        height: 45%;
    }
    h2 {
        font-size: 25px;
    }
    #text {
        font-size: 75%;
    }
    #imp {
        font-size: 10px;
    }
    #montee {
        flex-direction: column;
    }
}

#diapo {
    display: flex;
    flex-direction: column;
    width: 600px;
}

#slides {
    display: flex;
    justify-content: center;
    width: 100%;
}

#control {
    display: flex;
    justify-content: space-around;
    align-items: center;
    width: 100%;
    height: 50px;
}

#controlV2 {
    display: flex;
    justify-content: space-around;
    align-items: center;
    width: 100%;
}
/* fenetre de jeu (la "camera") */
#container {
    width: 100vw;
    height: 100vh;
    height: 100dvh;
    position: relative;
    overflow: hidden;
}
/* la carte complete, deplacee par le JS pour suivre le pingouin */
#monde {
    position: absolute;
    top: 0;
    left: 0;
    width: 2000px;
    height: 1500px;
    background-image: url("https://nuit-info.univ-brest.fr/~team1/img/casino.png");
    background-size: 100% 100%;
    image-rendering: pixelated;
    will-change: transform;
}
/* le pingouin est deplace par le JS avec transform: translate(...) */
#animate {
    width: 70px;
    height: 70px;
    position: absolute;
    top: 0;
    left: 0;
    background-image: url("https://nuit-info.univ-brest.fr/~team1/img/pingu_dos_1.png");
    background-size: cover;
    will-change: transform;
}
#jeu {
    display: flex;
    flex-direction: column;
    align-items: left;
    margin: 0;
    overflow: hidden;
}

/* boite de dialogue qui s'ouvre sur une zone de passage */
#boite {
    border: 2px solid #444;
    border-radius: 15px;
    background: #c5edfa;
    padding: 20px 30px;
    max-width: 420px;
    text-align: center;
    font-family: NSimSun, sans-serif;
}
#boite::backdrop {
    background: rgba(0, 0, 0, 0.5);
}
#boite h2 {
    font-size: 28px;
    margin-top: 0;
}
#boite p {
    font-size: 18px;
}
#boite-boutons {
    display: flex;
    justify-content: space-around;
    margin-top: 20px;
}
#boite-lien, #boite-fermer {
    padding: 0.6em 1.2em;
    border-radius: 5px;
    background: #9eedf7;
    border: 1px solid #444;
    color: black;
    font-size: 16px;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
}
#boite-lien:hover, #boite-fermer:hover {
    background: #66b4f3;
}

/* popup de bienvenue (meme style que la boite de dialogue) */
#bienvenue {
    border: 2px solid #444;
    border-radius: 15px;
    background: #c5edfa;
    padding: 20px 30px;
    max-width: 420px;
    text-align: center;
    font-family: NSimSun, sans-serif;
}
#bienvenue::backdrop {
    background: rgba(0, 0, 0, 0.5);
}
#bienvenue h2 {
    font-size: 28px;
    margin-top: 0;
}
#bienvenue p {
    font-size: 18px;
}
#bienvenue-fermer {
    margin-top: 10px;
    padding: 0.6em 1.2em;
    border-radius: 5px;
    background: #9eedf7;
    border: 1px solid #444;
    font-size: 16px;
    font-family: inherit;
    cursor: pointer;
}
#bienvenue-fermer:hover {
    background: #66b4f3;
}

/* bouton en haut a droite pour rouvrir la popup */
#bouton-bienvenue {
    position: fixed;
    top: 15px;
    right: 15px;
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid #444;
    background: #9eedf7;
    font-family: NSimSun, sans-serif;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
}
#bouton-bienvenue:hover {
    background: #66b4f3;
}

/* ---------- BLACKJACK ---------- */
#blackjack {
    border: 2px solid #444;
    border-radius: 15px;
    background: #c5edfa;
    padding: 15px 25px;
    width: min(680px, 92vw);
    text-align: center;
    font-family: NSimSun, sans-serif;
}
#blackjack::backdrop {
    background: rgba(0, 0, 0, 0.6);
}
#blackjack h2 {
    font-size: 28px;
    margin: 0 0 5px 0;
}
.bj-zone {
    margin: 8px 0;
}
.bj-zone h3 {
    margin: 4px 0;
    font-size: 18px;
}
.bj-main {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    min-height: 13.5em;
    font-size: 12px;
}
#bj-message {
    font-size: 20px;
    font-weight: bold;
    min-height: 28px;
    margin: 8px 0;
}
#bj-stats {
    font-size: 14px;
    margin-bottom: 8px;
}
#bj-boutons {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 8px;
}
#bj-boutons button {
    padding: 0.6em 1.2em;
    border-radius: 5px;
    background: #9eedf7;
    border: 1px solid #444;
    font-size: 16px;
    font-family: inherit;
    cursor: pointer;
}
#bj-boutons button:hover:not(:disabled) {
    background: #66b4f3;
}
#bj-boutons button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* carte facon carte a collectionner (tout est en "em" : la taille se regle avec font-size) */
.carte {
    width: 9em;
    height: 13em;
    box-sizing: border-box;
    border-radius: 0.8em;
    padding: 0.4em;
    background: linear-gradient(135deg, #f9e27d, #e0a526 55%, #f9e27d);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.45);
    font-family: Arial, Helvetica, sans-serif;
    color: #222;
    text-align: left;
    animation: pioche 0.3s ease-out;
}
.carte-interieur {
    height: 100%;
    box-sizing: border-box;
    border-radius: 0.5em;
    background: #fdf6d8;
    padding: 0.3em;
    display: flex;
    flex-direction: column;
}
.carte-entete {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 0.3em;
}
.carte-nom {
    font-size: 0.85em;
    font-weight: bold;
    line-height: 1.1;
    overflow: hidden;
}
.carte-valeur {
    font-size: 0.8em;
    font-weight: bold;
    color: #c0392b;
    white-space: nowrap;
}
.carte-valeur b {
    font-size: 1.6em;
}
.carte-image {
    height: 6em;
    margin: 0.25em 0;
    border: 0.25em solid;
    border-image: linear-gradient(135deg, #e8e8e8, #8f8f8f, #f4f4f4, #8f8f8f) 1;
    background: linear-gradient(135deg, #7ec8e3, #c9a7eb, #f7c6c7);
    overflow: hidden;
}
.carte-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.carte-type {
    font-size: 0.6em;
    font-style: italic;
    text-align: center;
    background: #e9dca6;
    border-radius: 0.5em;
    padding: 0.1em 0;
}
.carte-texte {
    flex: 1;
    font-size: 0.65em;
    line-height: 1.2;
    margin-top: 0.3em;
    border-top: 1px solid #c9b86a;
    padding-top: 0.3em;
}
.carte-pied {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.55em;
    color: #555;
}
.carte-rond {
    width: 2em;
    height: 2em;
    border-radius: 50%;
    background: #c0392b;
    color: white;
    font-weight: bold;
    font-size: 1.3em;
    display: flex;
    align-items: center;
    justify-content: center;
}
.carte.dos {
    background: linear-gradient(135deg, #1d4f91, #4a90d9);
    border: 0.3em solid #f3f3f3;
}
.carte.dos::after {
    content: "";
    display: block;
    width: 3.5em;
    height: 3.5em;
    margin: 4.2em auto 0;
    border-radius: 50%;
    border: 0.3em solid #f3f3f3;
    background: linear-gradient(#e74c3c 50%, #f3f3f3 50%);
}
@keyframes pioche {
    from { transform: translateY(-20px) scale(0.8); opacity: 0; }
    to   { transform: none; opacity: 1; }
}
@media only screen and (max-width: 600px) {
    .bj-main { font-size: 9px; }
}

        </style>
    <script>
//partie diaporama
let sIndex = 0;
setInterval(next, 5000, 1);

function next(n) {
    sIndex += n
    displaySlide()

}

function image(n){
    sIndex = n
    displaySlide()
}

function displaySlide() {
    let i;
    let slides = document.getElementsByClassName("slides");
    if (slides.length == 0) return; // pas de diaporama sur cette page

    if (sIndex >= slides.length) {
        sIndex = 0;
    }

    if (sIndex < 0) {
        sIndex = slides.length - 1;
    }

    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }

    slides[sIndex].style.display = "block";
}

//partie pingouin

// dossier des images
const IMG_URL = "https://nuit-info.univ-brest.fr/~team1/img/";

// la carte fait 2000x2000 (cf. #monde dans le CSS)
const MAP_W = 2000;
const MAP_H = 1500;



let posx = 800;
let posy = 1300;

let score = 0;

let pos2x = 0;
let pos2y = 0;

// ---------- DEPLACEMENT FLUIDE ----------
const SPEED = 320;          // vitesse en pixels par seconde
const FRAME_TIME = 0.15;    // duree d'une image de marche (en secondes)

const keys = {};            // touches fleches actuellement enfoncees
let direction = "face";     // face, dos, gauche, droite
let animTime = 0;
let spriteActuel = "";

// precharge les images du pingouin pour eviter les clignotements
["face", "dos", "gauche", "droite"].forEach(function (dir) {
    [1, 2].forEach(function (n) {
        new Image().src = IMG_URL + "pingu_" + dir + "_" + n + ".png";
    });
});

document.addEventListener("keydown", function (e) {
    if (boiteOuverte) return; // pas de deplacement pendant la boite de dialogue
    if (e.key.startsWith("Arrow")) {
        keys[e.key] = true;
        e.preventDefault(); // evite que la page defile avec les fleches
    }
});
document.addEventListener("keyup", function (e) {
    delete keys[e.key];
});
// si la fenetre perd le focus, on relache toutes les touches
window.addEventListener("blur", function () {
    for (let k in keys) delete keys[k];
});

let dernierTemps = 0;

function boucle(temps) {
    let dt = Math.min((temps - dernierTemps) / 1000, 0.05); // secondes ecoulees
    dernierTemps = temps;

    // jeu en pause tant que la boite de dialogue est ouverte
    if (boiteOuverte) {
        requestAnimationFrame(boucle);
        return;
    }

    // direction demandee (plusieurs touches possibles en meme temps)
    let dx = (keys["ArrowRight"] ? 1 : 0) - (keys["ArrowLeft"] ? 1 : 0);
    let dy = (keys["ArrowDown"] ? 1 : 0) - (keys["ArrowUp"] ? 1 : 0);
    let bouge = (dx != 0 || dy != 0);

    if (bouge) {
        // meme vitesse en diagonale
        let longueur = Math.hypot(dx, dy);
        let vx = dx / longueur * SPEED * dt;
        let vy = dy / longueur * SPEED * dt;

        // on teste chaque axe separement : le pingouin glisse le long des obstacles
        let nx = Math.max(0, Math.min(MAP_W - 70, posx + vx));
        if (!bloque(nx, posy)) posx = nx;
        let ny = Math.max(0, Math.min(MAP_H - 70, posy + vy));
        if (!bloque(posx, ny)) posy = ny;

        // image du pingouin : gauche/droite prioritaire en diagonale
        if (dx != 0) {
            direction = dx > 0 ? "droite" : "gauche";
        } else {
            direction = dy > 0 ? "face" : "dos";
        }
        animTime += dt;
        collision();
        verifierZones();
    } else {
        animTime = 0; // a l'arret : image de repos
    }

    // alterne les 2 images de marche tant que le pingouin avance
    let numero = (Math.floor(animTime / FRAME_TIME) % 2) + 1;
    let sprite = "pingu_" + direction + "_" + numero + ".png";
    let elem = document.getElementById("animate");
    if (sprite != spriteActuel) {
        elem.style.backgroundImage = 'url("' + IMG_URL + sprite + '")';
        spriteActuel = sprite;
    }

    elem.style.transform = "translate(" + Math.round(posx) + "px, " + Math.round(posy) + "px)";
    updateCamera();

    requestAnimationFrame(boucle);
}

// deplace la carte pour garder le pingouin au centre de la fenetre
function updateCamera() {
    let vue = document.getElementById("container");
    let monde = document.getElementById("monde");
    if (!vue || !monde) return;

    let camX = posx + 35 - vue.clientWidth / 2;
    let camY = posy + 35 - vue.clientHeight / 2;

    // la camera ne sort pas de la carte
    camX = Math.max(0, Math.min(MAP_W - vue.clientWidth, camX));
    camY = Math.max(0, Math.min(MAP_H - vue.clientHeight, camY));

    monde.style.transform = "translate(" + Math.round(-camX) + "px, " + Math.round(-camY) + "px)";
}

// ---------- COLLISIONS AVEC LA CARTE ----------
// Les obstacles sont donnes en coordonnees de l'image d'origine (1472x1472),
// ils sont convertis automatiquement a la taille de la carte (MAP_W).
// Pour en ajouter : { x: gauche, y: haut, w: largeur, h: hauteur }
// Appuie sur la touche "d" en jeu pour les afficher en rouge et les ajuster.
const IMG_SIZE = 1472;
const SCALE = MAP_W / IMG_SIZE;
const obstacles = [
    { x: 0,  y: 1060,  w: 2000, h: 1500},  // mur du bas
    { x: 0,  y: 0,  w: 2000, h: 155},  // mur du haut
    { x: 0,  y: 0,  w: 20, h: 1500 },// mur gauche
    { x: 1447,  y: 0,  w: 30, h: 1500 },// mur droit
    { x: 1113,  y: 710,  w: 210, h: 180 },// table roulette droite
    { x: 145,  y: 720,  w: 210, h: 180 },// table roulette gauche
    { x: 140,  y: 586,  w: 60, h: 40 },// poteau gauche
    { x: 510,  y: 586,  w: 60, h: 40 },// poteau gauche milieu
    { x: 900,  y: 586,  w: 60, h: 40 },// poteau droite milieu
    { x: 1270,  y: 586,  w: 60, h: 40 },// poteau droite
    { x: 500,  y: 860,  w: 85, h: 125 },// glaçons
    { x: 85,  y: 155,  w: 25, h: 30 },// plante haut-gauche
    { x: 85,  y: 1020,  w: 25, h: 30 },// plante bas-gauche
    { x: 1357,  y: 1020,  w: 25, h: 30 },// plante bas-droite
    { x: 1357,  y: 155,  w: 25, h: 30 },// plante haut-droite
    { x: 605,  y: 270,  w: 255, h: 170 },   // bar
    { x: 235,  y: 260,  w: 240, h: 185 },   // table de blackjack gauche
    { x: 995,  y: 260,  w: 240, h: 185 },   // table de blackjack droite

];

// zone des pieds du pingouin (le pingouin fait 70x70)
function bloque(x, y) {
    let px = x + 15, py = y + 45, pw = 40, ph = 25;
    for (let o of obstacles) {
        let ox = o.x * SCALE, oy = o.y * SCALE, ow = o.w * SCALE, oh = o.h * SCALE;
        if (px < ox + ow && px + pw > ox && py < oy + oh && py + ph > oy) {
            return true;
        }
    }
    return false;
}

// ---------- ZONES DE PASSAGE (boite de dialogue + lien vers une autre page) ----------
// Meme principe que les obstacles (coordonnees de l'image d'origine 1472x1472),
// mais le pingouin n'est PAS bloque : quand il entre dedans, une boite s'ouvre.
// Pour en ajouter : { x, y, w, h, titre: "...", texte: "...", url: "..." }
// "url" est relative a la page actuelle (.../index.php/village) :
// "musee" ouvre .../index.php/musee. On peut aussi mettre une adresse complete.
const zones = [
    { x: 700, y: 1050, w: 70, h: 10, titre: "Sortie",
      texte: "Veux-tu sortir ?", url: "https://nuit-info.univ-brest.fr/~team1/?depuis=casino" },
    // tables de blackjack : "jeu" ouvre le blackjack au lieu d'un lien
    { x: 235, y: 445, w: 240, h: 25, jeu: "blackjack" },   // table de blackjack gauche
    { x: 995, y: 445, w: 240, h: 25, jeu: "blackjack" },   // table de blackjack droite
    // tables de roulette : juste sous chaque table (bas des obstacles "table roulette")
    { x: 145,  y: 900, w: 210, h: 25, jeu: "roulette" },   // table de roulette gauche
    { x: 1113, y: 890, w: 210, h: 25, jeu: "roulette" }    // table de roulette droite
];

let boiteOuverte = false;
let zoneIgnoree = null;   // zone qu'on vient de fermer : pas de reouverture tant qu'on n'en sort pas

// renvoie la zone sous les pieds du pingouin (ou null)
function zoneSous(x, y) {
    let px = x + 15, py = y + 45, pw = 40, ph = 25;
    for (let z of zones) {
        let zx = z.x * SCALE, zy = z.y * SCALE, zw = z.w * SCALE, zh = z.h * SCALE;
        if (px < zx + zw && px + pw > zx && py < zy + zh && py + ph > zy) {
            return z;
        }
    }
    return null;
}

function verifierZones() {
    let z = zoneSous(posx, posy);
    if (!z) {
        zoneIgnoree = null;
    } else if (z !== zoneIgnoree) {
        if (z.jeu === "blackjack") {
            ouvrirBlackjack(z);
        } else if (z.jeu === "roulette") {
            ouvrirRoulette(z);
        } else {
            ouvrirBoite(z);
        }
    }
}

function ouvrirBoite(z) {
    let boite = document.getElementById("boite");
    if (!boite) return;
    boiteOuverte = true;
    zoneIgnoree = z;
    for (let k in keys) delete keys[k]; // le pingouin s'arrete
    document.getElementById("boite-titre").textContent = z.titre;
    document.getElementById("boite-texte").textContent = z.texte;
    document.getElementById("boite-lien").href = z.url;
    boite.showModal();
}

// ---------- BLACKJACK (cartes de 1 a 10, deux oeuvres par valeur) ----------
// Dossier des images des oeuvres (assets/oeuvres)
const OEUVRES_URL = "https://nuit-info.univ-brest.fr/~team1/assets/oeuvres/";

// 20 oeuvres : [titre, nom du fichier image].
// Les 2 premieres valent 1, les 2 suivantes valent 2, ... les 2 dernieres valent 10.
const OEUVRES = [
    ["eau pour tous",  "bouteille_eau.png"], ["casque et enceinte adaptative",  "casque_detourne.jpg"],   // valeur 1
    ["casque et enceinte adaptative",  "casque_detourne.png"], ["oeuvres dans le monde",  "casque_vr.png"],   // valeur 2
    ["interface cerveau-machine",  "cerveau_ecran.png"], ["chaussette",  "chaussettes.png"],   // valeur 3
    ["geothermie profonde",  "drill-1.png"], ["réécriture du code ancien",  "ecran_code.png"],   // valeur 4
    ["haptique complete",  "gloves.png"], ["Probleme du millénaire",  "journal_PNP.png"],   // valeur 5
    ["livre musique",  "livre_musique.png"], ["semaine de travail courte",  "livre_social1.png"],   // valeur 6
    ["humain autour de la lune",  "lune.png"], ["Education pour tous",  "manuel_scolaire.png"],   // valeur 7
    ["archivage du patrimoine",  "ordi.png"], ["prothèse sportives de pointe",  "rothese.png"],   // valeur 8
    ["fusion nucléaire",  "soleil.png"], ["Textile connecté",  "tshirt_circuit.png"],   // valeur 9
    ["vaccin contre le cancer", "/vaccin.png"], ["Vélo", "Velo.png"]    // valeur 10
];
const CARTES = OEUVRES.map(function (o, i) {
    return { valeur: Math.floor(i / 2) + 1, titre: o[0], image: o[1] };
});

let paquet = [];
let mainJoueur = [];
let mainCroupier = [];
let partieFinie = true;
let stats = { gagnees: 0, perdues: 0, egalites: 0 };

function melanger() {
    paquet = CARTES.slice();
    for (let i = paquet.length - 1; i > 0; i--) {
        let j = Math.floor(Math.random() * (i + 1));
        let tmp = paquet[i];
        paquet[i] = paquet[j];
        paquet[j] = tmp;
    }
}

function piocher() {
    if (paquet.length == 0) melanger();
    return paquet.pop();
}

// total d'une main : le 1 vaut 1 ou 11 (comme un as), au mieux pour le joueur
function scoreMain(main) {
    let total = 0, as = 0;
    for (let c of main) {
        total += c.valeur;
        if (c.valeur == 1) as++;
    }
    if (as > 0 && total + 10 <= 21) total += 10;
    return total;
}

// fabrique une carte "facon carte a collectionner"
function creerCarte(c, cachee) {
    let carte = document.createElement("div");
    carte.className = "carte";
    if (cachee) {
        carte.classList.add("dos");
        return carte;
    }
    carte.innerHTML =
        '<div class="carte-interieur">' +
            '<div class="carte-entete"><span class="carte-nom"></span>' +
            '<span class="carte-valeur">VAL <b></b></span></div>' +
            '<div class="carte-image"></div>' +
            '<div class="carte-type">Oeuvre du musee</div>' +
            '<div class="carte-texte"></div>' +
            '<div class="carte-pied"><span>Musee &middot; carte ' + c.valeur + '</span>' +
            '<span class="carte-rond"></span></div>' +
        '</div>';
    carte.querySelector(".carte-nom").textContent = c.titre;
    carte.querySelector(".carte-valeur b").textContent = c.valeur;
    carte.querySelector(".carte-rond").textContent = c.valeur;
    carte.querySelector(".carte-texte").textContent =
        c.valeur == 1 ? "Vaut 1 point, ou 11 si cela t'arrange."
                      : "Vaut " + c.valeur + " points.";
    let img = document.createElement("img");
    img.alt = c.titre;
    img.onerror = function () { img.remove(); };   // image absente : on garde le fond colore
    img.src = OEUVRES_URL + c.image;
    carte.querySelector(".carte-image").appendChild(img);
    return carte;
}

function afficherMain(idZone, main, cacherSeconde) {
    let zone = document.getElementById(idZone);
    zone.innerHTML = "";
    main.forEach(function (c, i) {
        zone.appendChild(creerCarte(c, cacherSeconde && i == 1));
    });
}

function afficherJeu() {
    afficherMain("bj-main-croupier", mainCroupier, !partieFinie);
    afficherMain("bj-main-joueur", mainJoueur, false);
    document.getElementById("bj-score-croupier").textContent =
        partieFinie ? scoreMain(mainCroupier) : "?";
    document.getElementById("bj-score-joueur").textContent = scoreMain(mainJoueur);
    document.getElementById("bj-stats").textContent =
        "Victoires : " + stats.gagnees + "  |  Defaites : " + stats.perdues +
        "  |  Egalites : " + stats.egalites;
    document.getElementById("bj-tirer").disabled = partieFinie;
    document.getElementById("bj-rester").disabled = partieFinie;
    document.getElementById("bj-rejouer").disabled = !partieFinie;
}

function finirPartie(message, resultat) {
    partieFinie = true;
    if (resultat == "gagne") stats.gagnees++;
    else if (resultat == "perdu") stats.perdues++;
    else stats.egalites++;
    document.getElementById("bj-message").textContent = message;
    afficherJeu();
}

function nouvellePartie() {
    if (paquet.length < 8) melanger();
    mainJoueur = [piocher(), piocher()];
    mainCroupier = [piocher(), piocher()];
    partieFinie = false;
    document.getElementById("bj-message").textContent = "A toi de jouer : tirer ou rester ?";
    afficherJeu();
    if (scoreMain(mainJoueur) == 21) bjRester();   // 21 des le depart
}

function bjTirer() {
    if (partieFinie) return;
    mainJoueur.push(piocher());
    let s = scoreMain(mainJoueur);
    if (s > 21) {
        finirPartie("Tu depasses 21 (" + s + ") : perdu !", "perdu");
    } else if (s == 21) {
        bjRester();
    } else {
        afficherJeu();
    }
}

function bjRester() {
    if (partieFinie) return;
    // le croupier tire jusqu'a 17
    while (scoreMain(mainCroupier) < 17) {
        mainCroupier.push(piocher());
    }
    let j = scoreMain(mainJoueur);
    let c = scoreMain(mainCroupier);
    if (c > 21) {
        finirPartie("Le croupier depasse 21 (" + c + ") : gagne !", "gagne");
    } else if (j > c) {
        finirPartie("Tu as " + j + " contre " + c + " : gagne !", "gagne");
    } else if (j < c) {
        finirPartie("Tu as " + j + " contre " + c + " : perdu !", "perdu");
    } else {
        finirPartie("Egalite a " + j + ".", "egalite");
    }
}

function ouvrirBlackjack(z) {
    let fenetre = document.getElementById("blackjack");
    if (!fenetre) return;
    boiteOuverte = true;                // met le jeu en pause
    zoneIgnoree = z;
    for (let k in keys) delete keys[k]; // le pingouin s'arrete
    if (partieFinie) nouvellePartie();  // sinon on reprend la partie en cours
    fenetre.showModal();
}

// la fenetre se ferme (bouton ou touche Echap) : le jeu repart
document.addEventListener("DOMContentLoaded", function () {
    let fenetre = document.getElementById("blackjack");
    if (fenetre) {
        fenetre.addEventListener("close", function () {
            boiteOuverte = false;
        });
    }
});

// touche "d" : affiche/cache les obstacles (rouge) et les zones de passage (vert)
let debugOn = false;
document.addEventListener("keydown", function (e) {
    if (boiteOuverte) return;   // pas pendant un jeu : on tape dans les champs de la roulette
    let monde = document.getElementById("monde");
    if (e.key != "d" || !monde) return;
    debugOn = !debugOn;
    document.querySelectorAll(".debug-obstacle").forEach(d => d.remove());
    if (debugOn) {
        for (let o of obstacles) {
            let d = document.createElement("div");
            d.className = "debug-obstacle";
            d.style.cssText = "position:absolute;background:rgba(255,0,0,0.35);border:1px solid red;pointer-events:none;" +
                "left:" + o.x * SCALE + "px;top:" + o.y * SCALE + "px;" +
                "width:" + o.w * SCALE + "px;height:" + o.h * SCALE + "px;";
            monde.appendChild(d);
        }
        for (let z of zones) {
            let d = document.createElement("div");
            d.className = "debug-obstacle";
            d.style.cssText = "position:absolute;background:rgba(0,200,0,0.35);border:1px solid green;pointer-events:none;" +
                "left:" + z.x * SCALE + "px;top:" + z.y * SCALE + "px;" +
                "width:" + z.w * SCALE + "px;height:" + z.h * SCALE + "px;";
            monde.appendChild(d);
        }
    }
});

// ---------- POPUP DE BIENVENUE ----------
// s'ouvre toute seule a la premiere visite, puis via le bouton en haut a droite
function ouvrirBienvenue() {
    let popup = document.getElementById("bienvenue");
    if (!popup || popup.open) return;
    boiteOuverte = true;                 // met le jeu en pause
    for (let k in keys) delete keys[k];  // le pingouin s'arrete
    popup.showModal();
}

// true  = la popup s'ouvre a CHAQUE arrivee sur la page du casino
// false = seulement a la premiere visite (la touche "?" permet de la rouvrir)
const BIENVENUE_A_CHAQUE_VISITE = true;

function premiereVisite() {
    if (BIENVENUE_A_CHAQUE_VISITE) return true;
    try {
        // cle propre au casino : la popup du village ne la masque pas
        if (localStorage.getItem("bienvenueCasinoVue")) return false;
        localStorage.setItem("bienvenueCasinoVue", "oui");
    } catch (e) {
        // stockage indisponible : on affiche quand meme la popup
    }
    return true;
}

// recalcule la camera quand la fenetre change de taille
window.addEventListener("resize", updateCamera);

// demarrage : place le pingouin, la camera, puis lance la boucle de jeu
document.addEventListener("DOMContentLoaded", function () {
    if (!document.getElementById("animate")) return;
    // la boite se ferme (bouton ou touche Echap) : le jeu repart
    let boite = document.getElementById("boite");
    if (boite) {
        boite.addEventListener("close", function () {
            boiteOuverte = false;
        });
    }
    // la popup de bienvenue se ferme (bouton ou touche Echap) : le jeu repart
    let popup = document.getElementById("bienvenue");
    if (popup) {
        popup.addEventListener("close", function () {
            boiteOuverte = false;
        });
        if (premiereVisite()) ouvrirBienvenue();
    }
    updateCamera();
    requestAnimationFrame(function (t) {
        dernierTemps = t;
        boucle(t);
    });
});

timer=setInterval(sauve, 7000);

function sauve(){
    let rescue = document.getElementById("rescue");
    if (!rescue) return;
    pos2x = Math.floor(Math.random()*(MAP_W - 80 + 1));
    pos2y = Math.floor(Math.random()*(MAP_H - 80 + 1));
    rescue.style.left = pos2x + "px";
    rescue.style.top = pos2y + "px";
    if(Math.floor(Math.random()*10) <5){
        rescue.style.transform = "scaleX(+1)";
    }
    else{
        rescue.style.transform = "scaleX(-1)";
    }
    
    
}

function collision() {
    if(posx > pos2x - 50 && posx < pos2x + 50 && posy > pos2y -50 && posy < pos2y +50){
        sauve()
        score+=1
        let saved = document.getElementById("saved");
        if (saved) saved.value = "personnes sauvées : " + score
        clearInterval(timer);
        timer =setInterval(sauve, 7000)
    }
    
    
}

//partie calculateur
function soumettre(){
    let haut = document.getElementById("haut").value;
    let maison = document.getElementById("prix").value;
    let ville = document.getElementById("ville").value;
    let regexp = /^[0-9]+$/;
    let regexp2 = /^[A-Za-z]+$/;
    if(!regexp.test(haut)){
        alert("La hauteur doit etre en chiffres")
    }
    if(document.getElementById('n').checked == false && document.getElementById('e').checked == false && document.getElementById('s').checked == false && document.getElementById('w').checked == false){
        alert("Veuillez sélectionner une région")
    }
    if(!regexp2.test(ville)){
        alert("La ville ne peut contenir que des lettres (sans acccents)")
    }
    if(!regexp.test(maison)){
        alert("Le prix doit être en chiffres")
    }

    if (document.getElementById('n').checked == true){
        alert("prix des degats : "+maison * haut + " berrys")
    }
    if (document.getElementById('w').checked == true){
        alert("prix des degats : "+maison * haut*43 + " berrys")
    }
    if (document.getElementById('s').checked == true){
        alert("prix des degats : "+maison * haut*99 + " berrys")
    }
    if (document.getElementById('e').checked == true){
        alert("prix des degats : "+maison * haut*11 + " berrys") 
    }
}

// ================================================================
//  ROULETTE (jeu complet, voir roulette.js)
// ================================================================
/* ==================================================================
 *  ROULETTE EUROPÉENNE (0 à 36) — jeu complet dans une fenêtre <dialog>
 *
 *  Autonome : ce fichier crée tout seul son CSS et son HTML.
 *  Utilisation : appeler  ouvrirRoulette(zone)  depuis le jeu du casino.
 *  Il utilise (comme le blackjack) les variables globales du casino :
 *  boiteOuverte, zoneIgnoree et keys.
 * ================================================================== */
(function () {
  'use strict';

  /* ---------- Données de la roulette ---------- */
  const ROUGES = new Set([1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36]);
  // Ordre réel des cases sur une roue européenne
  const ORDRE = [0, 32, 15, 19, 4, 21, 2, 25, 17, 34, 6, 27, 13, 36, 11, 30, 8, 23, 10, 5, 24,
                 16, 33, 1, 20, 14, 31, 9, 22, 18, 29, 7, 28, 12, 35, 3, 26];
  const N = ORDRE.length, TAU = Math.PI * 2, S = TAU / N;
  const VALEURS_JETONS = [1, 5, 10, 25, 100];
  const SOLDE_DEPART = 100;
  const DUREE = 6000;                       // durée du lancer en millisecondes
  const TAILLE = 128;                       // roue dessinée en 128x128 puis agrandie (pixel art)

  const couleurDe = n => n === 0 ? 'vert' : (ROUGES.has(n) ? 'rouge' : 'noir');

  const NOMS = {
    rouge: 'Rouge', noir: 'Noir', pair: 'Pair', impair: 'Impair',
    manque: 'Manque (1-18)', passe: 'Passe (19-36)',
    d1: '1re douzaine (1-12)', d2: '2e douzaine (13-24)', d3: '3e douzaine (25-36)',
    c1: '1re colonne', c2: '2e colonne', c3: '3e colonne'
  };
  const libelle = k => k.startsWith('n:') ? 'Plein ' + k.slice(2) : NOMS[k];

  function nombresDe(k) {
    const tous = [...Array(37).keys()];
    if (k.startsWith('n:')) return [Number(k.slice(2))];
    switch (k) {
      case 'rouge':  return tous.filter(n => n > 0 && ROUGES.has(n));
      case 'noir':   return tous.filter(n => n > 0 && !ROUGES.has(n));
      case 'pair':   return tous.filter(n => n > 0 && n % 2 === 0);
      case 'impair': return tous.filter(n => n % 2 === 1);
      case 'manque': return tous.filter(n => n >= 1 && n <= 18);
      case 'passe':  return tous.filter(n => n >= 19 && n <= 36);
      case 'd1':     return tous.filter(n => n >= 1 && n <= 12);
      case 'd2':     return tous.filter(n => n >= 13 && n <= 24);
      case 'd3':     return tous.filter(n => n >= 25 && n <= 36);
      case 'c1':     return tous.filter(n => n % 3 === 1);
      case 'c2':     return tous.filter(n => n % 3 === 2);
      case 'c3':     return tous.filter(n => n > 0 && n % 3 === 0);
    }
    return [];
  }
  // gain en plus de la mise : plein 35 contre 1, douzaine/colonne 2 contre 1, chances simples 1 contre 1
  const multDe = k => k.startsWith('n:') ? 35 : (/^[dc]\d$/.test(k) ? 2 : 1);

  // tirage équitable (sans biais) avec le générateur sécurisé du navigateur
  function tirage() {
    const limite = 4294967296 - (4294967296 % 37);
    const a = new Uint32Array(1);
    do { crypto.getRandomValues(a); } while (a[0] >= limite);
    return a[0] % 37;
  }

  /* ---------- CSS ---------- */
  const CSS = `
#roulette { border:2px solid #444; border-radius:15px; background:#c5edfa; padding:14px 18px;
  width:min(940px,96vw); max-height:94vh; overflow:auto; text-align:center;
  font-family:NSimSun, monospace; color:#111; }
#roulette::backdrop { background:rgba(0,0,0,.6); }
#roulette h2 { font-size:28px; margin:0 0 6px; }
#rl-haut { display:flex; justify-content:space-around; flex-wrap:wrap; gap:6px; font-size:16px; margin-bottom:8px; }
#rl-corps { display:flex; gap:14px; align-items:flex-start; justify-content:center; flex-wrap:wrap; }
#rl-gauche { width:260px; display:flex; flex-direction:column; align-items:center; gap:8px; }
#rl-roue { width:256px; height:256px; image-rendering:pixelated; image-rendering:crisp-edges; }
#rl-resultat { min-height:52px; display:flex; align-items:center; justify-content:center; gap:10px; font-size:16px; }
.rl-pastille { display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:44px;
  border:3px solid #151a33; border-radius:6px; color:#fff; font:bold 22px NSimSun, monospace; }
.rl-pastille.rouge, .rl-case.rouge, .rl-h.rouge { background:#d9332b; }
.rl-pastille.noir,  .rl-case.noir,  .rl-h.noir  { background:#1e1e30; }
.rl-pastille.vert,  .rl-case.vert,  .rl-h.vert  { background:#2ea050; }
#rl-historique { display:flex; gap:3px; flex-wrap:wrap; justify-content:center; min-height:24px; }
.rl-h { width:24px; height:24px; border:2px solid #151a33; color:#fff; font:bold 11px Arial, sans-serif;
  display:flex; align-items:center; justify-content:center; }
#rl-droite { flex:1; min-width:310px; }
#rl-tapis { display:grid; grid-template-columns:1.1fr repeat(12,1fr) 1.5fr; grid-auto-rows:minmax(36px,auto);
  gap:2px; background:#0f4d27; padding:6px; border:3px solid #6b3a1a; border-radius:8px; }
.rl-case { position:relative; padding:0; border:1px solid #e8e8e8; color:#fff; background:#1f7a3f;
  font:bold 14px NSimSun, monospace; cursor:pointer; }
.rl-case:hover:not(:disabled) { filter:brightness(1.3); }
.rl-case:focus-visible { outline:3px solid #ffb000; outline-offset:1px; z-index:2; }
.rl-case:disabled { cursor:not-allowed; }
.rl-case.gagnant { outline:3px solid #ffe066; outline-offset:-1px; z-index:3; animation:rlClignote .6s ease-in-out 4; }
@keyframes rlClignote { 50% { filter:brightness(1.7); } }
.rl-jeton { position:absolute; right:1px; bottom:1px; min-width:19px; height:19px; padding:0 2px; box-sizing:border-box;
  border:2px solid #151a33; border-radius:50%; background:#f2c94c; color:#222;
  font:bold 10px Arial, sans-serif; display:flex; align-items:center; justify-content:center; pointer-events:none; }
#rl-jetons { display:flex; justify-content:center; align-items:center; gap:8px; margin:10px 0 6px; flex-wrap:wrap; }
#rl-jetons button { width:46px; height:46px; border-radius:50%; border:3px solid #151a33; background:#f2c94c;
  font:bold 14px Arial, sans-serif; cursor:pointer; }
#rl-jetons button[aria-pressed="true"] { box-shadow:0 0 0 3px #c5edfa, 0 0 0 6px #d9332b; }
#rl-jetons button:focus-visible { outline:4px solid #ffb000; outline-offset:2px; }
#rl-saisie { display:flex; justify-content:center; align-items:flex-end; flex-wrap:wrap; gap:8px; margin:6px 0 4px;
  padding:8px; background:#e8f7fb; border:2px solid #444; border-radius:8px; }
#rl-saisie label { display:flex; flex-direction:column; align-items:flex-start; gap:2px; font-size:13px; font-weight:bold; }
#rl-saisie input, #rl-saisie select { height:34px; box-sizing:border-box; padding:0 6px; border:2px solid #444; border-radius:5px;
  font:16px NSimSun, monospace; background:#fff; color:#111; }
#rl-saisie input[type=number] { width:84px; }
#rl-saisie select { max-width:190px; }
#rl-saisie input:focus-visible, #rl-saisie select:focus-visible { outline:3px solid #ffb000; outline-offset:1px; }
#rl-saisie button { height:34px; padding:0 14px; border-radius:5px; background:#9eedf7; border:1px solid #444;
  font:bold 16px NSimSun, monospace; cursor:pointer; }
#rl-saisie button:hover:not(:disabled) { background:#66b4f3; }
#rl-saisie :disabled { opacity:.4; cursor:not-allowed; }
#rl-boutons { display:flex; justify-content:space-around; flex-wrap:wrap; gap:8px; margin-top:8px; }
#rl-boutons button { padding:.6em 1.1em; border-radius:5px; background:#9eedf7; border:1px solid #444;
  font-size:16px; font-family:inherit; cursor:pointer; }
#rl-boutons button:hover:not(:disabled) { background:#66b4f3; }
#rl-boutons button:disabled { opacity:.4; cursor:not-allowed; }
#rl-lancer { font-weight:bold; background:#ffe066 !important; }
#rl-message { font-size:18px; font-weight:bold; min-height:26px; margin:10px 0 2px; }
#rl-aide { font-size:12px; color:#333; margin:4px 0 0; }
@media (max-width:700px) {
  #rl-gauche { width:100%; }
  #rl-roue { width:200px; height:200px; }
  .rl-case { font-size:11px; }
  #rl-droite { min-width:0; width:100%; }
}
@media (prefers-reduced-motion:reduce) { .rl-case.gagnant { animation:none; } }
`;

  /* ---------- HTML ---------- */
  const HTML = `
<h2>Roulette</h2>
<div id="rl-haut">
  <span>Solde : <b id="rl-solde">0</b></span>
  <span>Mise : <b id="rl-mise">0</b></span>
  <span id="rl-stats"></span>
</div>
<div id="rl-corps">
  <div id="rl-gauche">
    <canvas id="rl-roue" width="${TAILLE}" height="${TAILLE}" role="img" aria-label="Roue de la roulette"></canvas>
    <div id="rl-resultat" aria-live="polite"></div>
    <div id="rl-historique" aria-label="Derniers numéros"></div>
  </div>
  <div id="rl-droite">
    <div id="rl-tapis"></div>
    <div id="rl-jetons" role="group" aria-label="Valeur du jeton"></div>
    <div id="rl-saisie">
      <label>Mise (jetons)
        <input id="rl-champ-mise" type="number" min="1" step="1" value="10" inputmode="numeric">
      </label>
      <label>Miser sur
        <select id="rl-champ-type">
          <option value="n">Un numéro</option>
          <option value="rouge">Rouge</option>
          <option value="noir">Noir</option>
          <option value="pair">Pair</option>
          <option value="impair">Impair</option>
          <option value="manque">Manque (1-18)</option>
          <option value="passe">Passe (19-36)</option>
          <option value="d1">1re douzaine</option>
          <option value="d2">2e douzaine</option>
          <option value="d3">3e douzaine</option>
          <option value="c1">1re colonne</option>
          <option value="c2">2e colonne</option>
          <option value="c3">3e colonne</option>
        </select>
      </label>
      <label id="rl-label-numero">Numéro (0-36)
        <input id="rl-champ-numero" type="number" min="0" max="36" step="1" value="17" inputmode="numeric">
      </label>
      <button id="rl-poser" type="button">Poser la mise</button>
    </div>
    <div id="rl-boutons">
      <button id="rl-lancer" type="button">Lancer la bille</button>
      <button id="rl-annuler" type="button">Annuler</button>
      <button id="rl-effacer" type="button">Tout effacer</button>
      <button id="rl-refaire" type="button">Mise précédente</button>
      <button id="rl-recharger" type="button" hidden>Recevoir 100 jetons</button>
      <button id="rl-quitter" type="button">Quitter</button>
    </div>
    <p id="rl-aide">Clic = poser un jeton · Clic droit = retirer · Plein 35:1 · Douzaine / colonne 2:1 · Chances simples 1:1</p>
  </div>
</div>
<div id="rl-message" role="status" aria-live="polite"></div>
`;

  /* ---------- État du jeu ---------- */
  let solde = SOLDE_DEPART;
  let jeton = 5;
  let pile = [];            // jetons posés : { cle, v }
  let derniere = [];        // mise du tour précédent
  let enCours = false;
  let historique = [];
  let stats = { tours: 0, gagnes: 0 };
  let dialog = null, ctx = null, imageData = null, buf32 = null;
  let angleRoue = 0, anim = null, rafId = 0, bille = null;
  let pxR = null, pxA = null;

  try {
    const s = Number(localStorage.getItem('rouletteSolde'));
    if (localStorage.getItem('rouletteSolde') !== null && !isNaN(s)) solde = s;
  } catch (e) { /* stockage indisponible */ }

  const $ = id => document.getElementById(id);
  const total = () => pile.reduce((t, p) => t + p.v, 0);
  function montants() {
    const m = {};
    pile.forEach(p => { m[p.cle] = (m[p.cle] || 0) + p.v; });
    return m;
  }
  function sauver() {
    try { localStorage.setItem('rouletteSolde', String(solde + (enCours ? 0 : total()))); } catch (e) { }
  }
  const message = t => { $('rl-message').textContent = t; };

  /* ---------- Construction de la fenêtre ---------- */
  function creer() {
    const style = document.createElement('style');
    style.textContent = CSS;
    document.head.appendChild(style);

    dialog = document.createElement('dialog');
    dialog.id = 'roulette';
    dialog.innerHTML = HTML;
    document.body.appendChild(dialog);

    // ----- tapis de jeu -----
    const tapis = $('rl-tapis');
    const ajouter = (cle, texte, classe, col, ligne) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'rl-case ' + classe;
      b.dataset.cle = cle;
      b.textContent = texte;
      b.style.gridColumn = col;
      b.style.gridRow = ligne;
      b.setAttribute('aria-label', libelle(cle));
      b.addEventListener('click', () => poser(cle));
      b.addEventListener('contextmenu', e => { e.preventDefault(); retirer(cle); });
      tapis.appendChild(b);
    };
    ajouter('n:0', '0', 'vert', '1', '1 / span 3');
    for (let c = 0; c < 12; c++) {
      for (let r = 0; r < 3; r++) {
        const n = c * 3 + 3 - r;                       // 3,6,9… en haut ; 1,4,7… en bas
        ajouter('n:' + n, String(n), couleurDe(n), String(c + 2), String(r + 1));
      }
    }
    ajouter('c3', '2:1', 'colonne', '14', '1');
    ajouter('c2', '2:1', 'colonne', '14', '2');
    ajouter('c1', '2:1', 'colonne', '14', '3');
    ajouter('d1', '1re 12', 'douzaine', '2 / span 4', '4');
    ajouter('d2', '2e 12',  'douzaine', '6 / span 4', '4');
    ajouter('d3', '3e 12',  'douzaine', '10 / span 4', '4');
    [['manque', '1-18', ''], ['pair', 'Pair', ''], ['rouge', 'Rouge', 'rouge'],
     ['noir', 'Noir', 'noir'], ['impair', 'Impair', ''], ['passe', '19-36', '']]
      .forEach(([cle, txt, cl], i) => ajouter(cle, txt, cl, (2 + i * 2) + ' / span 2', '5'));

    // ----- jetons -----
    const zoneJetons = $('rl-jetons');
    zoneJetons.appendChild(document.createTextNode('Jeton : '));
    VALEURS_JETONS.forEach(v => {
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = v;
      b.dataset.v = v;
      b.setAttribute('aria-label', 'Jeton de ' + v);
      b.addEventListener('click', () => { jeton = v; majJetons(); });
      zoneJetons.appendChild(b);
    });

    // ----- boutons -----
    // ----- champs de saisie : mise + choix -----
    $('rl-poser').addEventListener('click', poserSaisie);
    $('rl-champ-type').addEventListener('change', majSaisie);
    ['rl-champ-mise', 'rl-champ-numero'].forEach(id =>
      $(id).addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); poserSaisie(); } }));
    majSaisie();

    $('rl-lancer').addEventListener('click', lancer);
    $('rl-annuler').addEventListener('click', annuler);
    $('rl-effacer').addEventListener('click', effacer);
    $('rl-refaire').addEventListener('click', refaire);
    $('rl-recharger').addEventListener('click', () => {
      solde = SOLDE_DEPART; message('Le casino t\'offre ' + SOLDE_DEPART + ' jetons. Bonne chance !'); render();
    });
    $('rl-quitter').addEventListener('click', () => dialog.close());

    // ----- fermeture (bouton ou Échap) : on termine un éventuel lancer, puis le jeu repart -----
    dialog.addEventListener('close', () => {
      if (enCours) { cancelAnimationFrame(rafId); finLancer(); }
      sauver();
      boiteOuverte = false;
    });

    // ----- roue : pré-calcul du rayon et de l'angle de chaque pixel -----
    const cv = $('rl-roue');
    ctx = cv.getContext('2d');
    ctx.imageSmoothingEnabled = false;
    imageData = ctx.createImageData(TAILLE, TAILLE);
    buf32 = new Uint32Array(imageData.data.buffer);
    pxR = new Float32Array(TAILLE * TAILLE);
    pxA = new Float32Array(TAILLE * TAILLE);
    const c0 = TAILLE / 2;
    for (let y = 0; y < TAILLE; y++) {
      for (let x = 0; x < TAILLE; x++) {
        const dx = x + 0.5 - c0, dy = y + 0.5 - c0;
        pxR[y * TAILLE + x] = Math.hypot(dx, dy);
        pxA[y * TAILLE + x] = (Math.atan2(dx, -dy) + TAU) % TAU;     // 0 = haut, sens horaire
      }
    }
  }

  /* ---------- Dessin de la roue (pixel art) ---------- */
  const pack = (r, g, b) => (255 << 24) | (b << 16) | (g << 8) | r;
  const COL = {
    contour: pack(21, 26, 51), boisC: pack(186, 112, 58), boisF: pack(98, 50, 22), bois: pack(150, 82, 38),
    piste: pack(36, 52, 71), or: pack(242, 201, 76), orF: pack(196, 149, 40),
    rouge: pack(217, 51, 43), noir: pack(30, 30, 48), vert: pack(46, 160, 80), blanc: pack(244, 244, 244)
  };

  function dessinerRoue() {
    buf32.fill(0);
    const nbPixels = TAILLE * TAILLE;
    for (let i = 0; i < nbPixels; i++) {
      const r = pxR[i];
      if (r > 64) continue;
      let c;
      if (r > 62) c = COL.contour;
      else if (r > 57) c = COL.boisC;
      else if (r > 55) c = COL.boisF;
      else if (r > 49) c = COL.piste;
      else {
        let a = (pxA[i] - angleRoue) % TAU; if (a < 0) a += TAU;
        if (r >= 31) {
          const f = a / S, idx = Math.floor(f), frac = f - idx;
          if (r > 47.5 || frac < 0.09 || frac > 0.97) c = COL.orF;
          else c = COL[couleurDe(ORDRE[idx % N])];
        } else if (r >= 28) c = COL.or;
        else if (r >= 9) {
          const q = (a % (TAU / 4)) / (TAU / 4);
          c = Math.abs(q - 0.5) < 0.07 ? COL.boisC : (r > 20 ? COL.bois : COL.boisF);
        } else c = r < 3 ? COL.orF : COL.or;
      }
      buf32[i] = c;
    }
    if (bille) {                                         // la bille : carré blanc cerclé de sombre
      const bx = Math.round(TAILLE / 2 + bille.r * Math.sin(bille.a));
      const by = Math.round(TAILLE / 2 - bille.r * Math.cos(bille.a));
      for (let dy = -2; dy <= 2; dy++) {
        for (let dx = -2; dx <= 2; dx++) {
          if (Math.abs(dx) === 2 && Math.abs(dy) === 2) continue;
          const x = bx + dx, y = by + dy;
          if (x < 0 || y < 0 || x >= TAILLE || y >= TAILLE) continue;
          buf32[y * TAILLE + x] = (Math.abs(dx) === 2 || Math.abs(dy) === 2) ? COL.contour : COL.blanc;
        }
      }
    }
    ctx.putImageData(imageData, 0, 0);
  }

  /* ---------- Mises ---------- */
  function poser(cle) {
    if (enCours) return;
    effacerSurbrillance();
    if (solde < jeton) { message('Solde insuffisant pour ce jeton.'); return; }
    solde -= jeton;
    pile.push({ cle, v: jeton });
    message('');
    render();
  }
  // le champ « Numéro » n'apparaît que si on mise sur un numéro précis
  function majSaisie() {
    $('rl-label-numero').style.display = $('rl-champ-type').value === 'n' ? '' : 'none';
  }
  // pose une mise à partir des champs de saisie (montant libre)
  function poserSaisie() {
    if (enCours) return;
    effacerSurbrillance();
    const mise = Number($('rl-champ-mise').value);
    if (!Number.isInteger(mise) || mise < 1) { message('Entre une mise entière d\'au moins 1 jeton.'); $('rl-champ-mise').focus(); return; }
    if (mise > solde) { message('Solde insuffisant : il te reste ' + solde + ' jeton' + (solde > 1 ? 's' : '') + '.'); $('rl-champ-mise').focus(); return; }
    let cle = $('rl-champ-type').value;
    if (cle === 'n') {
      const num = Number($('rl-champ-numero').value);
      if (!Number.isInteger(num) || num < 0 || num > 36) { message('Le numéro doit être un entier entre 0 et 36.'); $('rl-champ-numero').focus(); return; }
      cle = 'n:' + num;
    }
    solde -= mise;
    pile.push({ cle, v: mise });
    message('Mise de ' + mise + ' sur : ' + libelle(cle) + '.');
    render();
  }
  function retirer(cle) {                                // clic droit : enlève le dernier jeton de la case
    if (enCours) return;
    for (let i = pile.length - 1; i >= 0; i--) {
      if (pile[i].cle === cle) { solde += pile[i].v; pile.splice(i, 1); break; }
    }
    render();
  }
  function annuler() {
    if (enCours || !pile.length) return;
    solde += pile.pop().v;
    render();
  }
  function effacer() {
    if (enCours) return;
    solde += total(); pile = [];
    render();
  }
  function refaire() {
    if (enCours || !derniere.length) return;
    effacer();
    effacerSurbrillance();
    const cout = derniere.reduce((t, p) => t + p.v, 0);
    if (cout > solde) { message('Solde insuffisant pour rejouer la même mise.'); return; }
    solde -= cout;
    pile = derniere.map(p => ({ ...p }));
    render();
  }

  /* ---------- Affichage ---------- */
  function majJetons() {
    document.querySelectorAll('#rl-jetons button').forEach(b =>
      b.setAttribute('aria-pressed', Number(b.dataset.v) === jeton ? 'true' : 'false'));
  }
  function effacerSurbrillance() {
    document.querySelectorAll('.rl-case.gagnant').forEach(c => c.classList.remove('gagnant'));
  }
  function render() {
    $('rl-solde').textContent = solde;
    $('rl-mise').textContent = total();
    $('rl-stats').textContent = 'Tours : ' + stats.tours + ' · Gagnés : ' + stats.gagnes;
    const m = montants();
    document.querySelectorAll('.rl-case').forEach(c => {
      c.disabled = enCours;
      const ancien = c.querySelector('.rl-jeton');
      if (ancien) ancien.remove();
      if (m[c.dataset.cle]) {
        const j = document.createElement('span');
        j.className = 'rl-jeton';
        j.textContent = m[c.dataset.cle];
        c.appendChild(j);
      }
    });
    $('rl-lancer').disabled = enCours || total() === 0;
    $('rl-annuler').disabled = enCours || !pile.length;
    $('rl-effacer').disabled = enCours || !pile.length;
    $('rl-refaire').disabled = enCours || !derniere.length;
    $('rl-recharger').hidden = !(solde <= 0 && !pile.length && !enCours);
    document.querySelectorAll('#rl-jetons button, #rl-saisie input, #rl-saisie select, #rl-poser').forEach(b => {
      b.disabled = enCours;
    });
    majJetons();
    $('rl-historique').innerHTML = '';
    historique.slice(0, 12).forEach(n => {
      const h = document.createElement('span');
      h.className = 'rl-h ' + couleurDe(n);
      h.textContent = n;
      $('rl-historique').appendChild(h);
    });
    if (!enCours) sauver();
  }

  /* ---------- Lancer ---------- */
  function lancer() {
    if (enCours || total() === 0) return;
    effacerSurbrillance();
    enCours = true;
    derniere = pile.map(p => ({ ...p }));
    const numero = tirage();
    const idx = ORDRE.indexOf(numero);
    anim = {
      numero,
      t0: performance.now(),
      w0: angleRoue,
      W: (3 + Math.random() * 1.5) * TAU,                // la roue tourne de 3 à 4,5 tours
      cible: (idx + 0.5) * S,                            // position finale de la bille sur la roue
      K: 5                                               // tours de bille en sens inverse
    };
    $('rl-resultat').textContent = 'Les jeux sont faits…';
    message('Rien ne va plus !');
    render();
    rafId = requestAnimationFrame(image);
  }

  function image(now) {
    const p = Math.min(1, (now - anim.t0) / DUREE);
    const e = 1 - Math.pow(1 - p, 3);
    const e2 = 1 - Math.pow(1 - p, 4);
    angleRoue = anim.w0 + anim.W * e2;
    const rel = anim.cible + (1 - e) * anim.K * TAU;
    // la bille reste sur la piste puis tombe vers les cases
    const t = p < 0.72 ? 0 : Math.pow((p - 0.72) / 0.28, 2);
    bille = { a: angleRoue + rel, r: 52.5 + (40 - 52.5) * t };
    dessinerRoue();
    if (p < 1) rafId = requestAnimationFrame(image);
    else finLancer();
  }

  function finLancer() {
    if (!enCours || !anim) return;
    const n = anim.numero;
    angleRoue = anim.w0 + anim.W;
    bille = { a: angleRoue + anim.cible, r: 40 };
    dessinerRoue();

    const m = montants();
    const mise = total();
    let retour = 0;
    const gagnantes = [];
    Object.keys(m).forEach(cle => {
      if (nombresDe(cle).includes(n)) {
        retour += m[cle] * (multDe(cle) + 1);
        gagnantes.push(cle);
      }
    });
    solde += retour;
    stats.tours++;
    if (retour > mise) stats.gagnes++;
    historique.unshift(n);
    pile = [];
    anim = null;
    enCours = false;

    $('rl-resultat').innerHTML = '';
    const pastille = document.createElement('span');
    pastille.className = 'rl-pastille ' + couleurDe(n);
    pastille.textContent = n;
    $('rl-resultat').appendChild(pastille);
    $('rl-resultat').appendChild(document.createTextNode(' ' + couleurDe(n)));

    const net = retour - mise;
    if (retour === 0) message('Le ' + n + ' sort : perdu (−' + mise + ').');
    else if (net > 0) message('Le ' + n + ' sort : tu gagnes ' + net + ' jeton' + (net > 1 ? 's' : '') + ' !');
    else if (net === 0) message('Le ' + n + ' sort : tu récupères ta mise.');
    else message('Le ' + n + ' sort : tu perds ' + (-net) + ' jeton' + (-net > 1 ? 's' : '') + '.');

    render();
    gagnantes.concat('n:' + n).forEach(cle => {
      const c = document.querySelector('.rl-case[data-cle="' + cle + '"]');
      if (c) c.classList.add('gagnant');
    });
    if (solde <= 0) message('Tu n\'as plus de jetons ! Le casino t\'en offre 100.');
  }

  /* ---------- Point d'entrée ---------- */
  window.ouvrirRoulette = function (z) {
    if (!dialog) creer();
    if (dialog.open) return;
    boiteOuverte = true;                                 // met le jeu en pause
    zoneIgnoree = z;
    for (const k in keys) delete keys[k];                // le pingouin s'arrête
    dessinerRoue();
    render();
    dialog.showModal();
  };
})();

    </script>

<body id="jeu" onload ="sauve()">
    <div id ="container">
        <div id ="monde">
            <div id ="animate"></div>
        </div>
    </div>

    <dialog id="boite">
        <h2 id="boite-titre"></h2>
        <p id="boite-texte"></p>
        <div id="boite-boutons">
            <a id="boite-lien" href="#">Y aller</a>
            <button id="boite-fermer" type="button" onclick="document.getElementById('boite').close()">Rester ici</button>
        </div>
    </dialog>

    <!-- fenetre du blackjack -->
    <dialog id="blackjack">
        <h2>Blackjack</h2>
        <div id="bj-stats"></div>
        <div class="bj-zone">
            <h3>Croupier : <span id="bj-score-croupier">?</span></h3>
            <div class="bj-main" id="bj-main-croupier"></div>
        </div>
        <div id="bj-message"></div>
        <div class="bj-zone">
            <h3>Toi : <span id="bj-score-joueur">0</span></h3>
            <div class="bj-main" id="bj-main-joueur"></div>
        </div>
        <div id="bj-boutons">
            <button id="bj-tirer" type="button" onclick="bjTirer()">Tirer</button>
            <button id="bj-rester" type="button" onclick="bjRester()">Rester</button>
            <button id="bj-rejouer" type="button" onclick="nouvellePartie()">Rejouer</button>
            <button type="button" onclick="document.getElementById('blackjack').close()">Quitter</button>
        </div>
    </dialog>

    <!-- la fenetre de la roulette est creee automatiquement par le script (ouvrirRoulette) -->

    <!-- bouton en haut a droite pour rouvrir la popup de bienvenue -->
    <button id="bouton-bienvenue" type="button" title="Bienvenue" onclick="ouvrirBienvenue()">?</button>

    <!-- popup de bienvenue du casino (s'ouvre a l'arrivee sur la page) -->
    <dialog id="bienvenue">
        <h2>Bienvenue dans notre casino !</h2>
        <p>Nous vous proposons 2 jeux : le blackjack ou la roulette.</p>
        <p>Pour chacun des jeux, positionnez-vous devant le stand.</p>
        <p>La direction se fait toujours avec les flèches directionnelles.</p>
        <button id="bienvenue-fermer" type="button" onclick="document.getElementById('bienvenue').close()">C'est parti !</button>
    </dialog>
</body>

</html>