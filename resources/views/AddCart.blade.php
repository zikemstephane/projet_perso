<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture | MaBoutique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --success: #10b981;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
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
            padding: 0;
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
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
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

        /* ===== INVOICE CARD ===== */
        .invoice-card {
            background-color: white;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--light-gray);
            background-color: #f8fafc;
        }

        .invoice-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }

        .invoice-date {
            color: var(--gray);
            font-size: 0.875rem;
        }

        .invoice-body {
            padding: 0;
        }

        /* ===== TABLE STYLES ===== */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-table thead th {
            background-color: #f1f5f9;
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .invoice-table tbody tr {
            border-bottom: 1px solid var(--light-gray);
            transition: background-color 0.3s ease;
        }

        .invoice-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .invoice-table td {
            padding: 1.25rem 1.5rem;
            color: var(--dark);
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 0.375rem;
            border: 1px solid var(--light-gray);
        }

        .product-name {
            font-weight: 500;
        }

        .product-sku {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .quantity-cell {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 0.375rem;
            border: 1px solid var(--light-gray);
            border-radius: 0.25rem;
            font-weight: 500;
        }

        .price-cell {
            font-weight: 600;
        }

        .subtotal-cell {
            font-weight: 700;
            color: var(--primary);
        }

        .action-cell {
            text-align: right;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            font-weight: 600;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #0d9f6e;
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        /* ===== INVOICE SUMMARY ===== */
        .invoice-summary {
            display: flex;
            justify-content: flex-end;
            padding: 1.5rem;
            background-color: #f8fafc;
            border-top: 1px solid var(--light-gray);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, auto);
            gap: 1rem;
            min-width: 300px;
        }

        .summary-label {
            text-align: right;
            font-weight: 500;
            color: var(--gray);
        }

        .summary-value {
            text-align: right;
            font-weight: 600;
        }

        .total-label {
            font-size: 1.125rem;
            color: var(--dark);
        }

        .total-value {
            font-size: 1.25rem;
            color: var(--primary);
        }

        /* ===== INVOICE ACTIONS ===== */
        .invoice-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .continue-shopping {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .continue-shopping:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
        }

        /* ===== EMPTY CART ===== */
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background-color: white;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-lg);
        }

        .empty-cart-icon {
            font-size: 3rem;
            color: var(--gray);
            margin-bottom: 1.5rem;
        }

        .empty-cart-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .empty-cart-text {
            color: var(--gray);
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== FOOTER ===== */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 2rem;
            text-align: center;
            margin-top: 3rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .copyright {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .container {
                padding: 0 1.5rem;
            }
        }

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

            .invoice-table thead {
                display: none;
            }

            .invoice-table tbody tr {
                display: block;
                margin-bottom: 1.5rem;
                border: 1px solid var(--light-gray);
                border-radius: 0.5rem;
                padding: 1rem;
            }

            .invoice-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.75rem 0;
                border: none;
            }

            .invoice-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--gray);
                margin-right: 1rem;
            }

            .product-cell {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .action-cell {
                justify-content: center;
            }

            .invoice-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.75rem;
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
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Votre Panier</span>
            </h1>
            <a href="{{ route('client.dashboard') }}" class="continue-shopping">
                <i class="fas fa-arrow-left"></i>
                Continuer vos achats
            </a>
        </div>

        @php
            $cart = session('cart', []);
            $total = 0;
            $itemCount = count($cart);
        @endphp

        @if($itemCount > 0)
            <div class="invoice-card">
                <div class="invoice-header">
                    <h2 class="invoice-title">Récapitulatif de commande</h2>
                    <div class="invoice-date">
                        <i class="far fa-calendar-alt"></i>
                        {{ date('d/m/Y') }}
                    </div>
                </div>

                <div class="invoice-body">
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                                @php
                                    $subtotal = $item['prix'] * $item['quantity'];
                                    $total += $subtotal;
                                @endphp
                                <tr>
                                    <td data-label="Produit">
                                        <div class="product-cell">
                                            <img src="{{asset(path: 'storage/' . $item['image']) }}" alt="{{ $item['nom'] }}"
                                                class="product-img">
                                            <div>
                                                <div class="product-name">{{ $item['nom'] }}</div>
                                                <div class="product-sku">REF: PROD{{ $id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Prix unitaire" class="price-cell">
                                        {{ number_format($item['prix'], 2, ',', ' ') }} Fcfa</td>
                                    <td data-label="Quantité" class="quantity-cell">
                                        {{ $item['quantity'] }}
                                    </td>
                                    <td data-label="Sous-total" class="subtotal-cell">
                                        {{ number_format($subtotal, 2, ',', ' ') }} Fcfa</td>
                                    <td data-label="Action" class="action-cell">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST"
                                            onsubmit="return confirm('Retirer ce produit du panier ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash-alt"></i> Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="invoice-summary">
                    <div class="summary-grid">
                        <span class="summary-label">Sous-total:</span>
                        <span class="summary-value">{{ number_format($total, 2, ',', ' ') }} Fcfa</span>

                        <span class="summary-label">Livraison:</span>
                        <span class="summary-value">Gratuite</span>

                        <span class="summary-label total-label">Total:</span>
                        <span class="summary-value total-value">{{ number_format($total, 2, ',', ' ') }} Fcfa</span>
                    </div>
                </div>
            </div>

            <div class="invoice-actions">
                <a href="{{ route('client.dashboard') }}" class="continue-shopping">
                    <i class="fas fa-arrow-left"></i>
                    Continuer vos achats
                </a>

                <div class="action-buttons">
                    <form action="{{ route('commander.prod') }}" method="post">
                        @csrf
                        <button class="btn btn-success">
                            <i class="fas fa-credit-card"></i> Payer maintenant
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2 class="empty-cart-title">Votre panier est vide</h2>
                <p class="empty-cart-text">
                    Vous n'avez aucun article dans votre panier. Parcourez nos produits et trouvez quelque chose qui vous
                    plaît !
                </p>
                <a href="{{ route('client.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-store"></i> Voir les produits
                </a>
            </div>
        @endif
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <p class="copyright">
                &copy; {{ date('Y') }} <b>Kuete-Zikem & TAKOU & TIENTCHEU</b>. Tous droits réservés.
            </p>
        </div>
    </footer>

    <script>
        // Fonctionnalité pour modifier la quantité
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const input = this.parentElement.querySelector('.quantity-input');
                let value = parseInt(input.value);

                if (this.classList.contains('minus') && value > 1) {
                    input.value = value - 1;
                } else if (this.classList.contains('plus')) {
                    input.value = value + 1;
                }

                // Ici vous pourriez ajouter une requête AJAX pour mettre à jour le panier
            });
        });
    </script>

</body>

</html>