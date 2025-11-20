<?php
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fabric Inventory Dashboard</title>

<!-- Bootstrap & Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Sidebar Base */
.sidebar {
    width: 250px;
    background: #1e1e1e;
    color: #fff;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #444 #1e1e1e;
    transition: transform 0.3s ease;
    z-index: 2000;
}
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-thumb {
    background-color: #444;
    border-radius: 3px;
}

/* Sidebar Header */
.sidebar-header {
    text-align: center;
    padding: 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 18px;
    font-weight: 600;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* Sidebar Nav */
.sidebar nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
}
.sidebar nav ul li {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}
.sidebar nav ul li a {
    color: #ccc;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    font-size: 15px;
    transition: all 0.3s ease;
}
.sidebar nav ul li a:hover {
    background-color: #333;
    color: #fff;
    padding-left: 28px;
}
.sidebar nav ul li a.active {
    background: #444;
    font-weight: bold;
    color: #fff;
}
.sidebar i {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

/* Toggle button for mobile */
.menu-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    background: #1e1e1e;
    color: #fff;
    border: none;
    padding: 8px 10px;
    font-size: 18px;
    cursor: pointer;
    z-index: 2100;
    border-radius: 4px;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.active {
        transform: translateX(0);
    }
    .menu-toggle {
        display: block;
    }
}

/* Main Content */
.main {
    margin-left: 240px;
    padding: 90px 25px 25px;
    flex: 1;
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}
.card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.card i {
    font-size: 32px;
    color: #495057;
    margin-bottom: 12px;
}
.card h3 {
    font-size: 18px;
    margin-bottom: 8px;
    color: #212529;
}
.card p a {
    text-decoration: none;
    background: #495057;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 14px;
    display: inline-block;
    transition: background 0.3s;
}
.card p a:hover {
    background: #343a40;
}



/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        position: fixed;
        height: 100%;
    }
    .sidebar.active { transform: translateX(0); }
    .menu-toggle { display: block; }
    .header { left: 0; }
    .main { margin-left: 0; padding: 90px 15px 25px; }
}


/* Header */
.header {
    height: 60px;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    position: fixed;
    top: 0;
    left: 240px;
    right: 0;
    z-index: 100;
    transition: left 0.3s ease;
}
.header h1 {
    font-size: 1.2rem;
    margin: 0;
    font-weight: 500;
    color: #333;
}
.menu-toggle {
    display: none;
    background: #1f1f2e;
    color: #fff;
    border: none;
    padding: 8px 12px;
    font-size: 18px;
    cursor: pointer;
    border-radius: 5px;
}

</style>

</head>
<body>

<!-- Toggle Button -->
<button class="menu-toggle" onclick="document.querySelector('.sidebar').classList.toggle('active')">
    <i class="fa fa-bars"></i>
</button>

<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-box"></i> 
        <span>Fabric Inventory</span>
    </div>
    <nav>
        <ul>
            <li><a href="/fabric-inventory/dashboard/index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="/fabric-inventory/clients/list.php"><i class="fa-solid fa-building"></i> Clients</a></li>
            <li><a href="/fabric-inventory/customers/list.php"><i class="fa-solid fa-user"></i> Customers</a></li>
            
            <li><a href="/fabric-inventory/ledger/add_vendor.php"><i class="fa-solid fa-user-plus"></i> Add Vendor</a></li>
            <li><a href="/fabric-inventory/ledger/view_vendor.php"><i class="fa-solid fa-users"></i> View Vendors</a></li>

            <li><a href="/fabric-inventory/ledger/add_transaction.php"><i class="fa-solid fa-money-check-dollar"></i> Add Transaction</a></li>
            
            <li><a href="/fabric-inventory/ledger/customers.php"><i class="fa-solid fa-book-open"></i> Customer Ledger</a></li>
            <li><a href="/fabric-inventory/ledger/vendors.php"><i class="fa-solid fa-file-invoice-dollar"></i> Vendor Ledger</a></li>
            
            <li><a href="/fabric-inventory/customers/ledger.php"><i class="fa-solid fa-eye"></i> View Ledger</a></li>
            <li><a href="/fabric-inventory/customers/add_payment.php"><i class="fa-solid fa-credit-card"></i> Add Payment</a></li>
            <li><a href="/fabric-inventory/customers/add_invoice.php"><i class="fa-solid fa-file-circle-plus"></i> Add Invoice</a></li>
            <li><a href="/fabric-inventory/customers/ledger_pdf.php"><i class="fa-solid fa-file-pdf"></i> Export PDF</a></li>
            <li><a href="/fabric-inventory/customers/ledger_excel.php"><i class="fa-solid fa-file-excel"></i> Export Excel</a></li>
            
            <li><a href="/fabric-inventory/lookups/colors.php"><i class="fa-solid fa-palette"></i> Colors</a></li>
            <li><a href="/fabric-inventory/lookups/categories.php"><i class="fa-solid fa-tags"></i> Categories</a></li>
            <li><a href="/fabric-inventory/lookups/uom.php"><i class="fa-solid fa-ruler-combined"></i> UOM</a></li>
            
            <li><a href="/fabric-inventory/products/list.php"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="/fabric-inventory/invoices/list.php"><i class="fa-solid fa-file-invoice"></i> Invoices</a></li>
            <li><a href="/fabric-inventory/inventory/list.php"><i class="fa-solid fa-warehouse"></i> Inventory</a></li>
            <li><a href="/fabric-inventory/auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </nav>
</aside>

<!-- Header -->
<div class="header">
    <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('active')">
        <i class="fa fa-bars"></i>
    </button>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['name']); ?> 👋</h1>
    <div><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['name']); ?></div>
</div>

<!-- Main Content -->
<div class="main">
    <div class="cards">
        <div class="card">
            <i class="fa-solid fa-boxes-stacked"></i>
            <h3>Products</h3>
            <p><a href="/fabric-inventory/products/list.php">Manage Products</a></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-file-invoice"></i>
            <h3>Invoices</h3>
            <p><a href="/fabric-inventory/invoices/list.php">Manage Invoices</a></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-warehouse"></i>
            <h3>Inventory</h3>
            <p><a href="/fabric-inventory/inventory/list.php">View Stock</a></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-building"></i>
            <h3>Clients</h3>
            <p><a href="/fabric-inventory/clients/list.php">View Clients</a></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-user"></i>
            <h3>Customers</h3>
            <p><a href="/fabric-inventory/customers/list.php">View Customers</a></p>
        </div>
    </div>
</div>
<style>/* Footer */
/* Stick Footer to Bottom */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.main {
    flex: 1; /* Push footer to bottom */
}

/* Footer */
.site-footer {
    background: #343a40;
    color: #fff;
    padding: 15px 0;
    text-align: center;
    font-size: 0.9rem;
    margin-top: auto;
}
.site-footer a {
    color: #ffc107;
    text-decoration: none;
}
.site-footer a:hover { 
    text-decoration: underline; 
}

</style>

<footer class="site-footer">
     <p>&copy; <?= date('Y') ?> Fabric Inventory | Designed by <strong>M. Waleed Khan & Sohail Ali</strong></p>
            <p>
            📧 <a href="mailto:muhmmadwaleedkhan786@gmail.com">muhmmadwaleedkhan786@gmail.com</a> |
            📧 <a href="mailto:sohail.qazi@gmail.com">sohail.qazi@gmail.com</a> |
            📞 <a href="tel:+923303564801">+92 330 3564801</a>
              📞 <a href="tel:+92 317 0236304">+92 317 0236304</a>

        </p>

</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
