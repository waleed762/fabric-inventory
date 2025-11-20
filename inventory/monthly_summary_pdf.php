<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/fpdf.php';

// Extended PDF class with rotation
class PDF_Rotate extends FPDF {
    var $angle = 0;

    function Rotate($angle, $x = -1, $y = -1) {
        if ($x == -1) $x = $this->x;
        if ($y == -1) $y = $this->y;
        if ($this->angle != 0) $this->_out('Q');
        $this->angle = $angle;
        if ($angle != 0) {
            $angle *= M_PI / 180;
            $c = cos($angle);
            $s = sin($angle);
            $cx = $x * $this->k;
            $cy = ($this->h - $y) * $this->k;
            $this->_out(sprintf(
                'q %.5F %.5F %.5F %.5F %.5F %.5F cm',
                $c, $s, -$s, $c, $cx - $c * $cx + $s * $cy,
                $cy - $s * $cx - $c * $cy
            ));
        }
    }

    function _endpage() {
        if ($this->angle != 0) {
            $this->angle = 0;
            $this->_out('Q');
        }
        parent::_endpage();
    }

    function RotatedText($x, $y, $txt, $angle) {
        $this->Rotate($angle, $x, $y);
        $this->Text($x, $y, $txt);
        $this->Rotate(0);
    }
}

// Fetch Monthly Summary Data
$query = "
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') AS month,
        SUM(CASE WHEN movement_type = 'IN' THEN quantity ELSE 0 END) AS total_in,
        SUM(CASE WHEN movement_type = 'OUT' THEN quantity ELSE 0 END) AS total_out
    FROM inventory
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
";
$result = $conn->query($query);

// Logo setup (local copy)
$localLogoPath = __DIR__ . '/../assets/logo.png';
$logoURL = "https://almakkahfabricspk.com/wp-content/uploads/2025/03/cropped-Untitled-design-18.png";
if (!file_exists($localLogoPath)) {
    $logoData = @file_get_contents($logoURL);
    if ($logoData !== false) {
        if (!is_dir(dirname($localLogoPath))) {
            mkdir(dirname($localLogoPath), 0777, true);
        }
        file_put_contents($localLogoPath, $logoData);
    }
}

// Create PDF
$pdf = new PDF_Rotate('P', 'mm', 'A4');
$pdf->AddPage();

// Watermark
$pdf->SetFont('Arial', 'B', 50);
$pdf->SetTextColor(240, 240, 240);
$pdf->RotatedText(35, 190, 'AL MAKKAH FABRIC', 45);

// --- HEADER LAYOUT ---
// Logo (Left side)
if (file_exists($localLogoPath)) {
    $pdf->Image($localLogoPath, 10, 15, 25); // Left side
}

// Shop details (Right side)
$pdf->SetXY(140, 15); // Move to right
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(60, 7, 'Al Makkah Fabric', 0, 1, 'R');

$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(80, 80, 80);
$pdf->SetX(140);
$pdf->Cell(60, 6, 'Madina Mall Tariq Road Karachi 1', 0, 1, 'R');
$pdf->SetX(140);
$pdf->Cell(60, 6, 'Near Rabi Center Duppata Gali', 0, 1, 'R');
$pdf->SetX(140);
$pdf->Cell(60, 6, 'Phone: 0310228989 | Email: almakkah@gmail.com', 0, 1, 'R');

// Horizontal line
$pdf->Ln(2);
$pdf->SetDrawColor(150, 150, 150);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

$pdf->Ln(8); // Gap after header

// Report Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 10, 'Monthly Purchase & Sales Summary', 0, 1, 'C');
$pdf->Ln(2);

// Table Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(60, 10, 'Month', 1, 0, 'C', true);
$pdf->Cell(65, 10, 'Total Purchase (IN)', 1, 0, 'C', true);
$pdf->Cell(65, 10, 'Total Sale (OUT)', 1, 1, 'C', true);

// Table Data
$pdf->SetFont('Arial', '', 11);
$totalPurchase = 0;
$totalSale = 0;

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(60, 8, $row['month'], 1, 0, 'C');
    $pdf->Cell(65, 8, number_format($row['total_in']), 1, 0, 'R');
    $pdf->Cell(65, 8, number_format($row['total_out']), 1, 1, 'R');

    $totalPurchase += $row['total_in'];
    $totalSale += $row['total_out'];
}

// Total Row
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 8, 'TOTAL', 1, 0, 'C', true);
$pdf->Cell(65, 8, number_format($totalPurchase), 1, 0, 'R', true);
$pdf->Cell(65, 8, number_format($totalSale), 1, 1, 'R', true);

$pdf->Ln(10);

// Footer
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 6, 'Report generated on: ' . date('d-m-Y H:i:s'), 0, 1, 'R');

$pdf->Output();
