<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/*
 |--------------------------------------------------------------------------
 | Démineur de la grotte
 |--------------------------------------------------------------------------
 | Routes de la page (déjà présentes) :
 |   demineur          -> Demineur::index
 |   demineur/tableau  -> Demineur::init_matrice
 |
 | Route optionnelle pour l'enregistrement des événements en POST :
 |   $routes->post('demineur/evenement', 'Demineur::enregistrerEvenement');
 |
 | Sans cette route, le JS utilise automatiquement les endpoints GET déjà routés :
 |   demineur/tableau?evenement=n
 |   demineur/tableau?sauvegarde=<json>
 |   demineur/tableau?verifier_codes=1&codes[]=...&etat=<json>
 |   demineur?nouvelle=1
 |
 | Sessions :
 |   Demineur::SESSION_EVENTS       pile des MALUS (0..4), un par mine explosée
 |   Demineur::SESSION_BONUS        pile des BONUS (0..4), un par drapeau bien placé,
 |                                  compté quand sa section est terminée
 |   Demineur::SESSION_JEU          grille + sections + paramètres du puzzle
 |   Demineur::SESSION_PROGRESSION  cases révélées / drapeaux / drapeaux à bonus /
 |                                  erreurs / chrono / saisie
 |
 | Les codes ne sont pas stockés en clair dans la session : ils sont recalculés
 | à partir des mines de chaque section, de la valeur de sa case centrale et
 | des erreurs commises dans la section.
 */
class Demineur extends BaseController
{
    public const SESSION_EVENTS      = 'demineur_events';
    public const SESSION_BONUS       = 'demineur_bonus';
    public const SESSION_JEU         = 'demineur_jeu';
    public const SESSION_PROGRESSION = 'demineur_progression';

    private const TAILLE         = 5;
    private const X_CELLULE      = 4;
    private const Y_CELLULE      = 3;
    private const DIFFICULTE     = 4;
    private const NB_SECTIONS    = self::X_CELLULE * self::Y_CELLULE;
    private const TYPES_SECTIONS = 4;
    private const VERSION_JEU    = 5;

    // Doit rester synchronisé avec codeSection() dans _script.php.
    private const CODE_MULT_MINES   = 97;
    private const CODE_MULT_INDEX   = 61;
    private const CODE_MULT_CENTRE  = 43;
    private const CODE_MULT_ERREURS = 29;
    private const CODE_BASE         = 7;
    private const CODE_MOD          = 1000;

    /** @var array<string, mixed> */
    protected array $data = [];

    /**
     * Alias de la page de jeu (route /demineur).
     */
    public function index(): string|ResponseInterface
    {
        return $this->init_matrice();
    }

    /**
     * Génère ou reprend une partie, et sert de point d'entrée aux endpoints GET.
     */
    public function init_matrice(): string|ResponseInterface
    {
        if ($this->request->getGet('nouvelle') !== null) {
            $this->reinitialiserPartie();
        }

        if ($this->request->getGet('sauvegarde') !== null) {
            return $this->sauvegarderProgression();
        }

        if ($this->request->getGet('verifier_codes') !== null) {
            return $this->verifierCodes();
        }

        $evenement = $this->request->getGet('evenement');
        if ($evenement !== null) {
            return $this->ajouterEvenements(is_numeric($evenement) ? (int) $evenement : 1);
        }

        $jeu         = $this->chargerOuCreerJeu();
        $progression = $this->chargerProgression($jeu);

        $this->data = [
            'matrice_grille'     => $jeu['grille'],
            'matrice_taille'     => self::TAILLE,
            'matrice_x_cellule'  => self::X_CELLULE,
            'matrice_y_cellule'  => self::Y_CELLULE,
            'matrice_difficulte' => self::DIFFICULTE,
            'matrice_nb_mine'    => $jeu['mines'],
            'matrice_largeur'    => $jeu['largeur'],
            'matrice_hauteur'    => $jeu['hauteur'],
            'sections'           => $jeu['sections'],
            'progression'        => $progression,
            'jeu_id'             => $jeu['id'],
            'nb_sections'        => self::NB_SECTIONS,
            'nb_types'           => self::TYPES_SECTIONS,
            'taille_section'     => self::TAILLE,
            'code_params'        => [
                'mines'   => self::CODE_MULT_MINES,
                'index'   => self::CODE_MULT_INDEX,
                'centre'  => self::CODE_MULT_CENTRE,
                'erreurs' => self::CODE_MULT_ERREURS,
                'base'    => self::CODE_BASE,
                'mod'     => self::CODE_MOD,
            ],
        ];

        return view('demineur/tableau_demineur', $this->data);
    }

