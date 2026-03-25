<?php
// admin/add_event_action.php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = trim($_POST['location']);
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];

    try {
        $stmt = $pdo->prepare("INSERT INTO events (title, category, description, event_date, event_time, location, price, total_seats, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $event_date, $event_time, $location, $price, $total_seats, $total_seats]);
        header("Location: manage_events.php?success=Event added successfully!");
    } catch (PDOException $e) {
        header("Location: add_event.php?error=Something went wrong");
    }
}
?>
