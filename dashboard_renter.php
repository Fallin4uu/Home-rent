<?php
require 'config/db.php';
require_role('renter');
$me = $_SESSION['id'];
$visits = query("SELECT v.*, p.title, p.address, p.city, p.image_url, p.owner_id FROM viewings v JOIN properties p ON p.id = v.property_id WHERE v.renter_id = ? ORDER BY v.visit_at < NOW(), v.visit_at", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$applications = query("SELECT a.*, p.title, p.address, p.city, p.image_url, p.price, p.owner_id FROM rental_applications a JOIN properties p ON p.id = a.property_id WHERE a.renter_id = ? ORDER BY a.created_at DESC", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$saved = query("SELECT p.* FROM favorites f JOIN properties p ON p.id = f.property_id WHERE f.user_id = ? AND p.status <> 'unlisted' ORDER BY f.id DESC", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$coming = array_filter($visits, fn($v) => in_array($v['status'], ['pending', 'confirmed'], true) && $v['visit_at'] > date('Y-m-d H:i:s'));

page_start('Dashboard');
page_head('Hello, ' . strtok($_SESSION['name'], ' '), $coming ? 'Your next visit is on ' . date('l j F \a\t g a', strtotime(reset($coming)['visit_at'])) . '.' : 'You have no visits planned.');
?>
<div class="band tight"><div class="in stack-l">
<section><div class="between"><h2>Visits</h2><a class="link" href="listings.php">Find more homes</a></div>
<?php if ($visits): ?><ul class="items"><?php foreach ($visits as $v): ?>
<li><div class="with"><img class="pic" src="<?= pic($v['image_url'], 300) ?>" alt=""><div><h3><a href="property_details.php?id=<?= $v['property_id'] ?>"><?= h($v['title']) ?></a></h3><p><?= date('l j F, g a', strtotime($v['visit_at'])) ?> at <?= h($v['address']) ?></p><p style="margin-top:8px"><?= status_tag($v['status']) ?></p></div></div>
<div class="row"><a class="btn line sm" href="message.php?property_id=<?= $v['property_id'] ?>&amp;user_id=<?= $v['owner_id'] ?>">Message</a>
<?php if (in_array($v, $coming, true)): ?><form action="update_viewing.php" method="post" data-confirm="The owner will see that you are not coming."><?= csrf_field() ?><input type="hidden" name="id" value="<?= $v['id'] ?>"><button class="btn no sm" name="action" value="cancel">Cancel visit</button></form><?php endif; ?></div></li>
<?php endforeach; ?></ul>
<?php else: ?><div class="empty"><h3>No visits yet</h3><p>Open a home you like, choose a day and time, and the owner will answer here.</p><a class="btn" href="listings.php">Browse homes</a></div><?php endif; ?></section>

<section><h2 style="margin-bottom:32px">Applications</h2>
<?php if ($applications): ?><ul class="items"><?php foreach ($applications as $a): ?>
<li><div class="with"><img class="pic" src="<?= pic($a['image_url'], 300) ?>" alt=""><div><h3><a href="property_details.php?id=<?= $a['property_id'] ?>"><?= h($a['title']) ?></a></h3><p><?= taka($a['price']) ?> a month. Sent on <?= date('j F Y', strtotime($a['created_at'])) ?>.</p><p style="margin-top:8px"><?= status_tag($a['status']) ?></p></div></div>
<div class="row"><a class="btn line sm" href="message.php?property_id=<?= $a['property_id'] ?>&amp;user_id=<?= $a['owner_id'] ?>">Message</a><?php if ($a['status'] === 'approved'): ?><a class="btn sm" href="property_details.php?id=<?= $a['property_id'] ?>#reviews">Review this home</a><?php endif; ?></div></li>
<?php endforeach; ?></ul>
<?php else: ?><p class="mute">You have not applied for a home yet.</p><?php endif; ?></section>

<section><h2 style="margin-bottom:32px">Saved homes</h2>
<?php if ($saved): ?><div class="homes"><?php foreach ($saved as $home) { echo property_card($home); } ?></div>
<?php else: ?><p class="mute">Tap the heart on a home to keep it here.</p><?php endif; ?></section>
</div></div>
<?php page_end();
