<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Produits;
use App\Models\utilisateur;

class Favorie extends Model
{
        protected $fillable = [
            'client_id',
            'produit_id',
    ];


    use HasFactory;
}
