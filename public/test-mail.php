<?php
$to = "sales@scafmos.ae";
$subject = "Test Mail";
$message = "This is a test email to check if PHP mail() function is working.";
$headers = "From: noreply@scafmos.ae";

if(mail($to, $subject, $message, $headers)) {
    echo "<h1>PHP mail() function is WORKING!</h1>";
} else {
    echo "<h1>PHP mail() function is FAILED!</h1>";
    echo "<p>Reason: The server rejected the mail() call. This usually means the function is disabled or sendmail is not configured.</p>";
}
?>
