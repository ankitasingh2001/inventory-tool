<?php
$host = getenv('DB_HOST') ?: "localhost";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') ?: "Ankita@234";
$name = getenv('DB_NAME') ?: "inventory_project";

$connection = new mysqli($host, $user, $pass, $name);

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}
?>
