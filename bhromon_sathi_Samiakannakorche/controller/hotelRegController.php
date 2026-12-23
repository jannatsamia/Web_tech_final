<?php
session_start();
require_once "../model/userModel.php";
require_once "../model/hotelModel.php";
require_once "validation.php";

$hotelName = $email = $phone = $hotelLink = $license = $address = $postalCode = "";
$hotelNameErr = $emailErr = $passwordErr = $phoneErr = $hotelLinkErr = $licenseErr = $addressErr = $postalCodeErr = $formErr = "";

$csrfToken = getCsrfToken();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hotelName = test_input($_POST["hotelName"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = test_input($_POST["phone"] ?? "");
    $hotelLink = test_input($_POST["hotelLink"] ?? "");
    $license = test_input($_POST["license"] ?? "");
    $address = test_input($_POST["address"] ?? "");
    $postalCode = test_input($_POST["postalCode"] ?? "");

    if (!checkCsrfToken($_POST["csrf_token"] ?? "")) {
        $formErr = "Invalid request. Please try again.";
    }

    if ($hotelName === "") {
        $hotelNameErr = "Hotel name is required.";
    } elseif (strlen($hotelName) < 2) {
        $hotelNameErr = "Hotel name must contain at least 2 characters.";
    }

    if ($email === "") {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email address.";
    } elseif (emailExists($email, "Hotel Manager")) {
        $emailErr = "This email is already registered.";
    }

    if ($password === "") {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordErr = "Password must be at least 8 characters.";
    }

    if ($phone === "") {
        $phoneErr = "Contact number is required.";
    } elseif (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
        $phoneErr = "Enter a valid Bangladeshi phone number.";
    }

    if ($hotelLink !== "" && !filter_var($hotelLink, FILTER_VALIDATE_URL)) {
        $hotelLinkErr = "Enter a valid website link.";
    }

    if ($license === "") {
        $licenseErr = "Licence number is required.";
    } elseif (!preg_match("/^[A-Za-z0-9-]{3,50}$/", $license)) {
        $licenseErr = "Licence number can have letters, numbers and - only.";
    }

    if ($address === "") {
        $addressErr = "Address is required.";
    } elseif (strlen($address) < 10) {
        $addressErr = "Address must be at least 10 characters.";
    }

    if ($postalCode === "") {
        $postalCodeErr = "Postal code is required.";
    } elseif (!preg_match("/^\d{4}$/", $postalCode)) {
        $postalCodeErr = "Postal code must be 4 digits.";
    }

    if ($formErr === "" && $hotelNameErr === "" && $emailErr === "" && $passwordErr === "" && $phoneErr === ""
        && $hotelLinkErr === "" && $licenseErr === "" && $addressErr === "" && $postalCodeErr === "") {

        $hotelId = "HTL-" . rand(1000, 9999);
        while (usernameExists($hotelId) || hotelIdExists($hotelId)) {
            $hotelId = "HTL-" . rand(1000, 9999);
        }

        createUser([
            "role" => "Hotel Manager",
            "username" => $hotelId,
            "password" => $password,
            "full_name" => $hotelName,
            "email" => $email,
            "phone" => $phone
        ]);

        createHotel([
            "hotel_id" => $hotelId,
            "hotel_name" => $hotelName,
            "email" => $email,
            "phone" => $phone,
            "address" => $address,
            "website" => $hotelLink,
            "license" => $license,
            "postal_code" => $postalCode
        ]);

        $_SESSION["success"] = "Registration successful! Your Hotel ID is " . $hotelId . ". Use it to log in as Hotel Manager.";
        header("Location: login.php");
        exit();
    }
}
?>
