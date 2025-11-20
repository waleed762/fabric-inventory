<?php
require_once __DIR__ . '/../config/db.php';

// Headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=monthly_summary.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Current month filter
$current_month = date("Y-m");

// Query for monthly summary
$sql = "
    SELECT 
        p.name AS product_name,
        COALESCE(SUM(CASE WHEN i.movement_type = 'in' THEN i.quantity ELSE 0 END), 0) AS total_in,
        COALESCE(SUM(CASE WHEN i.movement_type = 'out' THEN i.quantity ELSE 0 END), 0) AS total_out,
        COALESCE(SUM(CASE WHEN i.movement_type = 'in' THEN i.quantity ELSE -i.quantity END), 0) AS balance
    FROM products p
    LEFT JOIN inventory i ON p.id = i.product_id 
        AND DATE_FORMAT(i.created_at, '%Y-%m') = '$current_month'
    GROUP BY p.id
    ORDER BY p.name ASC
";
$res = $conn->query($sql);

// Calculate totals
$total_in = $total_out = $total_balance = 0;
$data = [];
while ($r = $res->fetch_assoc()) {
    $data[] = $r;
    $total_in += $r['total_in'];
    $total_out += $r['total_out'];
    $total_balance += $r['balance'];
}

// Report Header
echo "<table border='0' style='width:100%; font-family:Arial;'>";
echo "<tr><td colspan='4' align='center'><h2>AL MAKKAH FABRIC</h2></td></tr>";
echo "<tr><td colspan='4' align='center'>Al Makkah Fabric Madina Mall Tariq Road Karachi 1 Near Rabi Center Duppata Gali</td></tr>";
echo "<tr><td colspan='4' align='center'>Phone: 0310228989 | Email: almakkah@gmail.com</td></tr>";
echo "<tr><td colspan='4' align='center'><h3>Monthly Stock Summary Report (".date("F Y").")</h3></td></tr>";
echo "</table><br>";

// Summary Row
echo "<table border='1' style='border-collapse:collapse; font-family:Arial; width:100%;'>";
echo "<tr>
        <th>Total IN</th>
        <th>Total OUT</th>
        <th>Current Balance</th>
      </tr>";
echo "<tr>
        <td>{$total_in}</td>
        <td>{$total_out}</td>
        <td>{$total_balance}</td>
      </tr>";
echo "</table><br>";

// Detail Table
echo "<table border='1' style='border-collapse:collapse; font-family:Arial; width:100%;'>";
echo "<tr>
        <th>Product</th>
        <th>Total IN</th>
        <th>Total OUT</th>
        <th>Balance</th>
      </tr>";

foreach ($data as $row) {
    echo "<tr>
            <td>".htmlspecialchars($row['product_name'])."</td>
            <td>{$row['total_in']}</td>
            <td>{$row['total_out']}</td>
            <td>{$row['balance']}</td>
          </tr>";
}
echo "</table><br>";

// Footer with timestamp
echo "<p>Report generated on: " . date("d-m-Y H:i:s") . "</p>";
?>
