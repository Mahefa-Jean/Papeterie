# 5. Réponses HTTP et rendu des vues

Flight utilise la mise en mémoire tampon de sortie (`ob_start()`) pour capturer ce que vous affichez et construire la réponse HTTP complète.

## Envoyer du texte ou du HTML

```php
Flight::route('GET /', function () {
    echo '<h1>Bienvenue</h1>';
});

// Ou via l'objet réponse :
Flight::route('GET /texte', function () {
    Flight::response()
        ->status(200)
        ->write('Réponse écrite explicitement');
});
```

## Réponses JSON

```php
Flight::route('GET /api/statut', function () {
    Flight::json([
        'status' => 'ok',
        'version' => '3.x'
    ], 200);
});

// Arrête immédiatement l'exécution après l'envoi du JSON
Flight::route('GET /api/erreur', function () {
    Flight::jsonHalt(['erreur' => 'Accès refusé'], 403);
});
```

## Redirections

```php
Flight::route('GET /ancienne-page', function () {
    Flight::redirect('/nouvelle-page', 301);
});
```

## Rendu des vues (Templates)

Par défaut, Flight cherche les vues dans le dossier `views/` :

```php
// Définir un autre dossier de vues si nécessaire
Flight::set('flight.views.path', __DIR__ . '/app/views');

Flight::route('GET /accueil', function () {
    Flight::render('accueil', [
        'utilisateur' => 'Alice',
        'items' => ['PHP', 'Flight 3', 'REST']
    ]);
});
```

Exemple de fichier `app/views/accueil.php` :

```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    <h1>Bonjour <?= htmlspecialchars($utilisateur, ENT_QUOTES, 'UTF-8') ?></h1>
    <ul>
        <?php foreach ($items as $item): ?>
            <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
```

### Mise en page (Layout) avec `Flight::render()`

Vous pouvez passer un nom de variable en 3e argument pour injecter le contenu rendu dans un layout :

```php
Flight::render('accueil', ['utilisateur' => 'Alice'], 'contenu');
Flight::render('layout', ['titre' => 'Page d'accueil']);
```
