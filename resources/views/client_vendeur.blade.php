<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Clients | Tableau de bord Vendeur</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4bb543;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Poppins', sans-serif;
            color: #334155;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: white;
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            color: var(--accent-color);
            transform: translateY(-2px);
        }

        .navbar-custom .nav-link i {
            margin-right: 8px;
        }

        .card-client {
            border: none;
            border-radius: 12px;
            background-color: white;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            border-left: 4px solid var(--primary-color);
        }

        .card-client:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }

        .client-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin-right: 15px;
        }

        .client-info-item {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .client-info-item i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            color: var(--primary-color);
        }

        .stats-card {
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card.total-clients {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
        }

        .stats-card.active-clients {
            background: linear-gradient(135deg, #4cc9f0, #4895ef);
        }

        .stats-card.repeat-clients {
            background: linear-gradient(135deg, #f72585, #b5179e);
        }

        .stats-card .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }

        .stats-card .stat-label {
            opacity: 0.9;
            font-size: 14px;
        }

        .section-title {
            position: relative;
            margin-bottom: 30px;
            color: var(--dark-color);
            font-weight: 600;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 50px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .search-box {
            position: relative;
            margin-bottom: 30px;
        }

        .search-box input {
            padding-left: 40px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #94a3b8;
        }

        .btn-details {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            padding: 6px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-details:hover {
            background-color: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }

        footer {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .empty-state i {
            font-size: 60px;
            color: #94a3b8;
            margin-bottom: 20px;
        }

        .empty-state h4 {
            color: #64748b;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #94a3b8;
            max-width: 500px;
            margin: 0 auto 20px;
        }

        .badge-premium {
            background: linear-gradient(135deg, #ffd700, #ffbf00);
            color: #000;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .stats-card {
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-store me-2"></i> Espace Vendeur
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboardVendeur') }}">
                            <i class="fas fa-chart-line"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('client.vendeur') }}">
                            <i class="fas fa-boxes"></i> Produits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fas fa-user-friends"></i> Clients
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('logine')}}">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-md-8">
                <h2 class="section-title">
                    <i class="fas fa-user-friends me-2"></i> Gestion des Clients
                </h2>
                <p class="text-muted">
                    Gérez et consultez les informations de vos clients pour améliorer votre relation commerciale.
                </p>
            </div>
            <div class="col-md-4">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher un client...">
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="stats-card total-clients">
                    <i class="fas fa-users fa-2x"></i>
                    <div class="stat-value">{{$qte}}</div>
                    <div class="stat-label">Clients au total</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card active-clients">
                    <i class="fas fa-user-check fa-2x"></i>
                    <div class="stat-value">18</div>
                    <div class="stat-label">Clients actifs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card repeat-clients">
                    <i class="fas fa-redo fa-2x"></i>
                    <div class="stat-value">{{ $nombre }}</div>
                    <div class="stat-label">Clients fidèles</div>
                </div>
            </div>
        </div>

        @if($clients->isEmpty())
            <div class="empty-state">
                <i class="fas fa-user-slash"></i>
                <h4>Aucun client enregistré</h4>
                <p>Vous n'avez pas encore de clients. Vos clients apparaîtront ici après leur premier achat.</p>
                <a href="{{ route('client.vendeur') }}" class="btn btn-primary">
                    <i class="fas fa-box-open me-2"></i> Voir mes produits
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($clients as $client)
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-client p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="client-avatar">
                                    {{ substr($client->client->nom, 0, 1) }}
                                </div>
                                <div>
                                    @if ($client->produit_id)
                                        <h5 class="mb-0">{{ $client->produit->nom }}</h5>
                                    @else
                                        <h5 class="mb-0 text-danger">Produit supprimé</h5>
                                    @endif
                                    <small class="text-muted">
                                        <i class="fas fa-envelope me-1"></i> {{ $client->client->email }}
                                    </small>
                                    @if($client->commandes_count >= 3)
                                        <span class="badge-premium ms-2">
                                            <i class="fas fa-crown me-1"></i> Fidèle
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="client-info">
                                <div class="client-info-item">
                                    <i class="fas fa-phone-alt"></i>
                                    <span>{{ $client->client->telephone ?? 'Non renseigné' }}</span>
                                </div>
                                <div class="client-info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $client->client->adresse ?? 'Adresse non fournie' }}</span>
                                </div>
                                <div class="client-info-item">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>{{ $client->commandes_count }} commande(s)</span>
                                </div>
                                <div class="client-info-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Dernière commande: 15/06/2023</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <div>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <a href="#" class="btn btn-details">
                                    <i class="fas fa-eye me-1"></i> Détails
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        @endif
    </div>

    <!-- Pied de page -->
    <footer class="footer mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start">
                    <small>
                        <i class="fas fa-code"></i> Conçu avec passion par Kuete-Zikem, TAKOU & TIENTCHEU
                    </small>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <small>
                        <i class="fas fa-copyright"></i> Tous droits réservés &copy; {{ date('Y') }}
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation au chargement de la page
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.card-client');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>

</body>

</html>