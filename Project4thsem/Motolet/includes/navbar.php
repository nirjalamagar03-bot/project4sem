<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- TOP BAR CONTACT HEADER -->
<div class="top-bar">
    <div class="top-bar-content container">
        <div class="contact-info">
            <span><i class="fa-solid fa-location-dot"></i> Kathmandu, Nepal</span>
            <span><i class="fa-solid fa-phone"></i> +977 9800000000</span>
            <span><i class="fa-solid fa-envelope"></i> info@motolet.com</span>
        </div>
        <div class="timing">
            <span><i class="fa-regular fa-clock"></i> Mon - Sun | 7:00 AM - 8:00 PM</span>
        </div>
    </div>
</div>

<!-- MAIN NAVBAR -->
<nav class="navbar container">
    <div class="logo">
        <a href="index.php">
            <h2><span class="logo-white">MOTO</span><span class="logo-red">LET</span></h2>
            <span class="tagline">Motorcycle Rental & Tour Guide Service</span>
        </a>
    </div>

    <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#fleet">Vehicles</a></li>
        <li><a href="index.php#about">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

    <div class="nav-auth">
        <?php if(isset($_SESSION['cid']) && !empty($_SESSION['cid'])): ?>
            <!-- User is logged in -->
            <span class="user-welcome">
                <i class="fa-solid fa-user-check"></i> 
                <?php echo htmlspecialchars($_SESSION['cname'] ?? $_SESSION['customer_name'] ?? 'Rider'); ?>
            </span>
            <a href="my-bookings.php" class="btn-auth btn-booking">My Bookings</a>
            <a href="logout.php" class="btn-auth btn-logout">Logout</a>
        <?php else: ?>
            <!-- User is guest -->
            <a href="login.php" class="btn-auth btn-login">Login</a>
            <a href="register.php" class="btn-auth btn-register">Register</a>
        <?php endif; ?>
    </div>
</nav>