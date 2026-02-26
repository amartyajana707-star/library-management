<?php
// actions/logout_action.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/auth.php';

// Unset all of the session variables
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect to login page
redirect('user/login.php');
?>