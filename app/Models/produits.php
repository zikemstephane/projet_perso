<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produits extends Model
{
    protected $fillable = [
        'nom',
        'prix',
        'image',
        'description',
        'quantite',
        'vendeur_id',
    ];

    use HasFactory;
}