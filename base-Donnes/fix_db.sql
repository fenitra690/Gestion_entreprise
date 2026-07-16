-- Script pour corriger la structure de la table profils
USE entreprise;

-- Supprimer et recréer la table profils avec la bonne structure
DROP TABLE IF EXISTS profils_competences;
DROP TABLE IF EXISTS profils;

-- Recréer la table profils avec la bonne structure
CREATE TABLE profils (
    id INT PRIMARY KEY AUTO_INCREMENT,
    poste_id INT NOT NULL,
    annee_experience INT,
    annee_experience_obligatoire BOOLEAN,
    age_max INT,
    age_min INT,
    age_obligatoire BOOLEAN,
    genre_id INT,
    genre_obligatoire BOOLEAN,
    niveau_urgence_id INT,
    type_diplome_id INT,
    filiere_id INT,
    diplome_obligatoire BOOLEAN,
    date_limite DATE NOT NULL,
    FOREIGN KEY (poste_id) REFERENCES postes(id),
    FOREIGN KEY (genre_id) REFERENCES genres(id),
    FOREIGN KEY (niveau_urgence_id) REFERENCES niveau_urgences(id),
    FOREIGN KEY (filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (type_diplome_id) REFERENCES types_diplomes(id)
);

-- Recréer la table profils_competences
CREATE TABLE profils_competences (
    profil_id INT,
    competence_id INT,
    est_obligatoire BOOLEAN,
    FOREIGN KEY (profil_id) REFERENCES profils(id),
    FOREIGN KEY (competence_id) REFERENCES competences(id)
);

-- Insérer des données de test
INSERT INTO profils (poste_id, annee_experience, annee_experience_obligatoire, age_min, age_max, age_obligatoire, niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire, date_limite) VALUES
(1, 3, true, 25, 45, false, 1, 4, 1, true, '2024-12-31'),
(2, 5, true, 30, 50, false, 2, 4, 5, true, '2024-11-30'),
(3, 2, false, 22, 40, false, 3, 3, 1, false, '2024-10-31');

-- Insérer les compétences associées
INSERT INTO profils_competences (profil_id, competence_id, est_obligatoire) VALUES
(1, 1, true),
(1, 2, true),
(1, 3, true),
(2, 4, true),
(2, 5, true),
(3, 1, true),
(3, 2, true);

SELECT 'Table profils corrigée avec succès' as message;
