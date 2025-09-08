<?php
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
// Enable error reporting 
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); // Ensure the description column exists 
$conn->query("ALTER TABLE books ADD COLUMN description TEXT");

// Sample book data with descriptions
$books = [
    ["The Great Gatsby", "F. Scott Fitzgerald", "1925", "9780743273565", "OL1M", "A tragic love story set in the Jazz Age, exploring themes of wealth, obsession, and the American Dream."],
    ["To Kill a Mockingbird", "Harper Lee", "1960", "9780061120084", "OL2M", "A powerful tale of racial injustice and childhood innocence set in the Deep South."],
    ["1984", "George Orwell", "1949", "9780451524935", "OL3M", "A dystopian novel exploring themes of totalitarianism, surveillance, and individual freedom."],
    ["Pride and Prejudice", "Jane Austen", "1813", "9780141439518", "OL4M", "A classic romance about the manners and matrimonial machinations of British society."],
    ["The Catcher in the Rye", "J.D. Salinger", "1951", "9780316769488", "OL5M", "A story of teenage angst and alienation narrated by the iconic Holden Caulfield."],
    ["The Hobbit", "J.R.R. Tolkien", "1937", "9780345339683", "OL6M", "An epic adventure of a hobbit named Bilbo Baggins who sets out on a quest to reclaim a stolen treasure."],
    ["Fahrenheit 451", "Ray Bradbury", "1953", "9781451673319", "OL7M", "A dystopian novel about a future where books are banned and 'firemen' burn any they find."],
    ["Brave New World", "Aldous Huxley", "1932", "9780060850524", "OL8M", "A dystopian novel that explores a futuristic society driven by technological advancements and social engineering."],
    ["The Lord of the Rings", "J.R.R. Tolkien", "1954", "9780544003415", "OL9M", "An epic high-fantasy tale of a quest to destroy a powerful ring."],
    ["Animal Farm", "George Orwell", "1945", "9780451526342", "OL10M", "An allegorical novella reflecting events leading up to the Russian Revolution and subsequent Stalinist regime."],
    ["Harry Potter and the Sorcerer's Stone", "J.K. Rowling", "1997", "9780439708180", "OL11M", "The first book in the Harry Potter series, introducing the magical world and the battle between good and evil."],
    ["The Chronicles of Narnia", "C.S. Lewis", "1950", "9780064471190", "OL12M", "A magical adventure series set in the fantastical world of Narnia."],
    ["The Hunger Games", "Suzanne Collins", "2008", "9780439023481", "OL13M", "A dystopian novel where children are forced to compete in a televised death match."],
    ["Jane Eyre", "Charlotte Brontë", "1847", "9780141441146", "OL14M", "A novel following the life of an orphaned girl as she grows up, falls in love, and uncovers dark secrets."],
    ["Wuthering Heights", "Emily Brontë", "1847", "9780141439556", "OL15M", "A tale of passion and revenge on the Yorkshire moors."],
    ["Moby-Dick", "Herman Melville", "1851", "9780142437247", "OL16M", "The epic tale of Captain Ahab's obsessive quest to kill the white whale."],
    ["War and Peace", "Leo Tolstoy", "1869", "9780140447934", "OL17M", "A historical novel set against the backdrop of the Napoleonic Wars."],
    ["Crime and Punishment", "Fyodor Dostoevsky", "1866", "9780140449136", "OL18M", "A psychological drama about a young man who commits a murder and grapples with guilt and redemption."],
    ["The Brothers Karamazov", "Fyodor Dostoevsky", "1880", "9780374528379", "OL19M", "A philosophical novel exploring morality, free will, and faith through the lives of three brothers."],
    ["The Odyssey", "Homer", "-800", "9780140268867", "OL20M", "An epic poem recounting the adventures of Odysseus as he returns home from the Trojan War."],
    ["The Iliad", "Homer", "-750", "9780140275360", "OL21M", "An epic poem about the Trojan War and the hero Achilles."],
    ["The Divine Comedy", "Dante Alighieri", "1320", "9780142437223", "OL22M", "Dante's epic journey through Hell, Purgatory, and Paradise."],
    ["Hamlet", "William Shakespeare", "1603", "9780140714548", "OL23M", "Shakespeare's tragedy about the Prince of Denmark seeking revenge for his father's murder."],
    ["Macbeth", "William Shakespeare", "1606", "9780140714784", "OL24M", "Shakespeare's tragedy about ambition, power, and guilt."],
    ["Great Expectations", "Charles Dickens", "1861", "9780141439563", "OL25M", "The story of an orphan named Pip and his growth and personal development."],
    ["A Tale of Two Cities", "Charles Dickens", "1859", "9780141439600", "OL26M", "A historical novel set during the French Revolution."],
    ["Les Misérables", "Victor Hugo", "1862", "9780140444308", "OL27M", "A story of redemption and revolution in 19th-century France."],
    ["The Count of Monte Cristo", "Alexandre Dumas", "1844", "9780140449266", "OL28M", "A tale of betrayal and revenge."],
    ["Anna Karenina", "Leo Tolstoy", "1877", "9780140449174", "OL29M", "A tragic love story set against the backdrop of Russian society."],
    ["The Alchemist", "Paulo Coelho", "1988", "9780061122415", "OL30M", "A fable about following your dreams and listening to your heart."],
    ["The Kite Runner", "Khaled Hosseini", "2003", "9781594631931", "OL31M", "A story of friendship, betrayal, and redemption set in Afghanistan."],
    ["The Book Thief", "Markus Zusak", "2005", "9780375842207", "OL32M", "A tale of a young girl living in Nazi Germany who finds solace in stealing books."],
    ["Life of Pi", "Yann Martel", "2001", "9780156027328", "OL33M", "A spiritual adventure story of a boy stranded on a lifeboat with a Bengal tiger."],
    ["The Da Vinci Code", "Dan Brown", "2003", "9780307474278", "OL34M", "A mystery thriller involving a secret society and hidden religious truths."],
    ["The Road", "Cormac McCarthy", "2006", "9780307387899", "OL35M", "A post-apocalyptic novel about a father and son's journey to survive."],
    ["The Girl with the Dragon Tattoo", "Stieg Larsson", "2005", "9780307454546", "OL36M", "A gripping mystery involving a journalist and a hacker."],
    ["Gone Girl", "Gillian Flynn", "2012", "9780307588364", "OL37M", "A psychological thriller about a husband suspected of causing his wife's disappearance."],
    ["The Help", "Kathryn Stockett", "2009", "9780425232200", "OL38M", "A story of African American maids working in white households in the 1960s South."],
    ["Twilight", "Stephenie Meyer", "2005", "9780316015844", "OL39M", "A love story between a human girl and a vampire."],
    ["The Lovely Bones", "Alice Sebold", "2002", "9780316168816", "OL40M", "A haunting tale of a young girl who watches from the afterlife as her family copes with her murder."],
    ["Memoirs of a Geisha", "Arthur Golden", "1997", "9780679781585", "OL41M", "A fictional memoir of a geisha in pre-WWII Japan."],
    ["The Fault in Our Stars", "John Green", "2012", "9780525478812", "OL42M", "A love story between two teenagers with cancer."],
    ["Divergent", "Veronica Roth", "2011", "9780062024022", "OL43M", "A dystopian novel about a society divided into factions based on human virtues."],
    ["The Shining", "Stephen King", "1977", "9780307743657", "OL44M", "A horror novel about a family staying in an isolated hotel with a sinister presence."],
    ["The Great Alone", "Kristin Hannah", "2018", "9781250165619", "OL45M", "A story of survival and resilience in the Alaskan wilderness."],
    ["The Nightingale", "Kristin Hannah", "2015", "9781250080400", "OL46M", "A story of two sisters in Nazi-occupied France during WWII."],
    ["Big Little Lies", "Liane Moriarty", "2014", "9780399587207", "OL47M", "A tale of secrets, lies, and murder in a suburban community."],
    ["The Silent Patient", "Alex Michaelides", "2019", "9781250301697", "OL48M", "A psychological thriller about a woman who stops speaking after being accused of murdering her husband."],
    ["Where the Crawdads Sing", "Delia Owens", "2018", "9780735219090", "OL49M", "A coming-of-age story and mystery set in the marshes of North Carolina."],
    ["Educated", "Tara Westover", "2018", "9780399590504", "OL50M", "A memoir about a woman's quest for knowledge and escape from a strict and abusive upbringing."]
];

