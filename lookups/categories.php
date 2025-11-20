<?php
// lookups/categories.php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

$id = $_GET['id'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    if (!empty($_POST['id'])) {
        $conn->query("UPDATE categories SET name='$name' WHERE id=" . intval($_POST['id']));
    } else {
        $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    }
    header("Location: categories.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);

    // Check if category is used in products
    $check = $conn->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $check->bind_param("i", $deleteId);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        echo "<script>
                alert('❌ This category is being used in {$count} product(s) and cannot be deleted.');
                window.location.href = 'categories.php';
              </script>";
        exit;
    }

    // Safe to delete
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();

    echo "<script>
            alert('✅ Category deleted successfully.');
            window.location.href = 'categories.php';
          </script>";
    exit;
}

// Fetch all
$rows = $conn->query("SELECT * FROM categories ORDER BY id DESC");

// Edit mode
$editName = '';
if ($id) {
    $r = $conn->query("SELECT * FROM categories WHERE id=" . intval($id))->fetch_assoc();
    $editName = $r['name'] ?? '';
}

include __DIR__ . '/../inc/header.php';
?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">Categories</h2>

    <!-- Form Card -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <?= $id ? 'Edit Category' : 'Add Category' ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <div class="col-md-8">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editName) ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <?= $id ? 'Update' : 'Add' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">All Categories</div>
        <div class="card-body table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Name</th>
                        <th style="width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows->num_rows > 0): ?>
                        <?php while($row = $rows->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <a href="categories.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="categories.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No categories found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .container {
        max-width: 900px;
    }
    @media (max-width: 768px) {
        .card-body .row {
            flex-direction: column;
        }
        .col-md-8, .col-md-4 {
            width: 100%;
        }
    }
</style>

<?php include __DIR__ . '/../inc/footer.php'; ?>
