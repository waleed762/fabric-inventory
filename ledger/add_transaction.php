<?php
require_once __DIR__ . '/../config/db.php'; 
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vendor_id = $_POST['vendor_id'];
    $transaction_date = $_POST['transaction_date'];
    $reference = $_POST['reference'];
    $type = $_POST['type']; // Purchase or Payment
    $debit = $_POST['debit'] ?? 0;
    $credit = $_POST['credit'] ?? 0;
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO vendor_transactions 
        (vendor_id, transaction_date, reference, type, debit, credit, remarks) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("isssdds", $vendor_id, $transaction_date, $reference, $type, $debit, $credit, $remarks);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Transaction added successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Add Vendor Transaction</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Vendor</label>
            <select name="vendor_id" class="form-control" required>
                <option value="">-- Select Vendor --</option>
                <?php
                $vendors = $conn->query("SELECT id, name FROM vendors ORDER BY name ASC");
                while ($v = $vendors->fetch_assoc()) {
                    echo "<option value='{$v['id']}'>{$v['name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Transaction Date</label>
            <input type="date" name="transaction_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Reference</label>
            <input type="text" name="reference" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="Purchase">Purchase (Debit)</option>
                <option value="Payment">Payment (Credit)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Debit (Purchase)</label>
            <input type="number" step="0.01" name="debit" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Credit (Payment)</label>
            <input type="number" step="0.01" name="credit" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Transaction</button>
    </form>
</div>
