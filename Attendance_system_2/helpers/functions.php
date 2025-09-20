
<?php
session_start();

function flash($key, $message = null){
    if($message === null){
        if(isset($_SESSION['flash'][$key])){
            $m = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $m;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $message;
}

function isLoggedIn(){
    return isset($_SESSION['user_id']);
}
function isAdmin(){
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function requireLogin(){
    if(!isLoggedIn()){
        header('Location: /attendance/public/login.php');
        exit;
    }
}
function requireAdmin(){
    requireLogin();
    if(!isAdmin()){
        header('Location: /attendance/public/login.php');
        exit;
    }
}
