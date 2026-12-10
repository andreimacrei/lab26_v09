<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (in_array($path, ['/style.css', '/app.js', '/covor.svg', '/info-xdebug.php'], true) && is_file(dirname(__DIR__) . '/public' . $path)) {
    return false;
}
require dirname(__DIR__) . '/public/index.php';
