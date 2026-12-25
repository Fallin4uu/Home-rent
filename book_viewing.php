<?php
// A renter asks to visit a home (form on property_details.php)
require 'config/db.php';
require_role('renter');
$id = (int) post('property_id');
$back = "property_details.php?id=$id";
require_form($back);

$home = query("SELECT id FROM properties WHERE id = ? AND status = 'listed'", 'i', $id)->fetch_assoc();
$day = DateTime::createFromFormat('!Y-m-d', post('day'));
$soon = new DateTime('today +1 day');
if (!$home) {
    flash('This home is no longer available.', 'danger');
    redirect('listings.php');
}
if (!$day || $day->format('Y-m-d') !== post('day') || $day < $soon || $day > new DateTime('today +60 days') || !in_array(post('time'), VISIT_TIMES, true)) {
    flash('Please choose a day in the next 60 days and one of the times.', 'danger');
    redirect($back);
}
if (count_of("SELECT COUNT(*) FROM viewings WHERE property_id = ? AND renter_id = ? AND status IN ('pending', 'confirmed') AND visit_at > NOW()", 'ii', $id, $_SESSION['id'])) {
    flash('You already have a visit planned for this home.', 'warning');
    redirect($back);
}
query('INSERT INTO viewings (property_id, renter_id, visit_at) VALUES (?, ?, ?)', 'iis', $id, $_SESSION['id'], post('day') . ' ' . post('time') . ':00');
flash('Your visit request was sent. The owner will confirm it.');
redirect('dashboard_renter.php');
