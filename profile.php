<?php
require 'config/db.php';
if (!logged_in()) {
    redirect('login.php');
}
$user = query('SELECT * FROM users WHERE id = ?', 'i', $_SESSION['id'])->fetch_assoc();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_form('profile.php');
    if (post('action') === 'password') {
        $new = (string) ($_POST['new_password'] ?? '');
        if (!password_verify((string) ($_POST['old_password'] ?? ''), $user['password'])) $errors[] = 'Your current password is not right.';
        if (strlen($new) < 8) $errors[] = 'Please use a password with at least 8 characters.';
        if (!$errors) {
            query('UPDATE users SET password = ? WHERE id = ?', 'si', password_hash($new, PASSWORD_DEFAULT), $user['id']);
            session_regenerate_id(true);
            flash('Your password was changed.');
            redirect('profile.php');
        }
    } else {
        $user['name'] = post('name');
        $user['phone'] = post('phone');
        if ($user['name'] === '' || mb_strlen($user['name']) > 100) $errors[] = 'Please enter your name.';
        if (!preg_match('/^\+?[\d\s-]{7,20}$/', $user['phone'])) $errors[] = 'Please enter a valid phone number.';
        if (!$errors) {
            query('UPDATE users SET name = ?, phone = ? WHERE id = ?', 'ssi', $user['name'], $user['phone'], $user['id']);
            flash('Your details were saved.');
            redirect('profile.php');
        }
    }
}
$rating = query('SELECT AVG(rating) AS average, COUNT(*) AS n FROM renter_ratings WHERE renter_id = ?', 'i', $user['id'])->fetch_assoc();
page_start('Profile');
page_head('Your profile', ucfirst($user['user_type']) . ' since ' . date('F Y', strtotime($user['created_at'])) . ($rating['n'] ? ', rated ' . number_format($rating['average'], 1) . ' of 5 by owners' : ''));
?>
<div class="band tight"><div class="in stack-y">
<?php show_errors($errors); ?>
<div class="split">
<form class="panel form" method="post"><h2>Your details</h2><?= csrf_field() ?>
<label class="f">Full name <input name="name" maxlength="100" autocomplete="name" value="<?= h($user['name']) ?>" required></label>
<label class="f">Phone <input type="tel" name="phone" maxlength="20" autocomplete="tel" value="<?= h($user['phone']) ?>" required></label>
<label class="f">Email <input value="<?= h($user['email']) ?>" disabled><small>Write to us if you need to change your email.</small></label>
<div><button class="btn act">Save details</button></div></form>
<form class="panel form" method="post"><h2>Password</h2><?= csrf_field() ?><input type="hidden" name="action" value="password">
<label class="f">Current password <input type="password" name="old_password" autocomplete="current-password" required></label>
<label class="f">New password <input type="password" name="new_password" minlength="8" autocomplete="new-password" required><small>At least 8 characters</small></label>
<div><button class="btn">Change password</button></div></form>
</div></div></div>
<?php page_end();
