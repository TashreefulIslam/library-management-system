<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loanId = intval($_POST['loan_id']);
    $userId = $_SESSION['user_id'];

    // Verify loan belongs to user and is borrowed
    $stmt = $conn->prepare("SELECT BookID, Status FROM Loans WHERE LoanID = ? AND UserID = ?");
    $stmt->bind_param("ii", $loanId, $userId);
    $stmt->execute();
    $stmt->bind_result($bookId, $status);
    if (!$stmt->fetch() || $status !== 'Borrowed') {
        $stmt->close();
        die("Invalid loan record.");
    }
    $stmt->close();

    // Update loan record to mark returned
    $stmt = $conn->prepare("UPDATE Loans SET ReturnDate = NOW(), Status = 'Returned' WHERE LoanID = ?");
    $stmt->bind_param("i", $loanId);
    $stmt->execute();
    $stmt->close();

    // Increase AvailableCopies by 1
    $stmt = $conn->prepare("UPDATE Books SET AvailableCopies = AvailableCopies + 1 WHERE BookID = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $stmt->close();

    header("Location: my_loans.php?return=success");
    exit();
} else {
    header("Location: my_loans.php");
    exit();
}
