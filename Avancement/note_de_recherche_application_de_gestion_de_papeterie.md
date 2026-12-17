# Note de recherche — Application de gestion de papeterie

*Contexte : Application web de gestion des clients, produits/services et commandes pour une **papeterie** (fournitures scolaires, bureautiques, impressions/reprographie, articles de dessin).*  
*Consignes appliquées : réponses concises (3 à 5 lignes par piste), sources citées, valeurs chiffrées appuyées sur des sources, et identification explicite des points laissés ouverts.*

---

## 1. Matrice des droits par rôle (Section 3)

Les droits suivants sont proposés comme base de travail pour la papeterie et devront être validés ensemble avant l'implémentation.

| Fonctionnalité / Ressource                             |    Visiteur (non connecté)    |              Utilisateur (employé)               |                 Gestionnaire (responsable activité)                  |        Administrateur (comptes & droits)         |     |
| :----------------------------------------------------- | :---------------------------: | :----------------------------------------------: | :------------------------------------------------------------------: | :----------------------------------------------: | --- |
| **Inscription / Connexion / Déconnexion**              |    Inscription & Connexion    |             Connexion & Déconnexion              |                       Connexion & Déconnexion                        |             Connexion & Déconnexion              |     |
| **Catalogue produits & catégories**                    | Lecture limitée *(à décider)* |               Lecture & recherche                |              Lecture, création, modification, archivage              |              Lecture & supervision               |     |
| **Clients (particuliers, écoles, entreprises)**        |          Aucun accès          |         Lecture, création, modification          |        Lecture, création, modification, suppression/archivage        |         Lecture & gestion des accès liés         |     |
| **Commandes & lignes de commande**                     |          Aucun accès          | Création, consultation, mise à jour statut saisi | Consultation complète, validation, annulation, suppression/archivage |                 Lecture & audit                  |     |
| **Tableau de bord (indicateurs & graphiques)**         |          Aucun accès          |            Vue limitée *(à décider)*             |            Accès complet (CA, commandes, stock critique)             |             Accès technique / global             |     |
| **Profil personnel & paramètres**                      |          Aucun accès          |        Modification profil & mot de passe        |                  Modification profil & mot de passe                  |        Modification profil & mot de passe        |     |
| **Comptes utilisateurs, rôles & journal (`AuditLog`)** |          Aucun accès          |                   Aucun accès                    |                  Consultation journal *(à décider)*                  | Gestion complète des comptes, rôles & `AuditLog` |     |

---

## 2. Pistes de recherche — Fonctionnalités attendues (Section 4)

