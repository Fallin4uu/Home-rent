<?php
include 'includes/header.php';
require_role('owner');

$property_id = (int) ($_GET['id'] ?? 0);
$errors = [];

// Owners can edit only their own properties
$property = query("SELECT * FROM properties WHERE id = ? AND owner_id = ?", 'ii', $property_id, $_SESSION['id'])->fetch_assoc();
if (!$property) {
    redirect('dashboard_owner.php');
}
$current_image_url = $property['image_url'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    [$property, $errors] = read_property_form();
    if (!csrf_ok()) {
        $errors = ['Your session expired. Please try again.'];
    }
    $new_image_url = '';
    if (!$errors) {
        [$new_image_url, $image_error] = save_property_image('image');
        if ($image_error) {
            $errors[] = $image_error;
        }
    }
    if (!$errors) {
        query(
            "UPDATE properties SET title = ?, address = ?, city = ?, price = ?, bedrooms = ?, bathrooms = ?, area_sqft = ?, description = ?, furnished = ?, amenities = ?, status = ?, image_url = ? WHERE id = ? AND owner_id = ?",
            'sssdiiisssssii',
            $property['title'], $property['address'], $property['city'], $property['price'],
            $property['bedrooms'], $property['bathrooms'], $property['area_sqft'], $property['description'],
            $property['furnished'], $property['amenities'], $property['status'], $new_image_url ?: $current_image_url,
            $property_id, $_SESSION['id']
        );
        if ($new_image_url) {
            delete_property_image($current_image_url);
        }
        flash('Your changes were saved.');
        redirect('dashboard_owner.php');
    }
}
?>

<div class="container my-5">
    <h2>Edit Property</h2>
    <hr>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p class="mb-0"><?php echo h($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="edit_property.php?id=<?php echo $property_id; ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php include 'includes/property_form.php'; ?>
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="<?php echo h($current_image_url); ?>" width="200" class="rounded mb-2" alt="Current photo">
            <br>
            <label for="image" class="form-label">Upload New Image (Optional)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/gif">
            <small class="form-text text-muted">Only upload a new image if you want to replace the current one.</small>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="dashboard_owner.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
