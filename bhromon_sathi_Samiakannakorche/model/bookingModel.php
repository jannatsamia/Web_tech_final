<?php
require_once "db.php";

function addBooking($userId, $place, $amount)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, place, amount) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isi", $userId, $place, $amount);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function hasPendingBooking($userId, $place)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM bookings WHERE user_id = ? AND place = ? AND status = 'Pending'");
    mysqli_stmt_bind_param($stmt, "is", $userId, $place);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function getBookingsByUser($userId)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, place, amount, status, booked_at FROM bookings WHERE user_id = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $bookings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $bookings;
}

function getAllBookings()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT bookings.id, users.full_name, bookings.place, bookings.amount, bookings.status, bookings.booked_at FROM bookings JOIN users ON users.id = bookings.user_id ORDER BY bookings.id DESC");
    $bookings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
    mysqli_close($conn);
    return $bookings;
}

function approveBooking($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = 'Approved' WHERE id = ? AND status = 'Pending'");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $changed = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $changed > 0;
}
?>
