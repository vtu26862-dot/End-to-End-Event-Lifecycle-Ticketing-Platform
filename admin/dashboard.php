<?php
// admin/dashboard.php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

// Fetch stats
$users_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$events_count = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM bookings")->fetchColumn() ?: 0;

require_once '../includes/header.php';
?>

<div class="dashboard-grid">
    <aside class="sidebar">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="<?php echo APP_URL; ?>admin/dashboard.php" class="active"><i class="fas fa-home"></i> Stats Overview</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/manage_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/bookings.php"><i class="fas fa-ticket-alt"></i> View Bookings</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <h1 style="margin-bottom: 2rem;">Admin Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">Total Users</div>
                <div style="font-size: 1.8rem; font-weight: 700; color: var(--primary);"><?php echo $users_count; ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">Active Events</div>
                <div style="font-size: 1.8rem; font-weight: 700; color: var(--primary);"><?php echo $events_count; ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">Total Bookings</div>
                <div style="font-size: 1.8rem; font-weight: 700; color: var(--primary);"><?php echo $bookings_count; ?></div>
            </div>
            <div class="stat-card">
                <div style="font-size: 0.8rem; color: var(--secondary);">Total Revenue</div>
                <div style="font-size: 1.8rem; font-weight: 700; color: var(--success);">₹<?php echo number_format($revenue, 2); ?></div>
            </div>
        </div>

        <div style="background: var(--white); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow);">
            <h3>Recent Activity</h3>
            <p style="margin-top: 1rem;">Welcome to the administration panel. Use the sidebar to manage the platform assets.</p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
