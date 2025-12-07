<?php
$servername = "sql110.infinityfree.com";
$username   = "if0_40367518";
$password   = "KowsthubaMN2012";  // ← change this
$dbname     = "if0_40367518_studentdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
