<?php include("../templates/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Turnover Ratio</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #ffffff;
    }

    /* TOP HEADING */
    .top-banner {
        background: #f4e3c3;
        padding: 55px 0;
        font-size: 32px;
        font-weight: 600;
        text-align: center;
    }

    .top-banner span {
        color: #c96a00;
    }

    /* MAIN CARD */
    .card {
        width: 60%;
        margin: 40px auto;
        background: white;
        border-radius: 8px;
        border-top: 10px solid #f6b300;
        box-shadow: 0 0 12px rgba(0,0,0,0.08);
        padding: 40px;
        position: relative;

        /* FIXED HEIGHT (IMPORTANT) */
        height: 200px;
        overflow: hidden;
    }

    /* PANEL (Switchable content) */
    .panel {
        position: absolute;
        top: 30px;
        left: 40px;
        right: 40px;
        bottom: 30px;
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .hidden {
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
    }
    .visible {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    /* INPUT PAGE */
    .input-row {
        display: flex;
        justify-content: space-between;
        margin-top: 25px;
    }

    input {
        width: 30%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    /* BUTTON */
    .btn {
        margin-top: 25px;
        background: #ff4646;
        color: white;
        padding: 10px 26px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }
    .btn:hover {
        background: #e01d1d;
    }

    /* RESULT LEFT SIDE */
    .ratio-value {
        font-size: 45px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
    }

    /* DROPDOWN FIX (SCROLL ENABLED INSIDE) */
    select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        overflow-y: auto !important;
    }

    select option {
        padding: 8px;
    }

    /* CUSTOM DROPDOWN */
    .dropdown-container {
        position: relative;
    }

    .dropdown-btn {
        width: 100%;
        height: 45px;
        padding: 8px 12px;
        font-size: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        background: white;
        cursor: pointer;
        text-align: left;
    }

    .dropdown-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ccc;
        border-top: none;
        max-height: 100px;
        overflow-y: auto;
        z-index: 10;
    }

    .dropdown-option {
        padding: 8px 12px;
        cursor: pointer;
    }

    .dropdown-option:hover {
        background: #f0f0f0;
    }

</style>
</head>

<body>

<div class="top-banner">
    <span>Inventory turnover ratio</span> Calculator
</div>

<div class="card">

    <!-- INPUT PANEL -->
    <div id="panel1" class="panel visible">
        <h2>Calculate your <span style="color:#d68b00;">Inventory</span> Turnover ratio here</h2>

        <div class="input-row">
            <input id="cogs" placeholder="Cost of Goods Sold">
            <input id="begin" placeholder="Beginning Inventory">
            <input id="end" placeholder="Ending Inventory">
        </div>

        <button class="btn" onclick="showResult()">Calculate</button>
    </div>

    <!-- RESULT PANEL -->
    <div id="panel2" class="panel hidden">

        <div style="display:flex; height:100%;">

            <!-- LEFT SIDE -->
            <div style="flex:1; padding-right:30px; text-align:center;">
                
                <h3>Your Inventory turnover ratio is</h3>

                <div class="ratio-value" id="ratioOut">0.00</div>

                <button class="btn" onclick="showInput()">Recalculate</button>
            </div>

            <!-- THIN LINE -->
            <div style="
                width:1px;
                background:#e0e0e0;
                margin: 0 25px;
            "></div>

            <!-- RIGHT SIDE -->
            <div style="flex:1; padding-left:30px;">
                
                <h3>Find out your industry average inventory turnover ratio</h3>

                <div class="dropdown-container">
                    <button class="dropdown-btn" id="industryBtn">Select Industry...</button>
                    <div class="dropdown-options" id="industryOptions" style="display: none;">
                        <div class="dropdown-option" data-value="4.5">Chemical manufacturing</div>
                        <div class="dropdown-option" data-value="3.2">Food processing</div>
                        <div class="dropdown-option" data-value="6.7">Retail business</div>
                        <div class="dropdown-option" data-value="7.5">Wholesale distribution</div>
                        <div class="dropdown-option" data-value="2.1">Construction services</div>
                        <div class="dropdown-option" data-value="3.9">Print media and newspaper</div>
                        <div class="dropdown-option" data-value="4.0">Laboratory instruments</div>
                        <div class="dropdown-option" data-value="2.7">Apparel manufacturing</div>
                        <div class="dropdown-option" data-value="5.8">Electronics distribution</div>
                        <div class="dropdown-option" data-value="3.1">Professional services</div>
                        <div class="dropdown-option" data-value="4.6">Consulting services</div>
                        <div class="dropdown-option" data-value="2.8">Automobile parts</div>
                        <div class="dropdown-option" data-value="6.9">E-commerce retail</div>
                        <div class="dropdown-option" data-value="7.2">Pharmaceutical wholesale</div>
                    </div>
                </div>

                <p id="industryOut" style="margin-top:15px; font-weight:bold;"></p>

            </div>

        </div>

    </div>

</div>

<script>

function showResult() {
    let cogs = parseFloat(document.getElementById('cogs').value);
    let begin = parseFloat(document.getElementById('begin').value);
    let end = parseFloat(document.getElementById('end').value);

    if (isNaN(cogs) || isNaN(begin) || isNaN(end)) {
        alert("Please enter valid values!");
        return;
    }

    let avg = (begin + end) / 2;
    let result = (cogs / avg).toFixed(2);

    document.getElementById('ratioOut').innerText = result;

    // Switch panels smoothly
    document.getElementById("panel1").classList.replace("visible", "hidden");
    document.getElementById("panel2").classList.replace("hidden", "visible");
}

function showInput() {
    document.getElementById("panel2").classList.replace("visible", "hidden");
    document.getElementById("panel1").classList.replace("hidden", "visible");
}

function industryAvg(val, text) {
    if (val === "Select Industry...") {
        document.getElementById("industryOut").innerHTML = "";
        return;
    }

    document.getElementById("industryOut").innerHTML =
        "Industry Average: <span style='color:#d95300;'>" + val + "</span>";
}

// Custom dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('industryBtn');
    const options = document.getElementById('industryOptions');
    const optionElements = options.querySelectorAll('.dropdown-option');

    btn.addEventListener('click', function() {
        options.style.display = options.style.display === 'none' ? 'block' : 'none';
    });

    optionElements.forEach(function(option) {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            const text = this.textContent;
            btn.textContent = text;
            options.style.display = 'none';
            industryAvg(value, text);
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!btn.contains(e.target) && !options.contains(e.target)) {
            options.style.display = 'none';
        }
    });
});

