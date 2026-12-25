<?php
// Owners confirm or decline a visit, renters cancel their own
require 'config/db.php';
if (!has_role('owner') && !has_role('renter')) {
    redirect('login.php');
}
$back = dashboard_url();
require_form($back);

$owner = has_role('owner');
$status = ($owner ? ['confirm' => 'confirmed', 'decline' => 'declined'] : ['cancel' => 'cancelled'])[post('action')] ?? null;
$visit = query("SELECT v.id FROM viewings v JOIN properties p ON p.id = v.property_id WHERE v.id = ? AND v.status IN ('pending', 'confirmed') AND " . ($owner ? 'p.owner_id' : 'v.renter_id') . ' = ?', 'ii', (int) post('id'), $_SESSION['id'])->fetch_assoc();
if (!$status || !$visit) {
    flash('That visit could not be changed.', 'danger');
    redirect($back);
}
query('UPDATE viewings SET status = ? WHERE id = ?', 'si', $status, $visit['id']);
flash("The visit is $status.");
redirect($back);
