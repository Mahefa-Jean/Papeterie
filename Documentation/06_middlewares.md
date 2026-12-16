# 6. Middlewares

Les middlewares permettent d'exécuter du code avant et/ou après le traitement d'une route (authentification, journalisation, CORS, contrôle des droits).

## Middleware avec une fonction anonyme (`before`)

Une closure associée via `addMiddleware()` s'exécute avant la route :

```php
Flight::route('GET /prive', function () {
    echo 'Contenu privé';
})->addMiddleware(function () {
    $token = Flight::request()->getHeader('Authorization');
    if (!$token) {
        Flight::jsonHalt(['message' => 'Authentification requise'], 401);
    }
});
```

## Middleware sous forme de classe (`before` et `after`)

Utiliser une classe permet de définir `before()` (avant la route) et `after()` (après la route) :

```php
<?php

class JournalisationMiddleware
{
    public function before(array $params): void
    {
        // Exécuté avant le gestionnaire de route
    }

    public function after(array $params): void
    {
        // Exécuté après le gestionnaire de route
    }
}

Flight::route('GET /rapport', function () {
    echo 'Génération du rapport';
})->addMiddleware(JournalisationMiddleware::class);
```

## Middlewares sur un groupe de routes ou globaux

```php
// Appliqué à toutes les routes du groupe /api
Flight::group('/api', function () {
    Flight::route('GET /profil', function () {
        Flight::json(['utilisateur' => 'moi']);
    });
}, [JournalisationMiddleware::class]);

// Middleware global sur toutes les routes via un groupe vide ''
Flight::group('', function () {
    Flight::route('GET /', function () {
        echo 'Accueil';
    });
}, [JournalisationMiddleware::class]);
```

> **Conseil :** Si vous effectuez une redirection manuelle dans un middleware, pensez à terminer l'exécution proprement (`exit;` ou `Flight::halt(...)`).