    /**
     * Enregistre un ou plusieurs événements (route POST optionnelle).
     */
    public function enregistrerEvenement(): ResponseInterface
    {
        $payload = [];

        try {
            $payload = $this->request->getJSON(true) ?? [];
        } catch (\Throwable) {
            // Corps JSON invalide : on utilisera la valeur par défaut.
        }

        $nombre = 1;
        if (is_array($payload) && isset($payload['nombre']) && is_numeric($payload['nombre'])) {
            $nombre = (int) $payload['nombre'];
        }

        return $this->ajouterEvenements($nombre);
    }

    /**
     * Ajoute de 1 à 20 événements (nombres de 0 à 4) à la pile de session.
     */
    private function ajouterEvenements(int $nombre): ResponseInterface
    {
        $nombre = max(1, min($nombre, 20));

        $session = session();
        $pile    = $session->get(self::SESSION_EVENTS);

        if (! is_array($pile)) {
            $pile = [];
        }

        $nouveaux = [];
        for ($i = 0; $i < $nombre; $i++) {
            $evenement  = random_int(0, 4);
            $pile[]     = $evenement;
            $nouveaux[] = $evenement;
        }

        $session->set(self::SESSION_EVENTS, $pile);

        return $this->reponseJson([
            'ok'     => true,
            'events' => $nouveaux,
            'total'  => count($pile),
        ]);
    }

    /**
     * Sauvegarde la progression envoyée par le navigateur.
     */
    private function sauvegarderProgression(): ResponseInterface
    {
        $jeu = session()->get(self::SESSION_JEU);

        if (! is_array($jeu) || (int) ($jeu['version'] ?? 0) !== self::VERSION_JEU) {
            return $this->reponseJson([
                'ok'      => false,
                'message' => 'Aucune partie en cours.',
            ], 409);
        }

        $progression = $this->normaliserProgression($this->request->getGet('sauvegarde'), $jeu);

        if ($progression === null) {
            return $this->reponseJson([
                'ok'      => false,
                'message' => 'Sauvegarde invalide.',
            ], 400);
        }

        session()->set(self::SESSION_PROGRESSION, $progression);
        $this->synchroniserBonus($jeu, $progression);

        return $this->reponseJson([
            'ok'         => true,
            'sauvegarde' => $progression['maj'],
        ]);
    }

