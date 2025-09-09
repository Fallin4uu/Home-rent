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

$sql = "SELECT * FROM properties WHERE 1=1";

if (!empty($location)) {
    $conditions[] = "city LIKE ?";
    $params[] = "%" . $location . "%";
    $types .= 's';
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

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$output = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // This is the same HTML card output as before
        $output .= '
          <div class="col">
            <div class="listing-card">
              <img src="' . htmlspecialchars($row['image_url']) . '" class="card-img-top" alt="' . htmlspecialchars($row['title']) . '">
              <button class="btn btn-light btn-favorite" data-property-id="' . $row['id'] . '" style="position: absolute; top: 10px; right: 10px;">
                <i class="bi bi-heart"></i>
                </button>
              <div class="card-body">
                <h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>
                <p class="card-text text-muted"><i class="bi bi-geo-alt-fill"></i> ' . htmlspecialchars($row['address']) . '</p>
                <div class="d-flex justify-content-between align-items-center">
                  <p class="price mb-0">৳' . number_format($row['price']) . '/mo</p>
                  <a href="property_details.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-primary">Details</a>
                </div>
                <hr>
                <div class="features">
                  <span><i class="bi bi-heptagon-fill"></i> ' . $row['bedrooms'] . ' Beds</span>
                  <span><i class="bi bi-heptagon-fill"></i> ' . $row['bathrooms'] . ' Baths</span>
                  <span><i class="bi bi-heptagon-fill"></i> ' . $row['area_sqft'] . ' sqft</span>
                </div>
              </div>
            </div>
          </div>';
    }
} else {
    $output = "<div class='col-12'><div class='alert alert-warning text-center'>No properties found matching your criteria.</div></div>";
}

echo $output;
$stmt->close();
$conn->close();
