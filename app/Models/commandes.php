<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commandes extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'reference',
        'client_id',
        'produit_id',
        'vendeur_id',
        'quantite',
        'statut',
        'montant_total',
    ];
    public function vendeur()
    {
        return $this->belongsTo(Vendeur::class, 'vendeur_id');
    }
    public function produit()
    {
        return $this->belongsTo(product::class, 'produit_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'produit_id');
        // 'produit_id' est la clé étrangère dans 'commandes' qui référence 'produits'
    }
    public function client()
    {
        return $this->belongsTo(client::class, 'client_id');
    }
    public function statut()
    {
        return $this->belongsTo(commandes::class, 'statut_id');
    }

    use HasFactory;
}
