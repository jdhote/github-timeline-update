<?php
require_once 'functions.php';
session_start();
$message = ""; // Initialize to avoid warning

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['unsubscribe_email'])) {
        $unsubscribeEmail = trim($_POST['unsubscribe_email']);
        $unsubscribeCode = generateVerificationCode();
        $_SESSION['unsubscribe_code'] = $unsubscribeCode;
        $_SESSION['unsubscribe_email'] = $unsubscribeEmail;
        sendVerificationEmail($unsubscribeEmail, $unsubscribeCode);
        $message = "📩 Unsubscribe verification code sent to your email.";
    }

    if (isset($_POST['unsubscribe_verification_code'])) {
        if (
            isset($_SESSION['unsubscribe_code']) &&
            $_POST['unsubscribe_verification_code'] === $_SESSION['unsubscribe_code']
        ) {
            if (unsubscribeEmail($_SESSION['unsubscribe_email'])) {
                $message = "✅ Successfully unsubscribed.";
            } else {
                $message = "⚠️ Email not found in the subscription list.";
            }
        } else {
            $message = "❌ Invalid unsubscribe verification code.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unsubscribe | GH-Timeline</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>🚫 Unsubscribe</h1>
        <p class="subtitle">Stop receiving GitHub Timeline email updates.</p>

        <form method="post">
            <input type="email" name="unsubscribe_email" placeholder="Enter your subscribed email" required>
            <button id="submit-unsubscribe">Unsubscribe</button>
        </form>

        <form method="post">
            <input type="text" name="unsubscribe_verification_code" placeholder="Enter verification code" maxlength="6" required>
            <button id="verify-unsubscribe">Verify</button>
        </form>

        <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    </div>
</body>
</html>
