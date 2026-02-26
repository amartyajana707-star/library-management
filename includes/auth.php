<?php
// includes/auth.php

// This file is included in almost every page to check authentication.
// It assumes session_start() has already been called (e.g., in config.php).

function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isAuthenticated() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit();
}

function requireLogin() {
    if (!isAuthenticated()) {
        redirect('user/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        // You might want a different redirect for non-admin users trying to access admin pages
        // For now, redirect to login or homepage
        redirect('user/login.php'); // or 'user/index.php'
    }
}

// Extend session lifetime on activity
if (isAuthenticated()) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        // Last activity was too long ago, destroy session
        session_unset();
        session_destroy();
        redirect('user/login.php?timeout=1');
    }
    $_SESSION['last_activity'] = time(); // Update last activity time
}