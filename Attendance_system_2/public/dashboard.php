
<?php
require_once __DIR__.'/../helpers/functions.php';
require_once __DIR__.'/../models/User.php';
requireLogin();
$userModel = new User();
$user = $userModel->findById($_SESSION['user_id']);
if($_SESSION['role'] === 'admin'){
    header('Location: admin/dashboard.php');
    exit;
} else {
    header('Location: student/dashboard.php');
    exit;
}
