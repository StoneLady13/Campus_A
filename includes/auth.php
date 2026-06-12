<?php
// Verification d'authentification et de role
require_once __DIR__ . '/../config/config.php';

function user() {
    return $_SESSION['user'] ?? null;
}

function is_logged() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged()) {
        flash('error', 'Veuillez vous connecter pour accéder à cette page.');
        redirect('auth/login.php');
    }
}

function has_role(...$roles) {
    if (!is_logged()) return false;
    return in_array($_SESSION['user']['role'], $roles, true);
}

function require_role(...$roles) {
    require_login();
    if (!has_role(...$roles)) {
        http_response_code(403);
        die('<div style="font-family:sans-serif;padding:40px;text-align:center"><h1>403 - Accès refusé</h1><p>Vous n\'avez pas les droits nécessaires.</p><a href="' . APP_URL . '">Retour</a></div>');
    }
}
