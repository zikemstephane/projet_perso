<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Produit | MaBoutique</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --secondary: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --danger: #ef4444;
            --success: #10b981;
            --discount: #ef4444;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--dark);
            padding: 1rem 2rem;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light);
            font-size: 1.25rem;
            font-weight: 600;
            text-decoration: none;
        }

        .brand i {
            color: var(--primary);
        }

        .nav-items {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-items li a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .nav-items li a:hover {
            color: var(--primary);
        }

        .nav-items li.separator {
            color: var(--gray);
            user-select: none;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.75rem;
            color: var(--dark);
        }

        .page-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin: 2rem 0 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--primary);
        }

        /* ===== PRODUCT CARD ===== */
        .product-card {
            background-color: white;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            margin-bottom: 2rem;
        }

        .product-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .product-price-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .product-price {
            font-size: 1.75rem;
            color: var(--dark);
            font-weight: 600;
        }

        .original-price {
            font-size: 1.25rem;
            color: var(--gray);
            text-decoration: line-through;
        }

        .discount-badge {
            background-color: var(--discount);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* ===== PRODUCT DETAILS ===== */
        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .product-image {
            width: 100%;
            height: 300px;
            object-fit: contain;
            border-radius: 0.5rem;
            border: 1px solid var(--light-gray);
            background-color: #f8fafc;
            padding: 1rem;
        }

        .product-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .info-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--gray);
            font-size: 0.875rem;
        }

        .info-value {
            font-size: 1rem;
            line-height: 1.6;
        }

        .product-description {
            grid-column: span 2;
            padding: 1.5rem;
            background-color: #f8fafc;
            border-radius: 0.5rem;
        }

        .description-text {
            white-space: pre-line;
        }

        /* ===== SIMILAR PRODUCTS ===== */
        .similar-products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .similar-product-card {
            background-color: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .similar-product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .similar-product-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid var(--light-gray);
        }

        .similar-product-info {
            padding: 1rem;
        }

        .similar-product-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .similar-product-price {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .similar-product-original-price {
            font-size: 0.875rem;
            color: var(--gray);
            text-decoration: line-through;
        }

        .similar-product-discount {
            background-color: var(--discount);
            color: white;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ===== DISCOUNT SECTION ===== */
        .discount-products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .discount-card {
            background-color: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            position: relative;
        }

        .discount-tag {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background-color: var(--discount);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            z-index: 10;
        }

        .discount-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid var(--light-gray);
        }

        .discount-info {
            padding: 1rem;
        }

        .discount-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .discount-price-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .discount-price {
            font-weight: 600;
            color: var(--primary);
        }

        .discount-original-price {
            font-size: 0.875rem;
            color: var(--gray);
            text-decoration: line-through;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background-color: white;
            color: var(--gray);
            border: 1px solid var(--light-gray);
        }

        .btn-secondary:hover {
            background-color: #f1f5f9;
            color: var(--dark);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #0d9f6e;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .product-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        /* ===== FOOTER ===== */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 1.5rem;
            text-align: center;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .copyright {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        .copyright i {
            color: var(--primary);
        }

        .copyright strong {
            color: var(--light);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
                gap: 1rem;
            }

            .nav-items {
                flex-wrap: wrap;
                justify-content: center;
            }

            .product-card {
                padding: 1.5rem;
            }

            .product-details {
                grid-template-columns: 1fr;
            }

            .product-description {
                grid-column: span 1;
            }

            .product-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="brand">
            <i class="fas fa-store"></i>
            <span>MaBoutique</span>
        </a>
        <ul class="nav-items">
            <li><a href="/accueiler"><i class="fas fa-home"></i> Accueil</a></li>
            <li><a href="{{ route('client.dashboard') }}"><i class="fas fa-box"></i> Produits</a></li>
            <li><a href="/facture"><i class="fas fa-shopping-cart"></i> Panier</a></li>
            <li class="separator">|</li>
            <li><a href="/connexion"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
            <li><a href="/inscription"><i class="fas fa-user-plus"></i> Inscription</a></li>
        </ul>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-info-circle"></i>
                <span>Détails du Produit</span>
            </h1>
        </div>

        <!-- PRODUCT DETAILS SECTION -->
        <div class="product-card">
            <div class="product-header">
                <h2 class="product-title">{{ $produit->produit }}</h2>
                <div class="product-price-container">
                    @if($produit->discount > 0)
                        <span class="original-price">{{ number_format($produit->prix, 2, ',', ' ') }} Fcfa</span>
                        <span
                            class="product-price">{{ number_format($produit->prix * (1 - $produit->discount / 100), 2, ',', ' ') }}
                            Fcfa</span>
                        <span class="discount-badge">-{{ $produit->discount }}%</span>
                    @else
                        <span class="product-price">{{ number_format($produit->prix, 2, ',', ' ') }} Fcfa</span>
                    @endif
                </div>
            </div>

            <div class="product-details">
                <div>
                    <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->produit }}"
                        class="product-image">
                </div>

                <div class="product-info">
                    <div class="info-group">
                        <span class="info-label">Référence</span>
                        <span class="info-value">PROD-{{ str_pad($produit->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <div class="info-group">
                        <span class="info-label">Nom du produit</span>
                        <span class="info-value">{{ $produit->produit }}</span>
                    </div>

                    <div class="info-group">
                        <span class="info-label">Prix</span>
                        @if($produit->discount > 0)
                            <span class="info-value">
                                <span style="color: var(--discount); font-weight: 600;">
                                    {{ number_format($produit->prix * (1 - $produit->discount / 100), 2, ',', ' ') }} Fcfa
                                </span>
                                <span style="text-decoration: line-through; color: var(--gray); margin-left: 0.5rem;">
                                    {{ number_format($produit->prix, 2, ',', ' ') }} Fcfa
                                </span>
                                <span class="discount-badge" style="margin-left: 0.5rem;">Économisez
                                    {{ $produit->discount }}%</span>
                            </span>
                        @else
                            <span class="info-value">{{ number_format($produit->prix, 2, ',', ' ') }} Fcfa</span>
                        @endif
                    </div>

                    <div class="info-group">
                        <span class="info-label">Disponibilité</span>
                        <span class="info-value">En stock ({{ $produit->quantite }} unités)</span>
                    </div>

                    <div class="info-group">
                        <span class="info-label">Date d'ajout</span>
                        <span class="info-value">{{ $produit->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="info-group">
                        <span class="info-label">Dernière mise à jour</span>
                        <span class="info-value">{{ $produit->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <div class="product-description">
                    <span class="info-label">Description</span>
                    <p class="description-text">{{ $produit->description }}</p>
                </div>
            </div>

            <div class="product-actions">
                <a href="{{ route('client.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour aux produits
                </a>
                <div>
                    <form action="{{ route('ajouter.favori', $produit->id) }}" method="POST" class="btn btn-secondary"
                        style="margin-right: 0.5rem;">
                        @csrf
                        <button> <i class="fas fa-heart"></i> Ajouter aux favoris</button>
                    </form>
                    <form class="btn btn-success" action="{{ route('produits.addCart', $produit->id) }}" method="post">
                        @csrf
                        <button class="fas fa-cart-plus"> Ajouter au panier</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- SIMILAR PRODUCTS SECTION -->
        <h2 class="section-title">
            <i class="fas fa-random"></i>
            Produits similaires
        </h2>

        <div class="similar-products">
            @foreach($similarProducts as $product)
                <a href="" class="similar-product-card">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->produit }}"
                        class="similar-product-image">
                    <div class="similar-product-info">
                        <h3 class="similar-product-title">{{ $product->produit }}</h3>
                        <div class="similar-product-price">
                            @if($product->discount > 0)
                                {{ number_format($product->prix * (1 - $product->discount / 100), 2, ',', ' ') }} Fcfa
                                <span class="similar-product-original-price">{{ number_format($product->prix, 2, ',', ' ') }}
                                    Fcfa</span>
                                <span class="similar-product-discount">-{{ $product->discount }}%</span>
                            @else
                                {{ number_format($product->prix, 2, ',', ' ') }} Fcfa
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- DISCOUNT PRODUCTS SECTION -->
        <h2 class="section-title">
            <i class="fas fa-tag"></i>
            Promotions en cours
        </h2>


    </main>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <p class="copyright">
                <i class="fas fa-code"></i> Développé par <strong>Kuete-Zikem & TAKOU & TIENTCHEU</strong> &copy;
                {{ date('Y') }} - Tous droits réservés
            </p>
        </div>
    </footer>

</body>

</html>