<?php include("../templates/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Wholesale Price Calculator</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #ffffff;
    }

    .container {
        width: 70%;
        margin: auto;
        padding: 40px 0;
        display: flex;
        justify-content: space-between;
    }

    .left-text {
        width: 40%;
        padding-top: 40px;
    }

    .left-text h1 {
        font-size: 42px;
        font-weight: 700;
        line-height: 1.2;
    }

    .left-text span {
        color: #e14b4b;
    }

    .left-text p {
        color: #444;
        margin-top: 10px;
        line-height: 1.7;
    }

    .calc-card {
        width: 45%;
        padding: 30px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .row {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    input, select {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .unit-row {
        display: flex;
        align-items: center;
    }

    .unit-row button {
        width: 35px;
        height: 35px;
        border: none;
        font-size: 20px;
        cursor: pointer;
        border-radius: 6px;
        margin: 0 10px;
        background: #eaeaea;
    }

    .result-box {
        background: #2b2b2b;
        color: white;
        padding: 18px;
        margin-top: 10px;
        border-radius: 6px;
        font-size: 20px;
        font-weight: 600;
    }

    .reset-btn {
        margin-top: 10px;
        display: inline-block;
        font-size: 14px;
        cursor: pointer;
        color: #666;
    }

</style>
</head>

<body>

<!-- MAIN LAYOUT -->
<div class="container">

    <!-- LEFT TEXT -->
    <div class="left-text">
        <h1>
            <span>Wholesale price</span><br>
            calculator
        </h1>
        <p>
            Put your pricing strategy into action with this free wholesale price calculator.
            Determine your wholesale price based on cost, overhead, admin charges and your
            desired profit margin.
        </p>
    </div>

    <!-- CALCULATOR -->
    <div class="calc-card">

        <!-- Currency -->
        <div class="row">
            <label>Select Currency</label>
            <select id="currency">
                <option value="₹">INR (₹)</option>
                <option value="$">USD ($)</option>
                <option value="€">EUR (€)</option>
                <option value="£">GBP (£)</option>
                <option value="A$">AUD (A$)</option>
                <option value="CA$">CAD (CA$)</option>
                <option value="AED">AED (د.إ)</option>
                <option value="¥">JPY (¥)</option>
                <option value="₩">KRW (₩)</option>
            </select>
        </div>

        <!-- Cost Per Unit -->
        <div class="row">
            <label>Cost price per unit</label>
            <input id="cpu" type="number" placeholder="0.00">
        </div>

        <!-- Overhead Expense -->
        <div class="row">
            <label>Overhead expenses</label>
            <input id="overhead" type="number" placeholder="0.00">
        </div>

        <!-- Admin Cost -->
        <div class="row">
            <label>Administrative cost</label>
            <input id="admin" type="number" placeholder="0.00">
        </div>

        <!-- Number of units -->
        <div class="row">
            <label>Number of units</label>
            <div class="unit-row">
                <button onclick="changeUnits(-1)">-</button>
                <input id="units" type="number" value="1" style="width:60px; text-align:center;">
                <button onclick="changeUnits(1)">+</button>
            </div>
        </div>

        <!-- Total Cost -->
        <div class="row">
            <label>Total Cost Price</label>
            <input id="totalCost" type="text" readonly>
        </div>

        <!-- Profit margin -->
        <div class="row">
            <label>Profit margin (%)</label>
            <input id="profit" type="number" placeholder="0">
        </div>

        <!-- Wholesale Price -->
        <div class="result-box" id="wholesalePrice">₹ 0.00</div>

        <span class="reset-btn" onclick="resetAll()">Reset</span>
    </div>
</div>

<script>
function calculate() {
    let currency = document.getElementById("currency").value;
    let cpu = parseFloat(document.getElementById("cpu").value) || 0;
    let overhead = parseFloat(document.getElementById("overhead").value) || 0;
    let admin = parseFloat(document.getElementById("admin").value) || 0;
    let units = parseInt(document.getElementById("units").value) || 1;
    let profit = parseFloat(document.getElementById("profit").value) || 0;

    let totalCost = cpu + (overhead + admin) / units;
    document.getElementById("totalCost").value = currency + " " + totalCost.toFixed(2);

    let wholesale = totalCost * (1 - (profit / 100));
    document.getElementById("wholesalePrice").innerHTML = currency + " " + wholesale.toFixed(2);
}

function changeUnits(num) {
    let units = parseInt(document.getElementById("units").value);
    units = Math.max(1, units + num);
    document.getElementById("units").value = units;
    calculate();
}

document.querySelectorAll("input, select").forEach(el => {
    el.addEventListener("input", calculate);
});

function resetAll() {
    document.getElementById("cpu").value = "";
    document.getElementById("overhead").value = "";
    document.getElementById("admin").value = "";
    document.getElementById("units").value = 1;
    document.getElementById("profit").value = "";
    document.getElementById("totalCost").value = "";
    document.getElementById("wholesalePrice").innerHTML = "₹ 0.00";
}
</script>

<!-- WHOLESALE INFO SECTION (RED HEADER) -->
<div style="background:#e74b4b; padding:60px 0; color:white;">

    <div style="width:75%; margin:auto; text-align:center;">

        <h1 style="font-size:32px; margin-bottom:10px;">
            What is <span style="color:#ffdf70;">wholesale price?</span>
        </h1>

        <p style="font-size:17px; line-height:1.7; margin-bottom:40px;">
            A wholesale price is the price charged by businesses for products when sold in large volumes.
            Usually, businesses sell products to distributors or retailer groups at wholesale rates.
        </p>

        <h3 style="font-size:20px; margin-bottom:25px;">What you need to know?</h3>

        <div style="display:flex; justify-content:space-between; gap:20px;">

            <!-- BOX 1 -->
            <div style="background:white; color:#444; width:32%; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:left;">
                <p style="line-height:1.6;">
                    🔴 The wholesale price is relatively lower than the retail price 
                    due to the lower operating costs involved.
                </p>
            </div>

            <!-- BOX 2 -->
            <div style="background:white; color:#444; width:32%; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:left;">
                <p style="line-height:1.6;">
                    🔴 Wholesale pricing is based on the principle of selling in bulk 
                    with a lower markup.
                </p>
            </div>

            <!-- BOX 3 -->
            <div style="background:white; color:#444; width:32%; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:left;">
                <p style="line-height:1.6;">
                    🔴 Wholesale pricing depends on key factors like suppliers, labor 
                    costs, and overhead expenses.
                </p>
            </div>

        </div>

    </div>

</div>
<!-- HOW’S WHOLESALE PRICE CALCULATED -->
<div style="background:#ffffff; padding:80px 0;">

    <div style="width:75%; margin:auto; text-align:center;">

        <h1 style="font-size:32px; font-weight:700; margin-bottom:15px;">
            How’s wholesale price calculated?
        </h1>

        <p style="font-size:17px; color:#555; line-height:1.6; margin-bottom:30px;">
            Using the popular absorption pricing method, wholesale price is calculated based on the cost price and the necessary profit margin.
        </p>

        <!-- TOTAL COST PRICE FORMULA -->
        <div style="font-size:16px;  margin-bottom:20px;">
            <span style="color:#e74b4b;">Total cost price</span>
            <span>=</span>
            <span style="margin-left:10px;">Cost price per unit</span>
            <span style="margin-left:10px;">+</span>
            <span style="margin-left:10px;">(Overhead expenses + Administrative cost) / Total number of unit</span>
        </div>

        <!-- WHOLESALE PRICE FORMULA -->
        <div style="font-size:16px; color:#e74b4b;">
            Wholesale price = Total cost price(1 - Profit margin)
        </div>

    </div>
</div>


<!-- DIFFERENCE SECTION -->
<div style="background:#fff; ">

    <div style="width:75%; margin:auto; text-align:center;">

        <h1 style="font-size:28px; margin-bottom:30px;">
            What's the difference?
        </h1>

        <div style="display:flex; justify-content:space-between; gap:20px;">

            <!-- WHOLESALE CARD -->
            <div style="width:48%; background:#0876eb; color:white; padding:30px; border-radius:12px; text-align:left;">
                <h2 style="font-size:22px; margin-bottom:15px;">Wholesale price</h2>
                <p style="line-height:1.6;">⭐ Movement of goods from manufacturing to distribution.</p>
                <p style="line-height:1.6;">⭐ Businesses sell to distributors in large quantities.</p>
            </div>

            <!-- RETAIL CARD -->
            <div style="width:48%; background:#ff6b6b; color:white; padding:30px; border-radius:12px; text-align:left;">
                <h2 style="font-size:22px; margin-bottom:15px;">Retail Price</h2>
                <p style="line-height:1.6;">⭐ Retail process involves selling products to consumers.</p>
                <p style="line-height:1.6;">⭐ Retailers charge a retail markup to final customers.</p>
            </div>

        </div><br>

        <!-- FOOTNOTE -->
        <div style="margin-top:40px; background:#fff9d7; padding:20px; border-radius:10px; border:1px solid #e6d789; width:70%; margin:auto; text-align:center;">
            <p style="margin:0; color:#444;">
                The average retail price is set to 1.6× the wholesale price to cover
                advertising cost and higher profit margins.
            </p>
        </div>

    </div>

</div>

</body>
</html>
<?php include("../templates/footer.php"); ?>
