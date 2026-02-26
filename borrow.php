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

    // Check if book exists and has available copies
    $stmt = $conn->prepare("SELECT AvailableCopies FROM Books WHERE BookID = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $stmt->bind_result($availableCopies);
    if ($stmt->fetch() === null) {
        $stmt->close();
        die("Book not found.");
    }
    $stmt->close();

    if ($availableCopies < 1) {
        die("No copies available to borrow.");
    }

    // Check if user already borrowed this book and hasn't returned it
    $stmt = $conn->prepare("SELECT LoanID FROM Loans WHERE UserID = ? AND BookID = ? AND Status = 'Borrowed'");
    $stmt->bind_param("ii", $userId, $bookId);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        die("You already have this book borrowed.");
    }
    $stmt->close();

    // Insert loan record with due date 14 days from now
    $dueDate = date('Y-m-d', strtotime('+14 days'));
    $stmt = $conn->prepare("INSERT INTO Loans (UserID, BookID, LoanDate, DueDate, Status) VALUES (?, ?, NOW(), ?, 'Borrowed')");
    $stmt->bind_param("iis", $userId, $bookId, $dueDate);
    if ($stmt->execute()) {
        $stmt->close();

        // Decrease AvailableCopies by 1
        $stmt = $conn->prepare("UPDATE Books SET AvailableCopies = AvailableCopies - 1 WHERE BookID = ?");
        $stmt->bind_param("i", $bookId);
        $stmt->execute();
        $stmt->close();

        header("Location: my_loans.php?borrow=success");
        exit();
    } else {
        $stmt->close();
        die("Error processing your request.");
    }
} else {
    header("Location: books.php");
    exit();
}
