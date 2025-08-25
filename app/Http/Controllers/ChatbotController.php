<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    // Affiche la page de chat
    public function chatbox(Request $request)
    {
        return view('chatbot'); // Assure-toi d'avoir une vue resources/views/chatbot.blade.php
    }

    // Gère les messages du chatbot
public function handleMessage(Request $request)
{
    try {
        $userMessage = strtolower($request->input('message'));

        if (str_contains($userMessage, 'bonjour')) {
            $response = "👋 Bonjour ! Tapez 'produits', 'promos' ou 'stocks' pour explorer.";
        } elseif (str_contains($userMessage, 'produit') || str_contains($userMessage, 'article')) {
            $products = Product::inRandomOrder()->limit(3)->get();
            $response = $this->formatProducts($products, "🛍️ Voici quelques produits aléatoires :");
        } elseif (str_contains($userMessage, 'promo') || str_contains($userMessage, 'réduction')) {
            $products = Product::where('prix', '<', 50)->where('quantite', '>', 0)->get();
            $response = $products->isEmpty()
                ? "😢 Aucune promotion en ce moment."
                : $this->formatProducts($products, "🎉 Produits en promo :");
        } elseif (str_contains($userMessage, 'stock') || str_contains($userMessage, 'disponible')) {
            $products = Product::where('quantite', '>', 0)->get();
            $response = $products->isEmpty()
                ? "😕 Aucun produit disponible en stock."
                : $this->formatProducts($products, "📦 Produits en stock :");
        } elseif (str_contains($userMessage, 'rupture')) {
            $products = Product::where('quantite', '<=', 5)->get();
            $response = $products->isEmpty()
                ? "✅ Tous les produits sont bien approvisionnés."
                : $this->formatProducts($products, "⚠️ Produits bientôt en rupture :");
        } else {
            $response = "❌ Je n'ai pas compris. Essayez : 'produits', 'promos', 'stocks', 'rupture'.";
        }

        return response()->json(['response' => $response]);
        } catch (\Throwable $e) {
            \Log::error('Chatbot error: ' . $e->getMessage());
            return response()->json([
                'response' => "❌ Erreur interne : " . $e->getMessage()
            ], 500);
        }
}


    // Génère le HTML pour afficher les produits dans le chatbot
    private function formatProducts($products, $title = "🛍️ Produits :")
    {
        $html = "<div><strong>$title</strong><br>";

        foreach ($products as $product) {
            $imagePath = asset($product->image); // suppose que 'image' = 'images/xxx.jpg'

            $html .= "
                <div class='product' style='display: flex; gap: 10px; margin-top: 10px; background-color: #f8f9fa; padding: 10px; border-radius: 10px;'>
                    <img src='$imagePath' alt='{$product->nom}' style='width:60px; height:60px; object-fit:cover; border-radius:8px;'>
                    <div class='product-info'>
                        <div class='product-name' style='font-weight:500;'>{$product->nom}</div>
                        <div class='product-price' style='color:#4361ee; font-weight:600;'>{$product->prix}€</div>
                        <div style='margin-top:5px; font-size:0.85rem; color:#555;'>" . Str::limit($product->description, 50) . "</div>
                        <a href='/product/{$product->id}' style='display:inline-block; margin-top:5px; background:#4361ee; color:white; padding:5px 10px; border-radius:5px; text-decoration:none;'>Voir</a>
                    </div>
                </div>
            ";
        }

        $html .= "</div>";
        return $html;
    }
}
