<?php
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Course.php';
requireAdmin();

$courseModel = new Course();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

if ($courseModel->delete($id)) {
    header("Location: dashboard.php");
    exit;
} else {
    die("Failed to delete course.");
}