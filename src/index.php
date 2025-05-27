<?php
require_once 'functions.php';

// TODO: Implement the form and logic for email registration and verification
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
    </div>
</body>
</html>
