<?php
/** Account type chooser */
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - Bhromon Sathi</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>

  <div class="page">

    <div class="left-side">
      <h1 class="logo">Bhromon Sathi</h1>
      <div class="left-text">
        <p>Sajek Valley, Rangamati</p>
        <h2>Plan, book and share your next trip.</h2>
      </div>
    </div>

    <div class="right-side">
      <div class="container">
        <h2>Create new account</h2>
        <p class="sub-text">Choose your account type</p>

        <a href="<?= e(url('Traveller reg/traveller_registration.php')) ?>" class="type-btn">
          <span class="type-title">Traveller</span>
          <span class="type-text">Find places, book hotels and share your trips</span>
        </a>

        <a href="<?= e(url('Hoteller reg/hotelreg.php')) ?>" class="type-btn">
          <span class="type-title">Hotel Manager</span>
          <span class="type-text">List your hotel rooms and manage bookings</span>
        </a>

        <a href="<?= e(url('admin register/admin-register.php')) ?>" class="type-btn">
          <span class="type-title">Admin</span>
          <span class="type-text">Manage hotels, users and the whole website</span>
        </a>

        <p class="bottom-text">Already have an account? <a href="login.php">Log in</a></p>
      </div>
    </div>

  </div>

</body>
</html>
