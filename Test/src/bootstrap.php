<?php
// src/bootstrap.php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';

$lifetime = 0;
$secure = !empty($config['https']);
$httponly = true;
$samesite = 'Lax';

session_set_cookie_params([
    'lifetime' => $lifetime,
    'path' => '/',
    'secure' => $secure,
    'httponly' => $httponly,
    'samesite' => $samesite, 
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Basale security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer-when-downgrade');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://code.jquery.com; style-src 'self' 'unsafe-inline'; img-src 'self' data:; base-uri 'self'; form-action'self'; frame-ancestors 'none';");

require_once __DIR__ . '/Helpers/Session.php';
require_once __DIR__ . '/Helpers/Csrf.php';
require_once __DIR__ . '/Helpers/Validation.php';
require_once __DIR__ . '/Models/UserRepository.php';
require_once __DIR__ . '/Controllers/AuthController.php';

//Database connection (PDO)
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;

    $cfg = require __DIR__ . '/config.php';
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $cfg['db']['host'],
        $cfg['db']['port'],
        $cfg['db']['name'],
        $cfg['db']['charset']
    );
    $pdo = new PDO($dsn, $cfg['db']['user'], $cfg['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

//Helper to prevent XSS in output
function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>