<?php /* Fields shared by add_property.php and edit_property.php. Needs $property (current values). */ ?>
<div class="mb-3">
    <label for="title" class="form-label">Property Title</label>
    <input type="text" name="title" id="title" class="form-control" maxlength="255" value="<?php echo h($property['title'] ?? ''); ?>" required>
</div>
<div class="row">
    <div class="col-md-8 mb-3">
        <label for="address" class="form-label">Address</label>
        <input type="text" name="address" id="address" class="form-control" maxlength="255" value="<?php echo h($property['address'] ?? ''); ?>" required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="city" class="form-label">City</label>
        <input type="text" name="city" id="city" class="form-control" maxlength="100" value="<?php echo h($property['city'] ?? 'Dhaka'); ?>" required>
    </div>
</div>
<div class="row">
    <div class="col-6 col-md-3 mb-3">
        <label for="price" class="form-label">Price (BDT / month)</label>
        <input type="number" name="price" id="price" class="form-control" min="1" step="0.01" value="<?php echo h($property['price'] ?? ''); ?>" required>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <label for="bedrooms" class="form-label">Bedrooms</label>
        <input type="number" name="bedrooms" id="bedrooms" class="form-control" min="0" max="100" value="<?php echo h($property['bedrooms'] ?? ''); ?>" required>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <label for="bathrooms" class="form-label">Bathrooms</label>
        <input type="number" name="bathrooms" id="bathrooms" class="form-control" min="0" max="100" value="<?php echo h($property['bathrooms'] ?? ''); ?>" required>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <label for="area_sqft" class="form-label">Area (sqft)</label>
        <input type="number" name="area_sqft" id="area_sqft" class="form-control" min="0" max="99999" value="<?php echo h($property['area_sqft'] ?? ''); ?>" required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="furnished" class="form-label">Furnishing</label>
        <select name="furnished" id="furnished" class="form-select" required>
            <?php foreach (['unfurnished' => 'Unfurnished', 'semi-furnished' => 'Semi-furnished', 'furnished' => 'Furnished'] as $value => $label): ?>
                <option value="<?php echo $value; ?>" <?php echo ($property['furnished'] ?? '') === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            <?php foreach (['listed' => 'Listed (visible to renters)', 'occupied' => 'Occupied', 'unlisted' => 'Unlisted (hidden)'] as $value => $label): ?>
                <option value="<?php echo $value; ?>" <?php echo ($property['status'] ?? '') === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<div class="mb-3">
    <label for="amenities" class="form-label">Amenities (separate with commas)</label>
    <input type="text" name="amenities" id="amenities" class="form-control" maxlength="255" placeholder="Parking, Lift, Generator" value="<?php echo h($property['amenities'] ?? ''); ?>">
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" class="form-control" rows="5"><?php echo h($property['description'] ?? ''); ?></textarea>
</div>
