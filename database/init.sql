SET NAMES utf8mb4;

CREATE TABLE types_activite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    date_seance DATE NOT NULL,
    heure TIME NOT NULL,
    duree INT NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    age_minimum INT NOT NULL DEFAULT 0,
    equipement VARCHAR(255) NOT NULL,
    visuel VARCHAR(20) NOT NULL DEFAULT '✨',
    type_id INT NOT NULL,
    FOREIGN KEY (type_id) REFERENCES types_activite(id)
);

CREATE TABLE seance_tag (
    seance_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (seance_id, tag_id),
    FOREIGN KEY (seance_id) REFERENCES seances(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('visiteur', 'admin') NOT NULL DEFAULT 'visiteur',
    actif TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('confirmee', 'annulee', 'annulee_meteo', 'terminee') NOT NULL DEFAULT 'confirmee',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE reservation_seance (
    reservation_id INT NOT NULL,
    seance_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (reservation_id, seance_id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (seance_id) REFERENCES seances(id)
);


SET NAMES utf8mb4;

INSERT INTO types_activite (nom) VALUES
('Observation au télescope'),
('Astrophotographie'),
('Conférence');

INSERT INTO tags (nom) VALUES
('Planètes'),
('Ciel profond'),
('Famille'),
('Débutant');

INSERT INTO utilisateurs (nom, email, mot_de_passe, role, actif) VALUES
('Admin Astro', 'admin@astronight.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('Youssef El Mansouri', 'youssef@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visiteur', 1),
('Salma Benali', 'salma@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visiteur', 1);

INSERT INTO seances (
    titre, description, date_seance, heure, duree, capacite, prix, niveau, age_minimum, equipement, visuel, type_id
) VALUES
(
    'Soirée Saturne & Jupiter',
    'Observation des anneaux de Saturne et des lunes de Jupiter.',
    '2026-07-15', '21:30:00', 120, 20, 150.00, 'debutant', 6,
    'Vêtements chauds, lampe rouge', '🪐', 1
),
(
    'Nébuleuses du ciel profond',
    'Initiation à la capture longue pose sur Orion et Andromède.',
    '2026-08-02', '22:00:00', 180, 10, 320.00, 'intermediaire', 14,
    'Appareil photo reflex, trépied', '🌌', 2
),
(
    'Cartographie lunaire avancée',
    'Analyse des cratères et imagerie haute résolution.',
    '2026-08-20', '20:45:00', 150, 8, 280.00, 'avance', 16,
    'Filtre lunaire, ordinateur portable', '🌕', 1
);

INSERT INTO seance_tag (seance_id, tag_id) VALUES
(1, 1),
(1, 3),
(1, 4),
(2, 2),
(3, 1);

INSERT INTO reservations (utilisateur_id, statut, total) VALUES
(2, 'confirmee', 300.00),
(3, 'confirmee', 320.00);

INSERT INTO reservation_seance (reservation_id, seance_id, quantite, prix_unitaire) VALUES
(1, 1, 2, 150.00),
(2, 2, 1, 320.00);