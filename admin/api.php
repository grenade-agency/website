<?php
require __DIR__ . '/auth.php';
header('Content-Type: application/json; charset=utf-8');

function out($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function fail(string $msg, int $code = 400): void { out(['ok' => false, 'error' => $msg], $code); }

if (!is_logged_in()) fail('Η σύνδεση έληξε. Κάνε ξανά είσοδο.', 401);
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && !check_csrf($_SERVER['HTTP_X_CSRF'] ?? null)) fail('Μη έγκυρο αίτημα (CSRF). Ανανέωσε τη σελίδα.', 403);

$action = $_GET['action'] ?? '';
$body = [];
if ($method === 'POST' && str_starts_with((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
    $body = json_decode((string)file_get_contents('php://input'), true) ?: [];
}

try {
switch ($action) {

case 'get':
    $unread = count(array_filter(load_messages(), fn($m) => empty($m['read'])));
    out(['ok' => true, 'content' => load_content(), 'unread' => $unread]);

case 'save':
    $c = $body['content'] ?? null;
    if (!is_array($c) || !isset($c['settings'], $c['home'])) fail('Μη έγκυρο περιεχόμενο.');
    $c = ensure_slugs($c);
    $json = json_encode($c, JSON_UNESCAPED_UNICODE);
    if (strlen($json) > 2_000_000) fail('Το περιεχόμενο είναι πολύ μεγάλο.');
    save_content($c);
    out(['ok' => true, 'content' => $c]);

case 'upload':
    if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $err = $_FILES['file']['error'] ?? -1;
        fail($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE ? 'Η εικόνα είναι πολύ μεγάλη για τον server.' : 'Το ανέβασμα απέτυχε.');
    }
    $f = $_FILES['file'];
    if ($f['size'] > 10 * 1024 * 1024) fail('Μέγιστο μέγεθος εικόνας 10MB.');
    $info = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($types[$info[2]])) fail('Επιτρέπονται μόνο εικόνες JPG, PNG, WEBP ή GIF.');
    $ext = $types[$info[2]];
    $base = preg_replace('/[^a-z0-9-]+/', '-', strtolower(pathinfo($f['name'], PATHINFO_FILENAME)));
    $base = trim(substr($base, 0, 40), '-') ?: 'image';
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = date('Ymd') . '-' . $base . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    $dest = UPLOAD_DIR . '/' . $name;

    // Αυτόματη σμίκρυνση μεγάλων φωτογραφιών (αν υπάρχει GD) για γρήγορο site
    $resized = false;
    if (extension_loaded('gd') && in_array($ext, ['jpg', 'png', 'webp'], true) && max($info[0], $info[1]) > 2000) {
        $src = match ($ext) { 'jpg' => @imagecreatefromjpeg($f['tmp_name']), 'png' => @imagecreatefrompng($f['tmp_name']), 'webp' => @imagecreatefromwebp($f['tmp_name']) };
        if ($src) {
            $scale = 2000 / max($info[0], $info[1]);
            $w = (int)round($info[0] * $scale); $h = (int)round($info[1] * $scale);
            $dst = imagecreatetruecolor($w, $h);
            if ($ext !== 'jpg') { imagealphablending($dst, false); imagesavealpha($dst, true); }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
            $resized = match ($ext) { 'jpg' => imagejpeg($dst, $dest, 84), 'png' => imagepng($dst, $dest, 7), 'webp' => imagewebp($dst, $dest, 84) };
            imagedestroy($src); imagedestroy($dst);
        }
    }
    if (!$resized && !move_uploaded_file($f['tmp_name'], $dest)) fail('Αδυναμία αποθήκευσης εικόνας.');
    @chmod($dest, 0644);
    out(['ok' => true, 'path' => 'uploads/' . $name]);

case 'media':
    $files = glob(UPLOAD_DIR . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) ?: [];
    usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
    out(['ok' => true, 'files' => array_map(fn($p) => ['path' => 'uploads/' . basename($p), 'size' => filesize($p)], $files)]);

case 'media_delete':
    $file = basename((string)($body['path'] ?? ''));
    $full = UPLOAD_DIR . '/' . $file;
    if (!preg_match('/^[\w.-]+\.(jpe?g|png|webp|gif)$/i', $file) || !is_file($full)) fail('Το αρχείο δεν βρέθηκε.');
    unlink($full);
    out(['ok' => true]);

case 'messages':
    $msgs = array_map(function ($m) { unset($m['ip']); return $m; }, load_messages());
    out(['ok' => true, 'messages' => $msgs]);

case 'message_update':
case 'message_delete':
    $id = (string)($body['id'] ?? '');
    $msgs = load_messages();
    foreach ($msgs as $i => $m) {
        if (($m['id'] ?? '') !== $id) continue;
        if ($action === 'message_delete') array_splice($msgs, $i, 1);
        else $msgs[$i]['read'] = !empty($body['read']);
        save_messages($msgs);
        out(['ok' => true]);
    }
    fail('Το μήνυμα δεν βρέθηκε.', 404);

case 'backups':
    $files = glob(BACKUP_DIR . '/content-*.json') ?: [];
    rsort($files);
    out(['ok' => true, 'backups' => array_map(function ($p) {
        preg_match('/content-(\d{8})-(\d{6})/', basename($p), $m);
        $dt = $m ? DateTime::createFromFormat('Ymd His', $m[1] . ' ' . $m[2]) : null;
        return ['file' => basename($p), 'date' => $dt ? $dt->format('d/m/Y H:i') : basename($p)];
    }, $files)]);

case 'restore':
    $file = basename((string)($body['file'] ?? ''));
    $full = BACKUP_DIR . '/' . $file;
    if (!preg_match('/^content-[\w-]+\.json$/', $file) || !is_file($full)) fail('Το αντίγραφο δεν βρέθηκε.');
    $data = json_decode((string)file_get_contents($full), true);
    if (!is_array($data)) fail('Το αντίγραφο είναι κατεστραμμένο.');
    save_content($data);
    out(['ok' => true]);

case 'settings':
    if ($method === 'GET') out(['ok' => true, 'notifyEmail' => load_config()['notifyEmail'] ?? '', 'php' => PHP_VERSION, 'gd' => extension_loaded('gd'), 'maxUpload' => ini_get('upload_max_filesize')]);
    $cfg = load_config();
    $em = trim((string)($body['notifyEmail'] ?? ''));
    if ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL)) fail('Το email δεν είναι έγκυρο.');
    $cfg['notifyEmail'] = $em;
    $new = (string)($body['newPassword'] ?? '');
    if ($new !== '') {
        if (!password_verify((string)($body['currentPassword'] ?? ''), $cfg['passwordHash'] ?? '')) fail('Ο τρέχων κωδικός είναι λάθος.');
        if (mb_strlen($new) < 10) fail('Ο νέος κωδικός πρέπει να έχει τουλάχιστον 10 χαρακτήρες.');
        $cfg['passwordHash'] = password_hash($new, PASSWORD_DEFAULT);
    }
    save_config($cfg);
    out(['ok' => true]);

default:
    fail('Άγνωστη ενέργεια.', 404);
}
} catch (Throwable $e) {
    fail('Σφάλμα server: ' . $e->getMessage(), 500);
}
