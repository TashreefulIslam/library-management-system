<?php
session_start();
require 'config.php';

// Get book ID from URL query parameter and validate
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: books.php");  // Redirect if no valid ID
    exit();
}

$bookID = intval($_GET['id']);

// Prepare SQL to fetch book details along with authors and categories
$sql = "SELECT b.Title, b.ISBN, b.Publisher, b.PublicationYear, b.TotalCopies, b.AvailableCopies,
        GROUP_CONCAT(DISTINCT a.Name SEPARATOR ', ') AS Authors,
        GROUP_CONCAT(DISTINCT c.CategoryName SEPARATOR ', ') AS Categories
        FROM Books b
        LEFT JOIN BookAuthors ba ON b.BookID = ba.BookID
        LEFT JOIN Authors a ON ba.AuthorID = a.AuthorID
        LEFT JOIN BookCategory bc ON b.BookID = bc.BookID
        LEFT JOIN Categories c ON bc.CategoryID = c.CategoryID
        WHERE b.BookID = ?
        GROUP BY b.BookID
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $bookID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Book not found.";
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

// Get current script filename for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title><?php echo htmlspecialchars($book['Title']); ?> - Details</title>
    <link rel="stylesheet" href="books.css" />
    <style>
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

        button {
            padding: 6px 12px;
            background-color: #007bff;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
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
    <h1>Book Details</h1>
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
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <h2><?php echo htmlspecialchars($book['Title']); ?></h2>
    <p><strong>Authors:</strong> <?php echo htmlspecialchars($book['Authors'] ?? 'Unknown'); ?></p>
    <p><strong>Publisher:</strong> <?php echo htmlspecialchars($book['Publisher']); ?></p>
    <p><strong>Publication Year:</strong> <?php echo htmlspecialchars($book['PublicationYear']); ?></p>
    <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['ISBN']); ?></p>
    <p><strong>Categories:</strong> <?php echo htmlspecialchars($book['Categories'] ?? 'None'); ?></p>
    <p><strong>Total Copies:</strong> <?php echo intval($book['TotalCopies']); ?></p>
    <p><strong>Available Copies:</strong> <?php echo intval($book['AvailableCopies']); ?></p>

    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($book['AvailableCopies'] > 0): ?>
            <form method="POST" action="borrow.php">
                <input type="hidden" name="book_id" value="<?php echo $bookID; ?>">
                <button type="submit">Borrow This Book</button>
            </form>
        <?php else: ?>
            <p><em>No copies available to borrow right now.</em></p>
        <?php endif; ?>
    <?php else: ?>
        <p><a href="login.php">Login</a> to borrow this book.</p>
    <?php endif; ?>

    <?php
    // Check if user reserved this book already
    $reserved = false;
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT ReservationID FROM Reservations WHERE UserID = ? AND BookID = ? AND Status = 'Pending'");
        $stmt->bind_param("ii", $userId, $bookID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $reserved = true;
        }
        $stmt->close();
    }
    ?>

    <?php if (isset($_SESSION['user_id']) && $book['AvailableCopies'] == 0): ?>
        <?php if (!$reserved): ?>
            <form method="POST" action="reserve.php">
                <input type="hidden" name="book_id" value="<?php echo $bookID; ?>">
                <button type="submit">Reserve This Book</button>
            </form>
        <?php else: ?>
            <p><em>You have already reserved this book. Please wait for fulfillment.</em></p>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Library Management System</p>
</footer>
</body>
</html>
