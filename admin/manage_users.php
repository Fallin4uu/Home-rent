<?php
require '../config/db.php';
require_role('admin');
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$users = query("SELECT id, name, email, phone, user_type, is_active, created_at FROM users WHERE user_type <> 'admin' AND CONCAT_WS(' ', name, email, phone) LIKE ? ORDER BY id DESC LIMIT 200", 's', "%$q%")->fetch_all(MYSQLI_ASSOC);
$link = $_SESSION['reset_link'] ?? null;
unset($_SESSION['reset_link']);
page_start('People');
page_head('People');
?>
<div class="band tight"><div class="in">
<?php include 'tabs.php'; ?>
<?php if ($link): ?><div class="panel flat" style="margin-bottom:32px"><h3>Password link for <?= h($link[0]) ?></h3><p style="margin:8px 0 14px">Send it to them. It works once, for 24 hours, and is shown only now.</p><input readonly value="<?= h($link[1]) ?>" aria-label="Password link"></div><?php endif; ?>
<form class="row look"><input type="search" name="q" value="<?= h($q) ?>" placeholder="Name, email or phone" aria-label="Search"><button class="btn">Search</button></form>
<?php if ($users): ?><div class="table"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead><tbody><?php foreach ($users as $user): ?>
<tr><td><b><?= h($user['name']) ?></b><?= $user['is_active'] ? '' : ' <span class="tag off">Suspended</span>' ?></td><td><?= h($user['email']) ?></td><td><?= ucfirst($user['user_type']) ?></td><td><?= date('j M Y', strtotime($user['created_at'])) ?></td>
<td><form class="row" action="action.php" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $user['id'] ?>"><button class="btn line sm" name="do" value="password_link">Password link</button><?php if ($user['is_active']): ?><button class="btn no sm" name="do" value="suspend" data-confirm="<?= h($user['name']) ?> will be signed out and their homes hidden from the search.">Suspend</button><?php else: ?><button class="btn sm" name="do" value="restore">Restore</button><?php endif; ?></form></td></tr>
<?php endforeach; ?></tbody></table></div><?php else: ?><p class="mute">Nobody matches.</p><?php endif; ?>
</div></div>
<?php page_end();
