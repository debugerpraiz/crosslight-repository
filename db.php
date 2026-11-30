<?php
$conn = new mysqli("localhost", "root", "", "translight");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