    /**
     * Vérifie les 4 codes une fois les 12 sections complètes.
     */
    private function verifierCodes(): ResponseInterface
    {
        $jeu = session()->get(self::SESSION_JEU);

        if (! is_array($jeu) || (int) ($jeu['version'] ?? 0) !== self::VERSION_JEU) {
            return $this->reponseJson([
                'ok'      => false,
                'message' => 'La partie a expiré. Recharge la page.',
            ], 409);
        }

        $progression = $this->normaliserProgression($this->request->getGet('etat'), $jeu);

        if ($progression === null) {
            return $this->reponseJson([
                'ok'      => false,
                'message' => 'État de partie invalide.',
            ], 400);
        }

        session()->set(self::SESSION_PROGRESSION, $progression);
        $this->synchroniserBonus($jeu, $progression);

        if (! $this->toutesSectionsCompletees($jeu, $progression['r'])) {
            return $this->reponseJson([
                'ok'      => false,
                'corrects'=> [false, false, false, false],
                'message' => 'Complète les 12 sections avant de valider les codes.',
            ]);
        }

        $codes = $this->request->getGet('codes');

        if (! is_array($codes) || count($codes) !== self::TYPES_SECTIONS) {
            return $this->reponseJson([
                'ok'      => false,
                'corrects'=> [false, false, false, false],
                'message' => 'Il faut saisir les 4 codes.',
            ]);
        }

        $codes  = array_values($codes);
        $saisis = [];

        foreach ($codes as $code) {
            $code = is_string($code) ? trim($code) : '';

            if (! preg_match('/^\d{9}$/', $code)) {
                return $this->reponseJson([
                    'ok'      => false,
                    'corrects'=> [false, false, false, false],
                    'message' => 'Chaque code doit contenir exactement 9 chiffres.',
                ]);
            }

            $saisis[] = $code;
        }

        $attendus = $this->codesAttendus($jeu, $progression['e']);
        $corrects = [];
        $tous     = true;

        for ($i = 0; $i < self::TYPES_SECTIONS; $i++) {
            $correct = hash_equals((string) $attendus[$i + 1], $saisis[$i]);
            $corrects[] = $correct;
            $tous = $tous && $correct;
        }

        if (! $tous) {
            $nombreCorrects = count(array_filter($corrects));

            return $this->reponseJson([
                'ok'      => false,
                'corrects'=> $corrects,
                'message' => $nombreCorrects > 0
                    ? $nombreCorrects . ' code(s) correct(s) sur 4. Les fissures apparaissent…'
                    : 'Les 4 codes ne sont pas dans le bon ordre.',
            ]);
        }

        return $this->reponseJson([
            'ok'      => true,
            'corrects'=> [true, true, true, true],
            'message' => 'Codes validés.',
        ]);
    }

    /**
     * Charge la partie en session, ou en crée une nouvelle.
     *
     * @return array<string, mixed>
     */
    private function chargerOuCreerJeu(): array
    {
        $jeu = session()->get(self::SESSION_JEU);

        if (is_array($jeu)
            && isset($jeu['version'], $jeu['id'], $jeu['grille'], $jeu['sections'], $jeu['largeur'], $jeu['hauteur'], $jeu['mines'])
            && (int) $jeu['version'] === self::VERSION_JEU
            && count($jeu['sections']) === self::NB_SECTIONS
        ) {
            return $jeu;
        }

        $jeu = $this->creerJeu();
        session()->set(self::SESSION_JEU, $jeu);
        session()->remove(self::SESSION_PROGRESSION);

        return $jeu;
    }

    /**
     * @return array<string, mixed>
     */
    private function creerJeu(): array
    {
        $largeur = self::TAILLE * self::X_CELLULE; // 20
        $hauteur = self::TAILLE * self::Y_CELLULE; // 15
        $nbMines = intdiv($largeur * $hauteur, self::DIFFICULTE); // 75

        $grille = $this->genererGrille($largeur, $hauteur, $nbMines);
        $types  = $this->genererTypesSections();

        $sections = [];

        for ($sy = 0; $sy < self::Y_CELLULE; $sy++) {
            for ($sx = 0; $sx < self::X_CELLULE; $sx++) {
                $index = $sy * self::X_CELLULE + $sx;
                $mines = 0;

                for ($x = $sx * self::TAILLE; $x < ($sx + 1) * self::TAILLE; $x++) {
                    for ($y = $sy * self::TAILLE; $y < ($sy + 1) * self::TAILLE; $y++) {
                        if ($grille[$x][$y] === -1) {
                            $mines++;
                        }
                    }
                }

                $centreX = $sx * self::TAILLE + intdiv(self::TAILLE, 2);
                $centreY = $sy * self::TAILLE + intdiv(self::TAILLE, 2);
                $centre  = $grille[$centreX][$centreY] === -1 ? 9 : (int) $grille[$centreX][$centreY];

                $sections[] = [
                    'index'         => $index,
                    'x'             => $sx * self::TAILLE,
                    'y'             => $sy * self::TAILLE,
                    'type'          => $types[$index],
                    'mines'         => $mines,
                    'centre_valeur' => $centre,
                ];
            }
        }

        return [
            'version'  => self::VERSION_JEU,
            'id'       => bin2hex(random_bytes(8)),
            'grille'   => $grille,
            'largeur'  => $largeur,
            'hauteur'  => $hauteur,
            'mines'    => $nbMines,
            'sections' => $sections,
            'cree_le'  => time(),
        ];
    }

