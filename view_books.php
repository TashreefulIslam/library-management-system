<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
require 'config.php';

$result = $conn->query("SELECT * FROM Books ORDER BY Title ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View All Books - Admin Dashboard</title>
    <style>
        body {font-family: Arial, sans-serif; margin:0; background:#f4f4f4;}
        header {background:#2c3e50; color:#fff; padding:15px 0; text-align:center;}
        nav ul {list-style:none; display:flex; justify-content:center; background:#34495e; margin:0; padding:10px 0;}
        nav ul li {margin:0 15px;}
        nav ul li a {color:#fff; text-decoration:none; font-weight:bold; padding:6px 12px; border-radius:4px; transition:background-color 0.3s;}
        nav ul li a:hover {background:#007bff;}
        nav ul li.logout a {background:#dc3545;}
        nav ul li.logout a:hover {background:#a71d2a;}
        main {padding:20px; max-width:900px; margin:auto;}
        table {width:100%; border-collapse:collapse; background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        th, td {padding:12px; border-bottom:1px solid #ddd; text-align:left;}
        tr:hover {background:#f1f1f1;}
        a.action-btn {
            display: block;      /* makes each link take full line */
            padding: 6px 12px;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 8px;  /* space below each button */
            width: fit-content;  /* so button width fits text */
        }
        a.edit {background:#007bff;}
        a.edit:hover {background:#0056b3;}
        a.delete {background:#dc3545;  margin-bottom: 0; }
        a.delete:hover {background:#a71d2a;}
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
            <li><a href="delete_book.php">Delete Book</a></li>
            <li><a href="view_books.php" style="background:#007bff;">View All Books</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li class="logout"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h2>All Books</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th>Total Copies</th>
                    <th>Available Copies</th>
                    <th>Shelf Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($book = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['Title']); ?></td>
                        <td><?php echo htmlspecialchars($book['ISBN']); ?></td>
                        <td><?php echo htmlspecialchars($book['Publisher']); ?></td>
                        <td><?php echo (int)$book['PublicationYear']; ?></td>
                        <td><?php echo (int)$book['TotalCopies']; ?></td>
                        <td><?php echo (int)$book['AvailableCopies']; ?></td>
                        <td><?php echo htmlspecialchars($book['ShelfLocation']); ?></td>
                        <td>
                            <a href="update_book.php?id=<?php echo $book['BookID']; ?>" class="action-btn edit">Edit</a>
                            <a href="delete_book.php" class="action-btn delete" onclick="return confirm('Use the Delete Book page to delete.');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No books found.</p>
    <?php endif; ?>
</main>
<footer style="background:#2c3e50; color:#fff; text-align:center; padding:10px; margin-top:40px;">
    &copy; <?php echo date("Y"); ?> Library Management System
</footer>
</body>
</html>
