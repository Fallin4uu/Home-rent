<?php
// Deletes a property. Owners can delete their own; admins can delete any.
require_once 'config/db.php';

$is_admin = has_role('admin');
if (!$is_admin) {
    require_role('owner');
}
$back = $is_admin ? 'admin/manage_listings.php' : 'dashboard_owner.php';
require_form($back);

$property_id = (int) post('id');
$property = query("SELECT owner_id, image_url FROM properties WHERE id = ?", 'i', $property_id)->fetch_assoc();
if (!$property || (!$is_admin && (int) $property['owner_id'] !== (int) $_SESSION['id'])) {
    flash('That home could not be found.', 'danger');
    redirect($back);
}

// Remove everything that points at the property, then the property itself: all of it or none of it
$conn->begin_transaction();
$photos = photos(['id' => $property_id] + $property);
foreach (['viewings', 'property_images', 'messages', 'reviews', 'favorites', 'rental_applications', 'renter_ratings'] as $table) {
    query("DELETE FROM $table WHERE property_id = ?", 'i', $property_id);
}
query("DELETE FROM properties WHERE id = ?", 'i', $property_id);
$conn->commit();
array_map('delete_property_image', $photos);

flash('The home was deleted.');
redirect($back);