    /**
     * 4 types, chacun présent exactement 3 fois parmi les 12 sections.
     * Deux sections d'un même type ne peuvent pas se toucher, même en diagonale.
     *
     * @return list<int>
     */
    private function genererTypesSections(): array
    {
        $grille   = array_fill(0, self::NB_SECTIONS, 0);
        $restants = array_fill(1, self::TYPES_SECTIONS, intdiv(self::NB_SECTIONS, self::TYPES_SECTIONS));

        if ($this->placerTypes(0, $grille, $restants)) {
            return $grille;
        }

        // Disposition de secours valide (aucun contact orthogonal ni diagonal).
        return [1, 2, 3, 4, 3, 4, 1, 2, 1, 2, 3, 4];
    }

    /**
     * @param list<int>          $grille
     * @param array<int, int>    $restants
     */
    private function placerTypes(int $position, array &$grille, array &$restants): bool
    {
        if ($position === self::NB_SECTIONS) {
            return true;
        }

        $types = range(1, self::TYPES_SECTIONS);
        shuffle($types);

        $x = $position % self::X_CELLULE;
        $y = intdiv($position, self::X_CELLULE);

        foreach ($types as $type) {
            if (($restants[$type] ?? 0) <= 0) {
                continue;
            }

            if ($this->typeVoisinInterdit($grille, $x, $y, $type)) {
                continue;
            }

            $grille[$position] = $type;
            $restants[$type]--;

            if ($this->placerTypes($position + 1, $grille, $restants)) {
                return true;
            }

            $restants[$type]++;
            $grille[$position] = 0;
        }

        return false;
    }

