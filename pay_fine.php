<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $loanId = intval($_POST['loan_id']);
    $amount = floatval($_POST['amount']);

    if ($amount <= 0) {
        die("Invalid amount.");
    }

    // Verify loan belongs to user and is overdue
    $stmt = $conn->prepare("SELECT DueDate, Status FROM Loans WHERE LoanID = ? AND UserID = ?");
    $stmt->bind_param("ii", $loanId, $userId);
    $stmt->execute();
    $stmt->bind_result($dueDate, $status);
    if (!$stmt->fetch() || $status !== 'Borrowed' || strtotime(date("Y-m-d")) <= strtotime($dueDate)) {
        $stmt->close();
        die("Invalid loan or not overdue.");
    }
    $stmt->close();

    // Insert payment record
    $stmt = $conn->prepare("INSERT INTO Payments (UserID, LoanID, Amount, PaymentDate) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iid", $userId, $loanId, $amount);
    $stmt->execute();
    $stmt->close();

    // Optional: you may want to mark loan status or record payment in loan later

    header("Location: my_fines.php?payment=success");
    exit();
} else {
    header("Location: my_fines.php");
    exit();
}