</script>

<!-- INFO SECTION START -->
<div style="width: 100%; background: #ffffff; padding: 40px 0;">

    <div style="width: 70%; margin: auto;">

        <!-- Two Column Row -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 60px;">

            <!-- LEFT -->
            <div style="width: 45%;">
                <h2 style="font-size: 22px; font-weight: 600; margin-bottom: 10px;">
                    What is the inventory turnover ratio?
                </h2>

                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    The inventory turnover ratio is a measure of how many times your average inventory is 
                    "turned" or sold in a certain period of time. Put simply, the inventory turnover ratio 
                    indicates how many times you have managed to sell your entire stock in a year.
                </p>
            </div>

            <!-- RIGHT -->
            <div style="width: 45%;">
                <h2 style="font-size: 22px; font-weight: 600; margin-bottom: 10px;">
                    Why do we use it?
                </h2>

                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    The inventory turnover ratio shows how effectively your inventory is managed. 
                    It reflects the two main components of a company's performance: 
                    <span style="color:#d68b00; font-weight:600;">stock purchase</span> and 
                    <span style="color:#d68b00; font-weight:600;">sales</span>.
                </p>
            </div>

        </div>

        <!-- SECOND ROW -->
        <div style="display: flex; justify-content: space-between; align-items:center;">

            <!-- LEFT TEXT -->
            <div style="width: 45%;">
                <h2 style="font-size: 22px; font-weight: 600; margin-bottom: 10px;">
                    Who needs this information?
                </h2>

                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    This information is useful to shareholders and business analysts, because the turnover 
                    ratio indicates the company’s ability to sell its products. Inventory is any store’s 
                    greatest asset and is often put up as collateral for loans, so creditors and banks 
                    are also very interested in knowing how easily the goods can be sold.
                </p>
            </div>

            <!-- RIGHT IMAGE -->
            <div style="width: 45%; text-align:right;">
                <img src="https://img.freepik.com/free-vector/presentation-concept-illustration_114360-1415.jpg" 
                     style="width: 90%; max-width: 380px;">
            </div>

        </div>

    </div>

</div>
<!-- INFO SECTION END -->


<!-- POINTS SECTION START -->
<div style="width: 100%; background: #ffffff; padding: 40px 0;">

    <div style="width: 75%; margin: auto;">

        <h2 style="
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 40px;
        ">
            Here are some points to consider when looking at your business' inventory ratio:
        </h2>

        <!-- ROW 1 (1 & 2) -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 40px;">

            <!-- POINT 1 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">1</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    Stocking too many items that don’t sell quickly can tie up valuable space and cash.
                    This can also lead to obsolete inventory, storage overload, and reduced room for
                    newer profitable products.
                </p>
            </div>

            <!-- POINT 2 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">2</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    Too much cash stuck in inventory is harmful for your business. If this happens,
                    you may need to convert inventory into sales quickly to free up working capital.
                </p>
            </div>

        </div>

        <!-- ROW 2 (3 & 4) -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 40px;">

            <!-- POINT 3 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">3</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    A high turnover ratio doesn’t always mean better performance.
                    Sometimes it indicates your inventory levels are too low,
                    causing stockouts and missing sales opportunities.
                </p>
            </div>

            <!-- POINT 4 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">4</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    A low inventory turnover ratio may signal overstocking or poor demand forecasting.
                    This increases holding costs and may result in higher storage expenses and zero
                    returns on unsold goods.
                </p>
            </div>

        </div>

        <!-- ROW 3 (5 only) -->
        <div style="display: flex; justify-content: flex-start;">

            <!-- POINT 5 -->
            <div style="width: 45%; display: flex; gap: 15px;">
                <div style="font-size: 32px; font-weight: 700; color: #d68b00;">5</div>
                <p style="line-height: 1.7; font-size: 16px; color: #444;">
                    Ordering products in inefficient quantities can cause you to miss bulk discounts
                    and optimal delivery planning. Balancing order quantity with demand ensures lower
                    costs and steady cash flow.
                </p>
            </div>

        </div>

    </div>

</div>
<!-- POINTS SECTION END -->


</body>
</html>


<?php include("../templates/footer.php"); ?>
