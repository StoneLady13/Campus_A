<?php
// Configuration generale de l'application
define('APP_NAME', 'Le Gourmet - Gestion Restaurant');
define('APP_URL', 'http://localhost/restaurant');
define('CURRENCY', 'FCFA');
define('TVA_RATE', 19.25);
define('TIMEZONE', 'Africa/Douala');

date_default_timezone_set(TIMEZONE);

session_start();
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
