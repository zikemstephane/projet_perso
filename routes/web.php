<?php
use App\Http\Controllers\authentification;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CodeController;
use App\Http\Controllers\ResetPasswordController;

use App\Http\Controllers\vendeur;
use App\Models\commandes;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/dashbord', function () {
//    return view('welcome');
//});
//
Route::get('/', function () {return view('index'); })->name('admin');

Route::get('/connexion', [Authentification::class, 'inscription'])->name('registere');
Route::get('/inscription', [Authentification::class, 'connexion'])->name('logine');

Route::get('dashboardclient', [ArticleController::class, 'index'])->name('client.dashboard');

Route::get('/accueiler', function () {return view('admin');  });
Route::Post('/produits/{id}/add-cart', [ArticleController::class, 'addCart'])->name('produits.addCart');

Route::post('/register',[Authentification::class,'register'])->name('register');
Route::post('/dashbordClient', [Authentification::class, 'login'])->name('logout');
Route::post('/favorie/{id}', [Authentification::class, 'ajouter_favorie'])->name('ajouter.favori');
Route::delete('/delete/{id}', [Authentification::class, 'supprimer_favorie'])->name('supprimer.favori');
Route::get('/lister/{id}', [ArticleController::class, 'lister'])->name('produits.lister');
Route::get('/facture', function () {return view('AddCart');})->name('AddCart');
Route::delete('/cart/remove/{id}',[ArticleController::class,'remove',])->name('cart.remove');

Route::get('/mes-produits', [vendeur::class, 'produit_vendeur'])->name('client.vendeur');
#Route::resource('/produits', ArticleController::class);

Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
Route::get('/accueil/{id}/edit',  [ArticleController::class, 'edit'])->name('produits.edit');
Route::delete('destroy/{id}', [ArticleController::class, 'destroy'])->name('products.destroy');

Route::get('/produits/{id}/edit', [ArticleController::class, 'edit'])->name('produits.edit');
Route::get('/creer', [ProduitController::class, 'creer'])->name('product.create');
Route::get('dashboarV', [vendeur::class, 'vendeur'])->name('dashboardVendeur');
Route::put('/update/{id}', [ArticleController::class, 'update'])->name('produits.update');

Route::get('/client', [vendeur::class, 'client_vendeur'])->name('client');
Route::get('supprimer_commandes/{id}',[ArticleController::class, 'supprimer_commandes'])->name('commande.delete');

Route::post('/commander', [ArticleController::class, 'commander'])->name('commander.prod');
Route::get('/facture/download/{id}', [vendeur::class, 'download'])->name('facture.download');

Route::get('reset_password', [Authentification::class, 'mot_de_passe'])->name('reset_password');
#Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
#Route::get('produit',[ArticleController::class,'pro',])->name('pro.remove');


// Mot de passe oublié
Route::post('/commandes/{id}/{statut}', [vendeur::class, 'confirmer_commande'])->name('commandes.statut');
Route::get('/parametre',[vendeur::class, 'parametre'])->name('parametreVendeur');
// Réinitialisation

Route::post('/envoyer-code', [CodeController::class, 'envoyerCode'])->name('envoyer.code');
Route::get('/profil', [ProduitController::class, 'profil'])->name('profil');
Route::get('/chatbot', [ChatbotController::class, 'chatbox'])->name('chatbox');

