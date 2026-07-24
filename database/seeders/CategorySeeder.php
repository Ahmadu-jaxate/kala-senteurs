<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Floraux', 'slug' => 'floraux', 'description' => 'Parfums aux notes florales'],
            ['nom' => 'Boisés', 'slug' => 'boises', 'description' => 'Parfums aux notes boisées'],
            ['nom' => 'Orientaux', 'slug' => 'orientaux', 'description' => 'Parfums aux notes chaudes et épicées'],
            ['nom' => 'Frais', 'slug' => 'frais', 'description' => 'Parfums légers et aquatiques'],
            ['nom' => 'Gourmands', 'slug' => 'gourmands', 'description' => 'Parfums aux notes sucrées'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}