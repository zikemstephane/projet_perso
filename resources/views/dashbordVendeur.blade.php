<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Vendeur | MaBoutique</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --secondary: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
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
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 280px;
            background-color: var(--dark);
            color: white;
            padding: 1.5rem;
            position: fixed;
            height: 100vh;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-logo i {
            color: var(--primary);
        }

        .sidebar-menu {
            list-style: none;
        }

        .menu-title {
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin: 1.5rem 0 0.75rem;
        }

        .menu-item {
            margin-bottom: 0.5rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .menu-link i {
            width: 1.25rem;
            text-align: center;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            transition: all 0.3s ease;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-btn {
            position: relative;
            background: none;
            border: none;
            color: var(--gray);
            font-size: 1.25rem;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .user-name {
            font-weight: 500;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.875rem;
            color: var(--gray);
            font-weight: 500;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-icon.primary {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .stat-icon.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-icon.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--secondary);
        }

        .stat-icon.danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.negative {
            color: var(--danger);
        }

        /* ===== CHARTS SECTION ===== */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .chart-period {
            display: flex;
            gap: 0.5rem;
        }

        .period-btn {
            padding: 0.375rem 0.75rem;
            background: none;
            border: 1px solid var(--light-gray);
            border-radius: 0.375rem;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .period-btn.active {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* ===== RECENT ORDERS ===== */
        .orders-section {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .section-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table thead th {
            background-color: #f1f5f9;
            padding: 0.75rem 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .orders-table tbody tr {
            border-bottom: 1px solid var(--light-gray);
            transition: background-color 0.3s ease;
        }

        .orders-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .orders-table td {
            padding: 1rem;
            color: var(--dark);
        }

        .order-id {
            font-weight: 500;
            color: var(--primary);
        }

        .customer-name {
            font-weight: 500;
        }

        .order-date {
            color: var(--gray);
            font-size: 0.875rem;
        }

        .order-status {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--secondary);
        }

        .status-completed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-cancelled {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .order-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: 1px solid var(--light-gray);
            color: var(--gray);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* ===== TOP PRODUCTS ===== */
        .products-section {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            border: 1px solid var(--light-gray);
            border-radius: 0.5rem;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .product-info {
            padding: 1rem;
        }

        .product-name {
            font-weight: 500;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .product-stats {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }

        /* ===== TOGGLE BUTTON ===== */
        .sidebar-toggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            background-color: var(--dark);
            color: white;
            border: none;
            border-radius: 0.375rem;
            width: 40px;
            height: 40px;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
            z-index: 1100;
        }

        @media (max-width: 992px) {
            .sidebar-toggle {
                display: flex;
            }
        }
    </style>
</head>

<body>
    <!-- SIDEBAR TOGGLE -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-store"></i>
                <span>MaBoutique</span>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-title">Menu Principal</li>
            <li class="menu-item">
                <a href="#" class="menu-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de bord</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#commande" class="menu-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Commandes</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('client.vendeur') }}" class="menu-link">
                    <i class="fas fa-box"></i>
                    <span>Produits</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('client') }}" class="menu-link">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#stat" class="menu-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Statistiques</span>
                </a>
            </li>

            <li class="menu-title">Paramètres</li>
            <li class="menu-item">
                <a href="{{ route('parametreVendeur') }}" class="menu-link">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('logine') }}" class="menu-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- TOP BAR -->
        <div class="top-bar">
            <h1 class="page-title">Tableau de bord</h1>

            <div class="user-menu">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">{{ $commandese }}</span>
                </button>

                <div class="user-profile">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="user-avatar">
                    <div>
                        <div class="user-name" style="text-transform:capitalize">{{session('utilisateur_nom')}}</div>
                        <div class="user-role">Vendeur</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Ventes aujourd'hui</div>
                        <div class="stat-value">{{$somme}} Fcfa</div>
                    </div>
                    <div class="stat-icon primary">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Nouvelles commandes</div>
                        <div class="stat-value">{{ $commandese }}</div>
                    </div>
                    <div class="stat-icon success">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Clients actifs</div>
                        <div class="stat-value">156</div>
                    </div>
                    <div class="stat-icon warning">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Taux de conversion</div>
                        <div class="stat-value">3.2%</div>
                    </div>
                    <div class="stat-icon danger">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS SECTION -->
        <section id="stat">
            <div class="charts-section w-full px-4 sm:px-6 lg:px-8">
                <div class="chart-card w-full bg-white rounded-2xl shadow-xl p-6 mt-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-chart-line text-primary-500"></i> Statistiques des commandes finalisées
                        </h2>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6 shadow-inner w-full">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Commandes Expédiées, Confirmées, Livrées & Annulées
                        </h3>
                        <canvas id="commandesChart" height="350" width="1115" class="w-full"></canvas>
                    </div>
                </div>
            </div>
        </section>


        <!-- RECENT ORDERS -->
        <section id="commande">
            <div class="orders-section">
                <div class="section-header">
                    <h2 class="section-title">Commandes récentes</h2>
                    <a href="#" class="section-link">
                        <span>Voir tout</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandes as $commande)
                            <tr>
                                <td class="order-id">{{$commande->reference}}</td>
                                <td class="customer-name">{{ $commande->client->nom }}</td>
                                <td class="order-date">{{$commande->created_at}}</td>
                                <td>{{$commande->montant_total}}</td>
                                <td>
                                    @php
                                        $statut = $commande->statut;
                                        $couleurs = [
                                            'en attente' => 'status-pending',
                                            'confirmée' => 'status-confirmed',
                                            'expédiée' => 'status-shipped',
                                            'livrée' => 'status-delivered',
                                            'annulée' => 'status-canceled',
                                        ];
                                    @endphp
                                    <span class="order-status {{ $couleurs[$statut] ?? 'status-default' }}">
                                        <i class="fas fa-circle"></i> {{ ucfirst($statut) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="order-actions flex gap-2 flex-wrap">
                                        @if($commande->statut == 'en attente')
                                            <form action="{{ route('commandes.statut', [$commande->id, 'confirmée']) }}"
                                                method="POST">
                                                @csrf
                                                <button
                                                    class="bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">Confirmer</button>
                                            </form>
                                            <form action="{{ route('commandes.statut', [$commande->id, 'annulée']) }}"
                                                method="POST">
                                                @csrf
                                                <button
                                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">Annuler</button>
                                            </form>
                                        @elseif($commande->statut == 'confirmée')
                                            <form action="{{ route('commandes.statut', [$commande->id, 'expédiée']) }}"
                                                method="POST">
                                                @csrf
                                                <button
                                                    class="bg-purple-600 text-white px-2 py-1 rounded hover:bg-purple-700">Expédier</button>
                                            </form>
                                        @else
                                            <span class="text-gray-500">Déjà {{ $commande->statut }}</span>
                                            <button class="action-btn text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn text-gray-600 hover:text-gray-800">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TOP PRODUCTS -->
        <div class="products-section">
            <div class="section-header">
                <h2 class="section-title">Produits populaires</h2>
                <a href="#" class="section-link">
                    <span>Voir tout</span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>

            <div class="products-grid">
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200?text=Produit+1" alt="Produit" class="product-image">
                    <div class="product-info">
                        <div class="product-name">Smartphone Premium</div>
                        <div class="product-price">799 €</div>
                        <div class="product-stats">
                            <span>Ventes: 42</span>
                            <span><i class="fas fa-star"></i> 4.8</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200?text=Produit+2" alt="Produit" class="product-image">
                    <div class="product-info">
                        <div class="product-name">Casque Bluetooth</div>
                        <div class="product-price">129 €</div>
                        <div class="product-stats">
                            <span>Ventes: 78</span>
                            <span><i class="fas fa-star"></i> 4.5</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200?text=Produit+3" alt="Produit" class="product-image">
                    <div class="product-info">
                        <div class="product-name">Montre Connectée</div>
                        <div class="product-price">249 €</div>
                        <div class="product-stats">
                            <span>Ventes: 35</span>
                            <span><i class="fas fa-star"></i> 4.2</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200?text=Produit+4" alt="Produit" class="product-image">
                    <div class="product-info">
                        <div class="product-name">Enceinte Portable</div>
                        <div class="product-price">89 €</div>
                        <div class="product-stats">
                            <span>Ventes: 56</span>
                            <span><i class="fas fa-star"></i> 4.7</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Toggle sidebar on mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Active period button
        const periodButtons = document.querySelectorAll('.period-btn');
        periodButtons.forEach(button => {
            button.addEventListener('click', () => {
                periodButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                // Ici vous pourriez charger les données correspondantes
            });
        });

        const ctx = document.getElementById('commandesChart').getContext('2d');

        const commandesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($parMois->map(fn($m) => $m->mois . '/' . $m->annee)) !!},
                datasets: [
                    {
                        label: 'Commandes confirmées',
                        data: {!! json_encode($parMois->map(fn($m) => $m->total_confirmées)) !!},
                        backgroundColor: 'rgba(34, 197, 94, 0.8)', // Vert
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                    {
                        label: 'Commandes expédiée',
                        data: {!! json_encode($parMois->map(fn($m) => $m->total_expédiée)) !!},
                        backgroundColor: 'rgba(178, 221, 6, 0.8)', // Vert
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                    {
                        label: 'Commandes Annulées',
                        data: {!! json_encode($parMois->map(fn($m) => $m->total_annulees)) !!},
                        backgroundColor: 'rgba(239, 68, 68, 0.8)', // Rouge
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                                        {
                        label: 'Commandes livrée',
                        data: {!! json_encode($parMois->map(fn($m) => $m->total_livrées)) !!},
                        backgroundColor: 'rgba(116, 22, 231, 0.8)', // Vert
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        document.querySelectorAll('.period-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('bg-primary-600', 'text-white'));
                this.classList.add('bg-primary-600', 'text-white');
            });
        });


    </script>
</body>

</html>