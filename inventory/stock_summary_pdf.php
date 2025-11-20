<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/fpdf.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

// Fetch inventory totals
$res = $conn->query("SELECT movement_type, quantity FROM inventory");
$totalIn = $totalOut = $balance = 0;

while ($row = $res->fetch_assoc()) {
    if (strtoupper($row['movement_type']) === 'IN') {
        $totalIn += $row['quantity'];
        $balance += $row['quantity'];
    } else {
        $totalOut += $row['quantity'];
        $balance -= $row['quantity'];
    }
}

// Extended FPDF with rotation for watermark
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
                $c, $s, -$s, $c,
                $cx - $c * $cx + $s * $cy,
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

// Download and cache logo
$localLogoPath = __DIR__ . '/../assets/logo.png';
$logoURL = "https://almakkahfabricspk.com/wp-content/uploads/2025/03/cropped-Untitled-design-18.png";
if (!file_exists($localLogoPath)) {
    $logoData = @file_get_contents($logoURL);
    if ($logoData) {
        if (!is_dir(dirname($localLogoPath))) {
            mkdir(dirname($localLogoPath), 0777, true);
        }
        file_put_contents($localLogoPath, $logoData);
    }
}

// PDF setup
$pdf = new PDF_Rotate('P', 'mm', 'A4');
$pdf->AddPage();

// Watermark
$pdf->SetFont('Arial', 'B', 50);
$pdf->SetTextColor(240, 240, 240);
$pdf->RotatedText(35, 190, 'AL MAKKAH FABRIC', 45);

// --- HEADER ---
// Logo left
if (file_exists($localLogoPath)) {
    $pdf->Image($localLogoPath, 12, 15, 25);
}

// Shop info right
$pdf->SetXY(140, 15);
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

// Divider line
$pdf->Ln(2);
$pdf->SetDrawColor(150, 150, 150);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(8);

// Report Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 10, 'Stock Summary Report', 0, 1, 'C');
$pdf->Ln(3);

// Table Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(60, 10, 'Total IN', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Total OUT', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Current Balance', 1, 1, 'C', true);

// Table Data
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(60, 10, number_format($totalIn), 1, 0, 'C');
$pdf->Cell(60, 10, number_format($totalOut), 1, 0, 'C');
$pdf->Cell(60, 10, number_format($balance), 1, 1, 'C');

// Footer
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 6, 'Report generated on: ' . date('d-m-Y H:i:s'), 0, 1, 'R');

$pdf->Output();
