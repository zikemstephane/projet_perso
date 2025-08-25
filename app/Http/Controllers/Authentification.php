<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Notifications\CodeVerification;
use Cron\MonthField;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\client;
use App\Models\product;
use App\Models\vendeur;
use App\Models\Favoris;
use App\Models\commandes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class Authentification extends Controller
{
    public function inscription()
    {
        return view('register');
    }

    public function connexion()
    {
        return view('login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'email' => 'required|string|email',
            'role' => 'required|string|in:client,vendeur',
            'password' => 'required|string|confirmed',
            'adresse' => 'required|string',
            'telephone' => 'required|numeric',
        ]);

        // Vérifier que l'email n'existe ni dans la table client, ni dans vendeur
        $email = $request->email;

        $dejaClient = Client::where('email', $email)->exists();
        $dejaVendeur = Vendeur::where('email', $email)->exists();

        if ($dejaClient || $dejaVendeur) {
            return back()->withErrors(['email' => 'Cet email est déjà utilisé.'])->withInput();
        }


        if ($request->role === 'client') {
            $utilisateur = client::create([
                'nom' => $request->nom,
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->password),
                'adresse' => $request->adresse,
                'telephone' => $request->telephone,
            ]);

            session([
                'utilisateur_id' => $utilisateur->id,
                'utilisateur_nom' => $utilisateur->nom,
                'utilisateur_role' => 'client'
            ]);

            $produits = product::all();
            $favoris = Favoris::where('client_id', $utilisateur->id)->get();

            return view('dashbordclient', compact('produits', 'favoris'))
                ->with('message', "{$utilisateur->nom} enregistré avec succès en tant que client.");

        } elseif ($request->role === 'vendeur') {
            $utilisateur = vendeur::create([
                'nom' => $request->nom,
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->password),
                'adresse' => $request->adresse,
                'telephone' => $request->telephone,
            ]);
            $id_nom = session('utilisateur_id');
            $commandes = commandes::where('vendeur_id', $id_nom)->first();

            $parMois = DB::table('commandes')
                ->selectRaw('MONTH(created_at) as mois, YEAR(created_at) as annee')
                ->selectRaw("
                SUM(CASE WHEN statut IN ('confirmée', 'expédiée', 'livrée') THEN 1 ELSE 0 END) as total_validées,
                SUM(CASE WHEN statut = 'annulée' THEN 1 ELSE 0 END) as total_annulees
            ")
                ->groupByRaw('YEAR(created_at), MONTH(created_at)')
                ->orderByRaw('YEAR(created_at), MONTH(created_at)')
                ->get();

            session([
                'utilisateur_id' => $utilisateur->id,
                'utilisateur_nom' => $utilisateur->nom,
                'utilisateur_role' => 'vendeur'
            ]);

            $moisActuel = Carbon::now()->month;
            $anneeActuelle = Carbon::now()->day;
            $somme = 0;
            $vente = commandes::where('vendeur_id', $utilisateur->id)
                ->whereMonth('created_at', $moisActuel)
                ->whereDay('created_at', $anneeActuelle)
                ->with('statut', 'confirmée')
                ->with('statut', 'expédiée')
                ->get();

            foreach ($vente as $item) {
                $somme += $item->montant_total;
            }

            return view('dashbordVendeur', compact('commades', 'parMois', 'somme'))
                ->with('message', "{$utilisateur->nom} enregistré avec succès en tant que vendeur.");
        }

        return back()->withErrors('Rôle invalide.');
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]); 

        $client = client::where('email', $request->email)->first();
        if ($client && Hash::check($request->password, $client->mot_de_passe)) {
            session([
                'utilisateur_nom' => $client->nom,
                'utilisateur_id' => $client->id,
                'utilisateur_role' => $client->role,
            ]);
            return redirect()->route('client.dashboard')->with('message', "Bienvenue, {$client->nom} !");
        }

        $vendeur = vendeur::where('email', $request->email)->first();
        if ($vendeur && Hash::check($request->password, $vendeur->mot_de_passe)) {
            session([
                'utilisateur_nom' => $vendeur->nom,
                'utilisateur_id' => $vendeur->id,
                'utilisateur_role' => $vendeur->role,
            ]);
            $commandese = 0;
            $id_nom = session('utilisateur_id');
            $commandes = commandes::where('vendeur_id', $id_nom)->get();

            $commandese = Commandes::where('vendeur_id', $id_nom)
                        ->where('statut','en attente')
                        ->whereDate('created_at', today())
                        ->selectRaw('DAY(created_at) as day, COUNT(*) as total')
                        ->count();

            $parMois = DB::table('orders')
                ->where('vendeur_id',$id_nom)
                ->selectRaw('MONTH(created_at) as mois, YEAR(created_at) as annee')
                ->selectRaw("
                    SUM(CASE WHEN statut = 'livrée' THEN 1 ELSE 0 END) as total_livrées,
                    SUM(CASE WHEN statut = 'confirmée' THEN 1 ELSE 0 END) as total_confirmées,
                    SUM(CASE WHEN statut = 'expédiée' THEN 1 ELSE 0 END) as total_expédiée,
                    SUM(CASE WHEN statut = 'annulée' THEN 1 ELSE 0 END) as total_annulees
                    ")
                ->groupByRaw('YEAR(created_at), MONTH(created_at)')
                ->orderByRaw('YEAR(created_at), MONTH(created_at)')
                ->get();

            $moisActuel = Carbon::now()->month;
            $anneeActuelle = Carbon::now()->day;
            $somme = 0;
            $vente = commandes::where('vendeur_id', $vendeur->id)
                ->whereMonth('created_at', $moisActuel)
                ->whereDay('created_at', $anneeActuelle)
                ->whereIn('statut', ['confirmée', 'expédiée'])
                ->get();

            foreach ($vente as $item) {
                $somme += $item->montant_total;
            }

            return view('dashbordVendeur', compact('commandes', 'parMois', 'somme','commandese'))->with('message', "Bienvenue, {$vendeur->nom} !");
        }

        return redirect()->back()->withErrors(['email' => 'Identifiants invalides.']);
    }


    public function ajouter_favorie(Request $request, $id)
    {
        $user_id = session('utilisateur_id');

        if (!$user_id) {
            return redirect()->back()->with('message', 'Vous devez être connecté pour ajouter un favori.');
        }

        $existe = Favoris::where('client_id', $user_id)
            ->where('produit_id', $id)
            ->first();

        if (!$existe) {
            Favoris::create([
                'client_id' => $user_id,
                'produit_id' => $id,
            ]);

            return redirect()->back()->with('message', 'Produit ajouté aux favoris !');
        } else {
            return redirect()->back()->with('message', 'Ce produit est déjà dans vos favoris.');
        }
    }

    public function supprimer_favorie(Request $request, $id)
    {
        $supprimer = Favoris::findOrFail($id);
        $supprimer->delete();
        return redirect()->back()->with('message', 'favorie supprimer avec success  !');
    }

    public function mot_de_passe(Request $request)
    {
        return view('mot_de_passe');
    }







    public function envoyerCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Rechercher l'utilisateur dans les deux tables
        $user = client::where('email', $request->email)->first();

        if (!$user) {
            $user = vendeur::where('email', $request->email)->first();
        }

        if (!$user) {
            return back()->with('error', 'Aucun utilisateur trouvé avec cet e-mail.');
        }

        // Générer le code
        $code = rand(100000, 999999);

        // Sauvegarder le code en base (assure-toi que la colonne existe dans ta table)
        $user->verification_code = $code;
        $user->save();

        // Envoyer la notification
        $user->notify(new CodeVerification($code));

        return back()->with('success', 'Un code de vérification a été envoyé à votre adresse e-mail.');
    }




}
