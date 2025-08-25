<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\CodeVerification;
use App\Models\User;

use App\Models\client;
use Illuminate\Http\Request;

class CodeController extends Controller
{
    public function envoyerCode(Request $request)
{
    $request->validate(['email' => 'required|email']);

    // Rechercher d'abord dans la table client
    $usere = client::where('email', $request->email)->first();

    // Si non trouvé, rechercher dans la table vendeur
    if (!$usere) {
        $usere = vendeur::where('email', $request->email)->first();
    }

    // Si toujours pas trouvé, retourner une erreur
    if (!$usere) {
        return back()->with('error', 'Adresse e-mail non trouvée.');
    }

    // Générer un code de vérification
    $code = rand(100000, 999999);
    session(['code_verification' => $code]);

    // Envoyer le mail
    Mail::to($usere->email)->send(new CodeVerification($code));

    return back()->with('success', 'Code envoyé à votre adresse e-mail.');
}

}
