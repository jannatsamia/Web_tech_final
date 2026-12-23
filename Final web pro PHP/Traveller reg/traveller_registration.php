<?php
/** TRAVELLER REGISTRATION - uses config.php + database.sql in this folder */
require_once __DIR__ . '/config.php';

$errors = [];

if (is_post()) {
    csrf_check();

    $name        = post('name');
    $email       = strtolower(post('email'));
    $password    = (string)($_POST['password'] ?? '');
    $nid         = post('nid');
    $phone       = post('phone');
    $dob         = post('dob');
    $gender      = post('gender');
    $nationality = post('nationality');
    $address     = post('address');
    $postal      = post('postal');

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    } elseif (!valid_name($name)) {
        $errors['name'] = 'Only letters are allowed.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!valid_email($email)) {
        $errors['email'] = 'Invalid email address.';
    } elseif (exists_in($conn, 'travellers', 'email', $email)) {
        $errors['email'] = 'This email is already registered.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors['password'] = 'Password must contain at least ' . MIN_PASSWORD_LENGTH . ' characters.';
    }

    if ($nid === '') {
        $errors['nid'] = 'NID is required.';
    } elseif (!preg_match(NID_ALLOWED_LENGTHS, $nid)) {
        $errors['nid'] = 'NID must contain 10, 13 or 17 digits.';
    } elseif (exists_in($conn, 'travellers', 'nid', $nid)) {
        $errors['nid'] = 'This NID is already registered.';
    }

    if ($phone === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^01\d{9}$/', $phone)) {
        $errors['phone'] = 'Enter a valid 11-digit phone number starting with 01.';
    }

    $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
    if ($dob === '') {
        $errors['dob'] = 'Date of birth is required.';
    } elseif (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
        $errors['dob'] = 'Enter a valid date.';
    } elseif ($dobDate > new DateTime('today')) {
        $errors['dob'] = 'Date of birth cannot be in the future.';
    } elseif ($dobDate < new DateTime('1900-01-01')) {
        $errors['dob'] = 'Enter a valid date of birth.';
    }

    if (!in_array($gender, ['Male', 'Female', 'Others'], true)) {
        $errors['gender'] = 'Please select your gender.';
    }
    if (!in_array($nationality, ['Bangladeshi', 'Foreigner'], true)) {
        $errors['nationality'] = 'Please select your nationality.';
    }

    if ($address === '') {
        $errors['address'] = 'Present address is required.';
    } elseif (str_len($address) < 10) {
        $errors['address'] = 'Address must be at least 10 characters.';
    }

    if ($postal === '') {
        $errors['postal'] = 'Postal code is required.';
    } elseif (!valid_postal($postal)) {
        $errors['postal'] = 'Postal code must contain exactly 4 digits.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $conn->prepare(
                "INSERT INTO travellers (name, email, password_hash, nid, phone, dob, gender, nationality, address, postal_code)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('ssssssssss', $name, $email, $hash, $nid, $phone, $dob, $gender, $nationality, $address, $postal);
            $stmt->execute();
            $stmt->close();

            flash_set('success', 'Registration successful! Please log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors['email'] = 'Email or NID is already registered.';
            } else {
                $errors['name'] = 'Could not save your account. Please try again.';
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
    <title>BhromonShathi Registration</title>
    <link rel="stylesheet" href="traveller_registration.css">
</head>
<body>
    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Traveler Registration Form</h2>
        <form id="myForm" method="post" action="" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Write your name" value="<?= old('name') ?>" class="<?= eb($errors, 'name') ?>">
                <span class="error" id="nameError"><?= e($errors['name'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" placeholder="Write your email" value="<?= old('email') ?>" class="<?= eb($errors, 'email') ?>">
                <span class="error" id="emailError"><?= e($errors['email'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Write your password" class="<?= eb($errors, 'password') ?>">
                <span class="error" id="passwordError"><?= e($errors['password'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="NID">NID:</label>
                <input type="text" id="NID" name="nid" placeholder="Write Your NID Number" value="<?= old('nid') ?>" class="<?= eb($errors, 'nid') ?>">
                <span class="error" id="nidError"><?= e($errors['nid'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="Phone">Phone:</label>
                <input type="text" id="Phone" name="phone" placeholder="Write Your Phone Number" value="<?= old('phone') ?>" class="<?= eb($errors, 'phone') ?>">
                <span class="error" id="phoneError"><?= e($errors['phone'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="dob">Date of birth:</label>
                <input type="date" id="dob" name="dob" value="<?= old('dob') ?>" class="<?= eb($errors, 'dob') ?>">
                <span class="error" id="dobError"><?= e($errors['dob'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <div class="options">
                    <?php foreach (['Male', 'Female', 'Others'] as $g): ?>
                        <label><input type="radio" name="gender" value="<?= $g ?>" <?= post('gender') === $g ? 'checked' : '' ?>> <?= $g ?></label>
                    <?php endforeach; ?>
                </div>
                <span class="error" id="genderError"><?= e($errors['gender'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label>Nationality:</label>
                <div class="options">
                    <?php foreach (['Bangladeshi', 'Foreigner'] as $n): ?>
                        <label><input type="radio" name="nationality" value="<?= $n ?>" <?= post('nationality') === $n ? 'checked' : '' ?>> <?= $n ?></label>
                    <?php endforeach; ?>
                </div>
                <span class="error" id="nationalityError"><?= e($errors['nationality'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="address">Present Address:</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter your present address" class="<?= eb($errors, 'address') ?>"><?= old('address') ?></textarea>
                <span class="error" id="addressError"><?= e($errors['address'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="postal">Postal Code:</label>
                <input type="text" id="postal" name="postal" placeholder="Enter your postal code" value="<?= old('postal') ?>" class="<?= eb($errors, 'postal') ?>">
                <span class="error" id="postalError"><?= e($errors['postal'] ?? '') ?></span>
            </div>

            <button type="submit" class="register">Register</button>
            <button type="reset" class="reset">Reset</button>
            <p class="account-link">
                Already have an account?
                <a href="<?= e(url('login.php')) ?>">Login Here</a>
            </p>
        </form>
    </div>
    <script src="traveller_registration.js"></script>
</body>
</html>
