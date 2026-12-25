<?php
require 'config/db.php';

$id = (int) ($_GET['id'] ?? 0);
$home = query("SELECT p.*, u.name AS owner_name, u.created_at AS owner_since FROM properties p JOIN users u ON u.id = p.owner_id WHERE p.id = ?", 'i', $id)->fetch_assoc();
$mine = $home && logged_in() && (int) $home['owner_id'] === (int) $_SESSION['id'];

// Hidden homes are visible only to their owner and to admins
if (!$home || ($home['status'] === 'unlisted' && !$mine && !has_role('admin'))) {
    http_response_code(404);
    page_start('Home not found');
    page_head('This home is not here any more', 'It may have been rented or taken down by its owner.', '<div class="row"><a class="btn" href="listings.php">See homes to rent</a></div>');
    page_end();
    exit;
}

$renter = has_role('renter');
$application = $visit = null;
$can_review = false;
if ($renter) {
    $application = query("SELECT status FROM rental_applications WHERE property_id = ? AND renter_id = ?", 'ii', $id, $_SESSION['id'])->fetch_assoc();
    $visit = query("SELECT status, visit_at FROM viewings WHERE property_id = ? AND renter_id = ? AND status IN ('pending', 'confirmed') AND visit_at > NOW() ORDER BY id DESC LIMIT 1", 'ii', $id, $_SESSION['id'])->fetch_assoc();
    // Only renters whose application was approved can review, and only once
    $can_review = ($application['status'] ?? '') === 'approved' && !count_of("SELECT COUNT(*) FROM reviews WHERE property_id = ? AND renter_id = ?", 'ii', $id, $_SESSION['id']);
}
$reviews = query("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.renter_id WHERE r.property_id = ? ORDER BY r.created_at DESC", 'i', $id)->fetch_all(MYSQLI_ASSOC);
$near = query("SELECT * FROM properties WHERE status = 'listed' AND id <> ? ORDER BY address LIKE ? DESC, ABS(price - ?) LIMIT 4", 'isd', $id, '%' . preg_replace('/\s+\d+$/', '', area_of($home)) . '%', $home['price'])->fetch_all(MYSQLI_ASSOC);
$photos = photos($home);
$amenities = array_filter(array_map('trim', explode(',', (string) $home['amenities'])));
$place = $home['address'] . ', ' . $home['city'];
$saved = isset(favorite_ids()[$id]);

page_start($home['title'], $home['title'] . ' in ' . $place . ' for ' . taka($home['price']) . ' a month.');
?>
<article class="in one">
<div class="gallery" data-count="<?= count($photos) ?>">
<?php foreach ($photos as $i => $photo): ?>
<button type="button" data-photo="<?= $i ?>" aria-label="Open photo <?= $i + 1 ?> of <?= count($photos) ?>"><img src="<?= pic($photo, $i ? 800 : 1400) ?>" alt=""<?= $i > 2 ? ' loading="lazy"' : '' ?>></button>
<?php endforeach; ?>
<?php if (count($photos) > 3): ?><span class="more"><?= count($photos) ?> photos</span><?php endif; ?>
</div>
<div class="about">
<div>
<p class="row"><?= status_tag($home['status']) ?><span class="tag"><?= h(FURNISHED[$home['furnished']]) ?></span><?php if ($home['available_from'] && $home['available_from'] > date('Y-m-d')): ?><span class="tag">Free from <?= date('j F', strtotime($home['available_from'])) ?></span><?php endif; ?></p>
<h1><?= h($home['title']) ?></h1>
<p class="lead"><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= urlencode($place . ', Bangladesh') ?>" target="_blank" rel="noopener"><?= h($place) ?></a></p>
<ul class="nums"><li><b><?= (int) $home['bedrooms'] ?></b><span><?= (int) $home['bedrooms'] === 1 ? 'bedroom' : 'bedrooms' ?></span></li><li><b><?= (int) $home['bathrooms'] ?></b><span><?= (int) $home['bathrooms'] === 1 ? 'bathroom' : 'bathrooms' ?></span></li><li><b><?= number_format((int) $home['area_sqft']) ?></b><span>square feet</span></li></ul>
<div class="words"><p><?= nl2br(h($home['description'] ?: 'The owner has not written a description yet. You can ask them a question.')) ?></p></div>
<?php if ($amenities): ?><h2>What it has</h2><ul class="has"><?php foreach ($amenities as $thing): ?><li><?= icon('check') . h($thing) ?></li><?php endforeach; ?></ul><?php endif; ?>
<h2 id="reviews">Reviews<?= $reviews ? ' ' . stars(array_sum(array_column($reviews, 'rating')) / count($reviews)) : '' ?></h2>
<?php foreach ($reviews as $review): ?>
<blockquote class="said"><?= stars($review['rating']) ?><p><?= nl2br(h($review['review_text'])) ?></p><footer><b><?= h($review['name']) ?></b>, <?= date('F Y', strtotime($review['created_at'])) ?></footer></blockquote>
<?php endforeach; ?>
<?php if (!$reviews): ?><p class="mute">No tenant has reviewed this home yet.</p><?php endif; ?>
<?php if ($can_review): ?>
<form class="panel flat form" action="submit_review.php" method="post">
<?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $id ?>">
<h3>You lived here. How was it?</h3>
<?= star_input('star') ?>
<label class="f">Your review <textarea name="review_text" maxlength="1500" required placeholder="The building, the owner, the area..."></textarea></label>
<div><button class="btn">Post review</button></div>
</form>
<?php endif; ?>
</div>

