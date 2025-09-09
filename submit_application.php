<?php
require_once 'config/db.php';

// Security: Ensure user is a logged-in renter
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'renter') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $property_id = $_POST['property_id'];
    $owner_id = $_POST['owner_id'];
    $message = trim($_POST['message']);
    $renter_id = $_SESSION['id'];

    // Check if user has already applied for this property
    $check_sql = "SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $property_id, $renter_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        // Handle error - already applied
        header("location: property_details.php?id=" . $property_id . "&error=applied");
        exit;
    }

    // Insert new application
    $sql = "INSERT INTO rental_applications (property_id, renter_id, owner_id, message) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iiis", $property_id, $renter_id, $owner_id, $message);
        if ($stmt->execute()) {
            header("location: dashboard_renter.php?success=applied");
            exit;
        }
    }
}
// Redirect back if something fails
header("location: index.php");
exit;
?>