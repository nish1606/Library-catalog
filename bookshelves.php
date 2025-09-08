<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookshelves</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Manage Bookshelves</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="add_review.php">Add Review</a></li>
                <li><a href="bookshelves.php">Bookshelves</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Bookshelves</h2>
        <?php
        session_start();
        if (isset($_SESSION['username'])) {
            include 'db.php';

            $username = $_SESSION['username'];
            $user_sql = "SELECT id FROM users WHERE username='$username'";
            $user_result = $conn->query($user_sql);
            if ($user_result->num_rows > 0) {
                $user_row = $user_result->fetch_assoc();
                $user_id = $user_row['id'];

                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_id'], $_POST['shelf'])) {
                    $book_id = intval($_POST['book_id']);
                    $shelf = $_POST['shelf'];

                    $insert_shelf_sql = "INSERT INTO bookshelves (user_id, book_id, shelf) VALUES ('$user_id', '$book_id', '$shelf') ON DUPLICATE KEY UPDATE shelf='$shelf'";
                    if ($conn->query($insert_shelf_sql) === TRUE) {
                        echo "<p>Book added to shelf successfully.</p>";
                    } else {
                        echo "<p>Error: " . $insert_shelf_sql . "<br>" . $conn->error . "</p>";
                    }
                }

                $book_sql = "SELECT id, title FROM books";
                $book_result = $conn->query($book_sql);
                ?>
                <form action="bookshelves.php" method="post">
                    <label for="book_id">Book:</label>
                    <select id="book_id" name="book_id" required>
                        <?php
                        while ($book = $book_result->fetch_assoc()) {
                            echo "<option value='" . $book['id'] . "'>" . htmlspecialchars($book['title']) . "</option>";
                        }
                        ?>
                    </select>

                    <label for="shelf">Shelf:</label>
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

            $conn->close();
        } else {
            echo "<p>Please <a href='login.php'>login</a> to manage your bookshelves.</p>";
        }
        ?>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
