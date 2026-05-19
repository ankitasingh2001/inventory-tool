<?php
session_start();
include("../templates/header.php");
?>


<style>
.wrapper {
    display: flex;
    width: 100%;
    margin-top: 20px;
}

/* Left panel */
.left-box {
    width: 35%;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    margin-right: 20px;
    margin-left: 12px;
    border: 1px solid #d5e8ff;
}

.left-box label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

.left-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #9ec9f8;
}

/* Buttons */
.btn-primary {
    background: #0288d1;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    width: 100%;
    cursor: pointer;
    font-size: 16px;
}
.btn-primary:hover { background: #0277bd; }

.btn-secondary {
    background: #d9534f;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    width: 100%;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}

/* Right table */
.right-box {
    width: 65%;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #d5e8ff;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th, table td {
    border: 1px solid #b8d9ff;
    padding: 10px;
    text-align: center;
}

table th {
    background: #e4f1ff;
}

.header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.export-btn {
    background: red;
    padding: 8px 15px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
</style>

<h2 style="color:black; text-align: center;">Online <span style="color:red;">SKU Generator</span> for Inventory Management</h2>
<p style="text-align: center;">Generate clear SKU codes for your products instantly</p>

<div class="wrapper">

    <!-- LEFT FORM -->
    <div class="left-box">
        <form method="POST">

            <label>Character Count</label>
            <input type="number" name="char_count" value="3">

            <label>Separator</label>
            <input type="text" name="separator" value="/">

            <label>Item Name *</label>
            <input type="text" name="item_name" required>

            <label>Attribute 1 *</label>
            <input type="text" name="attr1" required>

            <label>Attribute 2</label>
            <input type="text" name="attr2">

            <label>Attribute 3</label>
            <input type="text" name="attr3">

            <button class="btn-primary" type="submit" name="add">Add</button>
            <button class="btn-secondary" type="submit" name="retain">Add & Retain</button>

        </form>
    </div>

    <!-- RIGHT TABLE -->
    <div class="right-box">
        <div class="header-row">
            <h3>Total Count:
                <?php
                if (!isset($_SESSION["sku_list"])) { $_SESSION["sku_list"] = []; }
                echo count($_SESSION["sku_list"]);
                ?>
            </h3>

            <button class="export-btn" onclick="window.location.href='sku_export.php'">Export as CSV</button>
        </div>

        <table>
            <tr>
                <th>Item Name</th>
                <th>Attribute 1</th>
                <th>Attribute 2</th>
                <th>Attribute 3</th>
                <th>Generated SKU</th>
            </tr>

            <?php
            if (isset($_POST['add']) || isset($_POST['retain'])) {
                $cc = $_POST['char_count'];
                $sep = $_POST['separator'];
                $item = $_POST['item_name'];
                $a1 = $_POST['attr1'];
                $a2 = $_POST['attr2'];
                $a3 = $_POST['attr3'];

                // SKU Logic
                function cut($word, $cc) {
                    return strtoupper(substr($word, 0, $cc));
                }

                $sku = cut($item, $cc) . $sep . cut($a1, $cc);

                if (!empty($a2)) $sku .= $sep . cut($a2, $cc);
                if (!empty($a3)) $sku .= $sep . cut($a3, $cc);

                $_SESSION["sku_list"][] = [
                    "item" => $item,
                    "a1" => $a1,
                    "a2" => $a2,
                    "a3" => $a3,
                    "sku" => $sku
                ];
            }

            foreach ($_SESSION["sku_list"] as $row) {
                echo "<tr>
                        <td>{$row['item']}</td>
                        <td>{$row['a1']}</td>
                        <td>{$row['a2']}</td>
                        <td>{$row['a3']}</td>
                        <td><b>{$row['sku']}</b></td>
                      </tr>";
            }
            ?>
        </table>

    </div>

</div>

<!-- ===================== SKU FAQ SECTION ===================== -->

<style>
.faq-section {
    width: 70%;
    margin: 60px auto;
}

.faq-title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 30px;
}

.faq-wrapper {
    background: #fff;
    border-radius: 10px;
    padding: 0;
}

.faq-row {
    border-bottom: 1px solid #e5e5e5;
    padding: 18px 10px;
}

.faq-question {
    font-size: 14px;
    color: #333;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.faq-arrow {
    font-size: 12px;
    transition: 0.3s ease;
}

.faq-answer {
    display: none;
    font-size: 14px;
    color: #666;
    margin-top: 10px;
    line-height: 1.6;
    padding-right: 25px;
}

.faq-answer.open {
    display: block;
}

.faq-row.active .faq-arrow {
    transform: rotate(180deg);
}
</style>


<div class="faq-section">
    <div class="faq-title">Frequently Asked Questions</div>

    <div class="faq-wrapper">

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                What is SKU?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                SKU stands for Stock Keeping Unit, a unique code used to track products in inventory.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                What is a SKU generator?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                A SKU generator helps create standardized codes automatically for easy item tracking.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                What is the best way of managing the SKU effectively?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                Using consistent attribute-based SKU structure helps in better search, tracking, and reporting.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                How do I decide the attributes of the items?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                Choose attributes like brand, color, size, and model which identify each unique item.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                How is the order decided?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                The SKU format order depends on your business—usually by category → brand → details.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                What are some basics for deciding the SKU of an item?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                Keep SKUs short, unique, readable, and attribute-based for accurate inventory management.
            </div>
        </div>

        <div class="faq-row" onclick="toggleSKUFAQ(this)">
            <div class="faq-question">
                How SKU is different from serial or batch number?
                <span class="faq-arrow">&#9660;</span>
            </div>
            <div class="faq-answer">
                SKU describes product identity; serial/batch numbers track individual units.
            </div>
        </div>

    </div>
</div>


<script>
function toggleSKUFAQ(clickedRow) {
    const allRows = document.querySelectorAll('.faq-row');
    const allAnswers = document.querySelectorAll('.faq-answer');

    allRows.forEach((row, index) => {
        const answer = allAnswers[index];

        if (row === clickedRow) {
            // Toggle clicked one
            row.classList.toggle("active");
            answer.classList.toggle("open");
        } else {
            // Close others
            row.classList.remove("active");
            answer.classList.remove("open");
        }
    });
}
</script>



<?php include("../templates/footer.php"); ?>

