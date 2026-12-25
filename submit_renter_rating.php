<?php
require_once 'config/db.php';
require_role('owner');
require_form('dashboard_owner.php');

$renter_id = (int) post('renter_id');
$property_id = (int) post('property_id');
$rating = (int) post('rating');

// The owner can rate only a renter whose application for this property they approved
$allowed = query(
    "SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? AND owner_id = ? AND status = 'approved'",
    'iii', $property_id, $renter_id, $_SESSION['id']
)->num_rows > 0;
if (!$allowed || $rating < 1 || $rating > 5) {
    flash('That rating could not be saved.', 'danger');
    redirect('dashboard_owner.php');
}

query(
    "INSERT INTO renter_ratings (renter_id, owner_id, property_id, rating) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating)",
    'iiii', $renter_id, $_SESSION['id'], $property_id, $rating
);
flash('Thank you, your rating was saved.');
redirect('dashboard_owner.php');
