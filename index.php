<?php include("templates/header.php"); ?>

<style>
/* ========== DASHBOARD STYLES ========== */

.dashboard-hero {
    background: linear-gradient(135deg, #0066cc, #00bfff);
    padding: 40px 35px;
    border-radius: 14px;
    color: white;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-hero h1 {
    font-size: 30px;
    margin: 0 0 8px 0;
    color: white;
}

.dashboard-hero p {
    margin: 0;
    font-size: 15px;
    opacity: 0.9;
    max-width: 500px;
    line-height: 1.6;
}

.hero-stats {
    display: flex;
    gap: 20px;
}

.hero-stat-box {
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(6px);
    padding: 18px 28px;
    border-radius: 12px;
    text-align: center;
    min-width: 100px;
}

.hero-stat-box .stat-num {
    font-size: 32px;
    font-weight: 700;
    display: block;
}

.hero-stat-box .stat-label {
    font-size: 12px;
    opacity: 0.85;
    margin-top: 4px;
    display: block;
}

/* ---- STAT CARDS ROW ---- */
.stat-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 22px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.stat-card .stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
    flex-shrink: 0;
}

.stat-card .stat-info h4 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #222;
}

.stat-card .stat-info span {
    font-size: 13px;
    color: #888;
}

/* ---- SECTION TITLES ---- */
.section-title {
    font-size: 20px;
    font-weight: 700;
    color: #222;
    margin: 0 0 18px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #0288d1;
}

/* ---- TOOL CARDS GRID ---- */
.tools-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.tool-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    border: 1px solid #eef3fa;
}

.tool-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-color: #0288d1;
}

.tool-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 12px;
}

.tool-card-icon {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
}

.tool-card-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #222;
}

.tool-card p {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
    margin: 0 0 15px 0;
    flex-grow: 1;
}

.tool-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.tool-badge {
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 600;
}

