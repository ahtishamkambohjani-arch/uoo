<?php
/**
 * Admin Panel Configuration - University of Okara
 * Change DB_USER, DB_PASS and SITE_URL before deploying
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uo_admin');
define('DB_CHARSET', 'utf8mb4');
define('ADMIN_USERNAME', '3killers');
define('ADMIN_PASSWORD', 'patnership');
define('SESSION_TIMEOUT', 3600);
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', 'assets/uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024);
define('SITE_URL', 'http://localhost/uo/');
define('ADMIN_URL', SITE_URL . 'admin/');
define('ALLOWED_IMAGES', ['jpg','jpeg','png','gif','webp','svg']);
define('ALLOWED_DOCS',   ['pdf','doc','docx','xls','xlsx']);
define('CSRF_TOKEN_NAME', 'uo_csrf_token');
define('RATE_LIMIT_ATTEMPTS', 5);
define('RATE_LIMIT_WINDOW', 900);
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Karachi');
