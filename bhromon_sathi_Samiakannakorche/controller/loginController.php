<?php
session_start();
require_once "../model/userModel.php";
require_once "validation.php";

$role = $username = "";
$roleErr = $usernameErr = $passwordErr = $loginErr = "";

$username = $_COOKIE["last_username"] ?? "";

$successMessage = "";
if (isset($_SESSION["success"])) {
    $successMessage = $_SESSION["success"];
    unset($_SESSION["success"]);
}

if (($_GET["action"] ?? "") === "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["wrong_attempts"])) {
    $_SESSION["wrong_attempts"] = 0;
}
if (!isset($_SESSION["lock_until"])) {
    $_SESSION["lock_until"] = 0;
}

$csrfToken = getCsrfToken();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = test_input($_POST["role"] ?? "");
    $username = test_input($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!checkCsrfToken($_POST["csrf_token"] ?? "")) {
        $loginErr = "Invalid request. Please try again.";
    } elseif (time() < $_SESSION["lock_until"]) {
        $loginErr = "Login is locked. Try again after 1 minute.";
    } elseif ($role === "") {
        $roleErr = "Please select who you are.";
    } elseif ($role !== "Traveller" && $role !== "Hotel Manager" && $role !== "Admin") {
        $roleErr = "Invalid account type.";
    }

    if ($username === "") {
        $usernameErr = "Username is required.";
    } elseif (strlen($username) < 3) {
        $usernameErr = "Username must be at least 3 characters.";
    }

    if ($password === "") {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters.";
    }

    if ($loginErr === "" && $roleErr === "" && $usernameErr === "" && $passwordErr === "") {

        $user = checkLogin($username, $password, $role);

        if ($user) {

            session_regenerate_id(true);
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
            $_SESSION["wrong_attempts"] = 0;
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $role;

            setcookie("last_username", $username, [
                "expires" => time() + (7 * 24 * 60 * 60),
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);

            if ($role === "Traveller") {
                header("Location: traveller-dashboard.php");
            } elseif ($role === "Hotel Manager") {
                header("Location: hotel-dashboard.php");
            } else {
                header("Location: admin-dashboard.php");
            }
            exit();

        } else {

            $_SESSION["wrong_attempts"]++;
            $loginErr = "Wrong username or password! Attempt " . $_SESSION["wrong_attempts"] . " of 3.";

            if ($_SESSION["wrong_attempts"] >= 3) {
                $_SESSION["wrong_attempts"] = 0;
                $_SESSION["lock_until"] = time() + 60;
                $loginErr = "Too many wrong attempts, locked for 1 minute.";
            }
        }
    }
}
?>
