<style>
:root {
    color-scheme: dark;
    --or: #f59e0b;
    --or-clair: #fbbf24;
    --texte: #e7e5e4;
    --texte-doux: #a8a29e;
    --type-1: #60a5fa;
    --type-2: #4ade80;
    --type-3: #c084fc;
    --type-4: #fbbf24;
}

* { box-sizing: border-box; }

html, body {
    margin: 0;
    min-height: 100%;
    background: #080605;
}

body {
    font-family: "Trebuchet MS", "Segoe UI", sans-serif;
    color: var(--texte);
}

.mine-page {
    position: relative;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 28px 16px 40px;
    overflow-x: hidden;
    background:
        radial-gradient(circle at 50% 0%, rgba(245, 158, 11, .18), transparent 55%),
        radial-gradient(circle at 50% 45%, #241d17 0%, #120e0b 62%, #070504 100%);
}

.mine-page::before,
.mine-page::after {
    content: "";
    position: fixed;
    top: 18%;
    width: 180px;
    height: 280px;
    background: radial-gradient(ellipse at center, rgba(245, 158, 11, .14), transparent 70%);
    filter: blur(12px);
    pointer-events: none;
    animation: torche 4.5s ease-in-out infinite alternate;
}

.mine-page::before { left: -50px; }
.mine-page::after  { right: -50px; animation-delay: -2.2s; }

@keyframes torche {
    from { opacity: .5; transform: translateY(-8px) scale(.96); }
    to   { opacity: 1;  transform: translateY(8px) scale(1.08); }
}

.mine-cadre {
    position: relative;
    z-index: 1;
    width: min(100%, 1180px);
    padding: 18px;
    border-radius: 12px;
    background:
        radial-gradient(circle 4px at 12px 12px, #8a817c 40%, #1c1917 85%, transparent 100%),
        radial-gradient(circle 4px at calc(100% - 12px) 12px, #8a817c 40%, #1c1917 85%, transparent 100%),
        radial-gradient(circle 4px at 12px calc(100% - 12px), #8a817c 40%, #1c1917 85%, transparent 100%),
        radial-gradient(circle 4px at calc(100% - 12px) calc(100% - 12px), #8a817c 40%, #1c1917 85%, transparent 100%),
        repeating-linear-gradient(90deg, rgba(0, 0, 0, .1) 0, rgba(0, 0, 0, .1) 3px, transparent 3px, transparent 9px),
        linear-gradient(145deg, #5c3d24 0%, #3d2716 55%, #29190d 100%);
    border: 3px solid #23150b;
    box-shadow:
        0 24px 60px rgba(0, 0, 0, .85),
        0 0 40px rgba(245, 158, 11, .1),
        inset 0 2px 2px rgba(255, 220, 180, .18);
}

.entete {
    padding: 2px 8px 14px;
    text-align: center;
}

.entete h1 {
    margin: 0;
    font-size: clamp(1.35rem, 2.8vw, 2.1rem);
    letter-spacing: .04em;
    color: #fde68a;
    text-shadow: 0 0 18px rgba(245, 158, 11, .35), 0 2px 2px #000;
}

.sous-titre {
    margin: 6px 0 14px;
    color: var(--texte-doux);
    font-size: .85rem;
    letter-spacing: .03em;
}

.barre {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.compteur {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-width: 96px;
    padding: 8px 12px;
    border: 1px solid #3a2c1e;
    border-radius: 6px;
    background: #14100d;
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, .7);
    color: var(--or-clair);
    font-family: "Courier New", monospace;
    font-size: 1rem;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.compteur.limite { animation: secousse .35s ease; }

@keyframes secousse {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-4px); }
    75% { transform: translateX(4px); }
}

.bouton {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border: 1px solid #5f4a33;
    border-radius: 6px;
    background: linear-gradient(180deg, #3a3028, #241d18);
    color: #f5e9d8;
    font: inherit;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08), 0 2px 0 #120d09;
    transition: background .15s ease, border-color .15s ease, transform .05s ease;
}

.bouton:hover {
    background: linear-gradient(180deg, #4a3c30, #2e251e);
    border-color: #8a6a45;
}

.bouton:active {
    transform: translateY(1px);
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, .5);
}

.bouton.actif {
    border-color: var(--or);
    background: linear-gradient(180deg, #fbbf24, #d97706);
    color: #1c1206;
}

.bouton-principal {
    border-color: #b45309;
    background: linear-gradient(180deg, #b45309, #7c2d12);
}

.bouton-principal:hover {
    background: linear-gradient(180deg, #d97706, #92400e);
    border-color: var(--or);
}

/* ------------------------------------------------------------------ */
/* Échelle des sections et pile de mines                              */
/* ------------------------------------------------------------------ */

.echelle-sections {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 8px 16px;
    margin: 0 0 14px;
    padding: 8px 12px;
    border: 1px solid #4a3523;
    border-radius: 8px;
    background:
        linear-gradient(180deg, rgba(40, 30, 22, .9), rgba(18, 14, 11, .92));
    box-shadow: inset 0 1px 0 rgba(255, 220, 180, .06), inset 0 -8px 18px rgba(0, 0, 0, .35);
    color: var(--texte-doux);
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .04em;
}

.echelle-titre {
    color: #8a817c;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .12em;
}

.echelle-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.echelle-carre {
    width: 12px;
    height: 12px;
    border: 2px solid currentColor;
    border-radius: 2px;
    background: rgba(0, 0, 0, .35);
    box-shadow: 0 0 6px currentColor;
}

.echelle-item.type-1 { color: var(--type-1); }
.echelle-item.type-2 { color: var(--type-2); }
.echelle-item.type-3 { color: var(--type-3); }
.echelle-item.type-4 { color: var(--type-4); }

.echelle-item.type-1 .echelle-carre { border-style: solid; }
.echelle-item.type-2 .echelle-carre { border-style: dashed; }
.echelle-item.type-3 .echelle-carre { border-style: dotted; }
.echelle-item.type-4 .echelle-carre { border-style: double; border-width: 3px; }

.echelle-pile-bloc {
    gap: 7px;
    padding-left: 12px;
    border-left: 1px solid #4a3523;
    color: #d6c7b4;
}

.echelle-pile-bloc strong {
    display: inline-block;
    min-width: 1.8em;
    font-variant-numeric: tabular-nums;
}

.pile-malus strong { color: #fca5a5; }
.pile-bonus strong { color: #86efac; }

.jauge-pile {
    position: relative;
    display: inline-block;
    width: 64px;
    height: 10px;
    border: 1px solid #5c3d24;
    border-radius: 2px;
    background: #14100d;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, .8);
}

.jauge-pile::after {
    content: "";
    position: absolute;
    top: 2px;
    right: -4px;
    width: 3px;
    height: 4px;
    border-radius: 0 1px 1px 0;
    background: #5c3d24;
}

.jauge-pile > span {
    display: block;
    width: 0;
    height: 100%;
    border-radius: 1px;
    transition: width .35s ease;
}

#jauge-malus {
    background: linear-gradient(90deg, #7f1d1d, #ef4444);
    box-shadow: 0 0 8px rgba(239, 68, 68, .45);
}

#jauge-bonus {
    background: linear-gradient(90deg, #166534, #4ade80);
    box-shadow: 0 0 8px rgba(74, 222, 128, .45);
}

.echelle-accueil {
    gap: 8px;
    padding-left: 12px;
    border-left: 1px solid #4a3523;
    color: #d6c7b4;
}

.bouton-accueil {
    padding: 5px 10px;
    font-size: .75rem;
    text-decoration: none;
}

/* ------------------------------------------------------------------ */
/* Grille et terrain pixelisé                                         */
/* ------------------------------------------------------------------ */

.grille-scroll {
    max-width: 100%;
    overflow: auto;
    padding: 2px;
    border-radius: 8px;
    scrollbar-color: #5c3d24 #14100d;
}

.grille-demineur {
    position: relative;
    display: grid;
    grid-template-columns: repeat(var(--cols, 20), minmax(0, 1fr));
    gap: 2px;
    width: min(100%, calc(var(--cols, 20) * 36px));
    min-width: calc(var(--cols, 20) * 17px);
    margin: 0 auto;
    padding: 8px;
    border: 3px solid #1c1612;
    border-radius: 6px;
    background: #14100d;
    box-shadow: inset 0 0 26px rgba(0, 0, 0, .8);
    touch-action: manipulation;
    user-select: none;
}

.case {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    aspect-ratio: 1 / 1;
    min-width: 0;
    padding: 0;
    border: 0;
    border-radius: 2px;
    background-color: #5a4030;
    background-image: linear-gradient(135deg, #635a52 0%, #4a423c 60%, #38322d 100%);
    background-size: 100% 100%;
    background-repeat: no-repeat;
    image-rendering: crisp-edges;
    image-rendering: pixelated;
    box-shadow:
        inset 2px 2px 0 rgba(255, 240, 220, .2),
        inset -2px -2px 0 rgba(0, 0, 0, .6);
    color: var(--texte);
    font-family: "Verdana", "Arial Black", sans-serif;
    font-size: clamp(10px, 1.45vw, 16px);
    font-weight: 900;
    line-height: 1;
    cursor: pointer;
    transition: filter .1s ease, transform .05s ease;
}

.case.terrain-terre-1 { background-image: var(--terre-1); }
.case.terrain-terre-2 { background-image: var(--terre-2); }
.case.terrain-terre-3 { background-image: var(--terre-3); }
.case.terrain-roche   { background-image: var(--roche); }

.case:hover:not(.revelee):not(.drapeau) {
    filter: brightness(1.2);
}

.case:active:not(.revelee) { transform: scale(.94); }

.case-contenu {
    pointer-events: none;
}

.case:focus-visible {
    outline: 2px solid var(--or-clair);
    outline-offset: 1px;
    z-index: 4;
}

.case.jouable:not(.revelee):not(.drapeau) {
    outline: 1px solid rgba(245, 158, 11, .55);
    outline-offset: -2px;
}

.case:not(.revelee):not(.jouable):not(.drapeau) {
    cursor: not-allowed;
}

.case.refusee { animation: refus .3s ease; }

@keyframes refus {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-3px); }
    75% { transform: translateX(3px); }
}

.case.revelee {
    border: 1px solid #332c26;
    background-color: #201b17;
    background-image: linear-gradient(145deg, #2b2520 0%, #201b17 100%);
    box-shadow: inset 2px 2px 4px rgba(0, 0, 0, .65);
    cursor: default;
}

.case.revelee[data-val="1"] { color: #60a5fa; }
.case.revelee[data-val="2"] { color: #4ade80; }
.case.revelee[data-val="3"] { color: #f87171; }
.case.revelee[data-val="4"] { color: #a78bfa; }
.case.revelee[data-val="5"] { color: #fbbf24; }
.case.revelee[data-val="6"] { color: #2dd4bf; }
.case.revelee[data-val="7"] { color: #f5f5f4; }
.case.revelee[data-val="8"] { color: #a8a29e; }

.case.drapeau {
    background-color: #2d2318;
    background-image: linear-gradient(135deg, #4a3a24, #2d2318);
    box-shadow:
        inset 0 0 0 1px rgba(245, 158, 11, .35),
        inset 2px 2px 0 rgba(255, 240, 220, .12);
    color: var(--or-clair);
    text-shadow: 0 0 8px rgba(245, 158, 11, .5);
}

.case.mine {
    background-color: #7f1d1d;
    background-image: radial-gradient(circle, #dc2626 0%, #7f1d1d 75%, #450a0a 100%);
    border: 1px solid #ef4444;
    box-shadow: inset 0 0 6px rgba(0, 0, 0, .6);
}

.case.explosee { animation: explosion .45s ease; }

@keyframes explosion {
    0% { transform: scale(1); }
    40% { transform: scale(1.35); background-color: #fef08a; }
    100% { transform: scale(1); }
}

.case.pulse { animation: pulse .18s ease; }

@keyframes pulse {
    50% { transform: scale(1.18); }
}

/* ------------------------------------------------------------------ */
/* Calque des sections : contours colorés, sans étiquette texte       */
/* ------------------------------------------------------------------ */

.sections-calque {
    position: absolute;
    inset: 8px;
    z-index: 3;
    display: grid;
    grid-template-columns: repeat(var(--cols, 20), minmax(0, 1fr));
    grid-template-rows: repeat(var(--rows, 15), minmax(0, 1fr));
    gap: 2px;
    pointer-events: none;
}

.section-cadre {
    position: relative;
    border: 2px solid currentColor;
    border-radius: 4px;
    box-shadow:
        inset 0 0 10px rgba(255, 255, 255, .06),
        0 0 6px rgba(0, 0, 0, .55);
    opacity: .82;
    transition: opacity .2s ease, box-shadow .2s ease;
}

.section-cadre::before {
    content: "";
    position: absolute;
    top: -4px;
    left: -4px;
    width: 7px;
    height: 7px;
    border: 1px solid #14100d;
    border-radius: 1px;
    background: currentColor;
    box-shadow: 0 0 6px currentColor;
}

.section-cadre.type-1 { color: var(--type-1); border-style: solid; }
.section-cadre.type-2 { color: var(--type-2); border-style: dashed; }
.section-cadre.type-3 { color: var(--type-3); border-style: dotted; }
.section-cadre.type-4 { color: var(--type-4); border-style: double; border-width: 3px; }

.section-cadre.erreur {
    opacity: 1;
    box-shadow:
        inset 0 0 18px rgba(239, 68, 68, .55),
        0 0 12px rgba(239, 68, 68, .75);
    animation: cadre-erreur .45s ease;
}

@keyframes cadre-erreur {
    0%, 100% { transform: translateX(0); }
    30% { transform: translateX(-2px); }
    70% { transform: translateX(2px); }
}

/* ------------------------------------------------------------------ */
/* Pingouin minier                                                    */
/* ------------------------------------------------------------------ */

.pingouin {
    position: absolute;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translate(-50%, -50%);
    pointer-events: none;
    will-change: left, top;
}

.pingouin img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    image-rendering: crisp-edges;
    image-rendering: pixelated;
    filter: drop-shadow(0 3px 2px rgba(0, 0, 0, .7));
    animation: pingouin-flotte 1.1s ease-in-out infinite;
}

@keyframes pingouin-flotte {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-2px); }
}

/* ------------------------------------------------------------------ */
/* Sous-codes affichés au centre des sections terminées               */
/* ------------------------------------------------------------------ */

.section-code {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 6;
    min-width: 2.2em;
    padding: 1px 3px;
    transform: translate(-50%, -50%);
    border: 2px solid currentColor;
    border-radius: 4px;
    background: rgba(12, 9, 7, .95);
    box-shadow: 0 0 12px rgba(245, 158, 11, .55);
    font-size: clamp(9px, 1.3vw, 16px);
    font-weight: 900;
    line-height: 1.05;
    text-align: center;
    pointer-events: none;
}

.section-code[data-type="1"] { color: #bfdbfe; box-shadow: 0 0 12px rgba(59, 130, 246, .6); }
.section-code[data-type="2"] { color: #bbf7d0; box-shadow: 0 0 12px rgba(34, 197, 94, .6); }
.section-code[data-type="3"] { color: #e9d5ff; box-shadow: 0 0 12px rgba(168, 85, 247, .6); }
.section-code[data-type="4"] { color: #fde68a; box-shadow: 0 0 12px rgba(245, 158, 11, .6); }

.case.a-code .case-contenu { opacity: .2; }

/* ------------------------------------------------------------------ */
/* Messages et aide                                                   */
/* ------------------------------------------------------------------ */

.message {
    min-height: 1.2em;
    margin: 10px 0 0;
    color: var(--or-clair);
    font-size: .8rem;
    text-align: center;
}

.aide {
    margin: 14px 0 0;
    color: var(--texte-doux);
    font-size: .78rem;
    text-align: center;
    line-height: 1.6;
}

.regle {
    display: block;
    margin-top: 4px;
    color: #8a817c;
    font-size: .72rem;
}

/* ------------------------------------------------------------------ */
/* Panneau des codes                                                  */
/* ------------------------------------------------------------------ */

.panneau-codes {
    margin-top: 18px;
    padding: 16px;
    border: 1px solid #5c3d24;
    border-radius: 10px;
    background:
        radial-gradient(circle at 50% 0%, rgba(245, 158, 11, .1), transparent 62%),
        linear-gradient(160deg, rgba(46, 35, 26, .92), rgba(20, 16, 13, .96));
    box-shadow: inset 0 0 24px rgba(0, 0, 0, .45);
    transition: border-color .25s ease, box-shadow .25s ease;
}

.panneau-codes.pret {
    border-color: var(--or);
    box-shadow:
        inset 0 0 24px rgba(0, 0, 0, .45),
        0 0 18px rgba(245, 158, 11, .35);
}

.panneau-codes.refusee { animation: refus .42s ease; }

.codes-entete h2 {
    margin: 0;
    color: var(--or-clair);
    font-size: 1.05rem;
    text-align: center;
    letter-spacing: .04em;
}

.codes-aide {
    max-width: 760px;
    margin: 8px auto 0;
    color: var(--texte-doux);
    font-size: .78rem;
    line-height: 1.55;
    text-align: center;
}

.codes-progression {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 24px;
    justify-content: center;
    margin-top: 12px;
    color: var(--texte-doux);
    font-size: .78rem;
}

.codes-progression strong {
    color: var(--or-clair);
    font-size: .9rem;
}

.form-codes {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    align-items: end;
    margin-top: 14px;
}

.champ-code {
    display: flex;
    flex-direction: column;
    gap: 4px;
    color: var(--texte-doux);
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .05em;
    text-align: center;
    text-transform: uppercase;
}

.champ-code[data-type="1"] { color: var(--type-1); }
.champ-code[data-type="2"] { color: var(--type-2); }
.champ-code[data-type="3"] { color: var(--type-3); }
.champ-code[data-type="4"] { color: var(--type-4); }

.pastille {
    display: inline-block;
    width: 9px;
    height: 9px;
    margin-right: 4px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 6px currentColor;
    vertical-align: baseline;
}

.champ-code input {
    width: 100%;
    padding: 9px 6px;
    border: 1px solid #5c3d24;
    border-radius: 6px;
    background: #14100d;
    color: var(--or-clair);
    font-family: "Courier New", monospace;
    font-size: clamp(.85rem, 2.1vw, 1.1rem);
    font-weight: 900;
    letter-spacing: .12em;
    text-align: center;
    text-transform: none;
}

.champ-code[data-type="1"] input { border-color: var(--type-1); }
.champ-code[data-type="2"] input { border-color: var(--type-2); }
.champ-code[data-type="3"] input { border-color: var(--type-3); }
.champ-code[data-type="4"] input { border-color: var(--type-4); }

.champ-code input::placeholder {
    color: #5f554c;
    opacity: 1;
}

.champ-code input:focus {
    outline: 2px solid var(--or);
    outline-offset: 1px;
}

.champ-code input.correct {
    border-color: #22c55e;
    box-shadow: 0 0 10px rgba(34, 197, 94, .4);
}

.champ-code input.incorrect {
    border-color: #ef4444;
    box-shadow: 0 0 10px rgba(239, 68, 68, .4);
}

#valider-codes {
    grid-column: 1 / -1;
    justify-self: center;
    margin-top: 4px;
    padding: 9px 26px;
}

.codes-message {
    min-height: 1.2em;
    margin: 10px 0 0;
    color: #86efac;
    font-size: .78rem;
    text-align: center;
}

.codes-message.erreur { color: #fca5a5; }

/* ------------------------------------------------------------------ */
/* Fissures progressives                                              */
/* ------------------------------------------------------------------ */

.fissures {
    position: fixed;
    inset: 0;
    z-index: 40;
    opacity: 0;
    pointer-events: none;
    transition: opacity .3s ease;
}

.fissures[data-etape="1"],
.fissures[data-etape="2"],
.fissures[data-etape="3"],
.fissures[data-etape="4"] {
    opacity: 1;
}

.fissures svg {
    display: block;
    width: 100%;
    height: 100%;
}

.fissure {
    opacity: 0;
    transition: opacity .25s ease;
}

.fissure.visible { opacity: 1; }

.fissure path {
    fill: none;
    stroke: #ffe9c7;
    stroke-width: 3.5;
    stroke-linecap: round;
    stroke-linejoin: round;
    vector-effect: non-scaling-stroke;
    filter:
        drop-shadow(0 0 4px rgba(255, 196, 92, 1))
        drop-shadow(0 0 12px rgba(0, 0, 0, .95));
}

.fissure.visible path {
    stroke-dasharray: 2000;
    stroke-dashoffset: 2000;
    animation: fissure-trace .65s ease-out forwards;
}

@keyframes fissure-trace {
    to { stroke-dashoffset: 0; }
}

.mine-cadre.secousse-fissure {
    animation: secousse-forte .52s ease;
}

@keyframes secousse-forte {
    0%, 100% { transform: translate(0, 0) rotate(0); }
    15% { transform: translate(-4px, 2px) rotate(-.35deg); }
    30% { transform: translate(5px, -2px) rotate(.35deg); }
    45% { transform: translate(-4px, -1px) rotate(-.25deg); }
    60% { transform: translate(4px, 2px) rotate(.25deg); }
    75% { transform: translate(-2px, 1px) rotate(-.15deg); }
}

/* ------------------------------------------------------------------ */
/* Explosion finale                                                   */
/* ------------------------------------------------------------------ */

.explosion {
    position: fixed;
    inset: 0;
    z-index: 60;
    display: grid;
    place-items: center;
    overflow: hidden;
    background: rgba(8, 6, 5, .45);
}

.explosion[hidden] { display: none; }

/* Flash blanc juste avant la redirection (déclenchée à 1,9 s par lancerExplosion). */
.explosion::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 3;
    background: #fff;
    opacity: 0;
    pointer-events: none;
    animation: flash-final .4s ease-in 1.5s forwards;
}

@keyframes flash-final {
    0% { opacity: 0; }
    60%, 100% { opacity: 1; }
}

@media (prefers-reduced-motion: reduce) {
    .explosion::after { display: none; }
}

.explosion-flash {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 50% 50%, #fff 0%, #fef08a 12%, #f59e0b 26%, #dc2626 42%, transparent 70%);
    animation: flash-explosion 1.1s ease-out forwards;
}

@keyframes flash-explosion {
    0% { opacity: 0; transform: scale(.2); }
    18% { opacity: 1; transform: scale(1.05); }
    55% { opacity: .75; }
    100% { opacity: 0; transform: scale(1.6); }
}

.explosion-souffle {
    position: absolute;
    width: 20vmin;
    height: 20vmin;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 237, 213, .9), rgba(245, 158, 11, .45) 40%, transparent 70%);
    animation: souffle 1.4s ease-out forwards;
}

@keyframes souffle {
    0% { transform: scale(.4); opacity: 1; }
    100% { transform: scale(7); opacity: 0; }
}

.explosion-texte {
    position: relative;
    z-index: 2;
    margin: 0;
    padding: 12px 20px;
    color: #fff7ed;
    font-size: clamp(1.2rem, 4vw, 2.4rem);
    font-weight: 900;
    letter-spacing: .04em;
    text-align: center;
    text-shadow:
        0 0 18px rgba(245, 158, 11, .9),
        0 3px 3px #000;
    animation: texte-explosion .9s ease-out both;
}

@keyframes texte-explosion {
    0% { opacity: 0; transform: scale(.7); }
    35% { opacity: 1; transform: scale(1.06); }
    100% { opacity: 1; transform: scale(1); }
}

.debris {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 1;
    width: var(--taille, 8px);
    height: var(--taille, 8px);
    border-radius: 1px;
    background: linear-gradient(135deg, #8a817c, #3d2716);
    box-shadow: 0 0 4px rgba(245, 158, 11, .5);
    pointer-events: none;
    animation: debris-vol 1.45s var(--delai, 0s) ease-out forwards;
}

@keyframes debris-vol {
    0% {
        opacity: 1;
        transform: translate(-50%, -50%) rotate(0) scale(1);
    }
    100% {
        opacity: 0;
        transform: translate(calc(-50% + var(--dx, 20vmin)), calc(-50% + var(--dy, 20vmin))) rotate(var(--rot, 360deg)) scale(.6);
    }
}

.explosion-finale .mine-cadre {
    animation: secousse-forte .65s ease;
}

/* ------------------------------------------------------------------ */
/* Responsive                                                         */
/* ------------------------------------------------------------------ */

@media (max-width: 720px) {
    .mine-page { padding: 14px 8px 24px; }
    .mine-cadre { padding: 10px; }
    .barre { gap: 6px; }
    .compteur { min-width: 78px; padding: 6px 10px; font-size: .9rem; }
    .bouton { padding: 7px 10px; font-size: .85rem; }
    .aide { font-size: .72rem; }
    .desktop { display: none; }
    .panneau-codes { padding: 12px 10px; }
    .codes-aide { font-size: .72rem; }
    .form-codes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .section-code { font-size: 9px; }
    .echelle-sections { gap: 6px 10px; font-size: .7rem; }
    .echelle-pile-bloc, .echelle-accueil { padding-left: 8px; }
    .jauge-pile { width: 44px; }
    .champ-code input { letter-spacing: .08em; }
}

.mobile { display: none; }

@media (max-width: 720px) {
    .mobile { display: inline; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
