<?php
require_once __DIR__ . '/../config/db.php';

// Headers for download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=inventory_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

$res = $conn->query("SELECT i.*, p.name AS product_name FROM inventory i LEFT JOIN products p ON i.product_id = p.id ORDER BY i.created_at DESC");

// Table start
echo "<table border='1'>";
echo "<tr>
        <th>Date</th>
        <th>Product</th>
        <th>Type</th>
        <th>Quantity</th>
        <th>Ref (Invoice)</th>
        <th>Remarks</th>
      </tr>";

while ($r = $res->fetch_assoc()) {
    echo "<tr>
            <td>{$r['date']}</td>
            <td>".htmlspecialchars($r['product_name'])."</td>
            <td>{$r['movement_type']}</td>
            <td>{$r['quantity']}</td>
            <td>{$r['reference_id']}</td>
            <td>".htmlspecialchars($r['remarks'])."</td>
          </tr>";
}

echo "</table>";
