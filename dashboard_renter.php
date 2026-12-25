<?php
include 'includes/header.php';

// Security: Ensure user is a logged-in renter
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'renter') {
    header("location: login.php");
    exit;
}

$renter_id = $_SESSION['id'];

// --- DYNAMIC DATA FETCHING ---
// 1. Fetch submitted applications
$sql_applications = "
    SELECT ra.status, ra.created_at, p.id as property_id, p.title as property_title, p.image_url
    FROM rental_applications ra
    JOIN properties p ON ra.property_id = p.id
    WHERE ra.renter_id = ?
    ORDER BY ra.created_at DESC
";
$stmt_applications = $conn->prepare($sql_applications);
$stmt_applications->bind_param("i", $renter_id);
$stmt_applications->execute();
$applications = $stmt_applications->get_result();

// 2. Fetch favorited properties
$sql_favorites = "SELECT p.* FROM favorites f JOIN properties p ON f.property_id = p.id WHERE f.user_id = ?";
$stmt_favorites = $conn->prepare($sql_favorites);
$stmt_favorites->bind_param("i", $renter_id);
$stmt_favorites->execute();
$favorites = $stmt_favorites->get_result();

?>

<div class="container my-5">
    <h1>Renter Dashboard</h1>

    <h3 class="mt-4 mb-3">My Rental Applications</h3>
    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <?php if ($applications->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Property</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $applications->fetch_assoc()):
                                $status_badge = 'secondary';
                                if ($app['status'] == 'approved')
                                    $status_badge = 'success';
                                if ($app['status'] == 'rejected')
                                    $status_badge = 'danger';
                                ?>
                                <tr>
                                    <td>
                                        <a href="property_details.php?id=<?php echo $app['property_id']; ?>"
                                            class="text-decoration-none text-dark d-flex align-items-center">
                                            <img src="<?php echo htmlspecialchars($app['image_url']); ?>" width="80"
                                                class="rounded me-3">
                                            <strong><?php echo htmlspecialchars($app['property_title']); ?></strong>
                                        </a>
                                    </td>
                                    <td><?php echo date('F j, Y', strtotime($app['created_at'])); ?></td>
                                    <td><span
                                            class="badge bg-<?php echo $status_badge; ?> fs-6"><?php echo ucfirst($app['status']); ?></span>
                                        <?php if ($app['status'] == 'approved'): ?>
                                            <a class="btn btn-sm btn-link" href="property_details.php?id=<?php echo $app['property_id']; ?>">Write a review</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted mb-0">You have not submitted any applications yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <h3 class="mt-5 mb-3">My Favorite Properties</h3>
    <?php if ($favorites->num_rows > 0): ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php while ($property = $favorites->fetch_assoc()): ?>
                <div class="col">
                    <div class="listing-card">
                        <img src="<?php echo htmlspecialchars($property['image_url']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($property['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($property['title']); ?></h5>
                            <a href="property_details.php?id=<?php echo $property['id']; ?>"
                                class="btn btn-sm btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">You have not saved any favorite properties yet.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>