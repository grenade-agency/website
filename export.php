<?php
// Δημιουργεί στατική προεπισκόπηση μιας σελίδας: php export.php services/branding > out.html
define('STATIC_EXPORT', true);
$route = $argv[1] ?? '';
$_SERVER['HTTP_HOST'] = 'grenade.gr';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/' . $route;
require __DIR__ . '/index.php';
