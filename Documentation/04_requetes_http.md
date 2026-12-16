# 4. Gestion des requêtes HTTP

Flight encapsule la requête HTTP courante dans un objet accessible via `Flight::request()`.

## Paramètres de requête (`$_GET`)

```php
Flight::route('GET /recherche', function () {
    $requete = Flight::request();
    $terme = $requete->query['q'] ?? '';
    // Équivalent objet : $terme = $requete->query->q ?? '';

    echo "Recherche : " . htmlspecialchars($terme, ENT_QUOTES, 'UTF-8');
});
```

## Données de formulaire et corps JSON (`$_POST` et `application/json`)

```php
Flight::route('POST /connexion', function () {
    $requete = Flight::request();
    $email = $requete->data['email'] ?? null;
    $motDePasse = $requete->data->password ?? null;

    // Si la requête envoie du JSON (Content-Type: application/json),
    // Flight expose également les champs via ->data
    echo "Email reçu : " . (string) $email;
});
```

## Corps brut de la requête (XML, JSON brut, etc.)

```php
Flight::route('POST /webhook', function () {
    $corpsBrut = Flight::request()->getBody();
    // Traitement de $corpsBrut
});
```

## En-têtes HTTP et variables serveur

```php
Flight::route('GET /profil', function () {
    $requete = Flight::request();

    $authHeader = $requete->getHeader('Authorization');
    $tousLesHeaders = $requete->getHeaders();
    $hote = $requete->getVar('HTTP_HOST');
    $methode = $requete->method;

    echo "Méthode : $methode | Hôte : $hote";
});
```

## Téléversement de fichiers (File Uploads)

```php
Flight::route('POST /upload', function () {
    $fichiers = Flight::request()->getUploadedFiles();

    if (!empty($fichiers['document'])) {
        $fichier = $fichiers['document'];
        if ($fichier->getError() === UPLOAD_ERR_OK) {
            $nomSecurise = basename($fichier->getClientFilename());
            $fichier->moveTo(__DIR__ . '/uploads/' . $nomSecurise);
            echo 'Fichier enregistré.';
        }
    }
});
```

> **Sécurité :** Validez toujours le type MIME réel (magic bytes), l'extension, la taille et le nom du fichier avant de déplacer un fichier téléversé.
