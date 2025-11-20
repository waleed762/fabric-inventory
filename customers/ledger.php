<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}
@include __DIR__ . '/../inc/header.php';

// Fetch customers for filter
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");

// Get selected customer
$customerId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

// --- Compute Opening Balance ---
$openingBalance = 0.00;
if ($customerId) {
    $opStmt = $conn->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN type='credit' THEN amount ELSE 0 END),0) -
            COALESCE(SUM(CASE WHEN type='debit' THEN amount ELSE 0 END),0) AS bal
        FROM customers_ledger
        WHERE customer_id = ?
    ");
    $opStmt->bind_param("i", $customerId);
    $opStmt->execute();
    $openingBalance = (float)($opStmt->get_result()->fetch_assoc()['bal'] ?? 0);
    $opStmt->close();
}

// --- Ledger Query ---
$sql = "SELECT id, customer_id, date, invoice_no AS reference_show, type AS type_show, amount, COALESCE(description,'') AS remarks
        FROM customers_ledger ";
$params = "";
if ($customerId) {
    $sql .= "WHERE customer_id = ?";
    $params = $customerId;
}
$sql .= " ORDER BY date ASC, id ASC";

$stmt = $conn->prepare($sql);
if ($customerId) $stmt->bind_param("i", $params);
$stmt->execute();
$ledger = $stmt->get_result();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print {
    body * { visibility: hidden; }
    #report, #report * { visibility: visible; }
    #report { position: absolute; left: 0; top: 0; width: 100%; }
    .no-print { display: none !important; }
}
.table th, .table td { vertical-align: middle; }
</style>

<div class="container mt-4" id="report">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <h2 class="mb-0">Customer Ledger</h2>
        <div class="d-flex flex-wrap gap-2 no-print">
            <form class="d-flex gap-2" method="get">
                <select class="form-select form-select-sm" name="customer_id" style="min-width:260px">
                    <option value="0">— All Customers —</option>
                    <?php while($c = $customers->fetch_assoc()): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $customerId==(int)$c['id']?'selected':'' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button class="btn btn-primary btn-sm">Filter</button>
            </form>
            <a class="btn btn-danger btn-sm" target="_blank" href="ledger_pdf.php<?= $customerId?'?customer_id='.$customerId:'' ?>">PDF</a>
            <a class="btn btn-success btn-sm" href="ledger_excel.php<?= $customerId?'?customer_id='.$customerId:'' ?>">Excel</a>
            <button class="btn btn-secondary btn-sm" onclick="window.print()">Print</button>
            <a class="btn btn-outline-success btn-sm" href="add_payment.php">+ Receive Payment</a>
            <a class="btn btn-outline-primary btn-sm" href="add_invoice.php">+ Add Invoice</a>
        </div>
    </div>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-3">
        <div><?php if (file_exists(__DIR__.'/../assets/logo.png')) echo '<img src="../assets/logo.png" alt="logo" style="height:60px">'; ?></div>
        <div class="text-end">
            <div class="fw-bold fs-5">Al Makkah Fabric</div>
            <div>Madina Mall Tariq Road Karachi 1</div>
            <div>Near Rabi Center Duppata Gali</div>
            <div>Phone: 0310228989 | Email: almakkah@gmail.com</div>
        </div>
    </div>

    <div class="mb-2 text-center">
        <h5>Customer Ledger Report</h5>
        <?php if ($customerId):
            $customer = $conn->query("SELECT name FROM customers WHERE id=$customerId")->fetch_assoc();
        ?>
            <p class="text-muted mb-0">Customer: <strong><?= htmlspecialchars($customer['name'] ?? '') ?></strong></p>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Credit (Invoice)</th>
                    <th>Debit (Payment)</th>
                    <th>Running Balance</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $running = $openingBalance;
                $totalCredit = 0;
                $totalDebit  = 0;
                while($r = $ledger->fetch_assoc()):
                    $type = strtolower(trim($r['type_show']));
                    $amt = (float)$r['amount'];
                    $credit = ($type==='credit')?$amt:0;
                    $debit  = ($type==='debit')?$amt:0;
                    $totalCredit += $credit;
                    $totalDebit  += $debit;
                    $running += ($credit - $debit);
                ?>
                <tr>
                    <td><?= htmlspecialchars($r['date']) ?></td>
                    <td><?= htmlspecialchars($r['reference_show'] ?: '-') ?></td>
                    <td class="text-uppercase"><?= htmlspecialchars($type) ?></td>
                    <td><?= number_format($credit,2) ?></td>
                    <td><?= number_format($debit,2) ?></td>
                    <td class="<?= $running>=0?'text-success':'text-danger' ?>"><?= number_format($running,2) ?></td>
                    <td class="text-start"><?= htmlspecialchars($r['remarks']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="table-secondary">
                    <th colspan="3" class="text-end">Totals:</th>
                    <th><?= number_format($totalCredit,2) ?></th>
                    <th><?= number_format($totalDebit,2) ?></th>
                    <th><?= number_format($running,2) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-2 text-end">
        <small class="text-muted">Report generated on: <?= date('d-m-Y H:i:s') ?></small>
    </div>
</div>

<?php 
$stmt->close();
@include __DIR__ . '/../inc/footer.php'; 
?>
