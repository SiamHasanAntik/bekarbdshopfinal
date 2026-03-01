<?php
$host = "localhost";
$user = "root"; // Default user root hoy
$pass = "";     // Localhost-e password thake na
$dbname = "sksa_db"; // Ei nam-e database banaben

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>