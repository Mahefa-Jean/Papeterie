 # Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                                   |
| ------------------------------------------- | ---------------------------------------- |
| Membre 1 (nom, prénom)                      | RANDRIAMAHEFA Jean Pierre                |
| ETU 1 (numéro étudiant du membre 1)         | ETU004085                                |
| Membre 2 (nom, prénom)                      | Ny Avo Andrianandrainy                   |
| ETU 2 (numéro étudiant du membre 2)         | ETU4367                                  |
| Contexte choisi (gargote, papeterie, autre) | Papeterie                                |
| Nom du projet                               | Papeterie                                |
| Adresse du dépôt Git                        | https://github.com/Mahefa-Jean/Papeterie |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| #   | Étape                                                | Statut  | Date de fin        |
| --- | ---------------------------------------------------- | ------- | ------------------ |
| 1   | Organisation du binôme                               | À faire | 16/12/2026 a 14:50 |
| 2   | Environnement installé                               | À faire | 16/12/2026 a 15:03 |
| 3   | Premier « Hello » avec Flight                        | À faire | 16/12/2026 a 15:30 |
| 4   | Cahier des charges lu et note de recherche commencée | À faire | 16/12/2026 a 15:35 |
| 5   | Modèle de données et base SQLite                     | À faire | 16/12/2026 a 15:55 |
| 6   | Première entité de bout en bout (clients)            | À faire | 16/12/2026 a 16:29 |
| 7   | Authentification et rôles                            | À faire | …                  |
| 8   | Maquettes et retours visuels                         | À faire | …                  |
| 9   | Jalon de fin de séance                               | À faire | …                  |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :**  Rien

---

## Étape 2 : Environnement

- [x] PHP installé (version : …)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Rien

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

- Au navigateur : localhost:8000 -> public/.htaccess ->  public/index.php -> app/config/bootstrap.php -> active les services (services.php) et les routes (routes.php)
- Route : route.php -> lien , methode , Controller avec la fonction
- Reponse: depuis la controller designee -> Donne a envoyer + nom de la page + direction vers la vue

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action                                                 | Visiteur                      | Utilisateur                                      | Gestionnaire                                                         | Administrateur                                   |
| ------------------------------------------------------ | ----------------------------- | ------------------------------------------------ | -------------------------------------------------------------------- | ------------------------------------------------ |
| Role dans l'application                                | non connecté                  | employé                                          | responsable activité                                                 | comptes & droits                                 |
| **Inscription / Connexion / Déconnexion**              | Inscription & Connexion       | Connexion & Déconnexion                          | Connexion & Déconnexion                                              | Connexion & Déconnexion                          |
| **Catalogue produits & catégories**                    | Lecture limitée *(à décider)* | Lecture & recherche                              | Lecture, création, modification, archivage                           | Lecture & supervision                            |
| **Clients (particuliers, écoles, entreprises)**        | Aucun accès                   | Lecture, création, modification                  | Lecture, création, modification, suppression/archivage               | Lecture & gestion des accès liés                 |
| **Commandes & lignes de commande**                     | Aucun accès                   | Création, consultation, mise à jour statut saisi | Consultation complète, validation, annulation, suppression/archivage | Lecture & audit                                  |
| **Tableau de bord (indicateurs & graphiques)**         | Aucun accès                   | Vue limitée *(à décider)*                        | Accès complet (CA, commandes, stock critique)                        | Accès technique / global                         |
| **Profil personnel & paramètres**                      | Aucun accès                   | Modification profil & mot de passe               | Modification profil & mot de passe                                   | Modification profil & mot de passe               |
| **Comptes utilisateurs, rôles & journal (`AuditLog`)** | Aucun accès                   | Aucun accès                                      | Consultation journal *(à décider)*                                   | Gestion complète des comptes, rôles & `AuditLog` |

**Pistes de recherche traitées :**

