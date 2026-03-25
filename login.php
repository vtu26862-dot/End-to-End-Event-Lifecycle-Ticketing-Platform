<?php
// login.php
require_once 'includes/header.php';
if (isLoggedIn()) { header("Location: index.php"); exit(); }
?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php elseif (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <form action="actions/login_action.php" method="POST">
            <div class="group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login Now</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
            New to EventSpark? <a href="<?php echo APP_URL; ?>register.php" style="color: var(--primary); font-weight: 600;">Sign up today</a>
        </p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
