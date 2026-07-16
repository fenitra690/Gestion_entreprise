 
-- Insertion des genres
INSERT INTO genres (libelle) VALUES 
('Homme'),
('Femme'),
('Autre');

-- types_utilisateurs
INSERT INTO types_utilisateurs (libelle) VALUES
('Administrateur'),
('Recruteur'),
('Evaluateur'),
('Candidat');

-- statuts_poste
INSERT INTO statuts_poste (libelle) VALUES
('Ouvert'),
('Occupé'),
('Non Occupé'),
('Fermé'),
('en_attente'),
('Non valide');

-- statuts_candidature
INSERT INTO statuts_candidature (libelle) VALUES
('en_attente'),
('Acceptée'),
('Rejetée');

-- statuts_contrat
INSERT INTO statuts_contrat (libelle) VALUES
('CDI'),
('CDD'),
('essaie'),
('Stage');

-- statuts_affiliation
INSERT INTO statuts_affiliation (libelle) VALUES
('Actif'),
('Inactif'),
('Suspendu');

-- statuts_employe
INSERT INTO statuts_employe (libelle) VALUES
('Actif'),
('En congé'),
('Terminé');

-- competences
INSERT INTO competences (libelle) VALUES
('Java'),
('Python'),
('Gestion de projet'),
('Communication'),
('SQL');

-- types_diplomes
INSERT INTO types_diplomes (libelle) VALUES
('CEPE'),
('BEPC'),
('Baccalauréat'),
('Licence'),
('Master'),
('Doctorat');

-- filieres
INSERT INTO filieres (libelle) VALUES
('Informatique'),
('Management'),
('Marketing'),
('Finance');

-- proximites
INSERT INTO proximites (ville) VALUES
('Très proche'),
('Proche'),
('Assez proche'),
('Éloigné'),
('Très éloigné');

-- mention
INSERT INTO mention (libelle) VALUES
('Passable'),
('Bien'),
('Très bien'),
('Excellent');

-- niveau_urgences
INSERT INTO niveau_urgences (libelle) VALUES
('Faible'),
('Moyen'),
('Élevé'),
('Urgent');

-- tags supplémentaires pour candidats
INSERT INTO tags (libelle) VALUES
('Débutant'),
('Junior'),
('Confirmé'),
('Senior'),
('Spécialiste'),
('Stagiaire'),
('Alternance');

