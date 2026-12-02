<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require __DIR__ . '/../db/pastil_db.php';

function back_with_error(string $message, array $old = []): void {
    $_SESSION['contact_error'] = $message;
    $_SESSION['contact_old']   = $old;
    header('Location: ../costumer/contact.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../costumer/contact.php');
    exit;
}

$text = fn(string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';

$name    = $text('name');
$email   = $text('email');
$topic   = $text('topic');
$message = $text('message');
$old     = ['name' => $name, 'email' => $email, 'topic' => $topic, 'message' => $message];

if (!hash_equals($_SESSION['contact_token'] ?? '', $text('token'))) {
    back_with_error('Your session expired. Please send your message again.', $old);
}

$subjects = [
    'menu'     => 'Menu or daily bundle',
    'visit'    => 'Visit',
    'feedback' => 'Feedback',
    'other'    => 'Other',
];

if ($name === '' || mb_strlen($name) > 100)             back_with_error('Enter your name (up to 100 characters).', $old);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) back_with_error('Enter a valid email address.', $old);
if (!isset($subjects[$topic]))                          back_with_error('Choose what your message is about.', $old);
if ($message === '' || mb_strlen($message) > 2000)      back_with_error('Write your message (up to 2000 characters).', $old);
if (empty($_POST['consent']))                           back_with_error('Please tick the Privacy Policy box.', $old);

if (time() - ($_SESSION['contact_last'] ?? 0) < 30) {
    back_with_error('Please wait a few seconds before sending another message.', $old);
}

try {
    $stmt = $pdo->prepare('INSERT INTO messages (sender_name, email, subject, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $subjects[$topic], $message]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    back_with_error('Sorry, we could not send your message. Please try again.', $old);
}

$_SESSION['contact_last'] = time();
$_SESSION['message_sent'] = true;
unset($_SESSION['contact_token'], $_SESSION['contact_old'], $_SESSION['contact_error']);

header('Location: ../costumer/message-sent.php');
exit;
