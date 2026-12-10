<?php
/**
 * GRENADE site — κοινές λειτουργίες (site + admin).
 * Δεν χρειάζεται βάση δεδομένων: όλο το περιεχόμενο ζει στο data/content.json.
 */
declare(strict_types=1);

define('ROOT', __DIR__);
define('DATA_DIR', ROOT . '/data');
define('UPLOAD_DIR', ROOT . '/uploads');
define('CONTENT_FILE', DATA_DIR . '/content.json');
define('CONFIG_FILE', DATA_DIR . '/config.php');
define('MESSAGES_FILE', DATA_DIR . '/messages.php');
define('BACKUP_DIR', DATA_DIR . '/backups');
define('PHP_GUARD', "<?php http_response_code(404); exit; ?>\n");
if (!defined('STATIC_EXPORT')) define('STATIC_EXPORT', false);

/* ---------- Περιεχόμενο ---------- */
function load_content(): array {
    $raw = @file_get_contents(CONTENT_FILE);
    $data = $raw ? json_decode($raw, true) : null;
    return is_array($data) ? $data : [];
}

function save_content(array $data): void {
    if (!is_dir(BACKUP_DIR)) @mkdir(BACKUP_DIR, 0755, true);
    if (is_file(CONTENT_FILE)) {
        @copy(CONTENT_FILE, BACKUP_DIR . '/content-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.json');
        $backups = glob(BACKUP_DIR . '/content-*.json') ?: [];
        rsort($backups);
        foreach (array_slice($backups, 30) as $old) @unlink($old);
    }
    write_atomic(CONTENT_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

function write_atomic(string $file, string $contents): void {
    $tmp = $file . '.tmp' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $contents, LOCK_EX) === false) throw new RuntimeException('Αδυναμία εγγραφής: ' . basename($file));
    if (!rename($tmp, $file)) { @unlink($tmp); throw new RuntimeException('Αδυναμία αποθήκευσης: ' . basename($file)); }
}

/* ---------- Αρχεία που δεν διαβάζονται από browser ---------- */
function read_guarded(string $file, $default) {
    if (!is_file($file)) return $default;
    $raw = (string) file_get_contents($file);
    if (strpos($raw, PHP_GUARD) === 0) $raw = substr($raw, strlen(PHP_GUARD));
    $data = json_decode($raw, true);
    return $data === null ? $default : $data;
}
function write_guarded(string $file, $data): void {
    write_atomic($file, PHP_GUARD . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
function load_config(): array { return read_guarded(CONFIG_FILE, []); }
function save_config(array $cfg): void { write_guarded(CONFIG_FILE, $cfg); }
function load_messages(): array { return read_guarded(MESSAGES_FILE, []); }
function save_messages(array $m): void { write_guarded(MESSAGES_FILE, $m); }

/* ---------- URLs ---------- */
/** Ο φάκελος όπου είναι εγκατεστημένο το site ('' αν είναι στη ρίζα του domain). */
function base_path(): string {
    static $b = null;
    if ($b === null) {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $dir = preg_replace('~/admin$~', '', $dir);
        $b = rtrim($dir, '/');
    }
    return $b;
}

/** Link σε σελίδα του site, π.χ. url('/services/branding'). */
function url(string $path = '/'): string {
    if (STATIC_EXPORT) {
        $p = trim($path, '/');
        $hash = '';
        if (($h = strpos($p, '#')) !== false) { $hash = substr($p, $h); $p = substr($p, 0, $h); }
        if (($q = strpos($p, '?')) !== false) $p = substr($p, 0, $q);
        return ($p === '' ? 'index' : str_replace('/', '-', $p)) . '.html' . $hash;
    }
    return base_path() . '/' . ltrim($path, '/');
}
function asset(string $p): string {
    $v = @filemtime(ROOT . '/' . $p) ?: 1;
    return STATIC_EXPORT ? $p : base_path() . '/' . $p . '?v=' . $v;
}
/** Μετατρέπει τιμή πεδίου (εικόνα ή link) σε ασφαλές URL. */
function safe_url($u): string {
    $u = trim((string)($u ?? ''));
    if ($u === '') return '';
    if (preg_match('~^uploads/[\w.-]+$~', $u)) return STATIC_EXPORT ? $u : base_path() . '/' . $u;
    if (preg_match('~^/~', $u)) return url($u);
    if (preg_match('~^(https?:|mailto:|tel:|#)~i', $u)) return $u;
    if (preg_match('~^[a-z0-9.-]+\.[a-z]{2,}(/.*)?$~i', $u)) return 'https://' . $u;
    return '';
}
function is_external(string $u): bool { return (bool)preg_match('~^https?://~i', $u); }

/* ---------- Εμφάνιση ---------- */
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function nl2p(string $text): string {
    $parts = preg_split("/\n\s*\n/", trim($text)) ?: [];
    return implode('', array_map(fn($p) => '<p>' . nl2br(e($p)) . '</p>', $parts));
}
function lines(string $text): array {
    return array_values(array_filter(array_map('trim', explode("\n", $text)), fn($l) => $l !== ''));
}
function safe_color($c, string $fallback): string {
    return preg_match('/^#[0-9a-f]{6}$/i', (string)$c) ? (string)$c : $fallback;
}

/** Απλή μορφοποίηση κειμένου: ## τίτλος, - λίστα, **έντονα**, [κείμενο](link). Πάντα escaped. */
function md(string $text): string {
    $inline = function (string $s): string {
        $s = e($s);
        $s = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $s);
        return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', function ($m) {
            $href = safe_url(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));
            if ($href === '') return $m[1];
            $ext = is_external($href) ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . e($href) . '"' . $ext . '>' . $m[1] . '</a>';
        }, $s);
    };
    $out = ''; $para = []; $list = [];
    $flushP = function () use (&$para, &$out, $inline) { if ($para) { $out .= '<p>' . implode('<br>', array_map($inline, $para)) . '</p>'; $para = []; } };
    $flushL = function () use (&$list, &$out, $inline) { if ($list) { $out .= '<ul>' . implode('', array_map(fn($l) => '<li>' . $inline($l) . '</li>', $list)) . '</ul>'; $list = []; } };
    foreach (preg_split("/\r?\n/", trim($text)) as $line) {
        $t = trim($line);
        if ($t === '') { $flushP(); $flushL(); continue; }
        if (preg_match('/^###?\s+(.+)$/u', $t, $m)) { $flushP(); $flushL(); $out .= '<h2>' . $inline($m[1]) . '</h2>'; continue; }
        if (preg_match('/^[-•*]\s+(.+)$/u', $t, $m)) { $flushP(); $list[] = $m[1]; continue; }
        $flushL(); $para[] = $t;
    }
    $flushP(); $flushL();
    return $out;
}
function md_plain(string $text, int $len = 160): string {
    $t = trim(preg_replace('/\s+/u', ' ', preg_replace('/(\*\*|^#+\s*|^[-•]\s+)/mu', '', $text)));
    return mb_strlen($t) > $len ? rtrim(mb_substr($t, 0, $len - 1)) . '…' : $t;
}