### 2.1 Authentification
* **Comment stocker un mot de passe en sécurité ?**  
  Il faut hacher le mot de passe côté serveur avec un algorithme lent et résistant aux attaques GPU/ASIC, en générant un sel unique par utilisateur. Les recommandations de sécurité placent **Argon2id** en premier choix pour les nouvelles applications (avec un minimum d'au moins `19 MiB` de mémoire, `2` itérations et un degré de parallélisme de `1`), suivi de **scrypt** ou **bcrypt** si nécessaire.  
  *Source : OWASP Password Storage Cheat Sheet / [Exploitr — Password storage: Argon2id, bcrypt, and scrypt compared](https://exploitr.com/articles/password-storage-argon2id-bcrypt-scrypt/)*

* **Session ou jeton : quelle différence ?**  
  L'authentification par **session** conserve l'état de connexion côté serveur et transmet un identifiant de session (souvent via un cookie), ce qui facilite la révocation immédiate d'un compte. L'authentification par **jeton** (comme un JWT) porte les informations d'identité côté client sans état sessionnel obligatoire côté serveur, mais rend l'invalidation instantanée plus délicate sans liste de révocation ou durée de vie courte.  
  *Source : [Authgear — Session vs Token Authentication](https://www.authgear.com/post/session-vs-token-authentication/)*

### 2.2 Autorisation
* **Authentification et autorisation : quelle différence ?**  
  L'**authentification** vérifie l'identité de la personne qui se connecte (« qui êtes-vous ? », par exemple via e-mail et mot de passe). L'**autorisation** détermine ce que cette identité authentifiée a le droit de faire ou de voir (« que pouvez-vous faire ? », par exemple autoriser un employé à saisir une commande mais interdire la gestion des rôles).  
  *Source : [LoginRadius — Authentication vs Authorization](https://www.loginradius.com/blog/identity/authentication-vs-authorization)*

* **Où vérifier les droits ?**  
  Les droits doivent **toujours** être vérifiés côté serveur (sur chaque route/endpoint protégé et avant toute lecture ou écriture en base), car un client peut contourner l'interface. La vérification côté interface (masquer un bouton ou bloquer une route frontend) reste utile pour l'ergonomie, mais ne constitue jamais une barrière de sécurité.  
  *Source : [LoginRadius — Authentication vs Authorization](https://www.loginradius.com/blog/identity/authentication-vs-authorization)*

### 2.3 Navigation
* **Que désigne une route ?**  
  Une route associe une adresse (URL / chemin d'accès, par exemple `/orders` ou `/products/42`) à un traitement ou un écran de l'application. Elle permet de structurer la navigation, de donner une adresse distincte à chaque vue et de transmettre des paramètres (identifiant, filtres, page).

* **Comment traiter une adresse inexistante ?**  
  Lorsqu'une adresse ne correspond à aucune route ou ressource active, l'application doit renvoyer une réponse **HTTP 404 (Not Found)** et afficher une page dédiée claire proposant un retour vers l'accueil ou la liste principale. Cela évite une page blanche ou une erreur technique brute tout en aidant l'utilisateur à reprendre son parcours.  
  *Source : [WBCom Designs — 403 vs 404 Error Code](https://wbcomdesigns.com/403-vs-404-error-code/)*

### 2.4 Liste
* **Pagination côté client ou côté serveur ?**  
  La **pagination côté serveur** charge uniquement la tranche de données nécessaire (par exemple `10` ou `20` lignes par page), ce qui réduit le volume transféré, améliore le temps de chargement initial et limite l'exposition de données sensibles. La pagination côté client n'est adaptée qu'à de petits volumes sûrs et déjà chargés dans le navigateur.  
  *Source : [Koder.ai — Server-side vs client-side filtering: a decision checklist](https://koder.ai/blog/server-side-client-side-filtering-checklist)*

* **Comment trier et filtrer sans tout charger ?**  
  Il faut transmettre les paramètres de recherche, de filtre (ex. catégorie de fournitures, statut de commande) et de tri (colonne et sens) à l'API ou au contrôleur, qui construit une requête base de données ciblée (`WHERE`, `ORDER BY`, `LIMIT`/`OFFSET`). Pour la saisie texte, un léger délai d'attente (*debounce*) côté interface évite de lancer une requête à chaque frappe.  
  *Source : [Koder.ai — Server-side vs client-side filtering: a decision checklist](https://koder.ai/blog/server-side-client-side-filtering-checklist)*

### 2.5 Détail
* **En quoi consiste le problème $N+1$ ?**  
  Le problème $N+1$ survient lorsqu'une application exécute `1` requête pour récupérer une liste de `N` éléments (par exemple `N` commandes), puis `N` requêtes supplémentaires (une par élément) pour charger les données liées (comme le client ou les lignes de commande). Sur `1 000` commandes, cela peut produire `1 001` requêtes au lieu de `1` ou `2` avec un chargement groupé (*eager loading* / jointure).  
  *Source : [Scout APM — Understanding N+1 Database Queries](https://www.scoutapm.com/blog/understanding-n1-database-queries)*

* **Comment réagir à un identifiant inexistant ?**  
  Si l'identifiant demandé (ex. `/customers/99999`) n'existe pas ou n'est pas accessible, l'application doit retourner un statut **HTTP 404** (ou **403** si l'accès est interdit) et afficher un message compréhensible invitant à revenir à la liste. Il faut éviter de faire planter l'écran ou d'exposer une exception SQL.  
  *Source : [WBCom Designs — 403 vs 404 Error Code](https://wbcomdesigns.com/403-vs-404-error-code/)*

### 2.6 Formulaire
* **Où valider les données ?**  
  La validation doit se faire à la fois **côté client** (retour immédiat sur les champs obligatoires, formats ou quantités) et **côté serveur** (validation stricte des types, contraintes métier, unicité et droits). La validation serveur est indispensable car les requêtes API peuvent être envoyées directement hors du formulaire.

* **Comment éviter le double envoi ?**  
  Dès la soumission d'un formulaire, il faut désactiver le bouton de validation (et éventuellement le formulaire), afficher un état de chargement (ex. « Enregistrement… ») et, côté serveur, gérer l'idempotence ou les contraintes d'unicité/transaction. Cela empêche la création accidentelle de doublons (par exemple deux commandes identiques lors d'un double-clic).  
  *Source : [OpenReplay — How to Prevent Double Form Submissions](https://blog.openreplay.com/prevent-double-form-submissions/)*

### 2.7 Suppression
* **Suppression logique ou définitive ?**  
  La **suppression logique** (*soft delete*) marque l'enregistrement comme supprimé/archivé (ex. booléen ou date de suppression) sans l'effacer physiquement, ce qui facilite la restauration et préserve l'historique ou l'audit. La **suppression définitive** (*hard delete*) efface la ligne de la base et libère de l'espace, mais rend la récupération impossible sans sauvegarde.  
  *Source : [GeeksforGeeks — Difference Between Soft Delete and Hard Delete](https://www.geeksforgeeks.org/dbms/difference-between-soft-delete-and-hard-delete/)*

* **Que devient une donnée liée ?**  
  Lorsqu'un client ou un produit est lié à des commandes ou lignes de commande, une suppression définitive sans précaution peut échouer à cause d'une clé étrangère ou effacer l'historique de facturation/commande. Pour une papeterie, il est généralement préférable d'archiver/désactiver un produit ou client plutôt que de détruire l'historique des commandes passées.  
  *Source : [GeeksforGeeks — Difference Between Soft Delete and Hard Delete](https://www.geeksforgeeks.org/dbms/difference-between-soft-delete-and-hard-delete/)*

### 2.8 Tableau de bord
* **Quels indicateurs pour ce métier ?**  
  Pour une papeterie, des indicateurs pertinents sont le **chiffre d'affaires** (du jour / du mois), le **nombre de commandes** par statut, le **taux d'écoulement** (*sell-through rate*, part des unités vendues sur le total disponible) et le **nombre de produits en stock critique / rupture** (ramettes de papier, cahiers, encres, fournitures scolaires).  
  *Source : [Cash Margin Partners — 7 Best Inventory KPI Dashboards for Retail](https://cashmarginpartners.com/blog/7-best-inventory-kpi-dashboards-for-retail)*

* **Quel graphique pour quelle donnée ?**  
  Un **graphique en barres** convient bien pour comparer des catégories ou des périodes discrètes (ex. ventes par catégorie de produits ou commandes par jour). Une **courbe d'évolution** (*line chart*) est adaptée pour suivre une tendance continue dans le temps (ex. évolution du chiffre d'affaires sur plusieurs semaines).

### 2.9 Profil et paramètres
* **Quelles modifications demandent une vérification supplémentaire ?**  
  Les changements sensibles — comme la modification du **mot de passe**, de l'**adresse e-mail** ou la **réinitialisation d'un mot de passe oublié** — exigent une vérification renforcée (mot de passe actuel, jeton à usage unique et expiration courte, ou confirmation par e-mail). Les réponses lors d'une demande de réinitialisation doivent rester neutres pour ne pas révéler si un compte existe.  
  *Source : [OWASP Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html) / [Farchase — Password Reset Security](https://farchase.com/blog/password-reset-security-common-flaws-that-put-accounts-at-risk)*

### 2.10 Retour utilisateur
* **Quels états prévoir pour chaque écran ?**  
  Chaque écran doit prévoir l'**état de chargement** (*loading*), l'**état vide** (*empty state*, lorsqu'aucun client, produit ou commande ne correspond), l'**état d'erreur** et l'**état nominal avec données**. Ces états évitent que l'utilisateur croie l'application bloquée ou buguée lorsqu'une liste est vide ou en cours de récupération.

* **Comment présenter une erreur sans détail technique ?**  
  Il faut afficher un message court, poli et actionnable expliquant ce qui s'est produit et ce que l'utilisateur peut faire (réessayer, vérifier sa saisie ou contacter le responsable). Les traces d'exécution (*stack traces*), requêtes SQL ou détails internes ne doivent jamais apparaître à l'écran et doivent être consignés dans les logs côté serveur.  
  *Source : [cPanel — HTTP Error Codes and Quick Fixes](https://docs.cpanel.net/knowledge-base/web-services/http-error-codes-and-quick-fixes/)*

---

## 3. Données et modèle conceptuel / relationnel (Section 5)

### 3.1 Relations attendues
* Un **Client** (`Customer`) passe plusieurs **Commandes** (`Order`) : relation `1..N`.
* Une **Commande** (`Order`) contient plusieurs **Lignes de commande** (`OrderLine`) : relation `1..N`.
* Chaque **Ligne de commande** (`OrderLine`) concerne un **Produit** (`Product`) : relation `N..1`.
* Une **Catégorie** (`Category`) regroupe plusieurs **Produits** (`Product`) : relation `1..N` (ou `0..N` selon vos règles).
* Un **Utilisateur** (`User`) peut être lié aux commandes saisies/gérées et aux entrées du journal d'audit (`AuditLog`).

### 3.2 Entités, attributs, types, clés et contraintes (proposition à affiner)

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

### 3.3 Schéma du modèle de données (Mermaid)

```mermaid
erDiagram
    USER ||--o{ ORDER : "enregistre"
    USER ||--o{ AUDIT_LOG : "effectue"
    CUSTOMER ||--o{ ORDER : "passe"
    CATEGORY ||--o{ PRODUCT : "classe"
    ORDER ||--|{ ORDER_LINE : "contient"
    PRODUCT ||--o{ ORDER_LINE : "est_present_dans"

    USER {
        int id PK
        string full_name
        string email UK
        string password_hash
        string role
        boolean is_active
        timestamp created_at
    }

    CUSTOMER {
        int id PK
        string name
        string customer_type
        string email
        string phone
        text address
        timestamp deleted_at
    }

    CATEGORY {
        int id PK
        string name UK
        text description
    }

    PRODUCT {
        int id PK
        int category_id FK
        string sku UK
        string name
        decimal unit_price
        int stock_quantity
        int reorder_threshold
    }

    ORDER {
        int id PK
        string order_number UK
        int customer_id FK
        int user_id FK
        string status
        decimal total_amount
        timestamp ordered_at
    }

    ORDER_LINE {
        int id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal unit_price
        decimal line_total
    }

    AUDIT_LOG {
        int id PK
        int user_id FK
        string action
        string entity_type
        string entity_id
        timestamp created_at
    }
```

---

## 4. Pistes de recherche — Design d'interface (Section 6)

### 4.1 Comprendre l'utilisateur
* **Que désigne un persona ?**  
  Un persona est un profil type fictif mais fondé sur des observations/données réelles qui représente un segment d'utilisateurs (ex. l'employé de comptoir pressé lors de la rentrée scolaire ou le responsable de la papeterie). Il aide l'équipe à garder les besoins, tâches et contraintes des utilisateurs au centre des décisions de conception.  
  *Source : [Usabilis — Persona en UX Design](https://usabilis.com/persona-ux-design/)*

* **Que désigne un parcours utilisateur ?**  
  Un parcours utilisateur (*user journey*) décrit les étapes, actions, points de contact et éventuels points de friction vécus par un utilisateur pour accomplir un objectif (par exemple : rechercher un client, créer une commande de fournitures et vérifier le stock). Il permet d'identifier les écrans nécessaires et les endroits où simplifier l'expérience.  
  *Source : [Usabilis — Persona en UX Design](https://usabilis.com/persona-ux-design/)*

### 4.2 Structurer l'information
* **Comment organiser un menu ?**  
  Un menu doit refléter le modèle mental des utilisateurs et regrouper les rubriques par tâches ou domaines métier cohérents (ex. Tableau de bord, Commandes, Clients, Produits, Paramètres). Il faut limiter le nombre d'entrées de premier niveau, utiliser des libellés clairs et garder une navigation prévisible sur tous les écrans.  
  *Source : [Card Sorting — Information Architecture](https://www.card-sorting.com/information-architecture/)*

* **Que montre un tri par cartes ?**  
  Le tri par cartes (*card sorting*) montre comment les participants regroupent des contenus ou fonctionnalités (sur des cartes) et quels noms de catégories leur semblent naturels. Il révèle les écarts entre l'organisation pensée par les développeurs et celle attendue par les utilisateurs pour bâtir l'architecture du menu.  
  *Source : [usability.de — Card Sorting](https://www.usability.de/en/services/methods/card-sorting.html)*

### 4.3 Identité visuelle
* **Que contient une charte graphique ?**  
  Une charte graphique rassemble les règles visuelles d'une marque ou d'un produit : le logo et ses variantes/usages, la palette de couleurs (avec codes HEX/RGB/CMYK et règles d'usage), la typographie (polices, tailles, graisses), les principes de mise en page et d'espacement, ainsi que les styles d'icônes et d'illustrations. Elle garantit une identité cohérente sur tous les supports.  
  *Source : [Adobe UK — Graphic Charter Guide](https://www.adobe.com/uk/creativecloud/design/discover/graphic-charter.html)*

### 4.4 Mise en forme
* **Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques courantes ?**  
  Une pratique courante combine une **grille à 12 colonnes** pour structurer les zones de page, une **échelle d'espacement basée sur un multiple de `8 px`** (avec `4 px` pour les micro-espacements internes) pour les marges, gouttières et hauteurs de composants, et une **hiérarchie typographique** claire distinguant titres, sous-titres, corps de texte et libellés. Cela assure l'alignement et un rythme visuel régulier.  
  *Source : [GridMakerPro — The 8pt grid, 12-column layout and baseline grid explained](https://gridmakerpro.com/learn/web-design-grid-systems-12-column-baseline-8pt/)*

### 4.5 Couleur et accessibilité
* **Quel contraste minimal recommandé ?**  
  Selon les critères WCAG (niveau AA), le rapport de contraste minimal recommandé est d'au moins **`4.5:1`** pour le texte courant et d'au moins **`3:1`** pour le grand texte (à partir de `18 pt` / `24 px` normal ou `14 pt` / `18.5 px` gras). Il ne faut pas se reposer uniquement sur la couleur pour transmettre une information (comme un statut ou une erreur).  
  *Source : [TestParty — What Is the WCAG 4.5:1 Contrast Ratio](https://testparty.ai/blog/wcag-contrast-ratio-guide)*

* **Quelle taille pour une zone tactile ?**  
  WCAG 2.2 (niveau AA) fixe une taille minimale de zone cible interactive d'au moins **`24 × 24` pixels CSS** (avec des exceptions), tandis qu'une cible d'environ **`44 × 44` pixels CSS** est recommandée pour un confort tactile optimal. Des boutons ou liens trop petits ou trop serrés favorisent les erreurs de clic ou de toucher.  
  *Source : [Unlighthouse — Fix touch target size for better accessibility](https://unlighthouse.dev/learn-lighthouse/accessibility/target-size)*

### 4.6 Composants cohérents
* **Que désigne un design system ?**  
  Un design system est un référentiel partagé réunissant des **tokens de design** (variables nommées pour les couleurs, espacements, polices, rayons), des **composants réutilisables** (boutons, champs de formulaire, tableaux, modales) et une **documentation** d'usage et d'accessibilité. Il facilite la cohérence visuelle, la maintenabilité et la collaboration entre conception et développement.  
  *Source : [NamasteDev — Design Systems 101: Tokens, Components, and Documentation](https://namastedev.com/blog/design-systems-101-tokens-components-and-documentation/)*

### 4.7 Retour visuel et états
* **Quels états faut-il dessiner pour un composant ?**  
  Il faut prévoir les états interactifs et fonctionnels pertinents : **par défaut** (*default*), **survol** (*hover*), **focus clavier** (*focus*), **actif/appuyé** (*active/pressed*), **désactivé** (*disabled*), **chargement** (*loading*) et **erreur** (*error*, ou sélection/validation selon le composant). Dessiner ces états évite les comportements incohérents et garantit la visibilité du focus au clavier.  
  *Source : [Stripes Design — UI Component States](https://stripes-design.pl/ui/component-states/)*

### 4.8 Prototyper et tester
* **Quels outils de maquette existent ?**  
  Parmi les outils courants figurent **Figma** (très répandu pour le design collaboratif, les composants et le prototypage interactif), **Penpot** (alternative libre et open source basée sur les standards web SVG/CSS), ainsi que des outils spécialisés comme **Balsamiq** (wireframes rapides) ou **Axure RP** (logique complexe). Le choix dépend du budget, de l'ouverture/hébergement souhaité et de la collaboration en binôme.  
  *Source : [Better Design — Prototyping Tools Compared](https://better-design.com/blog/prototyping-tools)*

* **Comment mener un test avec peu d'utilisateurs ?**  
  Selon Nielsen Norman Group, tester avec **`5` utilisateurs** représentatifs d'un même profil permet de découvrir environ **`85 %`** des problèmes d'utilisabilité courants, en leur demandant de réaliser des tâches concrètes en pensant à voix haute (*think-aloud*) sans les guider. Il vaut mieux faire plusieurs petites itérations avec quelques testeurs et corriger entre chaque cycle plutôt qu'un seul test massif tardif.  
  *Source : [Meet Patel — Usability testing with five users](https://www.themeetpatel.com/blogs/usability-testing-with-five-users)*

---

## 5. Points laissés ouverts à décider ensemble en binôme (Section 2)

1. **Périmètre des niveaux (1, 2 ou 3)** : décider si vous visez uniquement les niveaux 1 et 2 ou si vous intégrez le niveau 3 (réinitialisation par e-mail, corbeille/historique, `AuditLog`).
2. **Stack technique (frontend, backend, base de données, ORM)** : choisir les technologies et justifier chaque outil/bibliothèque (ex. gestion des mots de passe, pagination SQL, graphiques).
3. **Droits précis d'accès** : trancher les cases « à décider » de la matrice des rôles (accès `Visiteur` au catalogue, vue `Utilisateur` sur le tableau de bord, accès `Gestionnaire` à `AuditLog`).
4. **Règles métier de la papeterie** : définir si un produit peut être commandé si `stock_quantity` est inférieur à `quantity`, comment le stock est décrémenté/restauré lors de l'annulation ou modification d'une commande, et si `OrderLine` autorise plusieurs lignes pour le même produit.
5. **Suppression vs archivage** : choisir entre suppression logique (`deleted_at` / `is_active`) et suppression définitive pour chaque entité, et vérifier l'impact sur les contraintes de clés étrangères.
6. **Outil de maquettage et plan de test** : choisir l'outil de maquette (ex. Figma ou Penpot) et planifier le recrutement d'au moins 5 testeurs représentatifs pour valider les écrans clés avant la démonstration.