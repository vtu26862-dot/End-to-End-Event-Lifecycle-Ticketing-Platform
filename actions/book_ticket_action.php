<?php
// actions/book_ticket_action.php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $event_id = $_POST['event_id'];
    $tickets = (int)$_POST['tickets'];

    try {
        $pdo->beginTransaction();

        // Check availability
        $stmt = $pdo->prepare("SELECT price, available_seats FROM events WHERE id = ? FOR UPDATE");
        $stmt->execute([$event_id]);
        $event = $stmt->fetch();

        if (!$event || $event['available_seats'] < $tickets) {
            $pdo->rollBack();
            header("Location: ../index.php?error=Not enough seats available");
            exit();
        }

        $total_price = $event['price'] * $tickets;

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, event_id, tickets, total_price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $event_id, $tickets, $total_price]);
        $booking_id = $pdo->lastInsertId();

        // Update seats
        $stmt = $pdo->prepare("UPDATE events SET available_seats = available_seats - ? WHERE id = ?");
        $stmt->execute([$tickets, $event_id]);

        // Insert fake payment
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, transaction_id) VALUES (?, ?)");
        $stmt->execute([$booking_id, 'TRX-' . strtoupper(uniqid())]);

        $pdo->commit();
        header("Location: ../user/dashboard.php?success=Ticket booked successfully!");
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: ../index.php?error=Booking failed");
    }
}
?>
