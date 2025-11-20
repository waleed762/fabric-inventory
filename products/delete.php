<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Exceptions enable karo
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        header("Location: products.php?msg=deleted");
        exit;
    } catch (mysqli_sql_exception $e) {
        $errorMessage = urlencode("This product is linked with invoice items. Delete those first.");
        header("Location: products.php?error={$errorMessage}");
        exit;
    }
}
?>
