<?php
// invoices/create.php (sales)
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location:/fabric-inventory/auth/login.php");
    exit;
}

// Fetch customers and products
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name");
$products_all = $conn->query("SELECT id, name FROM products ORDER BY name");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate unique invoice number
    function generateInvoiceNo($conn) {
        do {
            $invoice_no = 'INV' . strtoupper(uniqid());
            $check = $conn->query("SELECT 1 FROM invoices WHERE invoice_no = '$invoice_no'");
        } while ($check && $check->num_rows > 0);
        return $invoice_no;
    }

    $invoice_no   = generateInvoiceNo($conn);
    $customer_id  = intval($_POST['customer_id']) ?: null;
    $invoice_date = $conn->real_escape_string($_POST['invoice_date']);
    $items        = json_decode($_POST['items'], true);

    // Calculate total
    $total = 0;
    foreach ($items as $it) {
        $total += floatval($it['quantity']) * floatval($it['unit_price']);
    }

    // Stock check
    foreach ($items as $it) {
        $pid = intval($it['product_id']);
        $want = floatval($it['quantity']);
        $r = $conn->query("
            SELECT 
                COALESCE(SUM(CASE WHEN movement_type='IN' THEN quantity ELSE 0 END), 0) AS total_in,
                COALESCE(SUM(CASE WHEN movement_type='OUT' THEN quantity ELSE 0 END), 0) AS total_out
            FROM inventory WHERE product_id={$pid}
        ")->fetch_assoc();
        $balance = floatval($r['total_in']) - floatval($r['total_out']);
        if ($want > $balance) {
            $prodName = $conn->query("SELECT name FROM products WHERE id=$pid")->fetch_assoc()['name'] ?? 'Unknown';
            $error = "Insufficient stock for product: {$prodName}. Available: {$balance}, requested: {$want}";
            break;
        }
    }

    if (!$error) {
        // Insert invoice
        $sql = "INSERT INTO invoices (invoice_no, customer_id, invoice_date, total_amount, type)
                VALUES ('{$invoice_no}', " . ($customer_id ? $customer_id : 'NULL') . ", '{$invoice_date}', {$total}, 'sale')";
        if (!$conn->query($sql)) {
            $error = "Database error: " . $conn->error;
        } else {
            $invoice_id = $conn->insert_id;

            foreach ($items as $it) {
                $pid = intval($it['product_id']);
                $qty = floatval($it['quantity']);
                $unit_price = floatval($it['unit_price']);
                $line_total = $qty * $unit_price;

                // Save invoice item
                $sql_items = "INSERT INTO invoice_items (invoice_id, product_id, quantity, unit_price, total_price)
                              VALUES ($invoice_id, $pid, $qty, $unit_price, $line_total)";
                if (!$conn->query($sql_items)) {
                    $error = "Database error (invoice_items): " . $conn->error;
                    break;
                }

                // Inventory OUT
                $remarks = "Sale #{$invoice_no}";
                $sql_inventory = "INSERT INTO inventory (product_id, movement_type, quantity, reference_id, remarks, created_at)
                                  VALUES ($pid, 'OUT', $qty, $invoice_id, '{$remarks}', '{$invoice_date}')";
                if (!$conn->query($sql_inventory)) {
                    $error = "Database error (inventory): " . $conn->error;
                    break;
                }
            }

            // ✅ Insert into customer ledger (debit entry)
 if (!$error && $customer_id) {
    $desc = "Sales Invoice"; // simple text instead of invoice no
    $sql_ledger = "
        INSERT INTO customers_ledger (customer_id, invoice_no, amount, type, date, description, created_at)
        VALUES ($customer_id, '{$invoice_no}', {$total}, 'debit', '{$invoice_date}', '{$desc}', NOW())
    ";

    if (!$conn->query($sql_ledger)) {
        $error = "Database error (ledger): " . $conn->error;
    }
}

            if (!$error) {
                header("Location: /fabric-inventory/invoices/list.php?success=1");
                exit;
            }
        }
    }
}

include __DIR__ . '/../inc/header.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">Create Sales Invoice</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form id="invoiceForm" method="post" class="card p-3 shadow-sm">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Invoice No</label>
                <input type="text" class="form-control" value="Auto-generated on save" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select">
                    <option value="">--select--</option>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Invoice Date</label>
                <input type="date" name="invoice_date" value="<?= date('Y-m-d') ?>" class="form-control" required>
            </div>
        </div>

        <h5 class="mt-3">Items</h5>
        <div class="table-responsive">
            <table id="items_table" class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <button type="button" id="addRow" class="btn btn-secondary btn-sm mb-3">+ Add Item</button>

        <input type="hidden" name="items" id="itemsInput">
        <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Invoice</button>
        </div>
    </form>
</div>

<script>
const products = <?= json_encode($products_all->fetch_all(MYSQLI_ASSOC)) ?>;
document.getElementById('addRow').addEventListener('click', addRow);

function addRow() {
    const tbody = document.querySelector('#items_table tbody');
    const tr = document.createElement('tr');

    const td1 = document.createElement('td');
    const sel = document.createElement('select');
    sel.className = 'form-select';
    sel.innerHTML = '<option value="">--select--</option>';
    products.forEach(p => {
        const o = document.createElement('option');
        o.value = p.id;
        o.text = p.name;
        sel.appendChild(o);
    });
    td1.appendChild(sel);

    const td2 = document.createElement('td');
    const q = document.createElement('input');
    q.type = 'number';
    q.step = '0.01';
    q.value = '1';
    q.className = 'form-control';
    td2.appendChild(q);

    const td3 = document.createElement('td');
    const up = document.createElement('input');
    up.type = 'number';
    up.step = '0.01';
    up.value = '0';
    up.className = 'form-control';
    td3.appendChild(up);

    const td4 = document.createElement('td');
    td4.textContent = '0.00';

    const td5 = document.createElement('td');
    const rm = document.createElement('button');
    rm.type = 'button';
    rm.textContent = 'Remove';
    rm.className = 'btn btn-danger btn-sm';
    rm.addEventListener('click', () => tr.remove());
    td5.appendChild(rm);

    [q, up].forEach(i => i.addEventListener('input', () => {
        td4.textContent = ((parseFloat(q.value) || 0) * (parseFloat(up.value) || 0)).toFixed(2);
    }));

    tr.append(td1, td2, td3, td4, td5);
    tbody.appendChild(tr);
}

document.getElementById('invoiceForm').addEventListener('submit', function (e) {
    const rows = document.querySelectorAll('#items_table tbody tr');
    const items = [];
    rows.forEach(r => {
        const pid = r.querySelector('td:nth-child(1) select').value;
        const qty = r.querySelector('td:nth-child(2) input').value;
        const up = r.querySelector('td:nth-child(3) input').value;
        if (pid && parseFloat(qty) > 0) {
            items.push({ product_id: pid, quantity: qty, unit_price: up });
        }
    });
    if (items.length === 0) {
        alert('Add items');
        e.preventDefault();
        return false;
    }
    document.getElementById('itemsInput').value = JSON.stringify(items);
});
</script>

<?php include __DIR__ . '/../inc/footer.php'; ?>
