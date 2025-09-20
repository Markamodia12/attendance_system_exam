<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Course.php';
requireAdmin();
$courseModel = new Course();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['program_name'] ?? '');
    $code = trim($_POST['program_code'] ?? '');
    if($name === '' || $code === ''){
        flash('error','Please fill fields');
        header('Location: dashboard.php');
        exit;
    }
    $courseModel->create($name,$code);
    flash('success','Course added');
    header('Location: dashboard.php');
    exit;
}