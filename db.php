<?php
$host = "127.0.0.1";
$user = "root";       // Default XAMPP/WAMP username
$pass = "";           // Default XAMPP/WAMP password (empty)
$dbname = "monify_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>