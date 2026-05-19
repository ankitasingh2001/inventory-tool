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
    width: 85%;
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

.input-row {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.input-row input {
    width: 180px;
    padding: 12px;
    border: 1px solid #bcd7f2;
    border-radius: 6px;
}

.symbol {
    padding: 12px;
    font-size: 20px;
    font-weight: bold;
    margin: 0 10px;
}

.btn {
    background: #d9534f;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 20px;
}

.btn:hover {
    background: #c9302c;
}

/* EOQ RESULT BOX (Zoho Style) */
.eoq-result-box {
    width: 85%;
    margin: 40px auto;
    padding: 40px;
    border: 1px solid #dce9ff;
    border-radius: 10px;
    text-align: center;
    background: white;
}

/* CALCULATION BOX (same as reorder page style) */
.calc-section {
    width: 85%;
    margin: 20px auto;
    padding: 20px;
    background: #f8f8f8;
    border-left: 4px solid orange;
    font-size: 16px;
}

</style>


<div class="top-banner">
    <h2 style="color:black;">Calculate <span>Economic Order Quantity (EOQ)</span> for your business</h2>
    <p>
        EOQ helps determine the ideal order quantity that minimizes total inventory cost. 
        Fill in the fields below to calculate your EOQ instantly.
    </p>
</div>


<div class="calc-box">

    <div class="calc-title">Fill in the fields to calculate EOQ</div>

    <form method="POST">
        <div class="input-row">

            <input type="number" name="demand" placeholder="Demand" 
                   value="<?php if(isset($_POST['demand'])) echo $_POST['demand']; ?>" required>

            <span class="symbol">×</span>

            <input type="number" name="order_cost" placeholder="Order Cost" 
                   value="<?php if(isset($_POST['order_cost'])) echo $_POST['order_cost']; ?>" required>

            <span class="symbol">/</span>

            <input type="number" name="holding_cost" placeholder="Holding Cost"
                   value="<?php if(isset($_POST['holding_cost'])) echo $_POST['holding_cost']; ?>" required>
        </div>

        <div style="text-align:center;">
            <button type="submit" name="calc" class="btn">Calculate</button>
        </div>
    </form>

</div>


<?php  
if(isset($_POST['calc'])) {

    $d = $_POST['demand'];
    $oc = $_POST['order_cost'];
    $hc = $_POST['holding_cost'];

    // EOQ Formula
    $eoq = sqrt((2 * $d * $oc) / $hc);
    $eoqRounded = round($eoq, 3);
?>

<!-- RESULT BOX LIKE ZOHO -->
<div class="eoq-result-box">

    <h2 style="font-size:22px; font-weight:bold; margin-bottom:25px;">
        Your Economic Order Quantity is
    </h2>

    <div style="font-size:48px; font-weight:bold; margin-bottom:25px;">
        <?php echo $eoqRounded; ?>
    </div>

</div>

<!-- CALCULATION FORMULA SECTION (same as reorder page style) -->
<div class="calc-section">
    <b>Calculation :</b><br><br>

    EOQ = √(2 × D × S / H)<br><br>

    EOQ = √(2 × <?php echo $d; ?> × <?php echo $oc; ?> ÷ <?php echo $hc; ?>)<br><br>

    EOQ = <?php echo $eoqRounded; ?>

</div>

<?php } ?>



<!-- FAQ + Info Section (Untouched) -->

<style>
.eoq-section {
    width: 80%;
    margin: 50px auto;
    font-family: Arial, sans-serif;
}

.eoq-title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 25px;
}

.eoq-title span {
    color: red;
}

.eoq-description {
    text-align: center;
    font-size: 15px;
    line-height: 1.7;
    color: #444;
    width: 70%;
    margin: 0 auto 40px auto;
}

.eoq-box {
    text-align: center;
    margin-bottom: 40px;
    font-size: 15px;
    color: #444;
    line-height: 1.6;
}

.eoq-flex {
    display: flex;
    width: 80%;
    margin: 0 auto;
    gap: 50px;
}

.eoq-left, .eoq-right {
    width: 50%;
    font-size: 15px;
    line-height: 1.8;
    color: #444;
}

.eoq-left span, .eoq-right span {
    font-weight: bold;
    color: #000;
}

</style>


<div class="eoq-section">

    <div class="eoq-title">What is <span>EOQ?</span></div>

    <div class="eoq-description">
        Economic order quantity is a threshold value that helps businesses determine the ideal inventory 
        that needs to be ordered while minimizing the total cost of inventory.
    </div>

    <div class="eoq-box">
        <strong>Economic order quantity (EOQ) = √(2DS/H)</strong><br><br>
        where<br>
        D = Annual demand<br>
        S = Order cost per order<br>
        H = Holding cost
    </div>

    <div class="eoq-description">
        For instance, a business having an annual demand of 1000 units incurs a holding cost of $10 per year 
        with an order cost of $4. Now, the economic order quantity of the particular item is 24.495.
    </div>

<h2 style="text-align:center; font-size:24px; margin:40px 0 20px; font-weight:bold;">
    Why do businesses need this <span style="color:red;">economic order quantity</span> calculator?
</h2>

    <div class="eoq-flex">

        <div class="eoq-left">
            <br>
            Managers often face difficulty in determining the exact number of items to order. 
            Ordering too many increases holding cost, too little causes stockouts.
        </div>

        <div class="eoq-right"><br>
            EOQ prevents overstocking and understocking, improves fulfillment, reduces waste, 
            and boosts customer experience.
        </div>

    </div>

</div>

<?php include("../templates/footer.php"); ?>
