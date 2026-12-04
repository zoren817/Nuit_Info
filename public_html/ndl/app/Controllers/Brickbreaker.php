<?php
namespace App\Controllers;

class Brickbreaker extends BaseController
{
    // Choisis uniquement le nombre de colonnes
    private const COLONNES = 4;       // de 1 à 20
    private const LIGNES = 5;         // rangées visibles, renouvelées à l'infini
    private const POINTS_BRIQUE = 10; // valeur d'une brique au début
    private const BONUS = 5;          // points ajoutés à chaque palier
    private const PALIER = 10;        // durée d'un palier, en secondes

    // Effets des briques : valeurs lues dans la pile du démineur
    private const EXPLOSION = 0;       // détruit les 4 briques adjacentes
    private const RESISTANTE = 1;      // doit être touchée plusieurs fois
    private const OBSCURITE = 2;       // assombrit la page (géré dans la vue)
    private const DOUBLE_BALLE = 3;    // ajoute une balle
    private const BARRE_FANTOME = 4;   // barre transparente (géré dans la vue)
    private const RESISTANCE = 2;      // coups nécessaires pour une brique résistante

    // Ces constantes doivent être identiques à celles du JavaScript
    private const LARGEUR = 480;
    private const HAUTEUR = 320;
    private const R = 6;              // demi-taille de la balle
    private const BARRE_L = 80;
    private const BARRE_Y = 300;
    private const BARRE_VITESSE = 8;  // déplacement maximal par image

    public function index()
    {
        return view('brickbreaker/brickbreaker');
    }

    public function creer()
    {
        $pile = session()->get(Demineur::SESSION_EVENTS) ?? [];

        // Chaque événement est tiré avec la colonne de la brique qui le recevra
        $events = [];
        foreach ($pile as $type) {
            $events[] = [(int) $type, random_int(0, self::COLONNES - 1)];
        }
        $total = count($events);

        $matrice = [];
        $effets = [];
        for ($i = 0; $i < self::LIGNES; $i++) {
            [$rangee, $effetsRangee] = $this->nouvelleRangee($events);
            array_unshift($matrice, $rangee);
            array_unshift($effets, $effetsRangee);
        }
        $this->retirerEvents(count($events), $total - count($events));

        $etat = [
            'matrice' => $matrice,   // 0 = vide, sinon nombre de coups restants
            'effets' => $effets,     // -1 = brique normale
            'events' => $events,     // pas encore placés
            'balles' => [['x' => 240, 'y' => 250, 'vx' => 2, 'vy' => -3]],
            'barre' => 200,
            'tick' => 0,
            'score' => 0,
            'statut' => 'en_cours',
            'debut' => microtime(true),
        ];
        session()->set('partie', $etat);

        return $this->response->setJSON([
            'matrice'   => $matrice,
            'effets'    => $effets,
            'events'    => $events,
            'geometrie' => $this->geometrie(),
        ]);
    }

    // Une rangée neuve ; elle consomme le dernier événement de la pile s'il en reste
    private function nouvelleRangee(array &$events): array
    {
        $rangee = array_fill(0, self::COLONNES, 1);
        $effets = array_fill(0, self::COLONNES, -1);

        if ($events) {
            [$type, $colonne] = array_pop($events);
            $effets[$colonne] = $type;
            if ($type === self::RESISTANTE) {
                $rangee[$colonne] = self::RESISTANCE;
            }
        }

        return [$rangee, $effets];
    }

    // Retire de la pile en session les événements réellement utilisés,
    // sans toucher à ceux que le démineur aurait ajoutés entre-temps
    private function retirerEvents(int $position, int $nombre): void
    {
        if ($nombre > 0) {
            $pile = session()->get(Demineur::SESSION_EVENTS) ?? [];
            array_splice($pile, $position, $nombre);
            session()->set(Demineur::SESSION_EVENTS, $pile);
        }
    }

    // Taille et position des briques, calculées selon la grille
    private function geometrie(): array
    {
        $pasX = intdiv(self::LARGEUR, self::COLONNES);
        $pasY = min(25, intdiv(170, self::LIGNES)); // les briques restent au-dessus de y = 200

        return [
            'pasX' => $pasX,
            'pasY' => $pasY,
            'x0' => intdiv(self::LARGEUR - $pasX * self::COLONNES, 2) + 2,
            'y0' => 8,
            'largeur' => $pasX - 4,
            'hauteur' => $pasY - 4,
        ];
    }

