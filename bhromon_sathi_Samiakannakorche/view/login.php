<?php require_once "../controller/loginController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Bhromon Sathi</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>

  <div class="page">

    <div class="left-side">
      <h1 class="logo">Bhromon Sathi</h1>
      <div class="left-text">
        <p>Cox's Bazar, Chattogram</p>
        <h2>Explore Bangladesh with us.</h2>
      </div>
    </div>

    <div class="right-side">
      <div class="container">
        <h2>Welcome back</h2>
        <p class="sub-text">Log in to your account</p>

        <?php if ($successMessage !== ""): ?>
          <p class="success-msg"><?php echo htmlspecialchars($successMessage); ?></p>
        <?php endif; ?>

        <form id="loginForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

          <div class="form-group">
            <label>Login as</label>
            <div class="options">
              <label><input type="radio" name="role" value="Traveller" <?php if ($role == "Traveller") echo "checked"; ?>> Traveller</label>
              <label><input type="radio" name="role" value="Hotel Manager" <?php if ($role == "Hotel Manager") echo "checked"; ?>> Hotel Manager</label>
              <label><input type="radio" name="role" value="Admin" <?php if ($role == "Admin") echo "checked"; ?>> Admin</label>
            </div>
            <span class="error" id="roleError"><?php echo $roleErr; ?></span>
          </div>

          <div class="form-group">
            <label for="username">Username / Email / Hotel ID</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error" id="usernameError"><?php echo $usernameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <span class="error" id="passwordError"><?php echo $passwordErr; ?></span>
          </div>

          <div class="form-group">
            <label class="show-pass"><input type="checkbox" id="showPassword"> Show password</label>
          </div>

          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

          <span class="error login-error" id="loginError"><?php echo $loginErr; ?></span>

          <button type="submit">Log In</button>
        </form>

        <p class="bottom-text">Don't have an account? <a href="register.html">Create new account</a></p>
      </div>
    </div>

  </div>

  <script src="login.js"></script>
</body>
</html>
