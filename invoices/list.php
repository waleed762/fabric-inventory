<?php
// invoices/list.php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}
include __DIR__ . '/../inc/header.php';

$q = $conn->real_escape_string($_GET['q'] ?? '');
$sql = "SELECT inv.*, cu.name AS customer_name
        FROM invoices inv
        LEFT JOIN customers cu ON inv.customer_id = cu.id
        WHERE CAST(inv.id AS CHAR) LIKE '%$q%' 
           OR cu.name LIKE '%$q%'
        ORDER BY inv.invoice_date DESC, inv.id DESC";

$res = $conn->query($sql);

// Handle delete before HTML output to prevent header errors
if (isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    $conn->query("DELETE FROM invoices WHERE id=$did");
    header("Location: list.php");
    exit;
}
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    table.table, table.table th, table.table td {
        border: 2px solid #171718 !important;
        border-collapse: collapse;
    }
    .search-form input {
        border-radius: 5px 0 0 5px;
        border: 1px solid #ccc;
        padding: 6px;
    }
    .search-form button {
        border-radius: 0 5px 5px 0;
    }
    @media (max-width: 576px) {
        .btn {
            padding: 4px 8px;
            font-size: 12px;
        }
    }
</style>

<div class="container mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <h2 class="mb-0">Invoices</h2>
        <a href="/fabric-inventory/invoices/create.php" class="btn btn-success btn-sm">+ New Invoice</a>
    </div>

    <form method="get" class="d-flex search-form mb-3" role="search">
        <input type="text" name="q" placeholder="Search by ID or Customer" value="<?= htmlspecialchars($q) ?>" class="form-control">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>No</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Total</th>
                        <th style="width:130px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($res->num_rows > 0): ?>
                        <?php while($r = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['invoice_no']) ?></td>
                                <td><?= htmlspecialchars($r['invoice_date']) ?></td>
                                <td><?= htmlspecialchars($r['customer_name']) ?></td>
                                <td><?= htmlspecialchars(ucfirst($r['type'])) ?></td>
                                <td><?= number_format($r['total_amount'], 2) ?></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="view.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm">View</a>
                                        

                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-muted">No invoices found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
