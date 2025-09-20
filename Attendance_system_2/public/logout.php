<?php
require_once __DIR__.'/../helpers/functions.php';
session_destroy();
header('Location: login.php');
exit;