<?php

namespace app\models;

use PDO;
use DateTime; 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;

class ScoringModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Met à jour les réponses correctes du candidat pour un test donné
     * Version optimisée sans sous-requête SQL
     */
    public function checkReponsesCandidat($test, $candidat)
    {
        // Récupérer tous les IDs des réponses du candidat pour ce test
        $stmt = $this->db->prepare("
            SELECT rqc.id
            FROM reponses_qcm_candidats AS rqc
            JOIN questions_qcm AS qq ON rqc.question_id = qq.id
            WHERE rqc.test_id = ? AND rqc.candidat_id = ?
        ");
        $stmt->execute([$test, $candidat]);
        $ids = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        if (!empty($ids)) {
            // Mettre à jour les réponses correctes
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $update = $this->db->prepare("
                UPDATE reponses_qcm_candidats
                SET est_correct = 1
                WHERE id IN ($placeholders)
            ");
            $update->execute($ids);
        }
    }

    /**
     * Calcule et enregistre le score du test QCM pour un candidat
     */
    public function setScoreTestQCM($test, $candidat)
    {
        $stmt = $this->db->prepare("
            SELECT SUM(qq.point) as total
            FROM reponses_qcm_candidats AS rqc
            JOIN questions_qcm AS qq ON rqc.question_id = qq.id
            WHERE rqc.est_correct = 1 AND rqc.test_id = ? AND rqc.candidat_id = ?
        ");
        $stmt->execute([$test, $candidat]);
        $score = $stmt->fetchColumn() ?: 0;

        $update = $this->db->prepare("
            UPDATE tests_qcm_passages
            SET score = ?
            WHERE candidat_id = ? AND test_id = ?
        ");
        $update->execute([$score, $candidat, $test]);
    }

    /**
     * Récupère le score d'un candidat pour un test donné
     */
    public function getScoreTestQCM($test, $candidat)
    {
        $stmt = $this->db->prepare("
            SELECT score
            FROM tests_qcm_passages
            WHERE test_id = ? AND candidat_id = ?
        ");
        $stmt->execute([$test, $candidat]);
        return $stmt->fetchColumn();
    }

    function getPosteByTest($testId)
    {
        $sql = "
            SELECT p.titre
            FROM postes p
            JOIN profils pr ON pr.poste_id = p.id
            JOIN tests_qcm t ON t.profil_id = pr.id
            WHERE t.id = :testId
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['testId' => $testId]);

        return $stmt->fetch(PDO::FETCH_ASSOC)['titre']; // retourne un tableau associatif (id, titre, etc.)
    }

    /**
     * Valide le test QCM et envoie un mail au candidat
     */
    public function validateTestQCM($testId)
    {
        error_log("low batt");
        // Récupérer tous les candidats qui ont passé ce test
        $stmtCandidats = $this->db->prepare("
            SELECT DISTINCT c.id AS candidature_id, u.email
            FROM tests_qcm_passages AS tqp
            JOIN candidatures AS c ON c.candidat_id = tqp.candidat_id
            JOIN candidats AS c1 ON c.candidat_id = c1.id
            JOIN utilisateurs AS u ON c1.utilisateur_id = u.id
            WHERE tqp.test_id = ?
        ");
        $stmtCandidats->execute([$testId]);
        $candidats = $stmtCandidats->fetchAll(PDO::FETCH_ASSOC);

        if (!$candidats) {
            throw new \Exception("Aucun candidat n'a passé ce test.");
        }

        // Tableau jours et mois en français
        $jours_fr = [
            'Monday' => 'lundi',
            'Tuesday' => 'mardi',
            'Wednesday' => 'mercredi',
            'Thursday' => 'jeudi',
            'Friday' => 'vendredi',
            'Saturday' => 'samedi',
            'Sunday' => 'dimanche'
        ];
        $mois_fr = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre'
        ];

        $planingModel = new PlanningModel($this->db);
        $poste = $this->getPosteByTest($testId);

        foreach ($candidats as $cand) {
            error_log($cand['candidature_id']);
            $candidatureId = $cand['candidature_id'];
            $email = $cand['email'];
            // Vérification du score minimum pour ce candidat
            $stmtScore = $this->db->prepare("
            SELECT COUNT(*) 
            FROM tests_qcm AS tq
            JOIN tests_qcm_passages AS tqp ON tq.id = tqp.test_id
            JOIN candidatures AS c ON c.candidat_id = tqp.candidat_id
            WHERE tq.score_min <= tqp.score
            AND tq.id = ?
            AND c.id = ?
        ");
            $stmtScore->execute([$testId, $candidatureId]);
            $scoreValide = $stmtScore->fetchColumn() > 0;

            // Récupération de la date d'entretien si le test est validé
            $entretienDate = null;
            if ($scoreValide) {
                $planingModel->planifierEntretien($candidatureId);
                $stmtEntretien = $this->db->prepare("
                SELECT date_entretien 
                FROM entretiens 
                WHERE candidature_id = ? 
                ORDER BY date_entretien ASC 
                LIMIT 1
            ");
                $stmtEntretien->execute([$candidatureId]);
                $dateStr = $stmtEntretien->fetchColumn();

                if ($dateStr) {
                    $date = new DateTime($dateStr);
                    $jourSemaine = $jours_fr[$date->format('l')];
                    $jour = $date->format('d');
                    $mois = $mois_fr[(int) $date->format('m')];
                    $annee = $date->format('Y');
                    $heure = $date->format('H');
                    $minute = $date->format('i');

                    $entretienDate = "le {$jourSemaine} {$jour} {$mois} {$annee} à {$heure}h{$minute}";
                }
            }

            // Création et configuration du mail
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'test190706test@gmail.com';
                $mail->Password = 'tiun wfyu wddt ztrf';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64';

                $mail->setFrom('team.rh.hiring@gmail.com', 'Équipe RH');
                $mail->addAddress($email);
                $mail->isHTML(true);

                // Contenu
                if ($scoreValide) {
                    $mail->Subject = "Résultat de votre test QCM au poste de {$poste}";
                    $mail->Body = "<p>Bonjour,</p><p>Félicitations !</p>
                               <p>Vous avez atteint le score requis pour passer à l'étape suivante du recrutement.</p>";
                    if ($entretienDate) {
                        $mail->Body .= "<p>Votre entretien est prévu pour <strong>{$entretienDate}</strong>.</p>";
                    }
                } else {
                    $mail->Subject = "Résultat de votre test QCM";
                    $mail->Body = "<p>Bonjour,</p>
                               <p>Nous regrettons de vous informer que vous n'avez pas atteint le score minimum requis.</p>
                               <p>Merci pour votre participation et restez attentif aux prochaines opportunités.</p>";
                }

                $mail->Body .= "<br><p>Cordialement,</p><p><strong>Équipe Ressources Humaines</strong><br>Entreprise XYZ</p>";

                // $mail->send(); // envoyer le mail

            } catch (Exception $e) {
                error_log("Erreur pour {$email} : {$mail->ErrorInfo}");
            }
        }

        return true;
    }

    function assignerEntretiens(PDO $pdo)
    {
        // Durée d'un entretien en minutes
        $dureeEntretien = 40;

        // Récupérer tous les candidats ayant passé le test et validé
        $stmt = $pdo->prepare("
        SELECT c.id AS candidat_id, t.id AS test_id
        FROM candidatures ca
        INNER JOIN tests_qcm t ON t.profil_id = ca.poste_id
        INNER JOIN tests_qcm_passages tcp ON tcp.candidat_id = ca.candidat_id AND tcp.test_id = t.id
        WHERE tcp.score >= t.score_min
        AND ca.statut_candidature_id = 1 -- exemple : statut validé
        AND NOT EXISTS (
            SELECT 1 FROM entretiens e WHERE e.candidature_id = ca.id
        )
    ");
        $stmt->execute();
        $candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($candidats))
            return;

        // Récupérer tous les évaluateurs
        $evalStmt = $pdo->query("SELECT id FROM evaluateurs");
        $evaluateurs = $evalStmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($evaluateurs))
            throw new Exception("Aucun évaluateur disponible.");

        $currentDate = new DateTime('tomorrow'); // date de départ
        $creneaux = ['08:00', '08:40', '09:20', '10:00', '10:40', '13:00', '13:40', '14:20', '15:00', '15:40', '16:20'];

        foreach ($candidats as $candidat) {
            $assigned = false;

            while (!$assigned) {
                $dayOfWeek = (int) $currentDate->format('N'); // 1=lundi ... 7=dimanche
                if ($dayOfWeek >= 6) { // samedi/dimanche
                    $currentDate->modify('+1 day');
                    continue;
                }

                foreach ($creneaux as $heure) {
                    $entretienDateTime = DateTime::createFromFormat('Y-m-d H:i', $currentDate->format('Y-m-d') . ' ' . $heure);

                    // Vérifier si un évaluateur est disponible
                    foreach ($evaluateurs as $eval) {
                        $stmtCheck = $pdo->prepare("
                        SELECT 1 FROM entretiens 
                        WHERE evaluateur_id = :eval_id 
                        AND date_entretien = :date_entretien
                    ");
                        $stmtCheck->execute([
                            ':eval_id' => $eval,
                            ':date_entretien' => $entretienDateTime->format('Y-m-d H:i:s')
                        ]);
                        if (!$stmtCheck->fetch()) {
                            // Insérer l'entretien
                            $insert = $pdo->prepare("
                            INSERT INTO entretiens (candidature_id, evaluateur_id, date_entretien, date_creation)
                            VALUES (:candidature_id, :evaluateur_id, :date_entretien, NOW())
                        ");
                            $insert->execute([
                                ':candidature_id' => $candidat['candidat_id'],
                                ':evaluateur_id' => $eval,
                                ':date_entretien' => $entretienDateTime->format('Y-m-d H:i:s')
                            ]);

                            $assigned = true;
                            break 2; // quitte les deux boucles
                        }
                    }
                }
                $currentDate->modify('+1 day'); // passe au jour suivant
            }
        }
    }

    public function getTestsByProfil($profil_id): array
    {
        $sql = "SELECT * FROM tests_qcm WHERE profil_id = :profil_id ORDER BY date_creation DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':profil_id' => $profil_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllTests(): array
    {
        $sql = "SELECT * FROM tests_qcm ORDER BY date_creation DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getCandidatsByTest(
        int $test_id,
        $qualifier = null,
        $diplomeMaxId = null,
        $minExperienceYears = null,
        ?array $competences = null
    ): array {
        // Base: passages + candidat + utilisateur + score_min
        $sql = "
            SELECT 
                tqp.id AS passage_id,
                tqp.score,
                tqp.date_passage,
                c.id AS candidat_id,
                c.date_naissance,
                c.adresse,
                c.proximite_id,
                c.experience_id,
                u.nom,
                u.prenom,
                u.email,
                u.telephone,
                u.photo,
                u.type_utilisateur_id,
                u.genre_id,
                tq.score_min,
                (SELECT 
                    COALESCE(SUM(
                        (COALESCE(cd.annee_fin, YEAR(CURDATE())) - cd.annee_debut)
                    ),0)
                 FROM candidat_diplomes cd2 JOIN candidat_diplomes cd ON 1=1
                 WHERE 1=1
                ) AS dummy
            FROM tests_qcm_passages AS tqp
            JOIN candidats AS c ON tqp.candidat_id = c.id
            JOIN tests_qcm AS tq ON tq.id = tqp.test_id
            JOIN utilisateurs AS u ON c.utilisateur_id = u.id
            WHERE tqp.test_id = :test_id
        ";

        // We'll rebuild more properly below without the dummy subquery.
        $sql = "
            SELECT 
                tqp.id AS passage_id,
                tqp.score,
                tqp.date_passage,
                c.id AS candidat_id,
                c.date_naissance,
                c.adresse,
                c.proximite_id,
                c.experience_id,
                u.nom,
                u.prenom,
                u.email,
                u.telephone,
                u.photo,
                u.type_utilisateur_id,
                u.genre_id,
                tq.score_min,
                COALESCE((
                    SELECT SUM( COALESCE(e.annee_fin, YEAR(CURDATE())) - e.annee_debut )
                    FROM experiences e
                    WHERE e.id = c.experience_id
                ), 0) AS total_experience_years
            FROM tests_qcm_passages AS tqp
            JOIN candidats AS c ON tqp.candidat_id = c.id
            JOIN tests_qcm AS tq ON tq.id = tqp.test_id
            JOIN utilisateurs AS u ON c.utilisateur_id = u.id
            WHERE tqp.test_id = :test_id
        ";

        $params = [':test_id' => $test_id];
        $whereExtra = "";

        // Qualifié / non qualifié
        if ($qualifier === true) {
            $whereExtra .= " AND tqp.score >= tq.score_min";
        } elseif ($qualifier === false) {
            $whereExtra .= " AND tqp.score < tq.score_min";
        }


        // Diplome: we want candidats who have a candidat_diplomes.type_diplome_id <= $diplomeMaxId
        if (!is_null($diplomeMaxId)) {
            // join exists
            $whereExtra .= " AND EXISTS (
                SELECT 1 FROM candidat_diplomes cd 
                WHERE cd.candidat_id = c.id AND cd.type_diplome_id >= :diplomeMaxId
            )";
            $params[':diplomeMaxId'] = (int) $diplomeMaxId;
        }

        // Min experience years: calculate sum of experiences for candidat
        if (!is_null($minExperienceYears)) {
            $whereExtra .= " AND (
                SELECT COALESCE(SUM(COALESCE(exp.annee_fin, YEAR(CURDATE())) - exp.annee_debut),0)
                FROM experiences exp
                WHERE exp.id = c.experience_id
            ) >= :minExp";
            $params[':minExp'] = (int) $minExperienceYears;
        }

        // Multi-compétences: require candidate have ALL selected competence ids
        if (!empty($competences) && is_array($competences)) {
            $placeholders = [];
            foreach ($competences as $i => $compId) {
                $ph = ':comp' . $i;
                $placeholders[] = $ph;
                $params[$ph] = (int) $compId;
            }
            $countNeeded = count($competences);
            $whereExtra .= " AND (
                SELECT COUNT(DISTINCT cc.competence_id)
                FROM candidat_competences cc
                WHERE cc.candidat_id = c.id AND cc.competence_id IN (" . implode(',', $placeholders) . ")
            ) = " . $countNeeded;
        }

        $sql .= $whereExtra . " ORDER BY tqp.score DESC, tqp.date_passage DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $results;
    }

    public function getNoteEntretien($candidature)
    {
        $stmt = $this->db->prepare("SELECT note FROM entretiens WHERE candidature_id = ?");
        $stmt->execute([$candidature]);
        return $stmt->fetchColumn(); // fetchColumn() sur le PDOStatement
    }


    public function setNoteEntretien($points, $candidature, $evaluateur, $tag, $commentaire)
    {
        $sum = 0;
        for ($i = 0; $i < count($points); $i++) {
            $sum += $points[$i];
        }
        $update = $this->db->prepare("UPDATE entretiens SET note = ?, commentaire = ?, evaluateur_id = ?  WHERE candidature_id = ?");
        $update->execute([$sum, $commentaire, $evaluateur, $candidature]);
        $insert = $this->db->prepare("INSERT INTO candidat_tags (candidature_id, tag_id) VALUES (?, ?)");
        $insert->execute([$candidature, $tag]);
    }

    public function getNoteGeneral($candidature)
    {
        // On récupère l'id du candidat et le test QCM associé
        $sql = "
                SELECT c.candidat_id AS candidat, tq.id AS test
                FROM candidatures AS c
                JOIN profils AS p ON c.poste_id = p.poste_id
                JOIN tests_qcm AS tq ON tq.profil_id = p.id
                WHERE c.id = ?  -- Condition sur la candidature ici
            ";

        $select = $this->db->prepare($sql);
        $select->execute([$candidature]);
        $result = $select->fetch(PDO::FETCH_ASSOC); // fetch assoc correct

        if (!$result) {
            error_log("Aucun test trouvé pour la candidature ID: $candidature");
            return [0, 0, 0];
        }

        // Récupère le score du test QCM
        $score = $this->getScoreTestQCM($result['test'], $result['candidat']);

        // Récupère la note de l'entretien
        $note = $this->getNoteEntretien($candidature);

        $noteGeneral = $score * 0.4 + $note * 0.6;

        // Debug terminal
        return [$noteGeneral, $score, $note];
    }


    public function getFinalProfilsFiltered($profil, $filters = [])
    {
        $sql = "SELECT c.id AS candidature, 
                   p.note_min AS note_min, 
                   c.poste_id AS poste 
            FROM candidatures AS c 
            JOIN profils AS p ON c.poste_id = p.poste_id
            AND p.id = ?";
        $select = $this->db->prepare($sql);
        $select->execute([$profil]);
        $result = $select->fetchAll(\PDO::FETCH_ASSOC);


        $candidatures = [];
        foreach ($result as $r) {
            $info = $this->getInfoByCandidature($r['candidature'], $r['poste']);
            if ($this->getNoteGeneral($r['candidature'])[0] >= $r['note_min']) {

                // Filtres appliqués
                if (!empty($filters['nom']) && stripos($info['nom'], $filters['nom']) === false) {
                    continue;
                }
                if (!empty($filters['email']) && stripos($info['email'], $filters['email']) === false) {
                    continue;
                }
                if (!empty($filters['note_min']) && $info['note_general'] < $filters['note_min']) {
                    continue;
                }

                $candidatures[] = $info;
            }
        }
        return $candidatures;
    }


    public function getInfoByCandidature($candidature, $poste)
    {
        $sql = "SELECT u.* , c.id AS candidat_id
            FROM utilisateurs AS u
            JOIN candidats AS c ON c.utilisateur_id = u.id
            JOIN candidatures AS c1 ON c.id = c1.candidat_id
            WHERE c1.id = ? AND c1.poste_id = ?";


        $select = $this->db->prepare($sql);
        $select->execute([$candidature, $poste]);
        $result = $select->fetch(\PDO::FETCH_ASSOC);

        if (!$result) {
            return []; // aucune donnée trouvée
        }

        $note = $this->getNoteGeneral($candidature);
        $result['note_general'] = $note[0];
        $result['score_test'] = $note[1];
        $result['note_entretien'] = $note[2];

        return $result;
    }

    public function getEntretien()
    {
        $sql = "SELECT DISTINCT id, date_entretien FROM entretiens";
        $select = $this->db->prepare($sql);
        $select->execute();
        return $select->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEntretienByDate($date)
    {
        $sql = "SELECT 
                    p.id,
                    p.titre, 
                    d.nom, 
                    TIME_FORMAT(MIN(e.date_entretien), '%H:%i') AS heure_entretien
                FROM entretiens AS e
                JOIN candidatures AS c ON e.candidature_id = c.id
                JOIN postes AS p ON c.poste_id = p.id
                JOIN departements AS d ON p.departement_id = d.id
                WHERE DATE(e.date_entretien) = ?
                GROUP BY p.titre, d.nom;
               ";
        $select = $this->db->prepare($sql);
        $select->execute([$date]);
        return $select->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getEntretiensByPoste($poste)
    {
        $sql = "SELECT 
                    e.id,
                    TIME_FORMAT(MIN(e.date_entretien), '%H:%i') AS heure_entretien,
                    u.nom AS nom_candidat,
                    u.prenom AS prenom_candidat,
                    u.photo AS photo_candidat,
                    eu.nom AS nom_evaluateur,
                    eu.prenom AS prenom_evaluateur,
                    c.id AS candidatureID
                FROM entretiens AS e
                JOIN candidatures AS c ON e.candidature_id = c.id
                JOIN candidats AS ca ON c.candidat_id = ca.id
                JOIN utilisateurs AS u ON ca.utilisateur_id = u.id
                JOIN evaluateurs AS ev ON e.evaluateur_id = ev.id
                JOIN employes AS emp ON ev.employe_id = emp.id
                JOIN utilisateurs AS eu ON emp.utilisateur_id = eu.id
                WHERE c.poste_id = ?
                ORDER BY e.date_entretien ASC;
               ";
        $select = $this->db->prepare($sql);
        $select->execute([$poste]);
        return $select->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllCompetences(): array
    {
        $stmt = $this->db->query("SELECT id, libelle FROM competences ORDER BY libelle");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllDiplomes(): array
    {
        $stmt = $this->db->query("SELECT id, libelle FROM types_diplomes ORDER BY id");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProfil($candidat_id): array
    {
        // Base profil + utilisateur
        $stmt = $this->db->prepare("
            SELECT c.*, u.*
            FROM candidats c
            JOIN utilisateurs u ON u.id = c.utilisateur_id
            WHERE c.id = :id
        ");
        $stmt->execute([':id' => $candidat_id]);
        $profil = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];

        // Diplômes
        $stmt = $this->db->prepare("
            SELECT cd.*, td.libelle AS type_diplome, f.libelle AS filiere, m.libelle AS mention
            FROM candidat_diplomes cd
            LEFT JOIN types_diplomes td ON td.id = cd.type_diplome_id
            LEFT JOIN filieres f ON f.id = cd.filiere_id
            LEFT JOIN mention m ON m.id = cd.mention_id
            WHERE cd.candidat_id = :id
            ORDER BY cd.annee_fin DESC
        ");
        $stmt->execute([':id' => $candidat_id]);
        $profil['diplomes'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Compétences
        $stmt = $this->db->prepare("
            SELECT comp.id, comp.libelle
            FROM candidat_competences cc
            JOIN competences comp ON comp.id = cc.competence_id
            WHERE cc.candidat_id = :id
            ORDER BY comp.libelle
        ");
        $stmt->execute([':id' => $candidat_id]);
        $profil['competences'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("
            SELECT e.*
            FROM experiences e
            WHERE e.id = :exp_id
        ");
        $stmt->execute([':exp_id' => $profil['experience_id'] ?? null]);
        $profil['experience'] = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(COALESCE(e.annee_fin, YEAR(CURDATE())) - e.annee_debut),0) AS total_years
            FROM experiences e
            WHERE e.id = :exp_id
        ");
        $stmt->execute([':exp_id' => $profil['experience_id'] ?? null]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $profil['total_experience_years'] = (int) ($row['total_years'] ?? 0);

        return $profil;
    }

    public function getAllCandidaturesWithInfo()
    {
        $sql = "SELECT c.id, u.nom, u.prenom, p.titre AS poste
            FROM candidatures c
            JOIN candidats ca ON c.candidat_id = ca.id
            JOIN utilisateurs u ON ca.utilisateur_id = u.id
            JOIN postes p ON c.poste_id = p.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function getAllTags(): array
    {
        $stmt = $this->db->query("SELECT * FROM tags ORDER BY libelle");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllProfils(): array
    {
        $stmt = $this->db->query("SELECT p.id, p1.titre FROM profils p JOIN postes p1 ON p.poste_id = p1.id ORDER BY p1.titre");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
