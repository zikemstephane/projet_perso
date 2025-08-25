<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres Vendeur - MaPlateforme</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <style>
        /* Styles de base */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }

        .seller-dashboard {
            display: flex;
            min-height: 100vh;
        }

        .seller-sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }

        .seller-sidebar nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .seller-sidebar nav li {
            padding: 10px 20px;
        }

        .seller-sidebar nav a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .seller-sidebar nav li.active {
            background-color: #34495e;
        }

        .seller-settings {
            flex: 1;
            padding: 30px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .settings-tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }

        .tab-btn.active {
            border-bottom: 3px solid #3498db;
            color: #3498db;
            font-weight: bold;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group input[type="password"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            max-width: 500px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
        }

        .checkbox-group input {
            margin-right: 10px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .radio-group label {
            font-weight: normal;
            display: flex;
            align-items: center;
        }

        .radio-group input {
            margin-right: 5px;
        }

        .btn-save {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-save:hover {
            background-color: #2980b9;
        }

        .btn-edit,
        .btn-enable {
            background-color: #f39c12;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-edit:hover,
        .btn-enable:hover {
            background-color: #e67e22;
        }

        .payment-methods {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .method {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            flex: 1;
            max-width: 300px;
        }

        .security-features {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }
    </style>
    <div class="seller-dashboard">
        <!-- Menu latéral -->
        <aside class="seller-sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.html">Tableau de bord</a></li>
                    <li><a href="products.html">Produits</a></li>
                    <li><a href="orders.html">Commandes</a></li>
                    <li><a href="stats.html">Statistiques</a></li>
                    <li class="active"><a href="settings.html">Paramètres</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Contenu principal -->
        <main class="seller-settings">
            <h1>Paramètres du compte vendeur</h1>

            <!-- Onglets -->
            <div class="settings-tabs">
                <button class="tab-btn active" data-tab="account">Compte</button>
                <button class="tab-btn" data-tab="boutique">Boutique</button>
                <button class="tab-btn" data-tab="paiement">Paiements</button>
                <button class="tab-btn" data-tab="notifications">Notifications</button>
                <button class="tab-btn" data-tab="security">Sécurité</button>
            </div>

            <!-- Contenu des onglets -->
            <div class="tab-content active" id="account">
                <h2>Informations du compte</h2>
                <form>
                    <div class="form-group">
                        <label for="seller-name">Nom complet</label>
                        <input type="text" id="seller-name" value="Jean Dupont">
                    </div>
                    <div class="form-group">
                        <label for="seller-email">Email</label>
                        <input type="email" id="seller-email" value="jean.dupont@example.com">
                    </div>
                    <div class="form-group">
                        <label for="seller-phone">Téléphone</label>
                        <input type="tel" id="seller-phone" value="+33 6 12 34 56 78">
                    </div>
                    <button type="submit" class="btn-save">Enregistrer les modifications</button>
                </form>
            </div>

            <div class="tab-content" id="boutique">
                <h2>Paramètres de la boutique</h2>
                <form>
                    <div class="form-group">
                        <label for="shop-name">Nom de la boutique</label>
                        <input type="text" id="shop-name" value="Boutique de Jean">
                    </div>
                    <div class="form-group">
                        <label for="shop-desc">Description</label>
                        <textarea id="shop-desc">Articles artisanaux fabriqués en France</textarea>
                    </div>
                    <div class="form-group">
                        <label for="shop-logo">Logo</label>
                        <input type="file" id="shop-logo">
                    </div>
                    <div class="form-group">
                        <label for="shop-address">Adresse</label>
                        <textarea id="shop-address">15 Rue du Commerce, 75001 Paris, France</textarea>
                    </div>
                    <button type="submit" class="btn-save">Enregistrer les modifications</button>
                </form>
            </div>

            <div class="tab-content" id="paiement">
                <h2>Méthodes de paiement</h2>
                <div class="payment-methods">
                    <div class="method">
                        <h3>Compte bancaire</h3>
                        <p>FR76 XXXX XXXX XXXX XXXX XXX</p>
                        <button class="btn-edit">Modifier</button>
                    </div>
                    <div class="method">
                        <h3>PayPal</h3>
                        <p>jean.dupont@example.com</p>
                        <button class="btn-edit">Modifier</button>
                    </div>
                </div>
                <h3>Préférences de paiement</h3>
                <form>
                    <div class="form-group">
                        <label for="payout-frequency">Fréquence de versement</label>
                        <select id="payout-frequency">
                            <option value="weekly">Hebdomadaire</option>
                            <option value="biweekly" selected>Bi-hebdomadaire</option>
                            <option value="monthly">Mensuel</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-save">Enregistrer les préférences</button>
                </form>
            </div>

            <div class="tab-content" id="notifications">
                <h2>Préférences de notification</h2>
                <form>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="notif-orders" checked>
                        <label for="notif-orders">Nouvelles commandes</label>
                    </div>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="notif-reviews" checked>
                        <label for="notif-reviews">Nouveaux avis</label>
                    </div>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="notif-messages">
                        <label for="notif-messages">Messages des clients</label>
                    </div>
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="notif-promo" checked>
                        <label for="notif-promo">Promotions et actualités</label>
                    </div>
                    <div class="form-group">
                        <label>Méthode de notification</label>
                        <div class="radio-group">
                            <input type="radio" id="notif-email" name="notif-method" checked>
                            <label for="notif-email">Email</label>
                            <input type="radio" id="notif-sms" name="notif-method">
                            <label for="notif-sms">SMS</label>
                            <input type="radio" id="notif-both" name="notif-method">
                            <label for="notif-both">Les deux</label>
                        </div>
                    </div>
                    <button type="submit" class="btn-save">Enregistrer les préférences</button>
                </form>
            </div>

            <div class="tab-content" id="security">
                <h2>Sécurité du compte</h2>
                <form>
                    <div class="form-group">
                        <label for="current-pwd">Mot de passe actuel</label>
                        <input type="password" id="current-pwd">
                    </div>
                    <div class="form-group">
                        <label for="new-pwd">Nouveau mot de passe</label>
                        <input type="password" id="new-pwd">
                    </div>
                    <div class="form-group">
                        <label for="confirm-pwd">Confirmer le nouveau mot de passe</label>
                        <input type="password" id="confirm-pwd">
                    </div>
                    <button type="submit" class="btn-save">Mettre à jour le mot de passe</button>
                </form>
                <div class="security-features">
                    <h3>Authentification à deux facteurs</h3>
                    <p>Actuellement désactivée</p>
                    <button class="btn-enable">Activer la 2FA</button>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gestion des onglets
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Retirer la classe active de tous les boutons et contenus
                    tabBtns.forEach(b => b.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));

                    // Ajouter la classe active au bouton cliqué
                    btn.classList.add('active');

                    // Afficher le contenu correspondant
                    const tabId = btn.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Autres fonctionnalités pourraient être ajoutées ici
        });
    </script>
</body>

</html>