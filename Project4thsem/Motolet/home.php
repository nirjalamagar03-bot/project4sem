<?php
if (file_exists(__DIR__ . '/includes/db.php')) {
    include_once __DIR__ . '/includes/db.php';
}

$hero_banner_image = 'image/twowheelerphotos/frontphoto.jpg'; 
?>

<!-- HERO SECTION -->
<header style="
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo htmlspecialchars($hero_banner_image); ?>') center/cover no-repeat; 
    padding: 120px 20px 100px 20px; 
    text-align: center;
    min-height: 400px;
">
    <div style="
        max-width: 800px; 
        margin: 0 auto;
    ">
        <h1 style="
            font-size: 40px; 
            margin-bottom: 15px; 
            color: #ffffff; 
            font-weight: 900; 
            letter-spacing: 1px;
        ">ADVENTURE ON THE ROADS OF NEPAL</h1>
        
        <p style="
            font-size: 16px; 
            color: #cccccc; 
            margin-bottom: 30px; 
            font-weight: 600;
            text-transform: uppercase;
        ">RIDE HIGH-PERFORMANCE MOTORCYCLES THROUGH THE HIMALAYAS</p>
        
        <div style="
            display: flex; 
            justify-content: center; 
            gap: 15px; 
            margin-bottom: 30px;
        ">
            <a href="#about" style="
                padding: 12px 25px; 
                border: 2px solid #fff; 
                color: #fff; 
                text-decoration: none; 
                font-weight: bold; 
                border-radius: 4px;
            ">ABOUT US</a>
            <a href="#fleet" style="
                padding: 12px 25px; 
                background: #e74c3c; 
                color: #fff; 
                text-decoration: none; 
                font-weight: bold; 
                border-radius: 4px;
            ">EXPLORE FLEET</a>
        </div>
    </div>
</header>

<!-- ABOUT SECTION -->
<section id="about" style="
    padding: 60px 20px; 
    max-width: 1200px; 
    margin: 0 auto;
">
    <span style="
        color: #e74c3c; 
        font-weight: bold; 
        text-transform: uppercase; 
        letter-spacing: 1px;
        font-size: 14px;
    ">WELCOME TO MOTOLET</span>
    
    <h2 style="
        font-size: 32px; 
        margin-top: 10px; 
        color: #fff; 
        font-weight: 800;
    ">GET READY FOR EXTREME MOTORCYCLE TOURS IN NEPAL</h2>
    
    <div style="
        width: 60px; 
        height: 3px; 
        background: #e74c3c; 
        margin: 15px 0 20px 0;
    "></div>
    
    <p style="
        color: #bbbbbb; 
        line-height: 1.6; 
        font-size: 15px; 
        max-width: 900px;
    ">
        Teamed up with expert mechanics and tour guides with decades of experience on Nepal's mountain routes.
        Whether you are cruising to Pokhara or navigating the rugged trails of Upper Mustang, 
        we provide well-maintained adventure motorcycles to guarantee safety and performance.
    </p>
</section>

<!-- DYNAMIC FLEET SECTION -->
<div id="fleet">
    <?php 
    if (file_exists(__DIR__ . '/includes/fleet.php')) {
        include_once __DIR__ . '/includes/fleet.php';
    } else {
        echo '<div style="text-align: center; padding: 40px; color: #888;">Fleet section loading placeholder...</div>';
    }
    ?>
</div>