SELECT 
                    c.id as candidat_id,
                    u.nom,
                    u.prenom,
                    u.email, 
                    c.date_naissance,
                    TIMESTAMPDIFF(YEAR, c.date_naissance, CURDATE()) as age,
                    c.adresse,
                    p.ville as proximite,
                    e.annee_debut as exp_annee_debut,
                    e.annee_fin as exp_annee_fin,
                    (e.annee_fin - e.annee_debut) as experience_annees,
                    e.poste as dernier_poste,
                    e.lieu as lieu_experience,
                    cd.type_diplome_id,
                    td.libelle as type_diplome,
                    cd.filiere_id,
                    f.libelle as filiere,
                    cd.mention_id,
                    m.libelle as mention,
                    cd.annee_debut as diplome_annee,
                    cd.ecole,
                    GROUP_CONCAT(DISTINCT comp.libelle SEPARATOR ', ') as competences,
                    cv.date_candidature,
                    cv.statut_candidature_id,
                    sc.libelle as statut_candidature
                FROM candidatures cv
                JOIN candidats c ON c.id = cv.candidat_id
                JOIN utilisateurs u ON u.id = c.utilisateur_id
                LEFT JOIN proximites p ON p.id = c.proximite_id
                LEFT JOIN experiences e ON e.id = c.experience_id
                LEFT JOIN candidat_diplomes cd ON cd.candidat_id = c.id
                LEFT JOIN types_diplomes td ON td.id = cd.type_diplome_id
                LEFT JOIN filieres f ON f.id = cd.filiere_id
                LEFT JOIN mention m ON m.id = cd.mention_id
                LEFT JOIN candidat_competences cc ON cc.candidat_id = c.id
                LEFT JOIN competences comp ON comp.id = cc.competence_id
                LEFT JOIN statuts_candidature sc ON sc.id = cv.statut_candidature_id
                WHERE cv.poste_id = 1
                GROUP BY c.id, cd.id
                ORDER BY cv.date_candidature DESC;


SELECT p.*, sp.libelle as validation_status FROM postes p
            JOIN status_postes as sp ON p.statut_poste_id = sp.id
            WHERE p.date_expiration IS NULL OR p.date_expiration > NOW();

SELECT p.*, po.titre as poste_titre, d.nom as departement_nom,
                       nu.libelle as urgence_libelle, td.libelle as diplome_libelle,
                       f.libelle as filiere_libelle
                FROM profils p
                LEFT JOIN postes po ON p.poste_id = po.id
                LEFT JOIN departements d ON po.departement_id = d.id
                LEFT JOIN niveau_urgences nu ON p.niveau_urgence_id = nu.id
                LEFT JOIN types_diplomes td ON p.type_diplome_id = td.id
                LEFT JOIN filieres f ON p.filiere_id = f.id
                WHERE p.niveau_urgence_id = 3
                ORDER BY p.date_limite ASC;

SELECT u.* 
            FROM utilisateurs AS u
            JOIN candidats AS c ON c.utilisateur_id = u.id
            JOIN candidatures AS c1 ON c.id = c1.candidat_id
            WHERE c1.id = 2 AND c1.poste_id = 2