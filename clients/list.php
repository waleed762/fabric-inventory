<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../inc/header.php';

$result = $conn->query("SELECT * FROM clients ORDER BY id DESC");

if (!$result) {
    die("Error fetching clients: " . $conn->error);
}

$clients = $result->fetch_all(MYSQLI_ASSOC);
?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Clients</h2>
        <a href="form.php" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Add New Client
        </a>
    </div>

    <?php if (count($clients) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>S.No.</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sno = 1; ?>
                    <?php foreach ($clients as $row): ?>
                        <tr>
                            <td><?= $sno++ ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['contact']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No clients found.</div>
    <?php endif; ?>
</div>

<style>
    table.table-bordered {
        border-width: 2px !important;
        border-color: #171718 !important;
    }
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
        transition: 0.2s;
    }
</style>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
