<?php
// helpers/auth.php

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
        header('Location: login.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function time_ago($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60)     return 'just now';
    if ($time < 3600)   return floor($time/60) . ' mins ago';
    if ($time < 86400)  return floor($time/3600) . ' hours ago';
    return floor($time/86400) . ' days ago';
}
?>
