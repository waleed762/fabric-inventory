<?php
require_once __DIR__ . '/../config/db.php';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteId = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Client</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
        <h4 class="text-danger text-center mb-3">Confirm Delete</h4>
        <p class="text-center">Are you sure you want to delete this client?</p>

        <form method="POST" class="d-flex flex-column align-items-center">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <div class="d-flex gap-2">
                <a href="list.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
