<?php
require_once __DIR__ . '/php/db.php';
$featured = [];
if ($conn) {
    $result = $conn->query("SELECT book_id, title, author, price, image FROM books ORDER BY book_id ASC LIMIT 3");
    if ($result) { while ($row = $result->fetch_assoc()) $featured[] = $row; }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Nook | Home</title>
  <link rel="stylesheet" href="css/home.css">
</head>

<body>

<header class="site-header">
  <a class="logo" href="index.php">BOOK <span>NOOK</span></a>

<nav class="navbar">
  <a class="active" href="index.php">Home</a>
  <a href="books.php">Books</a>
  <a href="about.php">About</a>
  <a href="contact.php">Contact</a>
</nav>

</header>

<main>
<section class="hero">

  <div class="hero-copy">
    <p class="eyebrow">A LITTLE PLACE FOR BOOK LOVERS</p>
    <h1>Find your next<br><em>favorite story.</em></h1>
    <p>Explore stories, ideas, and new worlds — one page at a time.</p>
    <a class="button" href="books.php">Explore Books</a>
    <p class="current-date">Today: <time id="currentDate">Loading date…</time></p>
  </div>
  
  <div class="hero-art">

    <div class="book-stack">
      <span>the art of reading</span>
      <b>BOOK<br>NOOK</b>
      <small>Stories live here</small>
    </div>
  
  </div>
</section>

<section class="section" id="featured">

  <div class="section-heading">
    <p class="eyebrow">HAND-PICKED FOR YOU</p>
    <h2>Featured Books</h2>
    <p>Some lovely reads to get you started.</p>
  </div>

<div class="book-grid">
<?php if ($featured): foreach ($featured as $book): ?>

<article class="book-card">

  <div class="book-cover">
    <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>">
  </div>
  
  <h3><?php echo htmlspecialchars($book['title']); ?></h3>
  <p><?php echo htmlspecialchars($book['author']); ?></p>
  <strong><?php echo number_format((float)$book['price'],2); ?> EGP</strong>
  <a class="text-link" href="book-details.php?id=<?php echo (int)$book['book_id']; ?>">View details →</a>

</article>

<?php endforeach; else: ?>
<p class="notice">Books will appear here after you import database.sql and start the website.</p>
<?php endif; ?>
</div>

</section>

<section class="quote-section">
  <p class="eyebrow">A NOTE TO READERS</p>
  <h2>“A book is a quiet place<br>where the imagination grows.”</h2>
  <a class="text-link" href="#featured">Back to featured books ↑</a>
</section>

</main>
<footer class="footer">
  <span>© <span id="year"></span> Book Nook</span>
  <span>Made for book lovers.</span>
</footer>

<script src="js/home.js">
  </script>

  </body>
  </html>