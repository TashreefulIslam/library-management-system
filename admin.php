<?php
session_start();

// Redirect to login if not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Library Management System</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <h1>📚 Library Admin Dashboard</h1>
        <nav>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="update_book.php">Update Book</a></li>
                <li><a href="delete_book.php">Delete Book</a></li>
                <li><a href="view_books.php">View All Books</a></li>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li class="logout"><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> 👋</h2>
        <p>Here you can manage books, users, and other administrative tasks.</p>

        <div class="admin-cards">
            <div class="card">
                <h3>Add Book</h3>
                <p>Add a new book to the library collection.</p>
                <a href="add_book.php" class="btn">Go</a>
            </div>
            <div class="card">
                <h3>Update Book</h3>
                <p>Modify book details.</p>
                <a href="update_book.php" class="btn">Go</a>
            </div>
            <div class="card">
                <h3>Delete Book</h3>
                <p>Remove a book from the system.</p>
                <a href="delete_book.php" class="btn">Go</a>
            </div>
            <div class="card">
                <h3>View All Books</h3>
                <p>See the complete list of books.</p>
                <a href="view_books.php" class="btn">Go</a>
            </div>
            <div class="card">
                <h3>Manage Users</h3>
                <p>View or delete registered users.</p>
                <a href="manage_users.php" class="btn">Go</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Library Management System</p>
    </footer>
</body>
</html>
