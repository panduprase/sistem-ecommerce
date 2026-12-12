<?php
declare(strict_types=1);

define('APP_NAME', 'PanzShop');
define('BASE_URL', '/sistem-ecommerce'); // Ubah menjadi '' jika aplikasi dipasang langsung di document root
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'db_ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
