<?php
// user/my_books.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin(); // Ensure only logged-in users can access this page

$user_id = $_SESSION['user_id'];
$borrowed_books = [];

// Fetch borrowed books for the current user
// Join with 'books' table to get book details
$stmt = $conn->prepare("
    SELECT
        bb.id AS borrowed_id,
        bb.borrow_date,
        bb.due_date,
        bb.return_date,
        bb.status,
        b.title,
        b.author,
        b.isbn
    FROM
        borrowed_books bb
    JOIN
        books b ON bb.book_id = b.id
    WHERE
        bb.user_id = ?
    ORDER BY
        bb.borrow_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $borrowed_books[] = $row;
}

$stmt->close();
$conn->close();
?>

<h2>My Borrowed Books</h2>

<?php if (empty($borrowed_books)): ?>
    <p>You haven't borrowed any books yet.</p>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Title</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Author</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">ISBN</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Borrow Date</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Due Date</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Return Date</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Status</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrowed_books as $book): ?>
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['title']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['author']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['isbn']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['borrow_date']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <?php
                        $due_date = new DateTime($book['due_date']);
                        $current_date = new DateTime();
                        if ($book['status'] === 'borrowed' && $due_date < $current_date) {
                            echo '<span style="color: red; font-weight: bold;">' . htmlspecialchars($book['due_date']) . ' (Overdue)</span>';
                        } else {
                            echo htmlspecialchars($book['due_date']);
                        }
                        ?>
                    </td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <?= $book['return_date'] ? htmlspecialchars($book['return_date']) : 'N/A' ?>
                    </td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <?= ucfirst(str_replace('_', ' ', htmlspecialchars($book['status']))) ?>
                    </td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <?php if ($book['status'] === 'borrowed'): ?>
                            <a href="<?= BASE_URL ?>actions/return_request.php?borrowed_id=<?= $book['borrowed_id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #ffc107;">Request Return</a>
                        <?php elseif ($book['status'] === 'pending_return'): ?>
                            <span style="color: orange;">Return Pending</span>
                        <?php else: ?>
                            <span>-</span>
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