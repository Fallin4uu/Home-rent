<?php
require_once __DIR__ . '/../config/db.php'; // Correct path to db.php

// Security: Ensure user is a logged-in admin
if (!has_role('admin')) {
    redirect('../login.php'); // Redirect to main login page
}
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HomeRent Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">HomeRent Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php foreach (['index.php' => 'Dashboard', 'manage_users.php' => 'Manage Users', 'manage_listings.php' => 'Manage Listings', 'contact_messages.php' => 'Contact Messages'] as $page => $label): ?>
                    <li class="nav-item"><a class="nav-link<?php echo $page === $current_page ? ' active' : ''; ?>" href="<?php echo $page; ?>"><?php echo $label; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="../index.php">View Site</a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<?php show_flash(); ?>
