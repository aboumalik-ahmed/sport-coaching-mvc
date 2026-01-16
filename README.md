# 🏋️ Plateforme Sport & Coaching - Architecture MVC

Une plateforme web complète de mise en relation entre sportifs et coachs professionnels, développée en PHP orienté objet avec architecture MVC.

## 🚀 Fonctionnalités

### Front Office (Sportifs)
- ✅ Inscription et connexion
- ✅ Consultation des coachs disponibles
- ✅ Consultation des séances sportives
- ✅ Réservation de séances (avec système de disponibilité)
- ✅ Historique des réservations
- ✅ Annulation de réservations

### Back Office (Coachs)
- ✅ Gestion du profil coach
- ✅ Création de séances (CRUD complet)
- ✅ Consultation des réservations
- ✅ Statistiques de ventes

## 🛠️ Technologies

- **Backend**: PHP 8.0+ (POO + MVC)
- **Base de données**: PostgreSQL
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Routing**: Routeur personnalisé
- **Autoloading**: Composer (PSR-4)

## 📋 Concepts POO Implémentés

- ✅ **Encapsulation**: Propriétés privées/protégées
- ✅ **Héritage**: User → Sportif / Coach
- ✅ **Polymorphisme**: Méthode `register()` différente par type
- ✅ **Abstraction**: Classe abstraite `User`
- ✅ **Singleton**: Pattern pour la connexion DB
- ✅ **Composition**: Relations entre entités
- ✅ **SOLID**: Respect des principes
- ✅ **DRY**: Code réutilisable

## 🔧 Installation

### 1. Prérequis
- PHP 8.0 ou supérieur
- PostgreSQL 12 ou supérieur
- Composer

### 2. Cloner le projet
```bash
git clone [url-du-repo]
cd sport-coaching-mvc
```

### 3. Installer les dépendances
```bash
composer install
```

### 4. Configurer la base de données

Créer la base de données :
```bash
psql -U postgres
CREATE DATABASE sport_coaching;
\q
```

Importer le schéma :
```bash
psql -U postgres -d sport_coaching -f sql/schema.sql
```

### 5. Configuration

Éditer le fichier `.env` :
```env
DB_HOST=localhost
DB_PORT=5432
DB_NAME=sport_coaching
DB_USER=postgres
DB_PASS=votre_mot_de_passe

APP_URL=http://localhost/sport-coaching-mvc
```

### 6. Configuration Apache

Assurez-vous que `mod_rewrite` est activé et que le `.htaccess` est configuré.

### 7. Lancer le projet

**Option 1 - Serveur PHP intégré** :
```bash
php -S localhost:8000 -t .
```
Accéder à : `http://localhost:8000`

**Option 2 - XAMPP/WAMP** :
- Placer le dossier dans `htdocs/` ou `www/`
- Accéder à : `http://localhost/sport-coaching-mvc`

## 👤 Comptes de test

### Coach
- Email: `coach1@sport.ma`
- Mot de passe: `password`

### Sportif
- Email: `sportif1@sport.ma`
- Mot de passe: `password`

## 📁 Structure du Projet
```
sport-coaching-mvc/
├── app/
│   ├── Controllers/    # Contrôleurs MVC
│   ├── Models/         # Modèles métier
│   ├── Views/          # Vues (templates)
│   └── Core/           # Classes de base (Router, Database, etc.)
├── config/             # Configuration
├── public/             # Assets publics (CSS, JS, images)
├── sql/                # Scripts SQL
├── .htaccess          # Configuration Apache
├── .env               # Variables d'environnement
├── index.php          # Point d'entrée
└── composer.json      # Dépendances PHP
```

## 🎯 Fonctionnement du Routing

Le routing est géré par un routeur personnalisé :
```php
$router->get('/sessions', 'SessionController', 'index');
$router->post('/reservations', 'ReservationController', 'store');
```

Toutes les requêtes passent par `index.php` grâce au `.htaccess`.

## 🔐 Sécurité

- ✅ Requêtes préparées (PDO)
- ✅ Protection CSRF
- ✅ Validation côté serveur
- ✅ Validation côté client (HTML5 + JS)
- ✅ Hash des mots de passe (bcrypt)
- ✅ Sessions sécurisées
- ✅ XSS Protection

## 📝 License

Ce projet est sous licence MIT.

## 👨‍💻 Auteur

Développé avec ❤️ pour apprendre l'architecture MVC en PHP

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou une pull request.