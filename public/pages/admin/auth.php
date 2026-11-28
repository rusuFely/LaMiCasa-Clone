<?php

session_start();

require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../app/Models/User.php';

// Verificăm dacă utilizatorul este autentificat
if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

// Obținem utilizatorul din baza de date
$userModel = new User($pdo);
$admin = $userModel->findById($_SESSION['user_id']);

// Verificăm dacă utilizatorul este administrator
if (!$admin || $admin['user_type'] !== 'ADMIN') {
    header('Location: /pages/account.php');
    exit;
}
