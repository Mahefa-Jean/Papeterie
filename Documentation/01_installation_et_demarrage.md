# 1. Installation et démarrage rapide

Flight PHP 3 peut s'installer en quelques secondes via **Composer** ou manuellement via une archive ZIP.

## Installation avec Composer (recommandée)

### Installer le cœur du framework (`flightphp/core`)
```bash
composer require flightphp/core
```

### Créer un projet complet avec le squelette officiel (`flightphp/skeleton`)
```bash
composer create-project flightphp/skeleton mon-projet-flight
cd mon-projet-flight
```

## Installation manuelle (sans Composer)

1. Téléchargez l'archive ZIP depuis `https://github.com/flightphp/core`.
2. Extrayez le dossier dans la racine de votre projet (par exemple `flight/`).
3. Chargez l'autoloader dans votre point d'entrée :

```php
<?php
// Avec Composer :
require 'vendor/autoload.php';

// Sans Composer (archive ZIP) :
// require 'flight/autoload.php';
```

## Exemple minimal (`index.php`)

```php
<?php

require 'vendor/autoload.php';

Flight::route('/', function () {
    echo 'Bonjour depuis Flight PHP 3 !';
});

Flight::start();
```

## Lancer un serveur local de développement

Avec le serveur intégré de PHP :
```bash
php -S localhost:8000 -t public
```
Ouvrez ensuite `http://localhost:8000` dans votre navigateur.

### Note sur Apache (.htaccess)
Si vous utilisez Apache avec réécriture d'URL, assurez-vous que `mod_rewrite` est activé et que les requêtes inexistantes sont redirigées vers `index.php` :

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```
