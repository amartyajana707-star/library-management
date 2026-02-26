<?php
// admin/manage_books.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAdmin(); // Ensure only admins can access this page

$books = [];
$message = '';

// Handle messages from actions (add, edit, delete)
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'added') {
        $message = '<div class="alert alert-success">Book added successfully!</div>';
    } elseif ($_GET['status'] === 'updated') {
        $message = '<div class="alert alert-success">Book updated successfully!</div>';
    } elseif ($_GET['status'] === 'deleted') {
        $message = '<div class="alert alert-success">Book deleted successfully!</div>';
    } elseif ($_GET['status'] === 'error') {
        $message = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
    }
}

// Fetch all books from the database
$result = $conn->query("SELECT * FROM books ORDER BY title ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
} else {
    $message .= '<div class="alert alert-danger">Error fetching books: ' . $conn->error . '</div>';
}

$conn->close();
?>

<h2>Manage Books</h2>

<?= $message ?>

<h3>Add New Book</h3>
<form action="<?= BASE_URL ?>actions/add_book.php" method="POST">
    <div class="form-group">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>
    </div>
    <div class="form-group">
        <label for="author">Author:</label>
        <input type="text" id="author" name="author" required>
    </div>
    <div class="form-group">
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" placeholder="e.g., 978-0321765723">
    </div>
    <div class="form-group">
        <label for="publisher">Publisher:</label>
        <input type="text" id="publisher" name="publisher">
    </div>
    <div class="form-group">
        <label for="publication_year">Publication Year:</label>
        <input type="number" id="publication_year" name="publication_year" min="1000" max="<?= date('Y') ?>">
    </div>
    <div class="form-group">
        <label for="genre">Genre:</label>
        <input type="text" id="genre" name="genre">
    </div>
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" min="1" required>
    </div>
    <button type="submit" class="btn">Add Book</button>
</form>

<h3 style="margin-top: 40px;">All Books</h3>

<?php if (empty($books)): ?>
    <p>No books currently in the library.</p>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Title</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Author</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">ISBN</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Quantity</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Available</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['title']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['author']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['isbn']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['quantity']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($book['available_quantity']) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;">
                        <a href="<?= BASE_URL ?>admin/edit_book.php?id=<?= $book['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #17a2b8;">Edit</a>
                        <a href="<?= BASE_URL ?>actions/delete_book.php?id=<?= $book['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.9em; background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>