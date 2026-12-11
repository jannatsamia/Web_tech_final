<?php
$conn = new mysqli("localhost", "root", "", "bhromon_sathi");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
