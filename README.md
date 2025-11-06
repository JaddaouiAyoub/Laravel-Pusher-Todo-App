📝 Todo App — Backend Laravel 12

API RESTful développée avec Laravel 12, permettant la gestion des tâches (CRUD) avec authentification JWT et notifications en temps réel via Pusher.

🚀 Fonctionnalités principales

✅ Authentification (Register / Login / Logout) via JWT

📋 Gestion des tâches : création, lecture, mise à jour, suppression

🔐 Routes protégées par middleware auth:api

🔔 Notifications temps réel (via Laravel Broadcasting + Pusher) à chaque création de tâche

🗄️ Persistance des données avec MySQL

🧩 Technologies utilisées
    Outil             /       Lib	Rôle
Laravel 12	            Framework backend principal
MySQL	                Base de données relationnelle
JWT Auth	            Gestion de l’authentification
Pusher	                Diffusion temps réel (WebSockets)
Broadcasting Events	    Envoi d’événements Laravel côté client

⚙️ Prérequis

Avant de démarrer, assurez-vous d’avoir installé :

PHP ≥ 8.2

Composer

MySQL (en local ou distant)

Node.js + NPM

Compte Pusher
 (gratuit)

🔧 Installation rapide
# 1️⃣ Cloner le projet
git clone https://github.com/JaddaouiAyoub/Laravel-Pusher-Todo-App.git
cd Laravel-Pusher-Todo-App

# 2️⃣ Installer les dépendances PHP
composer install

# 3️⃣ Configurer l’environnement
cp .env.example .env

# 4️⃣ Modifier le fichier .env :
# - DB_CONNECTION=mysql
# - DB_HOST=127.0.0.1
# - DB_DATABASE=todo-app
# - DB_USERNAME=root
# - DB_PASSWORD=
# - BROADCAST_DRIVER=pusher (important)
# - PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET, PUSHER_APP_CLUSTER

# 5️⃣ Générer la clé d’application et la clé JWT
php artisan key:generate
php artisan jwt:secret

# 6️⃣ Migrer la base de données
php artisan migrate

# 7️⃣ Installer les dépendances JS (si besoin)
npm install && npm run dev

# 8️⃣ Lancer le serveur Laravel
php artisan serve

📡 Configuration de Pusher

Dans ton fichier .env, ajoute les clés fournies par ton tableau de bord Pusher
:

BROADCAST_DRIVER=pusher
PUSHER_APP_ID=xxxxxxx
PUSHER_APP_KEY=xxxxxxx
PUSHER_APP_SECRET=xxxxxxx
PUSHER_APP_CLUSTER=eu
PUSHER_PORT=443
PUSHER_SCHEME=https




🧠 Endpoints principaux (préfixe /api)
Méthode 	Endpoint	        Description	                    Auth
POST	    /api/auth/register	Créer un nouvel utilisateur	    ❌
POST	    /api/auth/login	    Connexion utilisateur	        ❌
GET	        /api/auth/me	    Infos utilisateur courant	    ✅
POST	    /api/auth/logout	Déconnexion	                    ✅
GET	        /api/tasks	        Liste des tâches	            ✅
GET	        /api/tasks/{id}	    Détails d’une tâche	            ✅
POST	    /api/tasks	        Créer une tâche	                ✅
PUT	        /api/tasks/{id}	    Modifier une tâche	            ✅
DELETE	    /api/tasks/{id}	    Supprimer une tâche	            ✅

Développé par Ayoub Jaddaoui

✨ Projet d’intégration Laravel + Pusher pour notifications en temps réel