<?php
require_once 'config/db.php';

// Security: Ensure user is a logged-in owner
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'owner') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $renter_id = $_POST['renter_id'];
    $property_id = $_POST['property_id'];
    $rating = $_POST['rating'];
    $owner_id = $_SESSION['id'];

    // --- Server-side validation ---
    // 1. Verify the owner has the right to rate this renter for this property
    $auth_sql = "SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? AND owner_id = ? AND status = 'approved'";
    $auth_stmt = $conn->prepare($auth_sql);
    $auth_stmt->bind_param("iii", $property_id, $renter_id, $owner_id);
    $auth_stmt->execute();
    if ($auth_stmt->get_result()->num_rows === 0) {
        // Not authorized
        header("location: dashboard_owner.php");
        exit;
    }

    // 2. Insert or Update rating (UPSERT)
    $upsert_sql = "
        INSERT INTO renter_ratings (renter_id, owner_id, property_id, rating) 
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE rating = VALUES(rating)
    ";

    if ($stmt = $conn->prepare($upsert_sql)) {
        $stmt->bind_param("iiii", $renter_id, $owner_id, $property_id, $rating);
        $stmt->execute();
    }
}

header("location: dashboard_owner.php?rating=success");
exit;
?>