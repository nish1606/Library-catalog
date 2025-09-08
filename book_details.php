<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1>Book Details</h1>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="add_book.php"><i class="fas fa-plus"></i> Add Book</a></li>
                <li><a href="add_review.php"><i class="fas fa-edit"></i> Add Review</a></li>
                <li><a href="bookshelves.php"><i class="fas fa-book"></i> Bookshelves</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            </ul>
        </nav>
        <form action="search.php" method="get" class="search-form">
            <input type="text" name="query" placeholder="Search books by title or author" required>
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </header>
    <main>
        <?php
        session_start();
        include 'db.php';

        if (isset($_GET['book_id'])) {
            $book_id = intval($_GET['book_id']);
            $sql = "SELECT * FROM books WHERE id = $book_id";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $book = $result->fetch_assoc();
                echo '<div class="book-details">';
                echo '<h2><i class="fas fa-book-open"></i> ' . htmlspecialchars($book['title']) . '</h2>';
                echo '<p>Author: ' . htmlspecialchars($book['author']) . '</p>';
                echo '<p>Published Year: ' . htmlspecialchars($book['published_year']) . '</p>';
                echo '<p>Description: ' . htmlspecialchars($book['description']) . '</p>';
                echo '<div class="rating">';
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $book['rating']) {
                        echo '<span class="star">&#9733;</span>';
                    } else {
                        echo '<span class="star">&#9734;</span>';
                    }
                }
                echo '</div>';
                echo '</div>';

                if (isset($_SESSION['username'])) {
                    $username = $_SESSION['username'];
                    $user_sql = "SELECT id FROM users WHERE username='$username'";
                    $user_result = $conn->query($user_sql);
                    if ($user_result->num_rows > 0) {
                        $user_row = $user_result->fetch_assoc();
                        $user_id = $user_row['id'];

                        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['shelf'])) {
                            $shelf = $_POST['shelf'];

                            $insert_shelf_sql = "INSERT INTO bookshelves (user_id, book_id, shelf) VALUES ('$user_id', '$book_id', '$shelf') ON DUPLICATE KEY UPDATE shelf='$shelf'";
                            if ($conn->query($insert_shelf_sql) === TRUE) {
                                echo "<p>Book added to $shelf successfully.</p>";
                            } else {
                                echo "<p>Error: " . $insert_shelf_sql . "<br>" . $conn->error . "</p>";
                            }
                        }
                        ?>
                        <form action="book_details.php?book_id=<?php echo $book_id; ?>" method="post">
                            <label for="shelf">Add to shelf:</label>
                            <select id="shelf" name="shelf" required>
                                <option value="Want to Read">Want to Read</option>
                                <option value="Currently Reading">Currently Reading</option>
                                <option value="Read">Read</option>
                            </select>
                            <input type="submit" value="Add to Shelf">
                        </form>
                        <?php
                    } else {
                        echo "<p>User not found.</p>";
                    }
                } else {
                    echo "<p>Please <a href='login.php'>login</a> to add books to your shelf.</p>";
                }

                // Fetch and display reviews for the book
                $review_sql = "SELECT * FROM reviews WHERE book_id = $book_id";
                $review_result = $conn->query($review_sql);

                if ($review_result->num_rows > 0) {
                    echo '<h3>Reviews:</h3>';
                    while ($review = $review_result->fetch_assoc()) {
                        echo '<div class="review">';
                        echo '<p><strong>Rating:</strong></p>';
                        echo '<div class="rating">';
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $review['rating']) {
                                echo '<span class="star">&#9733;</span>';
                            } else {
                                echo '<span class="star">&#9734;</span>';
                            }
                        }
                        echo '</div>';
                        echo '<p>' . htmlspecialchars($review['review']) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No reviews found for this book.</p>';
                }
            } else {
                echo '<p>Book not found.</p>';
            }

            $conn->close();
        } else {
            echo '<p>No book selected.</p>';
        }
        ?>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
