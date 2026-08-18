<?php
/**
 * Router khusus buat PHP built-in server pas development.
 * Jalanin: php -S localhost:8080 router.php
 * Kalau di production (Apache/Nginx) pakai .htaccess / rewrite biasa.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path !== '/' && file_exists(__DIR__ . $path) && ! is_dir(__DIR__ . $path)) {
	return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
