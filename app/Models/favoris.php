<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class favoris extends Model
{
    protected $table = 'favoris';
    protected $fillable = [
        'client_id',
        'produit_id',
    ];
    public function product()
    {
        return $this->belongsTo(product::class, 'produit_id'); // ⚠️ Assure-toi que la clé étrangère est bien product_id
    }
    use HasFactory;
}
