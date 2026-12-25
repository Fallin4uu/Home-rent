<?php
require_once 'config/db.php';

// Check if user is logged in
if (!logged_in()) {
    redirect('login.php');
}

$property_id = (int) post('property_id');
$receiver_id = (int) post('receiver_id');
$message = post('message');
$sender_id = (int) $_SESSION['id'];

// Replies come from the messages page, first messages from the property page
$back = post('source') === 'messages_page'
    ? "message.php?property_id=$property_id&user_id=$receiver_id"
    : "property_details.php?id=$property_id";
require_form($back);

// Anyone can write to a property's owner. The owner can write only to people who wrote or applied first.
$property = query("SELECT owner_id FROM properties WHERE id = ?", 'i', $property_id)->fetch_assoc();
$allowed = $property && $sender_id !== $receiver_id && ((int) $property['owner_id'] === $receiver_id || (
    (int) $property['owner_id'] === $sender_id && (
        query("SELECT id FROM messages WHERE property_id = ? AND sender_id = ? AND receiver_id = ? LIMIT 1", 'iii', $property_id, $receiver_id, $sender_id)->num_rows > 0
        || query("SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? LIMIT 1", 'ii', $property_id, $receiver_id)->num_rows > 0
        || query("SELECT id FROM viewings WHERE property_id = ? AND renter_id = ? LIMIT 1", 'ii', $property_id, $receiver_id)->num_rows > 0
    )
));
if (!$allowed) {
    flash('You cannot send that message.', 'danger');
    redirect($property ? $back : 'message.php');
}
if ($message === '') {
    flash('Please write a message first.', 'danger');
    redirect($back);
}

query("INSERT INTO messages (property_id, sender_id, receiver_id, message) VALUES (?, ?, ?, ?)", 'iiis', $property_id, $sender_id, $receiver_id, $message);
if (post('source') !== 'messages_page') {
    flash('Your message was sent. The answer will appear under Messages.');
}
redirect($back);
