<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$finePerDay = 1;  // Define your fine rate here (1 unit per day)

// Get current script filename for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Query overdue loans that are still borrowed
$sql = "SELECT l.LoanID, b.Title, l.LoanDate, l.DueDate,
        DATEDIFF(CURDATE(), l.DueDate) AS OverdueDays
        FROM Loans l
        JOIN Books b ON l.BookID = b.BookID
        WHERE l.UserID = ? AND l.Status = 'Borrowed' AND CURDATE() > l.DueDate";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Fines - Library Management System</title>
    <link rel="stylesheet" href="books.css">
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
        }
        button:hover {
            background-color: #0056b3;
        }
        p.message {
            max-width: 900px;
            margin: 15px auto;
            font-weight: bold;
            color: green;
            text-align: center;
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
    <h1>My Fines</h1>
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
    <?php if (isset($_GET['payment']) && $_GET['payment'] == 'success'): ?>
        <p class="message">Payment completed successfully!</p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Loan Date</th>
                    <th>Due Date</th>
                    <th>Overdue Days</th>
                    <th>Fine Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($loan = $result->fetch_assoc()):
                    $fineAmount = $loan['OverdueDays'] * $finePerDay;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['Title']); ?></td>
                        <td><?php echo htmlspecialchars($loan['LoanDate']); ?></td>
                        <td><?php echo htmlspecialchars($loan['DueDate']); ?></td>
                        <td><?php echo intval($loan['OverdueDays']); ?></td>
                        <td><?php echo number_format($fineAmount, 2); ?></td>
                        <td>
                            <form method="POST" action="pay_fine.php" style="margin:0;">
                                <input type="hidden" name="loan_id" value="<?php echo $loan['LoanID']; ?>">
                                <input type="hidden" name="amount" value="<?php echo $fineAmount; ?>">
                                <button type="submit">Pay Fine</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center;">No overdue books or fines at the moment.</p>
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
