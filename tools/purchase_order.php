<?php
require_once '../vendor/autoload.php';
require_once __DIR__ . '/../database/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if(isset($_POST['generate'])) {

    // Collect form data
    $po = $_POST['po'];
    $odate = $_POST['odate'];
    $ddate = $_POST['ddate'];
    $cname = $_POST['cname'];
    $caddr = $_POST['caddr'];
    $cstate = $_POST['cstate'];
    $ccountry = $_POST['ccountry'];
    $vname = $_POST['vname'];
    $vaddr = $_POST['vaddr'];
    $vstate = $_POST['vstate'];
    $vcountry = $_POST['vcountry'];
    $subtotal = $_POST['subtotal'];
    $tax = $_POST['tax'];
    $total = $_POST['total'];

    /* ================= LOGO UPLOAD ================= */

    $logo_path = "";

    if(isset($_FILES['logo']) && $_FILES['logo']['error'] == 0){

        if($_FILES['logo']['type'] != "image/png"){
            die("Only PNG allowed");
        }

        if($_FILES['logo']['size'] > 1024 * 1024){
            die("Max size 1MB");
        }

        if(!is_dir("uploads")){
            mkdir("uploads", 0777, true);
        }

        $file_name = uniqid() . ".png";
        $destination = "uploads/" . $file_name;

        move_uploaded_file($_FILES['logo']['tmp_name'], $destination);
        $logo_path = $destination;
    }

    /* ================= INSERT MAIN PO ================= */

    $stmt = $connection->prepare("INSERT INTO purchase_orders
    (po_number, order_date, delivery_date,
    company_name, company_address, company_state, company_country,
    vendor_name, vendor_address, vendor_state, vendor_country,
    subtotal, tax, total, logo_path)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("ssssssssssssdds",
        $po, $odate, $ddate,
        $cname, $caddr, $cstate, $ccountry,
        $vname, $vaddr, $vstate, $vcountry,
        $subtotal, $tax, $total, $logo_path
    );

    $stmt->execute();
    $po_id = $connection->insert_id;

    /* ================= INSERT ITEMS ================= */

    $desc = $_POST['desc'];
    $qty = $_POST['qty'];
    $rate = $_POST['rate'];
    $amount = $_POST['amount'];

    $itemStmt = $connection->prepare("INSERT INTO purchase_order_items
    (po_id, description, quantity, rate, amount)
    VALUES (?,?,?,?,?)");

    for($i=0; $i < count($desc); $i++){

        if(!empty($desc[$i])){

            $itemStmt->bind_param("isidd",
                $po_id,
                $desc[$i],
                $qty[$i],
                $rate[$i],
                $amount[$i]
            );

            $itemStmt->execute();
        }
    }

    /* ================= FETCH DATA ================= */

    $poResult = $connection->query("SELECT * FROM purchase_orders WHERE id = $po_id");
    $poRow = $poResult->fetch_assoc();

    $itemsResult = $connection->query("SELECT * FROM purchase_order_items WHERE po_id = $po_id");


/* ================= PDF GENERATION ================= */

$logo_html = "";


if(!empty($poRow['logo_path']) && file_exists(__DIR__ . "/" . $poRow['logo_path'])){

    // Get absolute filesystem path
    $absolute_path = realpath(__DIR__ . "/" . $poRow['logo_path']);

    if($absolute_path){
        // Use data URI (base64 encoding) - this doesn't require GD extension
        // Read the image file and encode it to base64
        $image_data = file_get_contents($absolute_path);
        if($image_data !== false){
            $image_info = getimagesize($absolute_path);
            $mime_type = $image_info['mime']; // e.g., 'image/png'
            $base64_image = base64_encode($image_data);
            $data_uri = "data:$mime_type;base64,$base64_image";
            $logo_html = "<img src='$data_uri' style='width:120px; margin-bottom:20px;'>";
        }
    }
}


$html = "
<h1 style='text-align:center;'>Purchase Order</h1>

$logo_html

<p><strong>PO#:</strong> {$poRow['po_number']}</p>
<p><strong>Order Date:</strong> {$poRow['order_date']}</p>
<p><strong>Delivery Date:</strong> {$poRow['delivery_date']}</p>

<h3>Company Details</h3>
<p>
{$poRow['company_name']}<br>
{$poRow['company_address']}<br>
{$poRow['company_state']}<br>
{$poRow['company_country']}
</p>

<h3>Vendor Details</h3>
<p>
{$poRow['vendor_name']}<br>
{$poRow['vendor_address']}<br>
{$poRow['vendor_state']}<br>
{$poRow['vendor_country']}
</p>

<table border='1' width='100%' cellpadding='8' cellspacing='0'>
<tr>
<th>Description</th>
<th>Qty</th>
<th>Rate</th>
<th>Amount</th>
</tr>";

while($item = $itemsResult->fetch_assoc()){
    $html .= "<tr>
        <td>{$item['description']}</td>
        <td>{$item['quantity']}</td>
        <td>{$item['rate']}</td>
        <td>{$item['amount']}</td>
    </tr>";
}

$html .= "</table>";

$html .= "
<br>
<p><strong>Subtotal:</strong> {$poRow['subtotal']}</p>
<p><strong>Tax:</strong> {$poRow['tax']}</p>
<p><strong>Total:</strong> {$poRow['total']}</p>
";

$options = new Options();
$options->set('isRemoteEnabled', true);

// CRITICAL: Set chroot to allow Dompdf access to the uploads directory
// This tells Dompdf which directories it can access for local files
// Without this, Dompdf cannot render local images on Windows
$options->setChroot([
    __DIR__,                          // Allow tools/ directory
    __DIR__ . '/uploads',            // Allow uploads/ directory
    dirname(__DIR__)                  // Allow inventory_tools/ directory
]);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("purchase_order_{$poRow['po_number']}.pdf", ["Attachment" => 1]);

exit;
}

include("../templates/header.php");
?>

<style>
/* Main Container */
.container-po {
    width: 900px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px #d7eaff;
    margin-top: 20px;
}

/* Title Bar */
.title-bar {
    background: #fff8e6;
    padding: 15px;
    border-radius: 10px;
    text-align: center;
}

/* Zoho Style Upload Box */
.logo-upload-box {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    align-items: center;
}

.logo-drop {
    width: 240px;
    height: 170px;
    border: 2px dashed #b3cef9;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f8fbff;
    cursor: pointer;
}

.logo-drop div {
    color: #6a9dfc;
    font-weight: bold;
    text-align: center;
    font-size: 18px;
}

.logo-info {
    color: #666;
}

/* Layout Columns */
.row-flex {
    display: flex;
    justify-content: space-between;
}

/* Boxes */
.box {
    width: 48%;
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #e3eeff;
}

input {
    width: 100%;
    padding: 5px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #bcd7f2;
}

/* Table */
table { width: 100%; border-collapse: collapse; }
table th { background: #555; color: white; padding: 8px; }
table td { padding: 8px; border-bottom: 1px solid #ddd; }

/* Buttons */
.btn {
    background: #059bff;
    color: white;
    padding: 12px 18px;
    border-radius: 6px;
    border: none;
    font-size: 17px;
}

.btn:hover {
    background: skyblue;
}
</style>


<div class="title-bar">
    <h2>Purchase Order Generator</h2>
</div>

<div class="container-po">
<form method="POST" enctype="multipart/form-data">

<!-- LOGO UPLOAD -->
<div class="logo-upload-box">
    <label class="logo-drop" for="logo">
        <div>⬆<br>Upload<div id="logo-preview"></div></div>
    </label>
    <input type="file" id="logo" name="logo" accept="image/png" style="display:none;" onchange="previewLogo()">
    <div class="logo-info">
        <h3>Upload Logo</h3>
        240 × 240 px @ 72 DPI <br> Max size: 1MB
    </div>
</div>

<!-- TWO COLUMN FORM -->
<div class="row-flex">

    <!-- LEFT SIDE -->
    <div style="width:55%">
        <div class="box">
            <h3>Your Company</h3>
            <input type="text" name="cname" placeholder="Company Name">
            <input type="text" name="caddr" placeholder="Company Address">
            <input type="text" name="cstate" placeholder="City, State, Zip">
            <input type="text" name="ccountry" placeholder="Country">
        </div>

        <div class="box">
            <h3>Vendor Address</h3>
            <input type="text" name="vname" placeholder="Vendor Company">
            <input type="text" name="vaddr" placeholder="Vendor Address">
            <input type="text" name="vstate" placeholder="City, State, Zip">
            <input type="text" name="vcountry" placeholder="Country">
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="box" style="width:40%">
        <h3>Purchase Details</h3>
        <label>PO#</label>
        <input type="text" name="po" value="PO-01">
        <label>Order Date</label>
        <input type="date" name="odate" value="<?php echo date('Y-m-d'); ?>">
        <label>Delivery Date</label>
        <input type="date" name="ddate" value="<?php echo date('Y-m-d'); ?>">
    </div>

</div>

<!-- ITEMS TABLE -->
<br>
<table id="itemTable">
<thead>
<tr>
    <th>Description</th>
    <th>Qty</th>
    <th>Rate</th>
    <th>Amount</th>
    <th>X</th>
</tr>
</thead>
<tbody>
<tr>
    <td><input type="text" name="desc[]" placeholder="Description"></td>
    <td><input type="number" name="qty[]" value="1" oninput="calcTotal()"></td>
    <td><input type="number" name="rate[]" value="0" oninput="calcTotal()"></td>
    <td><input type="number" name="amount[]" value="0" readonly></td>
    <td><button type="button" onclick="removeRow(this)">X</button></td>
</tr>
</tbody>
</table>

<a href="#" onclick="addRow(); return false;" style="color:green;font-weight:bold;text-decoration:none;">+ Add Item</a>

<!-- SUMMARY -->
<div style="width:250px; float:right;">
    Subtotal <input type="number" id="subtotal" name="subtotal" readonly>
    Tax (10%) <input type="number" id="tax" name="tax" readonly>
    Total <input type="number" id="total" name="total" readonly>
</div>

<div style="clear:both;"></div>
<br><br>

<button class="btn" name="generate">Generate Purchase Order</button>

</form>
</div>

<script>
function addRow(){
    let table = document.querySelector("#itemTable tbody");
    table.insertAdjacentHTML("beforeend", '<tr><td><input type="text" name="desc[]" placeholder="Description"></td><td><input type="number" name="qty[]" value="1" oninput="calcTotal()"></td><td><input type="number" name="rate[]" value="0" oninput="calcTotal()"></td><td><input type="number" name="amount[]" value="0" readonly></td><td><button type="button" onclick="removeRow(this)">X</button></td></tr>');
}

function removeRow(btn){
    btn.parentElement.parentElement.remove();
    calcTotal();
}

function calcTotal(){
    let qty = document.getElementsByName("qty[]");
    let rate = document.getElementsByName("rate[]");
    let amount = document.getElementsByName("amount[]");

    let subtotal = 0;

    for (let i=0; i<qty.length; i++){
        let a = qty[i].value * rate[i].value;
        amount[i].value = a;
        subtotal += a;
    }

    document.getElementById("subtotal").value = subtotal;
    document.getElementById("tax").value = subtotal * 0.1;
    document.getElementById("total").value = subtotal + (subtotal * 0.1);
}

function previewLogo() {
    let file = document.getElementById('logo').files[0];
    let box = document.querySelector('.logo-drop div');

    if (!file) {
        box.innerHTML = "⬆<br>Upload<div id='logo-preview'></div>";
        return;
    }

    if (file.type !== "image/png") {
        box.innerHTML = "<p style='color:red;'>PNG Only</p>";
        return;
    }

    let reader = new FileReader();
    reader.onload = function(e){
        box.innerHTML = `<img src='${e.target.result}' style='max-width:120px;max-height:120px;border:1px solid #ccc;border-radius:8px;padding:5px;'>`;
    };
    reader.readAsDataURL(file);
}
</script>
<!-- FAQ SECTION -->

<style>
.faq-section {
    width: 80%;
    margin: 50px auto;
}

.faq-title {
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 30px;
}

.faq-box {
    background: #fff;
    border-radius: 10px;
    padding: 5px 0;
}

.faq-item {
    border-bottom: 1px solid #eee;
    padding: 18px 25px;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-question {
    font-weight: 500;
}

.faq-arrow {
    transition: 0.3s ease;
    font-size: 12px;
}

.faq-answer {
    display: none;
    padding: 0 25px 15px 25px;
    font-size: 14px;
    color: #444;
    line-height: 1.6;
}

.faq-answer.open {
    display: block;
}

.faq-item.active .faq-arrow {
    transform: rotate(180deg);
}
</style>

<div class="faq-section">
    <div class="faq-title">Frequently Asked Questions</div>

    <div class="faq-box">

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">What is a Purchase Order?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            A Purchase Order (PO) is a document issued by a buyer to a seller that lists products, quantity, and agreed prices.
        </div>

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">How is an online Purchase Order Generator useful to me?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            It helps you instantly create purchase orders without manual formatting or errors — fast and easy!
        </div>

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">How do I create a purchase order using this tool?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Enter vendor details, items, quantity, rates and click Generate Purchase Order — that’s it.
        </div>

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">Are there other features included for free?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Yes — SKU Generator, EOQ Calculator, Reorder Point Calculator and more inventory tools are free.
        </div>

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">Can I generate purchase orders using more templates?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Yes, additional PO templates can be created easily on request.
        </div>

        <div class="faq-item" onclick="togglePOFAQ(this)">
            <span class="faq-question">Who can I contact for support?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            You can contact your admin or business manager for any purchase order–related help.
        </div>

    </div>
</div>

<script>
function togglePOFAQ(clickedItem) {
    const items = document.querySelectorAll('.faq-item');
    const answers = document.querySelectorAll('.faq-answer');

    items.forEach((item, index) => {
        const ans = answers[index];

        if (item === clickedItem) {
            // Toggle only clicked one
            item.classList.toggle("active");
            ans.classList.toggle("open");
        } else {
            // Close all others
            item.classList.remove("active");
            ans.classList.remove("open");
        }
    });
}
</script>

<?php
include("../templates/footer.php");
?>
