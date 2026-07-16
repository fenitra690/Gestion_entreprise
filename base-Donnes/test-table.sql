CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    type_utilisateur_id INT NOT NULL,
    departement_id INT,
    date_embauche DATE,
    statut_employe_id INT NOT NULL,
    telephone VARCHAR(20),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (type_utilisateur_id) REFERENCES types_utilisateur(id),
    FOREIGN KEY (departement_id) REFERENCES departements(id),
    FOREIGN KEY (statut_employe_id) REFERENCES statuts_employe(id)
);

CREATE TABLE candidats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT NOT NULL,
    date_naissance DATE, 
    adresse VARCHAR(255),
    diplome VARCHAR(255),
    experience INT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
);

CREATE TABLE competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE candidat_competences (
    candidat_id INT,
    competence_id INT,
    PRIMARY KEY (candidat_id, competence_id),
    FOREIGN KEY (candidat_id) REFERENCES candidats(id),
    FOREIGN KEY (competence_id) REFERENCES competences(id)
);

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

CREATE TABLE documents_candidature (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    type_document VARCHAR(50), -- CV, Diplôme, Lettre de motivation, etc.
    fichier VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id)
);

CREATE TABLE tests_qcm (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE questions_qcm (
    id INT PRIMARY KEY AUTO_INCREMENT,
    test_id INT NOT NULL,
    enonce TEXT NOT NULL,
    reponses_possibles TEXT NOT NULL, -- JSON ou format "a) ...; b) ...; c) ..."
    reponse_valide CHAR(1) NOT NULL,  -- 'a','b','c',...
    FOREIGN KEY (test_id) REFERENCES tests_qcm(id)
);

CREATE TABLE tests_qcm_passages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    test_id INT NOT NULL,
    date_passage DATETIME DEFAULT CURRENT_TIMESTAMP,
    score DECIMAL(6,2),
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id),
    FOREIGN KEY (test_id) REFERENCES tests_qcm(id)
);

CREATE TABLE reponses_qcm_candidats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    passage_id INT NOT NULL,
    question_id INT NOT NULL,
    reponse_donnee CHAR(1),
    est_correct BOOLEAN,
    FOREIGN KEY (passage_id) REFERENCES tests_qcm_passages(id),
    FOREIGN KEY (question_id) REFERENCES questions_qcm(id)
);

CREATE TABLE entretiens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    candidature_id INT NOT NULL,
    date_entretien DATETIME NOT NULL,
    type VARCHAR(50), -- présentiel, visio, tel
    note DECIMAL(5,2),
    commentaire TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidature_id) REFERENCES candidatures(id)
);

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

CREATE TABLE affiliations_organisme (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employe_id INT NOT NULL,
    organisme_id INT NOT NULL,
    numero_affiliation VARCHAR(100),
    date_affiliation DATE NOT NULL,
    statut_affiliation_id INT NOT NULL,
    documents_affiliation TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employe_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (organisme_id) REFERENCES organismes_sociaux(id),
    FOREIGN KEY (statut_affiliation_id) REFERENCES statuts_affiliation(id)
);

CREATE TABLE postes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    departement_id INT NOT NULL,
    salaire_min DECIMAL(10,2),
    salaire_max DECIMAL(10,2),
    type_poste_id INT NOT NULL,
    statut_poste_id INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (departement_id) REFERENCES departements(id),
    FOREIGN KEY (type_poste_id) REFERENCES types_poste(id),
    FOREIGN KEY (statut_poste_id) REFERENCES statuts_poste(id)
);

CREATE TABLE departements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    responsable_id INT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (responsable_id) REFERENCES utilisateurs(id)
);

CREATE TABLE statuts_contrat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_affiliation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_poste (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_candidature (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE types_poste (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE types_utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE statuts_employe (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE organismes_sociaux (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    type_organisme VARCHAR(100),
    contact VARCHAR(255)
);

CREATE TABLE contrats_essai_statut_historique (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contrat_essai_id INT NOT NULL,
    statut_contrat_id INT NOT NULL,
    date_changement DATETIME DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL COMMENT 'Qui a effectué le changement',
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
    FOREIGN KEY (employe_id) REFERENCES utilisateurs(id),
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
