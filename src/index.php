<?php
require_once 'functions.php';

// TODO: Implement the form and logic for email registration and verification
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        $code = generateVerificationCode();
        $_SESSION['code'] = $code;
        $_SESSION['email'] = $email;
        sendVerificationEmail($email, $code);
        $message = "🔗 Verification code sent to your email.";
    }

    if (isset($_POST['verification_code'])) {
        if (isset($_SESSION['code']) && $_POST['verification_code'] === $_SESSION['code']) {
            if (registerEmail($_SESSION['email'])) {
                $message = "✅ Email verified and subscribed to GitHub Timeline updates.";
            } else {
                $message = "⚠️ This email is already subscribed.";
            }
        } else {
            $message = "❌ Invalid verification code.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GH-Timeline Email Subscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>📬 GH-Timeline Subscription</h1>
        <p class="subtitle">Stay updated with GitHub activity.Subscribe with your email.</p>

        <form method="post">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button id="submit-email">Submit</button>
        </form>

        <form method="post">
            <input type="text" name="verification_code" maxlength="6" placeholder="Enter code" required>
            <button id="submit-verification">Verify</button>
        </form>
        <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    </div>
</body>
</html>
