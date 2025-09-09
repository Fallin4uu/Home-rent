<?php
include 'includes/header.php';

// Security: Ensure user is a logged-in owner
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'owner') {
    header("location: login.php");
    exit;
}

// 1. Validate property ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: dashboard_owner.php");
    exit;
}

$property_id = intval($_GET['id']);
$owner_id = $_SESSION['id'];
$errors = [];

// 2. Fetch current property data
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
$stmt->bind_param("ii", $property_id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    // Security: Property does not exist or does not belong to this owner
    header("location: dashboard_owner.php");
    exit;
}
$property = $result->fetch_assoc();
$current_image_url = $property['image_url'];

// 3. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // File Upload Handling (if a new image is provided)
    $image_url_to_update = $current_image_url;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // ... (Include the same file validation and upload logic from add_property.php) ...
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        if (in_array(strtolower($filetype), $allowed)) {
            $new_filename = uniqid('', true) . '.' . $filetype;
            $upload_dir = 'uploads/';
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                $image_url_to_update = $upload_dir . $new_filename;
                // Delete the old image if a new one is successfully uploaded
                if (!empty($current_image_url) && file_exists($current_image_url)) {
                    unlink($current_image_url);
                }
            }
        }
    }
    
    // 4. Update the database
    $sql = "UPDATE properties SET title = ?, address = ?, city = ?, price = ?, bedrooms = ?, bathrooms = ?, area_sqft = ?, description = ?, furnished = ?, amenities = ?, image_url = ? WHERE id = ? AND owner_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssiissssssii", 
            $_POST['title'], $_POST['address'], $_POST['city'], $_POST['price'], 
            $_POST['bedrooms'], $_POST['bathrooms'], $_POST['area_sqft'], $_POST['description'], 
            $_POST['furnished'], $_POST['amenities'], $image_url_to_update, $property_id, $owner_id
        );
        if ($stmt->execute()) {
            header("location: dashboard_owner.php");
            exit;
        } else {
            $errors[] = "Database update failed. Please try again.";
        }
    }
}
?>

<div class="container my-5">
    <h2>Edit Property</h2>
    <hr>
    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger"><p><?php echo $errors[0]; ?></p></div>
    <?php endif; ?>
    
    <form action="edit_property.php?id=<?php echo $property_id; ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Property Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($property['title']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="<?php echo htmlspecialchars($current_image_url); ?>" width="200" class="rounded mb-2">
            <br>
            <label for="image" class="form-label">Upload New Image (Optional)</label>
            <input type="file" name="image" id="image" class="form-control">
            <small class="form-text text-muted">Only upload a new image if you want to replace the current one.</small>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="5"><?php echo htmlspecialchars($property['description']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="dashboard_owner.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>