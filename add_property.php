<?php
include 'includes/header.php';
require_role('owner');

$property = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    [$property, $errors] = read_property_form();
    if (!csrf_ok()) {
        $errors = ['Your session expired. Please try again.'];
    }
    if (!$errors) {
        [$image_url, $image_error] = save_property_image('image');
        if ($image_url === '') {
            $errors[] = $image_error ?: 'An image is required.';
        }
    }
    if (!$errors) {
        query(
            "INSERT INTO properties (owner_id, title, address, city, price, bedrooms, bathrooms, area_sqft, description, furnished, amenities, status, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            'isssdiiisssss',
            $_SESSION['id'], $property['title'], $property['address'], $property['city'], $property['price'],
            $property['bedrooms'], $property['bathrooms'], $property['area_sqft'], $property['description'],
            $property['furnished'], $property['amenities'], $property['status'], $image_url
        );
        flash('Your property was added.');
        redirect('dashboard_owner.php');
    }
}
?>

<div class="container my-5">
    <h2>Add New Property</h2>
    <hr>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p class="mb-0"><?php echo h($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form action="add_property.php" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php include 'includes/property_form.php'; ?>
        <div class="mb-3">
            <label for="image" class="form-label">Property Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/gif" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Property</button>
        <a href="dashboard_owner.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
