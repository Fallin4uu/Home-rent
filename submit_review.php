<?php
require_once 'config/db.php';
require_role('renter');

$property_id = (int) post('property_id');
$back = "property_details.php?id=$property_id";
require_form('dashboard_renter.php');

$rating = (int) post('rating');
$review_text = post('review_text');

// Only renters with an approved application can review, and only once
$approved = query("SELECT id FROM rental_applications WHERE property_id = ? AND renter_id = ? AND status = 'approved'", 'ii', $property_id, $_SESSION['id'])->num_rows > 0;
$reviewed = query("SELECT id FROM reviews WHERE property_id = ? AND renter_id = ?", 'ii', $property_id, $_SESSION['id'])->num_rows > 0;
if (!$approved || $reviewed || $rating < 1 || $rating > 5 || $review_text === '') {
    flash('That review could not be saved.', 'danger');
    redirect($back);
}

query("INSERT INTO reviews (property_id, renter_id, rating, review_text) VALUES (?, ?, ?, ?)", 'iiis', $property_id, $_SESSION['id'], $rating, $review_text);
flash('Thank you for your review!');
redirect($back);
