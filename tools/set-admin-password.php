<?php
// Sets the admin username and password. Run it from a terminal, not a browser:
//   D:\xampp\php\php.exe tools\set-admin-password.php
// It saves config/admin.php (ignored by Git). Run it again to change the password.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function ask(string $question): string {
    echo $question;
    $line = fgets(STDIN);
    if ($line === false) stop('Cancelled. Nothing was changed.');
    return rtrim($line, "\r\n");
}

function stop(string $message): void {
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

$username = trim(ask('Admin username: '));
if (!preg_match('/^[A-Za-z0-9._@+-]{3,50}$/', $username)) {
    stop('Use 3 to 50 characters: letters, numbers, or . _ - @ + Nothing was changed.');
}

echo 'Choose a NEW password, 12 to 72 characters. It shows on screen as you type.' . PHP_EOL;
$password = ask('New password: ');
// Keyboard characters only, so the terminal and the browser read it the same way.
if (!preg_match('/^[\x20-\x7E]{12,72}$/', $password)) {
    stop('Use 12 to 72 ordinary keyboard characters. Nothing was changed.');
}
if (ask('Type it again: ') !== $password) {
    stop('The passwords do not match. Nothing was changed.');
}

$settings = ['username' => $username, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)];
$file     = __DIR__ . '/../config/admin.php';
$content  = "<?php\n// Created by tools/set-admin-password.php. Never commit this file.\nreturn "
          . var_export($settings, true) . ";\n";

if (file_put_contents($file, $content, LOCK_EX) === false) {
    stop('Could not save config/admin.php. Check that the config folder is writable.');
}
echo 'Saved config/admin.php. You can sign in on the admin page now.' . PHP_EOL;
