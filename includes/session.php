<?php

function session_start_once() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function session_get($key, $default = null) {
    session_start_once();
    return $_SESSION[$key] ?? $default;
}

function session_set($key, $value) {
    session_start_once();
    $_SESSION[$key] = $value;
}

function session_has($key) {
    session_start_once();
    return isset($_SESSION[$key]);
}

function session_remove($key) {
    session_start_once();
    unset($_SESSION[$key]);
}

function session_destroy_all() {
    session_start_once();
    session_destroy();
}

function session_flash($key, $value = null) {
    session_start_once();
    if ($value === null) {
        $flash = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $flash;
    }
    $_SESSION['_flash'][$key] = $value;
    return null;
}

