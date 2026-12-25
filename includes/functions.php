<?php
/** Escapes text for HTML. */
function h($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): never
{
    header("Location: $to");
    exit;
}

/** Text from a submitted form, trimmed. Never fails on missing or odd input. */
function post(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Shows a message on the next page. $type is a Bootstrap alert type. */
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [$type, $message];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        [$type, $message] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="container mt-4"><div class="alert alert-' . $type . ' mb-0" role="alert">' . h($message) . '</div></div>';
    }
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Hidden field that proves a form was sent from this website. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_ok(): bool
{
    return hash_equals(csrf_token(), post('csrf'));
}

/** Stops anything that is not a genuine form submission and sends the visitor to $back. */
function require_form(string $back): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect($back);
    }
    if (!csrf_ok()) {
        flash('Your session expired. Please try again.', 'danger');
        redirect($back);
    }
}

function logged_in(): bool
{
    return ($_SESSION['loggedin'] ?? false) === true;
}

function has_role(string $role): bool
{
    return logged_in() && $_SESSION['user_type'] === $role;
}

function require_role(string $role): void
{
    if (!has_role($role)) {
        redirect('login.php');
    }
}

/** Runs a prepared query and returns its result (or true for INSERT, UPDATE and DELETE). */
function query(string $sql, string $types = '', ...$params)
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result() ?: true;
}

/** Property ids the visitor has saved, as [id => true]. */
function favorite_ids(): array
{
    static $ids = null;
    if ($ids === null) {
        $ids = logged_in()
            ? array_fill_keys(array_column(query('SELECT property_id FROM favorites WHERE user_id = ?', 'i', $_SESSION['id'])->fetch_all(MYSQLI_ASSOC), 'property_id'), true)
            : [];
    }
    return $ids;
}

/** One property card, used by the home page, the search results and the listings page. */
function property_card(array $row): string
{
    $saved = isset(favorite_ids()[$row['id']]);
    return '
      <div class="col">
        <div class="listing-card position-relative">
          <img src="' . h($row['image_url']) . '" class="card-img-top" alt="' . h($row['title']) . '" loading="lazy">
          <button type="button" class="btn btn-light btn-favorite' . ($saved ? ' text-danger' : '') . '" data-property-id="' . (int) $row['id'] . '" aria-label="Save to favorites" style="position: absolute; top: 10px; right: 10px;">
            <i class="bi ' . ($saved ? 'bi-heart-fill' : 'bi-heart') . '"></i>
          </button>
          <div class="card-body">
            <h5 class="card-title">' . h($row['title']) . '</h5>
            <p class="card-text text-muted"><i class="bi bi-geo-alt-fill"></i> ' . h($row['address']) . '</p>
            <div class="d-flex justify-content-between align-items-center">
              <p class="price mb-0">৳' . number_format((float) $row['price']) . '/mo</p>
              <a href="property_details.php?id=' . (int) $row['id'] . '" class="btn btn-sm btn-outline-primary">Details</a>
            </div>
            <hr>
            <div class="features">
              <span><i class="bi bi-door-open"></i> ' . (int) $row['bedrooms'] . ' Beds</span>
              <span><i class="bi bi-droplet"></i> ' . (int) $row['bathrooms'] . ' Baths</span>
              <span><i class="bi bi-rulers"></i> ' . (int) $row['area_sqft'] . ' sqft</span>
            </div>
          </div>
        </div>
      </div>';
}

/**
 * Reads the add/edit property form. Returns [$values, $errors].
 */
function read_property_form(): array
{
    $values = [
        'title' => post('title'),
        'address' => post('address'),
        'city' => post('city'),
        'price' => post('price'),
        'bedrooms' => post('bedrooms'),
        'bathrooms' => post('bathrooms'),
        'area_sqft' => post('area_sqft'),
        'description' => post('description'),
        'furnished' => post('furnished'),
        'amenities' => post('amenities'),
        'status' => post('status') ?: 'listed',
    ];
    $errors = [];
    foreach (['title' => 255, 'address' => 255, 'city' => 100] as $field => $max) {
        if ($values[$field] === '' || mb_strlen($values[$field]) > $max) {
            $errors[] = "Please enter the $field (up to $max characters).";
        }
    }
    if (!is_numeric($values['price']) || $values['price'] <= 0 || $values['price'] > 99999999) {
        $errors[] = 'Please enter a valid monthly price.';
    }
    foreach (['bedrooms' => 100, 'bathrooms' => 100, 'area_sqft' => 99999] as $field => $max) {
        if (!ctype_digit($values[$field]) || (int) $values[$field] > $max) {
            $errors[] = 'Please enter a valid number for ' . str_replace('_sqft', ' (sqft)', $field) . '.';
        }
    }
    if (!in_array($values['furnished'], ['furnished', 'unfurnished', 'semi-furnished'], true)) {
        $errors[] = 'Please choose whether the property is furnished.';
    }
    if (!in_array($values['status'], ['listed', 'occupied', 'unlisted'], true)) {
        $errors[] = 'Please choose a valid status.';
    }
    if (mb_strlen($values['amenities']) > 255) {
        $errors[] = 'Please keep the amenities under 255 characters.';
    }
    return [$values, $errors];
}

/** Saves an uploaded property photo. Returns [path, error]; both are empty when nothing was uploaded. */
function save_property_image(string $field): array
{
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['', ''];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        return ['', 'The photo could not be uploaded. Please use one smaller than 5 MB.'];
    }
    // Decide by the file's contents, never by the name the visitor gave it
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
    $extension = $types[@getimagesize($file['tmp_name'])[2] ?? 0] ?? null;
    if (!$extension) {
        return ['', 'Invalid file type. Only JPG, PNG and GIF photos are allowed.'];
    }
    $folder = __DIR__ . '/../uploads';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . ".$extension";
    if (!move_uploaded_file($file['tmp_name'], "$folder/$name")) {
        return ['', 'The photo could not be saved. Please try again.'];
    }
    return ["uploads/$name", ''];
}

/** Deletes a photo this site uploaded. Photos on other websites are left alone. */
function delete_property_image(?string $url): void
{
    $path = __DIR__ . '/../uploads/' . basename((string) $url);
    if (str_starts_with((string) $url, 'uploads/') && is_file($path)) {
        unlink($path);
    }
}

/**
 * Simulates an NID verification process.
 *
 * IMPORTANT: This is a DUMMY function for demonstration purposes ONLY.
 * In a real-world application, you MUST integrate with an official
 * government or a licensed third-party API (e.g., Porichoy) for NID verification.
 * Storing and validating NID data is a sensitive operation.
 *
 * @param string $nid The NID number to verify.
 * @return bool True if the NID has a valid format (10, 13 or 17 digits), false otherwise.
 */
function verifyNID($nid)
{
    return preg_match('/^(\d{10}|\d{13}|\d{17})$/', $nid) === 1;
}
