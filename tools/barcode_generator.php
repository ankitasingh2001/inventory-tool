<?php include("../templates/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Barcode Generator</title>

<style>

body {
    margin: 0;
    background: #ffffff;
    font-family: Arial, sans-serif;
}

/* Main Content Wrapper */
.main-content {
    padding: 40px;
}

/* Heading Section */
.heading-box {
    background: #ffecc2;
    padding: 35px;
    text-align: center;
    border-radius: 10px;
    margin-bottom: 40px;
}

.heading-box h2 {
    margin: 0;
    font-size: 32px;
    font-weight: bold;
    color: #b30000;
}

.heading-box p {
    font-size: 15px;
    color: #333;
    margin-top: 10px;
}

/* Card Layout */
.generator-card {
    width: 100%;
    max-width: 1000px;
    background: white;
    margin: auto;
    padding: 30px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    gap: 35px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

/* LEFT FORM AREA */
.form-area {
    width: 45%;
}

.form-area label {
    font-size: 14px;
    font-weight: 600;
    color: #222;
}

.input-box {
    margin-top: 7px;
}

input[type="text"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #bbb;
    font-size: 15px;
}

input[type="radio"] {
    margin-right: 7px;
    margin-bottom: 7px;
}

.error-box {
    padding: 10px;
    background: #ffe8e8;
    color: #d80000;
    border: 1px solid #ffb3b3;
    margin-top: 10px;
    border-radius: 6px;
    display: none;
}

.btn-generate {
    background: #e53935;
    color: white;
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
}

.btn-generate:hover {
    background: #c62828;
}

/* RIGHT PREVIEW AREA */
.preview-area {
    width: 55%;
}

.preview-box {
    width: 100%;
    height: 260px;
    border: 1px solid #ddd;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
}

.preview-box img {
    max-width: 100%;
}

.download-row {
    display: flex;
    align-items: center;
    gap: 15px;
}

.download-section {
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

select {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #aaa;
}

.download-btn {
    background: #e63946;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    font-size: 15px;
}

.download-btn:hover {
    background: #c72c38;
}

</style>
</head>
<body>

<div class="main-content">

    <!-- HEADING -->
    <div class="heading-box">
        <h2> Barcode Generator</h2>
        <p>A free and easy-to-use tool to generate barcodes instantly.</p>
    </div>

    <!-- CARD -->
    <div class="generator-card">

        <!-- LEFT SECTION -->
        <div class="form-area">

            <label>Barcode type *</label>
            <div class="input-box">
                <label><input type="radio" name="type" value="ean13" checked> EAN-13</label><br>
                <label><input type="radio" name="type" value="upca"> UPC-A</label><br>
                <label><input type="radio" name="type" value="code39"> Code-39</label><br>
                <label><input type="radio" name="type" value="itf"> ITF</label>
            </div>

            <br>

            <label>Barcode data *</label>
            <input type="text" id="barcodeData" placeholder="Enter barcode value">

            <div id="errorMessage" class="error-box"></div>

            <button class="btn-generate" onclick="generateBarcode()">Generate Barcode</button>
        </div>

        <!-- RIGHT SECTION -->
        <div class="preview-area">

            <div class="preview-box">
                <span id="placeholder">Your barcode will appear here</span>
                <img id="barcodeImg" style="display:none;">
            </div>

            <div class="download-section">
                <div class="download-row">
                    <label>Download as :</label>
                    <select id="format">
                        <option value="png">png</option>
                        <option value="jpeg">jpeg</option>
                    </select>
                </div><br>

                <button class="download-btn" onclick="downloadBarcode()">Download Barcode</button>
            </div>

        </div>

    </div>
</div>


<script>

function generateBarcode() {

    const type = document.querySelector('input[name="type"]:checked').value;
    const data = document.getElementById("barcodeData").value.trim();
    const error = document.getElementById("errorMessage");

    error.style.display = "none";
    error.textContent = "";

    if (data === "") {
        error.style.display = "block";
        error.textContent = "Invalid data entered, please enter the correct data";
        return;
    }

    let valid = false;
    if (type === "ean13") valid = /^\d{13}$/.test(data);
    if (type === "upca") valid = /^\d{12}$/.test(data);
    if (type === "code39") valid = /^[A-Z0-9\-\.\s\$\/\+%]*$/.test(data);
    if (type === "itf") valid = /^\d+$/.test(data) && data.length % 2 === 0;

    if (!valid) {
        error.style.display = "block";
        error.textContent = "Invalid data entered, please enter the correct data";
        return;
    }

    const url = `https://bwipjs-api.metafloor.com/?bcid=${type}&text=${data}&scale=3`;

    const img = document.getElementById("barcodeImg");
    img.src = url;
    img.style.display = "block";

    document.getElementById("placeholder").style.display = "none";
}


function downloadBarcode() {
    const img = document.getElementById("barcodeImg");

    if (!img.src) {
        alert("Generate barcode first!");
        return;
    }

    const format = document.getElementById("format").value;

    // Fetch the image as blob to avoid CORS
    fetch(img.src)
        .then(response => response.blob())
        .then(blob => {
            const objectURL = URL.createObjectURL(blob);
            const tempImg = new Image();
            tempImg.onload = function() {
                const canvas = document.createElement("canvas");
                const ctx = canvas.getContext("2d");
                canvas.width = tempImg.naturalWidth;
                canvas.height = tempImg.naturalHeight;
                if (format === 'jpeg') {
                    ctx.fillStyle = 'white';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                }
                ctx.drawImage(tempImg, 0, 0);

                canvas.toBlob(function(blob) {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement("a");
                    link.href = url;
                    link.download = `barcode.${format}`;
                    link.click();
                    URL.revokeObjectURL(url);
                }, `image/${format}`);
                URL.revokeObjectURL(objectURL); // Clean up
            };
            tempImg.src = objectURL;
        })
        .catch(error => {
            console.error('Error fetching image:', error);
            alert('Failed to download barcode. Please try again.');
        });
}

</script>

<!-- ===================== WHAT IS A BARCODE SECTION ===================== -->

<style>
.info-section {
    width: 80%;
    margin: 80px auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-text {
    width: 50%;
}

.info-text h2 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 15px;
}

.info-text p {
    font-size: 15px;
    color: #444;
    line-height: 1.7;
}

.info-image {
    width: 45%;
    text-align: center;
}

.info-image img {
    width: 60%;
    opacity: 0.9;
}

/* TYPES OF BARCODES SECTION */
.types-section {
    width: 80%;
    margin: 70px auto;
    text-align: center;
}

.types-section h2 {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 40px;
}

.type-grid {
    display: flex;
    justify-content: space-between;
}

.type-box {
    width: 23%;
    text-align: left;
}

.type-box h3 {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
}

.type-box p {
    font-size: 14px;
    line-height: 1.6;
    color: #444;
}
</style>

<!-- WHAT IS BARCODE -->
<div class="info-section">

    <div class="info-text">
        <h2>What is a barcode?</h2>
        <p>
            A barcode is a visual representation of an item's identifying information.
            It's made up of parallel black lines called bars. The width of each bar and the
            space between them can be read by optical scanners. Once scanned, the system
            identifies the product instantly.
        </p>
    </div>

   <div style="width:50%; text-align:center;">
         <img src="https://barcode.tec-it.com/barcode.ashx?data=123456789012&code=Code128&dpi=96"
         alt="Generated Barcode"
         style="width: 60%; max-width:300px; margin-bottom:20px;">
    </div>


</div>

<!-- TYPES OF BARCODES -->
<div class="types-section">

    <h2>Types of barcodes</h2>

    <div class="type-grid">

        <div class="type-box">
            <h3>EAN-13</h3>
            <p>
                EAN-13 barcodes are used at POS terminals in supermarkets. They contain a country code,
                a producer code, an item number, and a check digit.
            </p>
        </div>

        <div class="type-box">
            <h3>Code 39</h3>
            <p>
                Code 39 is a variable-length barcode that uses uppercase letters, digits (0–9),
                and select special characters. Often used in warehouses.
            </p>
        </div>

        <div class="type-box">
            <h3>UPC-A</h3>
            <p>
                Universal Product Code (UPC-A) is commonly used for products sold in the U.S.
                It contains manufacturer and product identifiers.
            </p>
        </div>

        <div class="type-box">
            <h3>ITF</h3>
            <p>
                ITF barcodes are numeric-only and widely used for printing on corrugated boxes
                and warehouse packaging.
            </p>
        </div>

    </div>

</div>


<!-- ===================== FAQ SECTION ===================== -->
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
    color: black;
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
    color: black;
}

.faq-arrow {
    transition: 0.3s ease;
    font-size: 12px;
    color: black;
}

.faq-answer {
    display: none;
    padding: 0 25px 15px 25px;
    font-size: 14px;
    color: black;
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

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">What do I do after I generate a barcode?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            After generating your barcode, download it as an image and print or attach it to your products, labels, or packaging. You may also store it in your inventory system.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">How is a barcode different from an SKU?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            A barcode is a machine-readable graphic for scanning, while an SKU is a human-readable code for internal product identification.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">How do I choose the right barcode?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Use EAN-13/UPC-A for retail, Code-39/128 for internal use, ITF for cartons, and QR codes when you need to store larger data like URLs.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">What are 1D and 2D barcodes?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            1D barcodes are linear codes (UPCA, EAN13). 2D barcodes like QR Codes store more data in square patterns.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">Are my barcodes unique to my organization?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Internal barcodes can be anything you choose, but retail barcodes must be purchased from GS1 to be globally unique.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">Does my barcode also contain my country code?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Only EAN-13 barcodes include a country prefix from GS1, which identifies where the company is registered.
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <span class="faq-question">How are barcodes used in the package service industry?</span>
            <span class="faq-arrow">&#9660;</span>
        </div>
        <div class="faq-answer">
            Courier services use barcodes for parcel tracking, sorting, routing, and scanning at checkpoints, mainly using Code-128 or QR codes.
        </div>

    </div>
</div>

<script>
function toggleFAQ(clickedItem) {
    const allItems = document.querySelectorAll('.faq-item');
    const allAnswers = document.querySelectorAll('.faq-answer');

    allItems.forEach((item, index) => {
        const answer = allAnswers[index];

        if (item === clickedItem) {
            // Toggle clicked FAQ
            item.classList.toggle("active");
            answer.classList.toggle("open");
        } else {
            // Close every other FAQ
            item.classList.remove("active");
            answer.classList.remove("open");
        }
    });
}
</script>

</body>
</html>
<?php include("../templates/footer.php"); ?>
