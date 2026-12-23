<?php
session_start();
require_once "../model/destinationModel.php";
require_once "../model/bookingModel.php";
require_once "validation.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "Traveller") {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$fullName = $_SESSION["full_name"];
$nameParts = explode(" ", $fullName);
$firstName = $nameParts[0];
$csrfToken = getCsrfToken();

$message = "";
if (isset($_SESSION["success"])) {
    $message = $_SESSION["success"];
    unset($_SESSION["success"]);
}

$bookingErr = "";
if (isset($_SESSION["error"])) {
    $bookingErr = $_SESSION["error"];
    unset($_SESSION["error"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["book"])) {

    $place = test_input($_POST["place"] ?? "");
    $error = "";

    if (!checkCsrfToken($_POST["csrf_token"] ?? "")) {
        $error = "Invalid request. Please try again.";
    } elseif ($place === "") {
        $error = "Please select a destination.";
    } else {
        $destination = getDestinationByName($place);

        if (!$destination) {
            $error = "This destination does not exist.";
        } elseif (hasPendingBooking($userId, $place)) {
            $error = "You already have a pending booking for " . $place . ".";
        }
    }

    if ($error === "") {
        addBooking($userId, $place, $destination["price"]);
        $_SESSION["success"] = "Your booking request for " . $place . " has been submitted.";
    } else {
        $_SESSION["error"] = $error;
    }

    header("Location: traveller-dashboard.php#bookings");
    exit();
}

$search = trim($_GET["search"] ?? "");
$category = $_GET["category"] ?? "all";
$categories = ["all", "Beaches", "Hills", "Forests", "Heritage", "Lakes"];

if (!in_array($category, $categories)) {
    $category = "all";
}

$destinations = searchDestinations($search, $category);
$bookings = getBookingsByUser($userId);
?>
