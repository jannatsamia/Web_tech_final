<?php
require_once "db.php";

function getDestinations()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT id, name, location, category, price, image FROM destinations ORDER BY id");
    $destinations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
    mysqli_close($conn);
    return $destinations;
}

function getDestinationByName($name)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, name, price FROM destinations WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $destination = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $destination;
}

function addDestination($destination)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO destinations (name, location, category, price, image) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssis", $destination["name"], $destination["location"], $destination["category"], $destination["price"], $destination["image"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteDestination($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM destinations WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $deleted > 0;
}

function searchDestinations($search, $category)
{
    $conn = connectDB();
    $like = "%" . $search . "%";
    if ($category === "all") {
        $stmt = mysqli_prepare($conn, "SELECT id, name, location, category, price, image FROM destinations WHERE name LIKE ? ORDER BY id");
        mysqli_stmt_bind_param($stmt, "s", $like);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, location, category, price, image FROM destinations WHERE name LIKE ? AND category = ? ORDER BY id");
        mysqli_stmt_bind_param($stmt, "ss", $like, $category);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $destinations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $destinations;
}
?>
