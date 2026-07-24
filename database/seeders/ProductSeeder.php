<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // FLORAUX
            [
                'category_id' => 1,
                'nom' => 'Shalimar Élixir',
                'slug' => 'shalimar-elixir',
                'marque' => 'Guerlain',
                'description' => 'Un chef-d\'œuvre intemporel inspiré du légendaire Shalimar. Un voyage olfactif entre Orient et Occident, alliant la fraîcheur des agrumes à la profondeur envoûtante de la vanille et du cuir.',
                'prix' => 89.90,
                'stock' => 20,
                'notes_tete' => 'Bergamote, Citron, Mandarine',
                'notes_coeur' => 'Iris, Rose, Jasmin, Patchouli',
                'notes_fond' => 'Vanille, Tonka, Encens, Cuir, Santal',
                'contenance' => '100ml',
            ],
            [
                'category_id' => 1,
                'nom' => 'Rose Impériale',
                'slug' => 'rose-imperiale',
                'marque' => 'Kala',
                'description' => 'Une rose majestueuse sublimée par des notes florales précieuses. Un parfum féminin et élégant qui célèbre la beauté intemporelle de la reine des fleurs.',
                'prix' => 59.90,
                'stock' => 25,
                'notes_tete' => 'Bergamote, Mandarine',
                'notes_coeur' => 'Rose de Damas, Pivoine, Ylang-Ylang',
                'notes_fond' => 'Musc blanc, Cèdre, Ambre',
                'contenance' => '50ml',
            ],

            // BOISÉS
            [
                'category_id' => 2,
                'nom' => 'Oud Royal Lattafa',
                'slug' => 'oud-royal-lattafa',
                'marque' => 'Lattafa',
                'description' => 'Un oud majestueux aux accents orientaux profonds. Inspiré des traditions parfumées du Moyen-Orient, ce parfum allie la richesse du bois d\'agar aux épices envoûtantes.',
                'prix' => 79.90,
                'stock' => 15,
                'notes_tete' => 'Safran, Noix de muscade, Lavande',
                'notes_coeur' => 'Oud, Rose, Patchouli',
                'notes_fond' => 'Oud, Ambre, Musc, Cèdre',
                'contenance' => '100ml',
            ],
            [
                'category_id' => 2,
                'nom' => 'Oud Mood Intense',
                'slug' => 'oud-mood-intense',
                'marque' => 'Lattafa',
                'description' => 'Une composition gourmande et orientale autour de l\'oud. Un mélange captivant de safran, caramel et oud qui laisse une trace inoubliable.',
                'prix' => 65.00,
                'stock' => 18,
                'notes_tete' => 'Safran, Cannelle, Noix de muscade',
                'notes_coeur' => 'Oud, Caramel, Santal, Suède',
                'notes_fond' => 'Ambre, Vanille, Musc',
                'contenance' => '75ml',
            ],
            [
                'category_id' => 2,
                'nom' => 'Opulent Oud',
                'slug' => 'opulent-oud',
                'marque' => 'Lattafa',
                'description' => 'Un oud opulent aux notes de safran et de rose. Une fragrance orientale boisée qui enveloppe la peau d\'un voile chaud et sensuel.',
                'prix' => 55.00,
                'stock' => 22,
                'notes_tete' => 'Safran, Cannelle',
                'notes_coeur' => 'Oud, Rose',
                'notes_fond' => 'Oud, Ambre, Cèdre',
                'contenance' => '50ml',
            ],

            // ORIENTAUX
            [
                'category_id' => 3,
                'nom' => 'Zicky Nuit Dorée',
                'slug' => 'zicky-nuit-doree',
                'marque' => 'Kala',
                'description' => 'Inspiré des grands classiques orientaux, ce parfum envoûtant marie les épices chaudes aux notes boisées précieuses. Idéal pour les soirées glamour.',
                'prix' => 85.00,
                'stock' => 12,
                'notes_tete' => 'Cardamome, Bergamote, Poivre rose',
                'notes_coeur' => 'Rose, Jasmin, Encens',
                'notes_fond' => 'Oud, Ambre, Musc, Vanille',
                'contenance' => '100ml',
            ],
            [
                'category_id' => 3,
                'nom' => 'Bade\'e Al Oud Glory',
                'slug' => 'badee-al-oud-glory',
                'marque' => 'Lattafa',
                'description' => 'Une fragrance orientale boisée d\'exception. Le safran et la lavande s\'ouvrent sur un cœur d\'oud et de patchouli, ancré dans une base musquée envoûtante.',
                'prix' => 49.90,
                'stock' => 30,
                'notes_tete' => 'Safran, Noix de muscade, Lavande',
                'notes_coeur' => 'Oud, Patchouli',
                'notes_fond' => 'Oud, Patchouli, Musc',
                'contenance' => '100ml',
            ],

            // FRAIS
            [
                'category_id' => 4,
                'nom' => 'Brise Méditerranée',
                'slug' => 'brise-mediterranee',
                'marque' => 'Kala',
                'description' => 'Une fragrance aquatique et lumineuse évoquant les côtes méditerranéennes. Légère et fraîche, elle accompagne parfaitement les journées ensoleillées.',
                'prix' => 45.00,
                'stock' => 35,
                'notes_tete' => 'Bergamote, Citron vert, Sel marin',
                'notes_coeur' => 'Lavande, Iris, Cédrat',
                'notes_fond' => 'Musc blanc, Ambre gris, Cèdre',
                'contenance' => '75ml',
            ],
            [
                'category_id' => 4,
                'nom' => 'Oudain Frais',
                'slug' => 'oudain-frais',
                'marque' => 'Lattafa',
                'description' => 'Une interprétation fraîche et moderne de l\'oud traditionnel. La cardamome et la menthe ouvrent ce parfum sur des notes boisées élégantes.',
                'prix' => 55.00,
                'stock' => 20,
                'notes_tete' => 'Cardamome, Menthe, Bergamote',
                'notes_coeur' => 'Notes boisées, Cannelle, Lavande, Fleur d\'oranger',
                'notes_fond' => 'Vanille, Fève tonka, Santal, Cèdre, Ambre gris',
                'contenance' => '100ml',
            ],

            // GOURMANDS
            [
                'category_id' => 5,
                'nom' => 'Eternal Oud Vanille',
                'slug' => 'eternal-oud-vanille',
                'marque' => 'Lattafa',
                'description' => 'Un gourmand oriental envoûtant aux notes de prune et de vanille. Une fragrance douce et sensuelle qui s\'enroule sur la peau comme un voile précieux.',
                'prix' => 69.90,
                'stock' => 18,
                'notes_tete' => 'Prune, Pamplemousse',
                'notes_coeur' => 'Héliotrope, Orchidée',
                'notes_fond' => 'Ambre, Benjoin, Vanille, Labdanum, Fève tonka, Oud',
                'contenance' => '100ml',
            ],
            [
                'category_id' => 5,
                'nom' => 'Caramel Oud Velours',
                'slug' => 'caramel-oud-velours',
                'marque' => 'Kala',
                'description' => 'Un mariage gourmand et oriental entre le caramel fondant et le bois d\'oud précieux. Une fragrance addictive et unique qui sublime chaque occasion.',
                'prix' => 59.90,
                'stock' => 22,
                'notes_tete' => 'Bergamote, Mandarine',
                'notes_coeur' => 'Caramel, Vanille, Oud',
                'notes_fond' => 'Musc, Praline, Ambre, Santal',
                'contenance' => '75ml',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}