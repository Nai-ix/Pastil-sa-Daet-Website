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
        $name   = trim($field('fullName'));
        $mobile = read_identity($field('mobile'));
        $email  = read_identity($field('email'));
        if ($name === '' || mb_strlen($name) > 100) reply(false, 'Enter your full name (up to 100 characters).');
        if (!$mobile || $mobile[0] !== 'phone_number') reply(false, 'Enter an 11-digit mobile number (09XXXXXXXXX).');
        if (!$email || $email[0] !== 'email') reply(false, 'Enter a valid email address.');
        if (strlen($password) < 8 || strlen($password) > 72) reply(false, 'Use a password with 8 to 72 characters.');
        if ($password !== $field('confirmPassword')) reply(false, 'Passwords do not match.');
        if ($field('agree') === '') reply(false, 'Please agree to the Privacy Policy.');

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR phone_number = ?');
        $stmt->execute([$email[1], $mobile[1]]);
        if ($stmt->fetch()) reply(false, 'An account already uses that email or mobile number.');

        $pdo->prepare("INSERT INTO users (username, full_name, email, phone_number, password, role)
                       VALUES (?, ?, ?, ?, ?, 'customer')")
            ->execute([mb_substr($email[1], 0, 50), $name, $email[1], $mobile[1],
                       password_hash($password, PASSWORD_DEFAULT)]);
        sign_in((int)$pdo->lastInsertId(), $name);
        reply(true, 'Account created.');
    }

    if ($action === 'forgot') {
        if (!$identity || $identity[0] !== 'email') reply(false, 'Enter a valid email address.');

        require __DIR__ . '/mailer.php';
        $mail     = mail_settings();
        $is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
        if (!$mail && !$is_local) reply(false, 'Password reset email is not set up yet.');

        // The reply is the same whether or not the account exists.
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = 'customer'");
        $stmt->execute([$identity[1]]);
        $user = $stmt->fetch();

        // Checked for everyone, so a missing table doesn't reveal which emails exist.
        $recent = $pdo->prepare('SELECT 1 FROM password_resets WHERE user_id = ? AND created_at > ?');
        $recent->execute([$user['id'] ?? 0, date('Y-m-d H:i:s', time() - 120)]);

        if ($user && !$recent->fetch()) {
            $token = bin2hex(random_bytes(32));
            $pdo->prepare('REPLACE INTO password_resets (user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, ?)')
                ->execute([$user['id'], hash('sha256', $token),
                           date('Y-m-d H:i:s', time() + 1800), date('Y-m-d H:i:s')]);

            // The address comes from settings, never from the browser's request.
            $base = rtrim($mail['app_url'] ?? 'http://localhost/Pastil%20sa%20Daet', '/');
            $link = "$base/costumer/reset-password.html?token=$token";

            if ($mail) {
                send_mail($mail, $identity[1], 'Reset your password',
                    "Use this link to reset your Pastil sa Daet password:\n$link\n\n"
                    . "It expires in 30 minutes. If you did not ask for this, ignore this email.");
            } else {
                // Testing on your own computer only: the link goes to the PHP error log.
                error_log("Password reset link (local testing): $link");
            }
        }
        reply(true);
    }

    if ($action === 'reset') {
        if (strlen($password) < 8 || strlen($password) > 72) reply(false, 'Use a password with 8 to 72 characters.');
        if ($password !== $field('confirmPassword')) reply(false, 'Passwords do not match.');

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT user_id FROM password_resets WHERE token_hash = ? AND expires_at > ? FOR UPDATE');
        $stmt->execute([hash('sha256', $field('token')), date('Y-m-d H:i:s')]);
        $row = $stmt->fetch();
        if (!$row) {
            $pdo->rollBack();
            reply(false, 'This reset link is invalid or has expired. Request a new one.');
        }
        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $row['user_id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$row['user_id']]);
        $pdo->commit();
        reply(true);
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
