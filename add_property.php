<?php
require 'config/db.php';
require_role('owner');
$property = $photos = $errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$property, $errors] = read_property_form();
    if (!csrf_ok()) {
        $errors = ['Your session expired, or the photos were too large together. Please try again.'];
    }
    if (!$errors) {
        [$paths, $error] = save_photos('images', 8);
        if (!$paths) {
            $errors[] = $error ?: 'Please add at least one photo.';
        }
    }
    if (!$errors) {
        query("INSERT INTO properties (owner_id, title, address, city, price, bedrooms, bathrooms, area_sqft, description, furnished, amenities, status, available_from, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", 'isssdiiissssss',
            $_SESSION['id'], $property['title'], $property['address'], $property['city'], $property['price'], $property['bedrooms'], $property['bathrooms'], $property['area_sqft'],
            $property['description'], $property['furnished'], $property['amenities'], $property['status'], $property['available_from'], $paths[0]);
        $id = $conn->insert_id;
        foreach ($paths as $path) {
            query('INSERT INTO property_images (property_id, url) VALUES (?, ?)', 'is', $id, $path);
        }
        flash('Your home is listed.');
        redirect("property_details.php?id=$id");
    }
}
page_start('Add a home');
page_head('Add a home');
?>
<form class="band tight" method="post" enctype="multipart/form-data"><div class="in stack-y">
<?php show_errors($errors); ?>
<div class="split edit"><?php include 'includes/property_form.php'; ?></div>
<div class="row"><button class="btn act">List this home</button><a class="btn line" href="dashboard_owner.php">Cancel</a></div>
</div></form>
<?php page_end();
