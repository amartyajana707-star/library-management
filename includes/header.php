<?php
// includes/header.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php'; // Include auth functions
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body>
    <header>
        <h1>Library Management System</h1>
    </header>
    <nav>
        <ul>
            <?php if (isAuthenticated()): ?>
                <?php if (isAdmin()): ?>
                    <li><a href="<?= BASE_URL ?>admin/dashboard.php">Admin Dashboard</a></li>
                    <li><a href="<?= BASE_URL ?>admin/manage_books.php">Manage Books</a></li>
                    <li><a href="<?= BASE_URL ?>admin/manage_users.php">Manage Users</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>user/index.php">Browse Books</a></li>
                    <li><a href="<?= BASE_URL ?>user/my_books.php">My Books</a></li>
                <?php endif; ?>
                <li><a href="<?= BASE_URL ?>actions/logout_action.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>user/login.php">Login</a></li>
                <li><a href="<?= BASE_URL ?>user/register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <main class="container">