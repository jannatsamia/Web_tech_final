<?php
/** Shared helper functions used by every section. */

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function app_base(): string
{
    if (APP_BASE !== '') {
        return rtrim(APP_BASE, '/');
    }
    $doc  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $root = realpath(dirname(__DIR__));
    if ($doc && $root && strpos($root, $doc) === 0) {
        return str_replace('\\', '/', substr($root, strlen($doc)));
    }
    return '';
}

/** Build a URL from the project root, e.g. url('Traveller dashboard/traveller.php') */
function url(string $path = ''): string
{
    $parts = array_map('rawurlencode', explode('/', ltrim($path, '/')));
    return app_base() . '/' . implode('/', $parts);
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Value typed earlier in a form (after a server-side validation error). */
function old(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? e($_POST[$key]) : e($default);
}

function post(string $key): string
{
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(403);
        die('Invalid or expired form. Please go back, refresh the page and try again.');
    }
}

// ---------- Flash messages ----------
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// ---------- Auth ----------
function login_user(string $role, int $id, string $name, array $extra = []): void
{
    session_regenerate_id(true);
    $_SESSION['auth'] = array_merge(['role' => $role, 'id' => $id, 'name' => $name], $extra);
}

function auth(): ?array
{
    return $_SESSION['auth'] ?? null;
}

/** Only allow a logged-in user of the given role; others go to the login page. */
function require_role(string $role): array
{
    $a = auth();
    if (!$a || $a['role'] !== $role) {
        flash_set('error', 'Please log in first.');
        redirect('login.php');
    }
    return $a;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ---------- Small validators (same rules as the old JavaScript) ----------
function valid_email(string $v): bool   { return (bool)preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $v); }
function valid_bd_phone(string $v): bool { return (bool)preg_match('/^01[3-9]\d{8}$/', $v); }
function valid_postal(string $v): bool  { return (bool)preg_match('/^\d{4}$/', $v); }
function valid_name(string $v): bool    { return (bool)preg_match('/^[A-Za-z ]+$/', $v); }

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function flash_html(): string
{
    $f = flash_get();
    if (!$f) {
        return '';
    }
    $color = $f['type'] === 'success' ? '#1b7a3d' : '#c0392b';
    $bg    = $f['type'] === 'success' ? '#e8f6ed' : '#fdecea';
    return '<div style="margin:0 0 14px;padding:10px 14px;border-radius:6px;font-size:14px;'
         . 'color:' . $color . ';background:' . $bg . ';">' . e($f['message']) . '</div>';
}

/** CSS class for an input that has a server-side error */
function eb(array $errors, string $key): string
{
    return isset($errors[$key]) ? 'errorBorder' : '';
}

/** true if a value already exists in a table column (used for duplicate email / NID checks) */
function exists_in(mysqli $conn, string $table, string $column, string $value): bool
{
    $allowed = ['travellers', 'hotels', 'admins'];
    if (!in_array($table, $allowed, true) || !preg_match('/^[a-z_]+$/', $column)) {
        throw new InvalidArgumentException('Bad table/column');
    }
    $stmt = $conn->prepare("SELECT 1 FROM $table WHERE $column = ? LIMIT 1");
    $stmt->bind_param('s', $value);
    $stmt->execute();
    $found = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return $found;
}

/** String length that works even if the mbstring extension is not enabled */
function str_len(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen(utf8_decode($value));
}
