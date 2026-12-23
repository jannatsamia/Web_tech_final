<?php
session_start();
require_once "../model/userModel.php";
require_once "../model/travellerModel.php";
require_once "validation.php";

$name = $email = $nid = $phone = $dob = $gender = $nationality = $address = $postal = "";
$nameErr = $emailErr = $passwordErr = $nidErr = $phoneErr = $dobErr = $genderErr = $nationalityErr = $addressErr = $postalErr = $formErr = "";

$csrfToken = getCsrfToken();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = test_input($_POST["name"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $nid = test_input($_POST["nid"] ?? "");
    $phone = test_input($_POST["phone"] ?? "");
    $dob = test_input($_POST["dob"] ?? "");
    $gender = test_input($_POST["gender"] ?? "");
    $nationality = test_input($_POST["nationality"] ?? "");
    $address = test_input($_POST["address"] ?? "");
    $postal = test_input($_POST["postal"] ?? "");

    if (!checkCsrfToken($_POST["csrf_token"] ?? "")) {
        $formErr = "Invalid request. Please try again.";
    }

    if ($name === "") {
        $nameErr = "Name is required.";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $nameErr = "Only letters are allowed.";
    }

    if ($email === "") {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email address.";
    } elseif (emailExists($email, "Traveller") || usernameExists($email)) {
        $emailErr = "This email is already registered.";
    }

    if ($password === "") {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordErr = "Password must contain at least 8 characters.";
    }

    if ($nid === "") {
        $nidErr = "NID is required.";
    } elseif (!preg_match("/^(\d{10}|\d{13}|\d{17})$/", $nid)) {
        $nidErr = "NID must contain 10, 13 or 17 digits.";
    } elseif (nidExists($nid)) {
        $nidErr = "This NID is already registered.";
    }

    if ($phone === "") {
        $phoneErr = "Phone number is required.";
    } elseif (!preg_match("/^01\d{9}$/", $phone)) {
        $phoneErr = "Enter a valid 11-digit phone number starting with 01.";
    }

    if ($dob === "") {
        $dobErr = "Date of birth is required.";
    } elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $dob) || strtotime($dob) === false) {
        $dobErr = "Invalid date.";
    } elseif (strtotime($dob) > time()) {
        $dobErr = "Date of birth cannot be in the future.";
    }

    if ($gender === "") {
        $genderErr = "Please select your gender.";
    } elseif ($gender !== "Male" && $gender !== "Female" && $gender !== "Others") {
        $genderErr = "Invalid gender.";
    }

    if ($nationality === "") {
        $nationalityErr = "Please select your nationality.";
    } elseif ($nationality !== "Bangladeshi" && $nationality !== "Foreigner") {
        $nationalityErr = "Invalid nationality.";
    }

    if ($address === "") {
        $addressErr = "Present address is required.";
    } elseif (strlen($address) < 10) {
        $addressErr = "Address must be at least 10 characters.";
    }

    if ($postal === "") {
        $postalErr = "Postal code is required.";
    } elseif (!preg_match("/^\d{4}$/", $postal)) {
        $postalErr = "Postal code must contain exactly 4 digits.";
    }

    if ($formErr === "" && $nameErr === "" && $emailErr === "" && $passwordErr === "" && $nidErr === ""
        && $phoneErr === "" && $dobErr === "" && $genderErr === "" && $nationalityErr === ""
        && $addressErr === "" && $postalErr === "") {

        $userId = createUser([
            "role" => "Traveller",
            "username" => $email,
            "password" => $password,
            "full_name" => $name,
            "email" => $email,
            "phone" => $phone
        ]);

        addTraveller([
            "user_id" => $userId,
            "nid" => $nid,
            "dob" => $dob,
            "gender" => $gender,
            "nationality" => $nationality,
            "address" => $address,
            "postal_code" => $postal
        ]);

        $_SESSION["success"] = "Registration successful! Log in as Traveller with your email.";
        header("Location: login.php");
        exit();
    }
}
?>
