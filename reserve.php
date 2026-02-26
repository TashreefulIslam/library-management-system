<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $bookId = intval($_POST['book_id']);

    // Check if already reserved
    $stmt = $conn->prepare("SELECT ReservationID FROM Reservations WHERE UserID = ? AND BookID = ? AND Status = 'Pending'");
    $stmt->bind_param("ii", $userId, $bookId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("You have already reserved this book.");
    }
    $stmt->close();

    // Insert reservation
    $stmt = $conn->prepare("INSERT INTO Reservations (UserID, BookID, ReservationDate, Status) VALUES (?, ?, NOW(), 'Pending')");
    $stmt->bind_param("ii", $userId, $bookId);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: books.php?reserve=success");
        exit();
    } else {
        $stmt->close();
        die("Failed to make a reservation.");
    }
} else {
    header("Location: books.php");
    exit();
}
