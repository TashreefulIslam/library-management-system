<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link rel="stylesheet" href="index.css">
    <style>
        /* Basic horizontal nav style */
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
        nav ul li.admin-link a {
            background-color: #28a745;
            color: white;
        }
        nav ul li.admin-link a:hover {
            background-color: #1e7e34;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Our Library</h1>
        <nav>
            <ul>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li class="admin-link"><a href="admin_login.php">Admin</a></li>
                <?php endif; ?>

                <li><a href="index.php">Home</a></li>
                <li><a href="books.php">Books</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="my_loans.php">My Loans</a></li>
                    <li><a href="my_reservations.php">My Reservations</a></li>
                    <li><a href="my_fines.php">My Fines</a></li>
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
        <?php if (isset($_SESSION['user_id'])): ?>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Browse our collection or manage your account.</p>
        <?php else: ?>
            <p>Browse books, manage your account, and borrow or reserve titles online.</p>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Library Management System</p>
    </footer>
</body>
</html>
