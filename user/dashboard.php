<?php
// user/dashboard.php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];

// Get user stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_bookings = $stmt->fetchColumn();

// Fetch bookings with event details
$stmt = $pdo->prepare("
    SELECT b.*, e.title, e.event_date, e.location 
    FROM bookings b 
    JOIN events e ON b.event_id = e.id 
    WHERE b.user_id = ? 
    ORDER BY b.booking_date DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="dashboard-grid">
    <aside class="sidebar">
        <h3>User Menu</h3>
        <ul>
            <li><a href="<?php echo APP_URL; ?>user/dashboard.php" class="active"><i class="fas fa-home"></i> My Bookings</a></li>
            <li><a href="<?php echo APP_URL; ?>index.php"><i class="fas fa-search"></i> Browse Events</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
        
        <div class="stats-grid" style="margin-top: 1rem;">
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">My Total Tickets</div>
                <div style="font-size: 1.8rem; font-weight: 700; color: var(--primary);"><?php echo $total_bookings; ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">Platform Member Since</div>
                <div style="font-size: 1.1rem; font-weight: 600; margin-top: 0.5rem;"><?php echo date('M Y'); ?></div>
            </div>
        </div>

        <h3 style="margin: 2rem 0 1rem;">Recent Tickets</h3>
        <div style="background: var(--white); border-radius: 1rem; box-shadow: var(--shadow); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Event</th>
                        <th style="padding: 1rem; text-align: left;">Date</th>
                        <th style="padding: 1rem; text-align: left;">Tickets</th>
                        <th style="padding: 1rem; text-align: left;">Total</th>
                        <th style="padding: 1rem; text-align: left;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="5" style="padding: 2rem; text-align: center;">You haven't booked any tickets yet. <a href="<?php echo APP_URL; ?>index.php">Browse Events</a></td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($booking['title']); ?></td>
                                <td style="padding: 1rem;"><?php echo date('M d, Y', strtotime($booking['event_date'])); ?></td>
                                <td style="padding: 1rem;"><?php echo $booking['tickets']; ?></td>
                                <td style="padding: 1rem;">₹<?php echo number_format($booking['total_price'], 2); ?></td>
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
