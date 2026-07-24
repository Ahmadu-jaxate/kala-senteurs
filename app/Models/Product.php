<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'nom', 'slug', 'description', 'marque',
        'prix', 'stock', 'image', 'notes_tete', 'notes_coeur',
        'notes_fond', 'contenance', 'actif'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}