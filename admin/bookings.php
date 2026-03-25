<?php
// admin/bookings.php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

$stmt = $pdo->query("
    SELECT b.*, u.name as user_name, u.email as user_email, e.title as event_title 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN events e ON b.event_id = e.id 
    ORDER BY b.booking_date DESC
");
$bookings = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="dashboard-grid">
    <aside class="sidebar">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="<?php echo APP_URL; ?>admin/dashboard.php"><i class="fas fa-home"></i> Stats Overview</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/manage_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/bookings.php" class="active"><i class="fas fa-ticket-alt"></i> View Bookings</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1>Platform Bookings</h1>
        
        <div style="background: var(--white); border-radius: 1rem; box-shadow: var(--shadow); overflow: hidden; margin-top: 2rem;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Booking ID</th>
                        <th style="padding: 1rem; text-align: left;">Customer</th>
                        <th style="padding: 1rem; text-align: left;">Event</th>
                        <th style="padding: 1rem; text-align: left;">Tickets</th>
                        <th style="padding: 1rem; text-align: left;">Total</th>
                        <th style="padding: 1rem; text-align: left;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="6" style="padding: 2rem; text-align: center;">No bookings found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem;">#BK-<?php echo $booking['id']; ?></td>
                                <td style="padding: 1rem;">
                                    <div style="font-weight: 500; font-size: 0.9rem;"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                    <div style="font-size: 0.8rem; color: var(--secondary);"><?php echo htmlspecialchars($booking['user_email']); ?></div>
                                </td>
                                <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($booking['event_title']); ?></td>
                                <td style="padding: 1rem;"><?php echo $booking['tickets']; ?></td>
                                <td style="padding: 1rem; font-weight: 600;">₹<?php echo number_format($booking['total_price'], 2); ?></td>
                                <td style="padding: 1rem;"><span class="event-tag" style="background: rgba(34, 197, 94, 0.1); color: var(--success);"><?php echo strtoupper($booking['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
