<?php
$host = "localhost";
$user = "root";       // your XAMPP MySQL username
$pass = "";           // leave blank for default XAMPP setup
$db   = "baewear_db"; // must match your phpMyAdmin database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die(json_encode(["status"=>"error","message"=>"DB connection failed: " . $conn->connect_error]));
}
?>
