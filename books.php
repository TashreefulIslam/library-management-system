<?php
session_start();
require 'config.php';

// Get current script filename for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Handle search query
$search = trim($_GET['search'] ?? '');

// SQL to fetch books and their authors
$sql = "SELECT b.BookID, b.Title, b.ISBN, b.Publisher, b.PublicationYear, b.AvailableCopies, GROUP_CONCAT(a.Name SEPARATOR ', ') AS Authors
        FROM Books b
        LEFT JOIN BookAuthors ba ON b.BookID = ba.BookID
        LEFT JOIN Authors a ON ba.AuthorID = a.AuthorID ";

$params = [];
if ($search !== '') {
    $sql .= "WHERE b.Title LIKE ? OR a.Name LIKE ? ";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
}

$sql .= "GROUP BY b.BookID ORDER BY b.Title ASC";

$stmt = $conn->prepare($sql);
if ($search !== '') {
    // Bind parameters dynamically (2 strings)
    $stmt->bind_param("ss", $params[0], $params[1]);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Books - Library Management System</title>
    <link rel="stylesheet" href="books.css">
    <style>
        /* Updated nav styles for horizontal menu consistent with index.php */
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 15px;
            align-items: center;
            background-color: #f4f4f4;
            border-radius: 5px;
            padding: 10px 15px;
        }
        nav ul li {
            margin: 0;
        }
        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        nav ul li a:hover {
            background-color: #007bff;
            color: white;
        }
        nav ul li a.active {
            background-color: #007bff;
            color: white;
            pointer-events: none;
        }
        nav ul li.user-greeting {
            margin-left: auto;
            font-weight: 600;
            color: #555;
        }
        nav ul li.logout-link a {
            background-color: #dc3545;
            color: white;
        }
        nav ul li.logout-link a:hover {
            background-color: #a71d2a;
        }

        footer {
    background-color: #2c3e50;
    color: white;
    text-align: center;
    padding: 10px;
    position: fixed;
    bottom: 0;
    width: 100%;
}
    </style>
</head>
<body>
<header>
    <h1>Books Catalog</h1>
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="books.php" class="<?php echo ($currentPage == 'books.php') ? 'active' : ''; ?>">Books</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="my_loans.php" class="<?php echo ($currentPage == 'my_loans.php') ? 'active' : ''; ?>">My Loans</a></li>
                <li><a href="my_reservations.php" class="<?php echo ($currentPage == 'my_reservations.php') ? 'active' : ''; ?>">My Reservations</a></li>
                <li><a href="my_fines.php" class="<?php echo ($currentPage == 'my_fines.php') ? 'active' : ''; ?>">My Fines</a></li>
                <li class="user-greeting">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
                <li class="logout-link"><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?php echo ($currentPage == 'login.php') ? 'active' : ''; ?>">Login</a></li>
                <li><a href="register.php" class="<?php echo ($currentPage == 'register.php') ? 'active' : ''; ?>">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <?php if (isset($_GET['reserve']) && $_GET['reserve'] == 'success'): ?>
    <p style="color: green; text-align: center;">Reservation placed successfully!</p>
    <?php endif; ?>

    <form method="GET" action="books.php" class="search-form">
        <input type="text" name="search" placeholder="Search by title or author" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Authors</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th>Available Copies</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="book_details.php?id=<?php echo $row['BookID']; ?>">
                                <?php echo htmlspecialchars($row['Title']); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($row['Authors'] ?: 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($row['Publisher']); ?></td>
                        <td><?php echo htmlspecialchars($row['PublicationYear']); ?></td>
                        <td><?php echo intval($row['AvailableCopies']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No books found.</p>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Library Management System</p>
</footer>
</body>
</html>

<?php
$stmt->close();
?>
