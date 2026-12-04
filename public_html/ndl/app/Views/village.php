<!DOCTYPE html>
<html>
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
    height: 2000px;
    background-image: url("https://nuit-info.univ-brest.fr/~team1/img/background.png");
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
    background-image: url("https://nuit-info.univ-brest.fr/~team1/img/pingu_face_1.png");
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
const MAP_H = 2000;

const departs = {
    defaut: [1200, 1100],   // arrivee normale
    musee: [1160, 770],    // devant la porte de la maison
    casino: [465, 770],   // devant le casino
    grotte: [200, 1500]   // devant le grotte
};

let origine = new URLSearchParams(location.search).get("depuis");
let depart = departs[origine] || departs.defaut;

let posx = depart[0];
let posy = depart[1];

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
    { x: 696,  y: 300,  w: 290, h: 264 },   // maison
    { x: 0,  y: 0,  w: 100, h: 1500 },   // toute la gauche de la map
    { x: 246,  y: 210,  w: 246, h: 336 },   // serre
    { x: 672,  y: 0,    w: 240, h: 312 },   // falaise en haut milieu
    { x: 580,  y: 650,  w: 100, h: 305 },   // riviere en entre les 2 ponts d'avignon là
    { x: 492,  y: 0,    w: 204, h: 564 },   // riviere + pont d'avignon
    { x: 550,  y: 1030, w: 150, h: 180 },   // cascade
    { x: 70,  y: 900, w: 150, h: 150 },   // barrière grotte
    { x: 465,  y: 1200, w: 310, h: 400 },   // bassin tout en bas
    { x: 1080, y: 132,  w: 360, h: 180 },    // etang en haut a droite
    { x: 50, y: 200,  w: 250, h: 10 },    // bordel en haut
    { x: 900, y: 122,  w: 250, h: 10 },    // bordel en haut
    { x: 200, y: 900,  w: 80, h: 160 },    // falaise grotte
    { x: 250, y: 1050,  w: 65, h: 40 },    // falaise grotte
    { x: 975, y: 1350,  w: 600, h: 130 },    // bordel en bas
    { x: 50, y: 1300,  w: 450, h: 130 },    // bordel en bas
    { x: 1275, y: 480,  w: 50, h: 50 },    // loup et caisse
    { x: 1200, y: 1200,  w: 100, h: 100 },    // mammouth
    { x: 1380, y: 600,  w: 150, h: 800 },    // bordel en bas à droite
    { x: 925, y: 710,  w: 780, h: 80 },    // potite falaise à droite
    { x: 700, y: 780,  w: 100, h: 80 },    // potite falaise à droite mais un peu à gauche
    { x: 780, y: 750,  w: 65, h: 30 },    // potite falaise à droite mais un peu à gauche
    { x: 1350,  y: 300, w: 150, h: 215 }  // barrière grotte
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
    { x: 830, y: 560, w: 70, h: 10, titre: "Le musee",
      texte: "Veux-tu entrer dans le musee ?", url: "index.php/musee" },
    { x: 320, y: 540, w: 90, h: 10, titre: "Le casino",
      texte: "Veux-tu entrer dans le casino ?", url: "index.php/casino" },
    { x: 120, y: 1050, w: 90, h: 10, titre: "La grotte",
      texte: "Veux-tu entrer dans la grotte ?", url: "index.php/demineur" }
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
        ouvrirBoite(z);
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

// touche "d" : affiche/cache les obstacles (rouge) et les zones de passage (vert)
let debugOn = false;
document.addEventListener("keydown", function (e) {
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

function premiereVisite() {
    try {
        if (localStorage.getItem("bienvenueVue")) return false;
        localStorage.setItem("bienvenueVue", "oui");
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

    <!-- bouton en haut a droite pour rouvrir la popup de bienvenue -->
    <button id="bouton-bienvenue" type="button" title="Bienvenue" onclick="ouvrirBienvenue()">?</button>

    <!-- popup de bienvenue (premiere visite) -->
    <dialog id="bienvenue">
        <h2>Bienvenue !</h2>
        <p>Bienvenue ! Utilise les flèches du clavier pour déplacer le Pingu et explorer le village.</p>
        <button id="bienvenue-fermer" type="button" onclick="document.getElementById('bienvenue').close()">C'est parti !</button>
    </dialog>
</body>

</html>