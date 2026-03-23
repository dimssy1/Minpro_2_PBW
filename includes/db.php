<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "portofolio_db"; // Pastikan nama DB di phpMyAdmin sama

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>