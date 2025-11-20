<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}
include __DIR__ . '/../inc/header.php';

// Fetch inventory movements
$res = $conn->query("
    SELECT i.*, p.name AS product_name 
    FROM inventory i 
    LEFT JOIN products p ON i.product_id = p.id 
    ORDER BY i.created_at ASC
");

$balance = [];
$totalIn = 0;
$totalOut = 0;

// Monthly Summary Query
$monthlySummary = $conn->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') AS month,
        SUM(CASE WHEN movement_type = 'IN' THEN quantity ELSE 0 END) AS total_in,
        SUM(CASE WHEN movement_type = 'OUT' THEN quantity ELSE 0 END) AS total_out
    FROM inventory
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    table.table, table.table th, table.table td {
        border: 2px solid #171718 !important;
        border-collapse: collapse;
    }
    .action-btn {
        display: flex;
        gap: 5px;
        justify-content: center;
    }
    @media (max-width: 576px) {
        .btn { padding: 4px 8px; font-size: 12px; }
    }

    /* Print Styles */
    @media print {
        .no-print { display: none !important; }
        body { background: white; font-size: 14px; }
        table { border: 1px solid #000; width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000 !important; padding: 6px; }
        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }
        .report-header p {
            margin: 2px 0;
            font-size: 14px;
        }
    }
</style>

<!-- Hidden header for print -->
<div id="reportHeader" class="report-header" style="display:none;">
    <h2>Al Makkah Fabric</h2>
    <p>Madina Mall Tariq Road Karachi 1</p>
    <p>Near Rabi Center Duppata Gali</p>
    <p>Phone: 0310228989 | Email: almakkah@gmail.com</p>
    <hr>
</div>

<div class="container mt-4">

    <!-- Inventory Movements -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2 no-print">
        <h2 class="mb-0">Inventory Movements</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="inventory_pdf.php" class="btn btn-danger btn-sm">Download PDF</a>
            <a href="inventory_excel.php" class="btn btn-success btn-sm">Download Excel</a>
        </div>
    </div>

    <div id="inventoryMovements" class="table-responsive">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Balance</th>
                    <th>Remarks</th>
                    <th class="no-print">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <?php
                        $pid = $r['product_id'];
                        if (!isset($balance[$pid])) $balance[$pid] = 0;

                        if (strtoupper($r['movement_type']) === 'IN') {
                            $balance[$pid] += $r['quantity'];
                            $totalIn += $r['quantity'];
                        } else {
                            $balance[$pid] -= $r['quantity'];
                            $totalOut += $r['quantity'];
                        }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                        <td><?= htmlspecialchars($r['movement_type']) ?></td>
                        <td><?= $r['quantity'] ?></td>
                        <td><?= $balance[$pid] ?></td>
                        <td><?= htmlspecialchars($r['remarks']) ?></td>
                        <td class="no-print">
                            <div class="action-btn">
                                <a href="delete_inventory.php?id=<?= $r['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this record?');">
                                    Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Stock Summary -->
    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center no-print">
            <h4>Stock Summary</h4>
            <div>
                <a href="stock_summary_pdf.php" class="btn btn-danger btn-sm">Download PDF</a>
                <a href="stock_summary_excel.php" class="btn btn-success btn-sm">Download Excel</a>
            </div>
        </div>
        <div id="stockSummary">
            <table class="table table-bordered text-center mt-2">
                <thead class="table-secondary">
                    <tr>
                        <th>Total IN</th>
                        <th>Total OUT</th>
                        <th>Current Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $totalIn ?></td>
                        <td><?= $totalOut ?></td>
                        <td><?= array_sum($balance) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Monthly Summary -->
    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center no-print">
            <h4>Monthly Purchase & Sales Summary</h4>
            <div>
                <a href="monthly_summary_pdf.php" class="btn btn-danger btn-sm">Download PDF</a>
                <a href="monthly_summary_excel.php" class="btn btn-success btn-sm">Download Excel</a>
            </div>
        </div>
        <div id="monthlySummary">
            <table class="table table-bordered text-center mt-2">
                <thead class="table-primary">
                    <tr>
                        <th>Month</th>
                        <th>Total Purchase (IN)</th>
                        <th>Total Sale (OUT)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $monthlySummary->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['month']) ?></td>
                            <td><?= $row['total_in'] ?></td>
                            <td><?= $row['total_out'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>



<?php include __DIR__ . '/../inc/footer.php'; ?>
