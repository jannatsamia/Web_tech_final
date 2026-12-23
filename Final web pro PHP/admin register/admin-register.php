<?php
/** ADMIN REGISTRATION - uses config.php + database.sql in this folder */
require_once __DIR__ . '/config.php';

$errors = [];

if (is_post()) {
    csrf_check();

    $name            = post('adminName');
    $email           = strtolower(post('adminEmail'));
    $password        = (string)($_POST['adminPassword'] ?? '');
    $confirmPassword = (string)($_POST['confirmPassword'] ?? '');
    $phone           = post('adminPhone');
    $adminId         = strtoupper(post('adminId'));
    $securityCode    = (string)($_POST['securityCode'] ?? '');

    if ($name === '') {
        $errors['adminName'] = 'Please enter your name.';
    } elseif (!valid_name($name)) {
        $errors['adminName'] = 'Name should contain only letters.';
    }

    if ($email === '') {
        $errors['adminEmail'] = 'Please enter your email.';
    } elseif (!valid_email($email)) {
        $errors['adminEmail'] = 'Enter a valid email address.';
    } elseif (exists_in($conn, 'admins', 'email', $email)) {
        $errors['adminEmail'] = 'This email is already registered.';
    }

    if (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors['adminPassword'] = 'Password must contain at least ' . MIN_PASSWORD_LENGTH . ' characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirmPassword'] = 'Please confirm your password.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirmPassword'] = 'Passwords do not match.';
    }

    if (!valid_bd_phone($phone)) {
        $errors['adminPhone'] = 'Enter a valid Bangladesh phone number.';
    }

    if ($adminId === '') {
        $errors['adminId'] = 'Please enter your Admin ID.';
    }

    if ($securityCode === '') {
        $errors['securityCode'] = 'Please enter the security code.';
    } elseif (!hash_equals(ADMIN_SECURITY_CODE, $securityCode)) {
        $errors['securityCode'] = 'Wrong security code.';
    }

    // Admin ID must be in the authorized list and not used before
    if (!isset($errors['adminId']) && !isset($errors['securityCode'])) {
        $stmt = $conn->prepare("SELECT id FROM authorized_admins WHERE admin_code = ? AND is_used = 0 LIMIT 1");
        $stmt->bind_param('s', $adminId);
        $stmt->execute();
        $authorized = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$authorized) {
            $errors['adminId'] = 'This Admin ID is not authorized or already used.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare("INSERT INTO admins (name, email, password_hash, phone, admin_code) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $name, $email, $hash, $phone, $adminId);
            $stmt->execute();
            $stmt->close();

            $mark = $conn->prepare("UPDATE authorized_admins SET is_used = 1 WHERE admin_code = ?");
            $mark->bind_param('s', $adminId);
            $mark->execute();
            $mark->close();

            $conn->commit();

            flash_set('success', 'Admin account created. Please log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            $errors['adminEmail'] = $ex->getCode() === 1062
                ? 'Email or Admin ID is already registered.'
                : 'Could not save the account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - BhromonShathi.Com</title>
    <link rel="stylesheet" href="admin-register.css">
</head>
<body>

    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Admin Registration</h2>
        <p class="subtitle">Create your administrator account</p>

        <form id="adminForm" method="post" action="" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="adminName" name="adminName" placeholder="Enter your full name" value="<?= old('adminName') ?>">
                <span class="error" id="adminNameError"><?= e($errors['adminName'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="adminEmail" name="adminEmail" placeholder="Enter your email" value="<?= old('adminEmail') ?>">
                <span class="error" id="adminEmailError"><?= e($errors['adminEmail'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" id="adminPassword" name="adminPassword" placeholder="Enter password">
                <span class="error" id="adminPasswordError"><?= e($errors['adminPassword'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password">
                <span class="error" id="confirmPasswordError"><?= e($errors['confirmPassword'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" id="adminPhone" name="adminPhone" placeholder="01XXXXXXXXX" value="<?= old('adminPhone') ?>">
                <span class="error" id="adminPhoneError"><?= e($errors['adminPhone'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Admin ID</label>
                <input type="text" id="adminId" name="adminId" placeholder="Enter authorized Admin ID" value="<?= old('adminId') ?>">
                <span class="error" id="adminIdError"><?= e($errors['adminId'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Security Code</label>
                <input type="password" id="securityCode" name="securityCode" placeholder="Enter authorization code">
                <span class="error" id="securityCodeError"><?= e($errors['securityCode'] ?? '') ?></span>
            </div>

            <div class="buttons">
                <button type="submit">Register as Admin</button>
                <button type="reset" class="reset">Reset</button>
            </div>

            <p class="account-link">
                Already have an account?
                <a href="<?= e(url('login.php')) ?>">Login Here</a>
            </p>

        </form>

    </div>

    <script src="admin-register.js"></script>
</body>
</html>
