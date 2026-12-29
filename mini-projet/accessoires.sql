USE velo_nador;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS accessoires;

CREATE TABLE accessoires (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix_jour INT NOT NULL,
    stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO accessoires (nom, prix_jour, stock) VALUES
    ('Casque', 1000, 10),
    ('Antivol', 500, 8),
    ('Siège enfant', 2000, 0);