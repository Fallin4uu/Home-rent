<?php
require_once 'config/db.php';

// Security: Ensure user is a logged-in owner
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'owner') {
    header("location: login.php");
    exit;
}

// 1. Validate property ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: dashboard_owner.php");
    exit;
}

$property_id = intval($_GET['id']);
$owner_id = $_SESSION['id'];

// 2. Fetch property to verify ownership and get image URL
$stmt = $conn->prepare("SELECT owner_id, image_url FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    header("location: dashboard_owner.php"); // Property doesn't exist
    exit;
}
$property = $result->fetch_assoc();

// 3. Security: Check if the logged-in user is the owner
if ($property['owner_id'] !== $owner_id) {
    header("location: dashboard_owner.php"); // Not the owner
    exit;
}

// 4. Delete related records first to maintain data integrity
$conn->query("DELETE FROM messages WHERE property_id = $property_id");
$conn->query("DELETE FROM reviews WHERE property_id = $property_id");
$conn->query("DELETE FROM favorites WHERE property_id = $property_id");

// 5. Delete the main property record
$delete_stmt = $conn->prepare("DELETE FROM properties WHERE id = ? AND owner_id = ?");
$delete_stmt->bind_param("ii", $property_id, $owner_id);

if ($delete_stmt->execute()) {
    // 6. Delete the image file from the server
    if (!empty($property['image_url']) && file_exists($property['image_url'])) {
        unlink($property['image_url']);
    }
}

// 7. Redirect back to the dashboard
header("location: dashboard_owner.php");
exit;
?>