CREATE DATABASE IF NOT EXISTS book_nook_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_nook_db;

CREATE TABLE IF NOT EXISTS books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  author VARCHAR(150) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  category VARCHAR(80) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, price, category, description, image) VALUES
('The Alchemist', 'Paulo Coelho', 250.00, 'Fiction', 'A story about following your dreams and listening to your heart while discovering the meaning of your own journey.', 'https://placehold.co/400x560/E8E1D4/4C5A43?text=The+Alchemist'),
('Atomic Habits', 'James Clear', 320.00, 'Self-Development', 'A practical guide to building good habits, breaking bad ones, and making small changes that lead to remarkable results.', 'https://placehold.co/400x560/DDE5D5/4C5A43?text=Atomic+Habits'),
('It Ends With Us', 'Colleen Hoover', 280.00, 'Romance', 'A contemporary novel about love, difficult choices, and finding the strength to shape your future.', 'https://placehold.co/400x560/EAD9D8/704B50?text=It+Ends+With+Us'),
('Rich Dad Poor Dad', 'Robert T. Kiyosaki', 300.00, 'Finance', 'An introduction to financial literacy through contrasting lessons about money, work, and investing.', 'https://placehold.co/400x560/E5DCC8/5B5143?text=Rich+Dad+Poor+Dad'),
('The Little Prince', 'Antoine de Saint-Exupery', 180.00, 'Classic', 'A beloved classic that explores friendship, imagination, and the things that matter most.', 'https://placehold.co/400x560/DCE8EA/4A626A?text=The+Little+Prince'),
('A Good Girl''s Guide to Murder', 'Holly Jackson', 290.00, 'Mystery', 'A young investigator revisits a closed case and uncovers secrets that challenge the official story.', 'https://placehold.co/400x560/E1E0D5/4B5544?text=Good+Girls+Guide');
