<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -------------------------------------------------------------------------
// 1. DATABASE CONNECTION
// -------------------------------------------------------------------------
if (file_exists('includes/db.php')) {
    include 'includes/db.php';
} elseif (file_exists('db.php')) {
    include 'db.php';
} else {
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "twowheeler"; 

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
}

// Capture vehicle ID (wid) if redirected from bike details page
$wid = isset($_GET['wid']) ? (int)$_GET['wid'] : (isset($_POST['wid']) ? (int)$_POST['wid'] : 0);

// Redirect if already logged in
if (isset($_SESSION['cid']) && !empty($_SESSION['cid'])) {
    header("Location: " . ($wid > 0 ? "booking.php?wid=" . $wid : "index.php"));
    exit();
}

$error_message = "";

// -------------------------------------------------------------------------
// 2. FORM PROCESSING LOGIC (POST REQUEST)
// -------------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $gender     = trim($_POST['gender']);
    $nid_number = trim($_POST['nid_number']);
    $password   = trim($_POST['password']);

    // Check if email already exists in 'customer' table using 'cemail'
    $check_stmt = $conn->prepare("SELECT cid FROM customer WHERE cemail = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows > 0) {
        $error_message = "This email is already registered. Please log in.";
    } elseif (empty($_FILES['license_front']['name']) || empty($_FILES['license_back']['name'])) {
        $error_message = "Please upload both front and back photos of your driving license.";
    } else {
        $upload_dir = "uploads/licenses/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $allowed_exts  = ['jpg', 'jpeg', 'png', 'webp'];
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
        $max_file_size = 5 * 1024 * 1024; // 5 MB Limit

        $front_file = $_FILES['license_front'];
        $back_file  = $_FILES['license_back'];

        $front_ext  = strtolower(pathinfo($front_file['name'], PATHINFO_EXTENSION));
        $back_ext   = strtolower(pathinfo($back_file['name'], PATHINFO_EXTENSION));

        // Validate file sizes
        if ($front_file['size'] > $max_file_size || $back_file['size'] > $max_file_size) {
            $error_message = "File size exceeds the maximum limit of 5MB per photo.";
        } 
        // Validate extensions
        elseif (!in_array($front_ext, $allowed_exts) || !in_array($back_ext, $allowed_exts)) {
            $error_message = "Invalid image format. Allowed formats: JPG, JPEG, PNG, WEBP.";
        } 
        else {
            // Validate MIME types
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $front_mime = finfo_file($finfo, $front_file['tmp_name']);
            $back_mime  = finfo_file($finfo, $back_file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($front_mime, $allowed_mimes) || !in_array($back_mime, $allowed_mimes)) {
                $error_message = "Invalid image file type detected.";
            } else {
                // Generate secure unique filenames
                $front_filename = "front_" . time() . "_" . bin2hex(random_bytes(8)) . "." . $front_ext;
                $back_filename  = "back_" . time() . "_" . bin2hex(random_bytes(8)) . "." . $back_ext;

                $front_path = $upload_dir . $front_filename;
                $back_path  = $upload_dir . $back_filename;

                if (move_uploaded_file($front_file['tmp_name'], $front_path) && 
                    move_uploaded_file($back_file['tmp_name'], $back_path)) {

                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                    // Insert matching exact database structure (cname, cemail, cphone, cgender, cnid, password, license_front, license_back)
                    $stmt = $conn->prepare("INSERT INTO customer (cname, cemail, cphone, cgender, cnid, password, license_front, license_back) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssss", $name, $email, $phone, $gender, $nid_number, $hashed_password, $front_path, $back_path);

                    if ($stmt->execute()) {
                        session_regenerate_id(true);

                        $_SESSION['cid']   = $stmt->insert_id;
                        $_SESSION['cname'] = $name;

                        $redirect = ($wid > 0) ? "booking.php?wid=" . $wid : "index.php";
                        header("Location: " . $redirect);
                        exit();
                    } else {
                        $error_message = "Database registration failed: " . $conn->error;
                    }
                } else {
                    $error_message = "Failed to save license photos. Please verify folder permissions.";
                }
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
    <title>Create Account | MotoLet</title>
    
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="
    background-color: #121212; 
    color: #ffffff; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    margin: 0; 
    font-family: 'Montserrat', sans-serif;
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
            border-radius: 10px; 
            padding: 35px; 
            max-width: 580px; 
            width: 100%; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
            border: 1px solid #3a3d42;
        ">
            
            <div style="
                text-align: center; 
                margin-bottom: 25px;
            ">
                <h2 style="
                    font-size: 26px; 
                    font-weight: 800; 
                    text-transform: uppercase; 
                    margin-bottom: 6px; 
                    letter-spacing: 1px;
                ">
                    <span style="color: #ffffff;">JOIN </span>
                    <span style="color: #e74c3c;">MOTOLET</span>
                </h2>
                <p style="
                    font-size: 13px; 
                    color: #aaaaaa; 
                    margin: 0;
                ">
                    Fill in your details and upload your driving license for verification.
                </p>
            </div>

            <!-- Error Alert -->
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

            <form action="register.php" method="POST" enctype="multipart/form-data">
                
                <?php if ($wid > 0): ?>
                    <input type="hidden" name="wid" value="<?php echo $wid; ?>">
                <?php endif; ?>

                <!-- Full Name -->
                <div style="margin-bottom: 15px;">
                    <label style="
                        display: block; 
                        font-size: 11px; 
                        font-weight: 700; 
                        text-transform: uppercase; 
                        margin-bottom: 6px; 
                        color: #dddddd;
                    ">
                        Full Name
                    </label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-user" style="
                            position: absolute; 
                            left: 12px; 
                            top: 12px; 
                            color: #e74c3c;
                        "></i>
                        <input type="text" name="name" required 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                               placeholder="e.g. Ram Bahadur" 
                               style="
                                   width: 100%; 
                                   padding: 10px 10px 10px 38px; 
                                   background: #2a2d32; 
                                   border: 1px solid #3a3d42; 
                                   border-radius: 5px; 
                                   color: #fff; 
                                   font-size: 14px; 
                                   box-sizing: border-box;
                               ">
                    </div>
                </div>

                <!-- Email & Phone Row -->
                <div style="
                    display: flex; 
                    gap: 15px; 
                    margin-bottom: 15px; 
                    flex-wrap: wrap;
                ">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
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
                                       background: #2a2d32; 
                                       border: 1px solid #3a3d42; 
                                       border-radius: 5px; 
                                       color: #fff; 
                                       font-size: 14px; 
                                       box-sizing: border-box;
                                   ">
                        </div>
                    </div>
                    
                    <div style="flex: 1; min-width: 200px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
                        ">
                            Phone Number
                        </label>
                        <div style="position: relative;">
                            <i class="fa-solid fa-phone" style="
                                position: absolute; 
                                left: 12px; 
                                top: 12px; 
                                color: #e74c3c;
                            "></i>
                            <input type="tel" name="phone" required 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                   placeholder="98XXXXXXXX" 
                                   style="
                                       width: 100%; 
                                       padding: 10px 10px 10px 38px; 
                                       background: #2a2d32; 
                                       border: 1px solid #3a3d42; 
                                       border-radius: 5px; 
                                       color: #fff; 
                                       font-size: 14px; 
                                       box-sizing: border-box;
                                   ">
                        </div>
                    </div>
                </div>

                <!-- Gender, NID, Password Row -->
                <div style="
                    display: flex; 
                    gap: 15px; 
                    margin-bottom: 20px; 
                    flex-wrap: wrap;
                ">
                    <div style="width: 110px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
                        ">
                            Gender
                        </label>
                        <select name="gender" required style="
                            width: 100%; 
                            padding: 10px; 
                            background: #2a2d32; 
                            border: 1px solid #3a3d42; 
                            border-radius: 5px; 
                            color: #fff; 
                            font-size: 14px; 
                            box-sizing: border-box;
                        ">
                            <option value="">Select</option>
                            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 180px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
                        ">
                            NID / Citizenship No.
                        </label>
                        <div style="position: relative;">
                            <i class="fa-solid fa-id-card" style="
                                position: absolute; 
                                left: 12px; 
                                top: 12px; 
                                color: #e74c3c;
                            "></i>
                            <input type="text" name="nid_number" required 
                                   value="<?php echo isset($_POST['nid_number']) ? htmlspecialchars($_POST['nid_number']) : ''; ?>" 
                                   placeholder="National ID" 
                                   style="
                                       width: 100%; 
                                       padding: 10px 10px 10px 38px; 
                                       background: #2a2d32; 
                                       border: 1px solid #3a3d42; 
                                       border-radius: 5px; 
                                       color: #fff; 
                                       font-size: 14px; 
                                       box-sizing: border-box;
                                   ">
                        </div>
                    </div>

                    <div style="flex: 1; min-width: 180px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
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
                                       background: #2a2d32; 
                                       border: 1px solid #3a3d42; 
                                       border-radius: 5px; 
                                       color: #fff; 
                                       font-size: 14px; 
                                       box-sizing: border-box;
                                   ">
                        </div>
                    </div>
                </div>

                <!-- Eligibility Notice -->
                <div style="
                    background: #25282e; 
                    padding: 12px; 
                    border-left: 3px solid #e74c3c; 
                    border-radius: 4px; 
                    margin-bottom: 20px;
                ">
                    <p style="
                        margin: 0; 
                        font-size: 12px; 
                        color: #ccc; 
                        line-height: 1.4;
                    ">
                        <i class="fa-solid fa-shield-halved" style="color: #e74c3c; margin-right: 5px;"></i>
                        <strong>Legal Requirement:</strong> Riders must possess a valid Category A Nepal Driving License (minimum age 16).
                    </p>
                </div>

                <!-- License Photos Upload -->
                <div style="
                    display: flex; 
                    gap: 15px; 
                    margin-bottom: 25px; 
                    flex-wrap: wrap;
                ">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="
                            display: block; 
                            font-size: 11px; 
                            font-weight: 700; 
                            text-transform: uppercase; 
                            margin-bottom: 6px; 
                            color: #dddddd;
                        ">
                            License Front Photo
                        </label>
                        <input type="file" name="license_front" accept="image/*" required style="
                            width: 100%; 
                            font-size: 12px; 
                            color: #aaa; 
                            background: #2a2d32; 
                            padding: 8px; 
                            border-radius: 5px; 
                            border: 1px solid #3a3d42; 
                            box-sizing: border-box;
                        ">
                    </div>
                    
                    <div style="
                        flex: 1;
                        min-width: 200px;
                    ">
                        <label style="
                            display: block; 
                            font-size: 11px;
                            font-weight: 700;
                            text-transform: uppercase;
                            margin-bottom: 6px; 
                            color: #dddddd;
                        ">
                            License Back Photo
                        </label>
                        <input type="file" name="license_back" accept="image/*" required style="
                            width: 100%; 
                            font-size: 12px; 
                            color: #aaa; 
                            background: #2a2d32; 
                            padding: 8px; 
                            border-radius: 5px; 
                            border: 1px solid #3a3d42; 
                            box-sizing: border-box;
                        ">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" style="
                    width: 100%; 
                    padding: 13px; 
                    background: #e74c3c; 
                    color: #ffffff; 
                    border: none; 
                    border-radius: 5px; 
                    font-weight: 800; 
                    font-size: 14px; 
                    text-transform: uppercase; 
                    cursor: pointer;
                ">
                    REGISTER & SUBMIT DOCUMENTS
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
                    Already registered? 
                    <a href="login.php<?php echo ($wid > 0) ? '?wid=' . $wid : ''; ?>" style="
                        color: #e74c3c; 
                        font-weight: 700; 
                        text-decoration: none;
                    ">
                        Log In Here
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