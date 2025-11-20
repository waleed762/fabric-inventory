<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/sidebar.php';

// --- GET CUSTOMER LIST ---
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// --- FILTER ---
$customer_id = $_GET['customer_id'] ?? '';
$ledger = [];
if ($customer_id) {
    $stmt = $conn->prepare("
        SELECT l.id, l.date, l.description, l.invoice_no, l.amount, l.type
        FROM customers_ledger l
        WHERE l.customer_id = ?
        ORDER BY l.date ASC, l.id ASC
    ");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $ledger = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!-- MAIN CONTENT -->
<div class="content flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2 class="fw-bold text-primary mb-2">Customer Ledger</h2>
        <form method="get" class="d-flex flex-wrap gap-2">
            <select name="customer_id" class="form-select" required>
                <option value="">-- Select Customer --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($customer_id == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> View
            </button>
        </form>
    </div>

    <?php if ($customer_id && count($ledger) > 0): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Invoice No</th>
                        <th>Description</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sno = 1; 
                    $balance = 0;
                    foreach ($ledger as $row): 
                        $debit  = ($row['type'] === 'debit')  ? $row['amount'] : 0;
                        $credit = ($row['type'] === 'credit') ? $row['amount'] : 0;
                        $balance += $debit - $credit;
                    ?>
                        <tr>
                            <td><?= $sno++ ?></td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td><?= htmlspecialchars($row['invoice_no']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td class="text-danger fw-bold"><?= number_format($debit, 2) ?></td>
                            <td class="text-success fw-bold"><?= number_format($credit, 2) ?></td>
                            <td class="fw-bold"><?= number_format($balance, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($customer_id): ?>
        <div class="alert alert-warning">No ledger entries found for this customer.</div>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="/fabric-inventory/inc/responsive.css">
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
