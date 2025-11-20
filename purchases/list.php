<?php
// purchases/list.php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) header("Location:/fabric-inventory/auth/login.php");
include __DIR__ . '/../inc/header.php';

$res = $conn->query("SELECT * FROM invoices WHERE type='purchase' ORDER BY invoice_date DESC, id DESC");
?>
<div class="module"><h2>Purchases</h2>
<table class="table"><thead><tr><th>ID</th><th>No</th><th>Date</th><th>Total</th><th>Action</th></tr></thead><tbody>
<?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['invoice_no']) ?></td>
    <td><?= htmlspecialchars($r['invoice_date']) ?></td>
    <td><?= number_format($r['total_amount'],2) ?></td>
    <td><a href="/fabric-inventory/invoices/view.php?id=<?= $r['id'] ?>" class="btn small">View</a></td>
  </tr>
<?php endwhile; ?>
</tbody></table>
</div>
<?php include __DIR__ . '/../inc/footer.php'; ?>
