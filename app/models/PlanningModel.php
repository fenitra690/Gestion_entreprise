<?php

namespace app\models;

use DateTime;

class PlanningModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getPlanningTests($date = null, $poste_id = null): array
    {
        $query = "
        SELECT 
            tq.id AS test_id,
            tq.titre AS test_titre,
            tq.description,
            tq.score_min,
            tqp.date_passage,
            c.id AS candidat_id,
            u.nom,
            u.prenom,
            u.email,
            p.nom AS poste_nom
        FROM tests_qcm_passages AS tqp
        JOIN tests_qcm AS tq ON tq.id = tqp.test_id
        JOIN candidats AS c ON c.id = tqp.candidat_id
        JOIN utilisateurs AS u ON u.id = c.utilisateur_id
        LEFT JOIN postes AS p ON tq.poste_id = p.id
        WHERE 1=1
    ";

        $params = [];

        if ($date !== null) {
            $query .= " AND DATE(tqp.date_passage) = :date";
            $params[':date'] = $date;
        }

        if ($poste_id !== null) {
            $query .= " AND tq.poste_id = :poste_id";
            $params[':poste_id'] = $poste_id;
        }

        $query .= " ORDER BY tqp.date_passage ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Regrouper par test et par date
        $planning = [];
        foreach ($rows as $row) {
            $testId = $row['test_id'];
            $datePassage = $row['date_passage'];

            if (!isset($planning[$testId])) {
                $planning[$testId] = [
                    'test_id'     => $testId,
                    'test_titre'  => $row['test_titre'],
                    'description' => $row['description'],
                    'score_min'   => $row['score_min'],
                    'poste_nom'   => $row['poste_nom'],
                    'sessions'    => []
                ];
            }

            if (!isset($planning[$testId]['sessions'][$datePassage])) {
                $planning[$testId]['sessions'][$datePassage] = [
                    'date_passage' => $datePassage,
                    'candidats'    => []
                ];
            }

            $planning[$testId]['sessions'][$datePassage]['candidats'][] = [
                'candidat_id' => $row['candidat_id'],
                'nom'         => $row['nom'],
                'prenom'      => $row['prenom'],
                'email'       => $row['email']
            ];
        }

        return $planning;
    }

    public function planifierEntretien($candidatId, $start = null)
{
    // Si aucune date fournie → now + 1 jour à 08h00
    if ($start === null) {
        $start = new DateTime("+1 day");
        $start->setTime(8, 0, 0);
    } else {
        $start = new DateTime($start);
    }

    // Récupérer les évaluateurs une seule fois
    $stmtEvals = $this->db->query("SELECT id FROM evaluateurs");
    $evaluateurs = $stmtEvals->fetchAll(\PDO::FETCH_ASSOC);

    $creneau = $start;

    while (true) {
        // Vérifier si c'est un jour ouvré (Lundi=1 → Vendredi=5)
        $jourSemaine = (int)$creneau->format("N");
        if ($jourSemaine > 5) {
            // Passer au lundi suivant à 08h00
            $creneau->modify("next monday")->setTime(8, 0, 0);
            continue;
        }

        // Vérifier si c'est dans les heures de bureau (8h-11h ou 14h-17h)
        $heure = (int)$creneau->format("H");
        if (($heure < 8) || ($heure >= 12 && $heure < 14) || ($heure >= 17)) {
            if ($heure >= 17) {
                // Passer au lendemain 08h00
                $creneau->modify("+1 day")->setTime(8, 0, 0);
            } elseif ($heure >= 12 && $heure < 14) {
                // Passer directement à 14h00
                $creneau->setTime(14, 0, 0);
            } else {
                // Avant 08h → fixer à 08h
                $creneau->setTime(8, 0, 0);
            }
            continue;
        }

        // Définir les bornes de créneau
        $debut = $creneau->format("Y-m-d H:i:s");
        $fin   = $creneau->modify("+40 minutes")->format("Y-m-d H:i:s");

        // Revenir en arrière de 40min pour ne pas casser la boucle
        $creneau->modify("-40 minutes");

        foreach ($evaluateurs as $evalId) {
            // Vérifier la disponibilité de l’évaluateur
            $stmt = $this->db->prepare("
                SELECT COUNT(*) 
                FROM entretiens
                WHERE evaluateur_id = :evalId
                AND date_entretien < :fin
                AND DATE_ADD(date_entretien, INTERVAL 40 MINUTE) > :debut
            ");
            $stmt->execute([
                ":evalId" => $evalId['id'],
                ":fin"   => $fin,
                ":debut" => $debut
            ]);
            $count = $stmt->fetchColumn();

            if ($count == 0) {
                // Évaluateur dispo → insertion
                $stmtInsert = $this->db->prepare("
                    INSERT INTO entretiens (candidature_id, evaluateur_id, date_entretien)
                    VALUES (?, ?, ?)
                ");
                $stmtInsert->execute([$candidatId, $evalId['id'], $debut]);

                return true;
            }
        }

        // Aucun dispo → passer au créneau suivant
        $creneau->modify("+40 minutes");
    }
}


    public function getPlanningEntretiens(): array
    {
        $sql = "
        SELECT 
            e.id AS entretien_id,
            e.date_entretien,
            c.id AS candidat_id,
            u.nom AS candidat_nom,
            u.prenom AS candidat_prenom,
            ev.id AS evaluateur_id,
            ue.nom AS evaluateur_nom,
            ue.prenom AS evaluateur_prenom
        FROM entretiens e
        JOIN candidats c ON e.candidat_id = c.id
        JOIN utilisateurs u ON c.utilisateur_id = u.id
        JOIN evaluateurs ev ON e.evaluateur_id = ev.id
        JOIN employes emp ON ev.employe_id = emp.id
        JOIN utilisateurs ue ON emp.utilisateur_id = ue.id
        WHERE e.note IS NULL AND e.commentaire IS NULL
        ORDER BY e.date_entretien ASC
    ";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $planning = [];
        foreach ($rows as $row) {
            $evalId = $row['evaluateur_id'];
            if (!isset($planning[$evalId])) {
                $planning[$evalId] = [
                    'evaluateur' => $row['evaluateur_nom'] . ' ' . $row['evaluateur_prenom'],
                    'sessions'   => []
                ];
            }

            $planning[$evalId]['sessions'][] = [
                'entretien_id' => $row['entretien_id'],
                'date'         => $row['date_entretien'],
                'candidat'     => $row['candidat_nom'] . ' ' . $row['candidat_prenom']
            ];
        }

        return $planning;
    }

    
}
