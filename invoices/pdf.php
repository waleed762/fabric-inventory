<?php
require_once __DIR__ . '/../config/db.php';
$fpdfPath = __DIR__ . '/../lib/fpdf.php';
if (!file_exists($fpdfPath)) {
    die('FPDF library not found at: ' . $fpdfPath);
}
require $fpdfPath;

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    die("Invoice ID missing.");
}

$inv = $conn->query("
    SELECT inv.*, cu.name AS customer_name, cu.address, cu.ntn, cu.st_no, cu.is_customer
    FROM invoices inv
    LEFT JOIN customers cu ON cu.id = inv.customer_id
    WHERE inv.id = $id
")->fetch_assoc();

if (!$inv) {
    die("Invoice not found.");
}

$items = $conn->query("
    SELECT ii.*, p.name AS product_name, u.name AS uom_name, col.name AS color_name, cat.name AS category_name
    FROM invoice_items ii
    LEFT JOIN products p ON ii.product_id = p.id
    LEFT JOIN uom u ON p.uom_id = u.id
    LEFT JOIN colors col ON p.color_id = col.id
    LEFT JOIN categories cat ON p.category_id = cat.id
    WHERE ii.invoice_id = $id
");

$pdf = new FPDF();
$pdf->AddPage();

// --- Company Header ---
$logoPath = __DIR__ . '/../images/logo.jpg';
if (file_exists($logoPath) && @getimagesize($logoPath)) {
    $pdf->Image($logoPath, 10, 10, 30);
}
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Your Company Name', 0, 1, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Company Address Line 1', 0, 1, 'R');
$pdf->Cell(0, 5, 'Company Address Line 2', 0, 1, 'R');
$pdf->Cell(0, 5, 'Phone: 123-456-7890 | Email: info@company.com', 0, 1, 'R');
$pdf->Ln(15);

// --- Invoice Title ---
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'SALE INVOICE', 0, 1, 'C');
$pdf->Ln(5);

// --- Invoice Details ---
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(100, 6, 'Invoice No: ' . ($inv['invoice_no'] ?: $inv['id']), 0, 0);
$pdf->Cell(0, 6, 'Date: ' . $inv['invoice_date'], 0, 1);
$pdf->Cell(100, 6, 'Customer: ' . $inv['customer_name'], 0, 0);
$pdf->Cell(0, 6, 'Type: ' . (($inv['is_customer'] ?? 'N') === 'Y' ? 'Sale tax coustomer' : 'walk in coustomer'), 0, 1);
$pdf->MultiCell(100, 6, 'Address: ' . $inv['address'], 0, 1);
$pdf->Ln(5);

// --- Table Header ---
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(10, 8, '#', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Product', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'UOM', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Color', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Category', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Unit', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Total', 1, 1, 'C', true);

// --- Table Body ---
$pdf->SetFont('Arial', '', 9);
$fill = false;
$i = 1;
$grandTotal = 0;
$pdf->SetFillColor(245, 245, 245); // Light gray for alternating rows
while ($row = $items->fetch_assoc()) {
    $pdf->Cell(10, 8, $i++, 1, 0, 'C', $fill);
    $pdf->Cell(50, 8, $row['product_name'], 1, 0, 'L', $fill);
    $pdf->Cell(20, 8, $row['uom_name'], 1, 0, 'C', $fill);
    $pdf->Cell(25, 8, $row['color_name'], 1, 0, 'C', $fill);
    $pdf->Cell(30, 8, $row['category_name'], 1, 0, 'C', $fill);
    $pdf->Cell(15, 8, $row['quantity'], 1, 0, 'C', $fill);
    $pdf->Cell(20, 8, number_format($row['unit_price'], 2), 1, 0, 'R', $fill);
    $pdf->Cell(20, 8, number_format($row['total_price'], 2), 1, 1, 'R', $fill);
    $grandTotal += $row['total_price'];
    $fill = !$fill;
}

// --- Total Section ---
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(170, 8, 'Grand Total', 1, 0, 'R', true);
$pdf->Cell(20, 8, number_format($grandTotal, 2), 1, 1, 'R', true);

// --- Signature Area ---
$pdf->Ln(20);
$pdf->Cell(90, 6, 'Authorized Signature:', 0, 0, 'L');
$pdf->Cell(90, 6, 'Customer Signature:', 0, 1, 'R');

// Signature lines
$pdf->Cell(90, 6, '_________________________', 0, 0, 'L');
$pdf->Cell(90, 6, '_________________________', 0, 1, 'R');

// --- Footer ---
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 5, "Thank you for your business!\nPayment is due within 7 days.\nPlease contact us if you have any questions about this invoice.");

// Output PDF
$pdf->Output('I', 'invoice_' . $id . '.pdf');
