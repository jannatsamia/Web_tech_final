<?php require_once "../controller/hotelRegController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BhromonShathi - Hotel Registration</title>
    <link rel="stylesheet" href="hotel-register.css">
</head>

<body>

    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Hotel Registration Form</h2>

        <?php if ($formErr !== ""): ?>
            <p class="error"><?php echo $formErr; ?></p>
        <?php endif; ?>

        <form id="hotelForm" method="post" action="hotel-register.php" novalidate>

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

            <div class="form-group">
                <label for="hotelName">Hotel Name</label>
                <input type="text" id="hotelName" name="hotelName" placeholder="Enter hotel name" value="<?php echo htmlspecialchars($hotelName); ?>">
                <span class="error" id="hotelNameError"><?php echo $hotelNameErr; ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="error" id="emailError"><?php echo $emailErr; ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create password">
                <span class="error" id="passwordError"><?php echo $passwordErr; ?></span>
            </div>

            <div class="form-group">
                <label for="phone">Contact Number</label>
                <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="error" id="phoneError"><?php echo $phoneErr; ?></span>
            </div>

            <div class="form-group">
                <label for="hotelLink">Hotel Page Link</label>
                <input type="text" id="hotelLink" name="hotelLink" placeholder="https://example.com" value="<?php echo htmlspecialchars($hotelLink); ?>">
                <span class="error" id="hotelLinkError"><?php echo $hotelLinkErr; ?></span>
            </div>

            <div class="form-group">
                <label for="license">Licence Number</label>
                <input type="text" id="license" name="license" placeholder="Enter licence number" value="<?php echo htmlspecialchars($license); ?>">
                <span class="error" id="licenseError"><?php echo $licenseErr; ?></span>
            </div>

            <div class="form-group">
                <label for="address">Hotel Address</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter hotel address"><?php echo htmlspecialchars($address); ?></textarea>
                <span class="error" id="addressError"><?php echo $addressErr; ?></span>
            </div>

            <div class="form-group">
                <label for="postalCode">Postal Code</label>
                <input type="text" id="postalCode" name="postalCode" placeholder="Enter postal code" value="<?php echo htmlspecialchars($postalCode); ?>">
                <span class="error" id="postalCodeError"><?php echo $postalCodeErr; ?></span>
            </div>

            <button type="submit">Register</button>
            <button type="reset" class="reset-button">Reset</button>

            <p id="formMessage"></p>

            <p class="account-link">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>

        </form>
    </div>

    <script src="hotel-register.js"></script>

</body>
</html>
