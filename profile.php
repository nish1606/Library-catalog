<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "<p>User not found</p>";
    $conn->close();
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Profile</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?></h2>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <h3 >Your Reviews</h3>
        <?php
        $sql = "SELECT reviews.rating, reviews.review, books.title 
                FROM reviews 
                JOIN books ON reviews.book_id = books.id 
                WHERE reviews.user_id = " . $user['id'];
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($review = $result->fetch_assoc()) {
                echo "<div class='review'>";
                echo "<h4>" . htmlspecialchars($review['title']) . "</h4>";
                echo "<p>Rating: " . $review['rating'] . "/5</p>";
                echo "<p>" . htmlspecialchars($review['review']) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No reviews found</p>";
        }
        $conn->close();
        ?>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>