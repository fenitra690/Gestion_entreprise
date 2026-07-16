-- Tables de référence de base
CREATE TABLE types_utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL 
);

CREATE TABLE genres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

-- Tables de statuts (créées en premier car référencées ailleurs)
CREATE TABLE statuts_poste (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_candidature (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);
 
CREATE TABLE statuts_contrat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_affiliation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_employe (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

-- Table utilisateurs
CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    genre_id INT NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    type_utilisateur_id INT NOT NULL,
    telephone VARCHAR(20),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (type_utilisateur_id) REFERENCES types_utilisateurs(id),
    FOREIGN KEY (genre_id) REFERENCES genres(id)
);

-- Table employes (simplifiée pour éviter référence circulaire)
CREATE TABLE employes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date_embauche DATE,
    utilisateur_id INT,
    statut_employe_id INT DEFAULT 1,
    FOREIGN KEY  (statut_employe_id) REFERENCES statuts_employe(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

-- Table départements (après employes)
CREATE TABLE departements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    responsable_id INT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (responsable_id) REFERENCES employes(id)
);

-- Mise à jour de la table employes pour ajouter la référence à postes
ALTER TABLE employes ADD COLUMN departement_id INT;
ALTER TABLE employes ADD FOREIGN KEY (departement_id) REFERENCES departements(id);

-- Table postes (après départements et statuts_poste)
CREATE TABLE postes (
    id INT PRIMARY KEY AUTO_INCREMENT,  
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    departement_id INT NOT NULL,
    salaire_min DECIMAL(10,2),
    salaire_max DECIMAL(10,2),
    statut_poste_id INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATE DEFAULT NULL, 
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (departement_id) REFERENCES departements(id),
    FOREIGN KEY (statut_poste_id) REFERENCES statuts_poste(id)
);

-- Mise à jour de la table employes pour ajouter la référence à postes
ALTER TABLE employes ADD COLUMN poste_id INT;
ALTER TABLE employes ADD FOREIGN KEY (poste_id) REFERENCES postes(id);

-- Tables pour les compétences et diplômes
CREATE TABLE competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE types_diplomes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE filieres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(255) NOT NULL
);

-- Tables pour les expériences et proximités
CREATE TABLE proximites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ville VARCHAR(255) NOT NULL
);

CREATE TABLE experiences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    annee_debut INT NOT NULL,
    annee_fin INT NOT NULL,
    poste VARCHAR(255) NOT NULL,
    lieu VARCHAR(255)
);

-- Table candidats
CREATE TABLE candidats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT NOT NULL,
    date_naissance DATE, 
    adresse VARCHAR(255),
    proximite_id INT,
    experience_id INT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proximite_id) REFERENCES proximites(id),
    FOREIGN KEY (experience_id) REFERENCES experiences(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE mention (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL
);

-- Tables de liaison
CREATE TABLE candidat_diplomes (
    candidat_id INT,
    type_diplome_id INT,
    filiere_id INT,
    annee_debut INT NOT NULL,
    annee_fin INT,
    mention_id  INT,
    ecole VARCHAR(255) NOT NULL,
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (type_diplome_id) REFERENCES types_diplomes(id),
    FOREIGN KEY (mention_id) REFERENCES mention(id)
);

CREATE TABLE candidat_competences (
    candidat_id INT,
    competence_id INT,
    PRIMARY KEY (candidat_id, competence_id),
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (competence_id) REFERENCES competences(id)
);

-- Table candidatures (après candidats et postes)
CREATE TABLE candidatures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidat_id INT NOT NULL,
    poste_id INT NOT NULL,
    statut_candidature_id INT NOT NULL,
    score DECIMAL(6,2) DEFAULT 0,
    date_candidature DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (poste_id) REFERENCES postes(id),
    FOREIGN KEY (statut_candidature_id) REFERENCES statuts_candidature(id)
);

-- Tables tags (après candidatures)
CREATE TABLE tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE candidat_tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    tag_id INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id),
    FOREIGN KEY (tag_id) REFERENCES tags(id)
);

CREATE TABLE niveau_urgences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(255) NOT NULL
);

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
    note_min DECIMAL(10,2),
    FOREIGN KEY (genre_id) REFERENCES genres(id),
    FOREIGN KEY (poste_id) REFERENCES postes(id),
    FOREIGN KEY (niveau_urgence_id) REFERENCES niveau_urgences(id),
    FOREIGN KEY (filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (type_diplome_id) REFERENCES types_diplomes(id)
);

