<?php
session_start();
require_once "../model/hotelModel.php";
require_once "validation.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "Hotel Manager") {
    header("Location: login.php");
    exit();
}

$hotelId = $_SESSION["username"];
$csrfToken = getCsrfToken();

$hotelNameErr = $hotelEmailErr = $hotelPhoneErr = $hotelAddressErr = "";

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

$hotel = getHotel($hotelId);

if (!$hotel) {
    header("Location: login.php");
    exit();
}

$hotelName = $hotel["hotel_name"];
$hotelEmail = $hotel["email"];
$hotelPhone = $hotel["phone"];
$hotelAddress = $hotel["address"];
$topbarName = $hotel["hotel_name"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && !checkCsrfToken($_POST["csrf_token"] ?? "")) {
    $_SESSION["error"] = "Invalid request. Please try again.";
    header("Location: hotel-dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_profile"])) {

    $hotelName = test_input($_POST["hotelName"] ?? "");
    $hotelEmail = test_input($_POST["hotelEmail"] ?? "");
    $hotelPhone = test_input($_POST["hotelPhone"] ?? "");
    $hotelAddress = test_input($_POST["hotelAddress"] ?? "");

    if ($hotelName === "") {
        $hotelNameErr = "Hotel name is required.";
    } elseif (strlen($hotelName) < 3) {
        $hotelNameErr = "Hotel name must be at least 3 characters.";
    }

    if ($hotelEmail === "") {
        $hotelEmailErr = "Email is required.";
    } elseif (!filter_var($hotelEmail, FILTER_VALIDATE_EMAIL)) {
        $hotelEmailErr = "Invalid email address.";
    }

    if ($hotelPhone === "") {
        $hotelPhoneErr = "Phone number is required.";
    } elseif (!preg_match("/^01[0-9]{9}$/", $hotelPhone)) {
        $hotelPhoneErr = "Phone must be 11 digits and start with 01.";
    }

    if ($hotelAddress === "") {
        $hotelAddressErr = "Address is required.";
    } elseif (strlen($hotelAddress) < 10) {
        $hotelAddressErr = "Address must be at least 10 characters.";
    }

    if ($hotelNameErr === "" && $hotelEmailErr === "" && $hotelPhoneErr === "" && $hotelAddressErr === "") {

        $newHotel = [
            "hotel_id" => $hotelId,
            "hotel_name" => $hotelName,
            "email" => $hotelEmail,
            "phone" => $hotelPhone,
            "address" => $hotelAddress
        ];
        updateHotel($newHotel);

        $_SESSION["success"] = "Hotel profile saved successfully!";
        header("Location: hotel-dashboard.php#profile");
        exit();
    }
}
?>