INSERT INTO utilisateurs (nom, prenom, genre_id, email, mot_de_passe, photo, type_utilisateur_id, telephone) VALUES
('Dupont', 'Jean', 1, 'jean.dupont@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 1, '0601234567'),
('Martin', 'Sophie', 2, 'sophie.martin@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 2, '0609876543'),
('Durand', 'Luc', 1, 'luc.durand@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 3, '0605554443'),
('Lefevre', 'Claire', 2, 'claire.lefevre@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 3, '0601112223'),
('Bernard', 'Marie', 2, 'marie.bernard@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 3, '0612345678'),
('Moreau', 'Thomas', 1, 'thomas.moreau@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 3, '0623456789'),
('Petit', 'Isabelle', 2, 'isabelle.petit@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0634567890'),
('Robert', 'Philippe', 1, 'philippe.robert@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0645678901'),
('Richard', 'Catherine', 2, 'catherine.richard@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0656789012'),
('Durand', 'Pierre', 1, 'pierre.durand@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0667890123'),
('Dubois', 'Julie', 2, 'julie.dubois@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0678901234'),
('Leroy', 'Michel', 1, 'michel.leroy@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0689012345'),
('Simon', 'Nathalie', 2, 'nathalie.simon@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0690123456'),
('Laurent', 'Eric', 1, 'eric.laurent@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0601234567'),
('Michel', 'Sandra', 2, 'sandra.michel@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0612345678'),
('Garcia', 'David', 1, 'david.garcia@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0623456789'),
('Fournier', 'Caroline', 2, 'caroline.fournier@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0634567890'),
('Lopez', 'Antoine', 1, 'antoine.lopez@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0645678901'),
('Martinez', 'Sophie', 2, 'sophie.martinez@email.com', '$2y$10$V/qHVXqfX//r1BSSgHwb/ejz/q5YkcbGd9dqH/eM31Wf3QGbELT6W', 'default.png', 4, '0656789012');

INSERT INTO departements (nom, description, date_creation) VALUES
('Informatique', 'Département en charge des systèmes informatiques', CURRENT_TIMESTAMP),
('Ressources Humaines', 'Gestion des employés et recrutements', CURRENT_TIMESTAMP),
('Marketing', 'Stratégies de promotion et communication', CURRENT_TIMESTAMP);

INSERT INTO postes (titre, description, departement_id, salaire_min, salaire_max, statut_poste_id, date_creation) VALUES
('Développeur Java', 'Développement d applications en Java', 1, 40000.00, 60000.00, 1, CURRENT_TIMESTAMP),
('Responsable RH', 'Gestion des ressources Humaines', 2, 45000.00, 70000.00, 2, CURRENT_TIMESTAMP),
('Recruteur', 'Gestion des recrutements et formations', 2, 45000.00, 70000.00, 2, CURRENT_TIMESTAMP),
('Evaluateur', 'Gestion des entretiens', 2, 45000.00, 70000.00, 2, CURRENT_TIMESTAMP),
('Spécialiste Marketing', 'Création de campagnes publicitaires', 3, 35000.00, 55000.00, 1, CURRENT_TIMESTAMP),
('Développeur Frontend', 'Développement d interfaces utilisateur', 1, 38000.00, 55000.00, 1, CURRENT_TIMESTAMP),
('Data Analyst', 'Analyse de données et reporting', 1, 42000.00, 60000.00, 1, CURRENT_TIMESTAMP),
('Chef de Projet', 'Gestion de projets informatiques', 1, 50000.00, 75000.00, 1, CURRENT_TIMESTAMP),
('Formateur RH', 'Formation et développement des compétences', 2, 40000.00, 58000.00, 2, CURRENT_TIMESTAMP),
('Community Manager', 'Gestion des réseaux sociaux', 3, 32000.00, 48000.00, 1, CURRENT_TIMESTAMP);

-- Insertion des employés (Administrateur RH, Recruteur, Evaluateurs)
INSERT INTO employes (date_embauche, utilisateur_id, poste_id) VALUES
('2022-06-15', 3, 4),
('2023-02-10', 4, 4),
('2023-04-01', 5, 4), 
('2023-05-15', 6, 4), 
('2023-01-15', 1, 1), 
('2023-03-10', 2, 3); 

update employes set departement_id = 2 ;

INSERT INTO experiences (annee_debut, annee_fin, poste, lieu) VALUES
(2018, 2022, 'Développeur Junior', 'Paris'),
(2019, 2023, 'Assistant RH', 'Lyon'),
(2015, 2018, 'Développeur Web', 'Paris'),
(2019, 2022, 'Data Analyst Junior', 'Lyon'),
(2017, 2020, 'Chef de Projet', 'Marseille'),
(2018, 2021, 'Community Manager', 'Lille'),
(2016, 2019, 'Formateur', 'Bordeaux'),
(2020, 2023, 'Développeur Frontend', 'Toulouse'),
(2018, 2021, 'Analyste RH', 'Nantes'),
(2019, 2022, 'Recruteur Junior', 'Strasbourg'),
(2017, 2020, 'Gestionnaire de Projet', 'Rennes'),
(2020, 2023, 'Spécialiste Marketing', 'Nice');

INSERT INTO profils (poste_id, annee_experience, annee_experience_obligatoire, age_max, age_min, age_obligatoire, genre_id, genre_obligatoire, niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire, date_limite) VALUES
(1, 3, TRUE, 40, 25, FALSE, 3, FALSE, 3, 2, 1, TRUE, '2025-12-31'),
(2, 5, TRUE, 45, 30, TRUE, 3, FALSE, 2, 3, 2, TRUE, '2025-11-30'),
(3, 2, FALSE, 35, 22, FALSE, 3, FALSE, 1, 2, 3, FALSE, '2026-01-15');

INSERT INTO profils (poste_id, annee_experience, annee_experience_obligatoire, age_max, age_min, age_obligatoire, genre_id, genre_obligatoire, niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire, date_limite) VALUES
(4, 2, TRUE, 35, 22, FALSE, 3, FALSE, 2, 4, 1, TRUE, '2025-12-15'), -- Développeur Frontend
(5, 3, TRUE, 40, 25, FALSE, 3, FALSE, 3, 4, 1, TRUE, '2026-02-28'), -- Data Analyst
(6, 5, TRUE, 45, 28, TRUE, 3, FALSE, 2, 4, 1, TRUE, '2025-11-30'), -- Chef de Projet
(7, 4, TRUE, 42, 26, FALSE, 3, FALSE, 1, 4, 2, TRUE, '2026-01-20'), -- Formateur RH
(8, 2, FALSE, 35, 21, FALSE, 3, FALSE, 1, 3, 3, FALSE, '2025-10-15'); -- Community Manager

-- Additional profiles for posts that don't have one
INSERT INTO profils (poste_id, annee_experience, annee_experience_obligatoire, age_max, age_min, age_obligatoire, genre_id, genre_obligatoire, niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire, date_limite) VALUES
(5, 2, FALSE, 35, 20, FALSE, 3, FALSE, 1, 3, 3, FALSE, '2025-12-31'), -- Spécialiste Marketing
(10, 1, FALSE, 30, 18, FALSE, 3, FALSE, 1, 3, 3, FALSE, '2025-10-15'); -- Community Manager

INSERT INTO profils_competences (profil_id, competence_id, est_obligatoire) VALUES
(1, 1, TRUE),
(1, 5, TRUE),
(2, 3, TRUE),
(2, 4, FALSE),
(3, 4, TRUE);

-- Additional competences for profiles
INSERT INTO profils_competences (profil_id, competence_id, est_obligatoire) VALUES
(9, 4, TRUE), -- Spécialiste Marketing: Communication
(9, 3, FALSE), -- Spécialiste Marketing: Gestion de projet
(10, 4, TRUE); -- Community Manager: Communication

INSERT INTO candidats (utilisateur_id, date_naissance, adresse, proximite_id, experience_id) VALUES
(3, '1990-05-15', '12 rue de la Paix, Paris', 1, 1),
(4, '1995-08-22', '45 avenue des Lilas, Lyon', 2, 2);

-- Insertion des candidats
INSERT INTO candidats (utilisateur_id, date_naissance, adresse, proximite_id, experience_id) VALUES
(7, '1992-03-12', '25 rue Victor Hugo, Paris', 1,3),
(8, '1995-07-18', '18 avenue de la République, Lyon', 2,4),
(9, '1988-11-05', '7 boulevard Gambetta, Marseille', 3,5),
(10, '1993-02-28', '32 rue de la Gare, Lille', 2,6),
(11, '1990-09-15', '15 place de la Mairie, Bordeaux', 1,7),
(12, '1994-12-22', '9 rue des écoles, Toulouse', 2, 8),
(13, '1991-06-08', '21 avenue des Champs, Nantes', 3, 9),
(14, '1996-04-17', '14 rue du commerce, Strasbourg', 2, 10),
(15, '1989-08-30', '28 boulevard Saint-Michel, Rennes', 1,11),
(16, '1993-01-14', '11 avenue Foch, Nice', 2, 12);

-- candidat_diplomes
INSERT INTO candidat_diplomes (candidat_id, type_diplome_id, filiere_id, annee_debut, annee_fin, mention_id, ecole) VALUES
(1, 2, 1, 2012, 2015, 2, 'Université de Paris'),
(2, 3, 2, 2016, 2018, 3, 'Université de Lyon');

-- Insertion de diplômes pour les candidats
INSERT INTO candidat_diplomes (candidat_id, type_diplome_id, filiere_id, annee_debut, annee_fin, mention_id, ecole) VALUES
(3, 4, 1, 2010, 2013, 2, 'Université Paris-Saclay'),
(4, 4, 1, 2012, 2015, 3, 'Université Lyon 1'),
(5, 5, 2, 2013, 2015, 2, 'EM Lyon'),
(6, 3, 3, 2014, 2016, 3, 'EDHEC'),
(7, 4, 1, 2011, 2014, 2, 'Université de Bordeaux'),
(8, 4, 1, 2015, 2018, 3, 'Université Toulouse III'),
(9, 5, 2, 2016, 2018, 2, 'Audencia'),
(10, 4, 3, 2013, 2016, 3, 'Université de Strasbourg'),
(11, 5, 1, 2014, 2016, 2, 'INSA Rennes'),
(12, 4, 3, 2015, 2018, 3, 'SKEMA Nice');

-- candidat_competences
INSERT INTO candidat_competences (candidat_id, competence_id) VALUES
(1, 1),
(1, 5),
(2, 3),
(2, 4);

-- Insertion de compétences pour les candidats
INSERT INTO candidat_competences (candidat_id, competence_id) VALUES
(3, 1), (3, 3),
(4, 2), (4, 5),
(5, 3), (5, 4),
(6, 4), (6, 5),
(7, 1), (7, 2),
(8, 1), (8, 3),
(9, 3), (9, 4),
(10, 2), (10, 5),
(11, 1), (11, 5),
(12, 3), (12, 4);

INSERT INTO candidatures (candidat_id, poste_id, statut_candidature_id, score, date_candidature) VALUES
(1, 1, 1, 85.50, CURRENT_TIMESTAMP),
(2, 2, 1, 78.00, CURRENT_TIMESTAMP);

-- Additional candidatures for open posts
INSERT INTO candidatures (candidat_id, poste_id, statut_candidature_id, score, date_candidature) VALUES
(3, 1, 1, 82.00, CURRENT_TIMESTAMP), -- Développeur Java
(4, 1, 1, 90.50, CURRENT_TIMESTAMP), -- Développeur Java
(5, 5, 1, 75.00, CURRENT_TIMESTAMP), -- Spécialiste Marketing
(6, 5, 1, 88.00, CURRENT_TIMESTAMP), -- Spécialiste Marketing
(7, 6, 1, 79.50, CURRENT_TIMESTAMP), -- Développeur Frontend
(8, 6, 1, 85.00, CURRENT_TIMESTAMP), -- Développeur Frontend
(9, 7, 1, 87.00, CURRENT_TIMESTAMP), -- Data Analyst
(10, 7, 1, 80.50, CURRENT_TIMESTAMP), -- Data Analyst
(11, 8, 1, 92.00, CURRENT_TIMESTAMP), -- Chef de Projet
(12, 8, 1, 78.50, CURRENT_TIMESTAMP), -- Chef de Projet
(3, 10, 1, 83.00, CURRENT_TIMESTAMP), -- Community Manager
(4, 10, 1, 89.00, CURRENT_TIMESTAMP); -- Community Manager

INSERT INTO candidat_tags (candidature_id, tag_id) VALUES
(1, 1),
(1, 4),
(2, 2),
(2, 3);

INSERT INTO tests_qcm (titre, profil_id, description) VALUES
('Test Développeur Java - Niveau Intermédiaire', 1, 'Évaluation des compétences en Java, Spring et bases de données'),
('Test RH - Recrutement et Gestion du Personnel', 2, 'Évaluation des connaissances en ressources humaines'),
('Test Recruteur - Techniques d''entretien', 3, 'Évaluation des compétences en recrutement et sélection');

-- Create new tests for profiles without existing tests
INSERT INTO tests_qcm (titre, profil_id, description) VALUES
('Test Spécialiste Marketing - Niveau Junior', 9, 'Évaluation des compétences en marketing digital et communication'),
('Test Community Manager - Réseaux Sociaux', 10, 'Évaluation des compétences en gestion de réseaux sociaux');

INSERT INTO tests_qcm (titre, profil_id, description) VALUES
('Test Développeur Frontend - Niveau Intermédiaire', 4, 'Évaluation des compétences en développement frontend (HTML, CSS, JavaScript, React)'),
('Test Data Analyst - Analyse de Données', 5, 'Évaluation des compétences en analyse de données et outils BI'),
('Test Chef de Projet - Gestion de Projet', 6, 'Évaluation des compétences en gestion de projet et méthodologies agiles');

INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide, point) VALUES
(1, 'Quelle est la différence entre "==" et ".equals()" en Java?', 'A) == compare les références, .equals() compare le contenu|B) == compare le contenu, .equals() compare les références|C) Les deux sont identiques|D) == est pour les primitives, .equals() pour les objets', 'A', 2),
(1, 'Qu''est-ce que Spring Framework?', 'A) Un langage de programmation|B) Un framework Java pour le développement d''applications|C) Une base de données|D) Un système d''exploitation', 'B', 1),
(1, 'Quelle annotation Spring est utilisée pour injecter des dépendances?', 'A) @Controller|B) @Autowired|C) @Entity|D) @Service', 'B', 2),
(1, 'Qu''est-ce que Hibernate?', 'A) Un framework de test|B) Un ORM (Object-Relational Mapping)|C) Un serveur web|D) Un langage de requête', 'B', 1),
(1, 'Quelle est la complexité temporelle d''une recherche dans une HashMap?', 'A) O(n)|B) O(1)|C) O(log n)|D) O(n²)', 'B', 3);

INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide, point) VALUES
(2, 'Qu''est-ce que le code du travail?', 'A) Un livre sur les techniques de travail|B) L''ensemble des lois qui régissent les relations de travail|C) Un logiciel de gestion RH|D) Un contrat type', 'B', 2),
(2, 'Quelle est la durée légale du travail en France?', 'A) 35h/semaine|B) 39h/semaine|C) 40h/semaine|D) 42h/semaine', 'A', 1),
(2, 'Qu''est-ce qu''un entretien annuel d''évaluation?', 'A) Un entretien de recrutement|B) Un entretien de licenciement|C) Un bilan annuel entre manager et collaborateur|D) Une réunion d''équipe', 'C', 2),
(2, 'Quels sont les 3 piliers de la QVT?', 'A) Salaire, avantages, conditions|B) Environnement, relations, épanouissement|C) Santé, sécurité, bien-être|D) Productivité, qualité, innovation', 'B', 3),
(2, 'Qu''est-ce que le CSE?', 'A) Comité Social et Économique|B) Convention Syndicale d''Entreprise|C) Contrat de Sécurité Emploi|D) Commission des Salaires et Emplois', 'A', 1);

INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide, point) VALUES
(3, 'Qu''est-ce que la méthode STAR en entretien?', 'A) Situation, Task, Action, Result|B) Skills, Time, Analysis, Response|C) Strategy, Technique, Analysis, Review|D) Screening, Testing, Assessing, Recruiting', 'A', 2),
(3, 'Quelle question est interdite en entretien d''embauche?', 'A) Quelles sont vos ambitions professionnelles?|B) Êtes-vous enceinte?|C) Quels sont vos points faibles?|D) Pourquoi voulez-vous travailler ici?', 'B', 3),
(3, 'Qu''est-ce qu''un ATS?', 'A) Applicant Tracking System|B) Automated Testing System|C) Advanced Talent Screening|D) Automated Training System', 'A', 1),
(3, 'Combien de temps en moyenne dure un processus de recrutement?', 'A) 1-2 semaines|B) 3-4 semaines|C) 6-8 semaines|D) 2-3 mois', 'C', 2),
(3, 'Quel est le principal objectif d''un entretien téléphonique?', 'A) Faire une offre salariale|B) Présenter l''entreprise|C) Faire un premier screening|D) Test technique', 'C', 1);

-- Insert questions for new tests
INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide, point) VALUES
(4, 'Quel réseau social est le plus adapté pour le B2B?', 'A) Instagram|B) LinkedIn|C) TikTok|D) Snapchat', 'B', 2),
(4, 'Qu''est-ce qu''une campagne SEA?', 'A) Publicité payante sur les moteurs de recherche|B) Gestion des réseaux sociaux|C) Emailing|D) Relations publiques', 'A', 2),
(4, 'Quel indicateur mesure l''engagement sur les réseaux sociaux?', 'A) CTR|B) CPC|C) Engagement Rate|D) CPM', 'C', 1),
(5, 'Quel outil est utilisé pour programmer des posts sur les réseaux sociaux?', 'A) Hootsuite|B) Visual Studio|C) MySQL|D) Jira', 'A', 2),
(5, 'Qu''est-ce qu''un hashtag?', 'A) Un mot-clé précédé de # pour catégoriser du contenu|B) Un type de publicité|C) Un format de fichier|D) Un algorithme de recherche', 'A', 1),
(5, 'Quel est le rôle d''un Community Manager?', 'A) Développer des applications|B) Gérer la présence en ligne d''une marque|C) Analyser des données financières|D) Configurer des serveurs', 'B', 2);

INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide, point) VALUES
-- Questions for Test ID 6 (Développeur Frontend, Profil ID 4)
(6, 'Quel framework est couramment utilisé pour le développement frontend?', 'A) Django|B) React|C) Spring|D) Hibernate', 'B', 2),
(6, 'Quelle est la principale différence entre CSS Grid et Flexbox?', 'A) Grid est unidimensionnel, Flexbox est bidimensionnel|B) Grid est bidimensionnel, Flexbox est unidimensionnel|C) Les deux sont identiques|D) Grid est pour le backend', 'B', 2),
(6, 'Quel outil est utilisé pour gérer les dépendances en JavaScript?', 'A) Maven|B) npm|C) Composer|D) Gradle', 'B', 1),
-- Questions for Test ID 7 (Data Analyst, Profil ID 5)
(7, 'Quel outil est utilisé pour visualiser des données?', 'A) Tableau|B) Photoshop|C) Eclipse|D) Notepad++', 'A', 2),
(7, 'Qu''est-ce qu''une jointure SQL?', 'A) Une requête pour supprimer des données|B) Une requête pour combiner des tables|C) Une requête pour trier des données|D) Une requête pour insérer des données', 'B', 2),
(7, 'Quel est l''objectif principal d''un Data Analyst?', 'A) Développer des applications|B) Analyser des données pour prendre des décisions|C) Gérer des serveurs|D) Créer des sites web', 'B', 1),
-- Questions for Test ID 8 (Chef de Projet, Profil ID 6)
(8, 'Quel est le rôle principal d''un chef de projet?', 'A) Coder l''application|B) Coordonner les équipes et suivre les délais|C) Gérer les serveurs|D) Créer des campagnes marketing', 'B', 2),
(8, 'Quelle méthodologie est agile?', 'A) Waterfall|B) Scrum|C) V-Model|D) Spiral', 'B', 2),
(8, 'Qu''est-ce qu''un diagramme de Gantt?', 'A) Un outil de visualisation de données|B) Un planning de projet|C) Un type de base de données|D) Un langage de programmation', 'B', 1);

-- Insert QCM test passages for the candidatures
INSERT INTO tests_qcm_passages (candidat_id, test_id, date_passage, score) VALUES
(1, 1, '2025-09-22 09:00:00', 82.00), 
(2, 2, '2025-09-22 10:00:00', 70.00), 
(3, 1, '2025-09-23 09:00:00', 80.00), 
(4, 1, '2025-09-23 10:00:00', 95.00), 
(5, 4, '2025-09-24 09:00:00', 75.00), -- Spécialiste Marketing (new test needed)
(6, 4, '2025-09-24 10:00:00', 88.00), -- Spécialiste Marketing
(7, 6, '2025-09-25 09:00:00', 78.00), -- Développeur Frontend
(8, 6, '2025-09-25 10:00:00', 85.00), -- Développeur Frontend
(9, 7, '2025-09-26 09:00:00', 90.00), -- Data Analyst
(10, 7, '2025-09-26 10:00:00', 82.00), -- Data Analyst
(11, 8, '2025-09-27 09:00:00', 92.00), -- Chef de Projet
(12, 8, '2025-09-27 10:00:00', 79.00), -- Chef de Projet
(3, 5, '2025-09-28 09:00:00', 83.00), -- Community Manager
(4, 5, '2025-09-28 10:00:00', 90.00); -- Community Manager

-- Insert QCM responses for candidatures
INSERT INTO reponses_qcm_candidats (candidat_id, question_id, passage_id, reponse_donnee, est_correct) VALUES
(1, 1, 1, 'A', TRUE), (1, 2, 1, 'B', TRUE), (1, 3, 1, 'B', TRUE), (1, 4, 1, 'B', TRUE), (1, 5, 1, 'C', FALSE),
(2, 1, 2, 'A', TRUE), (2, 2, 2, 'B', TRUE), (2, 3, 2, 'B', TRUE), (2, 4, 2, 'B', TRUE), (2, 5, 2, 'C', FALSE),
(3, 1, 3, 'A', TRUE), (3, 2, 3, 'B', TRUE), (3, 3, 3, 'B', TRUE), (3, 4, 3, 'B', TRUE), (3, 5, 3, 'C', FALSE),
(4, 1, 4, 'A', TRUE), (4, 2, 4, 'B', TRUE), (4, 3, 4, 'B', TRUE), (4, 4, 4, 'B', TRUE), (4, 5, 4, 'B', TRUE),
(5, 46, 5, 'B', TRUE), (5, 47, 5, 'A', TRUE), (5, 48, 3, 'D', FALSE),
(6, 46, 6, 'B', TRUE), (6, 47, 6, 'A', TRUE), (6, 48, 6, 'C', TRUE),
(7, 52, 7, 'B', TRUE), (7, 53, 7, 'C', FALSE), (7, 54, 7, 'B', TRUE),
(8, 52, 8, 'B', TRUE), (8, 53, 8, 'B', TRUE), (8, 54, 8, 'B', TRUE),
(9, 55, 9, 'A', TRUE), (9, 56, 9, 'B', TRUE), (9, 57, 9, 'B', TRUE),
(10, 55, 10, 'A', TRUE), (10, 56, 10, 'B', TRUE), (10, 57, 10, 'C', FALSE),
(11, 58, 11, 'B', TRUE), (11, 59, 11, 'B', TRUE), (11, 60, 11, 'B', TRUE),
(12, 58, 12, 'B', TRUE), (12, 59, 12, 'C', FALSE), (12, 60, 12, 'B', TRUE),
(3, 49, 13, 'A', TRUE), (3, 50, 13, 'A', TRUE), (3, 51, 13, 'C', TRUE),
(4, 49, 14, 'A', TRUE), (4, 50, 12, 'A', TRUE), (4, 51, 14, 'B', TRUE);

-- Insert evaluators (assuming employes 3-6 are evaluators)
INSERT INTO evaluateurs (employe_id) VALUES
(3), (4), (5), (6);

-- Insert interview notes for the new candidatures
INSERT INTO entretiens (candidature_id, evaluateur_id, date_entretien, note, commentaire, date_creation) VALUES
(1, 1, '2025-09-24 10:00:00', 86.00, 'Bonnes compétences techniques.', CURRENT_TIMESTAMP),
(2, 1, '2025-09-24 11:00:00', 88.00, 'Bonnes compétences techniques.', CURRENT_TIMESTAMP),
(3, 1, '2025-09-25 10:00:00', 85.00, 'Bonnes compétences techniques, mais manque d''expérience en Spring.', CURRENT_TIMESTAMP),
(4, 2, '2025-09-25 11:00:00', 92.00, 'Excellente maîtrise de Java et bonne communication.', CURRENT_TIMESTAMP),
(5, 3, '2025-09-26 09:30:00', 78.00, 'Bonne créativité, mais manque de stratégie digitale.', CURRENT_TIMESTAMP),
(6, 4, '2025-09-26 10:30:00', 90.00, 'Solide expérience en marketing digital.', CURRENT_TIMESTAMP),
(7, 1, '2025-09-27 14:00:00', 80.00, 'Compétences en frontend correctes, à approfondir sur React.', CURRENT_TIMESTAMP),
(8, 2, '2025-09-27 15:00:00', 87.00, 'Bonne maîtrise des outils frontend et esprit d''équipe.', CURRENT_TIMESTAMP),
(9, 3, '2025-09-28 09:00:00', 89.00, 'Excellente analyse de données, mais communication à améliorer.', CURRENT_TIMESTAMP),
(10, 4, '2025-09-28 10:00:00', 82.00, 'Bonnes bases en analyse, manque d''expérience en outils BI.', CURRENT_TIMESTAMP),
(11, 1, '2025-09-29 11:00:00', 94.00, 'Leadership naturel et excellente gestion de projet.', CURRENT_TIMESTAMP),
(12, 2, '2025-09-29 12:00:00', 79.00, 'Gestion de projet correcte, mais manque de rigueur.', CURRENT_TIMESTAMP),
(13, 3, '2025-09-30 09:30:00', 84.00, 'Bonne présence sur les réseaux sociaux, à développer.', CURRENT_TIMESTAMP),
(14, 4, '2025-09-30 10:30:00', 91.00, 'Expertise confirmée en gestion de communauté.', CURRENT_TIMESTAMP);

-- Insertion des organismes sociaux
INSERT INTO organismes_sociaux (id, nom, type_organisme, contact) VALUES
(1, 'CNAPS', 'Caisse de retraite', 'contact@cnaps.mg'),
(2, 'OSTIE', 'Caisse de santé', 'contact@ostie.mg');

DELETE FROM affiliations_organisme;
ALTER TABLE affiliations_organisme AUTO_INCREMENT = 1;

-- Insertion des affiliations pour les employés
INSERT INTO affiliations_organisme (employe_id, organisme_id, numero_affiliation, date_affiliation, statut_affiliation_id, documents_affiliation) VALUES
-- Employé 1 (RAKOTO Jean) - Affilié aux deux organismes
(1, 1, 'CNAPS-2022-001', '2022-07-01', 1, 'Contrat CNAPS signé'),
(1, 2, 'OSTIE-2022-001', '2022-07-01', 1, 'Fiche affiliation OSTIE'),

-- Employé 2 (RASOA Marie) - Affilié seulement à CNAPS
(2, 1, 'CNAPS-2023-002', '2023-03-01', 1, 'Document affiliation CNAPS'),

-- Employé 3 (RAJAONA Paul) - Affiliations en attente
(3, 1, 'CNAPS-2023-003', '2023-04-15', 1, 'Dossier validé'),
(3, 2, 'OSTIE-2023-002', '2023-04-15', 1, 'En attente pièces manquantes'),

-- Employé 4 (RANDRIANASOLO Sara) - Non affilié (pas d'insertion)

-- Employé 5 (RAKOTOBE Marc) - Affilié aux deux organismes
(5, 1, 'CNAPS-2023-004', '2023-02-01', 1, 'Affiliation complète'),
(5, 2, 'OSTIE-2023-003', '2023-02-01', 1, 'Tous documents fournis'),

-- Employé 6 (RAZAFY Alice) - Affilié seulement à OSTIE
(6, 2, 'OSTIE-2023-004', '2023-04-01', 1, 'Affiliation santé validée');

-- Insertion de l'historique des statuts (optionnel - pour le suivi)
INSERT INTO affiliations_statut_historique (affiliation_id, statut_affiliation_id, utilisateur_id, commentaire) VALUES
-- Historique pour l'affiliation 1 (RAKOTO Jean - CNAPS)
(1, 2, 1, 'Dossier déposé'),
(1, 1, 1, 'Affiliation validée'),

-- Historique pour l'affiliation 2 (RAKOTO Jean - OSTIE)
(2, 2, 1, 'En attente de validation médicale'),
(2, 1, 1, 'Affiliation approuvée'),

-- Historique pour l'affiliation 3 (RASOA Marie - CNAPS)
(3, 2, 1, 'Dossier incomplet'),
(3, 1, 1, 'Pièces complétées - affiliation active'),

-- Historique pour l'affiliation 7 (RAKOTOBE Marc - CNAPS)
(6, 1, 1, 'Affiliation directe - statut cadre'),

-- Historique pour l'affiliation 8 (RAKOTOBE Marc - OSTIE)
(7, 1, 1, 'Affiliation famille incluse'),

-- Historique pour l'affiliation 9 (RAZAFY Alice - OSTIE)
(8, 2, 1, 'Attente certificat médical'),
(8, 1, 1, 'Certificat reçu - affiliation active');