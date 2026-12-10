BOOK NOOK — Web Development Course Project
==========================================

Pages: Home (index.php), Books (books.php), Book Details (book-details.php), About (about.php), Contact (contact.php).

LOCAL SETUP (XAMPP):
1. Start Apache and MySQL in XAMPP Control Panel.
2. Put this folder in C:\xampp\htdocs\Book_Nook_Project\.
3. Open phpMyAdmin at http://localhost/phpmyadmin.
4. Select Import and import database.sql. Existing book_nook_db tables are created if absent; note that the seed INSERT statements may add duplicate sample rows if imported repeatedly.
5. Browse to http://localhost/Book_Nook_Project/index.php.

Requirement review against the professor's PDF:
- 5 linked PHP pages and a navigation link back Home on each: present.
- Cohesive topic (online bookstore): present.
- Internal bookmark anchors: Home links to #featured; quote link also anchors within Home.
- Relevant images: book cover images from database on Home/Books/Details, and theme images on About/Contact. Some image sources are placeholder URLs and require internet access.
- HTML table and div-based layout: present (Books price table and layout containers).
- Dynamic current date on Home: displayed by JavaScript; year in footer too.
- Dedicated CSS and JS for each page: five page CSS files and five page JS files, used by pages; JS behaviors include date, search, tip button, description toggle, contact form validation.
- CSS animations/transitions and styled navigation: included and used.
- PHP/MySQL relational DB: books SELECT and contact messages INSERT implemented.
- Free live hosting including database: NOT YET DEPLOYED; team must publish and test a public URL.

Before submission, test all links, search, details, contact form (confirm row in messages table), date, images, responsive layout, and hosted version.
