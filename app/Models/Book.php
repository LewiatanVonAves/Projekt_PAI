<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'tytul',
        'autor',
        'rok_wydania',
        'status',
        'ocena',
        'opis',
    ];

    // Jedna książka należy do jednej kategorii
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}