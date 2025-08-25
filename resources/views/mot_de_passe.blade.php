<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Récupération de mot de passe - Online Store</title>

  <!-- Tailwind CSS -->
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
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: 0, transform: 'translateY(10px)' },
              '100%': { opacity: 1, transform: 'translateY(0)' }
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

    .password-toggle {
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .password-toggle:hover {
      color: #2563eb;
    }
  </style>
</head>

<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-white shadow-lg px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div class="text-primary-600 font-bold text-xl flex items-center gap-2">
        <div class="bg-primary-600 p-2 rounded-lg">
          <i class="fas fa-store text-white"></i>
        </div>
        <span>Online Store</span>
      </div>
      <a href="/connexion" class="text-primary-600 hover:underline flex items-center gap-1">
        <i class="fas fa-sign-in-alt"></i> Retour à la connexion
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="flex-grow flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-xl shadow-xl overflow-hidden card-hover animate-fade-in">
      <!-- Header -->
      <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-6 text-center text-white">
        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
          <i class="fas fa-key text-2xl"></i>
        </div>
        <h1 class="text-xl font-bold">Récupération de mot de passe</h1>
        <p class="text-sm opacity-90 mt-1">Suivez les étapes pour réinitialiser votre mot de passe</p>
      </div>

      <!-- Form Steps -->
      <div class="p-6">
        <!-- Step 1: Email Input -->
        <div id="step1" class="space-y-5">
          <div class="text-center text-gray-600 text-sm">
            <p>Entrez l'adresse email associée à votre compte pour recevoir un lien de réinitialisation.</p>
          </div>

          <form id="emailForm" class="space-y-4" action="{{ route('envoyer.code') }}" method="POST">
            @csrf
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                <i class="fas fa-envelope text-gray-500"></i> Adresse email
              </label>
              <div class="relative">
                <input type="email" id="recoveryEmail" required placeholder="votre@email.com"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
              </div>
            </div>

            <button type="button" onclick="showStep(2)"
              class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold py-3 px-4 rounded-lg transition-all btn-hover flex items-center justify-center gap-2">
              <i class="fas fa-paper-plane"></i> Envoyer le lien
            </button>
          </form>
        </div>

        <!-- Step 2: Code Verification -->
        <div id="step2" class="space-y-5 hidden">
          <div class="text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-check text-green-600"></i>
            </div>
            <h2 class="font-bold text-gray-800">Email envoyé !</h2>
            <p class="text-sm text-gray-600 mt-1">Nous avons envoyé un code à 6 chiffres à votre adresse email.</p>
          </div>

          <form id="codeForm" class="space-y-4">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Code de vérification</label>
              <div class="flex space-x-2">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <input type="text" maxlength="1" pattern="[0-9]"
                  class="w-full h-12 text-center text-xl border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
              </div>
              <p class="text-xs text-gray-500 mt-2">Vous n'avez pas reçu de code ? <button type="button"
                  class="text-primary-600 hover:underline">Renvoyer</button></p>
            </div>

            <button type="button" onclick="showStep(3)"
              class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold py-3 px-4 rounded-lg transition-all btn-hover flex items-center justify-center gap-2">
              <i class="fas fa-check-circle"></i> Vérifier le code
            </button>
          </form>
        </div>

        <!-- Step 3: New Password -->
        <div id="step3" class="space-y-5 hidden">
          <div class="text-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
              <i class="fas fa-lock text-blue-600"></i>
            </div>
            <h2 class="font-bold text-gray-800">Nouveau mot de passe</h2>
            <p class="text-sm text-gray-600 mt-1">Créez un nouveau mot de passe sécurisé</p>
          </div>

          <form id="passwordForm" class="space-y-4">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                <i class="fas fa-lock text-gray-500"></i> Nouveau mot de passe
              </label>
              <div class="relative">
                <input type="password" id="newPassword" required placeholder="••••••••"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <button type="button" onclick="togglePassword('newPassword')"
                  class="password-toggle absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              <div class="flex gap-1 mt-2">
                <div id="strength-1" class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                <div id="strength-2" class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                <div id="strength-3" class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
                <div id="strength-4" class="h-1 w-1/4 bg-gray-200 rounded-full"></div>
              </div>
              <p id="password-hint" class="text-xs text-gray-500 mt-1">Le mot de passe doit contenir au moins 8
                caractères</p>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700 flex items-center gap-1">
                <i class="fas fa-lock text-gray-500"></i> Confirmer le mot de passe
              </label>
              <div class="relative">
                <input type="password" id="confirmPassword" required placeholder="••••••••"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent pl-10">
                <i class="fas fa-key absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <button type="button" onclick="togglePassword('confirmPassword')"
                  class="password-toggle absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <button type="submit"
              class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 px-4 rounded-lg transition-all btn-hover flex items-center justify-center gap-2">
              <i class="fas fa-save"></i> Enregistrer le nouveau mot de passe
            </button>
          </form>
        </div>

        <!-- Step 4: Success -->
        <div id="step4" class="space-y-5 hidden">
          <div class="text-center py-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Mot de passe réinitialisé !</h2>
            <p class="text-gray-600 mt-2">Votre mot de passe a été changé avec succès.</p>
            <div class="mt-6">
              <a href="/connexion"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-6 rounded-lg transition">
                <i class="fas fa-sign-in-alt"></i> Se connecter
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-4 text-center text-sm">
    <div class="max-w-7xl mx-auto px-6">
      &copy; {{ date('Y') }} Online Store - Tous droits réservés
    </div>
  </footer>

  <script>
    // Gestion des étapes
    function showStep(stepNumber) {
      // Masquer toutes les étapes
      document.querySelectorAll('[id^="step"]').forEach(step => {
        step.classList.add('hidden');
      });

      // Afficher l'étape demandée
      document.getElementById(`step${stepNumber}`).classList.remove('hidden');

      // Si dernière étape, ajouter un délai avant redirection
      if (stepNumber === 4) {
        setTimeout(() => {
          window.location.href = '/connexion';
        }, 3000);
      }
    }

    // Basculer la visibilité du mot de passe stephane.kuete@institutsaintjean.org   ruyisskutm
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
    document.getElementById('newPassword').addEventListener('input', function (e) {
      const password = e.target.value;
      const strengthBars = [
        document.getElementById('strength-1'),
        document.getElementById('strength-2'),
        document.getElementById('strength-3'),
        document.getElementById('strength-4')
      ];
      const hint = document.getElementById('password-hint');

      // Réinitialiser
      strengthBars.forEach(bar => bar.className = 'h-1 w-1/4 bg-gray-200 rounded-full');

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

    // Gestion des champs de code à 6 chiffres
    const codeInputs = document.querySelectorAll('#codeForm input');
    codeInputs.forEach((input, index) => {
      input.addEventListener('input', function () {
        if (this.value.length === 1) {
          if (index < codeInputs.length - 1) {
            codeInputs[index + 1].focus();
          }
        }
      });

      input.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && this.value.length === 0) {
          if (index > 0) {
            codeInputs[index - 1].focus();
          }
        }
      });
    });
  </script>
</body>

</html>