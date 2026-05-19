<?php
session_start();

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=sku_list.csv");

$output = fopen("php://output", "w");

fputcsv($output, ["Item Name", "Attribute 1", "Attribute 2", "Attribute 3", "Generated SKU"]);

foreach ($_SESSION["sku_list"] as $row) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>
