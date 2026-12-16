# 3. Routage (Routing)

Le routage associe des motifs d'URL et des méthodes HTTP à des fonctions anonymes (closures) ou à des méthodes de classes.

## Méthodes HTTP

Vous pouvez restreindre une route à une méthode HTTP ou en combiner plusieurs avec `|` :

```php
// N'importe quelle méthode (si omise)
Flight::route('/ping', function () {
    echo 'pong';
});

// Méthode GET uniquement
Flight::get('/articles', function () {
    echo 'Liste des articles';
});

// Méthode POST uniquement
Flight::post('/articles', function () {
    echo 'Création d'un article';
});

// Plusieurs méthodes HTTP
Flight::route('GET|POST /contact', function () {
    echo 'Formulaire de contact';
});
```

## Paramètres nommés et expressions régulières

Les paramètres préfixés par `@` sont transmis aux arguments de la fonction de rappel :

```php
// Paramètres nommés
Flight::route('/bonjour/@nom/@id', function (string $nom, string $id) {
    echo "Bonjour $nom (ID : $id)";
});

// Contrainte avec expression régulière après ':'
Flight::route('/utilisateur/@id:[0-9]+', function (string $id) {
    echo "Profil utilisateur #$id";
});
```

> **Attention :** L'ordre des paramètres dans la signature de votre fonction correspond à l'ordre d'apparition dans l'URL, pas nécessairement à leur nom.

## Paramètres optionnels et jokers (`*`)

```php
// Segments optionnels entre parenthèses
Flight::route('/archives(/@annee(/@mois))', function (?string $annee = null, ?string $mois = null) {
    var_dump($annee, $mois);
});

// Joker '*' pour capturer plusieurs segments
Flight::route('/fichiers/*', function () {
    echo 'Accès à une ressource de fichiers';
});
```

## Passer à la route suivante

Retourner `true` dans une route permet à Flight de continuer l'évaluation des routes suivantes correspondantes :

```php
Flight::route('/admin/*', function () {
    // Vérification préalable
    return true;
});
```

## Groupes de routes et alias

Les groupes permettent de factoriser un préfixe d'URL :

```php
Flight::group('/api/v1', function () {
    Flight::route('GET /utilisateurs', function () {
        echo json_encode(['utilisateurs' => []]);
    }, false, 'api_users_list');

    Flight::route('GET /utilisateurs/@id:[0-9]+', function (string $id) {
        echo json_encode(['id' => $id]);
    })->setAlias('api_user_show');
});
```

### Inspecter la route exécutée

```php
Flight::route('/debug', function (light
et\Route $route) {
    print_r($route->params);
    print_r($route->methods);
});
```
