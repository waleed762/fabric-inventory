<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid customer ID.");
}

$id = intval($_GET['id']);

// Start transaction for data integrity
$conn->begin_transaction();

try {
    // Delete related invoice_items and inventory rows for each invoice
    $invoices = $conn->query("SELECT id FROM invoices WHERE customer_id = $id");
    while ($inv = $invoices->fetch_assoc()) {
        $invoice_id = $inv['id'];
        // Delete invoice items
        $conn->query("DELETE FROM invoice_items WHERE invoice_id = $invoice_id");
        // Delete inventory rows referencing this invoice (if reference_id is invoice id)
        $conn->query("DELETE FROM inventory WHERE reference_id = $invoice_id");
    }
    // Delete invoices
    $conn->query("DELETE FROM invoices WHERE customer_id = $id");

    // Now delete customer
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        throw new Exception("Customer delete failed: " . $stmt->error);
    }

    $conn->commit();
    header("Location: list.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Delete failed: " . $e->getMessage());
}
