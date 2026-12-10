<?php
require __DIR__ . '/auth.php';

$error = '';
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? null)) {
        $error = 'Η σελίδα έληξε. Δοκίμασε ξανά.';
    } elseif ($action === 'setup' && !is_setup()) {
        $p1 = (string)($_POST['password'] ?? ''); $p2 = (string)($_POST['password2'] ?? '');
        $em = trim((string)($_POST['email'] ?? ''));
        if (mb_strlen($p1) < 10) $error = 'Ο κωδικός πρέπει να έχει τουλάχιστον 10 χαρακτήρες.';
        elseif ($p1 !== $p2) $error = 'Οι κωδικοί δεν ταιριάζουν.';
        elseif ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL)) $error = 'Το email δεν είναι έγκυρο.';
        else {
            $cfg = load_config();
            $cfg['passwordHash'] = password_hash($p1, PASSWORD_DEFAULT);
            $cfg['notifyEmail'] = $em;
            save_config($cfg);
            login_ok();
            header('Location: ./'); exit;
        }
    } elseif ($action === 'login' && is_setup()) {
        if ($wait = login_locked()) {
            $error = 'Πολλές λάθος προσπάθειες. Δοκίμασε ξανά σε ' . ceil($wait / 60) . ' λεπτά.';
        } elseif (password_verify((string)($_POST['password'] ?? ''), load_config()['passwordHash'])) {
            login_ok();
            header('Location: ./'); exit;
        } else {
            login_fail();
            usleep(600000);
            $error = 'Λάθος κωδικός.';
        }
    } elseif ($action === 'logout') {
        $_SESSION = []; session_destroy();
        header('Location: ./'); exit;
    }
}
$logged = is_logged_in();
$csrf = csrf_token();
$v = fn(string $f) => $f . '?v=' . (@filemtime(__DIR__ . '/' . $f) ?: 1);
?><!DOCTYPE html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>GRENADE · Admin</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23000'/><circle cx='15' cy='17' r='8' fill='%23367FC1'/><circle cx='23' cy='9' r='3.5' fill='%23D74086'/></svg>">
<link rel="stylesheet" href="<?= e($v('admin.css')) ?>">
</head>
<body class="<?= $logged ? 'is-app' : 'is-auth' ?>">
<?php if (!$logged): ?>
  <main class="auth">
    <form class="auth__card" method="post" autocomplete="on">
      <input type="text" name="username" value="admin" autocomplete="username" hidden>
      <div class="auth__logo"><span class="dot"></span> GRENADE <small>admin</small></div>
      <?php if (!is_setup()): ?>
        <h1>Καλώς ήρθες! 💥</h1>
        <p class="muted">Πρώτη φορά εδώ. Διάλεξε τον κωδικό με τον οποίο θα μπαίνεις στο admin.</p>
        <input type="hidden" name="action" value="setup">
        <label>Νέος κωδικός (τουλάχιστον 10 χαρακτήρες)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
        <label>Επανάληψη κωδικού<input type="password" name="password2" required minlength="10" autocomplete="new-password"></label>
        <label>Email για ειδοποιήσεις νέων μηνυμάτων<input type="email" name="email" placeholder="π.χ. info@grenade.gr"></label>
        <?php if ($error): ?><p class="auth__err"><?= e($error) ?></p><?php endif; ?>
        <button class="btn btn--primary btn--block">Δημιουργία & είσοδος</button>
      <?php else: ?>
        <h1>Είσοδος</h1>
        <input type="hidden" name="action" value="login">
        <label>Κωδικός<input type="password" name="password" required autofocus autocomplete="current-password"></label>
        <?php if ($error): ?><p class="auth__err"><?= e($error) ?></p><?php endif; ?>
        <button class="btn btn--primary btn--block">Είσοδος</button>
      <?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <a class="auth__back" href="../">← Πίσω στο site</a>
    </form>
  </main>
<?php else: ?>
  <div class="app" id="app" data-csrf="<?= e($csrf) ?>">
    <aside class="side" id="side">
      <div class="side__logo"><span class="dot"></span> GRENADE <small>admin</small></div>
      <nav class="side__nav" id="sidenav"></nav>
      <div class="side__foot">
        <a class="side__link" href="../" target="_blank" rel="noopener">↗ Προβολή site</a>
        <form method="post"><input type="hidden" name="action" value="logout"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><button class="side__link side__logout">Αποσύνδεση</button></form>
      </div>
    </aside>
    <div class="main">
      <header class="topbar">
        <button class="menu-btn" id="menuBtn" aria-label="Μενού">☰</button>
        <div class="topbar__title"><h1 id="pageTitle">…</h1><p id="pageHint" class="muted"></p></div>
        <div class="topbar__actions">
          <span class="status" id="status"></span>
          <button class="btn btn--primary" id="saveBtn" disabled>Αποθήκευση</button>
        </div>
      </header>
      <section class="content" id="content"><p class="muted">Φόρτωση…</p></section>
    </div>
  </div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="<?= e($v('admin.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
