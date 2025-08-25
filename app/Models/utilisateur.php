<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class utilisateur extends Model
{
    protected $table = 'utilisateur';
        protected $fillable = [
            'nom',
            'email',
            'role',
            'mot_de_passe',
    ];
    use HasFactory;
}
