<?php
declare(strict_types=1);
/* CMS bootstrap — separate session namespace from the PMS owner login. */
require_once __DIR__ . '/../config/db.php';

session_name('PMS_CMS');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function cms_ok(array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['ok' => true] + $data);
    exit;
}

function cms_err(string $msg, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

function cms_body(): array
{
    $raw = (string) file_get_contents('php://input');
    if (str_starts_with($raw, "\xEF\xBB\xBF")) {
        $raw = substr($raw, 3);
    }
    if ($raw === '') {
        return is_array($_POST) ? $_POST : [];
    }
    $d = json_decode($raw, true);
    if (is_array($d)) {
        return $d;
    }
    // Tolerate a JSON body that arrived without quoting (form-encoded fallback).
    parse_str($raw, $parsed);
    return is_array($parsed) && $parsed ? $parsed : [];
}

function cms_user(): ?array
{
    return $_SESSION['cms_user'] ?? null;
}

function cms_require(): array
{
    $u = cms_user();
    if (!$u) {
        cms_err('CMS login required', 401);
    }
    return $u;
}

function cms_csrf(): string
{
    if (empty($_SESSION['cms_csrf'])) {
        $_SESSION['cms_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cms_csrf'];
}

function cms_verify_csrf(): void
{
    $t = (string) ($_SERVER['HTTP_X_CSRF'] ?? '');
    if ($t === '' || !hash_equals(cms_csrf(), $t)) {
        cms_err('Invalid CSRF token', 419);
    }
}

function cms_item_meta(int $itemId): array
{
    $st = db()->prepare('SELECT meta_key, meta_value FROM project_meta WHERE item_id = ? ORDER BY id');
    $st->execute([$itemId]);
    $out = [];
    foreach ($st->fetchAll() as $r) {
        $out[$r['meta_key']] = $r['meta_value'];
    }
    return $out;
}
