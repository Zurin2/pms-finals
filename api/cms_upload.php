<?php
declare(strict_types=1);
require_once __DIR__ . '/_cms.php';

cms_require();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    cms_err('Method not allowed', 405);
}
cms_verify_csrf();

if (empty($_FILES['file']) || ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    cms_err('No file uploaded', 400);
}
$f = $_FILES['file'];
if ($f['size'] > 8 * 1024 * 1024) {
    cms_err('File too large (max 8 MB)', 413);
}
$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
if (!in_array($ext, $allowed, true)) {
    cms_err('Allowed types: ' . implode(', ', $allowed), 415);
}
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$okMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
if (!in_array($mime, $okMime, true)) {
    cms_err('File is not a valid image', 415);
}
$dir = realpath(__DIR__ . '/../portfolios/jose-miguel-esperat/assets/uploads');
if ($dir === false) {
    cms_err('Upload folder missing', 500);
}
$name = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
if (!move_uploaded_file($f['tmp_name'], $dir . DIRECTORY_SEPARATOR . $name)) {
    cms_err('Could not save the file', 500);
}
cms_ok(['path' => 'assets/uploads/' . $name]);
