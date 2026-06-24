<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'nazwa',
        'opis',
    ];

    // Jedna kategoria może mieć wiele książek
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}