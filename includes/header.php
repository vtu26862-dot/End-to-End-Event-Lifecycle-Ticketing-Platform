<?php
// includes/header.php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSpark | Ticketing Platform</title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav>
        <div class="container nav-content">
            <a href="<?php echo APP_URL; ?>index.php" class="logo">
                <i class="fas fa-ticket-alt"></i> EventSpark
            </a>
            <ul class="nav-links">
                <li><a href="<?php echo APP_URL; ?>index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?php echo APP_URL; ?>admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo APP_URL; ?>user/dashboard.php">My Bookings</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo APP_URL; ?>logout.php" class="btn btn-outline">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo APP_URL; ?>login.php">Login</a></li>
                    <li><a href="<?php echo APP_URL; ?>register.php" class="btn btn-primary">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="container">
