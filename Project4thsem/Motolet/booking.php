<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. DATABASE CONNECTION
if (file_exists('includes/db.php')) {
    include 'includes/db.php';
} elseif (file_exists('db.php')) {
    include 'db.php';
} else {
    die("Database connection file not found.");
}

// Enable explicit database error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. SESSION & QUERY CHECK
$wid = isset($_GET['wid']) ? (int)$_GET['wid'] : (isset($_POST['wid']) ? (int)$_POST['wid'] : 0);

if (!isset($_SESSION['cid']) || empty($_SESSION['cid'])) {
    header("Location: login_register.php?wid=" . $wid);
    exit();
}

$cid = (int)$_SESSION['cid'];
$error = '';
$success = '';

// 3. FETCH VEHICLE DATA
if ($wid <= 0) {
    header("Location: index.php#fleet");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM wheeler WHERE wid = ?");
$stmt->bind_param("i", $wid);
$stmt->execute();
$bike_result = $stmt->get_result();

if ($bike_result->num_rows === 0) {
    die("Vehicle not found.");
}
$bike = $bike_result->fetch_assoc();

// 4. FETCH CUSTOMER DATA
$c_stmt = $conn->prepare("SELECT * FROM customer WHERE cid = ?");
$c_stmt->bind_param("i", $cid);
$c_stmt->execute();
$customer = $c_stmt->get_result()->fetch_assoc();

// 5. HANDLE BOOKING SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);
    $today = date('Y-m-d');

    if ($start_date < $today) {
        $error = "Start date cannot be in the past.";
    } elseif ($end_date < $start_date) {
        $error = "End date must be after or equal to the start date.";
    } else {
        // CHECK OVERLAPPING BOOKINGS
        $check = $conn->prepare("
            SELECT bid FROM booking 
            WHERE wid = ? 
              AND status != 'Cancelled' 
              AND (pickup <= ? AND dropoff >= ?)
        ");
        $check->bind_param("iss", $wid, $end_date, $start_date);
        $check->execute();
        $overlap_result = $check->get_result();

        if ($overlap_result->num_rows > 0) {
            $error = "This vehicle is already reserved for the selected date range.";
        } else {
            // Calculate rental duration and price
            $d1 = new DateTime($start_date);
            $d2 = new DateTime($end_date);
            $days = $d1->diff($d2)->days + 1;
            $total_price = $days * (float)$bike['price'];

            // BEGIN TRANSACTION
            $conn->begin_transaction();

            try {
                // Insert booking
                $insert = $conn->prepare("INSERT INTO booking (cid, wid, pickup, dropoff, amount, status) VALUES (?, ?, ?, ?, ?, 'Confirmed')");
                $insert->bind_param("iissd", $cid, $wid, $start_date, $end_date, $total_price);
                $insert->execute();

                // Update vehicle availability
                $update_bike = $conn->prepare("UPDATE wheeler SET availability = 'Booked' WHERE wid = ?");
                $update_bike->bind_param("i", $wid);
                $update_bike->execute();

                // Commit changes
                $conn->commit();
                $success = "Booking confirmed successfully for $days day(s)! Total Amount: Rs. " . number_format($total_price, 2);
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve <?php echo htmlspecialchars($bike['wname']); ?> | MotoLet</title>
    
    <!-- External Styles -->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Page Specific Clean CSS -->
    <style>
        body {
            background-color: #121212;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .back-link {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .card {
            background: #1c1e22;
            border-radius: 12px;
            border: 1px solid #333;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }
        .card-header {
            background: #25282e;
            padding: 20px 30px;
            border-bottom: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .card-header h2 {
            margin: 0;
            color: #fff;
            font-size: 22px;
        }
        .card-body {
            padding: 30px;
        }
        .alert-error {
            background: #c0392b;
            color: #fff;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .alert-success {
            background: #27ae60;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }
        .btn-home {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 25px;
            background: #fff;
            color: #27ae60;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }
        .summary-card {
            display: flex;
            gap: 20px;
            background: #25282e;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            align-items: center;
            flex-wrap: wrap;
        }
        .summary-card img {
            width: 120px;
            height: 80px;
            object-fit: contain;
            background: #fff;
            padding: 5px;
            border-radius: 5px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            color: #ccc;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            background: #2a2d32;
            border: 1px solid #444;
            color: #fff;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .estimate-box {
            background: #121212;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            border: 1px dashed #444;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-price {
            color: #e74c3c;
            font-size: 22px;
            font-weight: 800;
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: #e74c3c;
            color: #fff;
            border: none;
            font-weight: bold;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <?php if (file_exists('includes/navbar.php')) include 'includes/navbar.php'; ?>

    <main class="container">
        
        <a href="vehicles_details.php?id=<?php echo $wid; ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> BACK TO VEHICLE DETAILS
        </a>

        <div class="card">
            
            <div class="card-header">
                <h2><i class="fa-solid fa-calendar-check" style="color: #e74c3c;"></i> CONFIRM RESERVATION</h2>
                <span style="color: #aaa; font-size: 14px;">
                    Logged in as: <strong style="color: #e74c3c;"><?php echo htmlspecialchars($customer['cname'] ?? 'User'); ?></strong>
                </span>
            </div>

            <div class="card-body">

                <?php if (!empty($error)): ?>
                    <div class="alert-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert-success">
                        <h3 style="margin-top:0;"><i class="fa-solid fa-circle-check"></i> Reservation Successful!</h3>
                        <p><?php echo htmlspecialchars($success); ?></p>
                        <a href="index.php" class="btn-home">Return to Home</a>
                    </div>
                <?php else: ?>

                <!-- Summary -->
                <div class="summary-card">
                    <img src="<?php echo htmlspecialchars(!empty($bike['image']) ? $bike['image'] : 'images/bikes/default.jpg'); ?>" alt="<?php echo htmlspecialchars($bike['wname']); ?>">
                    <div>
                        <h3 style="margin: 0 0 5px 0; color: #fff; font-size: 18px;"><?php echo htmlspecialchars($bike['wname']); ?></h3>
                        <p style="margin: 0; color: #aaa; font-size: 14px;">Daily Rate: <strong style="color: #e74c3c;">Rs. <?php echo htmlspecialchars($bike['price']); ?> / day</strong></p>
                    </div>
                </div>

                <!-- Form -->
                <form action="booking.php?wid=<?php echo $wid; ?>" method="POST">
                    <input type="hidden" name="wid" value="<?php echo $wid; ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="start_date">Pickup Date</label>
                            <input type="date" name="start_date" id="start_date" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" required onchange="calculateTotal()">
                        </div>
                        <div class="form-group">
                            <label for="end_date">Return Date</label>
                            <input type="date" name="end_date" id="end_date" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" min="<?php echo date('Y-m-d'); ?>" required onchange="calculateTotal()">
                        </div>
                    </div>

                    <!-- Price Estimate -->
                    <div class="estimate-box">
                        <span style="color: #ccc; font-size: 14px;">Estimated Total:</span>
                        <span id="total_display" class="total-price">Rs. <?php echo number_format((float)$bike['price'], 2); ?></span>
                    </div>

                    <button type="submit" name="confirm_booking" class="btn-submit">
                        CONFIRM & BOOK NOW
                    </button>
                </form>

                <?php endif; ?>

            </div>
        </div>
    </main>

    <script>
        function calculateTotal() {
            const pricePerDay = <?php echo (float)$bike['price']; ?>;
            const startVal = document.getElementById('start_date').value;
            const endVal = document.getElementById('end_date').value;

            if (startVal && endVal) {
                const [sY, sM, sD] = startVal.split('-').map(Number);
                const [eY, eM, eD] = endVal.split('-').map(Number);

                const start = new Date(sY, sM - 1, sD);
                const end = new Date(eY, eM - 1, eD);

                const diffTime = end.getTime() - start.getTime();
                const diffDays = Math.round(diffTime / (1000 * 3600 * 24)) + 1;

                if (diffDays > 0) {
                    const total = diffDays * pricePerDay;
                    document.getElementById('total_display').innerText = 'Rs. ' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else {
                    document.getElementById('total_display').innerText = 'Invalid Dates';
                }
            }
        }

        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });
    </script>

    <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

</body>
</html>