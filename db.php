<?php
$host = "localhost";
$dbname = "quiz_system";
$user = "root";      // Tavs MySQL lietotājvārds
$pass = "root";          // Tavs MySQL parole

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Savienojums neizdevās: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");  // Nodrošina UTF-8 atbalstu
?>
