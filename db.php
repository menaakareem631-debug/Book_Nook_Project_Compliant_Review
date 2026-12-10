<?php
// Database connection settings.
$host = "localhost";
$username = "root";
$password = "";
$database = "book_nook_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    // The pages can still load, but database-driven content will be unavailable.
    $conn = null;
} else {
    $conn->set_charset("utf8mb4");
}
?>