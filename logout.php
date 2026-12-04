<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (!empty($_SESSION['user_id'])) {
    logActivity($pdo, 'Keluar dari sistem');
}

session_unset();
session_destroy();
header('Location: ' . BASE_URL . '/login.php');
exit;