<?php include 'admin_header.php'; 

// Fetch stats for the dashboard
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_type != 'admin'")->fetch_assoc()['count'];
$total_properties = $conn->query("SELECT COUNT(*) as count FROM properties")->fetch_assoc()['count'];
$unread_messages = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE is_read = 0")->fetch_assoc()['count'];
?>

<div class="container my-5">
    <h1>Admin Dashboard</h1>
    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text fs-1"><?php echo $total_users; ?></p>
                    <a href="manage_users.php" class="btn btn-primary">Manage</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Properties</h5>
                    <p class="card-text fs-1"><?php echo $total_properties; ?></p>
                    <a href="manage_listings.php" class="btn btn-primary">Manage</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Unread Messages</h5>
                    <p class="card-text fs-1"><?php echo $unread_messages; ?></p>
                    <a href="contact_messages.php" class="btn btn-primary">Read</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
