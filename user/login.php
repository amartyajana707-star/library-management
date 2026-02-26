<?php
// user/login.php
require_once __DIR__ . '/../includes/header.php';

// If already logged in, redirect to appropriate dashboard
if (isAuthenticated()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('user/index.php');
    }
}

$error_message = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'invalid_credentials') {
        $error_message = 'Invalid username or password.';
    } elseif ($_GET['error'] === 'timeout') {
        $error_message = 'Your session has expired. Please log in again.';
    }
}
?>

<h2>User Login</h2>

<?php if ($error_message): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error_message) ?>
    </div>
<?php endif; ?>

<form action="<?= BASE_URL ?>actions/login_action.php" method="POST">
    <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn">Login</button>
</form>

<p>Don't have an account? <a href="<?= BASE_URL ?>user/register.php">Register here</a>.</p>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>