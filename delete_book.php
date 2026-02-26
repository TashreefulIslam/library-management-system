<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'config.php';

$errors = [];
$success = "";

// If form submitted to delete book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = (int)$_POST['book_id'];

    // Optional: check if book exists before deleting
    $stmtCheck = $conn->prepare("SELECT Title FROM Books WHERE BookID = ?");
    $stmtCheck->bind_param("i", $book_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows === 0) {
        $errors[] = "Book not found.";
    } else {
        $book = $resultCheck->fetch_assoc();
        // Delete book
        $stmtDel = $conn->prepare("DELETE FROM Books WHERE BookID = ?");
        $stmtDel->bind_param("i", $book_id);

        if ($stmtDel->execute()) {
            $success = "Book '{$book['Title']}' deleted successfully.";
        } else {
            $errors[] = "Error deleting book: " . $conn->error;
        }
        $stmtDel->close();
    }
    $stmtCheck->close();
}

// Fetch all books for dropdown
$result = $conn->query("SELECT BookID, Title FROM Books ORDER BY Title ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Book - Admin Dashboard</title>
    <style>
        body {font-family: Arial, sans-serif; margin:0; background:#f4f4f4;}
        header {background:#2c3e50; color:#fff; padding:15px 0; text-align:center;}
        nav ul {list-style:none; display:flex; justify-content:center; background:#34495e; margin:0; padding:10px 0;}
        nav ul li {margin:0 15px;}
        nav ul li a {color:#fff; text-decoration:none; font-weight:bold; padding:6px 12px; border-radius:4px; transition:background-color 0.3s;}
        nav ul li a:hover {background:#007bff;}
        nav ul li.logout a {background:#dc3545;}
        nav ul li.logout a:hover {background:#a71d2a;}
        main {padding:20px; max-width:600px; margin:auto; background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        h2 {text-align:center; margin-bottom:20px;}
        form {display:flex; flex-direction: column; gap: 15px;}
        select, button {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
            transition: border-color 0.3s;
        }
        select:focus, button:hover {
            border-color: #007bff;
        }
        button {
            background-color: #dc3545;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        .messages {
            margin-bottom: 15px;
        }
        .error {
            background: #f8d7da;
            color: #842029;
            padding: 10px;
            border-radius: 5px;
        }
        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 10px;
            border-radius: 5px;
        }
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
            <li><a href="update_book.php">Update Book</a></li>
            <li><a href="delete_book.php" style="background:#dc3545;">Delete Book</a></li>
            <li><a href="view_books.php">View All Books</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li class="logout"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h2>Delete Book</h2>

    <div class="messages">
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.');">
        <label for="book_id">Select Book to Delete:</label>
        <select name="book_id" id="book_id" required>
            <option value="" disabled selected>-- Choose a Book --</option>
            <?php while ($book = $result->fetch_assoc()): ?>
                <option value="<?php echo $book['BookID']; ?>"><?php echo htmlspecialchars($book['Title']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Delete Book</button>
    </form>
    <?php else: ?>
        <p>No books available to delete.</p>
    <?php endif; ?>
</main>
<footer style="background:#2c3e50; color:#fff; text-align:center; padding:10px; margin-top:40px;">
    &copy; <?php echo date("Y"); ?> Library Management System
</footer>
</body>
</html>
