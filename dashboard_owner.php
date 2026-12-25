<?php
include 'includes/header.php';

// Security: Ensure user is a logged-in owner
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'owner') {
    header("location: login.php");
    exit;
}

$owner_id = $_SESSION['id'];

// --- DYNAMIC DATA FETCHING ---
// 1. Stats
$total_properties = $conn->query("SELECT COUNT(*) as count FROM properties WHERE owner_id = $owner_id")->fetch_assoc()['count'];
$pending_applications = $conn->query("SELECT COUNT(*) as count FROM rental_applications WHERE owner_id = $owner_id AND status = 'pending'")->fetch_assoc()['count'];
$unread_messages = $conn->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = $owner_id AND is_read = 0")->fetch_assoc()['count'];

// Fetch All Recent Applications (Pending and Approved)
$sql_applications = "
    SELECT 
        ra.*, 
        p.title as property_title, 
        u.name as renter_name,
        u.email as renter_email,
        u.phone as renter_phone,
        (SELECT AVG(rating) FROM renter_ratings WHERE renter_id = ra.renter_id) as renter_average,
        rr.rating as existing_rating
    FROM rental_applications ra
    JOIN properties p ON ra.property_id = p.id
    JOIN users u ON ra.renter_id = u.id
    LEFT JOIN renter_ratings rr ON rr.renter_id = ra.renter_id AND rr.property_id = ra.property_id AND rr.owner_id = ra.owner_id
    WHERE ra.owner_id = ?
    ORDER BY ra.status = 'pending' DESC, ra.created_at DESC
    LIMIT 50
";
$stmt_applications = $conn->prepare($sql_applications);
$stmt_applications->bind_param("i", $owner_id);
$stmt_applications->execute();
$applications = $stmt_applications->get_result();

// 3. Fetch all properties
$sql_properties = "SELECT * FROM properties WHERE owner_id = ? ORDER BY created_at DESC";
$stmt_properties = $conn->prepare($sql_properties);
$stmt_properties->bind_param("i", $owner_id);
$stmt_properties->execute();
$properties = $stmt_properties->get_result();
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Owner Dashboard</h1>
        <a href="add_property.php" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle-fill me-2"></i>Add New Property
        </a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card text-center p-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-building me-2"></i>Total Properties</h5>
                    <p class="card-text display-4 fw-bold"><?php echo $total_properties; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-file-earmark-text me-2"></i>Pending Applications</h5>
                    <p class="card-text display-4 fw-bold text-warning"><?php echo $pending_applications; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-envelope-exclamation me-2"></i>Unread Messages</h5>
                    <p class="card-text display-4 fw-bold text-danger"><?php echo $unread_messages; ?></p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mb-3">Rental Applications</h3>
    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <?php if ($applications->num_rows > 0): ?>
                <ul class="list-group list-group-flush">
                    <?php while ($app = $applications->fetch_assoc()):
                        // Determine status badge color
                        $status_badge = 'secondary';
                        if ($app['status'] == 'approved')
                            $status_badge = 'success';
                        if ($app['status'] == 'rejected')
                            $status_badge = 'danger';
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?php echo h($app['renter_name']); ?></strong> applied for
                                <a href="property_details.php?id=<?php echo $app['property_id']; ?>"><?php echo h($app['property_title']); ?></a>
                                <span class="badge bg-<?php echo $status_badge; ?>"><?php echo $app['status']; ?></span>
                                <div class="text-muted small">
                                    <a href="mailto:<?php echo h($app['renter_email']); ?>"><?php echo h($app['renter_email']); ?></a>,
                                    <?php echo h($app['renter_phone']); ?>
                                    <?php if ($app['renter_average']): ?>, rated <?php echo number_format($app['renter_average'], 1); ?> of 5 by owners<?php endif; ?>
                                </div>
                                <?php if ($app['message']): ?><div class="mt-1"><?php echo nl2br(h($app['message'])); ?></div><?php endif; ?>
                            </div>
                            <div>
                                <?php if ($app['status'] == 'pending'): ?>
                                    <form action="update_application.php" method="POST" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                        <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                                        <button name="action" value="reject" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                <?php endif; ?>
                                <a class="btn btn-sm btn-link" href="message.php?property_id=<?php echo $app['property_id']; ?>&amp;user_id=<?php echo $app['renter_id']; ?>">Message</a>
                                <?php if ($app['status'] == 'approved'): ?>
                                    <?php if ($app['existing_rating']): ?>
                                        <span class="text-warning">Rated:
                                            <?php echo str_repeat('★', $app['existing_rating']) . str_repeat('☆', 5 - $app['existing_rating']); ?></span>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                            data-bs-target="#rateRenterModal-<?php echo $app['id']; ?>">
                                            Rate Renter
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </li>

                        <div class="modal fade" id="rateRenterModal-<?php echo $app['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Rate <?php echo htmlspecialchars($app['renter_name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="submit_renter_rating.php" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <p>Rate your experience with this renter for their tenancy at
                                                <strong><?php echo htmlspecialchars($app['property_title']); ?></strong>.</p>
                                            <input type="hidden" name="renter_id" value="<?php echo $app['renter_id']; ?>">
                                            <input type="hidden" name="property_id" value="<?php echo $app['property_id']; ?>">
                                            <label for="rating-<?php echo $app['id']; ?>" class="form-label">Rating</label>
                                            <select name="rating" id="rating-<?php echo $app['id']; ?>" class="form-select"
                                                required>
                                                <option value="">Select a rating</option>
                                                <option value="5">★★★★★ (Excellent)</option>
                                                <option value="4">★★★★☆ (Great)</option>
                                                <option value="3">★★★☆☆ (Good)</option>
                                                <option value="2">★★☆☆☆ (Fair)</option>
                                                <option value="1">★☆☆☆☆ (Poor)</option>
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Submit Rating</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p class="text-center text-muted mb-0">No applications yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <h3 class="mb-3">My Properties</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if ($properties->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Property</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($property = $properties->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo htmlspecialchars($property['image_url']); ?>" width="80"
                                                class="rounded me-3">
                                            <strong><?php echo htmlspecialchars($property['title']); ?></strong>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-<?php echo ['listed' => 'success', 'occupied' => 'primary'][$property['status']] ?? 'secondary'; ?>"><?php echo ucfirst($property['status']); ?></span></td>
                                    <td>৳<?php echo number_format($property['price']); ?>/mo</td>
                                    <td>
                                        <a href="property_details.php?id=<?php echo $property['id']; ?>"
                                            class="btn btn-sm btn-info" title="View"><i class="bi bi-eye-fill"></i></a>
                                        <a href="edit_property.php?id=<?php echo $property['id']; ?>"
                                            class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                        <form action="delete_property.php" method="POST" class="d-inline"
                                            onsubmit="return confirm('Delete this property with its applications, messages and reviews? This cannot be undone.');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo $property['id']; ?>">
                                            <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">You have not added any properties yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>