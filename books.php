<?php
require_once __DIR__ . '/php/db.php';
$books = [];
if ($conn) {
    $result = $conn->query("SELECT book_id, title, author, price, category, image FROM books ORDER BY title");
    if ($result) { while ($row = $result->fetch_assoc()) $books[] = $row; }
}
?>


<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Nook | Books</title>
    <link rel="stylesheet" href="css/books.css">
</head>

<body>
    <header class="site-header">
        <a class="logo" href="index.php">BOOK <span>NOOK</span>

</a>
<nav class="navbar">
    <a href="index.php">Home</a>
    <a class="active" href="books.php">Books</a><a href="about.php">About</a>
    <a href="contact.php">Contact</a>
</nav>
</header>

<main class="page-wrap">
    <section class="page-intro">
        <p class="eyebrow">THE BOOKSHELF</p>
        <h1>Explore our books</h1>
        <p>Find a story that feels like yours.</p>
    </section>

<label class="search-label" for="bookSearch">Search by title, author, or category</label>
<input id="bookSearch" class="search" type="search" placeholder="Try “habits” or “fiction”…">
<div class="book-grid" id="bookGrid">

<?php foreach ($books as $book): ?>

<article class="book-card" data-search="<?php echo htmlspecialchars(strtolower($book['title'].' '.$book['author'].' '.$book['category'])); ?>">


     <div class="book-cover">
        <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>">
</div>

<div class="category"><?php echo htmlspecialchars($book['category']); ?>
</div>

<h2><?php echo htmlspecialchars($book['title']); ?></h2>
<p><?php echo htmlspecialchars($book['author']); ?></p>


<strong><?php echo number_format((float)$book['price'],2); ?> EGP
</strong>

<a class="button small" href="book-details.php?id=<?php echo (int)$book['book_id']; ?>">View Details</a>
</article>

<?php endforeach; ?>

</div>

<?php if (!$books): ?>
    <p class="notice">No books found. Import database.sql into MySQL first.</p>
    <?php endif; ?>
<p id="noResults" class="notice hidden">No matching books. Try another search.</p>


<section class="price-section">
    <h2>Quick price list</h2>
    <p>A simple table of books and their prices.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Book</th><th>Author</th><th>Price (EGP)</th></tr>
            </thead>
            
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo number_format((float)$book['price'],2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
     </table>
    </div>
</section>

</main>
<footer class="footer">
    <span>© <span id="year">
</span> Book Nook</span><span>Made for book lovers.</span>

</footer>

<script src="js/books.js">
</script>

</body>
</html>