<?php
$conn = new mysqli("localhost", "root", "", "online_exam");
if ($conn->connect_error) {
    die("Database connection failed");
}
session_start();
?>
