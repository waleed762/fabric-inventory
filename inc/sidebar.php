<!-- sidebar.php -->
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
</style>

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