    // Reçoit uniquement les positions voulues de la barre, image par image
    public function jouer()
    {
        $etat = session()->get('partie');
        $data = $this->request->getJSON(true);
        $positions = $data['positions'] ?? null;

        if (!$etat || !is_array($positions) || count($positions) > 120
            || ($data['tick'] ?? null) !== $etat['tick']) {
            return $this->refuser('Requête invalide');
        }

        // Le compte à rebours précède la partie : le chronomètre démarre au premier paquet
        if ($etat['tick'] === 0) {
            $etat['debut'] = microtime(true);
        }

        // Impossible d'aller plus vite que le temps réel (60 images/s)
        $maximum = (microtime(true) - $etat['debut']) * 60 + 60;
        if ($etat['tick'] + count($positions) > $maximum) {
            return $this->refuser('Partie accélérée');
        }

        $enCoursAvant = $etat['statut'] === 'en_cours';
        $eventsAvant = count($etat['events']);

        foreach ($positions as $cible) {
            if (!is_int($cible)) {
                return $this->refuser('Position invalide');
            }
            if ($etat['statut'] !== 'en_cours') {
                break;
            }
            $this->simuler($etat, $cible);
        }

        session()->set('partie', $etat);
        $this->retirerEvents(count($etat['events']), $eventsAvant - count($etat['events']));

        // Le score est enregistré une seule fois, à la fin de la partie
        if ($enCoursAvant && $etat['statut'] === 'perdu') {
            $this->enregistrerScore($etat['score']);
        }

        return $this->response->setJSON([
            'statut' => $etat['statut'],
            'score'  => $etat['score'],
        ]);
    }

    // Plus on survit, plus une brique rapporte (60 images = 1 seconde)
    private function valeurBrique(int $tick): int
    {
        return self::POINTS_BRIQUE + intdiv($tick, 60 * self::PALIER) * self::BONUS;
    }

    // Ajoute le score dans writable/scores.json
    private function enregistrerScore(int $score): void
    {
        $fichier = fopen(WRITEPATH . 'scores.json', 'c+');
        flock($fichier, LOCK_EX); // évite que deux joueurs écrivent en même temps

        $scores = json_decode(stream_get_contents($fichier), true) ?: [];
        $scores[] = [
            'score'    => $score,
            'colonnes' => self::COLONNES,
            'date'     => date('Y-m-d H:i:s'),
        ];

        ftruncate($fichier, 0);
        rewind($fichier);
        fwrite($fichier, json_encode($scores, JSON_PRETTY_PRINT));
        flock($fichier, LOCK_UN);
        fclose($fichier);
    }

    private function refuser(string $message)
    {
        return $this->response->setStatusCode(400)->setJSON(['erreur' => $message]);
    }

    // Privée et sans route : seul le serveur peut toucher une brique
    private function collision(array &$etat, int $ligne, int $colonne): void
    {
        if ($etat['matrice'][$ligne][$colonne] > 1) {
            $etat['matrice'][$ligne][$colonne]--; // brique résistante : encore debout
            return;
        }
        $this->detruire($etat, $ligne, $colonne);
    }

