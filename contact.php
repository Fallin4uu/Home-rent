<?php
require 'config/db.php';
$who = logged_in() ? query('SELECT name, email FROM users WHERE id = ?', 'i', $_SESSION['id'])->fetch_assoc() : ['name' => '', 'email' => ''];
page_start('Contact', 'Send a message to HomeRent.');
?>
<div class="door">
<div><h1>Write to us</h1><p class="lead" style="margin-top:18px">Questions, a listing that looks wrong, or a password you forgot. An admin reads every message and answers by email.</p></div>
<div><form class="form" action="send_contact_email.php" method="post">
<?= csrf_field() ?>
<div class="pair"><label class="f">Name <input name="name" maxlength="100" autocomplete="name" value="<?= h($who['name']) ?>" required></label><label class="f">Email <input type="email" name="email" maxlength="255" autocomplete="email" value="<?= h($who['email']) ?>" required></label></div>
<label class="f">Subject <input name="subject" maxlength="255" required></label>
<label class="f">Message <textarea name="message" rows="6" maxlength="5000" required></textarea></label>
<div><button class="btn act">Send message</button></div>
</form></div>
</div>
<?php page_end();
