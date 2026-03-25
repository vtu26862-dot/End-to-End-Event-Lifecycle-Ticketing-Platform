<?php
// admin/manage_events.php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM events ORDER BY created_at DESC");
$events = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="dashboard-grid">
    <aside class="sidebar">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="<?php echo APP_URL; ?>admin/dashboard.php"><i class="fas fa-home"></i> Stats Overview</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/manage_events.php" class="active"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
            <li><a href="<?php echo APP_URL; ?>admin/bookings.php"><i class="fas fa-ticket-alt"></i> View Bookings</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Events</h1>
            <a href="<?php echo APP_URL; ?>admin/add_event.php" class="btn btn-primary"><i class="fas fa-plus"></i> Create New Event</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <div style="background: var(--white); border-radius: 1rem; box-shadow: var(--shadow); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th style="padding: 1rem;">Event Title</th>
                        <th style="padding: 1rem;">Category</th>
                        <th style="padding: 1rem;">Date</th>
                        <th style="padding: 1rem;">Price</th>
                        <th style="padding: 1rem;">Seats</th>
                        <th style="padding: 1rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                        <tr><td colspan="5" style="padding: 2rem; text-align: center;">No events found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($events as $event): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($event['title']); ?></td>
                                <td style="padding: 1rem;"><span class="event-tag"><?php echo htmlspecialchars($event['category']); ?></span></td>
                                <td style="padding: 1rem;"><?php echo $event['event_date']; ?></td>
                                <td style="padding: 1rem;">₹<?php echo number_format($event['price'], 2); ?></td>
                                <td style="padding: 1rem;"><?php echo $event['available_seats']; ?> / <?php echo $event['total_seats']; ?></td>
                                <td style="padding: 1rem;">
                                    <a href="<?php echo APP_URL; ?>admin/delete_event.php?id=<?php echo $event['id']; ?>" style="color: var(--danger); text-decoration: none;" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
