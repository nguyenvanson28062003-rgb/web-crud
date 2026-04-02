<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bai_tap_lon";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_errno) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>