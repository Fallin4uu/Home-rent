<?php
// Every button in the admin pages, except deleting a home, posts here
require '../config/db.php';
require_role('admin');
$back = ['hide_home' => 'manage_listings.php', 'show_home' => 'manage_listings.php', 'delete_review' => 'reviews.php', 'read' => 'contact_messages.php', 'unread' => 'contact_messages.php'][post('do')] ?? 'manage_users.php';
require_form($back);
$id = (int) post('id');
$user = $back === 'manage_users.php' ? query("SELECT name FROM users WHERE id = ? AND user_type <> 'admin'", 'i', $id)->fetch_assoc() : null;

switch (post('do')) {
    case 'hide_home':
    case 'show_home':
        query('UPDATE properties SET status = ? WHERE id = ?', 'si', post('do') === 'hide_home' ? 'unlisted' : 'listed', $id);
        flash(post('do') === 'hide_home' ? 'The home is hidden.' : 'The home is listed again.');
        break;
    case 'delete_review':
        query('DELETE FROM reviews WHERE id = ?', 'i', $id);
        flash('The review was deleted.');
        break;
    case 'read':
    case 'unread':
        query('UPDATE contact_messages SET is_read = ? WHERE id = ?', 'ii', (int) (post('do') === 'read'), $id);
        break;
    case 'suspend':
        if ($user) {
            query('UPDATE users SET is_active = 0 WHERE id = ?', 'i', $id);
            query("UPDATE properties SET status = 'unlisted' WHERE owner_id = ? AND status = 'listed'", 'i', $id);
            flash("{$user['name']} is suspended.");
        }
        break;
    case 'restore':
        if ($user) {
            query('UPDATE users SET is_active = 1 WHERE id = ?', 'i', $id);
            flash("{$user['name']} can log in again. Their homes stay hidden until they list them.");
        }
        break;
    case 'password_link':
        if ($user) {
            $token = bin2hex(random_bytes(24));
            // Only a scrambled copy is stored, so reading the database does not reveal a working link
            query('UPDATE users SET reset_hash = ?, reset_until = NOW() + INTERVAL 1 DAY WHERE id = ?', 'si', hash('sha256', $token), $id);
            $site = (($_SERVER['HTTPS'] ?? '') === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '/\\');
            $_SESSION['reset_link'] = [$user['name'], "$site/reset.php?token=$token"];
        }
}
redirect($back);
