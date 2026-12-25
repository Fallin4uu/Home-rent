<?php
require 'config/db.php';
require_role('owner');
$me = $_SESSION['id'];
$applications = query("SELECT a.*, p.title, p.price, u.name, u.email, u.phone, (SELECT AVG(rating) FROM renter_ratings WHERE renter_id = a.renter_id) AS average, rr.rating AS my_rating
    FROM rental_applications a JOIN properties p ON p.id = a.property_id JOIN users u ON u.id = a.renter_id
    LEFT JOIN renter_ratings rr ON rr.renter_id = a.renter_id AND rr.property_id = a.property_id AND rr.owner_id = a.owner_id
    WHERE a.owner_id = ? ORDER BY a.status = 'pending' DESC, a.created_at DESC LIMIT 100", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$visits = query("SELECT v.*, p.title, u.name, u.phone FROM viewings v JOIN properties p ON p.id = v.property_id JOIN users u ON u.id = v.renter_id
    WHERE p.owner_id = ? AND v.visit_at > NOW() - INTERVAL 1 DAY AND v.status IN ('pending', 'confirmed') ORDER BY v.visit_at LIMIT 100", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$homes = query("SELECT p.*, (SELECT COUNT(*) FROM favorites WHERE property_id = p.id) AS saves FROM properties p WHERE p.owner_id = ? ORDER BY p.created_at DESC, p.id DESC", 'i', $me)->fetch_all(MYSQLI_ASSOC);
$waiting = fn(array $rows): int => count(array_filter($rows, fn($r) => $r['status'] === 'pending'));
$rented = array_filter($homes, fn($home) => $home['status'] === 'occupied');

page_start('Dashboard');
page_head('Hello, ' . strtok($_SESSION['name'], ' '), '', '<div class="row"><a class="btn" href="add_property.php">' . icon('plus') . 'Add a home</a></div>');
?>
<div class="band tight"><div class="in stack-l">
<ul class="nums">
<li><b><?= $waiting($applications) ?></b><span>applications to answer</span></li>
<li><b><?= $waiting($visits) ?></b><span>visits to confirm</span></li>
<li><b><?= count($rented) ?> of <?= count($homes) ?></b><span>homes rented</span></li>
<li><b><?= taka(array_sum(array_column($rented, 'price'))) ?></b><span>rent a month</span></li>
</ul>

<section><h2 style="margin-bottom:32px">Applications</h2>
<?php if ($applications): ?><ul class="items"><?php foreach ($applications as $a): ?>
<li><div class="with" style="align-items:start"><span class="face"><?= initials($a['name']) ?></span><div><h3><?= h($a['name']) ?></h3>
<p>For <a href="property_details.php?id=<?= $a['property_id'] ?>"><?= h($a['title']) ?></a>, <?= date('j F', strtotime($a['created_at'])) ?>. <?= $a['average'] ? stars($a['average']) : '<span class="mute">Not rated yet.</span>' ?></p>
<?php if ($a['message']): ?><p class="quote"><?= nl2br(h($a['message'])) ?></p><?php endif; ?>
<p class="small" style="margin-top:10px"><a href="tel:<?= h($a['phone']) ?>"><?= h($a['phone']) ?></a>, <a href="mailto:<?= h($a['email']) ?>"><?= h($a['email']) ?></a></p></div></div>
<div class="row"><a class="btn line sm" href="message.php?property_id=<?= $a['property_id'] ?>&amp;user_id=<?= $a['renter_id'] ?>">Message</a>
<?php if ($a['status'] === 'pending'): ?><form class="row" action="update_application.php" method="post"><?= csrf_field() ?><input type="hidden" name="application_id" value="<?= $a['id'] ?>"><button class="btn no sm" name="action" value="reject" data-confirm="<?= h($a['name']) ?> will see that you turned them down.">Reject</button><button class="btn act sm" name="action" value="approve" data-confirm="The home will be marked as rented and leave the search.">Approve</button></form>
<?php else: ?><?= status_tag($a['status']) ?><?php endif; ?>
<?php if ($a['status'] === 'approved'): ?><?php if ($a['my_rating']): ?><?= stars($a['my_rating']) ?><?php else: ?><button class="btn sm" type="button" data-open="rate-<?= $a['id'] ?>">Rate tenant</button>
<dialog id="rate-<?= $a['id'] ?>"><form action="submit_renter_rating.php" method="post"><?= csrf_field() ?><h2>How was <?= h($a['name']) ?>?</h2><p>Other owners see the average when this renter applies.</p><input type="hidden" name="renter_id" value="<?= $a['renter_id'] ?>"><input type="hidden" name="property_id" value="<?= $a['property_id'] ?>"><?= star_input("r{$a['id']}-") ?><div class="row"><button class="btn act">Save rating</button><button type="button" class="btn line" data-close>Not now</button></div></form></dialog><?php endif; ?><?php endif; ?></div></li>
<?php endforeach; ?></ul>
<?php else: ?><p class="mute">Applications appear here with the renter's note, phone and rating.</p><?php endif; ?></section>

<section><h2 style="margin-bottom:32px">Visits</h2>
<?php if ($visits): ?><ul class="items"><?php foreach ($visits as $v): ?>
<li><div class="with"><span class="date"><b><?= date('j', strtotime($v['visit_at'])) ?></b><?= date('M', strtotime($v['visit_at'])) ?></span><div><h3><?= date('l, g a', strtotime($v['visit_at'])) ?></h3><p><?= h($v['name']) ?> (<a href="tel:<?= h($v['phone']) ?>"><?= h($v['phone']) ?></a>) wants to see <?= h($v['title']) ?></p></div></div>
<div class="row"><a class="btn line sm" href="message.php?property_id=<?= $v['property_id'] ?>&amp;user_id=<?= $v['renter_id'] ?>">Message</a><form class="row" action="update_viewing.php" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $v['id'] ?>"><?php if ($v['status'] === 'pending'): ?><button class="btn no sm" name="action" value="decline">Decline</button><button class="btn act sm" name="action" value="confirm">Confirm</button><?php else: ?><?= status_tag('confirmed') ?><button class="btn no sm" name="action" value="decline" data-confirm="<?= h($v['name']) ?> will see that the visit is off.">Call off</button><?php endif; ?></form></div></li>
<?php endforeach; ?></ul>
<?php else: ?><p class="mute">Nobody has asked for a visit yet.</p><?php endif; ?></section>

<section><h2 style="margin-bottom:32px">Your homes</h2>
<?php if ($homes): ?><ul class="items"><?php foreach ($homes as $home): ?>
<li><div class="with"><img class="pic" src="<?= pic($home['image_url'], 300) ?>" alt=""><div><h3><a href="property_details.php?id=<?= $home['id'] ?>"><?= h($home['title']) ?></a></h3><p><?= taka($home['price']) ?> a month, <?= h(area_of($home)) ?>. Saved by <?= $home['saves'] ?>.</p><p style="margin-top:8px"><?= status_tag($home['status']) ?></p></div></div>
<div class="row"><a class="btn line sm" href="edit_property.php?id=<?= $home['id'] ?>">Edit</a><form action="delete_property.php" method="post" data-confirm="This deletes the home with its photos, visits, applications, messages and reviews. It cannot be undone."><?= csrf_field() ?><input type="hidden" name="id" value="<?= $home['id'] ?>"><button class="btn no sm">Delete</button></form></div></li>
<?php endforeach; ?></ul>
<?php else: ?><div class="empty"><h3>List your first home</h3><p>You need the address, rent, size and up to 8 photos.</p><a class="btn" href="add_property.php">Add a home</a></div><?php endif; ?></section>
</div></div>
<?php page_end();
