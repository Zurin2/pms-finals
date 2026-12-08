<?php
declare(strict_types=1);
require_once __DIR__ . '/_cms.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $d = cms_body();
    $login = trim((string) ($d['username'] ?? ''));
    $pass = (string) ($d['password'] ?? '');
    if ($login === '' || $pass === '') {
        cms_err('Username and password are required', 400);
    }
    $st = db()->prepare('SELECT id, username, email, password_hash FROM cms_users WHERE username = ? OR email = ? LIMIT 1');
    $st->execute([$login, $login]);
    $u = $st->fetch();
    if (!$u || !password_verify($pass, $u['password_hash'])) {
        usleep(300000);
        cms_err('Wrong username or password', 401);
    }
    session_regenerate_id(true);
    $_SESSION['cms_user'] = ['id' => (int) $u['id'], 'username' => $u['username'], 'email' => $u['email']];
    $_SESSION['cms_csrf'] = bin2hex(random_bytes(16));
    cms_ok(['user' => $_SESSION['cms_user'], 'csrf' => $_SESSION['cms_csrf']]);
}

if ($method === 'GET') {
    $action = $_GET['action'] ?? 'me';
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        cms_ok(['bye' => true]);
    }
    $u = cms_user();
    if (!$u) {
        cms_err('CMS login required', 401);
    }
    cms_ok(['user' => $u, 'csrf' => cms_csrf()]);
}

cms_err('Method not allowed', 405);
