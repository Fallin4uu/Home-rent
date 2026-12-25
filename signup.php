<?php
require 'config/db.php';
if (logged_in()) {
    redirect(dashboard_url());
}
$fields = ['name' => '', 'email' => '', 'phone' => '', 'nid' => '', 'user_type' => ($_GET['as'] ?? '') === 'owner' ? 'owner' : 'renter'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $name => $_) {
        $fields[$name] = post($name);
    }
    $password = (string) ($_POST['password'] ?? '');
    if (!csrf_ok()) $errors[] = 'Your session expired. Please try again.';
    if ($fields['name'] === '' || mb_strlen($fields['name']) > 100) $errors[] = 'Please enter your name.';
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL) || strlen($fields['email']) > 100) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^\+?[\d\s-]{7,20}$/', $fields['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (!verifyNID($fields['nid'])) $errors[] = 'An NID number has 10, 13 or 17 digits.';
    // Only these two can be chosen here. Without this check anyone could register as an admin.
    if (!in_array($fields['user_type'], ['renter', 'owner'], true)) $errors[] = 'Please choose whether you rent or own.';
    if (strlen($password) < 8) $errors[] = 'Please use a password with at least 8 characters.';
    if ($password !== (string) ($_POST['confirm_password'] ?? '')) $errors[] = 'The two passwords are different.';
    if (!$errors && count_of('SELECT COUNT(*) FROM users WHERE email = ?', 's', $fields['email'])) $errors[] = 'This email already has an account. Try logging in.';
    if (!$errors) {
        query('INSERT INTO users (name, email, password, phone, nid, user_type, nid_verified) VALUES (?, ?, ?, ?, ?, ?, 1)', 'ssssss',
            $fields['name'], $fields['email'], password_hash($password, PASSWORD_DEFAULT), $fields['phone'], $fields['nid'], $fields['user_type']);
        flash('Your account is ready. Please log in.');
        redirect('login.php');
    }
}
page_start('Open an account');
?>
<div class="door">
<div><h1>Open your account</h1><p class="lead" style="margin-top:18px">It is free for renters and owners. This is a demo, so please do not use a real NID number.</p></div>
<div><form class="form" method="post">
<?php show_errors($errors); ?>
<?= csrf_field() ?>
<fieldset class="f"><legend>I want to</legend><div class="pills"><label><input type="radio" name="user_type" value="renter"<?= $fields['user_type'] === 'owner' ? '' : ' checked' ?>>Rent a home</label><label><input type="radio" name="user_type" value="owner"<?= $fields['user_type'] === 'owner' ? ' checked' : '' ?>>List my home</label></div></fieldset>
<label class="f">Full name <input name="name" maxlength="100" autocomplete="name" value="<?= h($fields['name']) ?>" required></label>
<div class="pair"><label class="f">Email <input type="email" name="email" maxlength="100" autocomplete="email" value="<?= h($fields['email']) ?>" required></label><label class="f">Phone <input type="tel" name="phone" maxlength="20" autocomplete="tel" value="<?= h($fields['phone']) ?>" required></label></div>
<label class="f">NID number <input name="nid" inputmode="numeric" pattern="\d{10}|\d{13}|\d{17}" title="10, 13 or 17 digits" value="<?= h($fields['nid']) ?>" required><small>10, 13 or 17 digits</small></label>
<div class="pair"><label class="f">Password <input type="password" name="password" minlength="8" autocomplete="new-password" required></label><label class="f">Same password again <input type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></label></div>
<button class="btn act wide">Open my account</button>
</form>
<p class="side-note">By opening an account you accept the <a href="terms.php">terms</a>. Already have one? <a class="link" href="login.php">Log in</a>.</p></div>
</div>
<?php page_end();
