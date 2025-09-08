<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Library Catalog</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1>Online Library Catalog</h1>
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
        <h2>Book List</h2>
        <div class="grid-container">
            <?php
            include 'db.php';

            $sql = "SELECT books.*, reviews.review, reviews.rating FROM books 
                    LEFT JOIN reviews ON books.id = reviews.book_id 
                    ORDER BY books.id, reviews.id DESC";
            $result = $conn->query($sql);
            $books = [];
            while ($row = $result->fetch_assoc()) {
                $books[$row['id']][] = $row;
            }

            if (!empty($books)) {
                foreach ($books as $book_reviews) {
                    $book = $book_reviews[0];
                    $latest_review = $book_reviews[0]['review'];
                    $latest_rating = $book_reviews[0]['rating'];

                    echo '<div class="grid-item">';
                    echo '<h3><i class="fas fa-book-open"></i> ' . htmlspecialchars($book['title']) . '</h3>';
                    echo '<p>by ' . htmlspecialchars($book['author']) . '</p>';
                    if ($latest_review) {
                        echo '<p><strong>Latest Review:</strong> ' . htmlspecialchars($latest_review) . '</p>';
                    }
                    echo '<div class="rating">';
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $book['rating']) {
                            echo '<span class="star">&#9733;</span>';
                        } else {
                            echo '<span class="star">&#9734;</span>';
                        }
                    }
                    echo '</div>';
                    echo '<a href="book_details.php?book_id=' . $book['id'] . '">Details</a>';
                    echo '</div>';
                }
            } else {
                echo '<p>No books found.</p>';
            }

            $conn->close();
            ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
