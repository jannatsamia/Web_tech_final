<?php
require_once "db.php";

function checkLogin($username, $password, $role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, username, password, full_name FROM users WHERE (username = ? OR email = ?) AND role = ?");
    mysqli_stmt_bind_param($stmt, "sss", $username, $username, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($user && password_verify($password, $user["password"])) {
        return $user;
    }
    return false;
}

function usernameExists($username)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function emailExists($email, $role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND role = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function createUser($user)
{
    $conn = connectDB();
    $hash = password_hash($user["password"], PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users (role, username, password, full_name, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $user["role"], $user["username"], $hash, $user["full_name"], $user["email"], $user["phone"]);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $newId;
}

function getUsersByRole($role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, username, full_name, email, phone, created_at FROM users WHERE role = ? ORDER BY id");
    mysqli_stmt_bind_param($stmt, "s", $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $users;
}
?>
