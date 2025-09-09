<?php
require_once 'config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in.']);
    exit;
}

$user_id = $_SESSION['id'];
$property_id = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;

if ($property_id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid property.']);
    exit;
}

// Check if it's already a favorite
$stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
$stmt->bind_param("ii", $user_id, $property_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // It is a favorite, so remove it
    $delete_stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND property_id = ?");
    $delete_stmt->bind_param("ii", $user_id, $property_id);
    $delete_stmt->execute();
    echo json_encode(['status' => 'success', 'action' => 'removed']);
} else {
    // It's not a favorite, so add it
    $insert_stmt = $conn->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?, ?)");
    $insert_stmt->bind_param("ii", $user_id, $property_id);
    $insert_stmt->execute();
    echo json_encode(['status' => 'success', 'action' => 'added']);
}
?>