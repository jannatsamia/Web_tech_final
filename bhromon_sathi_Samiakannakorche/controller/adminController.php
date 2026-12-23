<?php
session_start();
require_once "../model/userModel.php";
require_once "../model/destinationModel.php";
require_once "../model/bookingModel.php";
require_once "validation.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "Admin") {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION["full_name"];
$csrfToken = getCsrfToken();

$message = "";
if (isset($_SESSION["success"])) {
    $message = $_SESSION["success"];
    unset($_SESSION["success"]);
}

$errorMessage = "";
if (isset($_SESSION["error"])) {
    $errorMessage = $_SESSION["error"];
    unset($_SESSION["error"]);
}

$destName = $destLocation = $destCategory = $destPrice = "";
$destNameErr = $destLocationErr = $destCategoryErr = $destPriceErr = "";

$categoryImages = [
    "Beaches" => "Coxbazar.jpg",
    "Hills" => "sajek.png",
    "Forests" => "Ratargul.jpg",
    "Heritage" => "sreemangal.jpg",
    "Lakes" => "inani.jpeg"
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && !checkCsrfToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["error"] = "Invalid request. Please try again.";
    header("Location: admin-dashboard.php");
    exit();
}

$action = $_POST["action"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action === "approve") {
    $id = (int) ($_POST["id"] ?? 0);
    if ($id > 0 && approveBooking($id)) {
        $_SESSION["success"] = "Booking approved successfully!";
    } else {
        $_SESSION["error"] = "Booking not found or already approved.";
    }
    header("Location: admin-dashboard.php#manageBookings");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action === "delete_destination") {
    $id = (int) ($_POST["id"] ?? 0);
    if ($id > 0 && deleteDestination($id)) {
        $_SESSION["success"] = "Destination deleted successfully!";
    } else {
        $_SESSION["error"] = "Destination not found.";
    }
    header("Location: admin-dashboard.php#manageDestinations");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action === "add_destination") {

    $destName = test_input($_POST["destinationName"] ?? "");
    $destLocation = test_input($_POST["destinationLocation"] ?? "");
    $destCategory = test_input($_POST["destinationCategory"] ?? "");
    $destPrice = test_input($_POST["destinationPrice"] ?? "");

    if ($destName === "") {
        $destNameErr = "Destination name is required.";
    } elseif (!preg_match("/^[A-Za-z' -]{3,100}$/", $destName)) {
        $destNameErr = "Name must be at least 3 letters (letters, space, ' and - only).";
    } elseif (getDestinationByName($destName)) {
        $destNameErr = "This destination already exists.";
    }

    if ($destLocation === "") {
        $destLocationErr = "Location is required.";
    } elseif (strlen($destLocation) < 3) {
        $destLocationErr = "Location must be at least 3 characters.";
    }

    if ($destCategory === "") {
        $destCategoryErr = "Please select a category.";
    } elseif (!isset($categoryImages[$destCategory])) {
        $destCategoryErr = "Invalid category.";
    }

    if ($destPrice === "") {
        $destPriceErr = "Price is required.";
    } elseif (!preg_match("/^[0-9]+$/", $destPrice)) {
        $destPriceErr = "Price must be a number.";
    } elseif ($destPrice < 500 || $destPrice > 100000) {
        $destPriceErr = "Price must be between 500 and 100000.";
    }

    if ($destNameErr === "" && $destLocationErr === "" && $destCategoryErr === "" && $destPriceErr === "") {

        addDestination([
            "name" => $destName,
            "location" => $destLocation,
            "category" => $destCategory,
            "price" => (int) $destPrice,
            "image" => $categoryImages[$destCategory]
        ]);

        $_SESSION["success"] = "Destination added successfully!";
        header("Location: admin-dashboard.php#manageDestinations");
        exit();
    }
}

$travellers = getUsersByRole("Traveller");
$bookings = getAllBookings();
$destinations = getDestinations();

$pendingCount = 0;
foreach ($bookings as $booking) {
    if ($booking["status"] === "Pending") {
        $pendingCount++;
    }
}
?>
