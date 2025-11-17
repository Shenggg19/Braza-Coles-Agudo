<?php
$host = "sql113.infinityfree.com";
$user = "if0_40415080";
$pass = "I7GwC0VOHB";
$dbname = "if0_40415080_crud_system"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

