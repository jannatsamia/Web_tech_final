<?php
require_once "db.php";

function addTraveller($traveller)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO travellers (user_id, nid, dob, gender, nationality, address, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issssss", $traveller["user_id"], $traveller["nid"], $traveller["dob"], $traveller["gender"], $traveller["nationality"], $traveller["address"], $traveller["postal_code"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function nidExists($nid)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM travellers WHERE nid = ?");
    mysqli_stmt_bind_param($stmt, "s", $nid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}
?>
