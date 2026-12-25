<?php
require 'config/db.php';
if (logged_in()) {
    redirect(dashboard_url());
}
// Only pages of this website may follow the login
$next = is_string($_GET['next'] ?? null) && preg_match('/^[a-z_]+\.php(\?[a-z_]+=\d+)?$/', $_GET['next']) ? $_GET['next'] : '';
$email = post('email');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = query('SELECT id, name, email, password, user_type, is_active FROM users WHERE email = ?', 's', $email)->fetch_assoc();
    if (!csrf_ok()) {
        $errors[] = 'Your session expired. Please try again.';
    } elseif (count_of('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND tried_at > NOW() - INTERVAL 15 MINUTE', 's', mb_substr($email, 0, 255)) >= 8) {
        $errors[] = 'Too many tries. Please wait 15 minutes, or ask us for a new password.';
    } elseif (!$user || !password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
        query('INSERT INTO login_attempts (email) VALUES (?)', 's', mb_substr($email, 0, 255));
        $errors[] = 'That email and password do not match.';
    } elseif (!$user['is_active']) {
        $errors[] = 'This account is suspended. Please contact us.';
    } else {
        query('DELETE FROM login_attempts WHERE email = ? OR tried_at < NOW() - INTERVAL 1 DAY', 's', $email);
        session_regenerate_id(true); // a new session id, so an old one cannot be reused
        foreach (['id', 'name', 'email', 'user_type'] as $field) {
            $_SESSION[$field] = $user[$field];
        }
        $_SESSION['loggedin'] = true;
        redirect($next ?: dashboard_url());
    }
}
page_start('Log in');
?>
<div class="door">
<div><h1>Welcome back</h1><p class="lead" style="margin-top:18px">Your saved homes, visits and messages are where you left them.</p></div>
<div><form class="form" method="post">
<?php show_errors($errors); ?>
<?= csrf_field() ?>
<label class="f">Email <input type="email" name="email" autocomplete="email" value="<?= h($email) ?>" required></label>
<label class="f">Password <input type="password" name="password" autocomplete="current-password" required></label>
<button class="btn act wide">Log in</button>
</form>
<p class="side-note">New here? <a class="link" href="signup.php">Open an account</a>. Forgot your password? <a class="link" href="contact.php">Write to us</a>.</p></div>
</div>
<?php page_end();
