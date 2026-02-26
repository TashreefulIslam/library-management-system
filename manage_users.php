<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'config.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];

    // Delete user
    $stmt = $conn->prepare("DELETE FROM Users WHERE UserID = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $success = "User deleted successfully.";
    } else {
        $errors[] = "Error deleting user: " . $conn->error;
    }
    $stmt->close();
}

$result = $conn->query("SELECT UserID, FullName, Email, Phone, RegistrationDate FROM Users ORDER BY FullName ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin Dashboard</title>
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
        form {margin:0;}
        button.delete-btn {background:#dc3545; color:#fff; border:none; padding:6px 12px; border-radius:4px; cursor:pointer; transition:background-color 0.3s;}
        button.delete-btn:hover {background:#a71d2a;}
        .error {background:#f8d7da; color:#842029; padding:10px; border-radius:4px; margin-bottom:15px;}
        .success {background:#d1e7dd; color:#0f5132; padding:10px; border-radius:4px; margin-bottom:15px;}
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
            <li><a href="view_books.php">View All Books</a></li>
            <li><a href="manage_users.php" style="background:#007bff;">Manage Users</a></li>
            <li class="logout"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h2>Manage Users</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registration Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['FullName']); ?></td>
                        <td><?php echo htmlspecialchars($user['Email']); ?></td>
                        <td><?php echo htmlspecialchars($user['Phone']); ?></td>
                        <td><?php echo htmlspecialchars($user['RegistrationDate']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['UserID']; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</main>
<footer style="background:#2c3e50; color:#fff; text-align:center; padding:10px; margin-top:40px;">
    &copy; <?php echo date("Y"); ?> Library Management System
</footer>
</body>
</html>
