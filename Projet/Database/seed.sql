-- Jeu de données de test et de démonstration (seed.sql)
-- Contexte : Application de gestion d'une papeterie (SQLite)
-- Compatible avec le schéma SQLite (colonne image obligatoire sur product)

PRAGMA foreign_keys = ON;

-- 1. Rôles applicatifs
INSERT OR IGNORE INTO role (id, role_name, created_at, updated_at) VALUES
(1, 'visiteur', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(2, 'utilisateur', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(3, 'gestionnaire', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(4, 'administrateur', '2026-12-01 08:00:00', '2026-12-01 08:00:00');

-- 2. Comptes utilisateurs (mots de passe fictifs hachés pour démonstration)
INSERT OR IGNORE INTO user (id, full_name, email, password_hash, role_id, is_active, created_at, updated_at) VALUES
(1, 'Nadia Rakoto', 'nadia.admin@papeterie-demo.mg', '$2b$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW', 4, 1, '2026-12-01 08:15:00', '2026-12-01 08:15:00'),
(2, 'Hery Andria', 'hery.gestion@papeterie-demo.mg', '$2b$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW', 3, 1, '2026-12-01 08:20:00', '2026-12-01 08:20:00'),
(3, 'Miora Rasoa', 'miora.employe@papeterie-demo.mg', '$2b$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW', 2, 1, '2026-12-01 08:30:00', '2026-12-01 08:30:00'),
(4, 'Toky Ranaivo', 'toky.inactif@papeterie-demo.mg', '$2b$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW', 2, 0, '2026-12-02 09:00:00', '2026-12-05 14:10:00');

-- 3. Types de clients
INSERT OR IGNORE INTO customer_type (id, name, created_at, updated_at) VALUES
(1, 'Particulier', '2026-12-01 08:35:00', '2026-12-01 08:35:00'),
(2, 'École / Établissement', '2026-12-01 08:35:00', '2026-12-01 08:35:00'),
(3, 'Entreprise', '2026-12-01 08:35:00', '2026-12-01 08:35:00');

-- 4. Clients de la papeterie
INSERT OR IGNORE INTO customer (id, name, customer_type_id, email, phone, address, deleted_at, created_at, updated_at) VALUES
(1, 'Lycée Saint-Michel', 2, 'intendance@lycee-saintmichel.mg', '+261 32 11 400 10', 'Rue Pasteur, Antananarivo', NULL, '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(2, 'Cabinet Conseil Horizon', 3, 'achats@horizon-conseil.mg', '+261 34 22 510 20', 'Immeuble Ny Havana, Analakely', NULL, '2026-12-01 09:15:00', '2026-12-01 09:15:00'),
(3, 'Soa Randria', 1, 'soa.randria@email.mg', '+261 33 45 120 30', 'Lot IVK 42, Anosy', NULL, '2026-12-02 10:00:00', '2026-12-02 10:00:00'),
(4, 'Collège Les Lilas', 2, 'economat@college-lilas.mg', '+261 32 88 900 44', 'Avenue de l''Indépendance', NULL, '2026-12-03 11:20:00', '2026-12-03 11:20:00'),
(5, 'Client Archivé Démo', 1, 'archive.demo@email.mg', '+261 34 00 111 22', 'Adresse archivée', '2026-12-08 16:00:00', '2026-12-02 15:00:00', '2026-12-08 16:00:00');

-- 5. Catégories de produits
INSERT OR IGNORE INTO category (id, name, description) VALUES
(1, 'Cahiers & papier', 'Ramettes de papier, cahiers scolaires, registres et blocs-notes'),
(2, 'Stylos & écriture', 'Stylos à bille, crayons à papier, surligneurs, feutres et gommes'),
(3, 'Bureautique & classement', 'Classeurs, chemises, agrafeuses, trombones et rubans adhésifs'),
(4, 'Beaux-arts & géométrie', 'Peintures, pinceaux, règles, compas et feuilles à dessin');

-- 6. Produits de papeterie (avec image, seuil d'alerte et cas de stock bas)
INSERT OR IGNORE INTO product (id, category_id, sku, name, image, unit_price, stock_quantity, reorder_threshold, is_active, created_at, updated_at) VALUES
(1, 1, 'PAP-A4-80G', 'Ramette papier A4 80g (500 feuilles)', '/uploads/products/ramette-a4-80g.jpg', 28000.00, 120, 25, 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
(2, 1, 'CAH-96P-SPIR', 'Cahier grand format 96 pages spirale', '/uploads/products/cahier-96p-spirale.jpg', 6500.00, 8, 15, 1, '2026-12-01 10:05:00', '2026-12-01 10:05:00'),
(3, 2, 'STY-BIL-BLEU', 'Stylo bille pointe moyenne bleu (boîte de 12)', '/uploads/products/stylo-bille-bleu.jpg', 9000.00, 45, 10, 1, '2026-12-01 10:10:00', '2026-12-01 10:10:00'),
(4, 2, 'SUR-FLU-JAUNE', 'Surligneur fluo jaune', '/uploads/products/surligneur-fluo-jaune.jpg', 2500.00, 4, 10, 1, '2026-12-01 10:15:00', '2026-12-01 10:15:00'),
(5, 3, 'CLA-LEV-A4', 'Classeur à levier dos 75mm A4', '/uploads/products/classeur-levier-a4.jpg', 12000.00, 30, 8, 1, '2026-12-01 10:20:00', '2026-12-01 10:20:00'),
(6, 4, 'GEO-KIT-ECOLE', 'Kit géométrie règle + équerre + rapporteur', '/uploads/products/kit-geometrie.jpg', 5500.00, 0, 5, 0, '2026-12-01 10:25:00', '2026-12-06 11:00:00');

-- 7. Statuts de commande
INSERT OR IGNORE INTO order_status (id, name, created_at, updated_at) VALUES
(1, 'En attente', '2026-12-01 08:40:00', '2026-12-01 08:40:00'),
(2, 'Validée', '2026-12-01 08:40:00', '2026-12-01 08:40:00'),
(3, 'Livrée', '2026-12-01 08:40:00', '2026-12-01 08:40:00'),
(4, 'Annulée', '2026-12-01 08:40:00', '2026-12-01 08:40:00');

-- 8. Commandes clients
INSERT OR IGNORE INTO "order" (id, order_number, customer_id, user_id, order_status_id, total_amount, ordered_at, created_at, updated_at) VALUES
(1, 'CMD-2026-0001', 1, 3, 3, 337000.00, '2026-12-04 10:30:00', '2026-12-04 10:30:00', '2026-12-04 15:00:00'),
(2, 'CMD-2026-0002', 2, 2, 2, 200000.00, '2026-12-09 14:15:00', '2026-12-09 14:15:00', '2026-12-09 16:00:00'),
(3, 'CMD-2026-0003', 3, 3, 1, 22000.00, '2026-12-14 09:45:00', '2026-12-14 09:45:00', '2026-12-14 09:45:00'),
(4, 'CMD-2026-0004', 4, 3, 4, 65000.00, '2026-12-15 11:10:00', '2026-12-15 11:10:00', '2026-12-15 12:00:00');

-- 9. Lignes de commande (cohérentes avec les totaux des commandes)
INSERT OR IGNORE INTO order_line (id, order_id, product_id, quantity, unit_price, line_total, created_at, updated_at) VALUES
(1, 1, 1, 10, 28000.00, 280000.00, '2026-12-04 10:30:00', '2026-12-04 10:30:00'),
(2, 1, 3, 3, 9000.00, 27000.00, '2026-12-04 10:30:00', '2026-12-04 10:30:00'),
(3, 1, 5, 2, 15000.00, 30000.00, '2026-12-04 10:30:00', '2026-12-04 10:30:00'),
(4, 2, 1, 5, 28000.00, 140000.00, '2026-12-09 14:15:00', '2026-12-09 14:15:00'),
(5, 2, 5, 5, 12000.00, 60000.00, '2026-12-09 14:15:00', '2026-12-09 14:15:00'),
(6, 3, 2, 2, 6500.00, 13000.00, '2026-12-14 09:45:00', '2026-12-14 09:45:00'),
(7, 3, 3, 1, 9000.00, 9000.00, '2026-12-14 09:45:00', '2026-12-14 09:45:00'),
(8, 4, 2, 10, 6500.00, 65000.00, '2026-12-15 11:10:00', '2026-12-15 11:10:00');

-- 10. Journal d'audit (exemples pour le niveau avancé)
INSERT OR IGNORE INTO audit_log (id, user_id, action, entity_type, entity_id, details, created_at) VALUES
(1, 1, 'CREATE_USER', 'user', '3', '{"role":"utilisateur","email":"miora.employe@papeterie-demo.mg"}', '2026-12-01 08:30:00'),
(2, 3, 'CREATE_ORDER', 'order', '1', '{"order_number":"CMD-2026-0001","total_amount":337000}', '2026-12-04 10:30:00'),
(3, 2, 'UPDATE_ORDER_STATUS', 'order', '1', '{"from":"Validée","to":"Livrée"}', '2026-12-04 15:00:00'),
(4, 2, 'ARCHIVE_CUSTOMER', 'customer', '5', '{"reason":"Client inactif / test archivage"}', '2026-12-08 16:00:00');
