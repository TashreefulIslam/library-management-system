<?php
session_start();
require 'config.php';

$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $dob = $_POST['dob'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate inputs
    if (empty($fullname)) $errors[] = "Full Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid Email is required.";
    if (empty($password)) $errors[] = "Password is required.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT UserID FROM Users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Email is already registered.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user with hashed password
            $stmt = $conn->prepare("INSERT INTO Users (FullName, Email, Phone, Address, DateOfBirth, RegistrationDate, PasswordHash) VALUES (?, ?, ?, ?, ?, NOW(), ?)");
            $stmt->bind_param("ssssss", $fullname, $email, $phone, $address, $dob, $password_hash);

            if ($stmt->execute()) {
                $success_message = "Registration successful! You can now log in.";
                // Do NOT redirect here; stay on this page and show message
            } else {
                $errors[] = "Database error: Could not register.";
            }
        }
        $stmt->close();
    }
}

// Current page for nav highlight
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Library Management System</title>
    <style>
        /* Your existing styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 10px 0 0;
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
            cursor: default;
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
        .container {
            max-width: 400px;
            margin: 30px auto;
            padding: 25px 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin: 0 0 20px 0;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="password"],
        textarea {
            width: 100%;
            padding: 8px 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            height: 80px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            background-color: #f8d7da;
            color: #842029;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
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
    <h1>User Registration</h1>
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="books.php" class="<?php echo ($currentPage == 'books.php') ? 'active' : ''; ?>">Books</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="user-greeting">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>
                <li class="logout-link"><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?php echo ($currentPage == 'login.php') ? 'active' : ''; ?>">Login</a></li>
                <li><a href="register.php" class="<?php echo ($currentPage == 'register.php') ? 'active' : ''; ?>">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<div class="container">

    <?php
    if (!empty($errors)) {
        echo '<div class="error">';
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo '</div>';
    }
    if (!empty($success_message)) {
        echo '<div class="success">' . htmlspecialchars($success_message) . '</div>';
    }
    ?>

    <form method="POST" action="register.php">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">

        <label for="address">Address:</label>
        <textarea id="address" name="address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Library Management System</p>
</footer>

</body>
</html>
