<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MarchéConnect - Votre marché digital 100% Ivoirien</title>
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
            fadeIn: 'fadeIn 1s ease-in-out forwards',
            float: 'float 3s ease-in-out infinite',
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: 0 },
              '100%': { opacity: 1 },
            },
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-10px)' }
            }
          },
        }
      }
    };
  </script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
    }

    .gradient-text {
      background: linear-gradient(90deg, #2563eb, #7c3aed);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .card-hover {
      transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .btn-hover {
      transition: all 0.3s ease;
    }

    .btn-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .nav-link {
      position: relative;
    }

    .nav-link:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -2px;
      left: 0;
      background-color: #2563eb;
      transition: width 0.3s ease;
    }

    .nav-link:hover:after {
      width: 100%;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

  <!-- Navbar -->
  <header class="sticky top-0 bg-white shadow-lg z-50 backdrop-blur-sm bg-opacity-90">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
      <div class="flex items-center space-x-3">
        <div class="bg-gradient-to-r from-primary-600 to-secondary-600 p-2 rounded-lg">
          <i class="fas fa-store text-white text-xl"></i>
        </div>
        <span class="text-2xl font-bold gradient-text">MarchéConnect</span>
      </div>
      <nav class="hidden md:flex space-x-8">
        <a href="/accueiler" class="nav-link text-gray-700 hover:text-primary-600 font-medium flex items-center">
          <i class="fas fa-home mr-2"></i> Accueil
        </a>
        <a href="{{ route('registere') }}"
          class="nav-link text-gray-700 hover:text-primary-600 font-medium flex items-center">
          <i class="fas fa-user-tie mr-2"></i> Devenir vendeur
        </a>
        <a href="{{ route('logine') }}"
          class="nav-link text-gray-700 hover:text-primary-600 font-medium flex items-center">
          <i class="fas fa-user-circle mr-2"></i> Espace membre
        </a>
      </nav>
      <div class="md:hidden">
        <button class="text-gray-700 hover:text-primary-600 focus:outline-none">
          <i class="fas fa-bars text-2xl"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative h-screen bg-cover bg-center bg-no-repeat"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4 animate-fadeIn">
      <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 text-white leading-tight">
        Votre marché 100% digital <br>
        <span class="text-accent">Made in Cameroun</span>
      </h1>
      <p class="text-lg md:text-xl text-gray-200 max-w-2xl mb-10">
        La plateforme qui connecte les commerçants et consommateurs ivoiriens avec simplicité et efficacité.
      </p>
      <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('registere') }}"
          class="bg-accent hover:bg-yellow-500 text-gray-900 font-bold py-3 px-8 rounded-full transition-all duration-300 btn-hover shadow-lg">
          Commencer maintenant <i class="fas fa-arrow-right ml-2"></i>
        </a>
        <a href="#services"
          class="border-2 border-white text-white hover:bg-white/10 py-3 px-8 rounded-full transition-all duration-300 btn-hover">
          <i class="fas fa-play-circle mr-2"></i> Voir la démo
        </a>
      </div>
    </div>
    <div class="absolute bottom-10 left-0 right-0 flex justify-center animate-float">
      <a href="#services" class="text-white text-2xl">
        <i class="fas fa-chevron-down"></i>
      </a>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-20 bg-gradient-to-br from-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="max-w-3xl mx-auto">
        <span class="inline-block mb-3 text-sm font-semibold text-primary-600 bg-primary-50 px-3 py-1 rounded-full">
          NOTRE SOLUTION
        </span>
        <h2 class="text-3xl sm:text-4xl font-bold mb-6 text-gray-800">
          Comment MarchéConnect <span class="gradient-text">vous simplifie la vie</span>
        </h2>
        <p class="text-lg text-gray-600">
          Une plateforme tout-en-un conçue spécialement pour le marché ivoirien, avec des fonctionnalités adaptées à vos
          besoins.
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8 mt-16">
        <!-- Carte Vendeurs -->
        <div class="bg-white p-8 rounded-2xl shadow-md card-hover border border-gray-100">
          <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-store text-primary-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold mb-4 text-gray-800">Pour les vendeurs</h3>
          <ul class="space-y-3 text-gray-600 text-left">
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Boutique en ligne clé en main</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Gestion simplifiée des stocks</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Paiements sécurisés</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Statistiques de ventes détaillées</span>
            </li>
          </ul>
          <a href="{{ route('registere') }}"
            class="mt-6 inline-flex items-center font-medium text-primary-600 hover:text-primary-700">
            Créer ma boutique <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>

        <!-- Carte Acheteurs -->
        <div class="bg-white p-8 rounded-2xl shadow-md card-hover border border-gray-100 transform scale-105 z-10">
          <div class="bg-secondary-100 w-16 h-16 rounded-full flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-shopping-basket text-secondary-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold mb-4 text-gray-800">Pour les acheteurs</h3>
          <ul class="space-y-3 text-gray-600 text-left">
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Produits 100% camerounais</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Livraison express</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Paiement mobile ou carte</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Support client réactif</span>
            </li>
          </ul>
          <a href="{{ route('client.dashboard') }}"
            class="mt-6 inline-flex items-center font-medium text-secondary-600 hover:text-secondary-700">
            Découvrir les produits <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>

        <!-- Carte Avantages -->
        <div class="bg-white p-8 rounded-2xl shadow-md card-hover border border-gray-100">
          <div class="bg-accent/10 w-16 h-16 rounded-full flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-star text-accent text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold mb-4 text-gray-800">Avantages exclusifs</h3>
          <ul class="space-y-3 text-gray-600 text-left">
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>0% de commission les 3 premiers mois</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Formations e-commerce gratuites</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Promotion sur notre réseau</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
              <span>Programme fidélité avantageux</span>
            </li>
          </ul>
          <a href="#advantages" class="mt-6 inline-flex items-center font-medium text-accent hover:text-yellow-600">
            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistiques Section -->
  <section class="py-20 bg-gradient-to-r from-primary-600 to-secondary-600 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-4 text-center gap-8">
      <div class="p-6 rounded-xl bg-white/10 backdrop-blur-sm">
        <h3 class="text-4xl font-bold mb-2">+15,743</h3>
        <p class="text-blue-100">Transactions réussies</p>
      </div>
      <div class="p-6 rounded-xl bg-white/10 backdrop-blur-sm">
        <h3 class="text-4xl font-bold mb-2">+3,428</h3>
        <p class="text-blue-100">Commerçants actifs</p>
      </div>
      <div class="p-6 rounded-xl bg-white/10 backdrop-blur-sm">
        <h3 class="text-4xl font-bold mb-2">98.7%</h3>
        <p class="text-blue-100">Satisfaction clients</p>
      </div>
      <div class="p-6 rounded-xl bg-white/10 backdrop-blur-sm">
        <h3 class="text-4xl font-bold mb-2">24h</h3>
        <p class="text-blue-100">Livraison moyenne</p>
      </div>
    </div>
  </section>

  <!-- Produits phares -->
  <section id="products" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block mb-3 text-sm font-semibold text-accent bg-yellow-50 px-3 py-1 rounded-full">
          NOS CATÉGORIES
        </span>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-gray-800">
          Découvrez nos <span class="gradient-text">produits populaires</span>
        </h2>
        <p class="text-lg text-gray-600">
          Une sélection des meilleures catégories pour répondre à tous vos besoins.
        </p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Catégorie Alimentation -->
        <div class="group relative overflow-hidden rounded-2xl shadow-lg card-hover">
          <img
            src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
            alt="Alimentation" class="h-64 w-full object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <h3 class="text-xl font-bold mb-1">Alimentation</h3>
            <p class="text-sm text-gray-200">Produits frais et locaux</p>
            <a href="#" class="mt-3 inline-flex items-center text-sm font-medium text-white hover:text-accent">
              Voir les produits <i class="fas fa-arrow-right ml-2"></i>
            </a>
          </div>
        </div>

        <!-- Ajoutez 3 autres catégories de la même manière -->
      </div>
    </div>
  </section>

  <!-- Témoignages -->
  <section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block mb-3 text-sm font-semibold text-primary-600 bg-primary-50 px-3 py-1 rounded-full">
          TÉMOIGNAGES
        </span>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-gray-800">
          Ils nous <span class="gradient-text">font confiance</span>
        </h2>
        <p class="text-lg text-gray-600">
          Découvrez ce que nos utilisateurs disent de leur expérience MarchéConnect.
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <!-- Témoignage 1 -->
        <div class="bg-white p-8 rounded-2xl shadow-md card-hover">
          <div class="flex mb-4 text-yellow-400">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
              class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <blockquote class="italic text-gray-700 mb-6">
            "En 6 mois sur MarchéConnect, mon chiffre d'affaires a augmenté de 300%. L'interface est tellement simple
            que même mes employés les moins technophiles l'ont adoptée immédiatement."
          </blockquote>
          <div class="flex items-center">
            <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Amina"
              class="w-12 h-12 rounded-full object-cover">
            <div class="ml-4">
              <h4 class="font-bold text-gray-800">Amina K.</h4>
              <span class="text-sm text-gray-500">Gérante de SuperMarché Abidjan</span>
            </div>
          </div>
        </div>

        <!-- Ajoutez 2 autres témoignages de la même manière -->
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-20 bg-gradient-to-r from-primary-600 to-secondary-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl sm:text-4xl font-bold mb-6">Prêt à révolutionner votre commerce ?</h2>
      <p class="text-xl text-blue-100 mb-8">
        Rejoignez la première plateforme de commerce digitale en Côte d'Ivoire et bénéficiez de nos avantages exclusifs.
      </p>

      <div class="grid sm:grid-cols-2 gap-6 mb-10 max-w-md mx-auto">
        <div class="bg-white/10 p-4 rounded-lg backdrop-blur-sm">
          <i class="fas fa-rocket text-3xl mb-3 text-accent"></i>
          <h3 class="font-bold mb-2">Démarrage rapide</h3>
          <p class="text-sm text-blue-100">Votre boutique en ligne en moins de 10 minutes</p>
        </div>
        <div class="bg-white/10 p-4 rounded-lg backdrop-blur-sm">
          <i class="fas fa-headset text-3xl mb-3 text-accent"></i>
          <h3 class="font-bold mb-2">Support 24/7</h3>
          <p class="text-sm text-blue-100">Une équipe à votre écoute en permanence</p>
        </div>
      </div>

      <a href="{{ route('registere') }}"
        class="inline-block bg-accent hover:bg-yellow-500 text-gray-900 font-bold px-10 py-4 rounded-full shadow-xl transition-all duration-300 btn-hover">
        S'inscrire gratuitement <i class="fas fa-arrow-right ml-2"></i>
      </a>
      <p class="mt-4 text-sm text-blue-200">
        <i class="fas fa-lock mr-1"></i> Aucune carte bancaire requise - Essai gratuit de 14 jours
      </p>
    </div>
    <!-- image pour le chatbox-->
    <a href="{{ route('chatbox') }}"
      class="fixed bottom-6 right-6 z-50 shadow-lg rounded-full bg-white p-3 hover:scale-110 transition-all duration-300">
      <img src="{{ asset('images/chat.jpg') }}" alt="Chatbox" class="w-12 h-12 rounded-full object-cover" />
    </a>

  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-4 gap-10">
      <div>
        <div class="flex items-center mb-6">
          <div class="bg-gradient-to-r from-primary-600 to-secondary-600 p-2 rounded-lg mr-3">
            <i class="fas fa-store text-white"></i>
          </div>
          <span class="text-2xl font-bold gradient-text">MarchéConnect</span>
        </div>
        <p class="text-gray-400 mb-6">
          La plateforme de commerce digitale qui connecte les commerçants et consommateurs en Côte d'Ivoire.
        </p>
        <div class="flex space-x-4">
          <a href="#" class="text-gray-400 hover:text-white text-xl transition-colors">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white text-xl transition-colors">
            <i class="fab fa-whatsapp"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white text-xl transition-colors">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="text-gray-400 hover:text-white text-xl transition-colors">
            <i class="fab fa-linkedin-in"></i>
          </a>
        </div>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-6 text-white">Pour les vendeurs</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-primary-400"></i> Créer ma boutique
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-primary-400"></i> Tarifs et commissions
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-primary-400"></i> Formations e-commerce
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-primary-400"></i> Solutions de livraison
            </a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-6 text-white">Pour les acheteurs</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-secondary-400"></i> Comment commander
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-secondary-400"></i> Modes de paiement
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-secondary-400"></i> Programme fidélité
            </a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
              <i class="fas fa-chevron-right text-xs mr-2 text-secondary-400"></i> Questions fréquentes
            </a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-6 text-white">Contactez-nous</h4>
        <address class="not-italic">
          <div class="flex items-start mb-4">
            <i class="fas fa-map-marker-alt mt-1 mr-3 text-primary-400"></i>
            <span class="text-gray-400">Plateau, Rue du Commerce, Abidjan, Côte d'Ivoire</span>
          </div>
          <div class="flex items-center mb-4">
            <i class="fas fa-phone-alt mr-3 text-primary-400"></i>
            <span class="text-gray-400">+225 01 23 45 67 89</span>
          </div>
          <div class="flex items-center mb-4">
            <i class="fas fa-envelope mr-3 text-primary-400"></i>
            <span class="text-gray-400">contact@marcheconnect.ci</span>
          </div>
          <div class="flex items-center">
            <i class="fas fa-clock mr-3 text-primary-400"></i>
            <span class="text-gray-400">Lun-Ven: 8h-19h | Sam: 9h-13h</span>
          </div>
        </address>
      </div>
    </div>

    <div class="mt-16 pt-8 border-t border-gray-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
        <p class="text-gray-500 text-sm mb-4 md:mb-0">
          &copy; 2023 MarchéConnect. Tous droits réservés.
        </p>
        <div class="flex space-x-6">
          <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Conditions générales</a>
          <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Politique de confidentialité</a>
          <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Mentions légales</a>
        </div>
      </div>
    </div>
  </footer>

</body>

</html>