CREATE TABLE profils_competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    profil_id INT,
    competence_id INT,
    est_obligatoire BOOLEAN,
    FOREIGN KEY (profil_id) REFERENCES profils(id),
    FOREIGN KEY (competence_id) REFERENCES competences(id)
);

-- Tables documents
CREATE TABLE types_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE documents_candidature (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    type_document_id INT,
    fichier VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (type_document_id) REFERENCES types_documents(id),
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id) 
);

-- Tables tests QCM
CREATE TABLE tests_qcm (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    profil_id INT,
    score_min INT,
    description TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (profil_id) REFERENCES profils(id)
);

CREATE TABLE questions_qcm (
    id INT PRIMARY KEY AUTO_INCREMENT,
    test_id INT NOT NULL,
    enonce TEXT NOT NULL,
    reponses_possibles TEXT NOT NULL, -- JSON format: {"A": "Option 1", "B": "Option 2", ...}
    reponse_valide CHAR(1) NOT NULL, -- e.g. 'A', 'B', 'C', 'D'
    point INT DEFAULT 1,
    FOREIGN KEY (test_id) REFERENCES tests_qcm(id)
);

CREATE TABLE tests_qcm_passages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidat_id INT NOT NULL,
    test_id INT NOT NULL,
    date_passage DATETIME DEFAULT CURRENT_TIMESTAMP,
    score DECIMAL(6,2),
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (test_id) REFERENCES tests_qcm(id)
);

CREATE TABLE reponses_qcm_candidats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidat_id INT NOT NULL,
    question_id INT NOT NULL,
    passage_id INT NOT NULL,
    reponse_donnee CHAR(1),
    est_correct BOOLEAN,
    FOREIGN KEY (passage_id) REFERENCES tests_qcm_passages(id),
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (question_id) REFERENCES questions_qcm(id)
);

-- Tables entretiens et evaluateurs
CREATE TABLE evaluateurs (  
    id INT PRIMARY KEY AUTO_INCREMENT,
    employe_id INT,
    FOREIGN KEY (employe_id) REFERENCES employes(id)
);

CREATE TABLE entretiens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    evaluateur_id INT NOT NULL,
    date_entretien DATETIME NOT NULL,
    note DECIMAL(5,2),
    commentaire TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id),
    FOREIGN KEY (evaluateur_id) REFERENCES evaluateurs(id)
);

-- Tables contrats
CREATE TABLE contrats_essai (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidat_id INT NOT NULL,
    poste_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    salaire DECIMAL(10,2) NOT NULL,
    statut_contrat_id INT NOT NULL,
    fichier_contrat VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (poste_id) REFERENCES postes(id),
    FOREIGN KEY (statut_contrat_id) REFERENCES statuts_contrat(id)
);

-- Tables organismes sociaux
CREATE TABLE organismes_sociaux (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    type_organisme VARCHAR(100),
    contact VARCHAR(255)
);

CREATE TABLE affiliations_organisme (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employe_id INT NOT NULL,
    organisme_id INT NOT NULL,
    numero_affiliation VARCHAR(100),
    date_affiliation DATE NOT NULL,
    statut_affiliation_id INT NOT NULL,
    documents_affiliation TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employe_id) REFERENCES employes(id),
    FOREIGN KEY (organisme_id) REFERENCES organismes_sociaux(id),
    FOREIGN KEY (statut_affiliation_id) REFERENCES statuts_affiliation(id)
);

-- Tables d'historique des statuts
CREATE TABLE contrats_essai_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contrat_essai_id INT NOT NULL,
    statut_contrat_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (contrat_essai_id) REFERENCES contrats_essai(id),
    FOREIGN KEY (statut_contrat_id) REFERENCES statuts_contrat(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE affiliations_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    affiliation_id INT NOT NULL,
    statut_affiliation_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (affiliation_id) REFERENCES affiliations_organisme(id),
    FOREIGN KEY (statut_affiliation_id) REFERENCES statuts_affiliation(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE postes_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    poste_id INT NOT NULL,
    statut_poste_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (poste_id) REFERENCES postes(id),
    FOREIGN KEY (statut_poste_id) REFERENCES statuts_poste(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE employes_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employe_id INT NOT NULL,
    statut_employe_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (employe_id) REFERENCES employes(id),
    FOREIGN KEY (statut_employe_id) REFERENCES statuts_employe(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE candidatures_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    statut_candidature_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    commentaire TEXT,
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id),
    FOREIGN KEY (statut_candidature_id) REFERENCES statuts_candidature(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);
