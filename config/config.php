<?php
// Configuration generale de l'application
define('APP_NAME', 'Le Gourmet - Gestion Restaurant');
define('APP_URL', 'http://localhost/restaurant');
define('CURRENCY', '€');
define('TVA_RATE', 10.00);
define('TIMEZONE', 'Europe/Paris');

date_default_timezone_set(TIMEZONE);

session_start();
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
