<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location:/fabric-inventory/auth/login.php");
    exit;
}
include __DIR__ . '/../inc/header.php';

// Fetch all customers
$result = $conn->query("SELECT * FROM customers ORDER BY name ASC");
?>

<style>
   /* Table container for responsiveness */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    max-width: 900px;
    margin: 20px auto;
    padding: 0 15px;
}

table {
    border-collapse: collapse;
    width: 100%;
    min-width: 600px;
    font-family: Arial, sans-serif;
}

table thead {
    background-color: #f5f5f5;
    color: #333;
    font-weight: bold;
}

table th, table td {
    padding: 10px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

table tbody tr:nth-child(even) {
    background-color: #fafafa;
}

table tbody tr:hover {
    background-color: #f0f0f0;
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 6px 14px;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.2s ease;
    white-space: nowrap;
}

.btn-add {
    background-color: #007bff;
    color: white;
    margin-bottom: 15px;
    padding: 8px 16px;
}

.btn-add:hover {
    background-color: #0056b3;
}

.btn-edit {
    background-color: #6c757d;
    color: white;
    margin-right: 5px;
}

.btn-edit:hover {
    background-color: #5a6268;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
}

.btn-delete:hover {
    background-color: #c82333;
}

/* Responsive styles */
@media (max-width: 768px) {
    table {
        min-width: 100%;
        font-size: 14px;
    }

    table th, table td {
        padding: 8px 10px;
    }

    .btn-add {
        width: 100%;
        text-align: center;
    }

    td:last-child {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .btn {
        flex: 1 1 auto;
        text-align: center;
    }
}

@media (max-width: 480px) {
    table {
        font-size: 13px;
    }

    table th, table td {
        padding: 6px 8px;
    }

    .btn {
        font-size: 12px;
        padding: 5px 10px;
    }
}

</style>

<div style="display: flex; align-items: center; justify-content: space-between; max-width: 900px; margin: 20px auto; padding: 0 15px;" class="btn-container">
    <a href="form.php" class="btn btn-add">+ Add New Customer</a>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>NTN</th>
                <th>ST No</th>
                <th>Type</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['ntn']) ?></td>
                    <td><?= htmlspecialchars($row['st_no']) ?></td>
                    <td><?= $row['is_customer'] === 'Yes' ? 'Customer' : 'Supplier' ?></td>
                    <td>
                        <a href="form.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this customer?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>