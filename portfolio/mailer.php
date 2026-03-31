<?php
if(isset($_POST['email'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $messageContent = htmlspecialchars(trim($_POST['message']));

    $message = "<h2>New Contact Form Submission</h2>";
    $message .= "<p><strong>Name:</strong> " . $name . "</p>";
    $message .= "<p><strong>Email:</strong> " . $email . "</p>";
    $message .= "<p><strong>Message:</strong><br>" . nl2br($messageContent) . "</p>";
    $to = 'nick@onwardphilippines.com';
    $subject = 'Portfolio Contact Form Submission';
    $headers = 'From: info@onwardphilippines.com' . "\r\n";
    $headers .= 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo 'Email sent successfully.';
        header('Location: index.html'); // Redirect back to the form page
    } else {
        echo 'Email sending failed.';
         header('Location: index.html'); // Redirect back to the form page
    }
} else {
    echo 'No form data received.';
    exit;
}   
