# Todo App (Laravel) — README concis

Petite API Todo en Laravel (CRUD tâches) — projet prêt pour MySQL.

Principaux points
- Base de données : MySQL (configurez `.env` avec `DB_CONNECTION=mysql` et vos identifiants)
- Auth : endpoints d'auth (register/login) et routes protégées (`auth:api`)

Prérequis
- PHP >= 8.2
- Composer
- MySQL (serveur disponible)
- Pour le broadcasting Pusher : configurez les variables d'environnement `BROADCAST_DRIVER=pusher`, `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET` et `PUSHER_APP_CLUSTER` dans votre fichier `.env`.


Installation rapide (PowerShell)

```powershell
git clone <repo-url> todo-app
cd todo-app
composer install
Copy-Item .env.example .env -Force
# Éditez .env : mettre DB_CONNECTION=mysql, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan jwt:secret   # si vous utilisez JWT
php artisan migrate
npm install
npm run dev
php artisan serve --host=127.0.0.1 --port=8000
```

Endpoints principaux (préfixe `/api`)
- POST /api/auth/register
- POST /api/auth/login
- GET /api/auth/me (protégé)
- POST /api/auth/logout (protégé)
- GET /api/tasks (protégé)
- GET /api/tasks/{id} (protégé)
- POST /api/tasks (protégé)
- PUT /api/tasks/{id} (protégé)
- DELETE /api/tasks/{id} (protégé)




