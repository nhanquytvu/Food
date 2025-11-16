<?php
$host = "db";
$user = "root";
$pass = "root";
$dbname = "QLChiTieuAnUong";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
