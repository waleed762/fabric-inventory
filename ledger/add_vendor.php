<?php
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';

// Form submit hone par data insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO vendors (name, contact_person, phone, email, address, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $name, $contact_person, $phone, $email, $address);

        if ($stmt->execute()) {
            $success = "Vendor added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Vendor name is required.";
    }
}
?>

<div class="container mt-4">
    <h2>Add Vendor</h2>

    <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Vendor Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contact Person</label>
            <input type="text" name="contact_person" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Vendor</button>
    </form>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
