<?php include("../templates/header.php"); ?>

<style>

.page-bg {
    background: #ffe3df;
    padding: 40px 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

/* Left text */
.left-text h2 {
    font-size: 35px;
    color: black;
    margin: 0;
}
.left-text span {
    color: #d60000;
    font-weight: bold;
}
.left-text p {
    color: #444;
    width: 70%;
    font-size: 15px;
    margin-top: 10px;
}

/* Calculator Box */
.calc-box {
    width: 350px;
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

.calc-box h3 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 15px;
    font-weight: 700;
}

/* Toggle tabs */
.toggle {
    display: flex;
    background: #f0f0f0;
    padding: 5px;
    border-radius: 30px;
    margin-bottom: 20px;
}
.toggle div {
    flex: 1;
    padding: 8px;
    text-align: center;
    font-weight: bold;
    border-radius: 20px;
    cursor: pointer;
}
.active-tab {
    background: #ffd347;
}

/* Inputs */
label {
    font-size: 14px;
    color: #333;
}
input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: none;
    border-bottom: 2px solid #ccc;
    outline: none;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #e53935;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}
.btn:hover {
    background: #c62828;
}

/* Animation */
.result-box {
    display: none;
    animation: fadeIn 0.6s ease forwards;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
}

.big-number {
    font-size: 50px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* BENEFIT SECTION */
.benefit-section {
    width: 80%;
    margin: 60px auto;
    font-family: Arial, sans-serif;
}

.benefit-section h2 {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 10px;
}

.benefit-section .subtitle {
    text-align: center;
    font-size: 15px;
    color: #444;
    margin-bottom: 50px;
}

.benefit-row {
    display: flex;
    gap: 30px;
    margin-bottom: 45px;
    align-items: flex-start;
}

.benefit-icon img {
    width: 60px;
    height: 60px;
}

.benefit-content h3 {
    font-size: 18px;
    font-weight: bold;
    margin: 0 0 8px 0;
}

.benefit-content p {
    font-size: 15px;
    color: #444;
    line-height: 1.7;
    margin: 0;
}

</style>


<div class="page-bg">

    <!-- LEFT SIDE TEXT -->
    <div class="left-text">
        <h2>Free <span>break-even</span><br> point calculator</h2>
        <p>
            Use our simple break-even calculator to find out how much you need to sell to cover
            your costs. Knowing your break-even point helps you plan and price better.
        </p>
    </div>

    <!-- RIGHT SIDE CALCULATOR -->
    <div class="calc-box">

        <h3>BEP Calculator</h3>

        <div class="toggle">
            <div class="active-tab" id="unit-tab">Unit</div>
            <div id="price-tab">Price</div>
        </div>

        <!-- FORM SECTION -->
        <form method="POST" id="calc-form">

            <input type="hidden" name="calc_type" id="calc_type" value="unit">

            <div id="unit-section">
                <label>Fixed Cost</label>
                <input type="number" name="fixed_unit" value="<?php if(isset($_POST['fixed_unit'])) echo $_POST['fixed_unit']; ?>">

                <label>Variable Cost Per Unit</label>
                <input type="number" name="variable_unit" value="<?php if(isset($_POST['variable_unit'])) echo $_POST['variable_unit']; ?>">

                <label>Price Per Unit</label>
                <input type="number" name="price_unit" value="<?php if(isset($_POST['price_unit'])) echo $_POST['price_unit']; ?>">
            </div>

            <div id="price-section" style="display:none;">
                <label>Fixed Cost</label>
                <input type="number" name="fixed_price" value="<?php if(isset($_POST['fixed_price'])) echo $_POST['fixed_price']; ?>">

                <label>Total Variable Cost</label>
                <input type="number" name="total_variable" value="<?php if(isset($_POST['total_variable'])) echo $_POST['total_variable']; ?>">

                <label>Number of Units</label>
                <input type="number" name="units" value="<?php if(isset($_POST['units'])) echo $_POST['units']; ?>">
            </div>

            <button type="submit" name="calc" class="btn">Calculate</button>

        </form>

        <!-- RESULT BOX -->
        <div class="result-box" id="result-box">
            <?php
            if(isset($_POST['calc'])) {

                echo "<script>
                    document.getElementById('calc-form').style.display = 'none';
                    document.getElementById('result-box').style.display = 'block';
                </script>";

                /* ---------------- UNIT CALCULATION (NEGATIVE ALLOWED) ---------------- */
                if($_POST['calc_type'] == 'unit') {

                    $fixed = $_POST['fixed_unit'];
                    $variable = $_POST['variable_unit'];
                    $price = $_POST['price_unit'];

                    $bep = ($price - $variable) != 0 ? $fixed / ($price - $variable) : 0;
                    $bepRounded = round($bep, 2);

                    echo "
                        <div style='text-align:left; margin-bottom:15px; line-height:1.7;'>
                            <b>BEP Type:</b> Unit<br>
                            <b>Fixed Cost:</b> $fixed<br>
                            <b>Variable Cost Per Unit:</b> $variable<br>
                            <b>Price per Unit:</b> $price
                        </div>

                        <div>Your Break Even Point (Unit) is</div>

                        <div class='big-number' id='animNum'>$bepRounded</div>

                        <form method='POST'>
                            <button class='btn'>Recalculate</button>
                        </form>
                    ";

                } 
                
                /* ---------------- PRICE CALCULATION (NEGATIVE ALLOWED) ---------------- */
                else {

                    $fixed = $_POST['fixed_price'];
                    $total_variable = $_POST['total_variable'];
                    $units = $_POST['units'];

                    $price = $units != 0 ? ($fixed + $total_variable) / $units : 0;
                    $priceRounded = round($price,2);

                    echo "
                        <div style='text-align:left; margin-bottom:15px; line-height:1.7;'>
                            <b>BEP Type:</b> Price<br>
                            <b>Fixed Cost:</b> $fixed<br>
                            <b>Total Variable Cost:</b> $total_variable<br>
                            <b>Units:</b> $units
                        </div>

                        <div>Your Break Even Price is</div>

                        <div class='big-number' id='animNum'>₹$priceRounded</div>

                        <form method='POST'>
                            <button class='btn'>Recalculate</button>
                        </form>
                    ";
                }
            }
            ?>
        </div>

    </div>

</div>

<!-- TAB PERSIST FIX -->
<?php
if(isset($_POST['calc'])) {
    echo "<script>
        window.onload = function() {
            let type = '". $_POST['calc_type'] ."';

            if(type === 'price') {
                document.getElementById('price-tab').classList.add('active-tab');
                document.getElementById('unit-tab').classList.remove('active-tab');

                document.getElementById('price-section').style.display = 'block';
                document.getElementById('unit-section').style.display = 'none';

            } else {
                document.getElementById('unit-tab').classList.add('active-tab');
                document.getElementById('price-tab').classList.remove('active-tab');

                document.getElementById('unit-section').style.display = 'block';
                document.getElementById('price-section').style.display = 'none';
            }
        }
    </script>";
}
?>

<script>
/* TAB SWITCHING */
document.getElementById('unit-tab').onclick = function() {
    document.getElementById('unit-tab').classList.add('active-tab');
    document.getElementById('price-tab').classList.remove('active-tab');
    document.getElementById('unit-section').style.display = 'block';
    document.getElementById('price-section').style.display = 'none';
    document.getElementById('calc_type').value = 'unit';
};

document.getElementById('price-tab').onclick = function() {
    document.getElementById('price-tab').classList.add('active-tab');
    document.getElementById('unit-tab').classList.remove('active-tab');
    document.getElementById('price-section').style.display = 'block';
    document.getElementById('unit-section').style.display = 'none';
    document.getElementById('calc_type').value = 'price';
};

/* NUMBER COUNT-UP ANIMATION */
window.onload = function() {
    let num = document.getElementById("animNum");
    if(!num) return;

    let endValue = parseFloat(num.innerText.replace("₹",""));
    let start = 0;
    let speed = 25;

    let timer = setInterval(function() {
        start += (endValue / 25);
        if(start >= endValue){
            start = endValue;
            clearInterval(timer);
        }
        num.innerText =
            (num.innerText.includes("₹") ? "₹" : "") +
            start.toFixed(2);
    }, speed);
};
</script>


<!-- BENEFIT SECTION -->
<div class="benefit-section">

    <h2>How can the break-even point help your business?</h2>

    <p class="subtitle">
        The break-even point is a great metric and an important tool that helps your business in a lot of
        ways. <br>Here are the top three benefits of the break-even point in running your business:
    </p>

    <!-- Benefit 1 -->
    <div class="benefit-row">
        <div class="benefit-icon">
            <img src="https://cdn-icons-png.flaticon.com/512/993/993723.png">
        </div>
        <div class="benefit-content">
            <h3>Feasibility</h3>
            <p>
                It’s important to study the feasibility of any project or new product line that you're planning to
                launch. With break-even analysis, you can identify the time and price at which your business will turn 
                profitable. This helps you plan the range of activities you need to reach that point, set up turnaround 
                time for your tasks, and stick to a timeline.
            </p>
        </div>
    </div>

    <!-- Benefit 2 -->
    <div class="benefit-row">
        <div class="benefit-icon">
            <img src="https://cdn-icons-png.flaticon.com/512/4072/4072619.png">
        </div>
        <div class="benefit-content">
            <h3>Analysis</h3>
            <p>
                Fluctuations in business are a common scenario. External circumstances, like trade agreements and changes 
                in the political climate, have an impact on your sales. This may cause your variable or fixed costs to 
                surge. In such cases, break-even analysis will help you decide on new prices for your products. It gives 
                you a clear picture of how much time it will take for your business to recover any losses and break even 
                again after a change in the business forecast.
            </p>
        </div>
    </div>

    <!-- Benefit 3 -->
    <div class="benefit-row">
        <div class="benefit-icon">
            <img src="https://cdn-icons-png.flaticon.com/512/4021/4021610.png">
        </div>
        <div class="benefit-content">
            <h3>Strategy</h3>
            <p>
                Strategy making is an integral part of any organization. Whether you're trying to promote your brand-new 
                product, stay ahead of your competitors, or cut down your expenses, you need to have a strategy in place. 
                Break-even analysis helps you to formulate these strategies. If you have a break-even point tool, you can 
                try out changes to variables like the cost involved in promotions or the rate of depreciation, and calculate 
                how many units you need to sell to reach the break-even point. This helps you craft a more formidable strategy 
                and reap better benefits for your company.
            </p>
        </div>
    </div>

</div>

<?php include("../templates/footer.php"); ?>
