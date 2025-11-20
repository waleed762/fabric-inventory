<?php
require_once __DIR__ . '/../config/db.php';

// Fetch customers for dropdown
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $date        = $_POST['date'] ?? date('Y-m-d');
    $invoice_no  = $_POST['invoice_no'] ?? '';
    $type        = $_POST['type']; // debit/credit
    $amount      = $_POST['amount'];
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("INSERT INTO customers_ledger 
        (customer_id, date, invoice_no, type, amount, description) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssds", $customer_id, $date, $invoice_no, $type, $amount, $description);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>✅ Payment added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}

// -------------------- HTML --------------------
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h3>Receive Payment (Customer)</h3>
    <form method="post" class="row g-3 mt-2">
        <div class="col-md-6">
            <label class="form-label">Customer</label>
            <select name="customer_id" class="form-select" required>
                <option value="">Select customer...</option>
                <?php while ($c = $customers->fetch_assoc()): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Reference</label>
            <input type="text" name="invoice_no" class="form-control" placeholder="e.g. PAY-001">
        </div>
        <div class="col-md-4">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Remarks</label>
            <input type="text" name="description" class="form-control" placeholder="optional">
        </div>
        <div class="col-12">
            <label class="form-label">Type</label>
            <select name="type" class="form-select mb-2">
                <option value="debit">Debit</option>
                <option value="credit">Credit</option>
            </select>
            <button class="btn btn-success">Save Payment</button>
            <a class="btn btn-secondary" href="ledger.php">Back</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
