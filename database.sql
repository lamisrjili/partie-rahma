CREATE DATABASE IF NOT EXISTS tekup_lost_found;
USE tekup_lost_found;

CREATE TABLE IF NOT EXISTS objets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    type_objet VARCHAR(50) NOT NULL,
    lieu VARCHAR(100) NOT NULL,
    date_objet DATE NOT NULL,
    contact VARCHAR(100) NOT NULL,
    statut VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS reclamations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_id INT NOT NULL,
    nom_etudiant VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    date_reclamation DATE NOT NULL,
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE CASCADE
);

INSERT INTO objets (titre, description, type_objet, lieu, date_objet, contact, statut) VALUES
('Chargeur HP', 'Chargeur noir oublie dans la salle B12.', 'Electronique', 'Salle B12', '2026-05-19', 'ahmed@tekup.tn', 'perdu'),
('Carte etudiant', 'Carte trouvee pres de la cafeteria.', 'Document', 'Cafeteria', '2026-05-19', 'security@tekup.tn', 'trouve');
