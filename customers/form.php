<?php
// Start output buffering at the very top
ob_start();

require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location:/fabric-inventory/auth/login.php");
    exit;
}
include __DIR__ . '/../inc/header.php';

$id = intval($_GET['id'] ?? 0);
$name = '';
$address = '';
$ntn = '';
$st_no = '';
$is_customer = 'Yes';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $ntn = trim($_POST['ntn']);
    $st_no = trim($_POST['st_no']);
    $is_customer = isset($_POST['is_customer']) ? 'Yes' : 'N';

    if ($name === '') {
        die("Customer name is required.");
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE customers SET name=?, address=?, ntn=?, st_no=?, is_customer=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $address, $ntn, $st_no, $is_customer, $id);
        if (!$stmt->execute()) die("Update Error: " . $stmt->error);
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO customers (name, address, ntn, st_no, is_customer) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $address, $ntn, $st_no, $is_customer);
        if (!$stmt->execute()) die("Insert Error: " . $stmt->error);
        $stmt->close();
    }

    header("Location: list.php");
    exit;
}

if ($id > 0) {
    $stmt = $conn->prepare("SELECT name, address, ntn, st_no, is_customer FROM customers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($r) {
        $name = $r['name'];
        $address = $r['address'];
        $ntn = $r['ntn'];
        $st_no = $r['st_no'];
        $is_customer = $r['is_customer'];
    }
}
?>

<div class="content-box">
    <h2><?= $id ? 'Edit' : 'Add' ?> Customer</h2>
    <form method="post" class="customer-form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <label for="name">Name <span style="color:red;">*</span></label><br>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required><br><br>

        <label for="address">Address</label><br>
        <textarea id="address" name="address"><?= htmlspecialchars($address) ?></textarea><br><br>

        <label for="ntn">NTN</label><br>
        <input type="text" id="ntn" name="ntn" value="<?= htmlspecialchars($ntn) ?>"><br><br>

        <label for="st_no">ST No</label><br>
        <input type="text" id="st_no" name="st_no" value="<?= htmlspecialchars($st_no) ?>"><br><br>

        <label class="checkbox-container">
            <input type="checkbox" name="is_customer" value="Yes" <?= $is_customer === 'Yes' ? 'checked' : '' ?>>
            <span class="checkmark"></span>
            Is Customer
        </label><br><br>

        <button type="submit" class="btn-save">Save</button>
    </form>
</div>

<style>
    /* Container box */
    .content-box {
        margin: 30px auto;
        max-width: 600px;
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    /* Inputs & textarea */
    .customer-form input[type="text"],
    .customer-form textarea {
        width: 100%;
        padding: 10px 12px;
        font-size: 16px;
        border: 1.5px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
        transition: border-color 0.3s ease;
        font-family: Arial, sans-serif;
    }
    .customer-form input[type="text"]:focus,
    .customer-form textarea:focus {
        border-color: #2c2c2c;
        outline: none;
    }
    .customer-form textarea {
        resize: vertical;
        min-height: 80px;
    }

    /* Save button */
    .btn-save {
        background-color: #2c2c2c;
        color: #fff;
        padding: 12px 28px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .btn-save:hover {
        background-color: #444;
    }

    /* Checkbox styling */
    .checkbox-container {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        font-size: 15px;
        position: relative;
        padding-left: 30px;
        user-select: none;
        font-family: Arial, sans-serif;
    }
    .checkbox-container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }
    .checkmark {
        position: absolute;
        left: 0;
        top: 0;
        height: 20px;
        width: 20px;
        background-color: #f1f1f1;
        border: 2px solid #2c2c2c;
        border-radius: 4px;
        transition: 0.3s;
    }
    .checkbox-container:hover input ~ .checkmark {
        background-color: #e6e6e6;
    }
    .checkbox-container input:checked ~ .checkmark {
        background-color: #2c2c2c;
        border-color: #2c2c2c;
    }
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }
    .checkbox-container input:checked ~ .checkmark:after {
        display: block;
    }
    .checkbox-container .checkmark:after {
        left: 6px;
        top: 2px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* Responsive styles for smaller screens */
    @media (max-width: 768px) {
        .content-box {
            margin: 20px;
            padding: 20px;
            max-width: 100%;
        }
        .customer-form input[type="text"],
        .customer-form textarea {
            font-size: 15px;
            padding: 10px;
        }
        .btn-save {
            width: 100%;
            padding: 12px;
            font-size: 15px;
        }
    }

    /* Further adjustments for very small screens */
    @media (max-width: 480px) {
        .content-box {
            margin: 15px;
            padding: 15px;
        }
        .customer-form label {
            font-size: 14px;
        }
        .btn-save {
            font-size: 14px;
            padding: 10px;
        }
    }
</style>

<?php include __DIR__ . '/../inc/footer.php'; ?>