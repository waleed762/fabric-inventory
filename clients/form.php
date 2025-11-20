<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../inc/header.php';

$id = $_GET['id'] ?? null;
$name = $address = $contact = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    if (!empty($_POST['id'])) {
        $stmt = $conn->prepare("UPDATE clients SET name=?, address=?, contact=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $address, $contact, $_POST['id']);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO clients (name, address, contact) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $address, $contact);
        $stmt->execute();
        $stmt->close();
    }

    header('Location: list.php');
    exit;
}

if ($id) {
    $stmt = $conn->prepare("SELECT name, address, contact FROM clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($name, $address, $contact);
    $stmt->fetch();
    $stmt->close();
}
?>

<div class="content-box">
  <h2><?= $id ? 'Edit' : 'Add' ?> Client</h2>
  <form method="post" class="client-form">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

    <div class="mb-3">
      <label for="name" class="form-label">Name <span style="color:red;">*</span></label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
    </div>

    <div class="mb-3">
      <label for="address" class="form-label">Address</label>
      <input type="text" id="address" name="address" value="<?= htmlspecialchars($address) ?>">
    </div>

    <div class="mb-3">
      <label for="contact" class="form-label">Contact</label>
      <input type="text" id="contact" name="contact" value="<?= htmlspecialchars($contact) ?>">
    </div>

    <button type="submit" class="btn-save">Save</button>
  </form>
</div>

<style>
  body {
    background: #f5f6fa;
  }

  .content-box {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 30px auto;
  }

  .content-box h2 {
    margin-bottom: 20px;
    font-size: 1.5rem;
    text-align: center;
  }

  .client-form label {
    font-weight: 500;
    display: block;
    margin-bottom: 6px;
  }

  .client-form input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    font-size: 1rem;
    border: 1.5px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
  }

  .client-form input[type="text"]:focus {
    border-color: #2c2c2c;
    outline: none;
  }

  .btn-save {
    background-color: #2c2c2c;
    color: #fff;
    padding: 12px 28px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: block;
    margin: 0 auto;
  }

  .btn-save:hover {
    background-color: #444;
  }

  /* Tablet */
  @media (max-width: 768px) {
    .content-box {
      max-width: 90%;
      padding: 20px;
    }
    .content-box h2 {
      font-size: 1.25rem;
    }
    .btn-save {
      width: 100%;
    }
  }

  /* Mobile */
  @media (max-width: 480px) {
    .content-box {
      padding: 15px;
    }
    .client-form label {
      font-size: 0.9rem;
    }
    .client-form input[type="text"] {
      font-size: 0.9rem;
      padding: 8px 10px;
    }
    .btn-save {
      font-size: 0.9rem;
      padding: 10px;
    }
  }
</style>

<?php include __DIR__ . '/../inc/footer.php'; ?>
