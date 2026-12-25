<?php
require_once 'config/db.php';

// Sanitize and retrieve POST data
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$bedrooms = isset($_POST['bedrooms']) ? (int)$_POST['bedrooms'] : 0;
$bathrooms = isset($_POST['bathrooms']) ? (int)$_POST['bathrooms'] : 0;
$max_price = isset($_POST['max_price']) && is_numeric($_POST['max_price']) ? (int)$_POST['max_price'] : 0;

$params = [];
$types = '';
$conditions = [];

$sql = "SELECT * FROM properties WHERE status = 'listed'";

if (!empty($location)) {
    $conditions[] = "(city LIKE ? OR address LIKE ?)";
    array_push($params, "%$location%", "%$location%");
    $types .= 'ss';
}

if ($bedrooms > 0) {
    if ($bedrooms == 4) { // Handle "4+" case
        $conditions[] = "bedrooms >= ?";
    } else {
        $conditions[] = "bedrooms = ?";
    }
    $params[] = $bedrooms;
    $types .= 'i';
}

if ($bathrooms > 0) {
    if ($bathrooms == 3) { // Handle "3+" case
        $conditions[] = "bathrooms >= ?";
    } else {
        $conditions[] = "bathrooms = ?";
    }
    $params[] = $bathrooms;
    $types .= 'i';
}

if ($max_price > 0) {
    $conditions[] = "price <= ?";
    $params[] = $max_price;
    $types .= 'i';
}

if (!empty($conditions)) {
    $sql .= " AND " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$output = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $output .= property_card($row);
    }
} else {
    $output = "<div class='col-12'><div class='alert alert-warning text-center'>No properties found matching your criteria.</div></div>";
}

echo $output;
$stmt->close();
$conn->close();
