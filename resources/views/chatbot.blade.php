<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assistant Virtuel – MarchéConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --user-color: #4cc9f0;
            --bot-color: #7209b7;
            --background-color: #f8f9fa;
            --text-color: #2b2d42;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --error-color: #e63946;
            --success-color: #2a9d8f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            line-height: 1.5;
        }

        .chat-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 80vh;
            position: relative;
        }

        .chat-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .chat-header h2 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 500;
        }

        .chat-status {
            position: absolute;
            right: 20px;
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 3px 8px;
            border-radius: 10px;
        }

        #chatbox {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
            background-color: #f5f7fb;
            scroll-behavior: smooth;
        }

        .message {
            max-width: 85%;
            padding: 12px 15px;
            border-radius: 18px;
            line-height: 1.4;
            position: relative;
            animation: fadeIn 0.3s ease-out;
            word-wrap: break-word;
        }

        .user-message {
            align-self: flex-end;
            background-color: var(--user-color);
            color: white;
            border-bottom-right-radius: 5px;
        }

        .bot-message {
            align-self: flex-start;
            background-color: white;
            color: var(--text-color);
            border-bottom-left-radius: 5px;
            box-shadow: var(--shadow);
        }

        .message-time {
            display: block;
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 5px;
            text-align: right;
        }

        .input-area {
            display: flex;
            padding: 15px;
            background-color: white;
            border-top: 1px solid #e9ecef;
            position: relative;
        }

        #userInput {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            border-radius: 25px;
            outline: none;
            font-family: inherit;
            transition: border 0.3s;
        }

        #userInput:focus {
            border-color: var(--primary-color);
        }

        #sendButton {
            background-color: var(--primary-color);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-left: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #sendButton:hover {
            background-color: var(--secondary-color);
        }

        #sendButton:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .typing-indicator {
            display: flex;
            padding: 10px 15px;
            background-color: white;
            border-radius: 18px;
            align-self: flex-start;
            box-shadow: var(--shadow);
            margin-bottom: 5px;
            width: fit-content;
        }

        .typing-indicator span {
            height: 8px;
            width: 8px;
            background-color: #6c757d;
            border-radius: 50%;
            display: inline-block;
            margin: 0 2px;
            animation: bounce 1.5s infinite ease-in-out;
        }

        .quick-replies {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .quick-reply {
            background-color: #e9ecef;
            border: none;
            border-radius: 15px;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .quick-reply:hover {
            background-color: #dee2e6;
            transform: translateY(-2px);
        }

        .error-message {
            color: var(--error-color);
            background-color: rgba(230, 57, 70, 0.1);
            border-left: 3px solid var(--error-color);
            padding: 10px;
            margin: 5px 0;
            border-radius: 0 5px 5px 0;
            font-size: 0.9rem;
        }

        .bot-icon {
            color: var(--bot-color);
            margin-right: 5px;
        }

        .user-icon {
            margin-left: 5px;
        }

        .suggestions-title {
            font-size: 0.8rem;
            color: #6c757d;
            margin: 10px 0 5px 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounce {

            0%,
            60%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-5px);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            body {
                padding: 10px;
                height: 100vh;
            }

            .chat-container {
                height: 95vh;
                border-radius: 10px;
            }

            .message {
                max-width: 90%;
            }
        }

        /* Scrollbar styling */
        #chatbox::-webkit-scrollbar {
            width: 6px;
        }

        #chatbox::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #chatbox::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        #chatbox::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">
            <i class="fas fa-robot"></i>
            <h2>Assistant Virtuel</h2>
            <span class="chat-status" id="connectionStatus">En ligne</span>
        </div>

        <div id="chatbox">
            <div class="message bot-message">
                <i class="fas fa-robot bot-icon"></i>
                Bonjour ! 👋 Je suis votre assistant virtuel MarchéConnect. Comment puis-je vous aider aujourd'hui ?
                <div class="suggestions-title">Suggestions :</div>
                <div class="quick-replies">
                    <button class="quick-reply" onclick="insertQuickReply('Quels produits sont disponibles ?')">
                        <i class="fas fa-shopping-bag"></i> Produits
                    </button>
                    <button class="quick-reply" onclick="insertQuickReply('Quelles sont les promotions en cours ?')">
                        <i class="fas fa-tag"></i> Promotions
                    </button>
                    <button class="quick-reply" onclick="insertQuickReply('Quel est l\'état des stocks ?')">
                        <i class="fas fa-boxes"></i> Stocks
                    </button>
                    <button class="quick-reply" onclick="insertQuickReply('Quels produits sont en rupture ?')">
                        <i class="fas fa-exclamation-triangle"></i> Rupture
                    </button>
                </div>
            </div>
        </div>

        <div class="input-area">
            <input type="text" id="userInput" placeholder="Tapez votre message ici..." autocomplete="off">
            <button id="sendButton" onclick="sendMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        // Fonction pour obtenir l'heure actuelle formatée
        function getCurrentTime() {
            const now = new Date();
            return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
        }

        // Fonction pour ajouter un message dans le chat
        function addMessage(message, type) {
            const chatbox = document.getElementById('chatbox');
            const time = getCurrentTime();

            if (type === 'user') {
                chatbox.innerHTML += `
                    <div class="message user-message">
                        ${message}
                        <span class="message-time">${time} <i class="fas fa-user user-icon"></i></span>
                    </div>`;
            } else if (type === 'bot') {
                chatbox.innerHTML += `
                    <div class="message bot-message">
                        <i class="fas fa-robot bot-icon"></i>
                        ${message}
                        <span class="message-time">${time}</span>
                    </div>`;
            } else if (type === 'error') {
                chatbox.innerHTML += `
                    <div class="message bot-message">
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> ${message}
                        </div>
                        <span class="message-time">${time}</span>
                    </div>`;
            }

            chatbox.scrollTop = chatbox.scrollHeight;
        }

        // Fonction pour afficher l'indicateur de saisie
        function showTypingIndicator() {
            const chatbox = document.getElementById('chatbox');
            chatbox.innerHTML += `
                <div class="typing-indicator" id="typingIndicator">
                    <span></span><span></span><span></span>
                </div>`;
            chatbox.scrollTop = chatbox.scrollHeight;
        }

        // Fonction pour masquer l'indicateur de saisie
        function hideTypingIndicator() {
            const indicator = document.getElementById('typingIndicator');
            if (indicator) indicator.remove();
        }

        // Fonction pour envoyer un message
        async function sendMessage() {
            const input = document.getElementById('userInput');
            const message = input.value.trim();
            if (message === '') return;

            // Désactiver le bouton pendant l'envoi
            const sendButton = document.getElementById('sendButton');
            sendButton.disabled = true;

            // Ajouter le message de l'utilisateur
            addMessage(message, 'user');
            input.value = '';

            // Afficher l'indicateur de saisie
            showTypingIndicator();

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const response = await fetch('/api/chatbot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ message })
                });


                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error("Erreur serveur : " + errorText);
                }

                const data = await response.json();

                // Masquer l'indicateur de saisie
                hideTypingIndicator();

                // Ajouter la réponse du bot
                if (data.response) {
                    addMessage(data.response, 'bot');
                } else {
                    addMessage("Je n'ai pas pu comprendre votre demande. Pouvez-vous reformuler ?", 'bot');
                }

                // Mettre à jour le statut de connexion
                document.getElementById('connectionStatus').textContent = "En ligne";
                document.getElementById('connectionStatus').style.color = "inherit";
            } catch (error) {
                console.error('Erreur:', error);
                hideTypingIndicator();
                addMessage("Désolé, je rencontre des difficultés techniques. Veuillez réessayer plus tard.", 'error');

                // Mettre à jour le statut de connexion
                document.getElementById('connectionStatus').textContent = "Hors ligne";
                document.getElementById('connectionStatus').style.color = "var(--error-color)";
            } finally {
                // Réactiver le bouton
                sendButton.disabled = false;
                input.focus();
            }
        }

        // Fonction pour insérer une réponse rapide
        function insertQuickReply(text) {
            const input = document.getElementById('userInput');
            input.value = text;
            input.focus();
        }

        // Gestionnaire d'événement pour la touche Entrée
        document.getElementById('userInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Focus automatique sur le champ de saisie au chargement
        window.addEventListener('DOMContentLoaded', () => {
            document.getElementById('userInput').focus();
        });

        // Vérification de la connexion
        async function checkConnection() {
            try {
                const response = await fetch('/api/health');
                if (!response.ok) {
                    throw new Error('Connection error');
                }
                document.getElementById('connectionStatus').textContent = "En ligne";
                document.getElementById('connectionStatus').style.color = "inherit";
            } catch (error) {
                document.getElementById('connectionStatus').textContent = "Hors ligne";
                document.getElementById('connectionStatus').style.color = "var(--error-color)";
            }
        }

        // Vérifier la connexion toutes les minutes
        setInterval(checkConnection, 60000);
        checkConnection(); // Vérification initiale
    </script>
</body>

</html>