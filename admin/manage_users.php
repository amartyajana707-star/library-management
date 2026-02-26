<?php
// admin/manage_users.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAdmin(); // Ensure only admins can access this page

$users = [];
$message = '';

// Get the currently logged-in admin's ID to prevent self-deletion/modification
$current_admin_id = $_SESSION['user_id'];

// Handle messages from actions (edit, delete)
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'updated') {
        $message = '<div class="alert alert-success">User updated successfully!</div>';
    } elseif ($_GET['status'] === 'deleted') {
        $message = '<div class="alert alert-success">User deleted successfully!</div>';
    } elseif ($_GET['status'] === 'error') {
        $message = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
    } elseif ($_GET['status'] === 'self_delete_error') {
        $message = '<div class="alert alert-danger">You cannot delete your own admin account.</div>';
    }
}

// Fetch all users from the database, ordered by role then username
// You might want to exclude the current admin from this list for simplicity in action handling
$result = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY role ASC, username ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
} else {
    $message .= '<div class="alert alert-danger">Error fetching users: ' . $conn->error . '</div>';
}

$conn->close();
?>

<h2>Manage Users</h2>

<?= $message ?>

<h3 style="margin-top: 20px;">All Users</h3>

<?php if (empty($users)): ?>
    <p>No users registered yet.</p>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Username</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Email</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Role</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Registered On</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($user['username']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($user['email']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars(ucfirst($user['role'])) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <?php if ($user['id'] != $current_admin_id): // Prevent admin from editing/deleting themselves directly from this list ?>
                            <a href="<?= BASE_URL ?>admin/edit_user.php?id=<?= $user['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #17a2b8;">Edit</a>
                            <a href="<?= BASE_URL ?>actions/delete_user.php?id=<?= $user['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete user <?= htmlspecialchars($user['username']) ?>?');">Delete</a>
                        <?php else: ?>
                            <span style="color: grey;">(Your Account)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>