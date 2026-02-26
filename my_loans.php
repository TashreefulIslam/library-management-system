<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Get current script filename for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

$sql = "SELECT l.LoanID, b.Title, l.LoanDate, l.DueDate, l.ReturnDate, l.Status
        FROM Loans l
        JOIN Books b ON l.BookID = b.BookID
        WHERE l.UserID = ?
        ORDER BY l.LoanDate DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Loans - Library Management System</title>
    <link rel="stylesheet" href="books.css">
    <style>
        /* Navigation bar styling consistent with index.php and books.php */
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

        /* Button styles for return button */
        button {
            padding: 6px 12px;
            background-color: #28a745;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #218838;
        }

        p.message {
            max-width: 900px;
            margin: 15px auto;
            font-weight: bold;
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
    <h1>My Borrowed Books</h1>
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="books.php" class="<?php echo ($currentPage == 'books.php') ? 'active' : ''; ?>">Books</a></li>
            <li><a href="my_loans.php" class="<?php echo ($currentPage == 'my_loans.php') ? 'active' : ''; ?>">My Loans</a></li>
            <li><a href="my_reservations.php" class="<?php echo ($currentPage == 'my_reservations.php') ? 'active' : ''; ?>">My Reservations</a></li>
            <li><a href="my_fines.php" class="<?php echo ($currentPage == 'my_fines.php') ? 'active' : ''; ?>">My Fines</a></li>
            <li class="user-greeting">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
            <li class="logout-link"><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <?php if (isset($_GET['borrow']) && $_GET['borrow'] == 'success'): ?>
        <p class="message" style="color: green;">Book borrowed successfully!</p>
    <?php endif; ?>

    <?php if (isset($_GET['return']) && $_GET['return'] == 'success'): ?>
        <p class="message" style="color: green;">Book returned successfully!</p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Loan Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Action</th> <!-- New column header -->
                </tr>
            </thead>
            <tbody>
                <?php while ($loan = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['Title']); ?></td>
                        <td><?php echo htmlspecialchars($loan['LoanDate']); ?></td>
                        <td><?php echo htmlspecialchars($loan['DueDate']); ?></td>
                        <td><?php echo $loan['ReturnDate'] ? htmlspecialchars($loan['ReturnDate']) : '-'; ?></td>
                        <td><?php echo htmlspecialchars($loan['Status']); ?></td>
                        <td>
                            <?php if ($loan['Status'] === 'Borrowed'): ?>
                                <form method="POST" action="return_book.php" style="margin:0;">
                                    <input type="hidden" name="loan_id" value="<?php echo $loan['LoanID']; ?>">
                                    <button type="submit">Return</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center;">You have no borrowed books.</p>
    <?php endif; ?>
</main>

<footer>
    <p style="text-align: center;">&copy; <?php echo date("Y"); ?> Library Management System</p>
</footer>
</body>
</html>

<?php
$stmt->close();
?>
