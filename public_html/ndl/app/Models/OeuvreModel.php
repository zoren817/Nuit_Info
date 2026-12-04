<?php

namespace App\Models;

use CodeIgniter\Model;

class OeuvreModel extends Model
{
    protected $table         = 'oeuvres';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'categorie', 'slug', 'titre', 'artiste', 'logo', 'nature', 'accroche', 'description',
        'image', 'images', 'couleurs', 'sports', 'avantages',
        'prix', 'note', 'nb_avis', 'co2',
    ];

    // Décode automatiquement les colonnes JSON en tableaux PHP
    protected $afterFind = ['decodeJson'];

    protected function decodeJson(array $data): array
    {
        $decode = function (array $row) {
            foreach (['images', 'couleurs', 'sports', 'avantages'] as $col) {
                $row[$col] = json_decode($row[$col] ?? '[]', true) ?: [];
            }
            $row['nbAvis'] = $row['nb_avis'];   // compatibilité avec les vues existantes
            return $row;
        };

        if ($data['data'] === null) {
            return $data;
        }
        $data['data'] = $data['singleton'] ? $decode($data['data']) : array_map($decode, $data['data']);
        return $data;
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    public function voisines(int $id): array
    {
        return [
            'precedente' => $this->select('slug')->where('id <', $id)->orderBy('id', 'DESC')->first()['slug'] ?? null,
            'suivante'   => $this->select('slug')->where('id >', $id)->orderBy('id', 'ASC')->first()['slug'] ?? null,
        ];
    }
}