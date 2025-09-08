<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
    $book_id = htmlspecialchars($_POST['book_id']);
    $shelf = htmlspecialchars($_POST['shelf']);
    $username = $_SESSION['username'];

    // Fetch user ID
    $user_sql = "SELECT id FROM users WHERE username='$username'";
    $user_result = $conn->query($user_sql);
    if ($user_result->num_rows > 0) {
        $user_row = $user_result->fetch_assoc();
        $user_id = $user_row['id'];

        // Check if the book is already on the user's shelf
        $check_sql = "SELECT id FROM bookshelves WHERE user_id='$user_id' AND book_id='$book_id'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            // Update the existing shelf entry
            $update_sql = "UPDATE bookshelves SET shelf='$shelf' WHERE user_id='$user_id' AND book_id='$book_id'";
            if ($conn->query($update_sql) === TRUE) {
                echo "<p style='color: green;'>Shelf updated successfully</p>";
            } else {
                echo "<p style='color: red;'>Error updating shelf: " . $conn->error . "</p>";
            }
        } else {
            // Insert a new shelf entry
            $insert_sql = "INSERT INTO bookshelves (user_id, book_id, shelf) VALUES ('$user_id', '$book_id', '$shelf')";
            if ($conn->query($insert_sql) === TRUE) {
                echo "<p style='color: green;'>Book added to shelf</p>";
            } else {
                echo "<p style='color: red;'>Error adding book to shelf: " . $conn->error . "</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>User  not found</p>";
    }
    $conn->close();
} else {
    echo "<p style='color: red;'>Invalid request</p>";
}
header("Location: book_details.php?book_id=$book_id");