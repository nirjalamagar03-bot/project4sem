<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        // In production, save to DB table 'contact_messages' or send an email via mail()
        $msg = "Thank you, $name! Your message has been sent successfully. We will get back to you shortly.";
        $msg_type = "success";
    } else {
        $msg = "Please fill in all required fields.";
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | MotoLet</title>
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

    <header style="
        background: #1c1e22; 
        padding: 50px 20px; 
        text-align: center; 
        border-bottom: 1px solid #333;
    ">
        <h1 style="font-size: 32px; margin: 0;">GET IN TOUCH</h1>
        <p style="color: #aaa; margin-top: 8px;">Have questions about rentals, custom tours, or bike availability?</p>
    </header>

    <main class="container" style="
        max-width: 1100px; 
        margin: 40px auto; 
        padding: 0 20px;
    ">
        
        <?php if (!empty($msg)): ?>
            <div style="
                background: <?php echo $msg_type === 'success' ? '#27ae60' : '#c0392b'; ?>; 
                color: #fff; 
                padding: 15px 20px; 
                border-radius: 6px; 
                margin-bottom: 30px; 
                text-align: center; 
                font-weight: bold;
            ">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div style="
            display: flex; 
            gap: 40px; 
            flex-wrap: wrap;
        ">
            
            <!-- Contact Info Box -->
            <div style="
                flex: 1; 
                min-width: 280px; 
                background: #1c1e22; 
                padding: 30px; 
                border-radius: 10px; 
                border: 1px solid #333;
            ">
                <h2 style="color: #e74c3c; margin-top: 0; font-size: 22px;">Contact Information</h2>
                <p style="color: #bbb; line-height: 1.6; margin-bottom: 25px;">Reach out to us directly or visit our shop in Kathmandu.</p>

                <div style="
                    display: flex; 
                    align-items: center; 
                    gap: 15px; 
                    margin-bottom: 20px;
                ">
                    <i class="fa-solid fa-location-dot" style="color: #e74c3c; font-size: 20px; width: 25px;"></i>
                    <div>
                        <strong style="display: block;">Location</strong>
                        <span style="color: #aaa; font-size: 14px;">Thamel, Kathmandu, Nepal</span>
                    </div>
                </div>

                <div style="
                    display: flex; 
                    align-items: center; 
                    gap: 15px; 
                    margin-bottom: 20px;
                ">
                    <i class="fa-solid fa-phone" style="color: #e74c3c; font-size: 20px; width: 25px;"></i>
                    <div>
                        <strong style="display: block;">Phone Number</strong>
                        <span style="color: #aaa; font-size: 14px;">+977 9800000000</span>
                    </div>
                </div>

                <div style="
                    display: flex; 
                    align-items: center; 
                    gap: 15px; 
                    margin-bottom: 20px;
                ">
                    <i class="fa-solid fa-envelope" style="color: #e74c3c; font-size: 20px; width: 25px;"></i>
                    <div>
                        <strong style="display: block;">Email Support</strong>
                        <span style="color: #aaa; font-size: 14px;">support@motolet.com</span>
                    </div>
                </div>

                <div style="
                    display: flex; 
                    align-items: center; 
                    gap: 15px;
                ">
                    <i class="fa-regular fa-clock" style="color: #e74c3c; font-size: 20px; width: 25px;"></i>
                    <div>
                        <strong style="display: block;">Operating Hours</strong>
                        <span style="color: #aaa; font-size: 14px;">Mon - Sun: 7:00 AM - 8:00 PM</span>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="
                flex: 2; 
                min-width: 300px; 
                background: #1c1e22; 
                padding: 30px; 
                border-radius: 10px; 
                border: 1px solid #333;
            ">
                <h2 style="margin-top: 0; font-size: 22px;">Send Us a Message</h2>
                
                <form action="contact.php" method="POST">
                    <div style="
                        display: grid; 
                        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
                        gap: 15px; 
                        margin-bottom: 15px;
                    ">
                        <div>
                            <label style="display: block; font-size: 13px; color: #ccc; margin-bottom: 5px; font-weight: bold;">Full Name *</label>
                            <input type="text" name="name" required style="
                                width: 100%; 
                                padding: 12px; 
                                background: #2a2d32; 
                                border: 1px solid #444; 
                                color: #fff; 
                                border-radius: 5px; 
                                box-sizing: border-box;
                            ">
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; color: #ccc; margin-bottom: 5px; font-weight: bold;">Email Address *</label>
                            <input type="email" name="email" required style="
                                width: 100%; 
                                padding: 12px; 
                                background: #2a2d32; 
                                border: 1px solid #444; 
                                color: #fff; 
                                border-radius: 5px; 
                                box-sizing: border-box;
                            ">
                        </div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 13px; color: #ccc; margin-bottom: 5px; font-weight: bold;">Subject</label>
                        <input type="text" name="subject" style="
                            width: 100%; 
                            padding: 12px; 
                            background: #2a2d32; 
                            border: 1px solid #444; 
                            color: #fff; 
                            border-radius: 5px; 
                            box-sizing: border-box;
                        ">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 13px; color: #ccc; margin-bottom: 5px; font-weight: bold;">Message *</label>
                        <textarea name="message" rows="5" required style="
                            width: 100%; 
                            padding: 12px; 
                            background: #2a2d32; 
                            border: 1px solid #444; 
                            color: #fff; 
                            border-radius: 5px; 
                            box-sizing: border-box; 
                            resize: vertical;
                        "></textarea>
                    </div>

                    <button type="submit" name="send_message" style="
                        padding: 14px 30px; 
                        background: #e74c3c; 
                        color: #fff; 
                        border: none; 
                        font-weight: bold; 
                        font-size: 15px; 
                        border-radius: 5px; 
                        cursor: pointer;
                    ">
                        SEND MESSAGE
                    </button>
                </form>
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