<?php
$host = "localhost";
$user = "root";//colomb21_medicheks_verifycert
$pass = "";//Aj!th2611
$db = "colomb21_medicheks_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
