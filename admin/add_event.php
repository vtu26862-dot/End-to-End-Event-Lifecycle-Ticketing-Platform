<?php
// admin/add_event.php
require_once '../includes/auth.php';
requireAdmin();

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
        <h1>Create New Event</h1>
        
        <div style="background: var(--white); padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow); margin-top: 2rem;">
            <form action="<?php echo APP_URL; ?>admin/add_event_action.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="group">
                        <label>Event Title</label>
                        <input type="text" name="title" required placeholder="e.g. Rock Night">
                    </div>
                    <div class="group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Singing">Singing</option>
                            <option value="Dance">Dance</option>
                            <option value="Music">Music</option>
                            <option value="Art">Art</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div class="group">
                        <label>Location</label>
                        <input type="text" name="location" required placeholder="City Stadium">
                    </div>
                    <div class="group">
                        <label>Event Date</label>
                        <input type="date" name="event_date" required>
                    </div>
                    <div class="group">
                        <label>Event Time</label>
                        <input type="time" name="event_time" required>
                    </div>
                    <div class="group">
                        <label>Price (₹)</label>
                        <input type="number" step="1" name="price" required>
                    </div>
                    <div class="group">
                        <label>Total Seats</label>
                        <input type="number" name="total_seats" required>
                    </div>
                </div>
                <div class="group">
                    <label>Description</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Create Event</button>
                <a href="<?php echo APP_URL; ?>admin/manage_events.php" class="btn btn-outline">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
