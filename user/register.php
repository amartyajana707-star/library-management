<?php
// user/register.php
require_once __DIR__ . '/../includes/header.php';

// If already logged in, redirect to appropriate dashboard
if (isAuthenticated()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('user/index.php');
    }
}

$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $message = '<div class="alert alert-success">Registration successful! Please log in.</div>';
    } elseif ($_GET['status'] === 'exists') {
        $message = '<div class="alert alert-danger">Username or email already exists.</div>';
    } elseif ($_GET['status'] === 'error') {
        $message = '<div class="alert alert-danger">An error occurred during registration.</div>';
    }
}
?>

<h2>User Registration</h2>

<?= $message ?>

<form action="<?= BASE_URL ?>actions/register_action.php" method="POST">
    <div class="form-group">
        <label for="new_username">Username:</label>
        <input type="text" id="new_username" name="username" required>
    </div>
    <div class="form-group">
        <label for="new_email">Email:</label>
        <input type="email" id="new_email" name="email" required>
    </div>
    <div class="form-group">
        <label for="new_password">Password:</label>
        <input type="password" id="new_password" name="password" required>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <button type="submit" class="btn">Register</button>
</form>

<p>Already have an account? <a href="<?= BASE_URL ?>user/login.php">Login here</a>.</p>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>