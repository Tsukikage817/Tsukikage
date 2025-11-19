<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// InfinityFree üçün MySQL bağlantısı
$host = "sql301.infinityfree.com";   // paneldə göstərilən host
$user = "if0_40204077";              // paneldəki username
$pass = "ELZ7OrNvQ03Yt";              // “MySQL Databases” bölməsindəki şifrə
$db   = "if0_40204077_tsukikage";    // verilənlər bazasının adı

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("❌ Verilənlər bazasına qoşulma alınmadı: " . mysqli_connect_error());
}
// echo "✅ Baza bağlantısı uğurludur!";
?>
