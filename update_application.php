<?php
// An owner approves or rejects a rental application (buttons on dashboard_owner.php)
require_once 'config/db.php';
require_role('owner');
require_form('dashboard_owner.php');

$status = ['approve' => 'approved', 'reject' => 'rejected'][post('action')] ?? null;
$application = query(
    "SELECT ra.id, ra.property_id FROM rental_applications ra JOIN properties p ON p.id = ra.property_id
     WHERE ra.id = ? AND p.owner_id = ? AND ra.status = 'pending'",
    'ii', (int) post('application_id'), $_SESSION['id']
)->fetch_assoc();

if (!$status || !$application) {
    flash('That application could not be updated.', 'danger');
    redirect('dashboard_owner.php');
}

$conn->begin_transaction();
query("UPDATE rental_applications SET status = ? WHERE id = ?", 'si', $status, $application['id']);
if ($status === 'approved') {
    // The home is taken, so it leaves the public listings. The owner can list it again from "Edit".
    query("UPDATE properties SET status = 'occupied' WHERE id = ?", 'i', $application['property_id']);
}
$conn->commit();

flash($status === 'approved' ? 'Application approved. The property is now marked as occupied.' : 'Application rejected.');
redirect('dashboard_owner.php');
