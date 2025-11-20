<?php
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';

$result = $conn->query("SELECT * FROM vendors ORDER BY id DESC");
?>

<div class="container mt-4">
    <h2 class="mb-4">📋 Vendor List</h2>
    <a href="add_vendor.php" class="btn btn-success mb-3">➕ Add Vendor</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Vendor Name</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact_person']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
