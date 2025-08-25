<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Online Store | Votre boutique en ligne préférée</title>

  <!-- Tailwind CSS CDN -->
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
            accent: '#f59e0b'
          },
          animation: {
            'fade-in': 'fadeIn 0.5s ease-in-out',
            'float': 'float 3s ease-in-out infinite'
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: 0, transform: 'translateY(10px)' },
              '100%': { opacity: 1, transform: 'translateY(0)' }
            },
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-5px)' }
            }
          }
        }
      }
    }
  </script>

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
      background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
    }

    .gradient-text {
      background: linear-gradient(90deg, #2563eb, #4f46e5);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .card-hover {
      transition: all 0.3s ease;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .card-hover:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-hover {
      transition: all 0.3s ease;
    }

    .btn-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
    }
  </style>
</head>

<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-white shadow-lg px-6 py-4 flex justify-between items-center sticky top-0 z-50">
    <div class="text-primary-600 font-bold text-xl flex items-center gap-2">
      <div class="bg-primary-600 p-2 rounded-lg">
        <i class="fas fa-store text-white"></i>
      </div>
      <span class="gradient-text">Online Store</span>
    </div>
    <ul class="flex items-center space-x-6 text-gray-700 text-sm">
      <li>
        <a href="/" class="hover:text-primary-600 flex items-center gap-1 font-medium">
          <i class="fas fa-home"></i> Accueil
        </a>
      </li>
      <li class="text-gray-300">|</li>
      <li>
        <a href="/connexion" class="text-primary-600 font-semibold flex items-center gap-1">
          <i class="fas fa-sign-in-alt"></i> Connexion
        </a>
      </li>
      <li>
        <a href="/inscription" class="hover:text-primary-600 flex items-center gap-1 font-medium">
          <i class="fas fa-user-plus"></i> Inscription
        </a>
      </li>
    </ul>
  </nav>

  <!-- Main Content -->
  <main class="flex-grow flex items-center justify-center p-6">
    <div class="w-full max-w-4xl flex flex-col md:flex-row gap-8 items-center">
      <!-- Illustration Section -->
      <div class="hidden md:block w-full md:w-1/2 animate-float">
        <div class="relative">
          <img src="https://illustrations.popsy.co/amber/digital-nomad.svg" alt="Connexion sécurisée"
            class="w-full h-auto">
          <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-lg shadow-md">
            <div class="flex items-center gap-2">
              <div class="bg-green-100 p-2 rounded-full">
                <i class="fas fa-lock text-green-600"></i>
              </div>
              <span class="text-sm font-medium">Connexion 100% sécurisée</span>
            </div>
          </div>
        </div>

        <div class="mt-8 space-y-4">
          <div class="flex items-start gap-3">
            <div class="bg-primary-100 p-2 rounded-full mt-1">
              <i class="fas fa-bolt text-primary-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Accès rapide</h3>
              <p class="text-sm text-gray-600">Retrouvez vos commandes et favoris en un clic</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="bg-purple-100 p-2 rounded-full mt-1">
              <i class="fas fa-heart text-purple-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Liste de souhaits</h3>
              <p class="text-sm text-gray-600">Enregistrez vos produits préférés</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="bg-yellow-100 p-2 rounded-full mt-1">
              <i class="fas fa-bell text-yellow-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Notifications</h3>
              <p class="text-sm text-gray-600">Soyez informé des promotions en exclusivité</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulaire de Connexion -->
      <div class="w-full md:w-1/2 animate-fade-in">
        <div class="bg-white shadow-xl rounded-xl overflow-hidden card-hover">
          <!-- Header du formulaire -->
          <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 text-center text-white">
            <h2 class="text-2xl font-bold flex items-center justify-center gap-3">
              <i class="fas fa-sign-in-alt"></i> Connectez-vous
            </h2>
            <p class="text-sm mt-1 opacity-90">Accédez à votre compte pour une expérience personnalisée</p>
          </div>

          <div class="p-6 space-y-6">
            @if(session('message'))
        <div class="bg-green-100 text-green-800 border border-green-300 rounded p-3 text-sm flex items-start gap-2">
          <i class="fas fa-check-circle mt-0.5"></i>
          <span>{{ session('message') }}</span>
        </div>
      @endif

            <form method="POST" action="{{ route('logout') }}" class="space-y-5">
              @csrf

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-envelope text-gray-500"></i> Adresse email
                </label>
                <div class="relative">
                  <input type="email" name="email" placeholder="exemple@email.com" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="space-y-1">
                <div class="flex justify-between items-center">
                  <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                    <i class="fas fa-lock text-gray-500"></i> Mot de passe
                  </label>
                  <a href="{{route('reset_password')}}" class="text-xs text-primary-600 hover:underline">Mot de passe
                    oublié ?</a>
                </div>
                <div class="relative">
                  <input type="password" name="password" placeholder="••••••••" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="flex items-center">
                <input type="checkbox" id="remember" name="remember"
                  class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">Se souvenir de moi</label>
              </div>

              <button type="submit"
                class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold py-3 px-4 rounded-lg transition-all btn-hover flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Se connecter
              </button>
            </form>

            <div class="relative">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
              </div>
              <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">Ou continuer avec</span>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <a href="#"
                class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg flex items-center justify-center gap-2 transition">
                <i class="fab fa-google text-red-500"></i> Google
              </a>
              <a href="#"
                class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg flex items-center justify-center gap-2 transition">
                <i class="fab fa-facebook-f text-blue-600"></i> Facebook
              </a>
            </div>

            <div class="text-center text-sm text-gray-600">
              Vous n'avez pas de compte ?
              <a href="{{route('registere')}}" class="text-primary-600 font-medium hover:underline">S'inscrire
                maintenant</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-store"></i> Online Store
          </h3>
          <p class="text-gray-400 text-sm">Votre boutique en ligne préférée pour des produits de qualité à des prix
            imbattables.</p>
        </div>

        <div>
          <h4 class="font-bold mb-4">Aide & Contact</h4>
          <ul class="space-y-2 text-gray-400 text-sm">
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-headset mr-2"></i> Service client</a>
            </li>
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-question-circle mr-2"></i> FAQ</a></li>
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-truck mr-2"></i> Livraison</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold mb-4">Informations</h4>
          <ul class="space-y-2 text-gray-400 text-sm">
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-info-circle mr-2"></i> À propos</a>
            </li>
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-lock mr-2"></i> Confidentialité</a>
            </li>
            <li><a href="#" class="hover:text-white transition"><i class="fas fa-file-alt mr-2"></i> Conditions</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold mb-4">Suivez-nous</h4>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
      </div>

      <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400 text-sm">
        <p>&copy; {{ date('Y') }} Online Store - <b>Kuete-Zikem & TAKOU & TIENTCHEU</b>. Tous droits réservés.</p>
      </div>
    </div>
  </footer>

</body>

</html>