.badge-calculator { background: #e8f5e9; color: #2e7d32; }
.badge-generator { background: #fff3e0; color: #e65100; }
.badge-document { background: #e3f2fd; color: #1565c0; }

.tool-card-arrow {
    font-size: 14px;
    color: #0288d1;
    opacity: 0;
    transition: opacity 0.2s, transform 0.2s;
}

.tool-card:hover .tool-card-arrow {
    opacity: 1;
    transform: translateX(4px);
}

/* ---- BOTTOM ROW: QUICK TIPS + FORMULAS ---- */
.bottom-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.info-panel {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid #eef3fa;
}

.info-panel h3 {
    margin: 0 0 18px 0;
    font-size: 17px;
    font-weight: 700;
    color: #222;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-panel h3 i {
    color: #0288d1;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #f0f4f8;
}

.tip-item:last-child {
    border-bottom: none;
}

.tip-num {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e3f2fd;
    color: #0288d1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
}

.tip-text {
    font-size: 14px;
    color: #555;
    line-height: 1.5;
}

.tip-text strong {
    color: #222;
}

.formula-item {
    padding: 14px;
    background: #f8fafc;
    border-radius: 8px;
    margin-bottom: 12px;
    border-left: 3px solid #0288d1;
}

.formula-item:last-child {
    margin-bottom: 0;
}

.formula-item .f-name {
    font-size: 13px;
    font-weight: 700;
    color: #0288d1;
    margin-bottom: 4px;
}

.formula-item .f-eq {
    font-size: 14px;
    color: #333;
    font-family: 'Courier New', monospace;
}
</style>

<!-- ========== HERO BANNER ========== -->
<div class="dashboard-hero">
    <div>
        <h1>Inventory Tools Dashboard</h1>
        <p>Your all-in-one toolkit for inventory management. Generate SKUs, create purchase orders, calculate reorder points, and much more.</p>
    </div>
    <div class="hero-stats">
        <div class="hero-stat-box">
            <span class="stat-num">11</span>
            <span class="stat-label">Total Tools</span>
        </div>
        <div class="hero-stat-box">
            <span class="stat-num">5</span>
            <span class="stat-label">Calculators</span>
        </div>
        <div class="hero-stat-box">
            <span class="stat-num">4</span>
            <span class="stat-label">Generators</span>
        </div>
    </div>
</div>

<!-- ========== STAT CARDS ========== -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <i class="fa-solid fa-calculator"></i>
        </div>
        <div class="stat-info">
            <h4>5</h4>
            <span>Calculators</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
        </div>
        <div class="stat-info">
            <h4>4</h4>
            <span>Generators</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <i class="fa-solid fa-file-lines"></i>
        </div>
        <div class="stat-info">
            <h4>2</h4>
            <span>Documents</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="stat-info">
            <h4>Free</h4>
            <span>All Tools</span>
        </div>
    </div>
</div>

<!-- ========== CALCULATORS SECTION ========== -->
<h2 class="section-title"><i class="fa-solid fa-calculator"></i> Calculators</h2>

<div class="tools-grid">

    <!-- Reorder Point -->
    <a class="tool-card" href="/inventory_tools/tools/reorder_point.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #f7971e, #ffd200);">
                <i class="fa-solid fa-rotate"></i>
            </div>
            <h3>Reorder Point Calculator</h3>
        </div>
        <p>Calculate the optimal reorder point and safety stock to prevent stockouts and keep your inventory balanced.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- EOQ Calculator -->
    <a class="tool-card" href="/inventory_tools/tools/economic_order.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <h3>EOQ Calculator</h3>
        </div>
        <p>Determine the ideal Economic Order Quantity that minimizes your total inventory costs including holding and ordering.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Break-even -->
    <a class="tool-card" href="/inventory_tools/tools/break_even.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #e53935, #ff6f61);">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <h3>Break-Even Calculator</h3>
        </div>
        <p>Find out how many units you need to sell or the price needed to cover all your costs and start making profit.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Average Inventory -->
    <a class="tool-card" href="/inventory_tools/tools/average_calculator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                <i class="fa-solid fa-chart-simple"></i>
            </div>
            <h3>Average Inventory Calculator</h3>
        </div>
        <p>Calculate average inventory levels based on beginning and ending stock over a specified time period.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Inventory Turnover -->
    <a class="tool-card" href="/inventory_tools/tools/inventory_turnover.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #fc5c7d, #6a82fb);">
                <i class="fa-solid fa-arrows-rotate"></i>
            </div>
            <h3>Inventory Turnover Ratio</h3>
        </div>
        <p>Measure how many times your inventory is sold and replaced over a period. Compare with industry averages.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Wholesale Price -->
    <a class="tool-card" href="/inventory_tools/tools/wholsesale_price_calculator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #0575e6, #021b79);">
                <i class="fa-solid fa-tags"></i>
            </div>
            <h3>Wholesale Price Calculator</h3>
        </div>
        <p>Determine your wholesale price based on cost, overhead, admin charges and your desired profit margin.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-calculator">Calculator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

</div>

<!-- ========== GENERATORS SECTION ========== -->
<h2 class="section-title"><i class="fa-solid fa-wand-magic-sparkles"></i> Generators</h2>

<div class="tools-grid">

    <!-- SKU Generator -->
    <a class="tool-card" href="/inventory_tools/tools/sku_generator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                <i class="fa-solid fa-barcode"></i>
            </div>
            <h3>SKU Generator</h3>
        </div>
        <p>Generate clear, standardized SKU codes for your products instantly. Export as CSV for easy integration.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-generator">Generator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Barcode Generator -->
    <a class="tool-card" href="/inventory_tools/tools/barcode_generator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #ff9a9e, #fecfef);">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h3>Barcode Generator</h3>
        </div>
        <p>Generate EAN-13, UPC-A, Code-39, and ITF barcodes. Download as PNG or JPEG for printing and labeling.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-generator">Generator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Shipping Label Generator -->
    <a class="tool-card" href="/inventory_tools/tools/shipping_label_generator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <h3>Shipping Label Generator</h3>
        </div>
        <p>Create professional shipping labels with auto-generated barcodes, tracking IDs, and delivery details.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-generator">Generator</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

</div>

<!-- ========== DOCUMENTS SECTION ========== -->
<h2 class="section-title"><i class="fa-solid fa-file-lines"></i> Documents</h2>

<div class="tools-grid" style="grid-template-columns: repeat(2, 1fr);">

    <!-- Purchase Order -->
    <a class="tool-card" href="/inventory_tools/tools/purchase_order.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #a18cd1, #fbc2eb);">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <h3>Purchase Order Generator</h3>
        </div>
        <p>Create professional purchase orders with company details, vendor info, itemized lists, and export as PDF with your logo.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-document">Document</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

    <!-- Packing Slip -->
    <a class="tool-card" href="/inventory_tools/tools/packing_slip_generator.php">
        <div class="tool-card-header">
            <div class="tool-card-icon" style="background: linear-gradient(135deg, #ffecd2, #fcb69f);">
                <i class="fa-solid fa-box"></i>
            </div>
            <h3>Packing Slip Generator</h3>
        </div>
        <p>Generate detailed packing slips with item descriptions, order quantities, ship quantities, and download as PDF.</p>
        <div class="tool-card-footer">
            <span class="tool-badge badge-document">Document</span>
            <span class="tool-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </a>

</div>

<!-- ========== BOTTOM ROW: TIPS + FORMULAS ========== -->
<div class="bottom-row">

    <!-- Quick Tips -->
    <div class="info-panel">
        <h3><i class="fa-solid fa-lightbulb"></i> Inventory Management Tips</h3>

        <div class="tip-item">
            <div class="tip-num">1</div>
            <div class="tip-text"><strong>Set Reorder Points:</strong> Never run out of stock by calculating safety stock and reorder thresholds for every product.</div>
        </div>

        <div class="tip-item">
            <div class="tip-num">2</div>
            <div class="tip-text"><strong>Use SKU Codes:</strong> Standardized SKU codes make searching, tracking, and reporting significantly faster.</div>
        </div>

        <div class="tip-item">
            <div class="tip-num">3</div>
            <div class="tip-text"><strong>Track Turnover Ratio:</strong> A healthy turnover ratio indicates you're not overstocking or understocking products.</div>
        </div>

        <div class="tip-item">
            <div class="tip-num">4</div>
            <div class="tip-text"><strong>Know Your Break-Even:</strong> Understanding your break-even point helps you set the right prices and sales targets.</div>
        </div>

        <div class="tip-item">
            <div class="tip-num">5</div>
            <div class="tip-text"><strong>Optimize Order Quantity:</strong> Use EOQ to find the sweet spot between ordering too much and too little.</div>
        </div>
    </div>

    <!-- Key Formulas -->
    <div class="info-panel">
        <h3><i class="fa-solid fa-square-root-variable"></i> Key Inventory Formulas</h3>

        <div class="formula-item">
            <div class="f-name">Reorder Point (ROP)</div>
            <div class="f-eq">ROP = (Avg Daily Usage x Lead Time) + Safety Stock</div>
        </div>

        <div class="formula-item">
            <div class="f-name">Safety Stock</div>
            <div class="f-eq">SS = (Max Daily Usage - Avg Daily Usage) x Lead Time</div>
        </div>

        <div class="formula-item">
            <div class="f-name">Economic Order Quantity (EOQ)</div>
            <div class="f-eq">EOQ = sqrt(2 x Demand x Order Cost / Holding Cost)</div>
        </div>

        <div class="formula-item">
            <div class="f-name">Break-Even Point (Units)</div>
            <div class="f-eq">BEP = Fixed Cost / (Price per Unit - Variable Cost)</div>
        </div>

        <div class="formula-item">
            <div class="f-name">Inventory Turnover Ratio</div>
            <div class="f-eq">ITR = COGS / Average Inventory</div>
        </div>

        <div class="formula-item">
            <div class="f-name">Wholesale Price</div>
            <div class="f-eq">WP = Total Cost Price x (1 - Profit Margin %)</div>
        </div>
    </div>

</div>

<?php include("templates/footer.php"); ?>
