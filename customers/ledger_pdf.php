<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/fpdf.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

// ==== PDF Class with Rotate (watermark) ====
class PDF_Rotate extends FPDF {
    var $angle = 0;
    function Rotate($angle, $x=-1, $y=-1) {
        if($x==-1) $x=$this->x;
        if($y==-1) $y=$this->y;
        if($this->angle!=0) $this->_out('Q');
        $this->angle=$angle;
        if($angle!=0){
            $angle *= M_PI/180;
            $c=cos($angle); $s=sin($angle);
            $cx=$x*$this->k; $cy=($this->h-$y)*$this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.5F %.5F cm',
                $c,$s,-$s,$c,$cx-$c*$cx+$s*$cy,$cy-$s*$cx-$c*$cy));
        }
    }
    function _endpage(){
        if($this->angle!=0){
            $this->angle=0; $this->_out('Q');
        }
        parent::_endpage();
    }
    function RotatedText($x,$y,$txt,$angle){
        $this->Rotate($angle,$x,$y);
        $this->Text($x,$y,$txt);
        $this->Rotate(0);
    }
}

$customerId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

// Data
$sql = "
    SELECT cl.*, c.name AS customer_name
    FROM customer_ledger cl
    JOIN customers c ON cl.customer_id = c.id
    WHERE cl.customer_id = $customerId
    ORDER BY cl.date ASC
";
$ledger = $conn->query($sql);

// Customer name
$customerName = $customerId ? ($conn->query("SELECT name FROM customers WHERE id=$customerId")->fetch_assoc()['name']??'') : 'All Customers';

// Totals
$totalCredit = 0.00; $totalDebit = 0.00; $running = 0.00;

// Logo (local)
$logoPath = __DIR__ . '/../assets/logo.png';

// ==== PDF Start ====
$pdf = new PDF_Rotate('P','mm','A4');
$pdf->AddPage();

// Watermark
$pdf->SetFont('Arial','B',50);
$pdf->SetTextColor(240,240,240);
$pdf->RotatedText(30, 200, 'AL MAKKAH FABRIC', 45);

// Header: Logo + Shop info right aligned
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 10, 12, 25);
}
$pdf->SetXY(140, 12);
$pdf->SetFont('Arial','B',14);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(60,7,'Al Makkah Fabric',0,1,'R');

$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(80,80,80);
$pdf->SetX(140); $pdf->Cell(60,6,'Madina Mall Tariq Road Karachi 1',0,1,'R');
$pdf->SetX(140); $pdf->Cell(60,6,'Near Rabi Center Duppata Gali',0,1,'R');
$pdf->SetX(140); $pdf->Cell(60,6,'Phone: 0310228989 | Email: almakkah@gmail.com',0,1,'R');

$pdf->Ln(4);

// Title
$pdf->SetFont('Arial','B',15);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,8,'Customer Ledger Report',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6,'Customer: '.($customerId? $customerName:'All Customers'),0,1,'C');
$pdf->Ln(2);

// Table Header
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(200,220,255);
$pdf->Cell(28,9,'Date',1,0,'C',true);
$pdf->Cell(35,9,'Reference',1,0,'C',true);
$pdf->Cell(22,9,'Type',1,0,'C',true);
$pdf->Cell(35,9,'Credit (Invoice)',1,0,'C',true);
$pdf->Cell(35,9,'Debit (Payment)',1,0,'C',true);
$pdf->Cell(35,9,'Balance',1,1,'C',true);

// Rows
$pdf->SetFont('Arial','',11);
while($r = $ledger->fetch_assoc()){
    $amt = (float)$r['amount'];
    $credit = $r['transaction_type']==='credit' ? $amt : 0.00;
    $debit  = $r['transaction_type']==='debit'  ? $amt : 0.00;
    $totalCredit += $credit;
    $totalDebit  += $debit;
    $running += ($credit - $debit);

    $pdf->Cell(28,8,$r['date'],1,0,'C');
    $pdf->Cell(35,8,$r['reference'],1,0,'C');
    $pdf->Cell(22,8,strtoupper($r['transaction_type']),1,0,'C');
    $pdf->Cell(35,8,number_format($credit,2),1,0,'R');
    $pdf->Cell(35,8,number_format($debit,2),1,0,'R');
    $pdf->Cell(35,8,number_format($running,2),1,1,'R');
}

// Totals
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(220,230,240);
$pdf->Cell(85,8,'TOTALS',1,0,'R',true);
$pdf->Cell(35,8,number_format($totalCredit,2),1,0,'R',true);
$pdf->Cell(35,8,number_format($totalDebit,2),1,0,'R',true);
$pdf->Cell(35,8,number_format($running,2),1,1,'R',true);

$pdf->Ln(6);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,6,'Report generated on: '.date('d-m-Y H:i:s'),0,1,'R');

$pdf->Output('I', 'customer_ledger.pdf');
