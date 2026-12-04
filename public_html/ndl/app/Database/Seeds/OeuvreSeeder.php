<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OeuvreSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('oeuvres')->truncate();   // on repart de zéro à chaque import

        foreach (glob(APPPATH . 'Data/oeuvres/*.json') as $file) {
            $p = json_decode(file_get_contents($file), true);
            if (! is_array($p)) {
                echo "JSON invalide : " . basename($file) . "\n";
                continue;
            }

            $models = collect($p['models'] ?? []);
            $images = $models->map(fn ($m) => data_get($m, 'medias.images.product.0.url'))
                             ->filter()->values();
            $co2    = data_get($p, 'climateImpactKgCO2e.total');

            $this->db->table('oeuvres')->insert([
                'categorie'   => data_get($p, 'categorie', 'ordinaire'),
                'slug'        => pathinfo($file, PATHINFO_FILENAME),
                'titre'       => data_get($p, 'webLabel', 'Œuvre sans titre'),
                'artiste'     => data_get($p, 'brandLabel'),
                'logo'        => data_get($p, 'brandLogoUrl'),
                'nature'      => data_get($p, 'natureLabel'),
                'accroche'    => data_get($p, 'catchline'),
                'description' => trim(strip_tags(data_get($p, 'description', ''))),
                'image'       => $images->first(),
                'images'      => json_encode($images->all()),
                'couleurs'    => json_encode(collect($p['availableColors'] ?? [])
                                    ->pluck('values.0.label')->filter()->unique()->values()->all()),
                'sports'      => json_encode(collect($p['sports'] ?? [])->pluck('sportLabel')->all()),
                'avantages'   => json_encode(collect($p['productBenefits'] ?? [])->map(fn ($b) => [
                                    'titre' => $b['productBenefitLabel'] ?? '',
                                    'texte' => $b['productBenefitValue'] ?? '',
                                 ])->all()),
                'prix'        => $models->flatMap(fn ($m) => $m['skus'] ?? [])->min('price'),
                'note'        => data_get($p, 'reviews.notation'),
                'nb_avis'     => data_get($p, 'reviews.count', 0),
                'co2'         => $co2 !== null ? round((float) $co2, 2) : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            echo "Importé : " . basename($file) . "\n";
        }
    }
}