<?php
// Saves the contact form. Admins read the messages in the admin panel, so this works without a mail server.
require_once 'config/db.php';
require_form('contact.php');

$name = post('name');
$email = post('email');
$subject = post('subject');
$message = post('message');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    flash('Please fill out all fields correctly.', 'danger');
    redirect('contact.php');
}

query(
    "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)", 'ssss',
    mb_substr($name, 0, 100), $email, mb_substr($subject, 0, 255), $message
);
flash('Thank you for contacting us! We will get back to you shortly.');
redirect('contact.php');
