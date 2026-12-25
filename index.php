<?php
require 'config/db.php';

[$homes, $total] = find_homes([], 12);
$areas = [];
foreach (find_homes([], 200)[0] as $home) {
    $areas[preg_replace('/\s+\d+$/', '', area_of($home))][] = (float) $home['price'];
}
uasort($areas, fn($a, $b) => count($b) <=> count($a));
$reviews = query("SELECT r.rating, r.review_text, u.name, p.id, p.title FROM reviews r JOIN users u ON u.id = r.renter_id JOIN properties p ON p.id = r.property_id
    WHERE p.status <> 'unlisted' ORDER BY r.rating DESC, r.created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);

// The building: 5 windows on each of 5 floors. The lit ones with a home behind them open that home.
$lit = [1 => 0, 3 => 1, 5 => 2, 9 => 3, 11 => 4, 12 => 5, 15 => 6, 18 => 7, 20 => 8, 24 => 9];
$first = $homes[3] ?? $homes[0] ?? null;

page_start('Find a home to rent in Dhaka');
?>
<section class="hero">
<div class="in">
<div class="pitch">
<h1>Find your next home in Dhaka</h1>
<p class="lead">Search by area and rent, book a visit, and apply to the owner from one place.</p>
<form class="panel finder" action="listings.php">
<label class="f wide">Area
<input name="location" list="areas" placeholder="Gulshan, Banani, Mirpur..." autocomplete="off"></label>
<datalist id="areas"><?php foreach (array_keys($areas) as $area): ?><option value="<?= h($area) ?>"><?php endforeach; ?></datalist>
<label class="f">Bedrooms <select name="bedrooms"><?= options(['' => 'Any', 1 => '1 or more', 2 => '2 or more', 3 => '3 or more', 4 => '4 or more'], '') ?></select></label>
<label class="f">Rent up to <select name="max_price"><?= options(['' => 'Any', 20000 => '৳20,000', 30000 => '৳30,000', 50000 => '৳50,000', 100000 => '৳100,000'], '') ?></select></label>
<button class="btn act wide"><?= icon('search') ?>Search <?= $total ?> homes</button>
</form>
</div>
<div class="scene">
<svg viewBox="0 0 700 700" role="group" aria-label="An apartment block. Each lit window is a home to rent.">
<circle cx="560" cy="190" r="120" fill="#ffd9b8"/>
<path d="M0 700V330h70v-40h60v40h50v370zM610 700V260h40v-50h60v60h330v430z" fill="#e4562c"/>
<path d="M20 370h30M20 420h30M20 470h30M20 520h30M80 340h30M80 400h30M80 460h30M640 290h36M640 350h36M640 410h36M640 470h36M640 530h36" stroke="#ffb48f" stroke-width="16"/>
<g fill="#0f1c38"><path d="M150 100h480v600H150z"/><path d="M136 88h508v22H136z"/><path d="M196 40h70v48h-70zM206 26h50v14h-50z"/><path d="M560 88V20h5v68zM540 34h45v4h-45zM546 48h33v4h-33z"/></g>
<path d="M330 88V44M480 88V44" stroke="#0f1c38" stroke-width="5"/><path d="M330 50q75 20 150 0" fill="none" stroke="#0f1c38" stroke-width="3"/>
<path d="M352 55h26v26h-26z" fill="#fff"/><path d="M388 58h20v30h-20z" fill="#2746ff"/><path d="M420 59h30l-4 24h-22z" fill="#ffd27a"/>
<?php for ($w = 0; $w < 25; $w++):
    $x = 176 + ($w % 5) * 90;
    $y = 134 + intdiv($w, 5) * 90;
    $home = isset($lit[$w]) ? $homes[$lit[$w]] ?? null : null;
    $glow = $home ? ['#ffd27a', '#ffc25c', '#ffe0a3'][$w % 3] : '#22304f';
    if ($home): ?><a href="property_details.php?id=<?= $home['id'] ?>" class="lamp<?= $home === $first ? ' on' : '' ?>" data-title="<?= h($home['title']) ?>" data-area="<?= h(area_of($home)) ?>" data-rent="<?= taka($home['price']) ?>" data-pic="<?= pic($home['image_url'], 480) ?>" aria-label="<?= h($home['title'] . ', ' . taka($home['price']) . ' a month') ?>"><?php endif; ?>
