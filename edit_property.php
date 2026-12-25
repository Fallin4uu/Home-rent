<?php
require 'config/db.php';
require_role('owner');
$id = (int) ($_GET['id'] ?? 0);

// Owners can edit only their own homes
$property = query('SELECT * FROM properties WHERE id = ? AND owner_id = ?', 'ii', $id, $_SESSION['id'])->fetch_assoc();
if (!$property) {
    redirect('dashboard_owner.php');
}
$photos = photos($property);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$property, $errors] = read_property_form();
    if (!csrf_ok()) {
        $errors = ['Your session expired, or the photos were too large together. Please try again.'];
    }
    $remove = array_intersect_key($photos, array_flip(array_map('intval', (array) ($_POST['remove'] ?? []))));
    $keep = array_diff_key($photos, $remove);
    if (!$errors) {
        [$added, $error] = save_photos('images', 8 - count($keep));
        if ($error) {
            $errors[] = $error;
        } elseif (!$keep && !$added) {
            $errors[] = 'Please keep or add at least one photo.';
        }
    }
    if (!$errors) {
        $cover = $keep[(int) post('cover')] ?? reset($keep) ?: $added[0];
        $conn->begin_transaction();
        query("UPDATE properties SET title = ?, address = ?, city = ?, price = ?, bedrooms = ?, bathrooms = ?, area_sqft = ?, description = ?, furnished = ?, amenities = ?, status = ?, available_from = ?, image_url = ? WHERE id = ? AND owner_id = ?", 'sssdiiissssssii',
            $property['title'], $property['address'], $property['city'], $property['price'], $property['bedrooms'], $property['bathrooms'], $property['area_sqft'],
            $property['description'], $property['furnished'], $property['amenities'], $property['status'], $property['available_from'], $cover, $id, $_SESSION['id']);
        query('DELETE FROM property_images WHERE property_id = ?', 'i', $id);
        foreach ([...$keep, ...$added] as $path) {
            query('INSERT INTO property_images (property_id, url) VALUES (?, ?)', 'is', $id, $path);
        }
        $conn->commit();
        array_map('delete_property_image', $remove);
        flash('Your changes were saved.');
        redirect("property_details.php?id=$id");
    }
}
page_start('Edit home');
page_head('Edit ' . ($property['title'] ?: 'home'));
?>
<form class="band tight" method="post" enctype="multipart/form-data"><div class="in stack-y">
<?php show_errors($errors); ?>
<div class="split edit"><?php include 'includes/property_form.php'; ?></div>
<div class="row"><button class="btn act">Save changes</button><a class="btn line" href="property_details.php?id=<?= $id ?>">Cancel</a></div>
</div></form>
<?php page_end();
