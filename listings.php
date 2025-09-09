<?php
include 'includes/header.php';

// Pagination setup
$limit = 8; // Properties per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search and filter logic (from GET parameters)
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$bedrooms = isset($_GET['bedrooms']) ? (int) $_GET['bedrooms'] : 0;
$bathrooms = isset($_GET['bathrooms']) ? (int) $_GET['bathrooms'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (int) $_GET['max_price'] : 0;

$params = [];
$types = '';
$conditions = [];
$sql_base = "FROM properties WHERE 1=1";

// Build query conditions based on filters
if (!empty($location)) {
    $conditions[] = "city LIKE ?";
    $params[] = "%" . $location . "%";
    $types .= 's';
}
if ($bedrooms > 0) {
    $conditions[] = "bedrooms >= ?";
    $params[] = $bedrooms;
    $types .= 'i';
}
if ($bathrooms > 0) {
    $conditions[] = "bathrooms >= ?";
    $params[] = $bathrooms;
    $types .= 'i';
}
if ($max_price > 0) {
    $conditions[] = "price <= ?";
    $params[] = $max_price;
    $types .= 'i';
}

if (!empty($conditions)) {
    $sql_base .= " AND " . implode(" AND ", $conditions);
}

// Get total count for pagination
$sql_count = "SELECT COUNT(*) as total " . $sql_base;
$stmt_count = $conn->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_results = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_results / $limit);

// Get properties for the current page
$sql_properties = "SELECT * " . $sql_base . " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$types .= 'i';
$params[] = $offset;
$types .= 'i';

$stmt_properties = $conn->prepare($sql_properties);
if (!empty($params)) {
    $stmt_properties->bind_param($types, ...$params);
}
$stmt_properties->execute();
$result = $stmt_properties->get_result();

?>

<div class="container my-5">
    <h1 class="mb-4">All Listings</h1>

    <div class="card card-body mb-5 shadow-sm">
        <form action="listings.php" method="GET" class="row g-3 align-items-center">
            <div class="col-md-3">
                <input type="search" name="location" placeholder="Enter City (e.g., Dhaka)" class="form-control"
                    value="<?php echo htmlspecialchars($location); ?>">
            </div>
            <div class="col-md-2">
                <select name="bedrooms" class="form-select">
                    <option value="">Any Beds</option>
                    <option value="1" <?php if ($bedrooms == 1)
                        echo 'selected'; ?>>1+</option>
                    <option value="2" <?php if ($bedrooms == 2)
                        echo 'selected'; ?>>2+</option>
                    <option value="3" <?php if ($bedrooms == 3)
                        echo 'selected'; ?>>3+</option>
                    <option value="4" <?php if ($bedrooms == 4)
                        echo 'selected'; ?>>4+</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="bathrooms" class="form-select">
                    <option value="">Any Baths</option>
                    <option value="1" <?php if ($bathrooms == 1)
                        echo 'selected'; ?>>1+</option>
                    <option value="2" <?php if ($bathrooms == 2)
                        echo 'selected'; ?>>2+</option>
                    <option value="3" <?php if ($bathrooms == 3)
                        echo 'selected'; ?>>3+</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="max_price" placeholder="Max Price (BDT)" class="form-control"
                    value="<?php echo htmlspecialchars($max_price > 0 ? $max_price : ''); ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="listing-card">
                        <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p class="card-text text-muted"><i class="bi bi-geo-alt-fill"></i>
                                <?php echo htmlspecialchars($row['address']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="price mb-0">৳<?php echo number_format($row['price']); ?>/mo</p>
                                <a href="property_details.php?id=<?php echo $row['id']; ?>"
                                    class="btn btn-sm btn-outline-primary">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">No properties found matching your criteria.</div>
            </div>
        <?php endif; ?>
    </div>

    <nav aria-label="Page navigation" class="mt-5">
        <ul class="pagination justify-content-center">
            <?php if ($total_pages > 1): ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page)
                        echo 'active'; ?>">
                        <a class="page-link"
                            href="listings.php?page=<?php echo $i; ?>&location=<?php echo urlencode($location); ?>&bedrooms=<?php echo $bedrooms; ?>&bathrooms=<?php echo $bathrooms; ?>&max_price=<?php echo $max_price; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<?php include 'includes/footer.php'; ?>