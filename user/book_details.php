<?php
// user/book_details.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin(); // Ensure only logged-in users can access this page

$book = null;
$book_id = null;
$message = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $book_id = (int)$_GET['id'];

    // Prepare statement to fetch book details
    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $book = $result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-danger">Book not found.</div>';
    }
    $stmt->close();
} else {
    $message = '<div class="alert alert-danger">Invalid book ID provided.</div>';
}

// Handle messages after borrowing attempt
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'borrowed') {
        $message = '<div class="alert alert-success">Book successfully borrowed!</div>';
    } elseif ($_GET['status'] === 'not_available') {
        $message = '<div class="alert alert-danger">This book is currently not available for borrowing.</div>';
    } elseif ($_GET['status'] === 'already_borrowed') {
        $message = '<div class="alert alert-danger">You have already borrowed this book.</div>';
    } elseif ($_GET['status'] === 'borrow_error') {
        $message = '<div class="alert alert-danger">An error occurred while trying to borrow the book.</div>';
    }
}

$conn->close();
?>

<h2>Book Details</h2>

<?= $message ?>

<?php if ($book): ?>
    <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3 style="color: #007bff; margin-top: 0;"><?= htmlspecialchars($book['title']) ?></h3>
        <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
        <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
        <p><strong>Publisher:</strong> <?= htmlspecialchars($book['publisher']) ?: 'N/A' ?></p>
        <p><strong>Publication Year:</strong> <?= htmlspecialchars($book['publication_year']) ?: 'N/A' ?></p>
        <p><strong>Genre:</strong> <?= htmlspecialchars($book['genre']) ?: 'N/A' ?></p>
        <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($book['description'])) ?: 'No description available.' ?></p>
        <p><strong>Total Quantity:</strong> <?= htmlspecialchars($book['quantity']) ?></p>
        <p><strong>Available Quantity:</strong> <span style="font-weight: bold; color: <?= $book['available_quantity'] > 0 ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($book['available_quantity']) ?>
        </span></p>

        <div style="margin-top: 20px;">
            <?php if ($book['available_quantity'] > 0): ?>
                <a href="<?= BASE_URL ?>actions/borrow_book.php?book_id=<?= $book['id'] ?>" class="btn" style="background-color: #28a745;">Borrow This Book</a>
            <?php else: ?>
                <button class="btn" style="background-color: #6c757d; cursor: not-allowed;" disabled>Not Available for Borrowing</button>
            <?php endif; ?>
        </div>
    </div>
<?php elseif (!$message): ?>
    <p>Loading book details...</p>
<?php endif; ?>

<p style="margin-top: 20px;"><a href="<?= BASE_URL ?>user/index.php">← Back to Browse Books</a></p>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>