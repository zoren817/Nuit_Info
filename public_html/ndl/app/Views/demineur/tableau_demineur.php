<?php
/** @var array<int, array<int, int>> $matrice_grille */
/** @var int $matrice_largeur */
/** @var int $matrice_hauteur */
/** @var int $matrice_nb_mine */
/** @var array<int, array<string, mixed>> $sections */
/** @var array<string, mixed>|null $progression */
/** @var string $jeu_id */
/** @var int $nb_sections */
/** @var int $nb_types */
/** @var int $taille_section */
/** @var array<string, int> $code_params */

$totalCases  = $matrice_largeur * $matrice_hauteur;
$pourcentage = (int) round($matrice_nb_mine / $totalCases * 100);
$assetsBase  = base_url('assets/');
$assetsMine  = base_url('assets/demineur/');

$config = [
    'grille'          => $matrice_grille,
    'largeur'         => $matrice_largeur,
    'hauteur'         => $matrice_hauteur,
    'mines'           => $matrice_nb_mine,
    'sections'        => $sections,
    'progression'     => $progression,
    'jeu_id'          => $jeu_id,
    'taille_section'  => $taille_section,
    'nb_sections'     => $nb_sections,
    'nb_types'        => $nb_types,
    'code_params'     => $code_params,
    'assets_base'     => $assetsBase,
    'assets_demineur' => $assetsMine,
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>La Grotte aux Mines — Démineur</title>
    <?= view('demineur/_styles') ?>
</head>
<body>
<div class="mine-page">
    <main class="mine-cadre">
        <header class="entete">
            <h1>⛏️ La Grotte aux Mines</h1>
            <p class="sous-titre">
                <?= (int) $matrice_largeur ?> × <?= (int) $matrice_hauteur ?> cases
                · <?= (int) $matrice_nb_mine ?> mines max
                · <?= $pourcentage ?> % du sol est piégé
            </p>

            <div class="barre">
                <div class="compteur" title="Mines restantes (max <?= (int) $matrice_nb_mine ?>)">
                    <span aria-hidden="true">💣</span>
                    <span id="mines-restantes" aria-live="polite"><?= (int) $matrice_nb_mine ?></span>
                </div>

                <div class="compteur" title="Temps écoulé">
                    <span aria-hidden="true">⏱️</span>
                    <span id="temps">00:00</span>
                </div>

                <button type="button" id="mode-drapeau" class="bouton" aria-pressed="false" title="Mode drapeau (F)">
                    <span aria-hidden="true">🚩</span> Drapeau
                </button>

                <button type="button" id="recommencer" class="bouton bouton-principal" title="Nouvelle partie">
                    <span aria-hidden="true">🔄</span> Rejouer
                </button>
            </div>
        </header>

        <div class="echelle-sections" aria-label="Échelle des types de sections, piles malus et bonus, retour à l'accueil">
            <span class="echelle-titre">Échelle</span>
            <span class="echelle-item type-1"><span class="echelle-carre" aria-hidden="true"></span>Type 1</span>
            <span class="echelle-item type-2"><span class="echelle-carre" aria-hidden="true"></span>Type 2</span>
            <span class="echelle-item type-3"><span class="echelle-carre" aria-hidden="true"></span>Type 3</span>
            <span class="echelle-item type-4"><span class="echelle-carre" aria-hidden="true"></span>Type 4</span>
            <span class="echelle-item echelle-pile-bloc pile-malus" title="Malus : un par mine explosée">
                <span aria-hidden="true">💥</span>
                <span>Malus <strong id="pile-malus">0</strong></span>
                <span class="jauge-pile" aria-hidden="true"><span id="jauge-malus"></span></span>
            </span>
            <span class="echelle-item echelle-pile-bloc pile-bonus" title="Bonus : drapeaux bien placés, comptés quand la section est terminée">
                <span aria-hidden="true">⭐</span>
                <span>Bonus <strong id="pile-bonus">0</strong></span>
                <span class="jauge-pile" aria-hidden="true"><span id="jauge-bonus"></span></span>
            </span>
            <span class="echelle-item echelle-accueil">
                <span>Retourner à l'accueil</span>
                <a id="retour-accueil" class="bouton bouton-accueil" href="<?= esc(site_url('/?depuis=grotte'), 'attr') ?>">
                    <span aria-hidden="true">🏠</span> Accueil
                </a>
            </span>
        </div>

        <div class="grille-scroll">
            <div id="grille"
                 class="grille-demineur"
                 style="--cols: <?= (int) $matrice_largeur ?>;
                        --rows: <?= (int) $matrice_hauteur ?>;
                        --terre-1: url('<?= esc($assetsMine . 'terre-1.png', 'attr') ?>');
                        --terre-2: url('<?= esc($assetsMine . 'terre-2.png', 'attr') ?>');
                        --terre-3: url('<?= esc($assetsMine . 'terre-3.png', 'attr') ?>');
                        --roche: url('<?= esc($assetsMine . 'roche.png', 'attr') ?>')"
                 role="group"
                 aria-label="Grille du démineur"></div>
        </div>

        <p id="message" class="message" aria-live="polite"></p>

        <p class="aide">
            <span class="desktop">Clic : creuser · Clic sur un chiffre : ouvrir les 8 cases autour · Clic droit : drapeau · <kbd>F</kbd> : mode drapeau</span>
            <span class="mobile">Appui : creuser · Appui sur un chiffre : ouvrir les 8 cases autour · Appui long : drapeau</span>
            <span class="regle">Seules les cases adjacentes horizontalement ou verticalement à une case révélée peuvent être creusées. Une case seulement en diagonale ne se creuse pas à la main, mais un 0 ou un clic sur un chiffre découvre aussi les diagonales.</span>
            <span class="regle">Une mine cliquée ne fait pas perdre : elle ouvre de nouveaux passages. Une section est terminée quand toutes ses cases sans mine sont révélées.</span>
            <span class="regle">Une erreur = mine révélée ou ouverture de voisins refusée. Les erreurs d'une section sont figées dès qu'elle est terminée.</span>
            <span class="regle">Chaque mine explosée ajoute un malus. Un drapeau bien placé avant la fin d'une section ajoute un bonus quand elle est terminée ; le retirer enlève ce bonus.</span>
            <span class="regle">Le pingouin minier se place sur la dernière case révélée ; il commence au coin haut-gauche.</span>
        </p>

        <section id="panneau-codes" class="panneau-codes" aria-labelledby="codes-titre">
            <div class="codes-entete">
                <h2 id="codes-titre">🔐 Le verrou des sections</h2>
                <p class="codes-aide">
                    Complète les 12 sections. Chaque section terminée affiche un code de 3 chiffres au centre.
                    Les 3 codes d'un même type forment un code de 9 chiffres, dans l'ordre de lecture
                    (gauche → droite, puis haut → bas). Entre les 4 codes dans l'ordre des types 1 → 2 → 3 → 4.
                    Chaque code correct fissure l'écran ; le quatrième déclenche l'explosion.
                </p>
            </div>

            <div class="codes-progression">
                <span>Sections : <strong id="sections-completes">0 / <?= (int) $nb_sections ?></strong></span>
                <span>Types complets : <strong id="types-complets">0 / <?= (int) $nb_types ?></strong></span>
                <span>Fissures : <strong id="fissures-compteur">0 / 4</strong></span>
            </div>

            <form id="form-codes" class="form-codes" autocomplete="off" novalidate>
                <label class="champ-code" data-type="1">
                    <span><span class="pastille" aria-hidden="true"></span>Code 1</span>
                    <input type="text" id="code-1" data-code="0" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="000000000" aria-label="Code du type 1">
                </label>
                <label class="champ-code" data-type="2">
                    <span><span class="pastille" aria-hidden="true"></span>Code 2</span>
                    <input type="text" id="code-2" data-code="1" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="000000000" aria-label="Code du type 2">
                </label>
                <label class="champ-code" data-type="3">
                    <span><span class="pastille" aria-hidden="true"></span>Code 3</span>
                    <input type="text" id="code-3" data-code="2" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="000000000" aria-label="Code du type 3">
                </label>
                <label class="champ-code" data-type="4">
                    <span><span class="pastille" aria-hidden="true"></span>Code 4</span>
                    <input type="text" id="code-4" data-code="3" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="000000000" aria-label="Code du type 4">
                </label>

                <button type="submit" id="valider-codes" class="bouton bouton-principal">Valider les codes</button>
            </form>

            <p id="codes-message" class="codes-message" aria-live="polite"></p>
        </section>

        <noscript>
            <p class="aide">Active JavaScript pour jouer.</p>
        </noscript>
    </main>

    <div id="fissures" class="fissures" data-etape="0" aria-hidden="true">
        <svg viewBox="0 0 1000 1000" preserveAspectRatio="none" focusable="false">
            <g class="fissure f1" data-fissure="1">
                <path d="M -20 90 L 130 150 L 210 118 L 300 245 L 390 292 L 470 402 L 448 500"/>
                <path d="M 210 118 L 198 205 L 265 278"/>
                <path d="M 300 245 L 250 330 L 292 410"/>
                <path d="M 470 402 L 535 452 L 520 530"/>
            </g>
            <g class="fissure f2" data-fissure="2">
                <path d="M 1020 910 L 860 835 L 790 875 L 690 742 L 610 700 L 520 585 L 548 500"/>
                <path d="M 790 875 L 760 780 L 700 735"/>
                <path d="M 610 700 L 640 620 L 590 548"/>
                <path d="M 690 742 L 770 710 L 800 640"/>
            </g>
            <g class="fissure f3" data-fissure="3">
                <path d="M 1020 70 L 870 150 L 800 110 L 690 238 L 610 282 L 525 398 L 548 468"/>
                <path d="M 800 110 L 782 200 L 710 252"/>
                <path d="M 690 238 L 735 320 L 690 390"/>
                <path d="M 610 282 L 560 350 L 575 430"/>
            </g>
            <g class="fissure f4" data-fissure="4">
                <path d="M -20 910 L 140 840 L 220 880 L 330 735 L 410 690 L 500 570 L 470 492"/>
                <path d="M 220 880 L 250 780 L 320 742"/>
                <path d="M 410 690 L 380 610 L 430 540"/>
                <path d="M 330 735 L 260 700 L 225 620"/>
            </g>
        </svg>
    </div>

    <div id="explosion" class="explosion" hidden role="alert">
        <div class="explosion-flash" aria-hidden="true"></div>
        <div class="explosion-souffle" aria-hidden="true"></div>
        <p class="explosion-texte">💥 La grotte s'effondre…</p>
    </div>
</div>

<script type="application/json" id="demineur-data"><?= json_encode($config, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?= view('demineur/_script') ?>
</body>
</html>
