<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\client;
use App\Models\commandes;
use App\Models\favoris;
use App\Models\product;
use App\Models\produits;

use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'produit' => 'required|string',
            'prix' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
            'quantite' => 'required|numeric'
        ]);

        $nom_vendeur = session('utilisateur_nom');
        $imagePath = $request->file('image')->store('images', 'public');
        $id_vendeur = vendeur::where('nom', $nom_vendeur)->first()->id;
        product::create([
            'nom' => $request->produit,
            'prix' => $request->prix,
            'image' => $imagePath,
            'description' => $request->description,
            'quantite' => $request->quantite,
            'vendeur_id' => $id_vendeur,
        ]);

        return redirect()->back()->with('success', 'Produit enregistré avec succès.');
    }

    public function creer(Request $request)
    {
        return view('admin');
    }
        public function profil(Request $request){
            $tout = client::where('nom', session('utilisateur_nom'))->get();
        if ($tout->isEmpty()) {
            return redirect()->back()->with('error', 'Aucun client trouvé.');
        }
        $client = $tout->first();
        $prod = commandes::where('client_id', session('utilisateur_id'))->count();
        $favo = favoris::where('client_id', session('utilisateur_id'))->count();
        return view('profil',compact('client','prod','favo'));
    }
}
