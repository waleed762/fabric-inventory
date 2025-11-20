<?php
require_once __DIR__ . '/../config/db.php'; // DB connection
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

// Output ko delay karne ke liye
ob_start();

@include __DIR__ . '/../inc/header.php';
@include __DIR__ . '/../inc/sidebar.php';

// Fetch customers for dropdown
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? '';
    $invoice_no  = $_POST['invoice_no'] ?? '';
    $amount      = $_POST['amount'] ?? 0;
    $type        = $_POST['type'] ?? 'debit';
    $date        = $_POST['date'] ?? date('Y-m-d');
    $description = $_POST['description'] ?? '';

    if (!empty($customer_id) && !empty($invoice_no) && !empty($amount)) {
        $stmt = $conn->prepare("INSERT INTO customers_ledger 
            (customer_id, invoice_no, amount, type, date, description) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isdsss", $customer_id, $invoice_no, $amount, $type, $date, $description);

        if ($stmt->execute()) {
    $stmt->close();
    // ✅ Redirect after saving invoice
    header("Location: /fabric-inventory/ledger/customers.php?customer_id=" . $customer_id);
    ob_end_flush();
    exit;
}
 else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>⚠️ Please fill all required fields!</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Add Invoice</h2>
    <?= $message ?>
    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Customer</label>
            <select name="customer_id" class="form-select" required>
                <option value="">-- Select Customer --</option>
                <?php while ($row = $customers->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Invoice No</label>
            <input type="text" name="invoice_no" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="debit">Debit</option>
                <option value="credit">Credit</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Save Invoice</button>
        </div>
    </form>
</div>

<?php @include __DIR__ . '/../inc/footer.php'; ?>
