<?php

/** Config - ADMIN DASHBOARD section */
define('SECTION', 'admin_dashboard');
define('DESTINATION_CATEGORIES', ['Beaches', 'Hills', 'Forests', 'Heritage', 'Lakes']);

require_once dirname(__DIR__) . '/config.php';

$conn = new mysqli("localhost", "root", "", "bhromon_sathi");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

