<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/db.php';

// Capture Vehicle ID (wid) from GET or POST to construct default redirect target
$wid = isset($_REQUEST['wid']) ? (int)$_REQUEST['wid'] : 0;
$default_redirect = ($wid > 0) ? "booking.php?wid=" . $wid : "index.php";

// Capture requested redirect destination
$requested_redirect = !empty($_REQUEST['redirect_url']) ? $_REQUEST['redirect_url'] : $default_redirect;

// Prevent Open Redirect attacks by ensuring the redirect URL stays internal
if (preg_match('#^https?://#i', $requested_redirect) || strpos($requested_redirect, '//') === 0) {
    $requested_redirect = $default_redirect;
}

// Redirect if already logged in
if (isset($_SESSION['cid']) && !empty($_SESSION['cid'])) {
    header("Location: " . $requested_redirect);
    exit();
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Fetch customer credentials (using exact column name 'password' from schema)
    $stmt = $conn->prepare("SELECT cid, cname, password FROM customer WHERE cemail = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($customer = $result->fetch_assoc()) {
        // Verify hashed password
        if (password_verify($password, $customer['password'])) {
            
            // Regenerate session ID to prevent session fixation attacks
            session_regenerate_id(true);

            // Set session credentials
            $_SESSION['cid']   = $customer['cid'];
            $_SESSION['cname'] = $customer['cname'];

            // Perform secure redirect
            header("Location: " . $requested_redirect);
            exit();
        } else {
            $error_message = "Invalid password. Please try again.";
        }
    } else {
        $error_message = "No account found with that email address.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Login | MotoLet</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="
    background-color: #121212; 
    color: #fff; 
    font-family: 'Montserrat', sans-serif; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    margin: 0;
">

    <?php 
    if (file_exists('includes/navbar.php')) {
        include 'includes/navbar.php'; 
    }
    ?>

    <main style="
        flex: 1;
        display: flex;
        align-items: center; 
        justify-content: center; 
        padding: 40px 20px;
    ">
        <div style="
            background: #1c1e22;
            padding: 35px; 
            border-radius: 10px; 
            border: 1px solid #3a3d42; 
            width: 100%; 
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        ">
            
            <div style="
                text-align: center; 
                margin-bottom: 25px;
            ">
                <h2 style="
                    font-size: 24px; 
                    font-weight: 800; 
                    text-transform: uppercase; 
                    margin-bottom: 6px;
                ">
                    <span style="color: #ffffff;">WELCOME </span>
                    <span style="color: #e74c3c;">BACK</span>
                </h2>
                <p style="
                    font-size: 13px; 
                    color: #aaaaaa; 
                    margin: 0;
                ">
                    Log in to access your bookings and reserve vehicles.
                </p>
            </div>

            <!-- Error Notification -->
            <?php if (!empty($error_message)): ?>
                <div style="
                    background: #e74c3c22; 
                    color: #e74c3c; 
                    border: 1px solid #e74c3c; 
                    padding: 12px; 
                    border-radius: 5px; 
                    margin-bottom: 20px; 
                    font-size: 13px; 
                    text-align: center; 
                    font-weight: 600;
                ">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i> 
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($requested_redirect); ?>">
                
                <?php if ($wid > 0): ?>
                    <input type="hidden" name="wid" value="<?php echo $wid; ?>">
                <?php endif; ?>

                <div style="margin-bottom: 18px;">
                    <label style="
                        display: block; 
                        margin-bottom: 6px; 
                        font-size: 11px; 
                        font-weight: 700; 
                        text-transform: uppercase; 
                        color: #ddd;
                    ">
                        Email Address
                    </label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-envelope" style="
                            position: absolute; 
                            left: 12px; 
                            top: 12px; 
                            color: #e74c3c;
                        "></i>
                        <input type="email" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               placeholder="rider@example.com" 
                               style="
                                   width: 100%; 
                                   padding: 10px 10px 10px 38px; 
                                   border-radius: 5px; 
                                   border: 1px solid #3a3d42; 
                                   background: #2a2d32; 
                                   color: #fff; 
                                   box-sizing: border-box; 
                                   font-size: 14px;
                               ">
                    </div>
                </div>

                <div style="margin-bottom: 22px;">
                    <label style="
                        display: block; 
                        margin-bottom: 6px; 
                        font-size: 11px; 
                        font-weight: 700; 
                        text-transform: uppercase; 
                        color: #ddd;
                    ">
                        Password
                    </label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-lock" style="
                            position: absolute; 
                            left: 12px; 
                            top: 12px; 
                            color: #e74c3c;
                        "></i>
                        <input type="password" name="password" required 
                               placeholder="••••••••" 
                               style="
                                   width: 100%; 
                                   padding: 10px 10px 10px 38px; 
                                   border-radius: 5px; 
                                   border: 1px solid #3a3d42; 
                                   background: #2a2d32; 
                                   color: #fff; 
                                   box-sizing: border-box; 
                                   font-size: 14px;
                               ">
                    </div>
                </div>

                <button type="submit" style="
                    width: 100%; 
                    padding: 12px; 
                    background: #e74c3c; 
                    color: #fff; 
                    border: none; 
                    border-radius: 5px; 
                    font-weight: 800; 
                    font-size: 14px; 
                    text-transform: uppercase; 
                    cursor: pointer; 
                    letter-spacing: 0.5px;
                ">
                    LOGIN
                </button>
            </form>

            <div style="
                text-align: center; 
                margin-top: 20px; 
                border-top: 1px solid #2a2d32; 
                padding-top: 15px;
            ">
                <p style="
                    font-size: 13px; 
                    color: #aaaaaa; 
                    margin: 0;
                ">
                    Don't have an account? 
                    <a href="register.php<?php echo ($wid > 0) ? '?wid='.$wid : ''; ?>" style="
                        color: #e74c3c; 
                        text-decoration: none; 
                        font-weight: 700;
                    ">
                        Register Here
                    </a>
                </p>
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