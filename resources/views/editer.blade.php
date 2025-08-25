<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modifier le Produit</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-blue-900 text-white px-6 py-4 shadow-md">
    <div class="flex justify-between items-center">
      <div class="text-xl font-bold flex items-center gap-2">
        <i class="fas fa-store"></i> Vendeur
      </div>
      <ul class="flex space-x-5 text-sm">
        <li><a href="#" class="hover:text-blue-300 flex items-center"><i class="fas fa-home mr-1"></i> Accueil</a></li>
        <li><a href="{{ route('client.vendeur') }}" class="hover:text-blue-300 flex items-center"><i
              class="fas fa-box mr-1"></i> Mes Produits</a></li>
        <li><a href="{{ route('product.create') }}" class="hover:text-blue-300 flex items-center"><i
              class="fas fa-plus-circle mr-1"></i> Ajouter</a></li>
        <li><a href="/deconnexion" class="hover:text-blue-300 flex items-center"><i
              class="fas fa-sign-out-alt mr-1"></i> Déconnexion</a></li>
      </ul>
    </div>
  </nav>

  <!-- Contenu -->
  <main class="flex-grow flex justify-center items-start py-10 px-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl p-6">
      <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">
        <i class="fas fa-edit mr-2"></i> Modifier le Produit
      </h2>

      @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-4 text-sm">
      <strong><i class="fas fa-triangle-exclamation mr-1"></i> Erreurs détectées :</strong>
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
      </ul>
      </div>
    @endif

      <form method="POST" action="{{ route('produits.update', $produit->id) }}" enctype="multipart/form-data"
        class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Nom du produit</label>
            <input type="text" name="nom" value="{{ old('nom', $produit->produit) }}" required
              class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-400" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Prix (Fcfa)</label>
            <input type="number" name="prix" step="0.01" value="{{ old('prix', $produit->prix) }}" required
              class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-400" />
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Quantité (Qte)</label>
          <input name="quantite" type="number" value="{{ old('description', $produit->quantite) }}" required
            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-400"></input>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <textarea name="description" rows="4" required
            class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-blue-400">{{ old('description', $produit->description) }}</textarea>
        </div>

        <div>
          <label class="block text-sm font-medium mb-2">Image actuelle</label>
          <img src="{{ asset('storage/' . $produit->image) }}" alt="Image actuelle" class="w-36 rounded shadow mb-2">
          <input type="file" name="image" class="block w-full border border-gray-300 rounded p-2 mt-2">
          <p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i>Laissez vide si vous ne souhaitez
            pas modifier l’image.</p>
        </div>

        <div class="flex justify-between mt-6">
          <a href="{{ route('client.vendeur') }}"
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour
          </a>
          <button type="submit"
            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded text-sm flex items-center gap-2">
            <i class="fas fa-check-circle"></i> Enregistrer les modifications
          </button>
        </div>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-blue-900 text-white text-center text-sm py-4">
    <i class="fas fa-code"></i> Interface vendeur conçue par <strong>Kuete-Zikem, TAKOU & TIENTCHEU</strong> — &copy;
    {{ date('Y') }}
  </footer>

</body>

</html>