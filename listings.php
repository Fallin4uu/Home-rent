<?php
require 'config/db.php';

$per_page = 12;
$value = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$filters = array_filter(array_combine(
    $keys = ['location', 'bedrooms', 'bathrooms', 'min_price', 'max_price', 'furnished', 'sort'],
    array_map($value, $keys)
), fn($v) => $v !== '' && $v !== '0');
$page = max(1, (int) $value('page'));
[$homes, $total] = find_homes($filters, $per_page, ($page - 1) * $per_page);
$pages = (int) ceil($total / $per_page);

$location = $filters['location'] ?? '';
page_start($location ? "Homes to rent in $location" : 'Homes to rent');
page_head($location ? "Homes in $location" : 'Homes to rent');
?>
<div class="in browse">
<form class="filters" id="filters">
<label class="f">Area or street <input name="location" value="<?= h($location) ?>" placeholder="Dhanmondi"></label>
<div class="f">Bedrooms
<div class="pills"><?php foreach (['' => 'Any', 1 => '1+', 2 => '2+', 3 => '3+', 4 => '4+'] as $n => $label): ?><label><input type="radio" name="bedrooms" value="<?= $n ?>"<?= (string) $n === ($filters['bedrooms'] ?? '') ? ' checked' : '' ?>><?= $label ?></label><?php endforeach; ?></div></div>
<div class="f">Bathrooms
<div class="pills"><?php foreach (['' => 'Any', 1 => '1+', 2 => '2+', 3 => '3+'] as $n => $label): ?><label><input type="radio" name="bathrooms" value="<?= $n ?>"<?= (string) $n === ($filters['bathrooms'] ?? '') ? ' checked' : '' ?>><?= $label ?></label><?php endforeach; ?></div></div>
<div class="form pair-only"><div class="pair two"><label class="f">Rent from <input type="number" name="min_price" min="0" step="1000" value="<?= h($filters['min_price'] ?? '') ?>" placeholder="৳0"></label><label class="f">Rent up to <input type="number" name="max_price" min="0" step="1000" value="<?= h($filters['max_price'] ?? '') ?>" placeholder="Any"></label></div></div>
<label class="f">Furnishing <select name="furnished"><?= options(['' => 'Any'] + FURNISHED, $filters['furnished'] ?? '') ?></select></label>
<label class="f">Sort by <select name="sort"><?= options(SORTS, $filters['sort'] ?? 'new') ?></select></label>
<div class="row"><button class="btn">Show homes</button><a class="link" href="listings.php">Clear all</a></div>
</form>
<div id="results" aria-live="polite">
<p class="found"><b><?= $total ?></b> <?= $total === 1 ? 'home' : 'homes' ?><?= $filters ? ' match your search' : ' to rent' ?></p>
<?php if ($homes): ?>
<div class="homes"><?php foreach ($homes as $home) { echo property_card($home); } ?></div>
<?php else: ?>
<div class="empty"><h3>Nothing matches yet</h3><p>Try a higher rent, fewer bedrooms or a wider area.</p><a class="btn" href="listings.php">Show all homes</a></div>
<?php endif; ?>
<?php if ($pages > 1): ?>
<nav class="pages" aria-label="Pages"><?php for ($i = 1; $i <= $pages; $i++): ?><a href="listings.php?<?= h(http_build_query(['page' => $i] + $filters)) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a><?php endfor; ?></nav>
<?php endif; ?>
</div>
</div>
<?php page_end();
