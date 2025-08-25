<?php

namespace App\Http\Controllers;
use App\Models\client;
use App\Models\commandes;
use App\Models\product;
use App\Models\utilisateur;
use Carbon\Carbon;
use Illuminate\Http\Request;


use App\Models\produits;
use App\Models\favoris;

class ArticleController extends Controller
{
    public function index()
    {
        $id_client = session('utilisateur_id');
        $nom_client = session('utilisateur_nom');
        $id_commandes = client::where('nom', $nom_client)->first()->id;
        $commandes = commandes::where('client_id', $id_commandes)->orderBy('created_at', 'desc')->get();
        $produits = product::where('quantite', '>', 0)->get();
        $favoris = Favoris::with('product')->where('client_id', $id_client)->get();

        return view('dashbordclient', compact('produits', 'favoris', 'commandes'))->with('message', "Bienvenue, $nom_client !");
    }


    public function destroy($id)
    {
        $produit = product::findOrFail($id);
        if (file_exists(public_path('storage/' . $produit->image))) {
            unlink(public_path('storage/' . $produit->image));
        }
        $produit->delete();
        return redirect()->back()->with('success', 'Produit supprimé.');
    }

    public function edit($id)
    {
        $produit = product::findOrFail($id);
        return view('editer', compact('produit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prix' => 'required|numeric',
            'description' => 'required',
            'image' => 'image|nullable',
            'quantite'=>'required|numeric'
        ]);

        $produit = product::findOrFail($id);
        $produit->nom = $request->nom;
        $produit->prix = $request->prix;
        $produit->description = $request->description;
        $produit->quantite = $request->quantite;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produits', 'public');
            $produit->image = $imagePath;
        }
        if($request->quantite < 0){
            redirect()->back()->with('success', 'vous ne pouvez pas ajouter un produit avec une quantite negative !');
        }
        else{
            $produit->save();
            return redirect()->route('client.vendeur')->with('success', 'Produit mis à jour.');
        }

    }

    public function lister($id)
    {
        $similarProducts = product::where('id', '!=', $id)->inRandomOrder()->take(4)->get();
        $produit = product::findOrFail($id);
        return view('infos', compact('produit', 'similarProducts'));
    }

    public function addCart(Request $request, $id)
    {
        $produit = product::findOrFail($id);
        $cart = session()->get('cart', []);
        $request->validate([
            'quantity' => 'required|numeric',
        ]);
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "image" => $produit->image,
                "nom" => $produit->nom,
                "prix" => $produit->prix,
                "quantity" => $request->quantity
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit ajouté au panier.');
    }

    public function commander(Request $request)
    {
        $now = Carbon::now();
        $jour = $now->day;
        $mois = $now->month;
        $annee = $now->year;
        $user_id = session('utilisateur_id');

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Votre panier est vide.');
        }

        $reference = '#' . $annee . '-' . $mois . '-' . $jour . '-' . $user_id . '-' . uniqid();
        $erreurs = [];
        foreach ($cart as $id => $item) {
            $produit = product::where('nom', $item['nom'])->first();

            if (!$produit) {
                $erreurs[] = "Produit non trouvé : " . $item['nom'];
                continue;
            }

            $recu = product::findOrFail($produit->id);
            if ($recu->quantite >= $item['quantity']) {
                $subtotal = $item['prix'] * $item['quantity'];

                Commandes::create([
                    'reference' => $reference,
                    'quantite' => $item['quantity'],
                    'montant_total' => $subtotal,
                    'client_id' => $user_id,
                    'produit_id' => $produit->id,
                    'vendeur_id' => $produit->vendeur_id,
                ]);

                $recu->quantite -= $item['quantity'];
                $recu->save();
            } else {
                $erreurs[] = "Quantité insuffisante pour le produit : " . $produit->nom .
                    " (stock actuel : {$recu->quantite}, demandé : {$item['quantity']})";
            }
        }

        if (empty($erreurs)) {
            session()->forget('cart');
            return redirect()->route('client.dashboard')
                ->with('success', 'Commande passée avec succès. Référence : ' . $reference);
        } else {
            return redirect()->route('client.dashboard')
                ->with('error', implode('<br>', $erreurs));
        }

    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit retiré du panier.');
    }

        public function supprimer_commandes(Request $request, $id)
    {
        $commande = Commandes::findorFail($id);
        $commande->delete();
        return redirect()->back()->with('success', 'Commande supprimée avec succès.');
    }
}
