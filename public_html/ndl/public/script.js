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


document.addEventListener('keydown',eventHandler);
let score = 0;
let posx = 860;
let posy = 600;
let pos2x = 0;
let pos2y = 0;

let anim = 0;


function eventHandler(event) {
    let name = event.key;
    let elem = document.getElementById("animate");
    let oldX = posx;
    let oldY = posy;
    
    if(name == "ArrowRight"){   
        if (anim == 0){
            elem.style.backgroundImage = 'url("../img/pingu_droite_1.png")';
            anim = 1;
        }
        else{
            elem.style.backgroundImage = 'url("../img/pingu_droite_2.png")';
            anim = 0;
        }        
        posx+=10; 
        collision()                              
    }
    if(name == "ArrowLeft"){
        if (anim == 0){
            elem.style.backgroundImage = 'url("../img/pingu_gauche_1.png")';
            anim = 1;
        }
        else{
            elem.style.backgroundImage = 'url("../img/pingu_gauche_2.png")';
            anim = 0;
        }              
        posx-=10;         
        collision()                      
    }
    if(name == "ArrowDown"){
        if (anim == 0){
            elem.style.backgroundImage = 'url("../img/pingu_face_1.png")';
            anim = 1;
        }
        else{
            elem.style.backgroundImage = 'url("../img/pingu_face_2.png")';
            anim = 0;
        }            
        posy+=10;   
        collision()                            
    }
    if(name == "ArrowUp"){  
        if (anim == 0){
            elem.style.backgroundImage = 'url("../img/pingu_dos_1.png")';
            anim = 1;
        }
        else{
            elem.style.backgroundImage = 'url("../img/pingu_dos_2.png")';
            anim = 0;
        }            
        posy-=10;        
        collision()                       
    }
   
    if(name.startsWith("Arrow")){
        event.preventDefault(); // evite que la page defile avec les fleches
    }

    // limites de la carte (le pingouin fait 70px)
    posx = Math.max(0, Math.min(MAP_W - 70, posx));
    posy = Math.max(0, Math.min(MAP_H - 70, posy));

    // si le pingouin entre dans un obstacle, on annule le deplacement
    if (bloque(posx, posy)) {
        posx = oldX;
        posy = oldY;
    }

    elem.style.left = posx + "px";
    elem.style.top = posy + "px";
    updateCamera();
}

// la carte fait 2400x2400 (cf. #monde dans le CSS)
const MAP_W = 2400;
const MAP_H = 2400;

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

    monde.style.transform = "translate(" + (-camX) + "px, " + (-camY) + "px)";
}

// ---------- COLLISIONS AVEC LA CARTE ----------
// Les obstacles sont donnes en coordonnees de l'image d'origine (1472x1472),
// ils sont convertis automatiquement a la taille de la carte (MAP_W).
// Pour en ajouter : { x: gauche, y: haut, w: largeur, h: hauteur }
// Appuie sur la touche "d" en jeu pour les afficher en rouge et les ajuster.
const IMG_SIZE = 1472;
const SCALE = MAP_W / IMG_SIZE;
const obstacles = [
    { x: 580, y: 250, w: 265, h: 220 },   // maison
    { x: 205, y: 175, w: 205, h: 280 },   // serre
    { x: 560, y: 0, w: 200, h: 260 },   // falaise en haut milieu
    { x: 560, y: 680, w: 130, h: 260 },   // riviere (milieu, entre les 2 ponts)
    { x: 410, y: 0, w: 170, h: 470 },   // riviere +  pont d'avignon
    { x: 480, y: 1050, w: 230, h: 300 },  // riviere (bas) + bassin
    { x: 900, y: 110, w: 300, h: 150 }   // etang en haut a droite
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

// touche "d" : affiche/cache les obstacles pour les regler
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
    }
});

// recalcule la camera quand la fenetre change de taille
window.addEventListener("resize", updateCamera);

// position de depart du pingouin + camera
window.addEventListener("load", function () {
    let elem = document.getElementById("animate");
    if (!elem) return;
    posx = 0;
    posy = 0;
    elem.style.left = posx + "px";
    elem.style.top = posy + "px";
    updateCamera();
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
        document.getElementById("saved").value = "personnes sauvees : " + score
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
        alert("la hauteur doit etre en chiffres")
    }
    if(document.getElementById('n').checked == false && document.getElementById('e').checked == false && document.getElementById('s').checked == false && document.getElementById('w').checked == false){
        alert("veuillez selectionner une region")
    }
    if(!regexp2.test(ville)){
        alert("la villle ne peut contenir que des lettres (sans acccents)")
    }
    if(!regexp.test(maison)){
        alert("le prix doit etre en chiffres")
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