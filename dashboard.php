<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/inc/sidebar.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /fabric-inventory/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fabric Inventory Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', Arial, sans-serif;
  background-color: #f4f6f9;
}

/* Sidebar */
.sidebar {
  width: 250px;
  background-color: #1e1e1e;
  color: #fff;
  height: 100vh;
  position: fixed;
  left: 0;
  top: 0;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease;
  z-index: 1000;
}

.sidebar-header {
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar nav ul {
  margin: 0;
  padding: 0;
}

.sidebar nav ul li {
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.sidebar nav ul li a {
  color: #ccc;
  text-decoration: none;
  padding: 12px 20px;
  display: block;
  transition: all 0.3s ease;
  font-size: 15px;
}

.sidebar nav ul li a:hover,
.sidebar nav ul li a.active {
  background-color: #333;
  color: #fff;
  padding-left: 28px;
}

/* Main content */
.main {
  margin-left: 250px;
  padding: 30px;
  min-height: 100vh;
  transition: margin-left 0.3s ease;
}

/* Mobile view */
@media (max-width: 992px) {
  .sidebar {
    transform: translateX(-100%);
  }
  .sidebar.active {
    transform: translateX(0);
  }
  .main {
    margin-left: 0;
  }
}
</style>
</head>
<body>

<!-- Mobile Toggle Button -->
<button class="btn btn-dark d-lg-none" id="menu-toggle" style="position: fixed; top: 10px; left: 10px; z-index: 1100;">
  ☰ Menu
</button>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header text-center py-4">
    <h5 class="text-white mb-0">Fabric Inventory</h5>
  </div>
  <nav>
    <ul class="list-unstyled">
      <li><a href="/fabric-inventory/dashboard/index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
      <li><a href="/fabric-inventory/clients/list.php"><i class="bi bi-people me-2"></i> Clients</a></li>
      <li><a href="/fabric-inventory/customers/list.php"><i class="bi bi-person-lines-fill me-2"></i> Customers</a></li>
          <li><a href="/fabric-inventory/customers/ledger.php" class="nav-link text-white ps-4">View Ledger</a></li>
                    <li><a href="/fabric-inventory/customers/add_payment.php" class="nav-link text-white ps-4">Add Payment</a></li>
                    <li><a href="/fabric-inventory/customers/add_invoice.php" class="nav-link text-white ps-4">Add Invoice</a></li>
                    <li><a href="/fabric-inventory/customers/ledger_pdf.php" class="nav-link text-white ps-4">Export PDF</a></li>
                    <li><a href="/fabric-inventory/customers/ledger_excel.php" class="nav-link text-white ps-4">Export Excel</a></li>


      <!-- 🔥 New Menu Items -->
      <li><a href="/fabric-inventory/ledger/customers.php"><i class="bi bi-journal-text me-2"></i> Customer Ledger</a></li>
      <li><a href="/fabric-inventory/ledger/vendors.php"><i class="bi bi-journal me-2"></i> Vendor Ledger</a></li>
      
      <li><a href="/fabric-inventory/lookups/colors.php"><i class="bi bi-palette me-2"></i> Colors</a></li>
      <li><a href="/fabric-inventory/lookups/categories.php"><i class="bi bi-tags me-2"></i> Categories</a></li>
      <li><a href="/fabric-inventory/lookups/uom.php"><i class="bi bi-rulers me-2"></i> UOM</a></li>
      <li><a href="/fabric-inventory/products/list.php"><i class="bi bi-box-seam me-2"></i> Products</a></li>
      <li><a href="/fabric-inventory/invoices/list.php"><i class="bi bi-receipt me-2"></i> Invoices</a></li>
      <li><a href="/fabric-inventory/inventory/list.php"><i class="bi bi-archive me-2"></i> Inventory</a></li>
    </ul>
  </nav>
  <form action="/fabric-inventory/auth/logout.php" method="post" class="p-3">
    <button type="submit" class="btn btn-danger w-100">Logout</button>
  </form>
</aside>

<!-- Main Content -->
<main class="main">
  <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h1>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-4 shadow-sm">
        <h3>Products</h3>
        <p><a class="btn btn-dark" href="/fabric-inventory/products/list.php">Manage Products</a></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 shadow-sm">
        <h3>Invoices</h3>
        <p><a class="btn btn-dark" href="/fabric-inventory/invoices/list.php">Manage Invoices</a></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 shadow-sm">
        <h3>Inventory</h3>
        <p><a class="btn btn-dark" href="/fabric-inventory/inventory/list.php">View Stock</a></p>
      </div>
    </div>
  </div>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("menu-toggle").addEventListener("click", function() {
  document.getElementById("sidebar").classList.toggle("active");
});
</script>
</body>
</html>
