<?php
/** LOGIN section - uses config.php + database.sql in this same folder */
require_once __DIR__ . '/config.php';

// role label in the form => [session role, table, columns that can be used as "username", dashboard]
$roles = [
    'Traveller'     => ['traveller', 'travellers', ['email'],               'Traveller dashboard/traveller.php'],
    'Hotel Manager' => ['hotel',     'hotels',     ['email', 'hotel_code'], 'hotel dashboard/hotel-dashboard.php'],
    'Admin'         => ['admin',     'admins',     ['email', 'admin_code'], 'admin dashboard/admin.php'],
];

$errors   = [];
$roleVal  = '';
$username = '';

if (is_post()) {
    csrf_check();
    $roleVal  = post('role');
    $username = post('username');
    $password = (string)($_POST['password'] ?? '');

    if (!isset($roles[$roleVal])) {
        $errors['role'] = 'Please select who you are.';
    }
    if ($username === '') {
        $errors['username'] = 'Username is required.';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Username must be at least 3 characters.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if (!$errors) {
        [$sessionRole, $table, $idColumns, $dashboard] = $roles[$roleVal];
        $ident = strtolower($username);

        // ---- lock check: 3 wrong attempts => locked for LOCK_SECONDS ----
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS c, TIMESTAMPDIFF(SECOND, MAX(attempted_at), NOW()) AS since_last
             FROM login_attempts
             WHERE role = ? AND identifier = ? AND attempted_at > (NOW() - INTERVAL 10 MINUTE)"
        );
        $stmt->bind_param('ss', $sessionRole, $ident);
        $stmt->execute();
        $att = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $failed = (int)$att['c'];
        if ($failed >= MAX_LOGIN_ATTEMPTS && (int)$att['since_last'] >= LOCK_SECONDS) {
            // lock time is over - reset the counter
            $del = $conn->prepare("DELETE FROM login_attempts WHERE role = ? AND identifier = ?");
            $del->bind_param('ss', $sessionRole, $ident);
            $del->execute();
            $del->close();
            $failed = 0;
        }

        if ($failed >= MAX_LOGIN_ATTEMPTS) {
            $wait = max(1, LOCK_SECONDS - (int)$att['since_last']);
            $errors['password'] = 'Login is locked. Try again after ' . $wait . ' second(s).';
        } else {
            // ---- find the user ----
            $where = implode(' OR ', array_map(fn($c) => "$c = ?", $idColumns));
            $extraCols = $sessionRole === 'hotel' ? ', hotel_code' : '';
            $statusCol = $sessionRole === 'admin' ? "'active' AS status" : 'status';
            $sql = "SELECT id, name, password_hash, $statusCol $extraCols FROM $table WHERE $where LIMIT 1";
            $stmt = $conn->prepare($sql);
            $params = array_fill(0, count($idColumns), $username);
            $stmt->bind_param(str_repeat('s', count($idColumns)), ...$params);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // always run password_verify (same time for unknown users)
            $dummy = '$2y$10$usesomesillystringforsaltandotherwisewillfailxxxxxxxxxxxxxxxxx';
            $ok = password_verify($password, $user['password_hash'] ?? $dummy) && $user;

            if ($ok && $user['status'] === 'blocked') {
                $errors['password'] = 'This account has been blocked. Please contact the admin.';
            } elseif ($ok) {
                $del = $conn->prepare("DELETE FROM login_attempts WHERE role = ? AND identifier = ?");
                $del->bind_param('ss', $sessionRole, $ident);
                $del->execute();
                $del->close();

                $extra = $sessionRole === 'hotel' ? ['hotel_code' => $user['hotel_code']] : [];
                login_user($sessionRole, (int)$user['id'], $user['name'], $extra);
                redirect($dashboard);
            } else {
                $ins = $conn->prepare("INSERT INTO login_attempts (role, identifier, ip_address) VALUES (?, ?, ?)");
                $ip = client_ip();
                $ins->bind_param('sss', $sessionRole, $ident, $ip);
                $ins->execute();
                $ins->close();
                $failed++;

                if ($failed >= MAX_LOGIN_ATTEMPTS) {
                    $errors['password'] = 'Too many wrong attempts, locked for 1 minute.';
                } else {
                    $errors['password'] = 'Wrong username or password! Attempt ' . $failed . ' of ' . MAX_LOGIN_ATTEMPTS . '.';
                }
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

        <?= flash_html() ?>

        <form id="loginForm" method="post" action="login.php" novalidate>
          <?= csrf_field() ?>

          <div class="form-group">
            <label>Login as</label>
            <div class="options">
              <?php foreach (array_keys($roles) as $label): ?>
                <label><input type="radio" name="role" value="<?= e($label) ?>" <?= $roleVal === $label ? 'checked' : '' ?>> <?= e($label) ?></label>
              <?php endforeach; ?>
            </div>
            <span class="error" id="roleError"><?= e($errors['role'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="username">Username / Email / Hotel ID</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" value="<?= e($username) ?>" class="<?= isset($errors['username']) ? 'errorBorder' : '' ?>">
            <span class="error" id="usernameError"><?= e($errors['username'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" class="<?= isset($errors['password']) ? 'errorBorder' : '' ?>">
            <span class="error" id="passwordError"><?= e($errors['password'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label class="show-pass"><input type="checkbox" id="showPassword"> Show password</label>
          </div>

          <button type="submit">Log In</button>
        </form>

        <p class="bottom-text">Don't have an account? <a href="register.php">Create new account</a></p>
      </div>
    </div>

  </div>

  <script src="login.js"></script>
</body>
</html>
