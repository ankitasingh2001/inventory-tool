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
    font-size: 28px;
    color: #c21807;
}

.calc-box {
    width: 80%;
    background: white;
    margin: auto;
    padding: 25px;
    border: 1px solid #dce9ff;
    border-radius: 10px;
    margin-top: 30px;
}

.calc-box table {
    width: 100%;
    border-collapse: collapse;
}

.calc-box th {
    background: #f1f5fa;
    padding: 12px;
    font-size: 16px;
    text-align: left;
}

.calc-box td {
    padding: 12px;
}

input {
    width: 90%;
    padding: 10px;
    border: 1px solid #bcd7f2;
    border-radius: 6px;
}

.btn {
    background: #6c55fc;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.btn:hover {
    background: #9bfaff;
}

.result-container {
    width: 80%;
    margin: 40px auto;
    display: flex;
    background: #ffeaa7;
    border-radius: 10px;
    overflow: hidden;
}

.result-box-left, .result-box-right {
    width: 50%;
    padding: 30px;
    text-align: center;
}

.result-value {
    font-size: 40px;
    font-weight: bold;
    margin-top: 10px;
}

.calc-section {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background: #f8f8f8;
    border-left: 4px solid orange;
    font-size: 16px;
}
</style>

<div class="top-banner">
    <h2 style="color:black;">Calculating <span style="color:red;">Reorder point </span>and Safety stock</h2>
    <p>
        Keep your inventory levels stable by calculating the reorder point and safety stock.<br> 
        
    </p>
</div>

<div class="calc-box">
    <h3>Calculate your reorder point</h3>
    <br>

    <form method="POST">
    <table>
        <tr>
            <th>Maximum Daily Usage (units)</th>
            <th>Average Daily Usage (units)</th>
            <th>Lead Time (days)</th>
            <th></th>
        </tr>

        <tr>
            <td><input type="number" name="max" value="<?php if(isset($_POST['max'])) echo $_POST['max']; ?>" required></td>
            <td><input type="number" name="avg" value="<?php if(isset($_POST['avg'])) echo $_POST['avg']; ?>" required></td>
            <td><input type="number" name="lead" value="<?php if(isset($_POST['lead'])) echo $_POST['lead']; ?>" required></td>
            <td><button class="btn" type="submit" name="calc">Calculate</button></td>
        </tr>
    </table>
    </form>
</div>

<?php  
if(isset($_POST['calc'])) {

    $max = $_POST['max'];
    $avg = $_POST['avg'];
    $lead = $_POST['lead'];

    $safety = ($max - $avg) * $lead;
    $rop = ($avg * $lead) + $safety;
?>

<!-- YELLOW BOX SECTION LIKE ZOHO -->
<div class="result-container">

    <div class="result-box-left">
        <h3>Your Safety Stock is</h3>
        <div class="result-value"><?php echo $safety; ?></div>
    </div>

    <div class="result-box-right">
        <h3>Your reorder point is</h3>
        <div class="result-value"><?php echo $rop; ?></div>
    </div>

</div>

<!-- CALCULATION FORMULA SECTION -->
<div class="calc-section">
    <b>Calculation :</b><br><br>
    Safety Stock = (<?php echo $max . " - " . $avg; ?>) × <?php echo $lead; ?><br><br>
    Reorder Point = <?php echo $safety; ?> + (<?php echo $avg . " × " . $lead; ?>)
</div>

<?php } ?>


<!-- information section  -->

<style>
    .reorder-flex {
    display: flex;
    width: 90%;
    margin: 40px auto;
    gap: 50px;
    font-family: Arial, sans-serif;
}

.reorder-left, .reorder-right {
    width: 50%;
}

.reorder-left h3, .reorder-right h3 {
    font-size: 20px;
    margin-bottom: 10px;
    font-weight: bold;
}

.reorder-left p, .reorder-right p {
    font-size: 15px;
    line-height: 1.7;
    color: #444;
    text-align: left;
}

</style>

<div class="reorder-flex">

    <!-- LEFT SIDE -->
    <div class="reorder-left">
        <h3>What is a reorder point?</h3>
        <p>
            A reorder point is a threshold that helps you maintain the right inventory level. 
            It's a tool for keeping tabs on the inventory level of your items so that you do not run out of stock. 
            Whenever the item count reaches the reorder point, you get automatically notified and you know it is the right 
            time to create a purchase order with your supplier. The threshold is calculated based on your historical average 
            demand and safety stock.
        </p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="reorder-right">
        <h3>What is safety stock?</h3>
        <p>
            Safety stock is like an extra cushion for your business. Safety stock adds comfort by keeping you safe from 
            fluctuations in your sales numbers. Imagine you have set the reorder point for your item at 20 units. When your 
            item count reaches this point, you will create a new purchase order. But if there is a delay from your supplier, 
            you might run out of stock before replenishing the items. Safety stock ensures you have enough on hand to avoid 
            such situations. It covers unexpected delays and reduces the chances of going out of stock.
        </p>
    </div>

</div>


<?php include("../templates/footer.php"); ?>
