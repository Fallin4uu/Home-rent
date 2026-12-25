<?php
require '../config/db.php';
require_role('admin');
page_start('Admin');
page_head('Admin');
$numbers = [
    ['contact_messages.php', count_of('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0'), 'messages to read'],
    ['manage_listings.php', count_of("SELECT COUNT(*) FROM properties WHERE status = 'listed'"), 'homes listed'],
    ['manage_users.php', count_of("SELECT COUNT(*) FROM users WHERE user_type <> 'admin'"), 'people'],
    ['manage_listings.php?status=occupied', count_of("SELECT COUNT(*) FROM properties WHERE status = 'occupied'"), 'homes rented'],
];
$recent = query("SELECT * FROM (
    SELECT created_at AS at, CONCAT(name, ' opened a ', user_type, ' account') AS what, 'manage_users.php' AS link FROM users WHERE user_type <> 'admin'
    UNION ALL SELECT created_at, CONCAT(title, ' was listed'), CONCAT('../property_details.php?id=', id) FROM properties
    UNION ALL SELECT r.created_at, CONCAT(u.name, ' reviewed ', p.title), 'reviews.php' FROM reviews r JOIN users u ON u.id = r.renter_id JOIN properties p ON p.id = r.property_id
    UNION ALL SELECT a.created_at, CONCAT(u.name, ' applied for ', p.title), CONCAT('../property_details.php?id=', p.id) FROM rental_applications a JOIN users u ON u.id = a.renter_id JOIN properties p ON p.id = a.property_id
) x ORDER BY at DESC LIMIT 12");
?>
<div class="band tight"><div class="in">
<?php include 'tabs.php'; ?>
<div class="stack-l">
<ul class="nums"><?php foreach ($numbers as [$link, $n, $label]): ?><li><a href="<?= $link ?>"><b><?= $n ?></b><span><?= $label ?></span></a></li><?php endforeach; ?></ul>
<section><h2 style="margin-bottom:32px">Latest</h2><ul class="items"><?php while ($r = $recent->fetch_assoc()): ?><li><p><a href="<?= h($r['link']) ?>"><?= h($r['what']) ?></a></p><span class="mute"><?= date('j M Y', strtotime($r['at'])) ?></span></li><?php endwhile; ?></ul></section>
</div></div></div>
<?php page_end();
