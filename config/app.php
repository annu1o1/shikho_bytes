<?php
// config/app.php
session_start();

require_once __DIR__ . "/db.php";

define("APP_NAME", "shikho_bytes");
define("BASE_URL", "/shikho_bytes"); // folder name in htdocs

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function is_logged_in() {
    return isset($_SESSION["user"]);
}

function require_login() {
    if (!is_logged_in()) redirect("/auth/login.php");
}

function current_user() {
    return $_SESSION["user"] ?? null;
}

function require_role($role) {
    require_login();
    if (($_SESSION["user"]["role"] ?? "") !== $role) {
        http_response_code(403);
        echo "403 Forbidden";
        exit;
    }
}
