<?php
// purchases/create.php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: /fabric-inventory/auth/login.php"); exit; }
include __DIR__ . '/../inc/header.php';

$clients = $conn->query("SELECT id,name FROM clients ORDER BY name");
$products = $conn->query("SELECT id,name FROM products ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $invoice_no = $conn->real_escape_string($_POST['invoice_no']);
    $client_id = intval($_POST['client_id']);
    $supplier_id = intval($_POST['supplier_id']) ?: null;
    $invoice_date = $conn->real_escape_string($_POST['invoice_date']);
    $items = json_decode($_POST['items'], true);
    $total = 0;
    foreach($items as $it) $total += floatval($it['quantity']) * floatval($it['unit_price']);

    // insert invoice
    $conn->query("INSERT INTO invoices (invoice_no, client_id, customer_id, invoice_date, total_amount, type) VALUES ('{$invoice_no}', {$client_id}, ".($supplier_id ? $supplier_id : "NULL").", '{$invoice_date}', {$total}, 'purchase')");
    $invoice_id = $conn->insert_id;

    // insert items and inventory IN
    foreach($items as $it) {
        $pid = intval($it['product_id']);
        $qty = floatval($it['quantity']);
        $unit_price = floatval($it['unit_price']);
        $line_total = $qty * $unit_price;
        // get uom/color/category
        $p = $conn->query("SELECT uom_id,color_id,category_id FROM products WHERE id=$pid")->fetch_assoc();
        $uom_id = $p['uom_id'] ?: "NULL";
        $color_id = $p['color_id'] ?: "NULL";
        $category_id = $p['category_id'] ?: "NULL";
        $conn->query("INSERT INTO invoice_items (invoice_id,product_id,uom_id,color_id,category_id,quantity,unit_price,total_price) VALUES ($invoice_id,$pid,".($uom_id==='NULL'?'NULL':$uom_id).",".($color_id==='NULL'?'NULL':$color_id).",".($category_id==='NULL'?'NULL':$category_id).",$qty,$unit_price,$line_total)");
        // inventory IN
        $remarks = "Purchase #{$invoice_no}";
        $conn->query("INSERT INTO inventory (product_id,date,type,quantity,reference_id,remarks) VALUES ($pid,'{$invoice_date}','IN',$qty,$invoice_id,'{$remarks}')");
    }

    header("Location: /fabric-inventory/purchases/list.php"); exit;
}
?>

<div class="module">
  <h2>New Purchase (Stock IN)</h2>
  <form id="purchaseForm" method="post">
    <label>Invoice No</label>
    <input name="invoice_no" value="<?= 'PUR'.time() ?>" required>
    <label>Client</label>
    <select name="client_id" required>
      <option value="">--select client--</option>
      <?php while($c = $clients->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endwhile; ?>
    </select>
    <label>Supplier (optional)</label>
    <select name="supplier_id">
      <option value="">--select supplier--</option>
      <?php
        $supps = $conn->query("SELECT id,name FROM customers WHERE type='supplier' ORDER BY name");
        while($s = $supps->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
      <?php endwhile; ?>
    </select>
    <label>Date</label>
    <input type="date" name="invoice_date" value="<?= date('Y-m-d') ?>" required>

    <h3>Items</h3>
    <table id="items_table" class="table"><thead><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Total</th><th>Action</th></tr></thead><tbody></tbody></table>
    <button type="button" id="addRow">Add Item</button>

    <input type="hidden" name="items" id="itemsInput">
    <br><br>
    <button type="submit">Save Purchase</button>
  </form>
</div>

<script>
const products = <?= json_encode($products->fetch_all(MYSQLI_ASSOC)) ?>;
document.getElementById('addRow').addEventListener('click', addRow);
function addRow(){
  const tbody = document.querySelector('#items_table tbody'); const tr = document.createElement('tr');
  const sel = document.createElement('select'); sel.innerHTML = '<option value=\"\">--select--</option>'; products.forEach(p=>{const o=document.createElement('option'); o.value=p.id; o.text=p.name; sel.appendChild(o);});
  const td1=document.createElement('td'); td1.appendChild(sel);
  const q=document.createElement('input'); q.type='number'; q.step='0.01'; q.value='1'; const td2=document.createElement('td'); td2.appendChild(q);
  const up=document.createElement('input'); up.type='number'; up.step='0.01'; up.value='0'; const td3=document.createElement('td'); td3.appendChild(up);
  const td4=document.createElement('td'); td4.textContent='0.00';
  const rm=document.createElement('button'); rm.type='button'; rm.textContent='Remove'; rm.addEventListener('click',()=>tr.remove()); const td5=document.createElement('td'); td5.appendChild(rm);
  [q,up].forEach(i=>i.addEventListener('input',()=>{td4.textContent = ((parseFloat(q.value)||0)*(parseFloat(up.value)||0)).toFixed(2);})); tr.append(td1,td2,td3,td4,td5); tbody.appendChild(tr);
}
document.querySelector('form').addEventListener('submit', function(e){
  const rows = document.querySelectorAll('#items_table tbody tr'); const items=[]; rows.forEach(r=>{
    const pid = r.querySelector('td:nth-child(1) select').value;
    const qty = r.querySelector('td:nth-child(2) input').value;
    const up = r.querySelector('td:nth-child(3) input').value;
    if(pid && parseFloat(qty)>0) items.push({product_id:pid, quantity:qty, unit_price:up});
  });
  if(items.length===0){ alert('Add items'); e.preventDefault(); return false; }
  document.getElementById('itemsInput').value = JSON.stringify(items);
});
</script>

<?php include __DIR__ . '/../inc/footer.php'; ?>
