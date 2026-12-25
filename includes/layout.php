<?php
// The parts every page shares: top bar, messages and footer.

function icon(string $name): string
{
    return "<svg class=\"i\" aria-hidden=\"true\"><use href=\"#i-$name\"/></svg>";
}

function dashboard_url(): string
{
    return ROOT . (has_role('admin') ? 'admin/index.php' : 'dashboard_' . $_SESSION['user_type'] . '.php');
}

/** Prints everything above the page's own content. */
function page_start(string $title, string $description = 'Find a home to rent in Dhaka. Search by area, rent and size, book a visit and apply online.'): void
{
    $here = basename($_SERVER['SCRIPT_NAME']);
    $current = fn(string $page): string => $page === $here ? ' aria-current="page"' : '';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> | HomeRent</title>
<meta name="description" content="<?= h($description) ?>">
<meta name="theme-color" content="#ff7a4d">
<meta name="csrf" content="<?= csrf_token() ?>">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%23ff7a4d'/%3E%3Cpath d='M8 26V13l8-6 8 6v13h-5v-7h-6v7z' fill='%230f1c38'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wdth,wght@75..125,200..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ROOT ?>public/css/style.css">
<script src="<?= ROOT ?>public/js/site.js" defer></script>
</head>
<body data-root="<?= ROOT ?>">
<?php readfile(__DIR__ . '/icons.svg'); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
<a class="logo" href="<?= ROOT ?>index.php">HomeRent</a>
<div class="sheet" id="sheet">
<nav class="menu" aria-label="Main"><i></i>
<?php foreach (['listings.php' => 'Homes', 'owners.php' => 'For owners', 'faq.php' => 'Help', 'about.php' => 'About', 'contact.php' => 'Contact'] as $page => $label): ?>
<a href="<?= ROOT . $page ?>"<?= $current($page) ?>><?= $label ?></a>
<?php endforeach; ?>
</nav>
<?php if (logged_in()):
    $unread = count_of('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0', 'i', $_SESSION['id']); ?>
<details class="who">
<summary><?= h($_SESSION['name']) ?><?= $unread ? "<span class=\"count\">$unread</span>" : icon('down') ?></summary>
<ul>
<li><a href="<?= dashboard_url() ?>"<?= $current(basename(dashboard_url())) ?>>Dashboard</a></li>
<?php if (!has_role('admin')): ?><li><a href="<?= ROOT ?>message.php"<?= $current('message.php') ?>>Messages <?= $unread ? "<span class=\"count\">$unread</span>" : '' ?></a></li><?php endif; ?>
<li><a href="<?= ROOT ?>profile.php"<?= $current('profile.php') ?>>Profile and password</a></li>
<li><a href="<?= ROOT ?>logout.php">Log out</a></li>
</ul>
</details>
<?php else: ?>
<nav class="menu" aria-label="Account"><a href="<?= ROOT ?>login.php">Log in</a></nav>
<a class="btn" href="<?= ROOT ?>signup.php">Sign up</a>
<?php endif; ?>
</div>
<button class="burger" type="button" aria-expanded="false" aria-controls="sheet" aria-label="Menu"><?= icon('menu') ?></button>
</header>
<?php
    if (!empty($_SESSION['flash'])) {
        [$type, $message] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $class = ['danger' => 'bad', 'warning' => 'warn', 'info' => 'info'][$type] ?? '';
        echo '<div class="say toast ' . $class . '" role="status"><span>' . h($message) . '</span><button type="button" aria-label="Close">' . icon('x') . '</button></div>';
    }
    echo '<main id="main">';
}

/** The coloured band with the page's heading. */
function page_head(string $title, string $text = '', string $extra = ''): void
{
    echo '<header class="head"><div class="in"><h1>' . h($title) . '</h1>' . ($text ? '<p class="lead">' . h($text) . '</p>' : '') . $extra . '</div></header>';
}

/** Problems with a form, shown above it. */
function show_errors(array $errors): void
{
    if ($errors) {
        echo '<div class="say bad" role="alert"><div>' . implode('<br>', array_map('h', $errors)) . '</div></div>';
    }
}

function page_end(): void
{
    ?>
</main>
<footer class="foot"><div class="in">
<div class="cols">
<div><h3>Renting</h3><ul><li><a href="<?= ROOT ?>listings.php">All homes</a></li><li><a href="<?= ROOT ?>listings.php?max_price=30000">Under ৳30,000</a></li><li><a href="<?= ROOT ?>listings.php?furnished=furnished">Furnished homes</a></li></ul></div>
<div><h3>Owners</h3><ul><li><a href="<?= ROOT ?>owners.php">List your home</a></li><li><a href="<?= ROOT ?>signup.php?as=owner">Open an owner account</a></li></ul></div>
<div><h3>HomeRent</h3><ul><li><a href="<?= ROOT ?>about.php">About</a></li><li><a href="<?= ROOT ?>faq.php">Help</a></li><li><a href="<?= ROOT ?>contact.php">Contact</a></li></ul></div>
<div><h3>Rules</h3><ul><li><a href="<?= ROOT ?>terms.php">Terms</a></li><li><a href="<?= ROOT ?>privacy.php">Privacy</a></li></ul></div>
</div>
<a class="word" href="<?= ROOT ?>index.php" aria-label="HomeRent home page">HomeRent</a>
<div class="end"><p>&copy; <?= date('Y') ?> HomeRent. The homes, people and reviews shown are samples.</p><p>Designed and built by <a href="https://ashfaqaraf.github.io/">Ashfaq Rahman Khan Araf</a></p></div>
</div></footer>
</body>
</html>
<?php
}
