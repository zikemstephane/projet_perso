<?php

namespace App\Http\Controllers;
use App\Models\Commande;

use Illuminate\Http\Request;

class Commandes extends Controller
{
    //
    public function supprimer_commandes(Request $request, $id)
    {
        $commande = Commandes::findorFail($id);
        $commande->delete();
        return redirect()->route('dashbordclient')->with('success', 'Commande supprimée avec succès.');
    }


}
