<?php include("../templates/header.php"); ?>

<style>
.top-banner {
    background: #fff3d6;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 25px;
}

.top-banner h2 {
    margin: 0;
    font-size: 32px;
    font-weight: bold;
}

.top-banner span {
    color: #d60000;
}

.top-banner p {
    width: 75%;
    margin: auto;
    margin-top: 10px;
    color: #444;
    font-size: 15px;
}

/* Calculation Box */
.calc-box {
    width: 40%;
    margin: auto;
    background: #ffffff;
    padding: 35px;
    border-radius: 10px;
    border: 1px solid #cfdfff;
    box-shadow: 0px 0px 10px #eaf2ff;
}

.calc-title {
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* Toggle */
.toggle-switch {
    text-align: center;
    margin-bottom: 20px;
}

.toggle-option {
    padding: 8px 25px;
    background: #eee;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    margin-right: 10px;
    transition: 0.2s;
}

.toggle-option.active {
    background: #ffdd57;
    color: black;
    transform: scale(1.05);
}

/* Input Groups */
.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
}

input {
    width: 100%;
    padding: 10px;
    border: 1px solid #bcd7f2;
    border-radius: 6px;
    font-size: 15px;
}

/* Result Box */
.result-footer {
    background: #211d1e;
    padding: 14px 18px;
    border-radius: 8px;
    color: white;
    display: flex;
    justify-content: space-between;
    font-size: 16px;
    margin-top: 20px;
}

/* Reset Button */
.reset-button {
    margin-top: 20px;
    padding: 10px 20px;
    background: #4a6fa5;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    font-weight: bold;
    width: 100%;
}
</style>

<div class="top-banner">
    <h2 style="color:black;">Calculate <span>Average Inventory</span> for your business</h2>
    <p>Calculate average inventory based on beginning and ending inventory levels over a specified period.</p>
</div>

<div class="calc-box">
    <div class="calc-title">Average Inventory Calculator</div>

    <div class="toggle-switch">
        <button class="toggle-option active" id="btnUnit" onclick="setMode('unit')">Unit</button>
        <button class="toggle-option" id="btnPrice" onclick="setMode('price')">Price</button>
    </div>

    <div>
        <div class="form-group">
            <label>Beginning Inventory</label>
            <input type="number" id="begInv" placeholder="0.00" oninput="calculate()">
        </div>

        <div class="form-group">
            <label>Ending Inventory</label>
            <input type="number" id="endInv" placeholder="0.00" oninput="calculate()">
        </div>

        <div class="form-group">
            <label>Number of Months</label>
            <input type="number" id="months" placeholder="1" oninput="calculate()">
        </div>

        <div class="result-footer">
            <span>Average Inventory</span>
            <span id="resultValue">0.00</span>
        </div>

        <button class="reset-button" onclick="resetCalc()">
            <i class="fas fa-rotate-left"></i> Reset Calculator
        </button>
    </div>

</div>

<script>
let currentMode = 'unit';

function setMode(mode) {
    currentMode = mode;

    document.getElementById("btnUnit").classList.remove("active");
    document.getElementById("btnPrice").classList.remove("active");

    if (mode === "unit") {
        document.getElementById("btnUnit").classList.add("active");
    } else {
        document.getElementById("btnPrice").classList.add("active");
    }

    calculate();
}

// CALCULATION
function calculate() {
    const beg = parseFloat(document.getElementById("begInv").value) || 0;
    const end = parseFloat(document.getElementById("endInv").value) || 0;
    const months = parseFloat(document.getElementById("months").value) || 1;

    const avg = (beg + end) / months;

    document.getElementById("resultValue").textContent = avg.toFixed(2);
}

// RESET
function resetCalc() {
    document.getElementById("begInv").value = "";
    document.getElementById("endInv").value = "";
    document.getElementById("months").value = "";
    document.getElementById("resultValue").textContent = "0.00";
}
</script>

<!-- AVERAGE INVENTORY INFORMATION SECTION START -->
<div style="width: 100%; background: #ffffff; padding: 40px 0;">

    <div style="width: 75%; margin: auto;">

        <h2 style="
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 40px;
        ">
            Here are some points to understand when calculating your business' average inventory:
        </h2>

        <!-- ROW 1 (Q1 & Q2) -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 40px;">

            <!-- POINT 1 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">1</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    <strong>What is average inventory?</strong><br>
                    Average inventory helps you determine the typical amount of stock you hold during
                    a specific time period. It provides a more stable view of inventory changes
                    compared to looking at one-month or end-of-period levels.
                </p>
            </div>

            <!-- POINT 2 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">2</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    <strong>Why is average inventory important?</strong><br>
                    It helps businesses avoid misleading conclusions that happen when inventory spikes
                    or drops temporarily. It gives a clearer picture of stock levels throughout the year.
                </p>
            </div>

        </div>

        <!-- ROW 2 (Q3 & Q4) -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 40px;">

            <!-- POINT 3 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">3</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    <strong>How does average inventory affect cash flow?</strong><br>
                    Higher average inventory means more money is tied up in unsold products.
                    Lower average inventory means more available cash — but too low may risk stockouts.
                </p>
            </div>

            <!-- POINT 4 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">4</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    <strong>What does a high average inventory indicate?</strong><br>
                    It may signal overordering, slow-moving products, or poor demand forecasting,
                    which leads to increased holding costs and wasted storage space.
                </p>
            </div>

        </div>

        <!-- ROW 3 (Q5 only) -->
        <div style="display: flex; justify-content: flex-start;">

            <!-- POINT 5 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">5</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    <strong>What does a low average inventory indicate?</strong><br>
                    This can mean strong sales, efficient ordering, or fast turnovers — 
                    but if too low, it can also lead to out-of-stock issues and missed revenue.
                </p>
            </div>

        </div>

    </div>

</div>
<!-- AVERAGE INVENTORY INFORMATION SECTION END -->


<?php include("../templates/footer.php"); ?>
