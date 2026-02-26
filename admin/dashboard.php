<?php
// admin/dashboard.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAdmin(); // Ensure only admins can access this page

// Fetch dashboard data (example: total books, total users, borrowed books)
$total_books = 0;
$total_users = 0;
$total_borrowed = 0;

$result_books = $conn->query("SELECT COUNT(*) AS total FROM books");
if ($result_books) {
    $total_books = $result_books->fetch_assoc()['total'];
}

$result_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
if ($result_users) {
    $total_users = $result_users->fetch_assoc()['total'];
}

$result_borrowed = $conn->query("SELECT COUNT(*) AS total FROM borrowed_books WHERE status = 'borrowed'");
if ($result_borrowed) {
    $total_borrowed = $result_borrowed->fetch_assoc()['total'];
}

$conn->close();
?>

<h2>Admin Dashboard</h2>

<p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; flex: 1;">
        <h3>Total Books</h3>
        <p style="font-size: 2em; font-weight: bold;"><?= $total_books ?></p>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; flex: 1;">
        <h3>Registered Users</h3>
        <p style="font-size: 2em; font-weight: bold;"><?= $total_users ?></p>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; flex: 1;">
        <h3>Currently Borrowed</h3>
        <p style="font-size: 2em; font-weight: bold;"><?= $total_borrowed ?></p>
    </div>
</div>

<h3 style="margin-top: 30px;">Quick Actions</h3>
<ul>
    <li><a href="<?= BASE_URL ?>admin/manage_books.php">Manage Books</a></li>
    <li><a href="<?= BASE_URL ?>admin/manage_users.php">Manage Users</a></li>
    <li><a href="<?= BASE_URL ?>admin/view_issued_books.php">View All Issued Books</a></li>
    </ul>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>