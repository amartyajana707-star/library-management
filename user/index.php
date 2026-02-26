<?php
// user/index.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin(); // Ensure user is logged in

$books = [];
$search_query = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_query = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? ORDER BY title ASC");
    $param = '%' . $search_query . '%';
    $stmt->bind_param("sss", $param, $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM books ORDER BY title ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
    }
}

$conn->close();
?>

<h2>Browse Books</h2>

<form method="GET" action="<?= BASE_URL ?>user/index.php">
    <div class="form-group" style="display: flex; gap: 10px;">
        <input type="text" name="search" placeholder="Search by title, author, or ISBN" value="<?= htmlspecialchars($search_query) ?>" style="flex-grow: 1;">
        <button type="submit" class="btn">Search</button>
    </div>
</form>

<?php if (empty($books)): ?>
    <p>No books found.</p>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Title</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Author</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">ISBN</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Available</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['title']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['author']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['isbn']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['available_quantity']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <a href="<?= BASE_URL ?>user/book_details.php?id=<?= $book['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em;">View Details</a>
                        <?php if ($book['available_quantity'] > 0): ?>
                            <a href="<?= BASE_URL ?>actions/borrow_book.php?book_id=<?= $book['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #28a745;">Borrow</a>
                        <?php else: ?>
                            <span style="color: grey;">Unavailable</span>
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