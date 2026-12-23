<?php
require_once "../model/roomModel.php";
require_once "validation.php";

$roomName = $roomType = $price = $guests = $available = $description = "";
$facilities = [];
$roomNameErr = $roomTypeErr = $priceErr = $guestsErr = $availableErr = $facilityErr = $descriptionErr = "";
$editId = 0;

if (isset($_GET["edit"])) {
    $editRoom = getRoomById((int) $_GET["edit"], $hotelId);
    if ($editRoom) {
        $editId = $editRoom["id"];
        $roomName = $editRoom["room_name"];
        $roomType = $editRoom["room_type"];
        $price = $editRoom["price"];
        $guests = $editRoom["guests"];
        $available = $editRoom["available"];
        $description = $editRoom["description"];
        $facilities = explode(", ", $editRoom["facilities"]);
    }
}

$action = $_POST["action"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action === "delete") {

    $id = (int) ($_POST["id"] ?? 0);

    if ($id > 0 && deleteRoom($id, $hotelId)) {
        $_SESSION["success"] = "Room deleted successfully!";
    } else {
        $_SESSION["error"] = "Could not delete the room.";
    }

    header("Location: hotel-dashboard.php#rooms");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && ($action === "add" || $action === "update")) {

    $editId = (int) ($_POST["id"] ?? 0);

    $roomName = test_input($_POST["roomName"] ?? "");
    $roomType = test_input($_POST["roomType"] ?? "");
    $price = test_input($_POST["price"] ?? "");
    $guests = test_input($_POST["guests"] ?? "");
    $available = test_input($_POST["available"] ?? "");
    $description = test_input($_POST["description"] ?? "");
    $facilities = $_POST["facility"] ?? [];

    if ($roomName === "") {
        $roomNameErr = "Room name is required.";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $roomName)) {
        $roomNameErr = "Only letters and spaces are allowed.";
    }

    if ($roomType === "") {
        $roomTypeErr = "Please select a room type.";
    } elseif ($roomType !== "Standard" && $roomType !== "Deluxe" && $roomType !== "Suite") {
        $roomTypeErr = "Invalid room type.";
    }

    if ($price === "") {
        $priceErr = "Price is required.";
    } elseif (!preg_match("/^[0-9]+$/", $price)) {
        $priceErr = "Price must be a number.";
    } elseif ($price < 500 || $price > 50000) {
        $priceErr = "Price must be between 500 and 50000.";
    }

    if ($guests === "") {
        $guestsErr = "Max guests is required.";
    } elseif (!preg_match("/^[1-6]$/", $guests)) {
        $guestsErr = "Guests must be a number from 1 to 6.";
    }

    if ($available === "") {
        $availableErr = "Available rooms is required.";
    } elseif (!preg_match("/^[0-9]+$/", $available)) {
        $availableErr = "Available rooms must be a number.";
    }

    if (count($facilities) === 0) {
        $facilityErr = "Select at least one facility.";
    }

    if ($description === "") {
        $descriptionErr = "Description is required.";
    } elseif (strlen($description) < 10) {
        $descriptionErr = "Description must be at least 10 characters.";
    }

    if ($roomNameErr === "" && $roomTypeErr === "" && $priceErr === "" && $guestsErr === ""
        && $availableErr === "" && $facilityErr === "" && $descriptionErr === "") {

        $room = [
            "id" => $editId,
            "hotel_id" => $hotelId,
            "room_name" => $roomName,
            "room_type" => $roomType,
            "price" => (int) $price,
            "guests" => (int) $guests,
            "available" => (int) $available,
            "facilities" => implode(", ", $facilities),
            "description" => $description
        ];
        if ($action === "add") {
            addRoom($room);
            $_SESSION["success"] = "Room added successfully!";
        } elseif ($editId > 0 && updateRoom($room)) {
            $_SESSION["success"] = "Room updated successfully!";
        } else {
            $_SESSION["error"] = "Could not update the room.";
        }

        header("Location: hotel-dashboard.php#rooms");
        exit();
    }
}

$roomRows = getRooms($hotelId);

$totalRooms = 0;
$roomTypes = count($roomRows);
foreach ($roomRows as $row) {
    $totalRooms = $totalRooms + $row["available"];
}
?>
