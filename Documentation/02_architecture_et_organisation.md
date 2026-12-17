# 2. Architecture et organisation de projet

Flight PHP 3 n'impose aucune architecture rigide. Vous pouvez commencer avec un unique fichier et faire évoluer la structure selon la taille de votre application.

## Structure minimale (1 fichier d'entrée)

Idéale pour un prototype, un webhook ou une petite API :

```text
mon-projet/
├── vendor/          # Dépendances installées via Composer
└── index.php        # Point d'entrée unique (Front Controller)
```

Le cycle de vie minimal repose sur trois étapes dans `index.php` :

1. **Chargement** de l'autoloader.
2. **Déclaration** des routes et services.
3. **Démarrage** avec `Flight::start()`.

## Structure MVC légère recommandée

Lorsque le projet grandit, séparer la logique, l'accès aux données et l'affichage facilite la maintenance :

```text
mon-projet/
├── app/
│   ├── controllers/   # Contrôleurs (ex. : UserController.php)
│   ├── middlewares/   # Middlewares (ex. : AuthMiddleware.php)
│   ├── models/        # Modèles et requêtes base de données
│   └── views/         # Fichiers de template / vues
├── public/
│   └── index.php      # Racine web publique
├── vendor/
└── composer.json
```

## Exemple d'appel d'un contrôleur

```php
<?php

class HomeController
{
    public function index(): void
    {
        Flight::render('home', ['titre' => 'Accueil']);
    }
}

Flight::route('GET /', [HomeController::class, 'index']);
Flight::start();
```
