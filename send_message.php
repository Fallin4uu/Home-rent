<?php
require_once 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $property_id = $_POST['property_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = trim($_POST['message']);
    $sender_id = $_SESSION['id'];

    // Prevent owners from messaging themselves
    if ($sender_id == $receiver_id) {
        // Redirect back with an error message (using session flash message)
        $_SESSION['message_error'] = "You cannot send a message to yourself.";
        // Check if the reply is coming from the messages page
        if (isset($_POST['source']) && $_POST['source'] === 'messages_page') {
            header("location: messages.php?property_id=" . $property_id . "&user_id=" . $receiver_id);
        } else {
            header("location: property_details.php?id=" . $property_id);
        }
        exit;
    }

    if (!empty($message)) {
        $sql = "INSERT INTO messages (property_id, sender_id, receiver_id, message) VALUES (?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iiis", $property_id, $sender_id, $receiver_id, $message);
            if ($stmt->execute()) {
                // Redirect back with success message
                $_SESSION['message_success'] = "Your message has been sent successfully!";
                // Check if the reply is coming from the messages page
                if (isset($_POST['source']) && $_POST['source'] === 'messages_page') {
                    header("location: messages.php?property_id=" . $property_id . "&user_id=" . $receiver_id);
                } else {
                    header("location: property_details.php?id=" . $property_id);
                }
                exit;
            }
        }
    }
    // Redirect back with an error if message is empty
    $_SESSION['message_error'] = "Message cannot be empty.";
    // Check if the reply is coming from the messages page
    if (isset($_POST['source']) && $_POST['source'] === 'messages_page') {
        header("location: messages.php?property_id=" . $property_id . "&user_id=" . $receiver_id);
    } else {
        header("location: property_details.php?id=" . $property_id);
    }
    exit;
}
