<?php
// user/book_event.php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="auth-wrapper" style="min-height: calc(100vh - 200px);">
    <div class="auth-card" style="max-width: 600px;">
        <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
            <img src="<?php echo APP_URL . $event['image_url']; ?>" style="width: 150px; height: 150px; object-fit: cover; border-radius: 0.5rem;" alt="">
            <div>
                <span class="event-tag"><?php echo htmlspecialchars($event['location']); ?></span>
                <h2 style="text-align: left; margin: 0.5rem 0;"><?php echo htmlspecialchars($event['title']); ?></h2>
                <p style="color: var(--secondary); font-size: 0.9rem;">
                    <i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                </p>
                <p style="font-weight: 700; color: var(--primary); font-size: 1.2rem; margin-top: 0.5rem;">
                    ₹<?php echo number_format($event['price'], 2); ?> per ticket
                </p>
            </div>
        </div>

        <form action="<?php echo APP_URL; ?>actions/book_ticket_action.php" method="POST">
            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
            <div class="group">
                <label>Number of Tickets</label>
                <input type="number" name="tickets" value="1" min="1" max="<?php echo $event['available_seats']; ?>" id="ticketCount" required>
            </div>
            
            <div style="background: #f8fafc; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Ticket Price</span>
                    <span>₹<?php echo number_format($event['price'], 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; color: var(--primary); font-size: 1.1rem; border-top: 1px solid #e2e8f0; padding-top: 0.5rem;">
                    <span>Total Amount</span>
                    <span id="totalPrice">₹<?php echo number_format($event['price'], 2); ?></span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Confirm Booking & Pay</button>
        </form>
    </div>
</div>

<script>
    const ticketInput = document.getElementById('ticketCount');
    const totalPriceSpan = document.getElementById('totalPrice');
    const pricePerTicket = <?php echo $event['price']; ?>;

    ticketInput.addEventListener('input', () => {
        const count = parseInt(ticketInput.value) || 0;
        const total = (count * pricePerTicket).toFixed(2);
        totalPriceSpan.innerText = `₹${total}`;
    });
</script>

<?php require_once '../includes/footer.php'; ?>
