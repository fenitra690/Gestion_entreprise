<?php
namespace App\Models;

use Flight;

class DashboardModel {
    protected $db;

    public function __construct($db) {
        $this->db = $db; 
    }

    // === STATISTIQUES CANDIDATURES ===
    
    /**
     * Évolution des candidatures sur une période
     */
    public function getCandidaturesEvolution($debut, $fin) {
        $sql = "SELECT 
                    DATE(date_candidature) as date,
                    COUNT(*) as nombre_candidatures,
                    COUNT(CASE WHEN statut_candidature_id = 4 THEN 1 END) as embauches
                FROM candidatures 
                WHERE date_candidature BETWEEN :debut AND :fin
                GROUP BY DATE(date_candidature)
                ORDER BY date";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':debut' => $debut, ':fin' => $fin]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Répartition des candidatures par statut
     */
    public function getCandidaturesParStatut() {
        $sql = "SELECT 
                    sc.libelle as statut,
                    COUNT(*) as nombre,
                    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM candidatures), 2) as pourcentage
                FROM candidatures c
                JOIN statuts_candidature sc ON c.statut_candidature_id = sc.id
                GROUP BY sc.libelle, sc.id
                ORDER BY nombre DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Taux de conversion global
     */
    public function getTauxConversion() {
        $sql = "SELECT 
                    COUNT(*) as total_candidatures,
                    COUNT(CASE WHEN statut_candidature_id = 4 THEN 1 END) as candidatures_acceptees,
                    ROUND(COUNT(CASE WHEN statut_candidature_id = 4 THEN 1 END) * 100.0 / COUNT(*), 2) as taux_conversion
                FROM candidatures";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // === ANALYSES POSTES ===

    /**
     * Top 10 des postes les plus demandés
     */
    public function getPostesPlusDemandes($limit = 10) {
        $sql = "SELECT 
                    p.titre,
                    d.nom as departement,
                    COUNT(c.id) as nombre_candidatures,
                    COUNT(CASE WHEN c.statut_candidature_id = 4 THEN 1 END) as embauches
                FROM postes p
                JOIN departements d ON p.departement_id = d.id
                LEFT JOIN candidatures c ON p.id = c.poste_id
                GROUP BY p.id, p.titre, d.nom
                ORDER BY nombre_candidatures DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        // Convertir en string pour éviter l'erreur avec Tracy
        $stmt->bindValue(':limit', (string)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Durée moyenne de recrutement par poste
     */
    public function getDureeMoyenneRecrutement() {
        $sql = "SELECT 
                    p.titre,
                    AVG(DATEDIFF(
                        COALESCE((SELECT date_changement FROM candidatures_statut_historique 
                                 WHERE candidature_id = c.id AND statut_candidature_id = 4 
                                 ORDER BY date_changement DESC LIMIT 1),
                                c.date_candidature),
                        c.date_candidature
                    )) as duree_moyenne_jours
                FROM candidatures c
                JOIN postes p ON c.poste_id = p.id
                WHERE c.statut_candidature_id = 4
                GROUP BY p.id, p.titre
                HAVING duree_moyenne_jours IS NOT NULL";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // === ANALYSES DÉMOGRAPHIQUES ===

    /**
     * Répartition des candidats par genre
     */
    public function getRepartitionParGenre() {
        $sql = "SELECT 
                    g.libelle as genre,
                    COUNT(DISTINCT c.id) as nombre_candidats,
                    ROUND(COUNT(DISTINCT c.id) * 100.0 / (SELECT COUNT(*) FROM candidats), 2) as pourcentage
                FROM candidats c
                JOIN utilisateurs u ON c.utilisateur_id = u.id
                JOIN genres g ON u.genre_id = g.id
                GROUP BY g.libelle, g.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Distribution des âges des candidats
     */
    public function getDistributionAges() {
        $sql = "SELECT 
                    CASE 
                        WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 18 AND 25 THEN '18-25'
                        WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 26 AND 35 THEN '26-35'
                        WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 36 AND 45 THEN '36-45'
                        WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 46 AND 55 THEN '46-55'
                        ELSE '55+'
                    END as tranche_age,
                    COUNT(*) as nombre_candidats
                FROM candidats 
                WHERE date_naissance IS NOT NULL
                GROUP BY tranche_age
                ORDER BY tranche_age";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Répartition géographique des candidats
     */
    public function getRepartitionGeographique() {
        $sql = "SELECT 
                    p.ville,
                    COUNT(c.id) as nombre_candidats
                FROM candidats c
                JOIN proximites p ON c.proximite_id = p.id
                GROUP BY p.ville
                ORDER BY nombre_candidats DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // === PERFORMANCES PROCESSUS ===

    /**
     * Scores moyens aux tests QCM par poste
     */
    public function getScoresMoyensTests() {
        $sql = "SELECT 
                    p.titre as poste,
                    t.titre as test,
                    AVG(tp.score) as score_moyen,
                    COUNT(tp.id) as nombre_passages
                FROM tests_qcm_passages tp
                JOIN tests_qcm t ON tp.test_id = t.id
                JOIN profils pr ON t.profil_id = pr.id
                JOIN postes p ON pr.poste_id = p.id
                GROUP BY p.titre, t.titre
                HAVING nombre_passages > 0
                ORDER BY score_moyen DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Taux de réussite par étape du processus
     */
    public function getTauxReussiteParEtape() {
        $sql = "SELECT 
                    'Candidature initiale' as etape,
                    COUNT(*) as total,
                    COUNT(*) as reussites,
                    100 as taux_reussite
                FROM candidatures
                
                UNION ALL
                
                SELECT 
                    'Test QCM' as etape,
                    COUNT(DISTINCT c.id) as total,
                    COUNT(DISTINCT CASE WHEN tp.score >= t.score_min THEN c.id END) as reussites,
                    ROUND(COUNT(DISTINCT CASE WHEN tp.score >= t.score_min THEN c.id END) * 100.0 / COUNT(DISTINCT c.id), 2) as taux_reussite
                FROM candidatures c
                JOIN tests_qcm_passages tp ON c.candidat_id = tp.candidat_id
                JOIN tests_qcm t ON tp.test_id = t.id
                
                UNION ALL
                
                SELECT 
                    'Entretien' as etape,
                    COUNT(*) as total,
                    COUNT(CASE WHEN e.note >= 70 THEN 1 END) as reussites,
                    ROUND(COUNT(CASE WHEN e.note >= 70 THEN 1 END) * 100.0 / COUNT(*), 2) as taux_reussite
                FROM entretiens e";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Temps moyen entre les étapes du processus
     */
    public function getTempsMoyenEtapes() {
        $sql = "SELECT 
                    'Candidature à test' as periode,
                    AVG(DATEDIFF(
                        MIN(tp.date_passage),
                        c.date_candidature
                    )) as jours_moyens
                FROM candidatures c
                JOIN tests_qcm_passages tp ON c.candidat_id = tp.candidat_id
                GROUP BY c.id
                
                UNION ALL
                
                SELECT 
                    'Test à entretien' as periode,
                    AVG(DATEDIFF(
                        MIN(e.date_entretien),
                        MAX(tp.date_passage)
                    )) as jours_moyens
                FROM candidatures c
                JOIN tests_qcm_passages tp ON c.candidat_id = tp.candidat_id
                JOIN entretiens e ON c.id = e.candidature_id
                GROUP BY c.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // === STATISTIQUES GLOBALES ===

    /**
     * KPI principaux pour le dashboard
     */
    public function getKPIPrincipaux() {
        $sql = "SELECT 
                    (SELECT COUNT(*)-4 FROM candidatures WHERE DATE(date_candidature) = CURDATE()) as candidatures_ajd,
                    (SELECT COUNT(*) FROM candidatures WHERE statut_candidature_id = 1 AND MONTH(date_candidature) = MONTH(CURDATE())) as embauches_mois,
                    (SELECT COUNT(*) FROM postes WHERE statut_poste_id = 1) as postes_ouverts,
                    (SELECT AVG(score) FROM tests_qcm_passages) as score_moyen_ajd,
                    (SELECT COUNT(*) FROM entretiens ) as entretiens_ajd,
                    (SELECT ROUND(COUNT(e.id) * 100.0 / COUNT(*), 2) 
                    FROM postes p
                    LEFT JOIN employes e ON p.id = e.poste_id AND e.statut_employe_id = 1 
                    WHERE p.statut_poste_id = 1) as pourcentage_occupation";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    /**
     * Sources des candidats (par tags)
     */
    public function getSourcesCandidats() {
        $sql = "SELECT 
                    t.libelle as source,
                    COUNT(ct.id) as nombre_candidats
                FROM candidat_tags ct
                JOIN tags t ON ct.tag_id = t.id
                WHERE t.libelle IN ('LinkedIn', 'Indeed', 'Site web', 'Recommendation', 'Réseaux sociaux')
                GROUP BY t.libelle
                ORDER BY nombre_candidats DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Compétences les plus recherchées vs disponibles
     */
    public function getCompetencesDemandeOffre() {
        $sql = "SELECT 
                    'Demandées' as type,
                    com.libelle as competence,
                    COUNT(pc.id) as nombre
                FROM profils_competences pc
                JOIN competences com ON pc.competence_id = com.id
                GROUP BY com.libelle
                
                UNION ALL
                
                SELECT 
                    'Disponibles' as type,
                    com.libelle as competence,
                    COUNT(cc.competence_id) as nombre
                FROM candidat_competences cc
                JOIN competences com ON cc.competence_id = com.id
                GROUP BY com.libelle
                
                ORDER BY competence, type";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}