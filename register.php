<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <h1>Register</h1>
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
        <h2>Create an Account</h2>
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

            $username = $conn->real_escape_string($_POST['username']);
            $email = $conn->real_escape_string($_POST['email']);
            $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_BCRYPT);

            $insert_user_sql = "INSERT INTO users (username, email, password) 
                                VALUES ('$username', '$email', '$password')";

            if ($conn->query($insert_user_sql) === TRUE) {
                echo "<p>Account created successfully! <a href='login.php'>Login here</a>.</p>";
            } else {
                echo "<p>Error: " . $insert_user_sql . "<br>" . $conn->error . "</p>";
            }

            $conn->close();
        }
        ?>
        <form action="register.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Register">
        </form>
    </main>
    <footer>
        <p>&copy; 2024 Online Library Catalog</p>
    </footer>
</body>
</html>
