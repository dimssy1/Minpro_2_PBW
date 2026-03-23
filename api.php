<?php
header("Content-Type: application/json");
include 'includes/db.php';

// 1. Ambil data Profile
$sql_profile = "SELECT * FROM profile LIMIT 1";
$result_profile = $conn->query($sql_profile);
$profile = $result_profile->fetch_assoc();

// 2. Ambil data Skills
$sql_skills = "SELECT * FROM skills";
$result_skills = $conn->query($sql_skills);
$skills = [];
while($row = $result_skills->fetch_assoc()) {
    $skills[] = $row;
}

// 3. Ambil data Certificates
$sql_certs = "SELECT * FROM certificates";
$result_certs = $conn->query($sql_certs);
$certs = [];
while($row = $result_certs->fetch_assoc()) {
    $certs[] = $row;
}

// Gabungkan semua ke dalam satu array JSON
echo json_encode([
    "profile" => $profile,
    "skills" => $skills,
    "certificates" => $certs
]);
?>