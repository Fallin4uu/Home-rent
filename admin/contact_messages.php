<?php
require '../config/db.php';
require_role('admin');
$messages = query("SELECT * FROM contact_messages ORDER BY is_read, id DESC LIMIT 200")->fetch_all(MYSQLI_ASSOC);
page_start('Contact messages');
page_head('Contact messages');
?>
<div class="band tight"><div class="in">
<?php include 'tabs.php'; ?>
<?php if ($messages): ?><ul class="items"><?php foreach ($messages as $m): ?><li><div><h3><?= h($m['subject']) ?> <?= $m['is_read'] ? '' : '<span class="tag wait">New</span>' ?></h3><p class="mute"><?= h($m['name']) ?>, <a href="mailto:<?= h($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['subject']) ?>"><?= h($m['email']) ?></a>, <?= date('j M Y, g:i a', strtotime($m['created_at'])) ?></p><p class="quote"><?= nl2br(h($m['message'])) ?></p></div>
<form action="action.php" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn line sm" name="do" value="<?= $m['is_read'] ? 'unread' : 'read' ?>"><?= $m['is_read'] ? 'Mark as new' : 'Mark as read' ?></button></form></li><?php endforeach; ?></ul>
<?php else: ?><p class="mute">No messages yet.</p><?php endif; ?>
</div></div>
<?php page_end();
