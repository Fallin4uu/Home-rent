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
                    <td><img src="../<?php echo htmlspecialchars($listing['image_url']); ?>" width="100" class="rounded"></td>
                    <td><?php echo htmlspecialchars($listing['title']); ?></td>
                    <td><?php echo htmlspecialchars($listing['owner_name']); ?></td>
                    <td>৳<?php echo number_format($listing['price']); ?>/mo</td>
                    <td><?php echo date('M j, Y', strtotime($listing['created_at'])); ?></td>
                    <td>
                        <a href="../property_details.php?id=<?php echo $listing['id']; ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                        <a href="../delete_property.php?id=<?php echo $listing['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ADMIN ACTION: Are you sure you want to permanently delete this listing? This cannot be undone.');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>