| Piste                                                                                      | Réponse en 3 à 5 lignes                                                                                                                                                                                                                                                                                                                                                                    | Source consultée                                                                                                                                              |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Comment stocker un mot de passe en sécurité ?**                                          | Il faut hacher le mot de passe côté serveur avec un algorithme lent et résistant aux attaques GPU/ASIC, en générant un sel unique par utilisateur. Les recommandations placent **Argon2id** en premier choix (au moins `19 MiB` de mémoire, `2` itérations, parallélisme `1`), suivi de **scrypt** ou **bcrypt**.                                                                          | [Exploitr — Password storage: Argon2id, bcrypt, and scrypt compared](https://exploitr.com/articles/password-storage-argon2id-bcrypt-scrypt/)                  |
| **Session ou jeton : quelle différence ?**                                                 | L'authentification par **session** conserve l'état de connexion côté serveur et transmet un identifiant de session (souvent via un cookie), facilitant la révocation immédiate. L'authentification par **jeton** (ex. JWT) porte l'identité côté client sans état sessionnel obligatoire côté serveur, mais complique l'invalidation instantanée sans liste de révocation ou durée courte. | [Authgear — Session vs Token Authentication](https://www.authgear.com/post/session-vs-token-authentication/)                                                  |
| **Authentification et autorisation : quelle différence ?**                                 | L'**authentification** vérifie l'identité de la personne qui se connecte (« qui êtes-vous ? », via e-mail et mot de passe). L'**autorisation** détermine ce que cette identité authentifiée a le droit de faire ou de voir (« que pouvez-vous faire ? », ex. un employé saisit une commande, l'administrateur gère les comptes).                                                           | [LoginRadius — Authentication vs Authorization](https://www.loginradius.com/blog/identity/authentication-vs-authorization)                                    |
| **Où vérifier les droits ?**                                                               | Les droits doivent **toujours** être vérifiés côté serveur sur chaque route/endpoint protégé et avant toute opération en base, car un client peut contourner l'interface. Masquer un bouton ou bloquer une route côté interface améliore l'ergonomie, mais ne remplace jamais la sécurité serveur.                                                                                         | [LoginRadius — Authentication vs Authorization](https://www.loginradius.com/blog/identity/authentication-vs-authorization)                                    |
| **Que désigne une route ?**                                                                | Une route associe une adresse (URL / chemin d'accès, comme `/orders` ou `/products/42`) à un traitement ou un écran de l'application. Elle structure la navigation, donne une adresse propre à chaque vue et permet de passer des paramètres (identifiant, filtres, pagination).                                                                                                           | Cahier des charges (Section 4 — Navigation)                                                                                                                   |
| **Comment traiter une adresse inexistante ?**                                              | Lorsqu'une adresse ne correspond à aucune route ou ressource active, l'application doit renvoyer une réponse **HTTP 404 (Not Found)** et afficher une page claire proposant de revenir vers l'accueil ou la liste principale. Cela évite une page blanche ou une erreur brute tout en guidant l'utilisateur.                                                                               | [WBCom Designs — 403 vs 404 Error Code](https://wbcomdesigns.com/403-vs-404-error-code/)                                                                      |
| **Pagination côté client ou côté serveur ?**                                               | La **pagination côté serveur** charge uniquement la tranche de données nécessaire (ex. `10` ou `20` lignes par page), réduisant le volume transféré, améliorant le temps de chargement initial et limitant l'exposition des données. La pagination côté client convient surtout à de petits volumes sûrs déjà chargés.                                                                     | [Koder.ai — Server-side vs client-side filtering: a decision checklist](https://koder.ai/blog/server-side-client-side-filtering-checklist)                    |
| **Comment trier et filtrer sans tout charger ?**                                           | Il faut envoyer les paramètres de recherche, de filtre (catégorie de papeterie, statut de commande) et de tri (colonne, ordre) à l'API ou au contrôleur, qui exécute une requête SQL ciblée (`WHERE`, `ORDER BY`, `LIMIT`/`OFFSET`). Un léger délai (*debounce*) côté interface limite les requêtes pendant la frappe.                                                                     | [Koder.ai — Server-side vs client-side filtering: a decision checklist](https://koder.ai/blog/server-side-client-side-filtering-checklist)                    |
| **En quoi consiste le problème** $N+1$ **?**                                               | Le problème $N+1$ survient lorsqu'une application exécute `1` requête pour lister `N` éléments (ex. `N` commandes), puis `N` requêtes supplémentaires (une par élément) pour charger les données liées (client, lignes de commande). Sur `1 000` commandes, cela peut générer `1 001` requêtes au lieu d'un chargement groupé.                                                             | [Scout APM — Understanding N+1 Database Queries](https://www.scoutapm.com/blog/understanding-n1-database-queries)                                             |
| **Comment réagir à un identifiant inexistant ?**                                           | Si l'identifiant demandé (ex. `/customers/99999`) n'existe pas ou n'est pas autorisé, l'application doit retourner un statut **HTTP 404** (ou **403** si interdit) et afficher un message clair invitant à revenir à la liste. Il faut éviter de faire planter l'écran ou d'exposer une erreur technique.                                                                                  | [WBCom Designs — 403 vs 404 Error Code](https://wbcomdesigns.com/403-vs-404-error-code/)                                                                      |
| **Où valider les données ?**                                                               | La validation doit s'effectuer **côté client** (retour rapide sur champs requis, formats, quantités) et **côté serveur** (vérification stricte des types, règles métier, contraintes `CHECK`/`UNIQUE` et droits). La validation serveur reste indispensable car des requêtes peuvent être envoyées directement à l'API.                                                                    | Cahier des charges (Section 4 — Formulaire)                                                                                                                   |
| **Comment éviter le double envoi ?**                                                       | Dès la soumission d'un formulaire, il faut désactiver le bouton de validation, afficher un indicateur de chargement et prévoir côté serveur des contraintes/transactions ou vérifications d'idempotence. Cela empêche la création de doublons (ex. deux commandes identiques sur un double-clic).                                                                                          | [OpenReplay — How to Prevent Double Form Submissions](https://blog.openreplay.com/prevent-double-form-submissions/)                                           |
| **Suppression logique ou définitive ?**                                                    | La **suppression logique** (*soft delete*) marque un enregistrement comme archivé/supprimé (ex. `deleted_at` ou `is_active = 0`) sans l'effacer physiquement, préservant l'historique et la restauration possible. La **suppression définitive** (*hard delete*) efface la ligne de la base et libère de l'espace, mais rend la récupération impossible sans sauvegarde.                   | [GeeksforGeeks — Difference Between Soft Delete and Hard Delete](https://www.geeksforgeeks.org/dbms/difference-between-soft-delete-and-hard-delete/)          |
| **Que devient une donnée liée ?**                                                          | Si un client ou un produit est référencé par des commandes ou lignes de commande, une suppression définitive sans précaution peut échouer (`FOREIGN KEY` / `ON DELETE RESTRICT`) ou casser l'historique. Il est donc préférable d'archiver/désactiver l'élément plutôt que de détruire l'historique des ventes.                                                                            | [GeeksforGeeks — Difference Between Soft Delete and Hard Delete](https://www.geeksforgeeks.org/dbms/difference-between-soft-delete-and-hard-delete/)          |
| **Quels indicateurs pour ce métier ?**                                                     | Pour une papeterie, les indicateurs pertinents incluent le **chiffre d'affaires** (journalier/mensuel), le **nombre de commandes** par statut, le **taux d'écoulement** (*sell-through rate*) et le **nombre de produits en stock critique / rupture** (cahiers, papier A4, stylos, surligneurs).                                                                                          | [Cash Margin Partners — 7 Best Inventory KPI Dashboards for Retail](https://cashmarginpartners.com/blog/7-best-inventory-kpi-dashboards-for-retail)           |
| **Quel graphique pour quelle donnée ?**                                                    | Un **graphique en barres** est adapté pour comparer des catégories ou des périodes distinctes (ex. ventes par catégorie de produits ou commandes par statut). Une **courbe d'évolution** (*line chart*) convient mieux pour suivre une tendance continue dans le temps (ex. chiffre d'affaires sur plusieurs jours/semaines).                                                              | Cahier des charges (Section 4 — Tableau de bord)                                                                                                              |
| **Quelles modifications demandent une vérification supplémentaire ?**                      | Les actions sensibles — changement de **mot de passe**, d'**adresse e-mail** ou **réinitialisation de mot de passe oublié** — nécessitent une vérification renforcée (mot de passe actuel, jeton à usage unique à durée courte, confirmation). Les réponses de réinitialisation doivent rester neutres pour ne pas révéler l'existence d'un compte.                                        | [OWASP Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html)                                          |
| **Quels états prévoir pour chaque écran ?**                                                | Chaque écran doit gérer l'**état de chargement**, l'**état vide** (*empty state*, absence de résultat ou filtre sans correspondance), l'**état d'erreur** et l'**état nominal avec données**. Cela évite toute confusion lorsque l'application charge des données ou qu'une liste est vide.                                                                                                | Cahier des charges (Section 4 — Retour utilisateur)                                                                                                           |
| **Comment présenter une erreur sans détail technique ?**                                   | Il faut afficher un message clair, poli et actionnable expliquant le problème et la marche à suivre (réessayer, vérifier la saisie, contacter le responsable). Les traces d'erreur (*stack traces*), erreurs SQL ou détails internes restent dans les logs serveur et ne s'affichent pas à l'écran.                                                                                        | [cPanel — HTTP Error Codes and Quick Fixes](https://docs.cpanel.net/knowledge-base/web-services/http-error-codes-and-quick-fixes/)                            |
| **Que désigne un persona ?**                                                               | Un persona est un profil type fictif mais fondé sur des observations réelles représentant un groupe d'utilisateurs (ex. l'employé de comptoir pressé ou le gestionnaire de la papeterie). Il aide à garder les besoins, tâches et contraintes des utilisateurs au cœur des choix de conception.                                                                                            | [Usabilis — Persona en UX Design](https://usabilis.com/persona-ux-design/)                                                                                    |
| **Que désigne un parcours utilisateur ?**                                                  | Un parcours utilisateur (*user journey*) décrit les étapes, actions, points de contact et frictions éventuelles vécues par un utilisateur pour atteindre un objectif (ex. créer un client puis saisir une commande). Il aide à structurer les écrans et à fluidifier les enchaînements.                                                                                                    | [Usabilis — Persona en UX Design](https://usabilis.com/persona-ux-design/)                                                                                    |
| **Comment organiser un menu ?**                                                            | Un menu doit refléter le modèle mental des utilisateurs en regroupant les rubriques par tâches ou domaines métier cohérents (Tableau de bord, Commandes, Clients, Produits, Paramètres). Il faut limiter les entrées principales, utiliser des libellés explicites et garder une navigation homogène.                                                                                      | [Card Sorting — Information Architecture](https://www.card-sorting.com/information-architecture/)                                                             |
| **Que montre un tri par cartes ?**                                                         | Le tri par cartes (*card sorting*) montre comment les participants regroupent des contenus ou fonctionnalités et quels noms de catégories leur semblent naturels. Il met en évidence les écarts entre la logique des concepteurs et celle des utilisateurs pour organiser le menu.                                                                                                         | [usability.de — Card Sorting](https://www.usability.de/en/services/methods/card-sorting.html)                                                                 |
| **Que contient une charte graphique ?**                                                    | Une charte graphique rassemble les règles visuelles d'un projet : logo et usages, palette de couleurs (codes HEX/RGB/CMYK et règles d'application), typographie (polices, tailles, graisses), principes de mise en page et style d'icônes/visuels. Elle garantit une identité cohérente.                                                                                                   | [Adobe UK — Graphic Charter Guide](https://www.adobe.com/uk/creativecloud/design/discover/graphic-charter.html)                                               |
| **Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques courantes ?** | Une pratique courante associe une **grille à 12 colonnes**, une **échelle d'espacement basée sur un multiple de `8 px`** (avec `4 px` pour les petits espacements internes) et une **hiérarchie typographique** claire (titres, sous-titres, corps, libellés). Cela assure l'alignement et un rythme visuel régulier.                                                                      | [GridMakerPro — The 8pt grid, 12-column layout and baseline grid explained](https://gridmakerpro.com/learn/web-design-grid-systems-12-column-baseline-8pt/)   |
| **Quel contraste minimal recommandé ?**                                                    | Selon WCAG (niveau AA), le contraste minimal recommandé est d'au moins **`4.5:1`** pour le texte courant et d'au moins **`3:1`** pour le grand texte (`18 pt` / `24 px` normal ou `14 pt` / `18.5 px` gras). L'information ne doit pas reposer uniquement sur la couleur.                                                                                                                  | [TestParty — What Is the WCAG 4.5:1 Contrast Ratio](https://testparty.ai/blog/wcag-contrast-ratio-guide)                                                      |
| **Quelle taille pour une zone tactile ?**                                                  | WCAG 2.2 (niveau AA) fixe une taille minimale de cible interactive d'au moins **`24 × 24` pixels CSS** (avec exceptions), tandis qu'une taille d'environ **`44 × 44` pixels CSS** est recommandée pour un bon confort tactile. Des cibles trop petites ou trop proches augmentent les erreurs de saisie.                                                                                   | [Unlighthouse — Fix touch target size for better accessibility](https://unlighthouse.dev/learn-lighthouse/accessibility/target-size)                          |
| **Que désigne un design system ?**                                                         | Un design system est un référentiel partagé réunissant des **tokens de design** (variables de couleur, espacement, typographie, rayons), des **composants réutilisables** (boutons, champs, tableaux, modales) et une documentation d'usage et d'accessibilité. Il favorise la cohérence et la maintenabilité.                                                                             | [NamasteDev — Design Systems 101: Tokens, Components, and Documentation](https://namastedev.com/blog/design-systems-101-tokens-components-and-documentation/) |
| **Quels états faut-il dessiner pour un composant ?**                                       | Il faut dessiner les états pertinents du composant : **par défaut**, **survol** (*hover*), **focus clavier**, **actif/appuyé**, **désactivé**, **chargement** et **erreur** (ou sélectionné/validé). Cela garantit un retour visuel clair et un focus clavier visible.                                                                                                                     | [Stripes Design — UI Component States](https://stripes-design.pl/ui/component-states/)                                                                        |
| **Quels outils de maquette existent ?**                                                    | Parmi les outils répandus figurent **Figma** (conception collaborative, composants, prototypage interactif), **Penpot** (alternative libre et open source basée sur les standards web) ainsi que **Balsamiq** (wireframes rapides) ou **Axure RP**. Le choix dépend de la collaboration, du budget et des besoins d'interaction.                                                           | [Better Design — Prototyping Tools Compared](https://better-design.com/blog/prototyping-tools)                                                                |
| **Comment mener un test avec peu d'utilisateurs ?**                                        | Selon Nielsen Norman Group, tester avec **`5` utilisateurs** représentatifs permet de repérer environ **`85 %`** des problèmes d'utilisabilité courants en leur demandant d'accomplir des tâches réelles en pensant à voix haute sans les guider. Il vaut mieux itérer en petits cycles et corriger entre chaque passage.                                                                  | [Meet Patel — Usability testing with five users](https://www.themeetpatel.com/blogs/usability-testing-with-five-users)                                        |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

* **`Role`** *(les roles : visiteur, utilisateur ,gestionnaire, administrateur)*
  * `id` : identifiant unique (`PK`, entier ou UUID, `NOT NULL`)
  * `role_name` : nom de role (`VARCHAR`, `NOT NULL`)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)
  
* **`User`** *(comptes applicatifs : employé, gestionnaire, administrateur)*
  * `id` : identifiant unique (`PK`, entier ou UUID, `NOT NULL`)
  * `full_name` : nom complet (`VARCHAR`, `NOT NULL`)
  * `email` : adresse e-mail (`VARCHAR`, `UNIQUE`, `NOT NULL`)
  * `password_hash` : empreinte du mot de passe (`VARCHAR` / `TEXT`, `NOT NULL`)
  * `role_id` : rôle (`INT`, `FK` , `NOT NULL`)
  * `is_active` : compte actif (`BOOLEAN`, `NOT NULL`, défaut `true`)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)

* **`Customer_type`** *(particuliers, écoles, entreprises clientes de la papeterie)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `name` : nom du type de client  (`VARCHAR`, `NOT NULL`)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)

* **`Customer`** *(particuliers, écoles, entreprises clientes de la papeterie)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `name` : nom du client ou établissement (`VARCHAR`, `NOT NULL`)
  * `customer_type_id` : type (`INT`, `FK` , `NOT NULL`)
  * `email` : e-mail (`VARCHAR`, nullable ou `UNIQUE` selon règle)
  * `phone` : téléphone (`VARCHAR`, nullable)
  * `address` : adresse (`TEXT`, nullable)
  * `deleted_at` : date d'archivage/suppression logique (`TIMESTAMP`, nullable)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)

* **`Category`** *(ex. Stylos & écriture, Cahiers & papier, Bureautique, Beaux-arts, Impression)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `name` : libellé (`VARCHAR`, `UNIQUE`, `NOT NULL`)
  * `description` : description (`TEXT`, nullable)

* **`Product`** *(articles ou prestations de papeterie)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `category_id` : catégorie (`FK -> Category.id`, `NOT NULL`)
  * `sku` : référence article (`VARCHAR`, `UNIQUE`, `NOT NULL`)
  * `name` : désignation (`VARCHAR`, `NOT NULL`)
  * `unit_price` : prix unitaire (`DECIMAL(10,2)`, `NOT NULL`, contrainte `>= 0`)
  * `stock_quantity` : quantité en stock (`INTEGER`, `NOT NULL`, contrainte `>= 0`)
  * `reorder_threshold` : seuil d'alerte stock (`INTEGER`, `NOT NULL`, défaut `10`)
  * `is_active` : produit actif (`BOOLEAN`, `NOT NULL`, défaut `true`)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)

* **`Order_status`** *(status des commandes)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `name` : nom du client ou établissement (`VARCHAR`, `NOT NULL`)
  * `customer_type` : type (`VARCHAR` : `'INDIVIDUAL'`, `'SCHOOL'`, `'COMPANY'`, `NOT NULL`)
  * `email` : e-mail (`VARCHAR`, nullable ou `UNIQUE` selon règle)
  * `phone` : téléphone (`VARCHAR`, nullable)
  * `address` : adresse (`TEXT`, nullable)
  * `deleted_at` : date d'archivage/suppression logique (`TIMESTAMP`, nullable)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)


* **`Order`** *(commandes clients)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `order_number` : numéro de commande (`VARCHAR`, `UNIQUE`, `NOT NULL`)
  * `customer_id` : client (`FK -> Customer.id`, `NOT NULL`)
  * `user_id` : employé/utilisateur ayant créé la commande (`FK -> User.id`, `NOT NULL`)
  * `order_status` : statut (`INT` `, `NOT NULL`)
  * `total_amount` : montant total (`DECIMAL(12,2)`, `NOT NULL`, contrainte `>= 0`)
  * `ordered_at` : date de commande (`TIMESTAMP`, `NOT NULL`)
  * `created_at`, `updated_at` : horodatages (`TIMESTAMP`, `NOT NULL`)

* **`OrderLine`** *(détail des produits commandés)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `order_id` : commande (`FK -> Order.id`, `NOT NULL`)
  * `product_id` : produit (`FK -> Product.id`, `NOT NULL`)
  * `quantity` : quantité commandée (`INTEGER`, `NOT NULL`, contrainte `> 0`)
  * `unit_price` : prix unitaire figé au moment de la commande (`DECIMAL(10,2)`, `NOT NULL`, contrainte `>= 0`)
  * `line_total` : sous-total (`DECIMAL(12,2)`, `NOT NULL`, contrainte `>= 0`)
  * Contrainte conseillée : unicité `(order_id, product_id)` ou gestion de lignes multiples selon votre logique.

* **`AuditLog`** *(optionnel / niveau 3 avancé : journal des actions)*
  * `id` : identifiant unique (`PK`, `NOT NULL`)
  * `user_id` : auteur de l'action (`FK -> User.id`, nullable)
  * `action` : nature de l'action (`VARCHAR`, `NOT NULL`)
  * `entity_type` : entité concernée (`VARCHAR`, `NOT NULL`)
  * `entity_id` : identifiant de l'entité (`VARCHAR`, `NOT NULL`)
  * `details` : détails JSON/texte (`TEXT`, nullable)
  * `created_at` : horodatage (`TIMESTAMP`, `NOT NULL`)


**Difficultés rencontrées :**  Rien

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                            | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------- | ---- | ---- | -------------------------------------- |
| Liste                                               | [ ]  | …    | …                                      |
| Pagination                                          | [ ]  | …    | …                                      |
| Détail                                              | [ ]  | …    | …                                      |
| Page 404 pour un identifiant inexistant             | [ ]  | …    | …                                      |
| Formulaire de création avec validation côté serveur | [ ]  | …    | …                                      |
| Modification                                        | [ ]  | …    | …                                      |
| Suppression avec confirmation                       | [ ]  | …    | …                                      |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction                             | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------ | ---- | ---- | -------------------------------------- |
| Inscription                          | [ ]  | …    | …                                      |
| Connexion avec mot de passe haché    | [ ]  | …    | …                                      |
| Déconnexion                          | [ ]  | …    | …                                      |
| Protection des pages selon le rôle   | [ ]  | …    | …                                      |
| Contrôle des droits sur chaque route | [ ]  | …    | …                                      |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre   | Principales contributions |
| -------- | ------------------------- |
| Membre 1 | …                         |
| Membre 2 | …                         |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
