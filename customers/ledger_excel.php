<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

$customerId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

// Headers for Excel download
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=customer_ledger.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Fetch shop header info (static text)
$shopTitle   = "Al Makkah Fabric";
$shopLine1   = "Madina Mall Tariq Road Karachi 1";
$shopLine2   = "Near Rabi Center Duppata Gali";
$shopContact = "Phone: 0310228989 | Email: almakkah@gmail.com";

$customerName = "All Customers";
if ($customerId) {
    $r = $conn->query("SELECT name FROM customers WHERE id=$customerId");
    if ($r && $r->num_rows) $customerName = $r->fetch_assoc()['name'];
}

// Query data
$sql = "
    SELECT cl.*, c.name AS customer_name
    FROM customer_ledger cl
    INNER JOIN customers c ON cl.customer_id = c.id
    " . ($customerId ? "WHERE cl.customer_id = $customerId" : "") . "
    ORDER BY cl.date ASC, cl.id ASC
";
$ledger = $conn->query($sql);

// Excel (HTML table)
echo "<table border='0' cellpadding='2' cellspacing='0' style='font-family:Arial;'>";
echo "<tr><td colspan='6' style='font-size:18px; font-weight:bold;'>AL MAKKAH FABRIC</td></tr>";
echo "<tr><td colspan='6' style='font-size:14px;'>$shopTitle</td></tr>";
echo "<tr><td colspan='6'>$shopLine1</td></tr>";
echo "<tr><td colspan='6'>$shopLine2</td></tr>";
echo "<tr><td colspan='6'>$shopContact</td></tr>";
echo "<tr><td colspan='6'>&nbsp;</td></tr>";
echo "<tr><td colspan='6' style='font-size:16px; font-weight:bold; text-align:center'>Customer Ledger Report</td></tr>";
echo "<tr><td colspan='6' style='text-align:center'>Customer: <b>".htmlspecialchars($customerName)."</b></td></tr>";
echo "<tr><td colspan='6'>&nbsp;</td></tr>";

echo "<tr style='background:#dce6f1; font-weight:bold; text-align:center'>
        <td style='border:1px solid #000;'>Date</td>
        <td style='border:1px solid #000;'>Reference</td>
        <td style='border:1px solid #000;'>Type</td>
        <td style='border:1px solid #000;'>Credit (Invoice)</td>
        <td style='border:1px solid #000;'>Debit (Payment)</td>
        <td style='border:1px solid #000;'>Balance</td>
      </tr>";

$totalCredit = 0.00; $totalDebit = 0.00; $running = 0.00;

while($r = $ledger->fetch_assoc()){
    $amt = (float)$r['amount'];
    $credit = $r['type']==='credit' ? $amt : 0.00;
    $debit  = $r['type']==='debit'  ? $amt : 0.00;
    $totalCredit += $credit;
    $totalDebit  += $debit;
    $running += ($credit - $debit);

    echo "<tr>
            <td style='border:1px solid #000; text-align:center;'>".htmlspecialchars($r['date'])."</td>
            <td style='border:1px solid #000; text-align:center;'>".htmlspecialchars($r['reference_no'])."</td>
            <td style='border:1px solid #000; text-align:center;'>".strtoupper(htmlspecialchars($r['type']))."</td>
            <td style='border:1px solid #000; text-align:right;'>".number_format($credit,2)."</td>
            <td style='border:1px solid #000; text-align:right;'>".number_format($debit,2)."</td>
            <td style='border:1px solid #000; text-align:right;'>".number_format($running,2)."</td>
          </tr>";
}

echo "<tr style='font-weight:bold; background:#eef3fb'>
        <td colspan='3' style='border:1px solid #000; text-align:right;'>TOTALS</td>
        <td style='border:1px solid #000; text-align:right;'>".number_format($totalCredit,2)."</td>
        <td style='border:1px solid #000; text-align:right;'>".number_format($totalDebit,2)."</td>
        <td style='border:1px solid #000; text-align:right;'>".number_format($running,2)."</td>
      </tr>";

echo "<tr><td colspan='6'>&nbsp;</td></tr>";
echo "<tr><td colspan='6' style='text-align:right; font-style:italic;'>Report generated on: ".date('d-m-Y H:i:s')."</td></tr>";
echo "</table>";
