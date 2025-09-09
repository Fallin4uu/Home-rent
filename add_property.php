<?php
include 'includes/header.php';

// Security: Ensure user is a logged-in owner
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'owner') {
    header("location: login.php");
    exit;
}

$owner_id = $_SESSION['id'];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation
    $title = trim($_POST['title']);
    // ... add validation for all other fields ...

    // File Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $new_filename = uniqid('', true) . '.' . $filetype;
            $upload_dir = 'uploads/';
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                $image_url = $upload_dir . $new_filename;
            } else {
                $errors[] = "Failed to move uploaded file.";
            }
        } else {
            $errors[] = "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
        }
    } else {
        $errors[] = "An image is required.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO properties (owner_id, title, address, city, price, bedrooms, bathrooms, area_sqft, description, furnished, amenities, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("isssiiiiisss", 
                $owner_id, $_POST['title'], $_POST['address'], $_POST['city'], $_POST['price'], 
                $_POST['bedrooms'], $_POST['bathrooms'], $_POST['area_sqft'], $_POST['description'], 
                $_POST['furnished'], $_POST['amenities'], $image_url
            );
            if ($stmt->execute()) {
                header("location: dashboard_owner.php");
                exit;
            } else {
                $errors[] = "Database error. Please try again.";
            }
        }
    }
}
?>

<div class="container my-5">
    <h2>Add New Property</h2>
    <hr>
    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form action="add_property.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Property Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Property Image</label>
            <input type="file" name="image" id="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Property</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>