    /**
     * @param list<int> $grille
     */
    private function typeVoisinInterdit(array $grille, int $x, int $y, int $type): bool
    {
        for ($dx = -1; $dx <= 1; $dx++) {
            for ($dy = -1; $dy <= 1; $dy++) {
                if ($dx === 0 && $dy === 0) {
                    continue;
                }

                $nx = $x + $dx;
                $ny = $y + $dy;

                if ($nx < 0 || $nx >= self::X_CELLULE || $ny < 0 || $ny >= self::Y_CELLULE) {
                    continue;
                }

                $voisin = $ny * self::X_CELLULE + $nx;

                if (($grille[$voisin] ?? 0) === $type) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Code de 3 chiffres d'une section : mines + position + valeur centrale + erreurs.
     */
    private function codeSection(array $section, int $erreurs): string
    {
        $erreurs = max(0, min(999, $erreurs));

        $valeur = (
            (int) $section['mines'] * self::CODE_MULT_MINES
            + (int) $section['index'] * self::CODE_MULT_INDEX
            + (int) $section['centre_valeur'] * self::CODE_MULT_CENTRE
            + $erreurs * self::CODE_MULT_ERREURS
            + self::CODE_BASE
        ) % self::CODE_MOD;

        return str_pad((string) $valeur, 3, '0', STR_PAD_LEFT);
    }

    /**
     * @param array<int, int> $erreurs
     *
     * @return array<int, string>
     */
    private function codesAttendus(array $jeu, array $erreurs): array
    {
        $codes = array_fill(1, self::TYPES_SECTIONS, '');

        foreach ($jeu['sections'] as $section) {
            $type = (int) $section['type'];
            $index = (int) $section['index'];

            $codes[$type] .= $this->codeSection($section, (int) ($erreurs[$index] ?? 0));
        }

        return $codes;
    }

    /**
     * Valide et normalise une progression reçue ou stockée.
     *
     * @param mixed $data
     *
     * @return array<string, mixed>|null
     */
    private function normaliserProgression($data, array $jeu): ?array
    {
        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (! is_array($data)) {
            return null;
        }

        $id = $data['i'] ?? null;
        if (! is_string($id) || ! hash_equals((string) $jeu['id'], $id)) {
            return null;
        }

        $total  = (int) $jeu['largeur'] * (int) $jeu['hauteur'];
        $octets = intdiv($total + 7, 8);
        $bits   = [];

        foreach (['r', 'd', 'a'] as $cle) {
            $valeur = $data[$cle] ?? null;

            if (! is_string($valeur)) {
                return null;
            }

            $decode = base64_decode($valeur, true);

            if ($decode === false || strlen($decode) !== $octets) {
                return null;
            }

            $bits[$cle] = base64_encode($decode);
        }

        $chrono = isset($data['t']) && is_numeric($data['t']) ? (int) $data['t'] : 0;
        $chrono = max(0, min($chrono, 604800));

        $codes = [];
        $saisis = is_array($data['c'] ?? null) ? array_values($data['c']) : [];

        for ($i = 0; $i < self::TYPES_SECTIONS; $i++) {
            $code = $saisis[$i] ?? '';
            $code = is_string($code) ? preg_replace('/\D/', '', $code) : '';
            $codes[] = substr((string) $code, 0, 9);
        }

        $erreurs = [];
        $brutes  = is_array($data['e'] ?? null) ? array_values($data['e']) : [];

        for ($i = 0; $i < self::NB_SECTIONS; $i++) {
            $valeur = $brutes[$i] ?? 0;
            $erreurs[] = is_numeric($valeur) ? max(0, min(999, (int) $valeur)) : 0;
        }

        $derniereCase = isset($data['p']) && is_numeric($data['p']) ? (int) $data['p'] : 0;
        $derniereCase = max(0, min($total - 1, $derniereCase));

        return [
            'i'   => $id,
            'r'   => $bits['r'],
            'd'   => $bits['d'],
            'a'   => $bits['a'],
            't'   => $chrono,
            'c'   => $codes,
            'e'   => $erreurs,
            'p'   => $derniereCase,
            'maj' => time(),
        ];
    }

    /**
     * Vérifie que toutes les cases sans mine des 12 sections sont révélées.
     */
    private function toutesSectionsCompletees(array $jeu, string $revelees): bool
    {
        $octets = base64_decode($revelees, true);

        if ($octets === false) {
            return false;
        }

        foreach ($jeu['sections'] as $section) {
            if (! $this->sectionCompletee($jeu, $section, $octets)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param string $revelees champ de bits décodé
     */
    private function sectionCompletee(array $jeu, array $section, string $revelees): bool
    {
        $largeur = (int) $jeu['largeur'];

        for ($dx = 0; $dx < self::TAILLE; $dx++) {
            for ($dy = 0; $dy < self::TAILLE; $dy++) {
                $x = (int) $section['x'] + $dx;
                $y = (int) $section['y'] + $dy;

                if (($jeu['grille'][$x][$y] ?? 0) === -1) {
                    continue;
                }

                if (! $this->bitActif($revelees, $y * $largeur + $x)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function bitActif(string $octets, int $index): bool
    {
        return ((ord($octets[intdiv($index, 8)]) >> ($index % 8)) & 1) === 1;
    }

    /**
     * Nombre de bonus mérités : drapeaux posés sur une mine avant la fin de sa
     * section, toujours en place, dans une section terminée.
     *
     * @param array<string, mixed> $progression progression normalisée
     */
    private function compterBonus(array $jeu, array $progression): int
    {
        $revelees  = (string) base64_decode($progression['r'], true);
        $drapeaux  = (string) base64_decode($progression['d'], true);
        $eligibles = (string) base64_decode($progression['a'], true);
        $largeur   = (int) $jeu['largeur'];
        $bonus     = 0;

        foreach ($jeu['sections'] as $section) {
            if (! $this->sectionCompletee($jeu, $section, $revelees)) {
                continue;
            }

            for ($dx = 0; $dx < self::TAILLE; $dx++) {
                for ($dy = 0; $dy < self::TAILLE; $dy++) {
                    $x     = (int) $section['x'] + $dx;
                    $y     = (int) $section['y'] + $dy;
                    $index = $y * $largeur + $x;

                    if ($jeu['grille'][$x][$y] === -1
                        && $this->bitActif($drapeaux, $index)
                        && $this->bitActif($eligibles, $index)
                    ) {
                        $bonus++;
                    }
                }
            }
        }

        return $bonus;
    }

    /**
     * Empile ou dépile les bonus pour suivre la partie en cours. Le compteur
     * $jeu['bonus'] évite de compter deux fois ; les bonus des parties
     * précédentes restent dans la pile, comme les malus.
     *
     * @param array<string, mixed> $progression
     */
    private function synchroniserBonus(array $jeu, array $progression): void
    {
        $deja  = (int) ($jeu['bonus'] ?? 0);
        $cible = $this->compterBonus($jeu, $progression);

        if ($cible === $deja) {
            return;
        }

        $session = session();
        $pile    = $session->get(self::SESSION_BONUS);

        if (! is_array($pile)) {
            $pile = [];
        }

        for ($i = $deja; $i < $cible; $i++) {
            $pile[] = random_int(0, 4);
        }

        for ($i = $cible; $i < $deja; $i++) {
            array_pop($pile);
        }

        $jeu['bonus'] = $cible;
        $session->set(self::SESSION_BONUS, $pile);
        $session->set(self::SESSION_JEU, $jeu);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function chargerProgression(array $jeu): ?array
    {
        $progression = session()->get(self::SESSION_PROGRESSION);

        if ($progression === null) {
            return null;
        }

        $normalisee = $this->normaliserProgression($progression, $jeu);

        if ($normalisee === null) {
            session()->remove(self::SESSION_PROGRESSION);
        }

        return $normalisee;
    }

    private function reinitialiserPartie(): void
    {
        $session = session();
        $session->remove(self::SESSION_JEU);
        $session->remove(self::SESSION_PROGRESSION);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function reponseJson(array $data, int $status = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setHeader('Cache-Control', 'no-store, max-age=0')
            ->setJSON($data);
    }

    /**
     * Construit la matrice [x][y] : -1 = mine, 0..8 = nombre de mines voisines.
     *
     * Le bloc 2x2 du coin haut-gauche est interdit aux mines afin de garantir
     * que la première case révélée (0,0) vaut 0.
     *
     * @return array<int, array<int, int>>
     */
    private function genererGrille(int $largeur, int $hauteur, int $nbMines): array
    {
        $grille = array_fill(0, $largeur, array_fill(0, $hauteur, 0));

        $interdits = [
            '0,0' => true,
            '1,0' => true,
            '0,1' => true,
            '1,1' => true,
        ];

        $candidats = [];
        for ($x = 0; $x < $largeur; $x++) {
            for ($y = 0; $y < $hauteur; $y++) {
                if (! isset($interdits[$x . ',' . $y])) {
                    $candidats[] = [$x, $y];
                }
            }
        }

        shuffle($candidats);
        $nbMines = min($nbMines, count($candidats));

        foreach (array_slice($candidats, 0, $nbMines) as [$x, $y]) {
            $grille[$x][$y] = -1;
        }

        for ($x = 0; $x < $largeur; $x++) {
            for ($y = 0; $y < $hauteur; $y++) {
                if ($grille[$x][$y] === -1) {
                    continue;
                }

                $compteur = 0;
                for ($dx = -1; $dx <= 1; $dx++) {
                    for ($dy = -1; $dy <= 1; $dy++) {
                        if ($dx === 0 && $dy === 0) {
                            continue;
                        }

                        $vx = $x + $dx;
                        $vy = $y + $dy;

                        if (isset($grille[$vx][$vy]) && $grille[$vx][$vy] === -1) {
                            $compteur++;
                        }
                    }
                }

                $grille[$x][$y] = $compteur;
            }
        }

        return $grille;
    }
}
