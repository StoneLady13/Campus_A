<?php
require_once __DIR__ . '/../config/config.php';
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Vous avez été déconnecté.');
redirect('auth/login.php');
