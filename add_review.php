<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Add Review</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="add_review.php">Add Review</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Write a Review</h2>
        <?php
        session_start();

        if (isset($_SESSION['username'])) {
            include 'db.php';

            // Fetch all books for the dropdown
            $book_sql = "SELECT id, title FROM books";
            $book_result = $conn->query($book_sql);
        ?>
        
        <form action="add_review.php" method="post">
            <label for="book_id">Book:</label>
            <select id="book_id" name="book_id" required>
                <?php
                while ($book = $book_result->fetch_assoc()) {
                    echo "<option value='" . $book['id'] . "'>" . htmlspecialchars($book['title']) . "</option>";
                }
                ?>
            </select>

            <label for="rating">Rating (1-5):</label>
            <input type="number" id="rating" name="rating" min="1" max="5" required>

            <label for="review">Review:</label>
            <textarea id="review" name="review" rows="5" required></textarea>

            <input type="submit" value="Submit Review">
        </form>

        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $book_id = htmlspecialchars($_POST['book_id']);
                $rating = htmlspecialchars($_POST['rating']);
                $review = htmlspecialchars($_POST['review']);
                $username = $_SESSION['username'];

                // Fetch user_id based on the username
                $user_sql = "SELECT id FROM users WHERE username='$username'";
                $user_result = $conn->query($user_sql);
                if ($user_result->num_rows > 0) {
                    $user_row = $user_result->fetch_assoc();
                    $user_id = $user_row['id'];

                    // Insert the review into the database
                    $sql = "INSERT INTO reviews (book_id, user_id, rating, review) VALUES ('$book_id', '$user_id', '$rating', '$review')";
                    if ($conn->query($sql) === TRUE) {
                        echo "<p style='color: green;'>Review added successfully</p>";
                    } else {
                        echo "<p style='color: red;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
                    }
                } else {
                    echo "<p style='color: red;'>User not found</p>";
                }

                $conn->close();
            }
        } else {
            echo "<p>Please <a href='login.php'>login</a> to add a review.</p>";
        }
        ?>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
