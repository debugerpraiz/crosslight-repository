<?php
$servername = "localhost";
$username = "root";
$password = ""; // default for XAMPP
$dbname = "translight"; // <-- change this to your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Connection successful
?>

