<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Feuille de style -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <!-- Barre de navigation -->
    <nav class="navbar">
        <span class="brand"><i class="fas fa-store"></i> Online Store</span>
        <ul class="nav-items">
            <li><a href="accueil/"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="{{ route('client.dashboard') }}"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="/facture"><i class="fas fa-shopping-cart"></i> Cart</a></li>
            <li><a href="/accueiler"><i class="fas fa-info-circle"></i> GO Admin</a></li>
            <li>|</li>
            <li><a href="{{ route('logine') }}"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li><a href="{{ route('registere') }}"><i class="fas fa-user-plus"></i> Register</a></li>
        </ul>
    </nav>

    <!-- Titre section -->
    <div class="section-title">
        <p><i class="fas fa-list"></i> Liste des Produits</p>
    </div>

    <!-- Produits -->
    <div class="container">
        @foreach ($articles as $article)
            <div class="card">
                <a href="{{ route('produits.lister', $article->id) }}">
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->produit ?? 'Produit' }}">
                </a>
                <h1><i class="fas fa-tag"></i> {{ $article->produit ?? 'Nom indisponible' }}</h1>

                <a href="{{ route('produits.edit', $article->id) }}" class="btn btn-warning">Modifier</a>

                <form action="{{ route('produits.destroy', $article->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        @endforeach
    </div>

    <!-- Footer -->
    <footer>
        Copyright - <span><b>Kuete-Zikem & TAKOU & TIENTCHEU</b></span>
    </footer>
</body>

</html>