$reviews = [
    ["An amazing read that captivates from the first page.", 5],
    ["A bit slow to start, but ultimately rewarding.", 4],
    ["A powerful and thought-provoking novel.", 5],
    ["Couldn't put it down! Absolutely loved it.", 5],
    ["A timeless story that resonates even today.", 4],
    ["An adventure like no other. Highly recommend.", 5],
    ["A chilling vision of the future.", 5],
    ["A must-read for anyone interested in dystopian fiction.", 4],
    ["Epic and grand in every way. Tolkien's best.", 5],
    ["A classic tale of rebellion and power.", 5],
    ["Magical and enchanting. Perfect for all ages.", 5],
    ["A wonderful tale of fantasy and imagination.", 4],
    ["A gripping story with strong characters.", 5],
    ["A beautiful and haunting novel.", 5],
    ["Dark and brooding, yet incredibly moving.", 4],
    ["A daunting but rewarding read.", 4],
    ["A sweeping epic of love and war.", 5],
    ["A complex and deep exploration of the human psyche.", 5]
];
$reviews_count = count($reviews);

foreach ($books as $index => $book) {
    $title = $conn->real_escape_string($book[0]);
    $author = $conn->real_escape_string($book[1]);
    $published_year = $conn->real_escape_string($book[2]);
    $isbn = $conn->real_escape_string($book[3]);
    $goodreads_id = $conn->real_escape_string($book[4]);
    $description = $conn->real_escape_string($book[5]);

    $insert_book_sql = "INSERT INTO books (title, author, published_year, isbn, goodreads_id, description) 
                        VALUES ('$title', '$author', '$published_year', '$isbn', '$goodreads_id', '$description')";
    
    if ($conn->query($insert_book_sql) === TRUE) {
        $book_id = $conn->insert_id;
        // Add a random review for each book
        $review = $reviews[rand(0, $reviews_count - 1)];
        $review_text = $conn->real_escape_string($review[0]);
        $rating = $review[1];
        $insert_review_sql = "INSERT INTO reviews (book_id, user_id, rating, review) VALUES ('$book_id', 1, '$rating', '$review_text')";
        if ($conn->query($insert_review_sql) !== TRUE) {
            echo "Error: " . $insert_review_sql . "<br>" . $conn->error . "<br>";
        }
    } else {
        echo "Error: " . $insert_book_sql . "<br>" . $conn->error . "<br>";
    }
}

$conn->close();
?>
