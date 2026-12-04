<?php
require_once __DIR__ . '/config/auth.php';
requireLogin();

if (isStaff()) {
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/pages/my_schedule.php');
}
exit;