<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'config.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        $stmt = $conn->prepare("INSERT INTO Books (Title, ISBN, Publisher, PublicationYear, TotalCopies, AvailableCopies, ShelfLocation) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiiis", $title, $isbn, $publisher, $publicationYear, $totalCopies, $availableCopies, $shelfLocation);

        if ($stmt->execute()) {
            $success = "Book added successfully.";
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
    <title>Add Book - Admin Dashboard</title>
    <style>
        /* Header and nav styling */
        body {font-family: Arial, sans-serif; margin:0; background:#f4f4f4;}
        header {background:#2c3e50; color:#fff; padding:15px 0; text-align:center;}
        nav ul {list-style:none; display:flex; justify-content:center; background:#34495e; margin:0; padding:10px 0;}
        nav ul li {margin:0 15px;}
        nav ul li a {color:#fff; text-decoration:none; font-weight:bold; padding:6px 12px; border-radius:4px; transition:background-color 0.3s;}
        nav ul li a:hover {background:#007bff;}
        nav ul li.logout a {background:#dc3545;}
        nav ul li.logout a:hover {background:#a71d2a;}
        main {padding:20px; max-width:600px; margin: auto;}
        form {background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        label {display:block; margin:10px 0 5px;}
        input[type=text], input[type=number] {width:100%; padding:8px; box-sizing:border-box;}
        button {margin-top:15px; padding:10px 20px; background:#28a745; border:none; color:#fff; border-radius:4px; cursor:pointer;}
        button:hover {background:#1e7e34;}
        .error {background:#f8d7da; color:#842029; padding:10px; border-radius:4px; margin-bottom:15px;}
        .success {background:#d1e7dd; color:#0f5132; padding:10px; border-radius:4px; margin-bottom:15px;}
    </style>
</head>
<body>
<header>
    <h1>Library Admin Dashboard</h1>
    <nav>
        <ul>
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="add_book.php" style="background:#007bff;">Add Book</a></li>
            <li><a href="update_book.php">Update Book</a></li>
            <li><a href="delete_book.php">Delete Book</a></li>
            <li><a href="view_books.php">View All Books</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li class="logout"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h2>Add New Book</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required>

        <label for="isbn">ISBN *</label>
        <input type="text" id="isbn" name="isbn" required>

        <label for="publisher">Publisher</label>
        <input type="text" id="publisher" name="publisher">

        <label for="publication_year">Publication Year</label>
        <input type="number" id="publication_year" name="publication_year" min="0" max="<?php echo date("Y"); ?>" value="<?php echo date("Y"); ?>">

        <label for="total_copies">Total Copies *</label>
        <input type="number" id="total_copies" name="total_copies" min="1" value="1" required>

        <label for="available_copies">Available Copies *</label>
        <input type="number" id="available_copies" name="available_copies" min="0" value="1" required>

        <label for="shelf_location">Shelf Location</label>
        <input type="text" id="shelf_location" name="shelf_location">

        <button type="submit">Add Book</button>
    </form>
</main>
<footer style="background:#2c3e50; color:#fff; text-align:center; padding:10px; margin-top:40px;">
    &copy; <?php echo date("Y"); ?> Library Management System
</footer>
</body>
</html>
