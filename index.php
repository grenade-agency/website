<?php
/* GRENADE — front controller: κάθε σελίδα περνά από εδώ (βλ. .htaccess). */
require __DIR__ . '/lib.php';
require __DIR__ . '/templates/parts.php';

$c = load_content();

if (!isset($route)) {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rawurldecode($path);
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
    $route = trim($path, '/');
    if ($route === 'index.php') $route = '';
}
$parts = $route === '' ? [] : explode('/', $route);
$page = $parts[0] ?? '';
$slug = $parts[1] ?? '';
if (count($parts) > 2) $page = '404';

$pages = [
    ''         => 'home',
    'services' => $slug ? 'service' : 'services',
    'work'     => $slug ? 'case' : 'work',
    'pricing'  => 'pricing',
    'about'    => 'about',
    'gren-aid' => 'grenaid',
    'blog'     => $slug ? 'post' : 'blog',
    'contact'  => 'contact',
    'privacy'  => 'privacy',
];
$tpl = $pages[$page] ?? '404';
if (in_array($tpl, ['pricing', 'about', 'grenaid', 'contact', 'privacy', 'home'], true) && $slug) $tpl = '404';

/** Οι σελίδες καλούν not_found() όταν δεν βρίσκουν slug. */
function not_found(array $c): void {
    http_response_code(404);
    require __DIR__ . '/templates/pages/404.php';
    exit;
}

if ($tpl === '404') not_found($c);
require __DIR__ . '/templates/pages/' . $tpl . '.php';
