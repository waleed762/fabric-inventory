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
        $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        header("Location: list.php?msg=deleted");
        exit;

    } catch (mysqli_sql_exception $e) {
        // Agar foreign key ya koi bhi SQL error aati hai
        $error = urlencode("Cannot delete this record because it is linked with other data.");
        header("Location: list.php?error=$error");
        exit;
    }
}
?>
