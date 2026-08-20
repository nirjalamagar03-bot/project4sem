<?php 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
include 'includes/db.php';

$view = isset($_GET['view']) ? $_GET['view'] : 'home';
$wid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_logged_in = isset($_SESSION['cid']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoLet | Motorcycle Rental & Tour Service</title>
    
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="
    background-color: #121212; 
    color: #fff; 
    font-family: 'Montserrat', sans-serif; 
    margin: 0;
">

    <!-- NAVBAR HEADER -->
    <?php include 'includes/navbar.php'; ?>

    <?php if ($view === 'details' && $wid > 0): ?>
        <?php
        $stmt = $conn->prepare("SELECT * FROM wheeler WHERE wid = ?");
        $stmt->bind_param("i", $wid);
        $stmt->execute();
        $detail_res = $stmt->get_result();

        if ($detail_res->num_rows > 0):
            $bike = $detail_res->fetch_assoc();
        ?>
            <main style="max-width: 1100px; margin: 50px auto; padding: 0 20px;">
                <a href="index.php#fleet" style="color: #e74c3c; text-decoration: none; font-weight: bold; display: inline-block; margin-bottom: 20px;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Fleet
                </a>
                <div style="display: flex; gap: 40px; flex-wrap: wrap; background: #1c1e22; padding: 30px; border-radius: 10px; border: 1px solid #333;">
                    <div style="flex: 1; min-width: 300px; background: #fff; padding: 20px; border-radius: 8px; text-align: center; display: flex; align-items: center; justify-content: center;">
                        <img src="<?php echo htmlspecialchars(!empty($bike['image']) ? $bike['image'] : 'image/twowheelerphotos/default.jpg'); ?>" alt="Bike" style="width: 100%; max-height: 380px; object-fit: contain;">
                    </div>
                    <div style="flex: 1; min-width: 300px;">
                        <span style="color: #e74c3c; font-weight: bold; text-transform: uppercase;">MOTOLET FLEET</span>
                        <h1 style="margin: 10px 0; font-size: 28px; color: #fff;"><?php echo htmlspecialchars($bike['wname']); ?></h1>
                        <div style="margin: 15px 0; font-size: 24px; font-weight: bold;">
                            Rental Rate: <span style="color: #e74c3c;">NPR Rs. <?php echo htmlspecialchars($bike['price']); ?></span> / Day
                        </div>
                        <p style="color: #ccc; line-height: 1.6; margin-top: 15px;"><?php echo htmlspecialchars($bike['description']); ?></p>
                        
                        <?php if ($is_logged_in): ?>
                            <a href="booking.php?wid=<?php echo $wid; ?>" style="display: block; text-align: center; padding: 14px 30px; background: #e74c3c; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 30px;">BOOK NOW</a>
                        <?php else: ?>
                            <a href="login.php" style="display: block; text-align: center; padding: 14px 30px; background: #e74c3c; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 30px;">BOOK NOW</a>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        <?php else: ?>
            <div style="text-align: center; padding: 80px 20px;">
                <h2 style="color: #e74c3c;">Vehicle Not Found</h2>
                <a href="index.php" style="color: #fff; text-decoration: underline;">Return to Home</a>
            </div>
        <?php endif; ?>

    <?php else: ?>

        <!-- FORCE HOME PAGE INCLUSION HERE -->
        <?php 
        if (file_exists('home.php')) {
            include 'home.php';
        } else {
            echo '<p style="color: red; text-align: center; padding: 50px;">Error: home.php file is missing from the root folder!</p>';
        }
        ?>

    <?php endif; ?>

    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/9779800000000" style="position: fixed; bottom: 20px; right: 20px; background: #25d366; color: #fff; padding: 10px 15px; border-radius: 50px; text-decoration: none; font-weight: bold; z-index: 1000;"><i class="fa-brands fa-whatsapp"></i> Chat</a>

    <!-- FOOTER -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>