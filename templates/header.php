<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Tools</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f9ff;
    }

    /* Sidebar */

    .sidebar {
    width: 250px;
    height: 100vh;
    padding: 25px 20px;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    transition: width 0.3s ease, padding 0.3s ease;
    background: linear-gradient(135deg, #0066cc, #00bfff 100%)
}

.sidebar.collapsed {
    width: 0;
    padding: 0;
    overflow: hidden;
}

#toggle-btn {
    transition: all 0.3s ease;
}

.sidebar.collapsed #toggle-btn {
    position: fixed;
    left: 15px;
    top: 25px;
    z-index: 2000;
    background: #0876eb !important; 
    border: 2px solid white;
    border-radius: 8px;
    padding: 8px 10px;
    color: white !important;
    box-shadow: 0 0 10px rgba(0,0,0,0.4); 
    cursor: pointer;
}

    .sidebar h3 {
    margin: 0 0 10px 0;
    font-size: 22px;
    font-weight: bold;
    text-align: center;
}

.sidebar-divider {
    width: 100%;
    height: 2px;
    background: rgba(255,255,255,0.4); 
    margin: 20px 0 20px 0; 
    border-radius: 10px;
}

    .sidebar a {
    display: block;
    text-decoration: none;
    color: white;
    padding: 12px 10px;
    margin: 6px 0;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 15px;
    background: rgba(255,255,255,0.10);
}

.sidebar a:hover,
.sidebar a.active {
    background: rgba(255,255,255,0.25); 
    color: #ffffff;                     
    font-weight: bold;
    backdrop-filter: blur(4px);         
}


    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.25); 
    color: #ffffff; 
    backdrop-filter: blur(4px);
    transition: 0.3s ease;
    }

    /* ACTIVE PAGE EFFECT */
    .sidebar a.active {
        background: white;
        color: #010e15;
        font-weight: bold;
    }

    .sidebar a i {
        width: 20px;
        text-align: center;
    }

    /* MAIN CONTENT AREA */
    .content {
        margin-left: 270px;
        padding: 30px;
        min-height: 100vh;
        background: #f4f9ff;
        transition: margin-left 0.3s ease;
    }

    .content.expanded {
        margin-left: 20px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggle-btn');
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.content');

    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('expanded');
    });
});
</script>

</head>
<body>

<?php  
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <h3 style="display: flex; align-items: center; justify-content:center; gap: 10px;">
    <button id="toggle-btn" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer; margin-right: 10px;">
        <i class="fa-solid fa-bars"></i>
    </button>
    <i class="fa-solid fa-boxes-stacked"></i>
    <span style="white-space: nowrap;">Inventory Tools</span>
</h3>

    <div class="sidebar-divider"></div> <!-- ADD THIS LINE -->


    <a href="/inventory_tools/tools/sku_generator.php"
       class="<?php echo ($current_page=='sku_generator.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-barcode"></i>  SKU Generator
    </a>

    <a href="/inventory_tools/tools/purchase_order.php"
       class="<?php echo ($current_page=='purchase_order.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-file-invoice"></i>  Purchase Order
    </a>

    <a href="/inventory_tools/tools/reorder_point.php"
       class="<?php echo ($current_page=='reorder_point.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-rotate"></i>  Reorder Point
    </a>

    <a href="/inventory_tools/tools/economic_order.php"
       class="<?php echo ($current_page=='economic_order.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-calculator"></i>  EOQ Calculator
    </a>

    <a href="/inventory_tools/tools/break_even.php"
       class="<?php echo ($current_page=='break_even.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-chart-line"></i>  Break-even
    </a>

    <a href="/inventory_tools/tools/average_calculator.php"
       class="<?php echo ($current_page=='average_calculator.php') ? 'active' : ''; ?>">
       <i class="fa-solid fa-chart-simple"></i> Average Calculator
    </a>
    
    <a href="/inventory_tools/tools/barcode_generator.php"
   class="<?php echo ($current_page=='barcode_generator.php') ? 'active' : ''; ?>">
   <i class="fa-solid fa-qrcode"></i> Barcode Generator

</a>

 <a href="/inventory_tools/tools/inventory_turnover.php"
   class="<?php echo ($current_page=='inventory_turnover.php') ? 'active' : ''; ?>">
   <i class="fa-solid fa-arrows-rotate"></i> Inventory Turnover

</a>
 
<a href="/inventory_tools/tools/wholsesale_price_calculator.php"
   class="<?php echo ($current_page=='wholsesale_price_calculator.php') ? 'active' : ''; ?>">
  <i class="fa-solid fa-tags"></i> Wholesale Price Calculator

</a>

<a href="/inventory_tools/tools/shipping_label_generator.php"
   class="<?php echo ($current_page=='shipping_label_generator.php') ? 'active' : ''; ?>">
  <i class="fa-solid fa-truck-fast"></i> Shipping Label Generator

</a>

<a href="/inventory_tools/tools/packing_slip_generator.php"
   class="<?php echo ($current_page=='packing_slip_generator.php') ? 'active' : ''; ?>">
<i class="fa-solid fa-box"></i> Packing Slip Generator

</a>

</div>

<!-- MAIN CONTENT START -->
<div class="content">
