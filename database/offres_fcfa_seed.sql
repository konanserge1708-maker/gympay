-- Mise à jour des offres (FCFA). Exécuter sur une base existante APRÈS les ALTER ci‑dessous.
-- ⚠ Décommentez DROP si vous pouvez perdre les ventes référencées (installation test).

SET NAMES utf8mb4;

-- Colonnes (exécuter une fois ; en cas de « Duplicate column », ignorer l’instruction concernée).
ALTER TABLE packages
    MODIFY name VARCHAR(140) NOT NULL;

ALTER TABLE packages
    ADD COLUMN subscriber_only TINYINT(1) NOT NULL DEFAULT 0
        COMMENT '1=tarifs abonnés (packs)'
        AFTER duration_days;

ALTER TABLE packages
    ADD COLUMN sort_order SMALLINT NOT NULL DEFAULT 0 AFTER subscriber_only;
-- Réinitialisation catalogue (⚠ désactive FK temporairement)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE sales;
TRUNCATE TABLE packages;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO packages (name, price, sessions_count, duration_days, subscriber_only, sort_order) VALUES
-- Abonnements (tous)
('Abonnement 1 mois', 5000, 9999, 30, 0, 10),
('Abonnement 3 mois', 10000, 9999, 90, 0, 11),
('Abonnement 6 mois', 15000, 9999, 180, 0, 12),
('Abonnement 1 an', 30000, 9999, 365, 0, 13),
-- Packs réservés aux membres sous abonnement (pas hors abonnement)
('Pack 1 séance — tarif abonné', 1000, 1, 30, 1, 20),
('Pack 3 séances — tarif abonné', 3000, 3, 90, 1, 21),
('Pack 10 séances — tarif abonné', 9000, 10, 120, 1, 22),
('Pack 30 séances — tarif abonné', 25000, 30, 180, 1, 23),
-- Non abonné (2000 par séance)
('Séance sans abonnement', 2000, 1, 7, 0, 90);
