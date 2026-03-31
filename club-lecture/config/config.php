<?php
// config/config.php
// ============================================================
// Configuration générale
// ============================================================

define('DB_HOST',   'localhost');
define('DB_NAME',   'club_lecture');
define('DB_USER',   'root');
define('DB_PASS',   'root');         // MAMP par défaut
define('DB_CHARSET','utf8mb4');

define('BASE_URL',  'http://localhost/club-lecture/public/');
define('ROOT_PATH', dirname(__DIR__) . '/');
define('UPLOAD_PATH', ROOT_PATH . 'public/uploads/');

// Taille max upload : 10 Mo
define('MAX_FILE_SIZE', 10 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_DOC_TYPES',   ['application/pdf']);

// Sécurité session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();
