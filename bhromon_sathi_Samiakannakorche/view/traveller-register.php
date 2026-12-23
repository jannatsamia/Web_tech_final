<?php require_once "../controller/travellerRegController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BhromonShathi Registration</title>
    <link rel="stylesheet" href="traveller-register.css">
</head>
<body>
    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Traveler Registration Form</h2>

        <?php if ($formErr !== ""): ?>
            <p class="error"><?php echo $formErr; ?></p>
        <?php endif; ?>

        <form id="myForm" method="post" action="traveller-register.php" novalidate>

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Write your name" value="<?php echo htmlspecialchars($name); ?>">
                <span class="error" id="nameError"><?php echo $nameErr; ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" placeholder="Write your email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="error" id="emailError"><?php echo $emailErr; ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Write your password">
                <span class="error" id="passwordError"><?php echo $passwordErr; ?></span>
            </div>

            <div class="form-group">
                <label for="NID">NID:</label>
                <input type="text" id="NID" name="nid" placeholder="Write Your NID Number" value="<?php echo htmlspecialchars($nid); ?>">
                <span class="error" id="nidError"><?php echo $nidErr; ?></span>
            </div>

            <div class="form-group">
                <label for="Phone">Phone:</label>
                <input type="text" id="Phone" name="phone" placeholder="Write Your Phone Number" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="error" id="phoneError"><?php echo $phoneErr; ?></span>
            </div>

            <div class="form-group">
                <label for="dob">Date of birth:</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                <span class="error" id="dobError"><?php echo $dobErr; ?></span>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <div class="options">
                    <label><input type="radio" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>> Male</label>
                    <label><input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>>Female</label>
                    <label><input type="radio" name="gender" value="Others" <?php if ($gender == "Others") echo "checked"; ?>>Others</label>
                </div>
                <span class="error" id="genderError"><?php echo $genderErr; ?></span>
            </div>

            <div class="form-group">
                <label>Nationality:</label>
                <div class="options">
                    <label><input type="radio" name="nationality" value="Bangladeshi" <?php if ($nationality == "Bangladeshi") echo "checked"; ?>>Bangladeshi</label>
                    <label><input type="radio" name="nationality" value="Foreigner" <?php if ($nationality == "Foreigner") echo "checked"; ?>>Foreigner</label>
                </div>
                <span class="error" id="nationalityError"><?php echo $nationalityErr; ?></span>
            </div>

            <div class="form-group">
                <label for="address">Present Address:</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter your present address"><?php echo htmlspecialchars($address); ?></textarea>
                <span class="error" id="addressError"><?php echo $addressErr; ?></span>
            </div>

            <div class="form-group">
                <label for="postal">Postal Code:</label>
                <input type="text" id="postal" name="postal" placeholder="Enter your postal code" value="<?php echo htmlspecialchars($postal); ?>">
                <span class="error" id="postalError"><?php echo $postalErr; ?></span>
            </div>

            <button type="submit" class="register">Register</button>
            <button type="reset" class="reset">Reset</button>
            <p class="account-link">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>
        </form>
    </div>
    <script src="traveller-register.js"></script>
</body>
</html>
