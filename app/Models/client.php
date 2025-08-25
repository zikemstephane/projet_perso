<?php

namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class client extends Model
{
    protected $table = 'client';
    protected $fillable = [
            'nom',
            'email',
            'role',
            'mot_de_passe',
            'adresse',
            'telephone',
        ];
        use HasFactory,Notifiable;

}
