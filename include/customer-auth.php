<?php
// Customer sign-in: create account, sign in, sign out and status.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Cache-Control: no-store');

function reply(bool $ok, string $message = '', array $extra = [], int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $message] + $extra);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    reply(true, '', ['name' => isset($_SESSION['user_id']) ? $_SESSION['user_name'] : null]);
}

// Only accept JSON sent by our own pages (blocks forms posted from other sites).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    reply(false, 'Invalid request.', [], 400);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    reply(false, 'Invalid request.', [], 400);
}
$field  = fn(string $key): string => is_string($input[$key] ?? null) ? $input[$key] : '';
$action = $field('action');

if ($action === 'logout') {
    unset($_SESSION['user_logged_in'], $_SESSION['user_id'], $_SESSION['user_name']);
    session_regenerate_id(true);
    reply(true);
}

require __DIR__ . '/../db/pastil_db.php';

// Returns ['email', value], ['phone_number', value] or null if invalid.
function read_identity(string $text): ?array {
    $text = trim($text);
    if (strpos($text, '@') !== false) {
        return filter_var($text, FILTER_VALIDATE_EMAIL) ? ['email', strtolower($text)] : null;
    }
    $number = preg_replace('/[\s\-()]/', '', $text);
    $number = preg_replace('/^\+?63(?=9\d{9}$)/', '0', $number);
    return preg_match('/^09\d{9}$/', $number) ? ['phone_number', $number] : null;
}

function sign_in(int $id, string $name): void {
    session_regenerate_id(true);
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id']   = $id;
    $_SESSION['user_name'] = $name;
}

try {
    $identity = read_identity($field('identity'));
    $password = $field('password');

    if ($action === 'register') {
        $name = trim($field('fullName'));
        if ($name === '' || mb_strlen($name) > 100) reply(false, 'Enter your full name (up to 100 characters).');
        if (!$identity) reply(false, 'Enter a valid email or an 11-digit mobile number (09XXXXXXXXX).');
        if (strlen($password) < 8 || strlen($password) > 72) reply(false, 'Use a password with 8 to 72 characters.');
        if ($password !== $field('confirmPassword')) reply(false, 'Passwords do not match.');

        [$column, $value] = $identity;   // $column is only ever email or phone_number
        $stmt = $pdo->prepare("SELECT id FROM users WHERE $column = ?");
        $stmt->execute([$value]);
        if ($stmt->fetch()) reply(false, 'An account already uses that email or mobile number.');

        $pdo->prepare("INSERT INTO users (username, full_name, email, phone_number, password, role)
                       VALUES (?, ?, ?, ?, ?, 'customer')")
            ->execute([
                mb_substr($value, 0, 50),
                $name,
                $column === 'email' ? $value : null,
                $column === 'phone_number' ? $value : '',
                password_hash($password, PASSWORD_DEFAULT),
            ]);
        sign_in((int)$pdo->lastInsertId(), $name);
        reply(true, 'Account created.');
    }

    if ($action === 'login') {
        $user = null;
        if ($identity) {
            [$column, $value] = $identity;
            $stmt = $pdo->prepare("SELECT id, full_name, password FROM users WHERE $column = ? AND role = 'customer' LIMIT 1");
            $stmt->execute([$value]);
            $user = $stmt->fetch();
        }
        if (!$user || !password_verify($password, $user['password'])) {
            reply(false, 'Wrong email/mobile number or password.');
        }
        sign_in((int)$user['id'], $user['full_name']);
        reply(true, 'Signed in.');
    }

    reply(false, 'Invalid request.', [], 400);
} catch (PDOException $e) {
    error_log($e->getMessage());
    reply(false, 'Something went wrong. Please try again.', [], 500);
}
