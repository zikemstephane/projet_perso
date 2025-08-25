<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter Produit - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

    <!-- Container -->
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white hidden md:block">
            <div class="p-6 border-b border-gray-700 text-xl font-bold flex items-center gap-2">
                <i class="fas fa-user-shield text-blue-400"></i> Admin Panel
            </div>
            <nav class="p-6">
                <a href="{{ route('dashboardVendeur') }}"
                    class="flex items-center gap-3 py-2 px-4 rounded hover:bg-gray-700">
                    <i class="fas fa-home"></i> Tableau de bord
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-4 bg-blue-600 rounded mt-2">
                    <i class="fas fa-box"></i> Produits
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-4 rounded hover:bg-gray-700 mt-2">
                    <i class="fas fa-users"></i> Utilisateurs
                </a>
                <a href="{{ route('client.vendeur') }}"
                    class="flex items-center gap-3 py-2 px-4 rounded hover:bg-gray-700 mt-6 text-red-400">
                    <i class="fas fa-arrow-left"></i> Retour au site
                </a>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1">
            <!-- Navbar -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-700"><i class="fas fa-plus-circle text-blue-500 mr-2"></i>
                    Ajouter un produit</h1>
                <div class="flex items-center gap-3">
                    <span class="font-medium text-gray-700">{{ session('utilisateur_nom') }}</span>
                    <img src="{{ asset('images/laptop.jpeg') }}" class="w-10 h-10 rounded-full border-2 border-blue-500"
                        alt="Avatar">
                </div>
            </header>

            <!-- Form -->
            <main class="p-8">
                <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data"
                    class="max-w-3xl mx-auto bg-white shadow-md rounded-xl p-8 space-y-6">
                    @csrf

                    <!-- Nom -->
                    <div>
                        <label for="produit" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag text-blue-500"></i> Nom du produit
                        </label>
                        <input type="text" name="produit" id="produit" placeholder="Nom du produit"
                            class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Prix et Quantité -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="prix" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-money-bill-wave text-green-500"></i> Prix (FCFA)
                            </label>
                            <input type="number" name="prix" id="prix" step="0.01" placeholder="Ex : 250000"
                                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="quantite" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-cubes text-indigo-500"></i> Quantité
                            </label>
                            <input type="number" name="quantite" id="quantite" placeholder="Ex : 10"
                                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><i
                                class="fas fa-image text-pink-500"></i> Image du produit</label>
                        <input type="file" name="image" accept="image/*" onchange="previewImage(event)" required
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                        <div class="mt-4 hidden" id="preview-container">
                            <img id="preview" class="max-w-full h-48 rounded border" alt="Aperçu image">
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-align-left text-purple-500"></i> Description
                        </label>
                        <textarea name="description" id="description" rows="5" placeholder="Détaillez le produit ici..."
                            class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between mt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow-md transition">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <button type="reset"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-6 py-3 rounded-lg border border-gray-300">
                            <i class="fas fa-undo"></i> Réinitialiser
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <!-- Script image preview -->
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const container = document.getElementById('preview-container');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>

</html>