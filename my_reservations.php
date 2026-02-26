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

// Fetch user reservations with book titles
$sql = "SELECT r.ReservationID, b.Title, r.ReservationDate, r.Status
        FROM Reservations r
        JOIN Books b ON r.BookID = b.BookID
        WHERE r.UserID = ?
        ORDER BY r.ReservationDate DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Reservations - Library Management System</title>
    <link rel="stylesheet" href="books.css">
    <style>
        /* Navigation bar styling consistent with index.php */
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

        /* Button styles */
        button {
            padding: 6px 12px;
            background-color: #dc3545;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #c82333;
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
    <h1>My Book Reservations</h1>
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
    <?php if (isset($_GET['cancel']) && $_GET['cancel'] == 'success'): ?>
        <p class="message">Reservation cancelled successfully!</p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Reservation Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($reservation = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['Title']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['ReservationDate']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['Status']); ?></td>
                        <td>
                            <?php if ($reservation['Status'] === 'Pending'): ?>
                                <form method="POST" action="cancel_reservation.php" style="margin:0;">
                                    <input type="hidden" name="reservation_id" value="<?php echo $reservation['ReservationID']; ?>">
                                    <button type="submit">Cancel</button>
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
        <p style="text-align: center;">You have no reservations.</p>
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
