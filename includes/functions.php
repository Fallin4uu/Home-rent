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

/** Shows a message on the next page. $type is success, info, warning or danger. */
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [$type, $message];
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
        redirect(ROOT . 'login.php');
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

const SORTS = ['new' => 'Newest first', 'low' => 'Lowest rent', 'high' => 'Highest rent', 'big' => 'Largest'];
const VISIT_TIMES = ['09:00', '11:00', '13:00', '15:00', '17:00', '19:00'];
const FURNISHED = ['unfurnished' => 'Unfurnished', 'semi-furnished' => 'Semi-furnished', 'furnished' => 'Furnished'];

/** Listed homes that match the filters in $f. Returns [rows, total]. Unknown or odd values are ignored. */
function find_homes(array $f, int $limit, int $offset = 0): array
{
    $text = fn(string $k): string => is_string($f[$k] ?? null) ? trim($f[$k]) : '';
    $number = fn(string $k): int => is_numeric($text($k)) ? max(0, (int) $text($k)) : 0;
    $where = "status = 'listed'";
    $types = '';
    $params = [];
    $add = function (string $sql, string $type, ...$values) use (&$where, &$types, &$params): void {
        $where .= " AND $sql";
        $types .= $type;
        array_push($params, ...$values);
    };
    foreach (preg_split('/[\s,]+/', $text('location'), 6, PREG_SPLIT_NO_EMPTY) as $word) {
        $add('CONCAT_WS(" ", title, address, city) LIKE ?', 's', "%$word%");
    }
    foreach (['bedrooms' => 'bedrooms >= ?', 'bathrooms' => 'bathrooms >= ?', 'min_price' => 'price >= ?', 'max_price' => 'price <= ?'] as $k => $sql) {
        if ($number($k)) {
            $add($sql, 'i', $number($k));
        }
    }
    if (isset(FURNISHED[$text('furnished')])) {
        $add('furnished = ?', 's', $text('furnished'));
    }
    $order = ['low' => 'price', 'high' => 'price DESC', 'big' => 'area_sqft DESC'][$text('sort')] ?? 'created_at DESC';
    $total = (int) query("SELECT COUNT(*) AS n FROM properties WHERE $where", $types, ...$params)->fetch_assoc()['n'];
    $rows = query("SELECT * FROM properties WHERE $where ORDER BY $order, id DESC LIMIT ? OFFSET ?", $types . 'ii', ...[...$params, $limit, $offset]);
    return [$rows->fetch_all(MYSQLI_ASSOC), $total];
}

/** The part of town in an address: "House 123, Road 45, Gulshan 2" gives "Gulshan 2". */
function area_of(array $home): string
{
    $parts = explode(',', $home['address']);
    return trim(end($parts)) ?: $home['city'];
}

function taka($amount): string
{
    return '৳' . number_format((float) $amount);
}

/** Address of a photo, at the size it is shown in. */
function pic(?string $url, int $width = 800): string
{
    $url = (string) $url;
    if (str_starts_with($url, 'https://images.unsplash.com/')) {
        return h(strtok($url, '?') . "?auto=format&fit=crop&q=70&w=$width");
    }
    return h(str_starts_with($url, 'http') ? $url : ROOT . $url);
}

/** All photos of a home, the cover first. */
function photos(array $home): array
{
    $more = array_column(query('SELECT url FROM property_images WHERE property_id = ? ORDER BY id', 'i', $home['id'])->fetch_all(MYSQLI_ASSOC), 'url');
    return array_values(array_unique(array_filter([$home['image_url'], ...$more])));
}

/** One home as a card, used on every page that lists homes. */
function property_card(array $home): string
{
    $id = (int) $home['id'];
    $saved = isset(favorite_ids()[$id]);
    return '<article class="home">
        <a class="pic" href="' . ROOT . "property_details.php?id=$id" . '" tabindex="-1" aria-hidden="true"><img src="' . pic($home['image_url'], 720) . '" alt="" loading="lazy"></a>
        <button type="button" class="save" data-save="' . $id . '" aria-pressed="' . ($saved ? 'true' : 'false') . '" aria-label="Save ' . h($home['title']) . '">' . icon('heart') . '</button>
        <p class="rent">' . taka($home['price']) . ' <small>a month</small></p>
        <h3><a href="' . ROOT . "property_details.php?id=$id" . '">' . h($home['title']) . '</a></h3>
        <p class="mute">' . h(area_of($home) . ', ' . $home['city']) . '</p>
        ' . facts($home) . '
    </article>';
}

