<?php
$success = isset($_GET['sent']) && $_GET['sent'] === '1';
$error = isset($_GET['error']);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Book Nook | Contact</title>
        <link rel="stylesheet" href="css/contact.css">
    </head>

<body>
    <header class="site-header">
        <a class="logo" href="index.php">BOOK <span>NOOK</span>
    </a>
    
    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="books.php">Books</a>
        <a href="about.php">About</a>
        <a class="active" href="contact.php">Contact</a>
    </nav>
</header>

<main class="page-wrap">

    <section class="contact-intro">
        <p class="eyebrow">LET'S TALK BOOKS</p>
        <h1>Get in touch</h1>
        <p>Have a question or a book recommendation? Send us a message.</p>
    </section>


<section class="contact-layout">

    <div class="contact-info">
        <img class="contact-image" src="https://placehold.co/420x220/E3E8DC/59684D?text=Let%27s+Talk+Books" alt="Book-themed contact illustration">
        <h2>We'd love to hear from you.</h2>
        <p>Use the form and we'll keep your message in our little inbox.</p>
        <p><strong>Email:</strong> hello@booknook.example</p>
        <p><strong>Hours:</strong> Sunday – Thursday</p>
    </div>
    
    <form action="php/save-message.php" method="POST" id="contactForm" class="contact-form">

        <label for="name">Your name</label>
        <input id="name" name="name" type="text" required maxlength="100" placeholder="Enter your name">

        <label for="email">Email address</label>
        <input id="email" name="email" type="email" required maxlength="150" placeholder="name@example.com">

        <label for="message">Your message</label>

        <textarea id="message" name="message" rows="5" required maxlength="2000" placeholder="Write your message…"></textarea>
        <button class="button" type="submit">Send Message</button>
        
        <?php if ($success): ?><p class="feedback success">Your message was saved successfully. Thank you!</p>
            <?php elseif ($error): ?>
            <p class="feedback error">Something went wrong. Please check the database setup and try again.</p>
            <?php endif; ?>
        </form>

    </section>
</main>

<footer class="footer">
    <span>© <span id="year"></span> Book Nook</span>
    <span>Made for book lovers.</span>

</footer>

<script src="js/contact.js">
</script>

</body>
</html>