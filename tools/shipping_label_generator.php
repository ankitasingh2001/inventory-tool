<?php include("../templates/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shipping Label Generator</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<!-- JsBarcode Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js"></script>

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

body {
    background: #ffffff;
    font-family: "Inter", sans-serif;
    margin: 0;
    padding: 20px;
}
.main-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}
.btn-pdf {
    margin: 0 auto 20px auto;
    padding: 8px 16px;
    background: #76b2fb;
    color: white;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    display: inline-block;
}
.label-box {
    width: 450px;
    background: white;
    border-radius: 12px;
    border: 1px solid black;
    padding: 25px;
    display: flex;
    flex-direction: column;
    align-items: stretch;
}
.top-section {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}
.left-section {
    display: flex;
    flex-direction: column;
    align-items: left;
    width: 45%;
}
.right-section {
    width: 45%;
}
.divider {
    width: 1px;
    height: 220px;
    background: #100101;
    margin: 0 10px;
}
.form-section {
    flex: 1;
}
.label-box h3 {
    margin: 18px 0 10px 0;
    font-size: 16px;
}
label {
    font-size: 13px;
    font-weight: 600;
}
input, select {
    width: 80%;
    padding: 7px 10px;
    border: none;
    background: transparent;
    border-radius: 0;
    margin-top: 4px;
    margin-bottom: 10px;
    font-size: 14px;
}
.two-col {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.col {
    width: 45%;
}
.line {
    width: 100%;
    height: 1px;
    background: #0a0000;
    margin: 0;
}
.big-P {
    font-size: 70px;
    font-weight: 900;
    text-align: center;
    padding-bottom: 5px;
}
.footer {
    text-align: center;
    font-size: 12px;
    opacity: 0.7;
    padding-top: 20px;
}

</style>

<div class="top-banner">
    <h2 style="color:black;"><span>Paying Slip</span> Generator</h2>
    <p>Create accurate shipping labels instantly with all essential shipment details.</p>
</div>

</head>
<body>

<button class="btn-pdf" style="display: block; margin: 0 auto;" onclick="downloadPDF()">Get PDF</button><br>


<div class="main-wrapper">
    <div class="label-box" id="labelPDF">

        <div class="top-section">
            <div class="left-section">
                <div class="big-P" id="bigLetter">P</div>
                <div class="service-type">
                    <label>Service Type:</label>
                    <select id="serviceType">
                        <option>Priority Mail</option>
                        <option>Standard</option>
                        <option>Express</option>
                    </select>
                </div>
            </div>
            <div class="divider"></div>
                <div class="right-section">
                <div class="return-to">
                    <label>(Shipped by)<br>If undelivered return to:</label>
                    <input type="text" placeholder="Name">
                    <input type="text" placeholder="Address">
                    <input type="text" placeholder="City">
                    <input type="text" placeholder="Country">
                </div>
            </div>
        </div>

        <div class="line"></div>

        <div class="two-col">
            <div class="col">
                <label>Ship to:</label>
                <input type="text" placeholder="Name">
                <input type="text" placeholder="Address">
                <input type="text" placeholder="City">
                <input type="text" placeholder="Country">
            </div>

            <div class="divider"></div>

            <div class="col"><br><br><br>
                <label>Payment Mode:</label>
                <select>
                    <option>Online</option>
                    <option>COD</option>
                </select>
            </div>
        </div>

        <div class="line"></div>

        <div class="form-section">

            <h5>Package Details:</h5>

            <div class="top-section">
                <div class="left-section">
                    <label>Order Date:</label>
                    <input type="date">
                    <label>Weight:</label>
                    <input type="text" placeholder="e.g., 5kg">
                    <label>Carrier / Delivery Partner Name:</label>
                    <input type="text" placeholder="Add your carrier name">
                </div>
                <div class="right-section">
                    <label>Ship Date:</label>
                    <input type="date">
                    <label>SO Number:</label>
                    <input type="text" placeholder="SO-12">
                </div>
            </div>

            <div class="line"></div>

            <!-- TRACKING ID -->
            <label>Tracking ID:</label>
            <input type="text" id="trackInput" oninput="autoBarcode()" placeholder="123456">

            <!-- BARCODE DISPLAY BOX -->
            <div id="barcodeBox" 
                 style="margin-top:15px; padding:20px; border:1px dashed #aaa; border-radius:8px; text-align:center;">
                <span style="opacity:0.6;">Your barcode will appear here</span>
            </div>

            <div class="line"></div><br>

            <label>Delivery Instructions:</label>
            <input type="text" placeholder="Handle with care">

            <div class="footer">
                Powered by Inventory Tools
            </div>
        </div>

    </div>
</div>

<script>

function updateBigLetter() {
    const select = document.getElementById('serviceType');
    const bigLetter = document.getElementById('bigLetter');
    const selectedValue = select.value;
    let letter = 'P';
    if (selectedValue === 'Standard') letter = 'S';
    else if (selectedValue === 'Express') letter = 'E';
    bigLetter.textContent = letter;
} 

/* AUTO BARCODE */
function autoBarcode() {
    let value = document.getElementById("trackInput").value.trim();

    if (value === "") {
        document.getElementById("barcodeBox").innerHTML =
            "<span style='opacity:0.6;'>Your barcode will appear here</span>";
        return;
    }

    document.getElementById("barcodeBox").innerHTML = "<svg id='barcode'></svg>";

    JsBarcode("#barcode", value, {
        format: "CODE128",
        width: 2,
        height: 40,
        displayValue: true,
        lineColor: "#000"
    });
}

/* PDF download – barcode auto included */
function downloadPDF() {
    autoBarcode(); 
    const element = document.getElementById("labelPDF");
    html2pdf().from(element).save("shipping_label.pdf");
}

document.addEventListener('DOMContentLoaded', function() {
    updateBigLetter();
    document.getElementById('serviceType').addEventListener('change', updateBigLetter);

    autoBarcode(); // Load-time barcode (in case)
});

</script>

</body>
</html>
<?php include("../templates/footer.php"); ?>
