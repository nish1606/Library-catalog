<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1>Add Book</h1>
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
    </header>
    <main>
        <h2>Add a New Book</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "library_db";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $title = $conn->real_escape_string($_POST['title']);
            $author = $conn->real_escape_string($_POST['author']);
            $published_year = $conn->real_escape_string($_POST['published_year']);
            $description = $conn->real_escape_string($_POST['description']);
            $rating = $conn->real_escape_string($_POST['rating']);

            $insert_book_sql = "INSERT INTO books (title, author, published_year, description, rating) 
                                VALUES ('$title', '$author', '$published_year', '$description', '$rating')";

            if ($conn->query($insert_book_sql) === TRUE) {
                echo "<p>New book added successfully!</p>";
            } else {
                echo "<p>Error: " . $insert_book_sql . "<br>" . $conn->error . "</p>";
            }

            $conn->close();
        }
        ?>
        <form action="add_book.php" method="post">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>

            <label for="author">Author:</label>
            <input type="text" id="author" name="author" required>

            <label for="published_year">Published Year:</label>
            <input type="number" id="published_year" name="published_year" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea>

            <label for="rating">Rating:</label>
            <select id="rating" name="rating" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>

            <input type="submit" value="Add Book">
        </form>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
