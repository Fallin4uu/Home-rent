<?php
// Saves the contact form. Admins read the messages in the admin panel, so this works without a mail server.
require_once 'config/db.php';
require_form('contact.php');

$name = post('name');
$email = post('email');
$subject = post('subject');
$message = post('message');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    flash('Please fill in every field with a valid email.', 'danger');
    redirect('contact.php');
}

query(
    "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)", 'ssss',
    mb_substr($name, 0, 100), $email, mb_substr($subject, 0, 255), $message
);
flash('Thank you. Your message is with us and we will answer by email.');
redirect('contact.php');
