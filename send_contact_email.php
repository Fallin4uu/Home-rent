<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize and validate inputs
    $name = filter_var(trim($_POST["name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = filter_var(trim($_POST["subject"]), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST["message"]), FILTER_SANITIZE_STRING);

    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
        // Set an error message and redirect
        $_SESSION['contact_message'] = "Please fill out all fields correctly.";
        $_SESSION['contact_status'] = "error";
        header("location: contact.php");
        exit;
    }

    // 2. Prepare the email
    $to = "contact@homerent.com"; // Your receiving email address
    $headers = "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $email_subject = "New Contact Form Submission: " . $subject;
    $email_body = "You have received a new message from your website contact form.\n\n";
    $email_body .= "Here are the details:\n\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n\n";
    $email_body .= "Message:\n$message\n";

    // 3. Send the email
    /*
     * IMPORTANT NOTE FOR LOCALHOST:
     * The mail() function requires a properly configured mail server (like Sendmail or an SMTP server)
     * to work. This will likely NOT work on a default XAMPP installation without configuration.
     * On a live web server, this should work if the server has PHP mail configured.
     */
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Set a success message
        $_SESSION['contact_message'] = "Thank you for contacting us! We will get back to you shortly.";
        $_SESSION['contact_status'] = "success";
    } else {
        // Set an error message
        $_SESSION['contact_message'] = "Sorry, something went wrong and we could not send your message. Please try again later.";
        $_SESSION['contact_status'] = "error";
    }

    // 4. Redirect back to the contact page
    header("location: contact.php");
    exit;

} else {
    // If not a POST request, just redirect to the contact page
    header("location: contact.php");
    exit;
}
?>