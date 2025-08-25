<?php

namespace App\Http\Controllers;
use App\Models\product;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\commandes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class vendeur extends Model
{
    public function produit_vendeur(Request $request)
    {
        $nom = session('utilisateur_nom');

        $vendeur_id = vendeur::where('nom', $nom)->first()->id;

        $produits = product::where('vendeur_id', $vendeur_id)->get();

        return view('prod_Admin', compact('produits'));
    }
    public function vendeur(Request $request)
    {
        return view('dashbordVendeur');
    }
    public function client_vendeur()
    {
        $nombre = 0;
        $id_vendeur = session('utilisateur_id');

        // Charger toutes les commandes du vendeur, en groupant par client
        $clients = Commandes::with(['client', 'produit'])
            ->where('vendeur_id', $id_vendeur)
            ->select('client_id') // on récupère uniquement les clients distincts
            ->groupBy('client_id')
            ->get();

        // Pour afficher le nombre de commandes d'un client, on doit le récupérer aussi
        foreach ($clients as $client) {
            $client->commandes_count = Commandes::where('client_id', $client->client_id)
                ->where('vendeur_id', $id_vendeur)
                ->count();
            if ($client->commandes_count >= 3) {
                $nombre += 1;
            }
        }

        $qte = $clients->count();

        return view('client_vendeur', compact('clients', 'nombre', 'qte'));

    }


    public function download($id)
    {
        // Récupérer la commande avec relations produit et client
        $commande = Commandes::with(['product', 'client'])->findOrFail($id);

        // Générer le PDF à partir de la vue 'facture'
        $pdf = Pdf::loadView('facture', compact('commande'));

        // Télécharger le PDF avec un nom personnalisé
        return $pdf->download('facture-' . $commande->reference . '.pdf');

        // Option : afficher dans le navigateur
        // return $pdf->stream('facture-' . $commande->reference . '.pdf');
    }

    public function confirmer_commande(Request $request, $id, $statut)
    {
        $statuts_valides = ['en attente', 'confirmée', 'expédiée', 'livrée', 'annulée'];

        if (!in_array($statut, $statuts_valides)) {
            return redirect()->back()->with('error', 'Statut invalide.');
        }

        $commande = commandes::findOrFail($id);

        $commande->statut = $statut;
        $commande->save();

        $message = match ($statut) {
            'confirmée' => 'La commande a été confirmée avec succès.',
            'expédiée' => 'La commande a été expédiée avec succès.',
            'annulée' => 'La commande a été annulée.',
            'livrée' => 'La commande a été marquée comme livrée.',
            default => 'Le statut de la commande a été mis à jour.'
        };

        return redirect()->route('dashboardVendeur')->with('success', $message);
    }


   /* public function statistiques()
    {
        $id = session('utilisateur_id');
        $parMois = commandes::selectRaw('MONTH(created_at) as mois, YEAR(created_at) as annee, COUNT(*) as total')
            ->where('vendeur_id',$id)
            ->whereIn('statut', ['expédiée', 'confirmé', 'livrée'])
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        return view('dashboardVendeur', compact('parMois'));
    }*/


    public function parametre(Request $request)
    {
        return view('parametreVendeur');
    }
}