<aside class="panel deal">
<div class="between"><p class="rent big"><?= taka($home['price']) ?> <small>a month</small></p><button type="button" class="save" data-save="<?= $id ?>" aria-pressed="<?= $saved ? 'true' : 'false' ?>" aria-label="Save this home"><?= icon('heart') ?></button></div>
<div class="row owner"><span class="face"><?= initials($home['owner_name']) ?></span><span><b><?= h($home['owner_name']) ?></b><br><small class="mute">Owner since <?= date('F Y', strtotime($home['owner_since'])) ?></small></span></div>
<?php if ($mine): ?>
<p class="say info">This is your home.</p><a class="btn wide" href="edit_property.php?id=<?= $id ?>">Edit it</a>
<?php elseif ($renter): ?>
<?php if ($application): ?><p class="say info">Your application: <?= status_tag($application['status']) ?></p><?php endif; ?>
<?php if ($visit): ?><p class="say info"><span>Visit on <?= date('l j F, g:i a', strtotime($visit['visit_at'])) ?> <?= status_tag($visit['status']) ?></span></p><?php endif; ?>
<?php
    $tabs = ['ask' => 'Ask'];
    if ($home['status'] === 'listed') {
        $tabs = ($visit ? [] : ['visit' => 'Visit']) + ($application ? [] : ['apply' => 'Apply']) + $tabs;
    } elseif (!$application) {
        echo '<p class="say warn">This home is not available right now.</p>';
    }
    $open = array_key_first($tabs);
?>
<?php if (count($tabs) > 1): ?><div class="tabs" role="tablist" aria-label="What would you like to do?"><?php foreach ($tabs as $k => $label): ?><button type="button" role="tab" id="t-<?= $k ?>" aria-controls="p-<?= $k ?>" aria-selected="<?= $k === $open ? 'true' : 'false' ?>"><?= $label ?></button><?php endforeach; ?></div><?php endif; ?>
<?php if (isset($tabs['visit'])): ?>
<form id="p-visit" class="form" action="book_viewing.php" method="post">
<?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $id ?>">
<label class="f">Day <input type="date" name="day" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" max="<?= date('Y-m-d', strtotime('+60 days')) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required></label>
<fieldset class="f"><legend>Time</legend><div class="pills times"><?php foreach (VISIT_TIMES as $time): ?><label><input type="radio" name="time" value="<?= $time ?>" required><?= date('g a', strtotime($time)) ?></label><?php endforeach; ?></div></fieldset>
<button class="btn act wide"><?= icon('day') ?>Ask for this visit</button>
</form>
<?php endif; ?>
<?php if (isset($tabs['apply'])): ?>
<form id="p-apply" class="form" action="submit_application.php" method="post"<?= $open === 'apply' ? '' : ' hidden' ?>>
<?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $id ?>">
<label class="f">Tell the owner about yourself <textarea name="message" rows="5" maxlength="2000" required placeholder="Who will live here, when you want to move in, and what you do"></textarea><small>The owner also sees your name, phone, email and rating.</small></label>
<button class="btn act wide">Send application</button>
</form>
<?php endif; ?>
<form id="p-ask" class="form" action="send_message.php" method="post"<?= $open === 'ask' ? '' : ' hidden' ?>>
<?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $id ?>"><input type="hidden" name="receiver_id" value="<?= $home['owner_id'] ?>">
<label class="f">Your question <textarea name="message" rows="5" maxlength="5000" required placeholder="Is the gas line working?"></textarea></label>
<button class="btn act wide">Send message</button>
</form>
<?php elseif (logged_in()): ?>
<p class="say info">Only renter accounts can book visits and apply.</p>
<?php else: ?>
<p>Log in as a renter to book a visit, apply or ask a question.</p>
<div class="form"><a class="btn act wide" href="login.php?next=<?= urlencode("property_details.php?id=$id") ?>">Log in</a><a class="btn line wide" href="signup.php">Open a free account</a></div>
<?php endif; ?>
</aside>
</div>
</article>

<dialog id="viewer" class="viewer" aria-label="Photos"><button type="button" class="x" data-close aria-label="Close"><?= icon('x') ?></button><button type="button" class="turn" data-turn="-1" aria-label="Previous photo"><?= icon('down') ?></button><img src="" alt=""><button type="button" class="turn" data-turn="1" aria-label="Next photo"><?= icon('down') ?></button></dialog>

<?php if ($near): ?>
<section class="band soft"><div class="in"><h2>Similar homes</h2><div class="homes" style="margin-top:36px"><?php foreach ($near as $other) { echo property_card($other); } ?></div></div></section>
<?php endif; ?>
<?php page_end();
