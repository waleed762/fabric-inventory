<?php
ob_start();
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

include __DIR__ . '/../inc/header.php';

// Load lookup data
$cats = $conn->query("SELECT id, name FROM categories ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
$colors = $conn->query("SELECT id, name FROM colors ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
$uoms = $conn->query("SELECT id, name FROM uom ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

$id = intval($_GET['id'] ?? 0);

$name = '';
$color_id = $category_id = $uom_id = null;
$purchase_price = $sale_price = $initial_qty = 0;
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name']);
    $color_id = $_POST['color_id'] !== '' ? intval($_POST['color_id']) : null;
    $category_id = $_POST['category_id'] !== '' ? intval($_POST['category_id']) : null;
    $uom_id = $_POST['uom_id'] !== '' ? intval($_POST['uom_id']) : null;
    $purchase_price = floatval($_POST['purchase_price']);
    $sale_price = floatval($_POST['sale_price']);
    $initial_qty = floatval($_POST['initial_qty'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE products SET name=?, color_id=?, category_id=?, uom_id=?, purchase_price=?, sale_price=?, description=? WHERE id=?");
        $stmt->bind_param("siiiidsi", $name, $color_id, $category_id, $uom_id, $purchase_price, $sale_price, $description, $id);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, color_id, category_id, uom_id, purchase_price, sale_price, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiiids", $name, $color_id, $category_id, $uom_id, $purchase_price, $sale_price, $description);
        $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();

        if ($initial_qty > 0) {
            $notes = 'Initial stock on create';
            $stmt = $conn->prepare("INSERT INTO inventory (product_id, movement_type, quantity, remarks, created_at) VALUES (?, 'IN', ?, ?, NOW())");
            $stmt->bind_param("ids", $newId, $initial_qty, $notes);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: list.php");
    exit;
}

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($r) {
        $name = $r['name'];
        $color_id = $r['color_id'];
        $category_id = $r['category_id'];
        $uom_id = $r['uom_id'];
        $purchase_price = $r['purchase_price'] ?? 0;
        $sale_price = $r['sale_price'] ?? 0;
        $description = $r['description'] ?? '';
    }
}
ob_end_flush();
?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <?= $id ? 'Edit Product' : 'Add Product' ?>
        </div>
        <div class="card-body">
            <form method="post" novalidate>
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="color_id" class="form-label">Color</label>
                        <select id="color_id" name="color_id" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($colors as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $color_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select id="category_id" name="category_id" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $category_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="uom_id" class="form-label">UOM</label>
                        <select id="uom_id" name="uom_id" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($uoms as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $uom_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="purchase_price" class="form-label">Purchase Price</label>
                        <input type="number" step="0.01" id="purchase_price" name="purchase_price" class="form-control" value="<?= htmlspecialchars($purchase_price) ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="sale_price" class="form-label">Sale Price</label>
                        <input type="number" step="0.01" id="sale_price" name="sale_price" class="form-control" value="<?= htmlspecialchars($sale_price) ?>">
                    </div>
                    <?php if (!$id): ?>
                        <div class="col-md-4 mb-3">
                            <label for="initial_qty" class="form-label">Initial Stock</label>
                            <input type="number" step="0.01" id="initial_qty" name="initial_qty" class="form-control" value="0">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3"><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div class="d-flex justify-content-between flex-wrap">
                    <button type="submit" class="btn btn-dark mb-2">Save</button>
                    <a href="list.php" class="btn btn-outline-secondary mb-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@media (max-width: 576px) {
    .card {
        margin: 0 5px;
    }
}
</style>

<?php include __DIR__ . '/../inc/footer.php'; ?>
