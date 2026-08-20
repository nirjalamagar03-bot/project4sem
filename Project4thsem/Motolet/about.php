<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | MotoLet Motorcycle Rental</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="
    background-color: #121212; 
    color: #fff; 
    font-family: 'Montserrat', sans-serif; 
    margin: 0;
">

    <?php 
    if (file_exists('includes/navbar.php')) {
        include 'includes/navbar.php'; 
    }
    ?>

    <!-- Banner Header -->
    <header style="
        background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('uploads/bikes/hero-banner.jpg') center/cover no-repeat; 
        padding: 70px 20px; 
        text-align: center;
    ">
        <h1 style="font-size: 36px; margin-bottom: 10px;">ABOUT MOTOLET</h1>
        <p style="color: #e74c3c; font-weight: 600; letter-spacing: 1px;">NEPAL'S PREMIER TWO-WHEELER RENTAL & TOUR PROVIDER</p>
    </header>

    <main class="container" style="
        max-width: 1100px; 
        margin: 50px auto; 
        padding: 0 20px;
    ">
        
        <!-- Story Section -->
        <div style="
            display: flex; 
            gap: 40px; 
            flex-wrap: wrap; 
            align-items: center; 
            margin-bottom: 60px;
        ">
            <div style="flex: 1; min-width: 300px;">
                <span style="color: #e74c3c; font-weight: bold; text-transform: uppercase;">Our Story</span>
                <h2 style="font-size: 28px; margin: 10px 0 20px 0;">RIDE THE HIMALAYAS WITH CONFIDENCE</h2>
                <p style="color: #ccc; line-height: 1.8; font-size: 15px;">
                    Founded in Kathmandu, MotoLet was established to provide adventure seekers, tourists, and locals with safe, top-tier motorcycle rentals. Whether you are navigating city streets or tackling rugged off-road tracks in Upper Mustang, we have the ideal machine for your journey.
                </p>
                <p style="color: #ccc; line-height: 1.8; font-size: 15px;">
                    Every motorcycle in our fleet undergoes rigorous maintenance checks before and after every trip by our team of expert mechanics.
                </p>
            </div>
            
            <div style="
                flex: 1; 
                min-width: 300px; 
                background: #1c1e22; 
                border-radius: 10px; 
                border: 1px solid #333; 
                padding: 30px;
            ">
                <h3 style="color: #e74c3c; margin-top: 0;">
                    <i class="fa-solid fa-shield-halved"></i> Why Choose Us?
                </h3>
                <ul style="
                    list-style: none; 
                    padding: 0; 
                    line-height: 2.2; 
                    color: #ddd;
                ">
                    <li><i class="fa-solid fa-check" style="color: #e74c3c; width: 25px;"></i> Fully Serviced & Verified Fleet</li>
                    <li><i class="fa-solid fa-check" style="color: #e74c3c; width: 25px;"></i> Transparent Pricing with No Hidden Fees</li>
                    <li><i class="fa-solid fa-check" style="color: #e74c3c; width: 25px;"></i> 24/7 Roadside Assistance & Support</li>
                    <li><i class="fa-solid fa-check" style="color: #e74c3c; width: 25px;"></i> Flexible Daily and Weekly Rental Rates</li>
                </ul>
            </div>
        </div>

        <!-- Key Metrics -->
        <div style="
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            text-align: center; 
            background: #1c1e22; 
            padding: 30px; 
            border-radius: 10px; 
            border: 1px solid #333;
        ">
            <div>
                <h2 style="color: #e74c3c; font-size: 36px; margin: 0;">500+</h2>
                <p style="color: #aaa; margin-top: 5px;">Happy Riders</p>
            </div>
            <div>
                <h2 style="color: #e74c3c; font-size: 36px; margin: 0;">50+</h2>
                <p style="color: #aaa; margin-top: 5px;">Bikes in Fleet</p>
            </div>
            <div>
                <h2 style="color: #e74c3c; font-size: 36px; margin: 0;">10+</h2>
                <p style="color: #aaa; margin-top: 5px;">Years Experience</p>
            </div>
            <div>
                <h2 style="color: #e74c3c; font-size: 36px; margin: 0;">100%</h2>
                <p style="color: #aaa; margin-top: 5px;">Safety Record</p>
            </div>
        </div>

    </main>

    <?php 
    if (file_exists('includes/footer.php')) {
        include 'includes/footer.php'; 
    }
    ?>

</body>
</html>