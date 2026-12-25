<?php
require_once 'config/db.php';
require_role('renter');

$property_id = (int) post('property_id');
$message = post('message');
$back = "property_details.php?id=$property_id";
require_form($back);

// The owner comes from the database, never from the form
$property = query("SELECT owner_id FROM properties WHERE id = ? AND status = 'listed'", 'i', $property_id)->fetch_assoc();
if (!$property) {
    flash('This property is no longer available.', 'danger');
    redirect('listings.php');
}
if ($message === '') {
    flash('Please write a short message to the owner.', 'danger');
    redirect($back);
}
if (query("SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ?", 'ii', $property_id, $_SESSION['id'])->num_rows > 0) {
    flash('You have already applied for this property.', 'warning');
    redirect($back);
}

query("INSERT INTO rental_applications (property_id, renter_id, owner_id, message) VALUES (?, ?, ?, ?)", 'iiis', $property_id, $_SESSION['id'], $property['owner_id'], $message);
flash('Your application was sent to the owner.');
redirect('dashboard_renter.php');
