<?php
require_once 'config/db.php';
header('Content-Type: application/json');

if (!logged_in()) {
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in.']);
    exit;
}

$property_id = (int) post('property_id');
$exists = query("SELECT id FROM properties WHERE id = ?", 'i', $property_id)->num_rows > 0;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok() || !$exists) {
    echo json_encode(['status' => 'error', 'message' => 'Please reload the page and try again.']);
    exit;
}

if (isset(favorite_ids()[$property_id])) {
    // It is a favorite, so remove it
    query("DELETE FROM favorites WHERE user_id = ? AND property_id = ?", 'ii', $_SESSION['id'], $property_id);
    echo json_encode(['status' => 'success', 'action' => 'removed']);
} else {
    // It's not a favorite, so add it
    query("INSERT IGNORE INTO favorites (user_id, property_id) VALUES (?, ?)", 'ii', $_SESSION['id'], $property_id);
    echo json_encode(['status' => 'success', 'action' => 'added']);
}
