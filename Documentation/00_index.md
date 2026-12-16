# Documentation d'utilisation de Flight PHP 3

Bienvenue dans cette documentation structurée sur **Flight PHP 3**, un micro-framework PHP léger, rapide et sans dépendances externes (sous licence MIT), conçu pour développer rapidement des applications web et des API RESTful.

## Prérequis
- **PHP 7.4 ou supérieur** (PHP 8.x recommandé).
- Un serveur web (Apache, Nginx ou le serveur intégré PHP `php -S localhost:8000`).
- **Composer** (recommandé) ou téléchargement manuel depuis GitHub (`flightphp/core`).

## Contenu du dossier

1. [`01_installation_et_demarrage.md`](01_installation_et_demarrage.md) — Installation (Composer ou ZIP), démarrage rapide et configuration de base.
2. [`02_architecture_et_organisation.md`](02_architecture_et_demarrage.md) — Point d'entrée unique (`index.php`), structure minimale et organisation MVC légère.
3. [`03_routage.md`](03_routage.md) — Déclaration de routes, méthodes HTTP, paramètres nommés, expressions régulières, jokers (`*`), groupes et alias.
4. [`04_requetes_http.md`](04_requetes_http.md) — Accès aux données GET, POST, JSON, en-têtes, variables serveur, corps brut et gestion des fichiers téléversés.
5. [`05_reponses_et_rendu.md`](05_reponses_et_rendu.md) — Envoi de texte, HTML, JSON (`json()`, `jsonHalt()`), redirections, codes HTTP et vues (`Flight::render()`).
6. [`06_middlewares.md`](06_middlewares.md) — Middlewares via closures ou classes (`before()` / `after()`), middlewares sur groupes et middlewares globaux.
7. [`07_evenements_et_injection_dependances.md`](07_evenements_et_injection_dependances.md) — Gestionnaire d'événements (`Flight::map`, hooks du cycle de vie) et conteneur d'injection de dépendances.
8. [`08_migration_v2_vers_v3.md`](08_migration_v2_vers_v3.md) — Changements notables de Flight PHP 3 (output buffering, dispatcher, `halt()`, `stop()`, `redirect()`, `error()`).

## Ressources officielles
- Documentation officielle : `https://docs.flightphp.com`
- Dépôt GitHub : `https://github.com/flightphp/core`
