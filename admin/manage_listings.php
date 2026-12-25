<?php
require '../config/db.php';
require_role('admin');
$status = in_array($_GET['status'] ?? '', ['listed', 'occupied', 'unlisted'], true) ? $_GET['status'] : '';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$homes = query("SELECT p.*, u.name AS owner_name FROM properties p JOIN users u ON u.id = p.owner_id WHERE (? = '' OR p.status = ?) AND CONCAT_WS(' ', p.title, p.address, u.name) LIKE ? ORDER BY p.created_at DESC, p.id DESC LIMIT 200", 'sss', $status, $status, "%$q%")->fetch_all(MYSQLI_ASSOC);
page_start('Homes');
page_head('Homes');
?>
<div class="band tight"><div class="in">
<?php include 'tabs.php'; ?>
<form class="row look"><input type="search" name="q" value="<?= h($q) ?>" placeholder="Title, address or owner" aria-label="Search"><select name="status" aria-label="Status"><?= options(['' => 'Every status', 'listed' => 'Listed', 'occupied' => 'Rented', 'unlisted' => 'Hidden'], $status) ?></select><button class="btn">Search</button></form>
<?php if ($homes): ?><ul class="items"><?php foreach ($homes as $home): ?>
<li><div class="with"><img class="pic" src="<?= pic($home['image_url'], 300) ?>" alt="" loading="lazy"><div><h3><a href="../property_details.php?id=<?= $home['id'] ?>"><?= h($home['title']) ?></a></h3><p><?= taka($home['price']) ?> a month, by <?= h($home['owner_name']) ?>, <?= date('j M Y', strtotime($home['created_at'])) ?></p><p style="margin-top:8px"><?= status_tag($home['status']) ?></p></div></div>
<div class="row"><form action="action.php" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $home['id'] ?>"><button class="btn line sm" name="do" value="<?= $home['status'] === 'unlisted' ? 'show_home' : 'hide_home' ?>"><?= $home['status'] === 'unlisted' ? 'Show' : 'Hide' ?></button></form>
<form action="../delete_property.php" method="post" data-confirm="This deletes the home with its photos, visits, applications, messages and reviews. It cannot be undone."><?= csrf_field() ?><input type="hidden" name="id" value="<?= $home['id'] ?>"><button class="btn no sm">Delete</button></form></div></li>
<?php endforeach; ?></ul><?php else: ?><p class="mute">No home matches.</p><?php endif; ?>
</div></div>
<?php page_end();
