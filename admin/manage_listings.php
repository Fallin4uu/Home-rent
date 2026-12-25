<?php 
include 'admin_header.php'; 

// Fetch all properties with their owner's name
$sql = "SELECT p.*, u.name as owner_name FROM properties p JOIN users u ON p.owner_id = u.id ORDER BY p.created_at DESC";
$listings = $conn->query($sql);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Listings</h2>
    </div>
    
    <div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Owner</th>
                <th>Price</th>
                <th>Listed On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($listing = $listings->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo h((str_starts_with($listing['image_url'], 'uploads/') ? '../' : '') . $listing['image_url']); ?>" alt="" width="100" class="rounded"></td>
                    <td><?php echo htmlspecialchars($listing['title']); ?></td>
                    <td><?php echo htmlspecialchars($listing['owner_name']); ?></td>
                    <td>৳<?php echo number_format($listing['price']); ?>/mo</td>
                    <td><?php echo date('M j, Y', strtotime($listing['created_at'])); ?></td>
                    <td>
                        <a href="../property_details.php?id=<?php echo $listing['id']; ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                        <form action="../delete_property.php" method="POST" class="d-inline"
                            onsubmit="return confirm('ADMIN ACTION: permanently delete this listing with its applications, messages and reviews?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo $listing['id']; ?>">
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
