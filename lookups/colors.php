<?php
ob_start();
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: /fabric-inventory/auth/login.php"); exit; }
include __DIR__ . '/../inc/header.php';
// Handle Add/Update Color
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $color_name = trim($_POST['color_name']);
    $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($color_name !== '') {
        if ($id > 0) {
            // Update color
            $stmt = $conn->prepare("UPDATE colors SET name = ? WHERE id = ?");
            $stmt->bind_param("si", $color_name, $id);
            $stmt->execute();
        } else {
            // Insert new color
            $stmt = $conn->prepare("INSERT INTO colors (name) VALUES (?)");
            $stmt->bind_param("s", $color_name);
            $stmt->execute();
        }
    }
    header("Location: colors.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];

    // Check if this color is used in products
    $check = $conn->prepare("SELECT COUNT(*) FROM products WHERE color_id = ?");
    $check->bind_param("i", $delete_id);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        echo "<script>
                alert('❌ This color is being used in {$count} product(s) and cannot be deleted.');
                window.location.href = 'colors.php';
              </script>";
        exit;
    }

    // Safe to delete
    $stmt = $conn->prepare("DELETE FROM colors WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    echo "<script>
            alert('✅ Color deleted successfully.');
            window.location.href = 'colors.php';
          </script>";
    exit;
}


// Handle Edit
$edit_color = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM colors WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_color = $result->fetch_assoc();
}
ob_end_flush();
// Fetch All Colors
$result = $conn->query("SELECT * FROM colors ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Colors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Colors</h2>

    <!-- Add/Edit Form -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $edit_color ? "Edit Color" : "Add Color" ?>
        </div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="id" value="<?= $edit_color['id'] ?? '' ?>">
                <div class="mb-3">
                    <label for="color_name" class="form-label">Color Name</label>
                    <input type="text" name="color_name" id="color_name" class="form-control" 
                           value="<?= htmlspecialchars($edit_color['name'] ?? '') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?= $edit_color ? "Update" : "Add" ?></button>
                <?php if ($edit_color): ?>
                    <a href="colors.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Colors List -->
    <div class="card">
        <div class="card-header">All Colors</div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th style="width: 150px;">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td>
                                <a href="colors.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="colors.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this color?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">No colors found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
