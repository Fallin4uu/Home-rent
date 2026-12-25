<?php
include 'includes/header.php';

// =================================================================
// 1. SECURITY & INITIAL DATA FETCHING
// =================================================================

// Check if a valid property ID is provided in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container my-5'><div class='alert alert-danger'>Invalid Request: Property ID not found.</div></div>";
    include 'includes/footer.php';
    exit;
}
$property_id = intval($_GET['id']);

// Fetch the main property details and the owner's name using a JOIN
$sql = "SELECT p.*, u.name as owner_name FROM properties p JOIN users u ON p.owner_id = u.id WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();

// If no property is found with that ID, stop execution
if ($result->num_rows === 0) {
    echo "<div class='container my-5'><div class='alert alert-danger'>Sorry, this property could not be found.</div></div>";
    include 'includes/footer.php';
    exit;
}
$property = $result->fetch_assoc();

// Hidden properties are visible only to their owner and to admins
$is_owner = logged_in() && (int) $property['owner_id'] === (int) $_SESSION['id'];
if ($property['status'] === 'unlisted' && !$is_owner && !has_role('admin')) {
    echo "<div class='container my-5'><div class='alert alert-danger'>Sorry, this property could not be found.</div></div>";
    include 'includes/footer.php';
    exit;
}
$my_application = has_role('renter')
    ? query("SELECT status FROM rental_applications WHERE property_id = ? AND renter_id = ?", 'ii', $property_id, $_SESSION['id'])->fetch_assoc()
    : null;

// =================================================================
// 2. REVIEW SYSTEM LOGIC
// =================================================================

// Fetch all existing reviews for this property to display them
$review_sql = "SELECT r.*, u.name as renter_name FROM reviews r JOIN users u ON r.renter_id = u.id WHERE r.property_id = ? ORDER BY r.created_at DESC";
$review_stmt = $conn->prepare($review_sql);
$review_stmt->bind_param("i", $property_id);
$review_stmt->execute();
$reviews = $review_stmt->get_result();

// Determine if the current user has permission to leave a review
$can_review = false;
if (isset($_SESSION['loggedin']) && $_SESSION['user_type'] === 'renter') {
    $renter_id = $_SESSION['id'];

    // Condition 1: Does the renter have an APPROVED application for this property?
    $app_sql = "SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? AND status = 'approved'";
    $app_stmt = $conn->prepare($app_sql);
    $app_stmt->bind_param("ii", $property_id, $renter_id);
    $app_stmt->execute();
    $has_approved_app = $app_stmt->get_result()->num_rows > 0;

    // Condition 2: Have they NOT already left a review for this property?
    $rev_sql = "SELECT id FROM reviews WHERE property_id = ? AND renter_id = ?";
    $rev_stmt = $conn->prepare($rev_sql);
    $rev_stmt->bind_param("ii", $property_id, $renter_id);
    $rev_stmt->execute();
    $has_reviewed = $rev_stmt->get_result()->num_rows > 0;

    // If both conditions are met, they can leave a review
    if ($has_approved_app && !$has_reviewed) {
        $can_review = true;
    }
}

// START OF HTML DISPLAY
?>

