<?php
// index.php
require_once 'includes/header.php';
require_once 'config/db.php';

$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll();
?>

<div style="background: linear-gradient(135deg, var(--primary), var(--primary-hover)); color: white; padding: 4rem 2rem; border-radius: 2rem; margin: 2rem 0; text-align: center;">
    <h1 style="font-size: 3rem; margin-bottom: 1rem;">Experience the Best Events</h1>
    <p style="font-size: 1.2rem; opacity: 0.9;">Book your tickets in seconds. Secure, Fast, and Reliable.</p>
</div>

<h2 style="margin-bottom: 2rem;">Upcoming Events</h2>

<div class="event-grid">
    <?php if (empty($events)): ?>
        <p>No events found at the moment.</p>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <img src="<?php echo APP_URL . $event['image_url']; ?>" alt="<?php echo $event['title']; ?>" class="event-img">
                <div class="event-body">
                    <span class="event-tag"><?php echo htmlspecialchars($event['category']); ?></span>
                    <span class="event-tag" style="background: rgba(100, 116, 139, 0.1); color: var(--secondary);"><?php echo htmlspecialchars($event['location']); ?></span>
                    <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                    <div class="event-info">
                        <i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?> | 
                        <i class="far fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                    </div>
                    <div class="event-footer">
                        <div class="price">₹<?php echo number_format($event['price'], 2); ?></div>
                        <a href="<?php echo APP_URL; ?>user/book_event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
