<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservationId = intval($_POST['reservation_id']);
    $userId = $_SESSION['user_id'];

    // Verify reservation belongs to user and is pending
    $stmt = $conn->prepare("SELECT Status FROM Reservations WHERE ReservationID = ? AND UserID = ?");
    $stmt->bind_param("ii", $reservationId, $userId);
    $stmt->execute();
    $stmt->bind_result($status);
    if (!$stmt->fetch() || $status !== 'Pending') {
        $stmt->close();
        die("Invalid reservation.");
    }
    $stmt->close();

    // Update status to 'Cancelled'
    $stmt = $conn->prepare("UPDATE Reservations SET Status = 'Cancelled' WHERE ReservationID = ?");
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $stmt->close();

    header("Location: my_reservations.php?cancel=success");
    exit();
} else {
    header("Location: my_reservations.php");
    exit();
}
