<?php

namespace app\controllers;

use Flight;
use PDO;

class ContratPdfController {
    protected $db;

    public function __construct() {
        $config = require __DIR__ . '/../config/config.php';
        $this->db = new PDO(
            'mysql:host=' . $config['database']['host'] . ';dbname=' . $config['database']['dbname'],
            $config['database']['user'],
            $config['database']['password']
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Afficher le PDF du contrat d'essai dans le navigateur
     */
    public function afficher($employeId) {
        try {
            // Récupérer les informations de l'employé et son contrat
            $stmt = $this->db->prepare("
                SELECT e.*, u.nom, u.prenom, u.email, u.telephone, u.genre_id,
                       p.titre as poste_titre, p.description as poste_description,
                       d.nom as departement_nom,
                       c.date_debut, c.date_fin, c.salaire,
                       g.libelle as genre_libelle
                FROM employes e
                JOIN utilisateurs u ON e.utilisateur_id = u.id
                JOIN postes p ON e.poste_id = p.id
                LEFT JOIN departements d ON p.departement_id = d.id
                LEFT JOIN candidats cand ON cand.utilisateur_id = u.id
                LEFT JOIN contrats_essai c ON c.candidat_id = cand.id
                LEFT JOIN genres g ON u.genre_id = g.id
                WHERE e.id = ?
            ");
            $stmt->execute([$employeId]);
            $employe = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$employe) {
                Flight::render('error', ['message' => 'Employé non trouvé']);
                return;
            }

            // Générer le PDF et le retourner en base64 pour affichage iframe
            $pdfBase64 = $this->afficherContratPDFIframe($employe);

            // Retourner le HTML pour l'iframe
            header('Content-Type: text/html');
            echo '<!DOCTYPE html>
<html>
<head>
    <title>Contrat d\'essai</title>
    <style>
        body { margin: 0; padding: 0; }
        embed {
            width: 100%;
            height: 100vh;
            border: none;
        }
    </style>
</head>
<body>
    <embed src="data:application/pdf;base64,' . $pdfBase64 . '" type="application/pdf">
</body>
</html>';
            exit;

        } catch (\Exception $e) {
            Flight::render('error', [
                'message' => 'Erreur lors de l\'affichage du PDF: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Générer le PDF du contrat d'essai
     */
    public function generer($employeId) {
        try {
            // Récupérer les informations de l'employé et son contrat
            $stmt = $this->db->prepare("
                SELECT e.*, u.nom, u.prenom, u.email, u.telephone, u.genre_id,
                       p.titre as poste_titre, p.description as poste_description,
                       d.nom as departement_nom,
                       c.date_debut, c.date_fin, c.salaire,
                       g.libelle as genre_libelle
                FROM employes e
                JOIN utilisateurs u ON e.utilisateur_id = u.id
                JOIN postes p ON e.poste_id = p.id
                LEFT JOIN departements d ON p.departement_id = d.id
                LEFT JOIN candidats cand ON cand.utilisateur_id = u.id
                LEFT JOIN contrats_essai c ON c.candidat_id = cand.id
                LEFT JOIN genres g ON u.genre_id = g.id
                WHERE e.id = ?
            ");
            $stmt->execute([$employeId]);
            $employe = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$employe) {
                Flight::render('error', ['message' => 'Employé non trouvé']);
                return;
            }

            // Générer le PDF
            $this->genererContratPDF($employe);

        } catch (\Exception $e) {
            Flight::render('error', [
                'message' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Générer le PDF du contrat d'essai avec FPDF
     */
    private function genererContratPDF($employe) {
        require_once __DIR__ . '/../../fpdf/fpdf.php';

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // Titre
        $pdf->Cell(0, 10, 'CONTRAT DE TRAVAIL', 0, 1, 'C');
        $pdf->Cell(0, 10, 'CONTRAT D\'AVENIR', 0, 1, 'C');
        $pdf->Ln(10);

        // Parties
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'PARTIES', 0, 1);
        $pdf->SetFont('Arial', '', 10);

        $pdf->MultiCell(0, 6, "- La ville de Paris, representee par son maire, M. Dupont, ci-apres denomme(e) l'employeur,");
        $pdf->MultiCell(0, 6, "d'une part,");
        $pdf->MultiCell(0, 6, "- (" . ($employe['genre_libelle'] == 'Homme' ? 'M' : 'Mme') . ") " . $employe['prenom'] . ' ' . $employe['nom'] . ", ci-apres denomme(e) le co-contractant,");
        $pdf->MultiCell(0, 6, "d'autre part,");
        $pdf->Ln(5);

        // Article 1
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 1 : NATURE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, 'Le contrat d\'avenir est un contrat de travail de droit prive a duree determinee conclu en application de l\'article L1242-3 du Code du travail.');
        $pdf->Ln(5);

        // Article 2
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 2 : DATES ET DUREE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $dateDebut = date('d/m/Y', strtotime($employe['date_debut'] ?? $employe['date_embauche']));
        $dateFin = date('d/m/Y', strtotime($employe['date_fin'] ?? '+3 months'));
        $pdf->MultiCell(0, 6, "Le co-contractant est recute pour une duree determinee de 3 mois renouvelable expressement, du $dateDebut au $dateFin.");
        $pdf->Ln(5);

        // Article 3
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 3 : PERIODE D\'ESSAI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est soumis a une periode d'essai d'un (1) mois, a compter du $dateDebut.");
        $pdf->Ln(5);

        // Article 4
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 4 : NATURE DE L\'EMPLOI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant est recute en qualite de " . $employe['poste_titre'] . " et est charge des missions suivantes :");
        $pdf->MultiCell(0, 6, "- " . $employe['poste_description']);
        $pdf->MultiCell(0, 6, "Il est place sous la responsabilite du Directeur des Ressources Humaines.");
        $pdf->Ln(5);

        // Article 5
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 5 : REMUNERATION', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $salaire = $employe['salaire'] ?? 25000;
        $pdf->MultiCell(0, 6, "Le co-contractant percoit une remuneration brute mensuelle de " . number_format($salaire, 0, ',', ' ') . " euros.");
        $pdf->Ln(5);

        // Article 6
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 6 : DUREE HEBDOMADAIRE DE SERVICE', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est un contrat de travail a temps plein. Le co-contractant effectuera 35 heures par semaine.");
        $pdf->Ln(5);

        // Article 7
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 7 : LIEU DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant travaille dans les locaux de l'employeur actuellement situes a Paris.");
        $pdf->Ln(10);

        // Signatures
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'SIGNATURES', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(95, 20, 'Signature du co-contractant', 'T', 0, 'L');
        $pdf->Cell(95, 20, 'Signature du maire', 'T', 1, 'R');

        // Générer et envoyer le PDF
        $filename = 'contrat_essai_' . $employe['nom'] . '_' . $employe['prenom'] . '.pdf';
        $pdf->Output('D', $filename);
    }

    /**
     * Générer le PDF du contrat d'essai et l'afficher dans le navigateur
     */
    private function afficherContratPDF($employe) {
        require_once __DIR__ . '/../../fpdf/fpdf.php';

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // Titre
        $pdf->Cell(0, 10, 'CONTRAT DE TRAVAIL', 0, 1, 'C');
        $pdf->Cell(0, 10, 'CONTRAT D\'AVENIR', 0, 1, 'C');
        $pdf->Ln(10);

        // Parties
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'PARTIES', 0, 1);
        $pdf->SetFont('Arial', '', 10);

        $pdf->MultiCell(0, 6, "- La ville de Paris, representee par son maire, M. Dupont, ci-apres denomme(e) l'employeur,");
        $pdf->MultiCell(0, 6, "d'une part,");
        $pdf->MultiCell(0, 6, "- (" . ($employe['genre_libelle'] == 'Homme' ? 'M' : 'Mme') . ") " . $employe['prenom'] . ' ' . $employe['nom'] . ", ci-apres denomme(e) le co-contractant,");
        $pdf->MultiCell(0, 6, "d'autre part,");
        $pdf->Ln(5);

        // Article 1
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 1 : NATURE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, 'Le contrat d\'avenir est un contrat de travail de droit prive a duree determinee conclu en application de l\'article L1242-3 du Code du travail.');
        $pdf->Ln(5);

        // Article 2
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 2 : DATES ET DUREE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $dateDebut = date('d/m/Y', strtotime($employe['date_debut'] ?? $employe['date_embauche']));
        $dateFin = date('d/m/Y', strtotime($employe['date_fin'] ?? '+3 months'));
        $pdf->MultiCell(0, 6, "Le co-contractant est recute pour une duree determinee de 3 mois renouvelable expressement, du $dateDebut au $dateFin.");
        $pdf->Ln(5);

        // Article 3
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 3 : PERIODE D\'ESSAI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est soumis a une periode d'essai d'un (1) mois, a compter du $dateDebut.");
        $pdf->Ln(5);

        // Article 4
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 4 : NATURE DE L\'EMPLOI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant est recute en qualite de " . $employe['poste_titre'] . " et est charge des missions suivantes :");
        $pdf->MultiCell(0, 6, "- " . $employe['poste_description']);
        $pdf->MultiCell(0, 6, "Il est place sous la responsabilite du Directeur des Ressources Humaines.");
        $pdf->Ln(5);

        // Article 5
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 5 : REMUNERATION', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $salaire = $employe['salaire'] ?? 25000;
        $pdf->MultiCell(0, 6, "Le co-contractant percoit une remuneration brute mensuelle de " . number_format($salaire, 0, ',', ' ') . " euros.");
        $pdf->Ln(5);

        // Article 6
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 6 : DUREE HEBDOMADAIRE DE SERVICE', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est un contrat de travail a temps plein. Le co-contractant effectuera 35 heures par semaine.");
        $pdf->Ln(5);

        // Article 7
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 7 : LIEU DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant travaille dans les locaux de l'employeur actuellement situes a Paris.");
        $pdf->Ln(10);

        // Signatures
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'SIGNATURES', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(95, 20, 'Signature du co-contractant', 'T', 0, 'L');
        $pdf->Cell(95, 20, 'Signature du maire', 'T', 1, 'R');

        // Afficher le PDF dans le navigateur (inline)
        $pdf->Output('I', 'contrat_essai_' . $employe['nom'] . '_' . $employe['prenom'] . '.pdf');
    }

    /**
     * Générer le PDF du contrat d'essai et le retourner en base64 pour affichage iframe
     */
    private function afficherContratPDFIframe($employe) {
        require_once __DIR__ . '/../../fpdf/fpdf.php';

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // Titre
        $pdf->Cell(0, 10, 'CONTRAT DE TRAVAIL', 0, 1, 'C');
        $pdf->Cell(0, 10, 'CONTRAT D\'AVENIR', 0, 1, 'C');
        $pdf->Ln(10);

        // Parties
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'PARTIES', 0, 1);
        $pdf->SetFont('Arial', '', 10);

        $pdf->MultiCell(0, 6, "- La ville de Paris, representee par son maire, M. Dupont, ci-apres denomme(e) l'employeur,");
        $pdf->MultiCell(0, 6, "d'une part,");
        $pdf->MultiCell(0, 6, "- (" . ($employe['genre_libelle'] == 'Homme' ? 'M' : 'Mme') . ") " . $employe['prenom'] . ' ' . $employe['nom'] . ", ci-apres denomme(e) le co-contractant,");
        $pdf->MultiCell(0, 6, "d'autre part,");
        $pdf->Ln(5);

        // Article 1
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 1 : NATURE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, 'Le contrat d\'avenir est un contrat de travail de droit prive a duree determinee conclu en application de l\'article L1242-3 du Code du travail.');
        $pdf->Ln(5);

        // Article 2
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 2 : DATES ET DUREE DU CONTRAT DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $dateDebut = date('d/m/Y', strtotime($employe['date_debut'] ?? $employe['date_embauche']));
        $dateFin = date('d/m/Y', strtotime($employe['date_fin'] ?? '+3 months'));
        $pdf->MultiCell(0, 6, "Le co-contractant est recute pour une duree determinee de 3 mois renouvelable expressement, du $dateDebut au $dateFin.");
        $pdf->Ln(5);

        // Article 3
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 3 : PERIODE D\'ESSAI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est soumis a une periode d'essai d'un (1) mois, a compter du $dateDebut.");
        $pdf->Ln(5);

        // Article 4
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 4 : NATURE DE L\'EMPLOI', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant est recute en qualite de " . $employe['poste_titre'] . " et est charge des missions suivantes :");
        $pdf->MultiCell(0, 6, "- " . $employe['poste_description']);
        $pdf->MultiCell(0, 6, "Il est place sous la responsabilite du Directeur des Ressources Humaines.");
        $pdf->Ln(5);

        // Article 5
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 5 : REMUNERATION', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $salaire = $employe['salaire'] ?? 25000;
        $pdf->MultiCell(0, 6, "Le co-contractant percoit une remuneration brute mensuelle de " . number_format($salaire, 0, ',', ' ') . " euros.");
        $pdf->Ln(5);

        // Article 6
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 6 : DUREE HEBDOMADAIRE DE SERVICE', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le present contrat est un contrat de travail a temps plein. Le co-contractant effectuera 35 heures par semaine.");
        $pdf->Ln(5);

        // Article 7
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'ARTICLE 7 : LIEU DE TRAVAIL', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, "Le co-contractant travaille dans les locaux de l'employeur actuellement situes a Paris.");
        $pdf->Ln(10);

        // Signatures
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'SIGNATURES', 0, 1);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(95, 20, 'Signature du co-contractant', 'T', 0, 'L');
        $pdf->Cell(95, 20, 'Signature du maire', 'T', 1, 'R');

        // Retourner le PDF en base64 au lieu de l'afficher directement
        return base64_encode($pdf->Output('S'));
    }
}
