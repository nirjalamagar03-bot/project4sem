<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
if (file_exists('includes/db.php')) {
    include 'includes/db.php';
} elseif (file_exists('db.php')) {
    include 'db.php';
} else {
    die("Database connection file not found.");
}

// Safely obtain vehicle ID (wid) from GET request
$wid = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_GET['wid']) ? (int)$_GET['wid'] : 0);

if ($wid <= 0) {
    header("Location: index.php#fleet");
    exit();
}

// Fetch vehicle specs using wid
$stmt = $conn->prepare("SELECT * FROM wheeler WHERE wid = ?");
$stmt->bind_param("i", $wid);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $bike = $result->fetch_assoc();
} else {
    die("<div style='color:#e74c3c; text-align:center; padding: 50px; font-family: sans-serif; background:#121212; min-height:100vh;'><h2>Vehicle not found.</h2><a href='index.php' style='color:#fff;'>Return to Home</a></div>");
}

// Check session for customer login status
$is_logged_in = isset($_SESSION['cid']) && !empty($_SESSION['cid']);

// Determine vehicle status and badge colors dynamically
$raw_status   = !empty($bike['availability']) ? trim($bike['availability']) : 'Available';
$status_lower = strtolower($raw_status);

if ($status_lower === 'available') {
    $badge_color = '#2ecc71'; // Green
    $badge_bg    = '#2ecc7122';
    $is_bookable = true;
} elseif ($status_lower === 'booked' || $status_lower === 'reserved') {
    $badge_color = '#e74c3c'; // Red
    $badge_bg    = '#e74c3c22';
    $is_bookable = false;
} else {
    $badge_color = '#f39c12'; // Orange (Maintenance/Under Repair)
    $badge_bg    = '#f39c1222';
    $is_bookable = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($bike['wname']); ?> | MotoLet Details</title>
    
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="
    background-color: #121212; 
    color: #fff; 
    font-family: 'Montserrat', sans-serif; 
    margin: 0; 
    padding-bottom: 50px;
">

    <?php 
    if (file_exists('includes/navbar.php')) {
        include 'includes/navbar.php'; 
    }
    ?>

    <main class="container" style="
        max-width: 1100px; 
        margin: 40px auto; 
        padding: 0 20px;
    ">
        
        <!-- Back Link -->
        <a href="index.php#fleet" style="
            color: #e74c3c; 
            text-decoration: none; 
            font-weight: bold; 
            display: inline-block; 
            margin-bottom: 20px; 
            font-size: 14px;
        ">
            <i class="fa-solid fa-arrow-left"></i> BACK TO FLEET
        </a>

        <div style="
            display: flex; 
            gap: 40px; 
            flex-wrap: wrap; 
            background: #1c1e22; 
            padding: 35px; 
            border-radius: 12px; 
            border: 1px solid #333;
        ">
            
            <!-- Image Box -->
            <div style="
                flex: 1; 
                min-width: 300px; 
                background: #ffffff; 
                padding: 25px; 
                border-radius: 10px; 
                text-align: center; 
                display: flex;
                align-items: center; 
                justify-content: center; 
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            ">
                <img src="<?php echo htmlspecialchars(!empty($bike['image']) ? $bike['image'] : 'images/bikes/default.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($bike['wname']); ?>" 
                     style="
                         width: 100%; 
                         max-height: 380px; 
                         object-fit: contain;
                     ">
            </div>

            <!-- Vehicle Details Box -->
            <div style="
                flex: 1; 
                min-width: 300px; 
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            ">
                <div>
                    <!-- Status Badge -->
                    <div style="
                        display: flex; 
                        justify-content: space-between; 
                        align-items: center; 
                        margin-bottom: 10px;
                    ">
                        <span style="
                            color: #e74c3c;
                            font-weight: 800; 
                            text-transform: uppercase; 
                            letter-spacing: 1px; 
                            font-size: 12px;
                        ">
                            MOTOLET FLEET
                        </span>
                        
                        <span style="
                            background: <?php echo $badge_bg; ?>; 
                            color: <?php echo $badge_color; ?>;
                            border: 1px solid <?php echo $badge_color; ?>;
                            padding: 4px 12px; 
                            border-radius: 20px; 
                            font-size: 12px;
                            font-weight: bold;
                            text-transform: uppercase;
                        ">
                            <i class="fa-solid fa-circle" style="
                                font-size: 8px;
                                vertical-align: middle; 
                                margin-right: 4px;
                            "></i> 
                            <?php echo htmlspecialchars(ucfirst($raw_status)); ?>
                        </span>
                    </div>

                    <!-- Vehicle Title & Price -->
                    <h1 style="
                        margin: 0 0 15px 0;
                        font-size: 30px; 
                        font-weight: 800; 
                        color: #fff;
                    ">
                        <?php echo htmlspecialchars($bike['wname']); ?>
                    </h1>
                    
                    <div style="
                        margin: 15px 0; 
                        font-size: 22px;
                        font-weight: 700; 
                        background: #25282e;
                        padding: 12px 18px; 
                        border-radius: 8px;
                        border-left: 4px solid #e74c3c;
                    ">
                        Rental Rate: <span style="color: #e74c3c;">Rs. <?php echo htmlspecialchars($bike['price']); ?></span> 
                        <span style="font-size: 14px; color: #aaa; font-weight: normal;">/ day</span>
                    </div>

                    <!-- Specifications List -->
                    <h3 style="
                        margin-top: 25px; 
                        border-bottom: 1px solid #333; 
                        padding-bottom: 8px; 
                        font-size: 16px; 
                        letter-spacing: 1px; 
                        color: #fff; 
                        text-transform: uppercase;
                    ">
                        Technical Specifications
                    </h3>
                    <ul style="
                        list-style: none; 
                        padding: 0; 
                        margin: 15px 0; 
                        line-height: 2.2; 
                        color: #ddd; 
                        font-size: 14px;
                    ">
                        <li><i class="fa-solid fa-motorcycle" style="color: #e74c3c; width: 25px;"></i> <strong>Vehicle Name:</strong> <?php echo htmlspecialchars($bike['wname']); ?></li>
                        <li><i class="fa-solid fa-tag" style="color: #e74c3c; width: 25px;"></i> <strong>Category / Type:</strong> <?php echo htmlspecialchars(!empty($bike['type']) ? $bike['type'] : 'Standard'); ?></li>
                        <li><i class="fa-solid fa-gauge-high" style="color: #e74c3c; width: 25px;"></i> <strong>Engine Capacity:</strong> <?php echo htmlspecialchars(!empty($bike['displacement']) ? $bike['displacement'] : 'N/A'); ?></li>
                        <li><i class="fa-solid fa-gas-pump" style="color: #e74c3c; width: 25px;"></i> <strong>Fuel Type:</strong> <?php echo htmlspecialchars(!empty($bike['fuel']) ? $bike['fuel'] : 'Petrol'); ?></li>
                    </ul>
                </div>

                <!-- Booking Action Section -->
                <div style="
                    margin-top: 25px;
                    background: #25282e; 
                    padding: 20px; 
                    border-radius: 8px; 
                    border: 1px solid #333;
                ">
                    <?php if (!$is_bookable): ?>
                        <button disabled style="
                            width: 100%; 
                            padding: 14px; 
                            background: #3a3d42; 
                            color: #777; 
                            border: 1px solid #444; 
                            border-radius: 5px; 
                            font-weight: bold; 
                            font-size: 15px; 
                            cursor: not-allowed; 
                            text-transform: uppercase;
                        ">
                            <i class="fa-solid fa-ban" style="margin-right: 6px;"></i> 
                            VEHICLE CURRENTLY UNAVAILABLE
                        </button>
                    <?php elseif ($is_logged_in): ?>
                        <a href="booking.php?wid=<?php echo $wid; ?>" style="
                            display: block;
                            text-align: center; 
                            padding: 14px; 
                            background: #27ae60; 
                            color: #fff; 
                            text-decoration: none; 
                            border-radius: 5px; 
                            font-weight: bold; 
                            font-size: 15px; 
                            letter-spacing: 0.5px;
                        ">
                            <i class="fa-solid fa-calendar-check" style="margin-right: 8px;"></i> 
                            PROCEED TO BOOKING
                        </a>
                    <?php else: ?>
                        <p style="
                            color: #bbb; 
                            font-size: 12px; 
                            text-align: center; 
                            margin: 0 0 10px 0;
                        ">
                            <i class="fa-solid fa-lock" style="color: #e74c3c; margin-right: 4px;"></i> 
                            Log in or register an account to book this vehicle.
                        </p>
                        <a href="login.php?wid=<?php echo $wid; ?>" style="
                            display: block; 
                            text-align: center; 
                            padding: 14px; 
                            background: #e74c3c; 
                            color: #fff; 
                            text-decoration: none; 
                            border-radius: 5px; 
                            font-weight: bold; 
                            font-size: 15px; 
                            letter-spacing: 0.5px;
                        ">
                            <i class="fa-solid fa-right-to-bracket" style="margin-right: 8px;"></i> 
                            BOOK NOW (LOGIN / REGISTER)
                        </a>
                    <?php endif; ?>
                </div>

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