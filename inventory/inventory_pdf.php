<?php
require_once __DIR__ . '/../config/db.php';
$fpdfPath = __DIR__ . '/../lib/fpdf.php';
if (!file_exists($fpdfPath)) { die('FPDF library not found.'); }
require $fpdfPath;

$res = $conn->query("SELECT i.*, p.name AS product_name FROM inventory i LEFT JOIN products p ON i.product_id = p.id ORDER BY i.created_at DESC");

$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Inventory Movements Report', 0, 1, 'C');
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(30, 8, 'Date', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Product', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Type', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Ref ID', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Remarks', 1, 1, 'C', true);

// Table rows
$pdf->SetFont('Arial', '', 9);
$fill = false;
$pdf->SetFillColor(245, 245, 245);

while ($r = $res->fetch_assoc()) {
    $pdf->Cell(30, 8, $r['date'], 1, 0, 'C', $fill);
    $pdf->Cell(50, 8, $r['product_name'], 1, 0, 'L', $fill);
    $pdf->Cell(25, 8, $r['movement_type'], 1, 0, 'C', $fill);
    $pdf->Cell(20, 8, $r['quantity'], 1, 0, 'C', $fill);
    $pdf->Cell(25, 8, $r['reference_id'], 1, 0, 'C', $fill);
    $pdf->Cell(40, 8, substr($r['remarks'], 0, 20), 1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Output('I', 'inventory_report.pdf');
