<?php include("../templates/header.php"); ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>

body{
    font-family: 'Inter', sans-serif;
    background:#f5f6f8;
}

/* PRINT */
@media print {
    body {
        margin: 0;
        background: white;
    }
}

.packing-wrapper{
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.packing-paper{
    width:820px;
    background:#ffffff;
    padding:45px;
    box-shadow:0 0 0 1px #ddd;
    font-size:14px;
    position:relative;
    box-sizing:border-box;
    margin:0 auto;
}

.company-title{
    font-size:22px;
    font-weight:600;
    margin-bottom:15px;
}

.input-line{
    width:100%;
    border:none;
    background:transparent;
    padding:6px 0;
    font-size:14px;
    outline:none;
}

.flex-row{
    display:flex;

    margin-top:30px;
}

.left-block{
    width:60%;
}

.right-block{
    width:35%;
    text-align:left; 
}

.details-table{
    width:100%;
}

.details-table td{
    padding:6px 0;
    white-space:nowrap;   
}

.details-table td:first-child{
    width:130px;         
    font-weight:600;
}


.packing-title{
    position:absolute;
    top:40px;
    right:40px;
    font-size:28px;
    font-weight:700;
    letter-spacing:1px;
    border:none;
    background:none;
    text-align:right;
}





.item-table{
    width:100%;
    border-collapse:collapse;
    margin-top:30px;
}

.item-table th{
    background:#6b6b6b;
    color:white;
    padding:12px;
    font-weight:600;
    text-align:left;
}

.item-table td{
    padding:14px 10px;
    border-bottom:1px solid #e5e5e5;
}

.item-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 10px;
    border-bottom:1px solid #e5e5e5;
}

.item-row:hover{
    background:#fafafa;
}

.item-row input{
    flex:1;
    margin-right:10px;
}

.item-row input:nth-child(1){
    flex:3;
}

.item-row input:nth-child(2), .item-row input:nth-child(3){
    flex:1;
    text-align:center;
}

.delete-btn{
    background:#f2f2f2;
    border:none;
    width:22px;
    height:22px;
    border-radius:50%;
    cursor:pointer;
    font-size:13px;
}

.delete-btn:hover{
    background:#ff4d4d;
    color:#fff;
}

.total-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#ececec;
    font-weight:600;
    padding:14px 10px;
    border:none;
}

.total-row span{
    flex:1;
    text-align:center;
}

.total-row span:first-child{
    flex:3;
    text-align:right;
}

.add-item{
    margin-top:10px;
    color:#1a8f2d;
    font-size:14px;
    cursor:pointer;
    border:none;
    background:none;
    padding:0;
    text-align:left;
}

.notes{
    margin-top:35px;
}

.notes textarea{
    width:60%;
}

.footer-powered{
    margin-top:60px;
    text-align:right;
    font-size:13px;
    color:#555;
}

.btn-pdf{
    display:block;
    margin:20px auto;
    background:#e63737;
    color:#fff;
    border:none;
    padding:10px 25px;
    border-radius:6px;
    font-weight:600;
    cursor:pointer;
}

</style>

<button class="btn-pdf" onclick="downloadPDF()">Get PDF</button>

<div class="packing-wrapper">
<div class="packing-paper" id="packingPDF">

    <input class="company-title" value="Your Company"><br>

    <input class="input-line" placeholder="Your Name">
    <input class="input-line" placeholder="Company’s Address">
    <input class="input-line" placeholder="City">
    <input class="input-line" placeholder="State/Province, ZIP/Postal code">
    <input class="input-line" placeholder="Country">

    <div class="flex-row">

        <div class="left-block">
            <strong>Bill to:</strong><br><br>

            <input class="input-line" placeholder="Customer Name">
            <input class="input-line" placeholder="Customer Address">
            <input class="input-line" placeholder="City">
            <input class="input-line" placeholder="State/Province, ZIP/Postal code">
            <input class="input-line" placeholder="Country">
        </div>

        <div class="right-block">
            <table class="details-table">
                <tr><td>Package #:</td><td><input class="input-line" placeholder="PS-12"></td></tr>
                <tr><td>Order Date:</td><td><input class="input-line" placeholder="Date"></td></tr>
                <tr><td>Package Date:</td><td><input class="input-line" placeholder="Date"></td></tr>
                <tr><td>Sales order #:</td><td><input class="input-line" placeholder="SO-12"></td></tr>
            </table>
        </div>

    </div>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width:60%">Item Description</th>
                <th style="width:20%; text-align:center;">Order Qty</th>
                <th style="width:20%; text-align:center;">Ship Qty</th>
            </tr>
        </thead>
    </table>

    <div id="itemList">
        <div class="item-row">
            <input class="input-line" placeholder="Enter item name/description">
            <input type="number" class="input-line orderQty" value="0">
            <input type="number" class="input-line shipQty" value="0">
            <button type="button" class="delete-btn">×</button>
        </div>
    </div>

    <div class="total-row">
        <span style="text-align:right;">TOTAL</span>
        <span id="totalOrder">0</span>
        <span id="totalShip">0</span>
    </div>

    <button class="add-item" type="button">+ Add Line Item</button>

    <div class="notes">
        <strong>Notes</strong><br>
        <textarea>It was great doing business with you.</textarea>
    </div>

    <input class="footer-powered" value="Powered by Inventory Tools">

</div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

    const addItemBtn = document.querySelector('.add-item');
    const itemList = document.getElementById('itemList');

    addItemBtn.addEventListener('click', function() {

        const row = document.createElement('div');
        row.classList.add("item-row");

        row.innerHTML = `
            <input class="input-line" placeholder="Enter item name/description">
            <input type="number" class="input-line orderQty" value="0">
            <input type="number" class="input-line shipQty" value="0">
            <button type="button" class="delete-btn">×</button>
        `;

        itemList.appendChild(row);
    });

    document.addEventListener("click", function(e){
        if(e.target.classList.contains("delete-btn")){
            e.target.closest(".item-row").remove();
            calculateTotal();
        }
    });

    document.addEventListener("input", function(e){
        if(e.target.classList.contains("orderQty") ||
           e.target.classList.contains("shipQty")){
            calculateTotal();
        }
    });

    function calculateTotal(){
        let totalOrder = 0;
        let totalShip = 0;

        document.querySelectorAll(".orderQty").forEach(q=>{
            totalOrder += parseInt(q.value) || 0;
        });

        document.querySelectorAll(".shipQty").forEach(q=>{
            totalShip += parseInt(q.value) || 0;
        });

        document.getElementById("totalOrder").innerText = totalOrder;
        document.getElementById("totalShip").innerText = totalShip;
    }

});

/* PDF FUNCTION */
function downloadPDF(){

    const element = document.getElementById("packingPDF");

    const opt = {
        margin: 0,
        filename: 'packing-slip.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'px', format: [820, 1100], orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
}

</script>

<?php include("../templates/footer.php"); ?>
