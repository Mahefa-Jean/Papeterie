# 8. Points d'attention et migration depuis la v2

Si vous venez de Flight PHP v2 ou consultez d'anciens tutoriels, plusieurs évolutions importantes de **Flight PHP 3** méritent d'être connues.

## Changements clés en v3

1. **Buffer de sortie (`ob_start`) et hooks :**
   En v3, l'affichage direct dans certains hooks exécutés en dehors du cycle standard de traitement peut poser problème si l'on s'appuie sur l'ancien comportement de temporisation. L'option `flight.v2.output_buffering` existe pour la rétrocompatibilité transitoire, mais il est conseillé d'écrire la logique d'affichage dans les routes, contrôleurs et vues.

2. **Dispatcher orienté objet :**
   Les appels statiques directs à `Dispatcher` ont évolué vers une approche orientée objet afin de faciliter l'intégration avec des conteneurs d'injection de dépendances.

3. **Comportement de `halt()`, `stop()`, `redirect()` et `error()` :**
   - `halt()` arrête immédiatement l'exécution, tandis que `stop()` arrête le traitement en cours sans couper brutalement de la même manière selon le contexte.
   - À partir de la v3.10.0, ces méthodes vident le corps de la réponse sans effacer systématiquement les en-têtes déjà définis (sauf appel explicite à `Flight::response()->clear()`).

## Bonnes pratiques pour un nouveau projet en v3

- Utiliser **PHP 8.x** pour profiter du typage strict, des attributs et des performances.
- Préférer les **classes de middleware** dès que vous avez besoin d'une logique `before` et `after`.
- Valider systématiquement toutes les entrées utilisateur (`query`, `data`, fichiers téléversés) et échapper les sorties HTML.
