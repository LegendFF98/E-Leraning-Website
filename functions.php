<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function is_logged_in() {
    return isset($_SESSION["user_id"]);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function set_flash($message, $type = "success") {
    $_SESSION["flash"] = ["message" => $message, "type" => $type];
}

function show_flash() {
    if (!empty($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        echo '<div class="notice ' . e($flash["type"]) . '">' . e($flash["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}
