<?php
require_once 'config/db.php';

// Security: Ensure user is a logged-in renter
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'renter') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $property_id = $_POST['property_id'];
    $renter_id = $_SESSION['id'];
    $rating = $_POST['rating'];
    $review_text = trim($_POST['review_text']);

    // --- Server-side validation ---
    // 1. Check if they have an approved application for this property
    $app_sql = "SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? AND status = 'approved'";
    $app_stmt = $conn->prepare($app_sql);
    $app_stmt->bind_param("ii", $property_id, $renter_id);
    $app_stmt->execute();
    if ($app_stmt->get_result()->num_rows === 0) {
        // Not authorized to review
        header("location: property_details.php?id=" . $property_id);
        exit;
    }

    // 2. Check if they have already reviewed this property
    $rev_sql = "SELECT id FROM reviews WHERE property_id = ? AND renter_id = ?";
    $rev_stmt = $conn->prepare($rev_sql);
    $rev_stmt->bind_param("ii", $property_id, $renter_id);
    $rev_stmt->execute();
    if ($rev_stmt->get_result()->num_rows > 0) {
        // Already reviewed
        header("location: property_details.php?id=" . $property_id);
        exit;
    }

    // Insert the review
    $insert_sql = "INSERT INTO reviews (property_id, renter_id, rating, review_text) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($insert_sql)) {
        $stmt->bind_param("iiis", $property_id, $renter_id, $rating, $review_text);
        $stmt->execute();
    }
}

header("location: property_details.php?id=" . $property_id . "&review=success");
exit;
?>