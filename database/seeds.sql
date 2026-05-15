-- GymPay — données de démo (après schema.sql)

SET NAMES utf8mb4;

INSERT INTO packages (name, price, sessions_count, duration_days, subscriber_only, sort_order) VALUES
('Abonnement 1 mois', 5000, 9999, 30, 0, 10),
('Abonnement 3 mois', 10000, 9999, 90, 0, 11),
('Abonnement 6 mois', 15000, 9999, 180, 0, 12),
('Abonnement 1 an', 30000, 9999, 365, 0, 13),
('Pack 1 séance — tarif abonné', 1000, 1, 30, 1, 20),
('Pack 3 séances — tarif abonné', 3000, 3, 90, 1, 21),
('Pack 10 séances — tarif abonné', 9000, 10, 120, 1, 22),
('Pack 30 séances — tarif abonné', 25000, 30, 180, 1, 23),
('Séance sans abonnement', 2000, 1, 7, 0, 90);

INSERT INTO members (full_name, phone, qr_code, membership_type, sessions_remaining, expires_at, status) VALUES
('Amira Benali', '+221771234567', 'MEMBER_1', 'Pack 30 séances — tarif abonné', 24, DATE_ADD(NOW(), INTERVAL 45 DAY), 'active'),
('Julien Leroy', '+221779876543', 'MEMBER_2', 'Séance sans abonnement', 0, DATE_SUB(NOW(), INTERVAL 2 DAY), 'expired');
