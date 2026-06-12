<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (!is_logged()) {
    redirect('auth/login.php');
}

$role = user()['role'];
$home = [
    'manager' => 'admin/dashboard.php',
    'serveur' => 'tables/index.php',
    'cuisine' => 'commandes/cuisine.php',
    'caissier' => 'caisse/index.php',
    'client' => 'public/menu.php',
];
redirect($home[$role] ?? 'auth/login.php');