<rect x="<?= $x ?>" y="<?= $y ?>" width="66" height="58" rx="3" fill="<?= $glow ?>"/>
<?php if ($home): ?>
<?php if ($w % 3 === 0): ?><path d="M<?= $x ?> <?= $y ?>h18q2 34-12 58h-6z" fill="#ff7a4d"/><path d="M<?= $x + 66 ?> <?= $y ?>h-18q-2 34 12 58h6z" fill="#ff7a4d"/>
<?php elseif ($w % 3 === 1): ?><path d="M<?= $x + 33 ?> <?= $y ?>v14" stroke="#0f1c38" stroke-width="2.500"/><path d="M<?= $x + 21 ?> <?= $y + 26 ?>l7-12h10l7 12z" fill="#0f1c38"/>
<?php else: ?><circle cx="<?= $x + 40 ?>" cy="<?= $y + 27 ?>" r="8" fill="#0f1c38"/><path d="M<?= $x + 25 ?> <?= $y + 58 ?>q0-22 15-22t15 22z" fill="#0f1c38"/><?php endif; ?>
<?php endif; ?>
<path d="M<?= $x + 33 ?> <?= $y ?>v58" stroke="#0f1c38" stroke-width="3"/>
<?php if ($home): ?><rect class="ring" x="<?= $x - 4 ?>" y="<?= $y - 4 ?>" width="74" height="66" rx="6"/></a><?php endif; ?>
<?php if ($w % 2 === 0): ?><path d="M<?= $x - 8 ?> <?= $y + 46 ?>h82M<?= $x - 8 ?> <?= $y + 66 ?>h82M<?= $x - 6 ?> <?= $y + 46 ?>v20M<?= $x + 8 ?> <?= $y + 46 ?>v20M<?= $x + 22 ?> <?= $y + 46 ?>v20M<?= $x + 36 ?> <?= $y + 46 ?>v20M<?= $x + 50 ?> <?= $y + 46 ?>v20M<?= $x + 72 ?> <?= $y + 46 ?>v20" stroke="#7f8fb3" stroke-width="3" fill="none"/><?php endif; ?>
<?php endfor; ?>
<path d="M150 600h480v100H150z" fill="#0a1428"/><path d="M190 624h150v76H190z" fill="#ffd27a"/><path d="M176 606h178l10 26H166z" fill="#fff"/><path d="M192 606h34l-4 26h-36zM260 606h34l2 26h-38zM326 606h28l10 26h-36z" fill="#2746ff"/>
<path d="M430 620h70v80h-70z" fill="#22304f"/><circle cx="490" cy="664" r="3.500" fill="#ffd27a"/>
<g class="tolet"><path d="M548 606v16M604 606v16" stroke="#7f8fb3" stroke-width="3"/><rect x="532" y="622" width="88" height="42" rx="4" fill="#fff"/><text x="576" y="651" text-anchor="middle" font-size="23" font-weight="800" fill="#0f1c38">TO-LET</text></g>
</svg>
<?php if ($first): ?>
<a class="peek" href="property_details.php?id=<?= $first['id'] ?>"><img src="<?= pic($first['image_url'], 480) ?>" alt=""><span><b><?= h($first['title']) ?></b><span><?= h(area_of($first)) ?></span><strong><?= taka($first['price']) ?> a month</strong></span></a>
<?php endif; ?>
</div>
</div>
</section>