function facts(array $home): string
{
    $item = fn(string $icon, string $text): string => '<li>' . icon($icon) . $text . '</li>';
    return '<ul class="facts">' . $item('bed', (int) $home['bedrooms'] . ' bed') . $item('bath', (int) $home['bathrooms'] . ' bath') . $item('area', number_format((int) $home['area_sqft']) . ' sq ft') . '</ul>';
}

function stars($rating): string
{
    $full = (int) round((float) $rating);
    return '<span class="rate" role="img" aria-label="' . $full . ' out of 5">' . str_repeat('★', $full) . '<b>' . str_repeat('★', 5 - $full) . '</b></span>';
}

/** Five stars to choose from. */
function star_input(string $id): string
{
    $html = '<div class="stars">';
    for ($n = 5; $n >= 1; $n--) {
        $html .= "<input type=\"radio\" name=\"rating\" id=\"$id$n\" value=\"$n\" required><label for=\"$id$n\" title=\"$n of 5\">★<span class=\"sr\">$n of 5</span></label>";
    }
    return $html . '</div>';
}

function status_tag(string $status): string
{
    $kind = ['approved' => 'good', 'confirmed' => 'good', 'listed' => 'good', 'pending' => 'wait', 'occupied' => 'wait'][$status] ?? 'off';
    $text = ['pending' => 'Waiting', 'unlisted' => 'Hidden', 'occupied' => 'Rented'][$status] ?? ucfirst($status);
    return "<span class=\"tag $kind\">$text</span>";
}

/** <option> tags for a select. */
function options(array $choices, $selected): string
{
    $html = '';
    foreach ($choices as $value => $label) {
        $html .= '<option value="' . h($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . h($label) . '</option>';
    }
    return $html;
}

function initials(string $name): string
{
    $words = preg_split('/\s+/', trim($name)) ?: [''];
    return h(mb_strtoupper(mb_substr($words[0], 0, 1) . (count($words) > 1 ? mb_substr(end($words), 0, 1) : '')));
}

function count_of(string $sql, string $types = '', ...$params): int
{
    return (int) query($sql, $types, ...$params)->fetch_row()[0];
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
        'available_from' => post('available_from') ?: null,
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
    $date = DateTime::createFromFormat('Y-m-d', (string) $values['available_from']);
    if ($values['available_from'] !== null && (!$date || $date->format('Y-m-d') !== $values['available_from'])) {
        $errors[] = 'Please choose a valid date for when the home is free.';
    }
    if (mb_strlen($values['amenities']) > 255) {
        $errors[] = 'Please keep the amenities under 255 characters.';
    }
    return [$values, $errors];
}

/** Saves the photos sent in $field[]. Returns [paths, error]. When one photo is bad, none are kept. */
function save_photos(string $field, int $limit): array
{
    $files = $_FILES[$field] ?? null;
    $paths = [];
    $error = '';
    foreach (is_array($files['name'] ?? null) ? array_keys($files['name']) : [] as $i) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        // Decide by the file's contents, never by the name the visitor gave it
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        $extension = $files['error'][$i] === UPLOAD_ERR_OK ? $types[@getimagesize($files['tmp_name'][$i])[2] ?? 0] ?? null : null;
        $folder = __DIR__ . '/../uploads';
        $name = bin2hex(random_bytes(16)) . ".$extension";
        if (count($paths) >= $limit) {
            $error = 'A home can have up to 8 photos.';
        } elseif ($files['error'][$i] !== UPLOAD_ERR_OK || $files['size'][$i] > 5 * 1024 * 1024) {
            $error = 'Each photo must be smaller than 5 MB.';
        } elseif (!$extension) {
            $error = 'Please use JPG, PNG, WebP or GIF photos.';
        } elseif ((!is_dir($folder) && !mkdir($folder, 0755, true)) || !move_uploaded_file($files['tmp_name'][$i], "$folder/$name")) {
            $error = 'The photo could not be saved. Please try again.';
        } else {
            $paths[] = "uploads/$name";
        }
    }
    if ($error) {
        array_map('delete_property_image', $paths);
        return [[], $error];
    }
    return [$paths, ''];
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
