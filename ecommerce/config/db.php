<?php
// Database connection settings (XAMPP defaults)
$host   = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "ecommerce_db";

// Change this if your folder name is different
define('BASE_URL', '/ecommerce/');

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
