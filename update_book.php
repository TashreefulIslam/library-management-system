<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'config.php';

$errors = [];
$success = "";
$book = null;

// Fetch book to update if id is given
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM Books WHERE BookID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();

    if (!$book) {
        $errors[] = "Book not found.";
    }
}

// Process update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_id'])) {
    $id = (int)$_POST['book_id'];
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $publisher = trim($_POST['publisher']);
    $publicationYear = (int)$_POST['publication_year'];
    $totalCopies = (int)$_POST['total_copies'];
    $availableCopies = (int)$_POST['available_copies'];
    $shelfLocation = trim($_POST['shelf_location']);

    if (!$title) $errors[] = "Title is required.";
    if (!$isbn) $errors[] = "ISBN is required.";
    if ($totalCopies < 1) $errors[] = "Total copies must be at least 1.";
    if ($availableCopies < 0 || $availableCopies > $totalCopies) $errors[] = "Available copies must be between 0 and total copies.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE Books SET Title=?, ISBN=?, Publisher=?, PublicationYear=?, TotalCopies=?, AvailableCopies=?, ShelfLocation=? WHERE BookID=?");
        $stmt->bind_param("sssiiisi", $title, $isbn, $publisher, $publicationYear, $totalCopies, $availableCopies, $shelfLocation, $id);

        if ($stmt->execute()) {
            $success = "Book updated successfully.";
            // Reload book data
            $stmt->close();
            $stmt = $conn->prepare("SELECT * FROM Books WHERE BookID = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $book = $result->fetch_assoc();
            $stmt->close();
        } else {
            if ($conn->errno == 1062) {
                $errors[] = "ISBN must be unique; this ISBN already exists.";
            } else {
                $errors[] = "Database error: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Book - Admin Dashboard</title>
    <style>
        body {font-family: Arial, sans-serif; margin:0; background:#f4f4f4;}
        header {background:#2c3e50; color:#fff; padding:15px 0; text-align:center;}
        nav ul {list-style:none; display:flex; justify-content:center; background:#34495e; margin:0; padding:10px 0;}
        nav ul li {margin:0 15px;}
        nav ul li a {color:#fff; text-decoration:none; font-weight:bold; padding:6px 12px; border-radius:4px; transition:background-color 0.3s;}
        nav ul li a:hover {background:#007bff;}
        nav ul li.logout a {background:#dc3545;}
        nav ul li.logout a:hover {background:#a71d2a;}
        main {padding:20px; max-width:600px; margin:auto;}
        form {background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        label {display:block; margin:10px 0 5px;}
        input[type=text], input[type=number] {width:100%; padding:8px; box-sizing:border-box;}
        button {margin-top:15px; padding:10px 20px; background:#007bff; border:none; color:#fff; border-radius:4px; cursor:pointer;}
        button:hover {background:#0056b3;}
        .error {background:#f8d7da; color:#842029; padding:10px; border-radius:4px; margin-bottom:15px;}
        .success {background:#d1e7dd; color:#0f5132; padding:10px; border-radius:4px; margin-bottom:15px;}
        .info {margin-bottom: 15px; color:#333;}
        a.back-link {display:inline-block; margin-bottom: 20px; color:#007bff; text-decoration:none;}
        a.back-link:hover {text-decoration: underline;}
        footer{background-color: #2c3e50; color: white; text-align: center; padding: 10px; position: fixed; bottom: 0; width: 100%;}
    </style>
</head>
<body>
<header>
    <h1>Library Admin Dashboard</h1>
    <nav>
        <ul>
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="add_book.php">Add Book</a></li>
            <li><a href="update_book.php" style="background:#007bff;">Update Book</a></li>
            <li><a href="delete_book.php">Delete Book</a></li>
            <li><a href="view_books.php">View All Books</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li class="logout"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h2>Update Book</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (!$book): ?>
        <p class="info">Please select a book to update from <a href="view_books.php">View All Books</a>.</p>
    <?php else: ?>
        <a href="view_books.php" class="back-link">&larr; Back to Book List</a>
        <form method="POST" action="">
            <input type="hidden" name="book_id" value="<?php echo $book['BookID']; ?>">

            <label for="title">Title *</label>
            <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($book['Title']); ?>">

            <label for="isbn">ISBN *</label>
            <input type="text" id="isbn" name="isbn" required value="<?php echo htmlspecialchars($book['ISBN']); ?>">

            <label for="publisher">Publisher</label>
            <input type="text" id="publisher" name="publisher" value="<?php echo htmlspecialchars($book['Publisher']); ?>">

            <label for="publication_year">Publication Year</label>
            <input type="number" id="publication_year" name="publication_year" min="0" max="<?php echo date("Y"); ?>" value="<?php echo (int)$book['PublicationYear']; ?>">

            <label for="total_copies">Total Copies *</label>
            <input type="number" id="total_copies" name="total_copies" min="1" value="<?php echo (int)$book['TotalCopies']; ?>" required>

            <label for="available_copies">Available Copies *</label>
            <input type="number" id="available_copies" name="available_copies" min="0" value="<?php echo (int)$book['AvailableCopies']; ?>" required>

            <label for="shelf_location">Shelf Location</label>
            <input type="text" id="shelf_location" name="shelf_location" value="<?php echo htmlspecialchars($book['ShelfLocation']); ?>">

            <button type="submit">Update Book</button>
        </form>
    <?php endif; ?>
</main>
<footer style="background:#2c3e50; color:#fff; text-align:center; padding:10px; margin-top:40px;">
    &copy; <?php echo date("Y"); ?> Library Management System
</footer>
</body>
</html>
