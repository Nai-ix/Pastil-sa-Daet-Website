<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SESSION['role'] ?? '') === 'admin') {
    return;
}

$ua_raw = $_SERVER['HTTP_USER_AGENT'] ?? '';
if ($ua_raw === '' || preg_match('/bot|crawl|spider|slurp|curl|wget/i', $ua_raw)) {
    return;
}

if (!isset($page_name)) {
    $base      = basename($_SERVER['SCRIPT_NAME'], '.php');
    $page_name = ($base === 'index') ? 'Home' : ucfirst(str_replace(['-', '_'], ' ', $base));
}

$visit_user_id = $_SESSION['user_id'] ?? null;

try {
    require_once __DIR__ . '/../db/pastil_db.php';

    if (!empty($_SESSION['visit_id'])) {
        $stmt = $pdo->prepare('SELECT pages FROM visits WHERE id = ?');
        $stmt->execute([$_SESSION['visit_id']]);
        $row = $stmt->fetch();

        if ($row) {
            $list   = ($row['pages'] === '') ? [] : explode(', ', $row['pages']);
            $is_new = !in_array($page_name, $list, true);
            if ($is_new) {
                $list[] = $page_name;
            }

            if ($is_new || $visit_user_id) {
                $upd = $pdo->prepare(
                    'UPDATE visits SET pages = ?, user_id = COALESCE(user_id, ?) WHERE id = ?'
                );
                $upd->execute([
                    mb_substr(implode(', ', $list), 0, 255),
                    $visit_user_id,
                    $_SESSION['visit_id'],
                ]);
            }
        }
        return;
    }

    $device = 'Computer';
    if (preg_match('/ipad|tablet/i', $ua_raw)
        || (preg_match('/android/i', $ua_raw) && !preg_match('/mobile/i', $ua_raw))) {
        $device = 'Tablet';
    } elseif (preg_match('/mobile|iphone/i', $ua_raw)) {
        $device = 'Phone';
    }

    $visitor_id = $_COOKIE['visitor_id'] ?? '';
    if (!preg_match('/^[a-f0-9]{32}$/', $visitor_id)) {
        $visitor_id = bin2hex(random_bytes(16));
        setcookie('visitor_id', $visitor_id, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO visits (visitor_id, user_id, device, pages) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$visitor_id, $visit_user_id, $device, $page_name]);

    $_SESSION['visit_id'] = (int)$pdo->lastInsertId();
} catch (Throwable $e) {

}