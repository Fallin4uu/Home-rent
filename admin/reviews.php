<?php
require '../config/db.php';
require_role('admin');
$reviews = query("SELECT r.*, u.name, p.title FROM reviews r JOIN users u ON u.id = r.renter_id JOIN properties p ON p.id = r.property_id ORDER BY r.id DESC LIMIT 200")->fetch_all(MYSQLI_ASSOC);
page_start('Reviews');
page_head('Reviews');
?>
<div class="band tight"><div class="in">
<?php include 'tabs.php'; ?>
<?php if ($reviews): ?><ul class="items"><?php foreach ($reviews as $r): ?><li><div><?= stars($r['rating']) ?><p><?= h($r['review_text']) ?></p><p class="mute"><?= h($r['name']) ?> on <a href="../property_details.php?id=<?= $r['property_id'] ?>"><?= h($r['title']) ?></a>, <?= date('j M Y', strtotime($r['created_at'])) ?></p></div><form action="action.php" method="post" data-confirm="The review will be deleted for good."><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn no sm" name="do" value="delete_review">Delete</button></form></li><?php endforeach; ?></ul>
<?php else: ?><p class="mute">No reviews yet.</p><?php endif; ?>
</div></div>
<?php page_end();
