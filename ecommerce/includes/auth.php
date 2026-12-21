<?php
// Starts session and provides login + helper functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Output buffering lets us redirect (header Location) even after HTML has started
ob_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: " . BASE_URL . "login.php");
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header("Location: " . BASE_URL . "login.php");
        exit;
    }
}

// Escapes output to prevent XSS
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Flash messages: set one before a redirect, show it on the next page
function flash_set($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_show() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash-data d-none" data-type="' . e($f['type']) . '" data-msg="' . e($f['msg']) . '"></div>';
    }
}

require_once __DIR__ . '/functions.php';
