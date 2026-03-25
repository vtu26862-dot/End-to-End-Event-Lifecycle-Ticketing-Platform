<?php
// admin/delete_event.php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_events.php?success=Event deleted successfully!");
}
?>
