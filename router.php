<?php
/**
 * Router for PHP's built-in server during development:
 *
 *   php -S localhost:8095 -t public router.php
 *
 * Real files in public/ are served as they are; everything else goes to the app.
 * PHP files inside public/uploads are never executed.
 */
$path = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$file = __DIR__ . '/public' . $path;

if (str_starts_with($path, '/uploads/') && preg_match('/\.(php\d?|phtml|phar|htaccess)$/i', $path)) {
    http_response_code(404);
    exit;
}

if ($path !== '/' && is_file($file) && !str_ends_with($file, '.php')) {
    if (preg_match('/\.(css|js|svg|png|jpe?g|webp|gif|woff2?|ico)$/i', $path)) {
        header('Cache-Control: public, max-age=604800');
    }
    return false;
}

require __DIR__ . '/public/index.php';
