<?php /* Fields shared by add_property.php and edit_property.php. Needs $property and $photos (id => address). */ ?>
<?= csrf_field() ?>
<div class="panel form"><h2>The home</h2>
<label class="f">Title <input name="title" maxlength="255" value="<?= h($property['title'] ?? '') ?>" placeholder="Bright flat near the lake" required></label>
<div class="pair"><label class="f">Address <input name="address" maxlength="255" value="<?= h($property['address'] ?? '') ?>" placeholder="House 12, Road 5, Dhanmondi" required><small>End with the area, so people can find it.</small></label>
<label class="f">City <input name="city" maxlength="100" value="<?= h($property['city'] ?? 'Dhaka') ?>" required></label></div>
<div class="pair four"><label class="f">Bedrooms <input type="number" name="bedrooms" min="0" max="100" value="<?= h($property['bedrooms'] ?? '') ?>" required></label>
<label class="f">Bathrooms <input type="number" name="bathrooms" min="0" max="100" value="<?= h($property['bathrooms'] ?? '') ?>" required></label>
<label class="f">Size in sq ft <input type="number" name="area_sqft" min="0" max="99999" value="<?= h($property['area_sqft'] ?? '') ?>" required></label></div>
<label class="f">Description <textarea name="description" rows="6" maxlength="10000" placeholder="Light, noise, water, parking, who the neighbours are"><?= h($property['description'] ?? '') ?></textarea></label>
<label class="f">What it has <input name="amenities" maxlength="255" value="<?= h($property['amenities'] ?? '') ?>" placeholder="Lift, Generator, Gas line, Parking"><small>Separate with commas.</small></label>
</div>
<div class="stack-y">
<div class="panel form"><h2>Rent and status</h2>
<label class="f">Rent a month in taka <input type="number" name="price" min="1" step="0.01" value="<?= h($property['price'] ?? '') ?>" required></label>
<label class="f">Furnishing <select name="furnished" required><?= options(FURNISHED, $property['furnished'] ?? '') ?></select></label>
<label class="f">Status <select name="status" required><?= options(['listed' => 'Listed, everyone can see it', 'occupied' => 'Rented', 'unlisted' => 'Hidden'], $property['status'] ?? '') ?></select></label>
<label class="f">Free from <input type="date" name="available_from" value="<?= h($property['available_from'] ?? '') ?>"><small>Leave it empty if it is free now.</small></label>
</div>
<div class="panel form"><h2>Photos</h2>
<?php if ($photos): ?><ul class="shots"><?php foreach ($photos as $i => $photo): ?><li><img src="<?= pic($photo, 300) ?>" alt=""><label class="tick"><input type="radio" name="cover" value="<?= $i ?>"<?= $i ? '' : ' checked' ?>>Cover</label><label class="tick"><input type="checkbox" name="remove[]" value="<?= $i ?>">Remove</label></li><?php endforeach; ?></ul><?php endif; ?>
<label class="f drop"><?= $photos ? 'Add more photos' : 'Choose up to 8 photos' ?><input type="file" name="images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple data-show="new-photos"<?= $photos ? '' : ' required' ?>><small>JPG, PNG, WebP or GIF, each under 5 MB.<?= $photos ? '' : ' The first one becomes the cover.' ?></small></label>
<div id="new-photos" class="shots new"></div>
</div>
</div>
