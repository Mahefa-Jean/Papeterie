# 7. Événements et injection de dépendances

Flight PHP 3 propose des mécanismes d'extension simples pour personnaliser le comportement du framework et injecter vos services.

## Méthodes personnalisées avec `Flight::map()`

Vous pouvez enregistrer vos propres méthodes utilitaires directement sur `Flight` :

```php
Flight::map('db', function () {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
});

Flight::route('GET /compteur', function () {
    $pdo = Flight::db();
    echo 'Connexion base de données prête : ' . get_class($pdo);
});
```

## Événements du cycle de vie (`Flight::on` / `before` / `after`)

Flight déclenche des événements internes (comme `flight.start` ou `flight.error`) auxquels vous pouvez réagir :

```php
Flight::map('error', function (Throwable $ex) {
    Flight::response()->status(500);
    echo 'Erreur : ' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8');
});
```

## Injection de dépendances (DI)

Lorsqu'une classe (contrôleur ou middleware) est référencée par son nom (`MaClasse::class`), Flight peut l'instancier via un conteneur d'injection de dépendances (par exemple PHP-DI ou Dice) enregistré sur le moteur :

```php
// Exemple conceptuel d'enregistrement d'un conteneur DI
// $container = new \DI\Container();
// Flight::registerContainerHandler([$container, 'get']);
```

Si aucun conteneur externe n'est configuré et que le constructeur attend `light\Engine`, Flight peut fournir l'instance de l'application.