    private function detruire(array &$etat, int $ligne, int $colonne): void
    {
        $effet = $etat['effets'][$ligne][$colonne];
        $etat['matrice'][$ligne][$colonne] = 0;
        $etat['effets'][$ligne][$colonne] = -1;
        $etat['score'] += $this->valeurBrique($etat['tick']);

        if ($effet === self::EXPLOSION) {
            // Les voisines sont détruites et déclenchent aussi leur effet
            foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as [$dl, $dc]) {
                if (($etat['matrice'][$ligne + $dl][$colonne + $dc] ?? 0) > 0) {
                    $this->detruire($etat, $ligne + $dl, $colonne + $dc);
                }
            }
        } elseif ($effet === self::DOUBLE_BALLE) {
            $g = $this->geometrie();
            $x = $g['x0'] + $colonne * $g['pasX'] + intdiv($g['largeur'], 2);
            $etat['balles'][] = [
                'x' => $x,
                'y' => $g['y0'] + $ligne * $g['pasY'] + intdiv($g['hauteur'], 2),
                'vx' => $x < self::LARGEUR / 2 ? 2 : -2,
                'vy' => 3,
            ];
        }
    }

    // Avance la partie d'une image
    private function simuler(array &$e, int $cible): void
    {
        $delta = max(-self::BARRE_VITESSE, min(self::BARRE_VITESSE, $cible - $e['barre']));
        $e['barre'] = max(0, min(self::LARGEUR - self::BARRE_L, $e['barre'] + $delta));
        $e['tick']++;

        // Une balle créée pendant cette image ne bougera qu'à la suivante
        $rebond = false;
        $nombre = count($e['balles']);
        for ($i = 0; $i < $nombre; $i++) {
            $rebond = $this->deplacerBalle($e, $i) || $rebond;
        }

        $e['balles'] = array_values(array_filter(
            $e['balles'],
            fn ($b) => $b['y'] - self::R <= self::HAUTEUR
        ));

        // La partie continue tant qu'il reste au moins une balle
        if (!$e['balles']) {
            $e['statut'] = 'perdu';
            return;
        }

        // Les rangées vides sont remplacées quand aucune balle n'est dans la zone des briques
        $g = $this->geometrie();
        $basBriques = $g['y0'] + self::LIGNES * $g['pasY'];
        $libre = min(array_column($e['balles'], 'y')) - self::R > $basBriques;

        if ($libre && ($rebond || count($e['balles']) > 1)) {
            for ($l = 0; $l < self::LIGNES; $l++) {
                if (array_sum($e['matrice'][$l]) === 0) {
                    array_splice($e['matrice'], $l, 1);
                    array_splice($e['effets'], $l, 1);
                    [$rangee, $effets] = $this->nouvelleRangee($e['events']);
                    array_unshift($e['matrice'], $rangee);
                    array_unshift($e['effets'], $effets);
                }
            }
        }
    }

    // Renvoie true si la balle a rebondi sur la barre
    private function deplacerBalle(array &$e, int $i): bool
    {
        $r = self::R;
        $b = $e['balles'][$i];
        $rebond = false;

        // Position avant déplacement, pour savoir de quel côté la balle arrive
        $ax = $b['x'];
        $ay = $b['y'];
        $b['x'] += $b['vx'];
        $b['y'] += $b['vy'];

        // Murs
        if ($b['x'] - $r <= 0) { $b['x'] = $r; $b['vx'] = abs($b['vx']); }
        if ($b['x'] + $r >= self::LARGEUR) { $b['x'] = self::LARGEUR - $r; $b['vx'] = -abs($b['vx']); }
        if ($b['y'] - $r <= 0) { $b['y'] = $r; $b['vy'] = abs($b['vy']); }

        // Barre : l'angle dépend de l'endroit touché
        if ($b['vy'] > 0 && $ay + $r <= self::BARRE_Y && $b['y'] + $r >= self::BARRE_Y
            && $b['x'] + $r >= $e['barre'] && $b['x'] - $r <= $e['barre'] + self::BARRE_L) {
            $zone = max(0, min(3, intdiv(($b['x'] - $e['barre']) * 4, self::BARRE_L)));
            $b['vx'] = [-4, -2, 2, 4][$zone];
            $b['vy'] = -3;
            $b['y'] = self::BARRE_Y - $r;
            $rebond = true;
        }

        // Briques (une seule par image et par balle)
        $g = $this->geometrie();
        foreach ($e['matrice'] as $l => $rangee) {
            foreach ($rangee as $c => $brique) {
                $bx = $g['x0'] + $c * $g['pasX'];
                $by = $g['y0'] + $l * $g['pasY'];
                if ($brique > 0
                    && $b['x'] + $r >= $bx && $b['x'] - $r <= $bx + $g['largeur']
                    && $b['y'] + $r >= $by && $b['y'] - $r <= $by + $g['hauteur']) {
                    $this->collision($e, $l, $c);

                    // Rebond selon la face touchée, puis la balle ressort de la brique
                    if ($ay + $r < $by) {                       // dessus
                        $b['vy'] = -abs($b['vy']);
                        $b['y'] = $by - $r - 1;
                    } elseif ($ay - $r > $by + $g['hauteur']) { // dessous
                        $b['vy'] = abs($b['vy']);
                        $b['y'] = $by + $g['hauteur'] + $r + 1;
                    } elseif ($ax < $bx + $g['largeur'] / 2) {  // côté gauche
                        $b['vx'] = -abs($b['vx']);
                        $b['x'] = $bx - $r - 1;
                    } else {                                    // côté droit
                        $b['vx'] = abs($b['vx']);
                        $b['x'] = $bx + $g['largeur'] + $r + 1;
                    }
                    break 2;
                }
            }
        }

        $e['balles'][$i] = $b;
        return $rebond;
    }
}