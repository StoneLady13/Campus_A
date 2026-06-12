<?php
// Fonctions utilitaires

function format_prix($montant) {
    return number_format((float)$montant, 0, ',', ' ') . ' ' . CURRENCY;
}

function format_date($date, $with_time = false) {
    if (empty($date)) return '-';
    $fmt = $with_time ? 'd/m/Y H:i' : 'd/m/Y';
    return date($fmt, strtotime($date));
}

function generer_numero($prefix = 'CMD') {
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

function redirect($path) {
    header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

function flash($key, $message = null) {
    if ($message === null) {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    $_SESSION['flash'][$key] = $message;
}

function e($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

function badge_statut($statut) {
    $map = [
        'libre' => 'success', 'occupee' => 'danger', 'reservee' => 'warning', 'hors_service' => 'secondary',
        'en_attente' => 'warning', 'confirmee' => 'success', 'annulee' => 'danger', 'terminee' => 'secondary',
        'en_preparation' => 'info', 'prete' => 'primary', 'pret' => 'primary',
        'servie' => 'success', 'servi' => 'success', 'payee' => 'success',
        'commandee' => 'info', 'livree' => 'success',
        'especes' => 'success', 'carte' => 'primary', 'cheque' => 'info', 'en_ligne' => 'warning',
        'virement' => 'primary', 'prelevement' => 'info', 'mobile_money' => 'warning',
        'sur_place' => 'primary', 'emporter' => 'info', 'livraison' => 'warning',
        'entree' => 'success', 'sortie' => 'danger', 'ajustement' => 'warning',
    ];
    $color = $map[$statut] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . str_replace('_', ' ', e($statut)) . '</span>';
}

function strftime_fr($date, $short = false) {
    $mois = $short
        ? ['jan','fev','mar','avr','mai','juin','juil','aout','sep','oct','nov','dec']
        : ['janvier','fevrier','mars','avril','mai','juin','juillet','aout','septembre','octobre','novembre','decembre'];
    if (is_string($date)) $date = new DateTime($date);
    return $mois[(int)$date->format('n') - 1];
}

function role_label($role) {
    $map = [
        'manager' => 'Manager',
        'serveur' => 'Serveur',
        'cuisine' => 'Cuisine',
        'caissier' => 'Caissier',
        'client' => 'Client',
    ];
    return $map[$role] ?? $role;
}
