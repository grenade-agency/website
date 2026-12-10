<?php
/** Παραλαβή φόρμας επικοινωνίας: αποθήκευση στο admin + email ειδοποίηση. */
require __DIR__ . '/lib.php';

function back(string $q): void { header('Location: ' . url('/contact') . '?' . $q . '#contact-form'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('');
if (!empty($_POST['website'])) back('sent=1');           // honeypot
$ts = (int)($_POST['ts'] ?? 0);
if ($ts && time() - $ts < 3) back('sent=1');             // υπερβολικά γρήγορη αποστολή = bot

$f = fn(string $k, int $n) => trim(mb_substr((string)($_POST[$k] ?? ''), 0, $n));
$name = $f('name', 100); $email = $f('email', 150); $phone = $f('phone', 30);
$company = $f('company', 120); $service = $f('service', 80); $message = $f('message', 3000);

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($_POST['consent'])) back('error=1');

$messages = load_messages();
$ipHash = hash('sha256', client_ip() . 'grenade');
$recent = array_filter($messages, fn($m) => ($m['ip'] ?? '') === $ipHash && strtotime($m['date']) > time() - 3600);
if (count($recent) >= 5) back('error=1');

array_unshift($messages, [
    'id' => bin2hex(random_bytes(6)), 'date' => date('c'),
    'name' => $name, 'email' => $email, 'phone' => $phone, 'company' => $company,
    'service' => $service, 'message' => $message, 'read' => false, 'ip' => $ipHash,
]);
save_messages(array_slice($messages, 0, 1000));

$to = load_config()['notifyEmail'] ?? '';
if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
    $host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'grenade.gr'));
    $subject = '=?UTF-8?B?' . base64_encode('Νέο μήνυμα από το site: ' . $name) . '?=';
    $body = "Όνομα: $name\nEmail: $email\nΤηλέφωνο: $phone\nΕταιρεία: $company\nΕνδιαφέρον: $service\n\n$message\n";
    $headers = implode("\r\n", ['From: GRENADE Website <no-reply@' . $host . '>', 'Reply-To: ' . str_replace(["\r", "\n"], '', $email), 'Content-Type: text/plain; charset=UTF-8', 'MIME-Version: 1.0']);
    @mail($to, $subject, $body, $headers);
}
back('sent=1');
