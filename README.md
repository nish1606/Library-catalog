### Online Library Catalog

The Online Library Catalog is a web application that allows users to manage and explore a collection of books. Users can view book details, add new books, write reviews, and organize books on virtual bookshelves.

#### Features

  * **View Book List**: The homepage displays a list of all available books, showing the title, author, and a star rating.
  * **Book Details**: Clicking on a book leads to a detailed page with its description, author, and a list of user reviews.
  * **Add a Book**: Authenticated users can add new books to the catalog by providing the title, author, publication year, description, and an initial rating.
  * **Add a Review**: Logged-in users can submit a review for a specific book by selecting it from a dropdown, providing a rating, and writing their review.
  * **Bookshelves**: Users can add books to three different shelves: "Want to Read," "Currently Reading," and "Read."
  * **User Authentication**: The application includes user registration and login functionality to manage user-specific actions like adding reviews and organizing bookshelves.
  * **User Profile**: Each user has a profile page that displays their personal information and a list of all the reviews they have submitted.
  * **Search**: A search bar is available on the navigation bar to find books by title or author.

#### Technologies

  * **Backend**: PHP
  * **Database**: MySQL (using `mysqli` for connection)
  * **Frontend**: HTML, CSS
  * **Database Initialization**: The `add_images.php` script populates the database with initial book data and adds a `description` column to the `books` table if it doesn't already exist.

#### File Descriptions

  * `index.php`: The homepage that displays a list of all books.
  * `add_book.php`: A form for adding a new book to the database.
  * `add_review.php`: A form for logged-in users to add a review for a book.
  * `book_details.php`: Displays detailed information about a single book, including its description and reviews. It also allows logged-in users to add the book to a bookshelf.
  * `bookshelves.php`: A page for managing bookshelves, allowing users to add books to their "Want to Read," "Currently Reading," or "Read" shelves.
  * `login.php`: Handles user login authentication.
  * `register.php`: Handles new user registration.
  * `profile.php`: Shows the current user's profile and their submitted reviews.
  * `db.php`: Contains the database connection logic.
  * `add_images.php`: A utility script to pre-populate the `books` and `reviews` tables with sample data.

#### Setup

1.  **Database Configuration**:

      * Ensure you have a MySQL server running.
      * Create a database named `library_db`.
      * Update the `$servername`, `$username`, and `$password` variables in `db.php` to match your MySQL credentials.
      * You will need to create the `users`, `books`, `reviews`, and `bookshelves` tables.

2.  **Table Structure (SQL)**:

    ```sql
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL
    );

    CREATE TABLE books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        published_year INT,
        isbn VARCHAR(20),
        goodreads_id VARCHAR(50),
        description TEXT,
        rating DECIMAL(3, 2)
    );

    CREATE TABLE reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        book_id INT,
        user_id INT,
        rating INT NOT NULL,
        review TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE bookshelves (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        book_id INT NOT NULL,
        shelf ENUM('Want to Read', 'Currently Reading', 'Read') NOT NULL,
        UNIQUE KEY (user_id, book_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
    );
    ```

3.  **Populate Database**:

      * After setting up the tables, run the `add_images.php` script once in your browser to populate the `books` and `reviews` tables with sample data.

4.  **Run the Application**:

      * Place all the PHP files in your web server's root directory (e.g., `htdocs` for XAMPP).
      * Navigate to `http://localhost/index.php` in your web browser to access the application.
