<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vendeur extends Model
{
        protected $table = 'Vendeurs';
        protected $fillable = [
            'nom',
            'email',
            'role',
            'mot_de_passe',
            'adresse',
            'telephone',
    ];
    use HasFactory;
}
