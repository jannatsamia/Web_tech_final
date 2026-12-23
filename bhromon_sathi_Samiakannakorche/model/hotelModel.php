<?php
require_once "db.php";

function getHotel($hotelId)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT hotel_id, hotel_name, email, phone, address FROM hotels WHERE hotel_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $hotelId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $hotel = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $hotel;
}

function updateHotel($hotel)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE hotels SET hotel_name = ?, email = ?, phone = ?, address = ? WHERE hotel_id = ?");
    mysqli_stmt_bind_param($stmt, "sssss", $hotel["hotel_name"], $hotel["email"], $hotel["phone"], $hotel["address"], $hotel["hotel_id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function hotelIdExists($hotelId)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM hotels WHERE hotel_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $hotelId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function createHotel($hotel)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO hotels (hotel_id, hotel_name, email, phone, address, website, license, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $hotel["hotel_id"], $hotel["hotel_name"], $hotel["email"], $hotel["phone"], $hotel["address"], $hotel["website"], $hotel["license"], $hotel["postal_code"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}
?>
