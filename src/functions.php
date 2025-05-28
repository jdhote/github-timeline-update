<?php

/**
 * Generate a 6-digit numeric verification code.
 */
function generateVerificationCode(): string {
    // TODO: Implement this function
    return strval(random_int(100000, 999999));
}

/**
 * Send a verification code to an email.
 */


function sendVerificationEmail(string $email, string $code): bool {
     // TODO: Implement this function
    if ($email === ($_SESSION['unsubscribe_email'] ?? '')) {
        $subject = "Confirm Unsubscription";
        $message = "<p>To confirm unsubscription, use this code: <strong>$code</strong></p>";
    } else if ($email === ($_SESSION['email'] ?? '')) {
        $subject = "Your Verification Code";
        $message = "<p>Your verification code is: <strong>$code</strong></p>";
    } else {
        return false; // safety fallback
    }

    $headers  = "From: no-reply@example.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return mail($email, $subject, $message, $headers);
}



/**
 * Register an email by storing it in a file.
 */



function registerEmail(string $email): bool
{
  $file = __DIR__ . '/registered_emails.txt';
  // TODO: Implement this function
  if (file_exists($file)) {
    $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (in_array($email, $emails)) {
      return false; // Already registered
    }
  }

  return file_put_contents($file, $email . PHP_EOL, FILE_APPEND | LOCK_EX)!==false;
}

/**
 * Unsubscribe an email by removing it from the list.
 */
function unsubscribeEmail(string $email): bool {
  $file = __DIR__ . '/registered_emails.txt';
    // TODO: Implement this function

     if (!file_exists($file)) {
        return false;
    }

    $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!in_array($email, $emails)) {
        return false; // Not found
    }

    // Remove the email and rewrite the file
    $updatedEmails = array_filter($emails, fn($e) => $e !== $email);
    return file_put_contents($file, implode(PHP_EOL, $updatedEmails) . PHP_EOL, LOCK_EX) !== false;

}

/**
 * Fetch GitHub timeline.
 */
function fetchGitHubTimeline() {
    // TODO: Implement this function

   $url = 'https://github.com/timeline';

    $context = stream_context_create([
        'http' => [
            'header' => "User-Agent: PHP\r\n"
        ]
    ]);

    $xmlString = file_get_contents($url, false, $context);
    if ($xmlString === false) {
        error_log("Failed to fetch GitHub timeline.");
        return null;
    }

    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xmlString);
    if ($xml === false) {
        error_log("Failed to parse XML.");
        return null;
    }


    // Get the first entry (latest event)
    $firstEntry = $xml->entry[0];
    if (!$firstEntry) {
        return null;
    }

    // // Extract title (e.g. "Zeryther starred kube-hetzner/terraform-hcloud-kube-hetzner")
    // $title = (string) $firstEntry->title;

     // Extract actual event type from <id>
     $id = (string) $firstEntry->id;
    preg_match('/:(\w+)Event\//', $id, $matches);
    $eventType = $matches[1] ?? 'Unknown';

    // Extract author name
    $authorName = (string) $firstEntry->author->name;

    // We can extract event type from title or id if needed, but title is simplest here

    return [
        'event' => $eventType, // e.g., "Create", "Push"
        'user' => $authorName
    ];
}

/**
 * Format GitHub timeline data. Returns a valid HTML sting.
 */

 function formatGitHubData(array $data): string {
     // TODO: Implement this function
      if (!$data) {
        return '<p>No latest event available.</p>';
    }

    return '
    <h2>GitHub Timeline Updates</h2>
    <table border="1">
        <tr><th>Event</th><th>User</th></tr>
        <tr><td>' . htmlspecialchars($data['event']) . '</td><td>' . htmlspecialchars($data['user']) . '</td></tr>
    </table>
    <p><a href="http://localhost:3000/src/unsubscribe.php" id="unsubscribe-button">Unsubscribe</a></p>
    ';

 }

/**
 * Send the formatted GitHub updates to registered emails.
 */
function sendGitHubUpdatesToSubscribers(): void {
  $file = __DIR__ . '/registered_emails.txt';
    // TODO: Implement this function

     if (!file_exists($file)) {
        error_log("Email file not found.");
        return;
    }

    $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (empty($emails)) {
        error_log("No registered emails.");
        return;
    }

    $latestEvent = fetchGitHubTimeline();
    $emailBody = formatGitHubData($latestEvent);

    $subject = 'Latest GitHub Updates';
    $headers  = "From:janvidhote28@gmail.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    foreach ($emails as $email) {
        mail($email, $subject, $emailBody, $headers);
    }
}