<section class="band"><div class="in">
<div class="between"><h2>Newest homes</h2><a class="btn line" href="listings.php">See all <?= $total ?> homes</a></div>
<?php if ($homes): ?><div class="homes"><?php foreach (array_slice($homes, 0, 8) as $home) { echo property_card($home); } ?></div>
<?php else: ?><div class="empty"><h3>No homes are listed yet</h3><p>Do you own one? You can list it for free.</p><a class="btn" href="owners.php">List your home</a></div><?php endif; ?>
</div></section>

<?php if ($areas): ?>
<section class="band dark"><div class="in split">
<div><h2>Pick your part of town</h2><p class="lead mute" style="margin-top:18px">The rent shown is the lowest one listed there today.</p></div>
<ul class="areas">
<?php foreach (array_slice($areas, 0, 7, true) as $area => $prices): ?>
<li><a href="listings.php?location=<?= urlencode($area) ?>"><span><?= h($area) ?></span><small><?= count($prices) ?> <?= count($prices) === 1 ? 'home' : 'homes' ?>, from <?= taka(min($prices)) ?></small></a></li>
<?php endforeach; ?>
</ul>
</div></section>
<?php endif; ?>

<section class="band"><div class="in">
<h2>From first look to moving in</h2>
<div class="cols steps">
<div><svg viewBox="0 0 120 90" aria-hidden="true"><rect x="8" y="10" width="70" height="70" rx="12" fill="#ffd9c7"/><path d="M43 58S25 48 25 36a9 9 0 0 1 18-4 9 9 0 0 1 18 4c0 12-18 22-18 22Z" fill="#ff7a4d"/><path d="m84 44 26 10-11 5-5 12z" fill="#0f1c38"/></svg><h3>Save the ones you like</h3><p>Tap the heart on a home and it waits for you on your dashboard.</p></div>
<div><svg viewBox="0 0 120 90" aria-hidden="true"><rect x="14" y="14" width="92" height="68" rx="12" fill="#ffd9c7"/><path d="M14 26a12 12 0 0 1 12-12h68a12 12 0 0 1 12 12v8H14z" fill="#0f1c38"/><path d="M34 8v14M86 8v14" stroke="#0f1c38" stroke-width="6" stroke-linecap="round"/><rect x="64" y="50" width="22" height="20" rx="5" fill="#ff7a4d"/><path d="M30 48h16M30 64h16" stroke="#e6a68d" stroke-width="6" stroke-linecap="round"/></svg><h3>Book a visit</h3><p>Suggest a day and time. The owner confirms it or offers another in the chat.</p></div>
<div><svg viewBox="0 0 120 90" aria-hidden="true"><circle cx="40" cy="45" r="26" fill="#ff7a4d"/><circle cx="32" cy="45" r="9" fill="#fff"/><path d="M62 38h50v14h-8v12H92V52H62z" fill="#0f1c38"/></svg><h3>Apply and move in</h3><p>Send your application with a short note. You see the answer as soon as the owner decides.</p></div>
</div>
</div></section>

<?php if ($reviews): ?>
<section class="band soft"><div class="in">
<h2>What tenants say</h2>
<div class="cols" style="margin-top:clamp(28px,3.500vw,52px)">
<?php foreach ($reviews as $review): ?>
<blockquote class="said"><?= stars($review['rating']) ?><p><?= h($review['review_text']) ?></p><footer><b><?= h($review['name']) ?></b> on <a href="property_details.php?id=<?= $review['id'] ?>"><?= h($review['title']) ?></a></footer></blockquote>
<?php endforeach; ?>
</div>
</div></section>
<?php endif; ?>

<section class="band field"><div class="in split" style="align-items:end">
<h2>Own a home? Take down the to-let sign.</h2>
<div class="stack-y"><p class="lead">List it for free with up to 8 photos, choose who visits, and compare applications side by side.</p><a class="btn" href="owners.php">List your home</a></div>
</div></section>
<?php page_end();
