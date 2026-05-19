<?php
$connection = new mysqli("localhost", "root", "Ankita@234", "inventory_project");

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}
?>
