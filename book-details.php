<?php
require_once __DIR__ . '/php/db.php';
$book = null;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($conn && $id) {
    $stmt = $conn->prepare("SELECT book_id, title, author, price, category, description, image FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id); $stmt->execute(); $result = $stmt->get_result(); $book = $result->fetch_assoc(); $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Book Nook | Book Details</title>
        <link rel="stylesheet" href="css/book-details.css">
    </head>

<body>


    <header class="site-header">
        <a class="logo" href="index.php">BOOK <span>NOOK</span></a>


    <nav class="navbar">
     <a href="index.php">Home</a>
    <a href="books.php">Books</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
</nav>


</header>

<main class="page-wrap">
    
<?php if ($book): ?>
    <section class="details">
        
    <div class="cover">
        <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>">
    </div>
    
    <div class="details-copy">
        <p class="eyebrow"><?php echo htmlspecialchars($book['category']); ?></p>
        <h1><?php echo htmlspecialchars($book['title']); ?></h1>

        <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
        <strong class="price"><?php echo number_format((float)$book['price'],2); ?> EGP</strong>

        <p class="description" id="bookDescription"><?php echo htmlspecialchars($book['description']); ?></p>
        <button class="button" id="descriptionToggle" type="button" aria-expanded="true">Hide Description</button>
        
        <a class="button" href="books.php">← Back to Books</a>
    </div>

</section><?php else: ?>


    <section class="not-found">
        
    <h1>Book not found</h1>
    <p>Please choose a book from our bookshelf.</p>
    <a class="button" href="books.php">Browse Books</a>

</section>

<?php endif; ?>
</main>


<footer class="footer">
    <span>© <span id="year"></span> Book Nook</span>
    <span>Made for book lovers.</span>
</footer>

<script src="js/book-details.js">
</script>

</body>
</html>