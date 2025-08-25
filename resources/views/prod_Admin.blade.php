<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Vendeur | Gestion Produits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --sidebar-width: 280px;
            --navbar-height: 70px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.12);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        /* ========== NAVBAR PRINCIPALE ========== */
        .seller-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--navbar-height);
            background: white;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            text-decoration: none;
        }

        .navbar-brand i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .navbar-search {
            flex: 1;
            max-width: 500px;
            margin: 0 2rem;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1.5rem 0.75rem 3rem;
            border: none;
            border-radius: 50px;
            background-color: #f1f5f9;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            background-color: white;
        }

        .search-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .navbar-actions {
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
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* ========== SIDEBAR ========== */
        .seller-sidebar {
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: white;
            box-shadow: var(--shadow-sm);
            padding: 1.5rem 0;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 900;
        }

        .sidebar-menu {
            list-style: none;
        }

        .menu-title {
            color: var(--gray);
            text-transform: uppercase;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            padding: 0 1.5rem;
            margin: 1.5rem 0 0.75rem;
        }

        .menu-item {
            margin-bottom: 0.25rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            border-left: 3px solid transparent;
        }

        .menu-link:hover,
        .menu-link.active {
            background-color: rgba(67, 97, 238, 0.05);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .menu-link i {
            width: 1.25rem;
            text-align: center;
            font-size: 1rem;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);
            padding: 2rem;
            min-height: calc(100vh - var(--navbar-height));
            transition: var(--transition);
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
            font-weight: 700;
            color: var(--dark);
        }

        .page-title i {
            color: var(--primary);
        }

        /* ========== PRODUCTS GRID ========== */
        .products-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .search-bar {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .search-bar input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid var(--light-gray);
            border-radius: 0.5rem;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .search-bar i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline {
            background-color: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background-color: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.2);
        }

        .product-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid var(--light-gray);
        }

        .product-info {
            padding: 1.25rem;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
        }

        .product-stock {
            color: var(--gray);
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
            border-top: 1px solid var(--light-gray);
            padding-top: 1rem;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: 1px solid var(--light-gray);
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-icon:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-delete:hover {
            background-color: var(--danger);
            border-color: var(--danger);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 992px) {
            .seller-sidebar {
                transform: translateX(-100%);
            }

            .seller-sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }

            .navbar-search {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar Principale -->
    <nav class="seller-navbar">
        <a href="#" class="navbar-brand">
            <i class="fas fa-store"></i>
            <span>Espace Vendeur</span>
        </a>

        <div class="navbar-search">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Rechercher...">
        </div>

        <div class="navbar-actions">
            <button class="notification-btn">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">3</span>
            </button>

            <div class="user-profile">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="user-avatar">
                <div class="user-info">
                    <span class="user-name">{{ session('utilisateur_nom') }}</span>
                    <span class="user-role">Vendeur</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="seller-sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li class="menu-title">Menu Principal</li>
            <li class="menu-item">
                <a href="{{ route('dashboardVendeur') }}" class="menu-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de bord</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Commandes</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="#" class="menu-link active">
                    <i class="fas fa-box-open"></i>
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
                <a href="#" class="menu-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytiques</span>
                </a>
            </li>

            <li class="menu-title">Paramètres</li>
            <li class="menu-item">
                <a href="#" class="menu-link">
                    <i class="fas fa-user-cog"></i>
                    <span>Profil</span>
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

    <!-- Contenu Principal -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-box-open"></i>
                <span>Gestion des Produits</span>
            </h1>
            <a href="{{ route('product.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouveau Produit
            </a>
        </div>

        <div class="products-actions">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="product-search" placeholder="Rechercher un produit...">
            </div>
            <button class="btn btn-outline">
                <i class="fas fa-file-export"></i> Exporter
            </button>
        </div>

        <div class="products-grid">
            @foreach($produits as $produit)
                <div class="product-card">
                    <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">{{ $produit->nom }}</h3>
                        <div class="product-meta">
                            <span class="product-stock">Stock: {{ $produit->quantite }}</span>
                            <span class="product-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="product-actions">
                            <a href="{{ route('produits.edit', $produit->id) }}" class="btn-icon" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('products.destroy', $produit->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-delete" title="Supprimer"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.createElement('button');
            sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
            sidebarToggle.classList.add('sidebar-toggle');
            sidebarToggle.style.position = 'fixed';
            sidebarToggle.style.top = '1rem';
            sidebarToggle.style.left = '1rem';
            sidebarToggle.style.zIndex = '1100';
            sidebarToggle.style.background = 'var(--primary)';
            sidebarToggle.style.color = 'white';
            sidebarToggle.style.border = 'none';
            sidebarToggle.style.borderRadius = '50%';
            sidebarToggle.style.width = '40px';
            sidebarToggle.style.height = '40px';
            sidebarToggle.style.display = 'flex';
            sidebarToggle.style.alignItems = 'center';
            sidebarToggle.style.justifyContent = 'center';
            sidebarToggle.style.cursor = 'pointer';
            sidebarToggle.style.boxShadow = 'var(--shadow-md)';

            document.body.appendChild(sidebarToggle);

            const sidebar = document.getElementById('sidebar');

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', (e) => {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            });
        });
    </script>

</body>

</html>