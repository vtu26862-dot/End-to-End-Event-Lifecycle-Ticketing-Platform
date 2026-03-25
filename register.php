<?php
// register.php
require_once 'includes/header.php';
if (isLoggedIn()) { header("Location: index.php"); exit(); }
?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Join EventSpark</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <form action="actions/register_action.php" method="POST">
            <div class="group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="example@email.com" required>
            </div>
            <div class="group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
            Already have an account? <a href="<?php echo APP_URL; ?>login.php" style="color: var(--primary); font-weight: 600;">Sign in here</a>
        </p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
