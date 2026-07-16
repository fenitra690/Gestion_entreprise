<?php
require_once 'fpdf/fpdf.php';

try {
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(40, 10, 'Hello World!');
    $pdf->Output('F', 'test.pdf');
    echo 'PDF generated successfully';
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
