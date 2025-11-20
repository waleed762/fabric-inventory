<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

include __DIR__ . '/../inc/header.php';

// Fetch products
$sql = "
    SELECT p.*, 
           c.name AS category, 
           u.name AS uom, 
           col.name AS color
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN uom u ON p.uom_id = u.id
    LEFT JOIN colors col ON p.color_id = col.id
    ORDER BY p.id DESC
";

$result = $conn->query($sql);
if (!$result) {
    die("Error fetching products: " . $conn->error);
}
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h2 class="mb-2 text-primary">Products</h2>
        <a href="form.php" class="btn btn-success mb-2">Add New Product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <?php if (count($products) > 0): ?>
                <table class="table table-hover table-striped align-middle">
                   <thead class="table-dark">
    <tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>Category</th>
        <th>UOM</th>
        <th>Color</th>
        <th>Description</th>
        <th>Purchase Price</th>
        <th>Sale Price</th>
        <th>Created At</th>
        <th style="width:140px;">Action</th>
    </tr>
</thead>
<tbody>
    <?php $sno = 1; ?>
    <?php foreach ($products as $row): ?>
        <tr>
            <td><?= $sno++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['category'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['uom'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['color'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['description'] ?? '') ?></td>
            <td><?= number_format($row['purchase_price'], 2) ?></td>
            <td><?= number_format($row['sale_price'], 2) ?></td>
            <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($row['created_at']))) ?></td>
            <td>
                <a href="form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to delete this product?');">
                   Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

                </table>
            <?php else: ?>
                <div class="alert alert-info mb-0">No products found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .container {
        max-width: 1100px;
    }
    @media (max-width: 768px) {
        .table-responsive {
            border: 1px solid #ddd;
        }
        table.table th,
        table.table td {
            white-space: nowrap;
        }
    }
</style>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../inc/footer.php'; ?>
