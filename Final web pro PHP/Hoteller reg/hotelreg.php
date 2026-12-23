<?php
/** HOTEL REGISTRATION - uses config.php + database.sql in this folder */
require_once __DIR__ . '/config.php';

$errors = [];

if (is_post()) {
    csrf_check();

    $hotelName  = post('hotelName');
    $email      = strtolower(post('email'));
    $password   = (string)($_POST['password'] ?? '');
    $phone      = post('phone');
    $hotelLink  = post('hotelLink');
    $license    = post('license');
    $address    = post('address');
    $postalCode = post('postalCode');

    if ($hotelName === '') {
        $errors['hotelName'] = 'Hotel name is required.';
    } elseif (str_len($hotelName) < 2) {
        $errors['hotelName'] = 'Hotel name must contain at least 2 characters.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!valid_email($email)) {
        $errors['email'] = 'Invalid email address.';
    } elseif (exists_in($conn, 'hotels', 'email', $email)) {
        $errors['email'] = 'This email is already registered.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors['password'] = 'Password must be at least ' . MIN_PASSWORD_LENGTH . ' characters.';
    }

    if ($phone === '') {
        $errors['phone'] = 'Contact number is required.';
    } elseif (!valid_bd_phone($phone)) {
        $errors['phone'] = 'Enter a valid Bangladeshi phone number.';
    }

    if ($hotelLink !== '' && !preg_match('/^https?:\/\/.+\..+/', $hotelLink)) {
        $errors['hotelLink'] = 'Enter a valid website link.';
    }

    if ($license === '') {
        $errors['license'] = 'Licence number is required.';
    } elseif (exists_in($conn, 'hotels', 'license_no', $license)) {
        $errors['license'] = 'This licence number is already registered.';
    }

    if ($address === '') {
        $errors['address'] = 'Address is required.';
    } elseif (str_len($address) < 10) {
        $errors['address'] = 'Address must be at least 10 characters.';
    }

    if ($postalCode === '') {
        $errors['postalCode'] = 'Postal code is required.';
    } elseif (!valid_postal($postalCode)) {
        $errors['postalCode'] = 'Postal code must be 4 digits.';
    }

    if (!$errors) {
        $hash    = password_hash($password, PASSWORD_DEFAULT);
        $website = $hotelLink === '' ? null : $hotelLink;
        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare(
                "INSERT INTO hotels (name, email, password_hash, phone, website, license_no, address, postal_code)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('ssssssss', $hotelName, $email, $hash, $phone, $website, $license, $address, $postalCode);
            $stmt->execute();
            $newId = $stmt->insert_id;
            $stmt->close();

            // hotel id like HTL-1001
            $code = HOTEL_CODE_PREFIX . (HOTEL_CODE_START + $newId);
            $upd = $conn->prepare("UPDATE hotels SET hotel_code = ? WHERE id = ?");
            $upd->bind_param('si', $code, $newId);
            $upd->execute();
            $upd->close();

            $conn->commit();

            flash_set('success', 'Registration successful! Your Hotel ID is ' . $code . '. Please log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            if ($ex->getCode() === 1062) {
                $errors['email'] = 'Email or licence number is already registered.';
            } else {
                $errors['hotelName'] = 'Could not save the hotel. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BhromonShathi - Hotel Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Hotel Registration Form</h2>

        <form id="hotelForm" method="post" action="" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="hotelName">Hotel Name</label>
                <input type="text" id="hotelName" name="hotelName" placeholder="Enter hotel name" value="<?= old('hotelName') ?>" class="<?= eb($errors, 'hotelName') ?>">
                <span class="error" id="hotelNameError"><?= e($errors['hotelName'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Enter your email" value="<?= old('email') ?>" class="<?= eb($errors, 'email') ?>">
                <span class="error" id="emailError"><?= e($errors['email'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create password" class="<?= eb($errors, 'password') ?>">
                <span class="error" id="passwordError"><?= e($errors['password'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="phone">Contact Number</label>
                <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?= old('phone') ?>" class="<?= eb($errors, 'phone') ?>">
                <span class="error" id="phoneError"><?= e($errors['phone'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="hotelLink">Hotel Page Link</label>
                <input type="text" id="hotelLink" name="hotelLink" placeholder="https://example.com" value="<?= old('hotelLink') ?>" class="<?= eb($errors, 'hotelLink') ?>">
                <span class="error" id="hotelLinkError"><?= e($errors['hotelLink'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="license">Licence Number</label>
                <input type="text" id="license" name="license" placeholder="Enter licence number" value="<?= old('license') ?>" class="<?= eb($errors, 'license') ?>">
                <span class="error" id="licenseError"><?= e($errors['license'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="address">Hotel Address</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter hotel address" class="<?= eb($errors, 'address') ?>"><?= old('address') ?></textarea>
                <span class="error" id="addressError"><?= e($errors['address'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="postalCode">Postal Code</label>
                <input type="text" id="postalCode" name="postalCode" placeholder="Enter postal code" value="<?= old('postalCode') ?>" class="<?= eb($errors, 'postalCode') ?>">
                <span class="error" id="postalCodeError"><?= e($errors['postalCode'] ?? '') ?></span>
            </div>

            <button type="submit">Register</button>
            <button type="reset" class="reset-button">Reset</button>

            <p id="formMessage"></p>

        </form>
    </div>

    <script src="script.js"></script>

</body>
</html>
