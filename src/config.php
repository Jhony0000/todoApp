<?php
// src/config.php



ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');


define('BASE_URL', '/');