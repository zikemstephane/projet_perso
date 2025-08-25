<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Client | MaBoutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        secondary: {
                            600: '#7c3aed',
                            700: '#6d28d9',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px rgba(0, 0, 0, 0.08)',
                        'hard': '0 4px 30px rgba(0, 0, 0, 0.15)',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .animate-bounce-in {
            animation: bounceIn 0.5s;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.95);
                opacity: 0;
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .smooth-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Navbar premium -->
    <header class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white shadow-hard">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="fas fa-store text-xl text-white"></i>
                </div>
                <h1 class="text-2xl font-bold tracking-tight">Mon Espace Client<span class="text-yellow-300">.</span></h1>
            </div>
            <nav class="flex items-center space-x-6">
                <div class="flex items-center space-x-2 bg-white/10 px-3 py-1 rounded-full">
                    <i class="fas fa-user-circle text-lg"></i>
                    <span class="font-medium">{{ session('utilisateur_nom') }}</span>
                </div>
                <a href="{{ route('profil') }}" class="hover:text-blue-200 transition-colors flex items-center group">
                    <i class="fas fa-user mr-2 group-hover:scale-110"></i>
                    <span class="hidden md:inline">Profil</span>
                </a>
                <a href="/facture" class="relative hover:text-blue-200 transition-colors flex items-center group">
                    <i class="fas fa-shopping-cart mr-2 group-hover:scale-110"></i>
                    <span class="hidden md:inline">Panier</span>
                    @if(session('panier_count'))
                        <span
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center animate-bounce">
                            {{ session('panier_count') }}
                        </span>
                    @endif
                </a>
                <a href="/inscription" class="hover:text-red-200 transition-colors flex items-center group">
                    <i class="fas fa-sign-out-alt mr-2 group-hover:scale-110"></i>
                    <span class="hidden md:inline">Déconnexion</span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Section Bienvenue avec carte animée -->
        <div
            class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 mb-10 shadow-soft border border-blue-100 transform transition-all hover:scale-[1.01]">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-blue-800 mb-2">Bienvenue sur votre espace client</h2>
                    <p class="text-blue-600 max-w-2xl">Découvrez nos nouveautés et profitez de nos meilleures offres
                        exclusives !</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center bg-white rounded-full px-4 py-2 shadow-sm">
                        <i class="fas fa-gift text-yellow-500 mr-2"></i>
                        <span class="text-sm font-medium">Votre solde fidélité: <span class="text-primary-600">1 500
                                pts</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages flash -->
        @if(session('message'))
            <div class="alert alert-success mb-6">
                {{ session('message') }}
            </div>
        @endif

        @if(session('success'))
            <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050">
                <div id="toastSuccess"
                    class="toast align-items-center text-white bg-green-500 border-0 rounded-lg shadow-hard show"
                    role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex items-center p-3">
                        <div class="toast-body flex items-center">
                            <i class="fas fa-check-circle mr-3 text-xl"></i>
                            {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white ml-4 m-auto" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Section Produits premium -->
        <section class="mb-12">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Nos produits phares</h2>
                    <p class="text-gray-500 text-sm">Découvrez notre sélection exclusive</p>
                </div>
                <div class="flex space-x-2 mt-4 sm:mt-0">
                    <button
                        class="px-4 py-2 bg-primary-600 text-white rounded-full text-sm hover:bg-primary-700 transition-colors shadow-md">
                        <i class="fas fa-th mr-1"></i> Tous
                    </button>
                    <button
                        class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm hover:bg-gray-50 transition-colors shadow-sm">
                        <i class="fas fa-fire mr-1"></i> Populaires
                    </button>
                    <button
                        class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-full text-sm hover:bg-gray-50 transition-colors shadow-sm">
                        <i class="fas fa-star mr-1"></i> Nouveautés
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($produits as $produit)
                    <div
                        class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all border border-gray-100 product-card smooth-transition group">
                        <div class="relative overflow-hidden rounded-lg mb-4">
                            <a href="{{ route('produits.lister', $produit->id) }}">
                                <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}"
                                    class="h-48 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </a>
                            @if($produit->nouveau)
                                <span
                                    class="absolute top-3 right-3 bg-green-500 text-white text-xs px-3 py-1 rounded-full shadow-md animate-pulse">Nouveau</span>
                            @endif
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 hover:text-primary-600 transition-colors mb-1">
                            <a href="{{ route('produits.lister', $produit->id) }}">{{ $produit->nom }}</a>
                        </h3>
                        <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $produit->description }}</p>
                        <div class="flex justify-between items-center">
                            <span
                                class="text-primary-600 font-bold text-lg">{{ number_format($produit->prix, 0, ',', ' ') }}
                                FCFA</span>
                            <div class="flex items-center text-yellow-400">
                                <i class="fas fa-star text-sm"></i>
                                <span class="text-gray-500 text-xs ml-1">4.8</span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <div class="flex items-center border border-gray-200 rounded-full">
                                <button class="quantity-minus px-2 text-gray-500 hover:text-primary-600">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <input type="number" min="1" value="1"
                                    class="w-12 px-1 py-1 text-center border-0 focus:ring-0 text-sm">
                                <button class="quantity-plus px-2 text-gray-500 hover:text-primary-600">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            <div class="flex space-x-2">
                                <form action="{{ route('produits.addCart', $produit->id) }}" method="post">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="bg-primary-600 hover:bg-primary-700 text-white p-2 rounded-full text-sm shadow-md hover:shadow-lg transition-all">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                                <form action="{{ route('ajouter.favori', $produit->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="text-gray-400 hover:text-red-500 p-2 rounded-full bg-gray-50 hover:bg-red-50 text-lg transition-colors">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-gray-50 rounded-xl shadow-inner">
                        <i class="fas fa-box-open text-5xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl text-gray-700 font-semibold">Aucun produit disponible</h3>
                        <p class="text-sm text-gray-500">Revenez plus tard ou ajoutez un nouveau produit.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Section Favoris premium -->
        <section class="mb-12" id="favoris-section">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Mes favoris</h2>
                    <p class="text-gray-500 text-sm">Vos produits préférés en un clic</p>
                </div>
                <button id="toggleFavoris"
                    class="mt-3 sm:mt-0 flex items-center text-primary-600 hover:text-primary-700 text-sm font-medium">
                    <span>Voir tout</span>
                    <i class="fas fa-chevron-down ml-1 text-xs"></i>
                </button>
            </div>

            <!-- Vue réduite -->
            <div id="favoris-reduits" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($favoris->take(4) as $favori)
                    <div
                        class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all border border-gray-100 relative group">
                        <div class="absolute top-4 right-4 z-10">
                            <form action="{{ route('supprimer.favori', $favori->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-white p-2 rounded-full shadow-md text-red-500 hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        <div class="relative overflow-hidden rounded-lg mb-4">
                            <img src="{{ asset('storage/' . $favori->product->image) }}" alt="{{ $favori->product->nom }}"
                                class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-1">{{ $favori->product->nom }}</h4>
                        <p class="text-primary-600 font-medium mb-3">
                            {{ number_format($favori->product->prix, 0, ',', ' ') }} FCFA</p>
                        <button
                            class="w-full bg-primary-50 text-primary-600 hover:bg-primary-100 py-2 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                            <i class="fas fa-cart-plus mr-2"></i> Ajouter au panier
                        </button>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="inline-block bg-gray-100 p-4 rounded-full mb-3">
                            <i class="far fa-heart text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-700 mb-1">Aucun favori pour l'instant</h4>
                        <p class="text-gray-500 mb-4">Commencez à ajouter des produits à vos favoris</p>
                        <a href="#" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium">
                            <span>Parcourir la boutique</span>
                            <i class="fas fa-arrow-right ml-2 text-sm"></i>
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Vue complète (cachée par défaut) -->
            <div id="favoris-complets" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 hidden">
                @forelse($favoris as $favori)
                    <div
                        class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-all border border-gray-100 relative group animate-bounce-in">
                        <div class="absolute top-4 right-4 z-10">
                            <form action="{{ route('supprimer.favori', $favori->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-white p-2 rounded-full shadow-md text-red-500 hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        <div class="relative overflow-hidden rounded-lg mb-4">
                            <img src="{{ asset('storage/' . $favori->product->image) }}" alt="{{ $favori->product->nom }}"
                                class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-1">{{ $favori->product->nom }}</h4>
                        <p class="text-primary-600 font-medium mb-3">
                            {{ number_format($favori->product->prix, 0, ',', ' ') }} FCFA</p>
                        <button
                            class="w-full bg-primary-50 text-primary-600 hover:bg-primary-100 py-2 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                            <i class="fas fa-cart-plus mr-2"></i> Ajouter au panier
                        </button>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="inline-block bg-gray-100 p-4 rounded-full mb-3">
                            <i class="far fa-heart text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-700 mb-1">Aucun favori pour l'instant</h4>
                        <p class="text-gray-500 mb-4">Commencez à ajouter des produits à vos favoris</p>
                        <a href="#" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium">
                            <span>Parcourir la boutique</span>
                            <i class="fas fa-arrow-right ml-2 text-sm"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Section Commandes premium -->
        <section class="mb-12">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Historique des commandes</h2>
                    <p class="text-gray-500 text-sm">Suivez l'état de vos achats</p>
                </div>
                <div class="mt-3 sm:mt-0 flex items-center">
                    <div class="relative mr-4">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="rechercheCommande" placeholder="Rechercher..."
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>
                    <button id="voirToutCommandes"
                        class="flex items-center text-primary-600 hover:text-primary-700 text-sm font-medium">
                        <span>Voir tout</span>
                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="tableCommandes">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Commande</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Produit</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantité</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Statut</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="commandesBody">
                            @foreach ($commandes as $commande)
                                <tr class="commande-row hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $commande->reference }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $commande->produit->nom ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $commande->quantite }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $commande->montant_total }} FCFA</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClasses = [
                                                'complete' => 'bg-green-100 text-green-800',
                                                'En traitement' => 'bg-orange-100 text-orange-800',
                                                'annulée' => 'bg-red-100 text-red-800',
                                                'default' => 'bg-gray-100 text-gray-800'
                                            ];
                                            $statusClass = $statusClasses[$commande->statut] ?? $statusClasses['default'];
                                        @endphp
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ $commande->statut }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex space-x-3">
                                            <a href="#" class="text-primary-600 hover:text-primary-900"
                                                title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('commande.delete', $commande->id) }}"
                                                class="text-red-600 hover:text-red-900" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                            <a href="{{ route('facture.download', $commande->id) }}"
                                                class="text-blue-600 hover:text-blue-900" title="Télécharger facture">
                                                <i class="fas fa-file-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination améliorée -->
                <div
                    class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row items-center justify-between border-t border-gray-200">
                    <div class="text-sm text-gray-500 mb-3 sm:mb-0">
                        Affichage de <span class="font-medium">1</span> à <span class="font-medium">4</span> sur <span
                            class="font-medium">{{ count($commandes) }}</span> commandes
                    </div>
                    <div class="flex space-x-2">
                        <button id="precedentCommande"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                            <i class="fas fa-chevron-left mr-1"></i> Précédent
                        </button>
                        <div class="flex">
                            <button
                                class="px-3 py-2 border border-primary-500 bg-primary-50 text-primary-600 text-sm font-medium">1</button>
                            <button
                                class="px-3 py-2 border border-gray-300 text-gray-500 text-sm font-medium hover:bg-gray-50">2</button>
                            <button
                                class="px-3 py-2 border border-gray-300 text-gray-500 text-sm font-medium hover:bg-gray-50">3</button>
                        </div>
                        <button id="suivantCommande"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Suivant <i class="fas fa-chevron-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Newsletter premium -->
        <section class="mb-12">
            <div
                class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-2xl p-8 text-white shadow-hard overflow-hidden relative">
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full"></div>
                <div class="absolute -left-20 -bottom-20 w-40 h-40 bg-white/5 rounded-full"></div>

                <div class="max-w-2xl mx-auto text-center relative z-10">
                    <div class="inline-block bg-white/20 p-3 rounded-full mb-4">
                        <i class="fas fa-envelope-open-text text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Ne manquez aucune offre exclusive</h3>
                    <p class="mb-6 text-blue-100">Abonnez-vous à notre newsletter pour recevoir nos promotions en
                        avant-première</p>
                    <div class="flex max-w-md mx-auto bg-white rounded-lg overflow-hidden shadow-md">
                        <input type="email" placeholder="Votre email"
                            class="flex-grow px-4 py-3 focus:outline-none text-gray-800">
                        <button
                            class="bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-medium px-6 py-3 transition-colors flex items-center">
                            <span>S'abonner</span>
                            <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </div>
                    <p class="mt-3 text-xs text-blue-100">Nous ne partagerons jamais votre email avec des tiers</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer premium -->
    <footer class="bg-gray-900 text-white pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Colonne 1 - Logo et description -->
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-primary-600 p-2 rounded-lg mr-3">
                            <i class="fas fa-store text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold">MaBoutique<span class="text-yellow-300">.</span></h3>
                    </div>
                    <p class="text-gray-400 mb-4">Votre destination shopping en ligne pour des produits de qualité à des
                        prix imbattables.</p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors bg-gray-800 p-2 rounded-full">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors bg-gray-800 p-2 rounded-full">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors bg-gray-800 p-2 rounded-full">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="text-gray-400 hover:text-white transition-colors bg-gray-800 p-2 rounded-full">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Colonne 2 - Liens rapides -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Liens rapides</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2 text-primary-600"></i> Accueil
                            </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2 text-primary-600"></i> Boutique
                            </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2 text-primary-600"></i> À propos
                            </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2 text-primary-600"></i> Contact
                            </a></li>
                    </ul>
                </div>

                <!-- Colonne 3 - Informations -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informations</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-primary-600 mt-1 mr-3"></i>
                            <span class="text-gray-400">123 Rue Commerce, Abidjan, Côte d'Ivoire</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt text-primary-600 mr-3"></i>
                            <span class="text-gray-400">+225 01 23 45 67 89</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-primary-600 mr-3"></i>
                            <span class="text-gray-400">contact@maboutique.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-primary-600 mr-3"></i>
                            <span class="text-gray-400">Lun-Ven: 8h-18h | Sam: 9h-13h</span>
                        </li>
                    </ul>
                </div>

                <!-- Colonne 4 - Paiements -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Moyens de paiement</h3>
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fab fa-cc-visa text-3xl text-blue-900"></i>
                        </div>
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fab fa-cc-mastercard text-3xl text-red-900"></i>
                        </div>
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fab fa-cc-paypal text-3xl text-blue-500"></i>
                        </div>
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fas fa-mobile-alt text-3xl text-gray-800"></i>
                        </div>
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-3xl text-green-600"></i>
                        </div>
                        <div class="bg-white p-3 rounded-lg flex items-center justify-center">
                            <i class="fas fa-credit-card text-3xl text-indigo-600"></i>
                        </div>
                    </div>
                    <h4 class="text-sm font-medium mb-2">Sécurité</h4>
                    <div class="flex items-center">
                        <i class="fas fa-lock text-green-500 mr-2"></i>
                        <span class="text-gray-400 text-sm">Paiements 100% sécurisés</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-400 text-sm mb-3 md:mb-0">
                    &copy; {{ date('Y') }} MaBoutique. Tous droits réservés.
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Conditions générales</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Politique de confidentialité</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Mentions légales</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mettre à jour la valeur cachée du formulaire lorsque la quantité change
        document.querySelectorAll('input[type="number"][name="quantity"]').forEach(input => {
            const productId = input.id.split('-')[1];
            input.addEventListener('change', function () {
                document.getElementById(`hidden-quantity-${productId}`).value = this.value;
            });
        });

        document.getElementById('rechercheCommande').addEventListener('input', function () {
            const value = this.value.toLowerCase();
            const lignes = document.querySelectorAll('#tableCommandes tbody tr');

            lignes.forEach(ligne => {
                const contenu = ligne.innerText.toLowerCase();
                ligne.style.display = contenu.includes(value) ? '' : 'none';
            });
        });

        const btnToggle = document.getElementById('toggleFavoris');
        const favorisReduits = document.getElementById('favoris-reduits');
        const favorisComplets = document.getElementById('favoris-complets');

        btnToggle.addEventListener('click', function () {
            const reduitsVisible = !favorisReduits.classList.contains('hidden');

            favorisReduits.classList.toggle('hidden');
            favorisComplets.classList.toggle('hidden');
            btnToggle.textContent = reduitsVisible ? 'Voir moins' : 'Voir tout';
        });


        //commande-?id
        const rows = document.querySelectorAll(".commande-row");
        const rowsPerPage = 4;
        let currentPage = 1;
        let modeVoirTout = false;

        const commandesBody = document.getElementById("commandesBody");
        const btnSuivant = document.getElementById("suivantCommande");
        const btnPrecedent = document.getElementById("precedentCommande");
        const btnVoirTout = document.getElementById("voirToutCommandes");
        const pageActuelle = document.getElementById("pageActuelle");

        function afficherPage(page) {
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? "" : "none";
            });
            pageActuelle.textContent = page;
        }

        btnSuivant.addEventListener("click", () => {
            if (!modeVoirTout && currentPage * rowsPerPage < rows.length) {
                currentPage++;
                afficherPage(currentPage);
            }
        });

        btnPrecedent.addEventListener("click", () => {
            if (!modeVoirTout && currentPage > 1) {
                currentPage--;
                afficherPage(currentPage);
            }
        });

        btnVoirTout.addEventListener("click", () => {
            modeVoirTout = !modeVoirTout;
            if (modeVoirTout) {
                rows.forEach(row => row.style.display = "");
                btnVoirTout.textContent = "Voir moins";
                btnSuivant.disabled = true;
                btnPrecedent.disabled = true;
                pageActuelle.textContent = "Tout";
            } else {
                currentPage = 1;
                afficherPage(currentPage);
                btnVoirTout.textContent = "Voir tout";
                btnSuivant.disabled = false;
                btnPrecedent.disabled = false;
            }
        });

        // Initialisation
        afficherPage(currentPage);
    </script>

</body>

</html>