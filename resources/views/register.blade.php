<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Online Store | Rejoignez notre communauté</title>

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
            secondary: {
              600: '#7c3aed',
              700: '#6d28d9',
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

    .password-strength {
      height: 4px;
      transition: all 0.3s ease;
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
        <a href="/connexion" class="hover:text-primary-600 flex items-center gap-1 font-medium">
          <i class="fas fa-sign-in-alt"></i> Connexion
        </a>
      </li>
      <li>
        <a href="/inscription" class="text-primary-600 font-semibold flex items-center gap-1">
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
          <img src="https://illustrations.popsy.co/amber/join.svg" alt="Rejoignez notre communauté"
            class="w-full h-auto">
          <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-lg shadow-md">
            <div class="flex items-center gap-2">
              <div class="bg-green-100 p-2 rounded-full">
                <i class="fas fa-users text-green-600"></i>
              </div>
              <span class="text-sm font-medium">+10,000 membres</span>
            </div>
          </div>
        </div>

        <div class="mt-8 space-y-4">
          <div class="flex items-start gap-3">
            <div class="bg-primary-100 p-2 rounded-full mt-1">
              <i class="fas fa-bolt text-primary-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Inscription rapide</h3>
              <p class="text-sm text-gray-600">Créez votre compte en moins d'une minute</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="bg-purple-100 p-2 rounded-full mt-1">
              <i class="fas fa-shield-alt text-purple-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Sécurité garantie</h3>
              <p class="text-sm text-gray-600">Vos données sont protégées</p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="bg-yellow-100 p-2 rounded-full mt-1">
              <i class="fas fa-gift text-yellow-600"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">Avantages exclusifs</h3>
              <p class="text-sm text-gray-600">10% de réduction pour les nouveaux membres</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulaire d'Inscription -->
      <div class="w-full md:w-1/2 animate-fade-in">
        <div class="bg-white shadow-xl rounded-xl overflow-hidden card-hover">
          <!-- Header du formulaire -->
          <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 text-center text-white">
            <h2 class="text-2xl font-bold flex items-center justify-center gap-3">
              <i class="fas fa-user-plus"></i> Rejoignez-nous
            </h2>
            <p class="text-sm mt-1 opacity-90">Créez votre compte pour commencer votre expérience shopping</p>
          </div>

          <div class="p-6 space-y-6">
            @if(session('message'))
        <div class="bg-green-100 text-green-800 border border-green-300 rounded p-3 text-sm flex items-start gap-2">
          <i class="fas fa-check-circle mt-0.5"></i>
          <span>{{ session('message') }}</span>
        </div>
      @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
              @csrf

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-user text-gray-500"></i> Nom complet
                </label>
                <div class="relative">
                  <input type="text" name="nom" placeholder="Jean Dupont" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-envelope text-gray-500"></i> Adresse email
                </label>
                <div class="relative">
                  <input type="email" name="email" placeholder="exemple@email.com" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-user-tag text-gray-500"></i> Vous êtes
                </label>
                <div class="relative">
                  <select name="role" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10 appearance-none">
                    <option value="">-- Sélectionnez votre rôle --</option>
                    <option value="client">Client</option>
                    <option value="vendeur">Vendeur</option>
                  </select>
                  <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-lock text-gray-500"></i> Mot de passe
                </label>
                <div class="relative">
                  <input type="password" name="password" id="password" placeholder="••••••••" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                  <button type="button"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    onclick="togglePassword('password')">
                    <i class="fas fa-eye"></i>
                  </button>
                </div>
                <div class="flex gap-1 mt-2">
                  <div id="strength-1" class="password-strength w-1/4 bg-gray-200 rounded-full"></div>
                  <div id="strength-2" class="password-strength w-1/4 bg-gray-200 rounded-full"></div>
                  <div id="strength-3" class="password-strength w-1/4 bg-gray-200 rounded-full"></div>
                  <div id="strength-4" class="password-strength w-1/4 bg-gray-200 rounded-full"></div>
                </div>
                <p id="password-hint" class="text-xs text-gray-500 mt-1">Le mot de passe doit contenir au moins 8
                  caractères</p>
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-lock text-gray-500"></i> Confirmez le mot de passe
                </label>
                <div class="relative">
                  <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••"
                    required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                  <button type="button"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                    onclick="togglePassword('password_confirmation')">
                    <i class="fas fa-eye"></i>
                  </button>
                </div>
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-phone text-gray-500"></i> Téléphone
                </label>
                <div class="relative">
                  <input type="tel" name="telephone" placeholder="6 90 12 34 56" required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-phone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <!-- Nouveau champ : Adresse -->
              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                  <i class="fas fa-map-marker-alt text-gray-500"></i> Adresse
                </label>
                <div class="relative">
                  <input type="text" name="adresse" placeholder="Rue, quartier, ville..." required
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                  <i class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
              </div>

              <div class="flex items-start">
                <input type="checkbox" id="terms" name="terms" required
                  class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded mt-1">
                <label for="terms" class="ml-2 block text-sm text-gray-700">
                  J'accepte les <a href="#" class="text-primary-600 hover:underline">conditions d'utilisation</a> et la
                  <a href="#" class="text-primary-600 hover:underline">politique de confidentialité</a>
                </label>
              </div>

              <button type="submit"
                class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold py-3 px-4 rounded-lg transition-all btn-hover flex items-center justify-center gap-2">
                <i class="fas fa-user-plus"></i> Créer mon compte
              </button>
            </form>

            <div class="relative">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
              </div>
              <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">Déjà membre ?</span>
              </div>
            </div>

            <div class="text-center">
              <a href="{{ route('logine') }}"
                class="text-primary-600 font-medium hover:underline flex items-center justify-center gap-1">
                <i class="fas fa-sign-in-alt"></i> Connectez-vous ici
              </a>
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

  <script>
    // Afficher/masquer le mot de passe
    function togglePassword(id) {
      const input = document.getElementById(id);
      const icon = input.nextElementSibling.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }

    // Indicateur de force du mot de passe
    document.getElementById('password').addEventListener('input', function (e) {
      const password = e.target.value;
      const strengthBars = [
        document.getElementById('strength-1'),
        document.getElementById('strength-2'),
        document.getElementById('strength-3'),
        document.getElementById('strength-4')
      ];
      const hint = document.getElementById('password-hint');

      // Réinitialiser
      strengthBars.forEach(bar => bar.className = 'password-strength w-1/4 bg-gray-200 rounded-full');

      if (password.length === 0) {
        hint.textContent = 'Le mot de passe doit contenir au moins 8 caractères';
        return;
      }

      if (password.length < 8) {
        hint.textContent = 'Trop court (minimum 8 caractères)';
        return;
      }

      let strength = 0;

      // Longueur
      if (password.length >= 8) strength++;
      if (password.length >= 12) strength++;

      // Complexité
      if (/[A-Z]/.test(password)) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[^A-Za-z0-9]/.test(password)) strength++;

      // Limiter à 4
      strength = Math.min(strength, 4);

      // Mettre à jour les barres
      for (let i = 0; i < strength; i++) {
        let color;
        if (strength === 1) color = 'bg-red-500';
        else if (strength === 2) color = 'bg-yellow-500';
        else if (strength === 3) color = 'bg-blue-500';
        else color = 'bg-green-500';

        strengthBars[i].classList.add(color);
      }

      // Mettre à jour l'indice
      const hints = [
        'Faible',
        'Moyen',
        'Fort',
        'Très fort'
      ];
      hint.textContent = hints[strength - 1] + (strength === 4 ? ' 🔒' : '');
    });
  </script>
</body>

</html>