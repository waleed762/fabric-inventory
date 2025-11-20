<?php
// invoices/view.php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: /fabric-inventory/auth/login.php"); 
    exit; 
}
include __DIR__ . '/../inc/header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { 
    echo "<div class='container mt-4'><div class='alert alert-danger'>Invoice ID missing.</div></div>"; 
    include __DIR__ . '/../inc/footer.php'; 
    exit; 
}

// Fetch invoice with customer/supplier info
$inv = $conn->query("
    SELECT 
        inv.*, 
        cu.name AS customer_name,
        cu.is_customer
    FROM invoices inv
    LEFT JOIN customers cu ON cu.id = inv.customer_id
    WHERE inv.id = $id
")->fetch_assoc();

if (!$inv) { 
    echo "<div class='container mt-4'><div class='alert alert-warning'>Invoice not found.</div></div>"; 
    include __DIR__ . '/../inc/footer.php'; 
    exit; 
}

$items = $conn->query("
    SELECT 
        ii.*, 
        p.name AS product_name, 
        u.name AS uom_name, 
        col.name AS color_name, 
        cat.name AS category_name
    FROM invoice_items ii
    LEFT JOIN products p ON ii.product_id = p.id
    LEFT JOIN uom u ON p.uom_id = u.id
    LEFT JOIN colors col ON p.color_id = col.id
    LEFT JOIN categories cat ON p.category_id = cat.id
    WHERE ii.invoice_id = $id
");
?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2 class="mb-2">Invoice: <?= htmlspecialchars($inv['invoice_no'] ?: $inv['id']) ?></h2>
        <div class="btn-group">
            <a href="list.php" class="btn btn-secondary btn-sm">Back</a>
            <a href="pdf.php?id=<?= $id ?>" target="_blank" class="btn btn-primary btn-sm">Download PDF</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Date:</strong> <?= htmlspecialchars($inv['invoice_date']) ?></p>
            <p><strong>Customer:</strong> <?= htmlspecialchars($inv['customer_name']) ?></p>
            <p><strong>Type:</strong> <?= ($inv['is_customer'] ?? 'N') === 'Y' ? 'Sale tax customer' : 'Walk-in customer' ?></p>
            <p><strong>Invoice Type:</strong> <?= htmlspecialchars(ucfirst($inv['type'])) ?></p>
            <p><strong>Total:</strong> <?= number_format($inv['total_amount'], 2) ?></p>
        </div>
    </div>

    <h4>Items</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Sno</th>
                    <th>Product</th>
                    <th>UOM</th>
                    <th>Color</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; while($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['uom_name']) ?></td>
                        <td><?= htmlspecialchars($row['color_name']) ?></td>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= number_format($row['unit_price'], 2) ?></td>
                        <td><?= number_format($row['total_price'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