/** Greeklish slug για clean URLs. */
function slugify(string $s): string {
    $map = ['ου'=>'ou','αυ'=>'av','ευ'=>'ev','αύ'=>'av','εύ'=>'ev','αι'=>'ai','ει'=>'ei','οι'=>'oi','μπ'=>'mp','ντ'=>'nt','γκ'=>'gk',
      'α'=>'a','ά'=>'a','β'=>'v','γ'=>'g','δ'=>'d','ε'=>'e','έ'=>'e','ζ'=>'z','η'=>'i','ή'=>'i','θ'=>'th','ι'=>'i','ί'=>'i','ϊ'=>'i','ΐ'=>'i',
      'κ'=>'k','λ'=>'l','μ'=>'m','ν'=>'n','ξ'=>'x','ο'=>'o','ό'=>'o','π'=>'p','ρ'=>'r','σ'=>'s','ς'=>'s','τ'=>'t','υ'=>'y','ύ'=>'y','ϋ'=>'y','ΰ'=>'y',
      'φ'=>'f','χ'=>'ch','ψ'=>'ps','ω'=>'o','ώ'=>'o'];
    $s = mb_strtolower($s, 'UTF-8');
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim(substr($s, 0, 70), '-') ?: 'item';
}

/** Συμπληρώνει μοναδικά slugs όπου λείπουν (καλείται κατά την αποθήκευση από το admin). */
function ensure_slugs(array $c): array {
    foreach ([['services', 'items'], ['work', 'items'], ['blog', 'posts']] as [$sec, $key]) {
        if (empty($c[$sec][$key]) || !is_array($c[$sec][$key])) continue;
        $seen = [];
        foreach ($c[$sec][$key] as $i => $it) {
            $slug = slugify((string)(($it['slug'] ?? '') !== '' ? $it['slug'] : ($it['title'] ?? 'item')));
            $base = $slug; $n = 2;
            while (isset($seen[$slug])) $slug = $base . '-' . $n++;
            $seen[$slug] = true;
            $c[$sec][$key][$i]['slug'] = $slug;
        }
    }
    return $c;
}

function find_by_slug(array $items, string $slug): ?array {
    foreach ($items as $it) if (($it['slug'] ?? '') === $slug) return $it;
    return null;
}

function greek_date(string $ymd): string {
    $m = ['Ιανουαρίου','Φεβρουαρίου','Μαρτίου','Απριλίου','Μαΐου','Ιουνίου','Ιουλίου','Αυγούστου','Σεπτεμβρίου','Οκτωβρίου','Νοεμβρίου','Δεκεμβρίου'];
    $t = strtotime($ymd);
    return $t ? date('j', $t) . ' ' . $m[(int)date('n', $t) - 1] . ' ' . date('Y', $t) : '';
}

function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
function client_ip(): string { return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'); }

/** Αποτρέπει «σπάσιμο» αν λείπει κάποιο πεδίο: $c->get('a.b.c', default). */
function g(array $arr, string $path, $default = '') {
    foreach (explode('.', $path) as $k) {
        if (!is_array($arr) || !array_key_exists($k, $arr)) return $default;
        $arr = $arr[$k];
    }
    return $arr ?? $default;
}