<div class="container my-5">
    <!-- Property Header: Title, Address, Price -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold"><?php echo htmlspecialchars($property['title']); ?></h1>
            <p class="text-muted fs-5"><i class="bi bi-geo-alt-fill"></i>
                <?php echo htmlspecialchars($property['address'] . ', ' . $property['city']); ?></p>
        </div>
        <div class="col-md-4 text-md-end">
            <h2 class="price text-primary">৳<?php echo number_format($property['price']); ?>/mo</h2>
        </div>
    </div>

    <!-- Main Property Image -->
    <div class="row mb-4">
        <div class="col-12">

            <img src="<?php echo htmlspecialchars($property['image_url']); ?>" class="img-fluid rounded shadow-lg"
                alt="<?php echo htmlspecialchars($property['title']); ?>"
                style="width: 100%; height: 550px; object-fit: cover;">
        </div>
    </div>

    <!-- Two-Column Layout for Details and Actions -->
    <div class="row gx-4 gx-lg-5">
        <!-- Left Column: Details, Description, Reviews -->
        <div class="col-md-8">
            <h3 class="fw-semibold">Property Details</h3>
            <div class="features fs-5 mb-4">
                <span class="me-4"><i class="bi bi-rulers"></i> <?php echo $property['area_sqft']; ?> sqft</span>
                <span class="me-4"><i class="bi bi-door-open"></i> <?php echo $property['bedrooms']; ?> Bedrooms</span>
                <span class="me-4"><i class="bi bi-droplet"></i> <?php echo $property['bathrooms']; ?> Bathrooms</span>
                <span class="me-4"><i class="bi bi-lamp"></i> <?php echo h(ucfirst($property['furnished'])); ?></span>
            </div>
            <hr>

            <h4 class="fw-semibold mt-4">Description</h4>
            <p><?php echo nl2br(htmlspecialchars($property['description'] ?: 'No description provided.')); ?></p>
            <hr>

            <h4 class="fw-semibold mt-4">Amenities</h4>
            <p><?php echo htmlspecialchars($property['amenities'] ?: 'No amenities listed.'); ?></p>
            <hr>

            <!-- Display Existing Reviews -->
            <h3 class="fw-semibold mt-4 mb-3">Reviews from Tenants</h3>
            <?php if ($reviews->num_rows > 0): ?>
                <?php while ($review = $reviews->fetch_assoc()): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <strong class="card-title"><?php echo htmlspecialchars($review['renter_name']); ?></strong>
                                <div class="text-warning">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i class="bi <?php echo $i < $review['rating'] ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="card-text mt-2"><?php echo htmlspecialchars($review['review_text']); ?></p>
                            <small class="text-muted">Reviewed on
                                <?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No reviews yet for this property. Be the first to leave one!</p>
            <?php endif; ?>

            <!-- Show "Leave a Review" Form only if user is eligible -->
            <?php if ($can_review): ?>
                <hr class="my-4">
                <div class="card bg-light border-primary">
                    <div class="card-body">
                        <h4 class="card-title">Leave a Review</h4>
                        <form action="submit_review.php" method="POST">
<?php echo csrf_field(); ?>
                            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Your Rating</label>
                                <select name="rating" id="rating" class="form-select" required>
                                    <option value="" disabled selected>Select a rating...</option>
                                    <option value="5">★★★★★ (Excellent)</option>
                                    <option value="4">★★★★☆ (Great)</option>
                                    <option value="3">★★★☆☆ (Good)</option>
                                    <option value="2">★★☆☆☆ (Fair)</option>
                                    <option value="1">★☆☆☆☆ (Poor)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="review_text" class="form-label">Your Experience</label>
                                <textarea name="review_text" id="review_text" class="form-control" rows="4"
                                    placeholder="Share your experience with this property..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Apply Now Card -->
        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body text-center">
                    <h5 class="card-title">Interested in this property?</h5>
                    <p><strong>Owner:</strong> <?php echo htmlspecialchars($property['owner_name']); ?></p>

                    <?php if ($my_application): ?>
                        <div class="alert alert-info">Your application is <strong><?php echo h($my_application['status']); ?></strong>.</div>
                    <?php elseif ($property['status'] !== 'listed'): ?>
                        <div class="alert alert-warning">This property is not available right now.</div>
                    <?php elseif (has_role('renter')): ?>
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#applyModal">
                            Apply Now
                        </button>
                    <?php elseif (logged_in()): ?>
                        <div class="alert alert-light"><?php echo $is_owner ? 'This is your property.' : 'Only renter accounts can apply.'; ?></div>
                    <?php else: ?>
                        <div class="alert alert-info">Please <a href="login.php">login as a renter</a> to apply.</div>
                    <?php endif; ?>

                    <?php if (has_role('renter')): ?>
                        <hr>
                        <form action="send_message.php" method="POST" class="text-start">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                            <input type="hidden" name="receiver_id" value="<?php echo $property['owner_id']; ?>">
                            <label for="owner_message" class="form-label">Ask the owner a question</label>
                            <textarea name="message" id="owner_message" class="form-control mb-2" rows="3" required></textarea>
                            <button type="submit" class="btn btn-outline-primary w-100">Send Message</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Application Modal (remains at the end of the file) -->
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Apply for: <?php echo htmlspecialchars($property['title']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="submit_application.php" method="POST">
<?php echo csrf_field(); ?>
                <div class="modal-body">
                    <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                    <div class="mb-3">
                        <label for="message" class="form-label">Message to the Owner</label>
                        <textarea name="message" id="message" class="form-control" rows="5"
                            placeholder="Introduce yourself and explain why you're a great fit for this property."
                            required></textarea>
                    </div>
                    <p class="form-text">Submitting this application will share your profile with the property owner.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>