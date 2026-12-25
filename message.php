<?php
require 'config/db.php';
if (!logged_in()) {
    redirect('login.php');
}
$current_user_id = $_SESSION['id'];

// 2. Fetch all unique conversations for the current user
$sql_conversations = "
    SELECT 
        m.property_id,
        p.title as property_title,
        p.image_url as property_image,
        other_user.id as other_user_id,
        other_user.name as other_user_name,
        (SELECT COUNT(*) FROM messages m_unread WHERE m_unread.receiver_id = ? AND m_unread.sender_id = other_user.id AND m_unread.property_id = m.property_id AND m_unread.is_read = 0) as unread_count,
        (SELECT message FROM messages m_last WHERE (m_last.sender_id = ? AND m_last.receiver_id = other_user.id OR m_last.sender_id = other_user.id AND m_last.receiver_id = ?) AND m_last.property_id = m.property_id ORDER BY m_last.id DESC LIMIT 1) as last_message
    FROM messages m
    JOIN properties p ON m.property_id = p.id
    JOIN users other_user ON (m.sender_id = other_user.id OR m.receiver_id = other_user.id)
    WHERE (m.sender_id = ? OR m.receiver_id = ?) AND other_user.id != ?
    GROUP BY m.property_id, other_user.id
    ORDER BY MAX(m.id) DESC
";

$stmt_conversations = $conn->prepare($sql_conversations);
$stmt_conversations->bind_param("iiiiii", $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id);
$stmt_conversations->execute();
$conversations = $stmt_conversations->get_result()->fetch_all(MYSQLI_ASSOC);

// 3. Handle active conversation view
$messages = null;
if (isset($_GET['property_id']) && isset($_GET['user_id'])) {
    $active_property_id = intval($_GET['property_id']);
    $active_user_id = intval($_GET['user_id']);

    // Mark messages as read for this conversation
    $update_sql = "UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND sender_id = ? AND property_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("iii", $current_user_id, $active_user_id, $active_property_id);
    $update_stmt->execute();

    // Fetch messages for the active conversation
    $sql_messages = "
        SELECT m.*, u.name as sender_name 
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.property_id = ? AND ((m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?))
        ORDER BY m.id
    ";
    $stmt_messages = $conn->prepare($sql_messages);
    $stmt_messages->bind_param("iiiii", $active_property_id, $current_user_id, $active_user_id, $active_user_id, $current_user_id);
    $stmt_messages->execute();
    $messages = $stmt_messages->get_result();
    $title = query('SELECT title FROM properties WHERE id = ?', 'i', $active_property_id)->fetch_assoc()['title'] ?? null;
    $other = query('SELECT name FROM users WHERE id = ?', 'i', $active_user_id)->fetch_assoc()['name'] ?? null;
    // Names are shown only to people who have a home, an application or a message in common
    $known = $messages->num_rows > 0 || count_of('SELECT COUNT(*) FROM properties p LEFT JOIN rental_applications a ON a.property_id = p.id LEFT JOIN viewings v ON v.property_id = p.id
        WHERE p.id = ? AND ((p.owner_id = ? AND ? IN (a.renter_id, v.renter_id)) OR (p.owner_id = ? AND ? <> p.owner_id))', 'iiiii', $active_property_id, $current_user_id, $active_user_id, $active_user_id, $current_user_id);
    if (!$title || !$other || !$known) {
        redirect('message.php');
    }
}
page_start('Messages');
page_head('Messages');
?>
<div class="band tight"><div class="in">
<?php if (!$conversations && !$messages): ?>
<div class="empty"><h3>No conversations yet</h3><p><?= has_role('owner') ? 'Questions from renters appear here.' : 'Open a home and use Ask to write to its owner.' ?></p><?php if (has_role('renter')): ?><a class="btn" href="listings.php">Browse homes</a><?php endif; ?></div>
<?php else: ?>
<div class="chat">
<nav aria-label="Conversations"><?php foreach ($conversations as $c): $on = $messages && $active_property_id == $c['property_id'] && $active_user_id == $c['other_user_id']; ?>
<a href="message.php?property_id=<?= $c['property_id'] ?>&amp;user_id=<?= $c['other_user_id'] ?>"<?= $on ? ' aria-current="true"' : '' ?>><img src="<?= pic($c['property_image'], 160) ?>" alt=""><span><b><?= h($c['other_user_name']) ?></b><small class="mute"><?= h($c['property_title']) ?></small><small class="mute"><?= h($c['last_message']) ?></small></span><?= $c['unread_count'] && !$on ? "<span class=\"count\">{$c['unread_count']}</span>" : '' ?></a>
<?php endforeach; ?></nav>
<section><?php if ($messages): ?>
<header><h3><?= h($other) ?></h3><p class="mute">About <a href="property_details.php?id=<?= $active_property_id ?>"><?= h($title) ?></a></p></header>
<div class="talk"><?php if (!$messages->num_rows): ?><p class="mute">Write the first message.</p><?php endif; ?><?php while ($m = $messages->fetch_assoc()): ?><div class="bub<?= $m['sender_id'] == $current_user_id ? ' me' : '' ?>"><?= nl2br(h($m['message'])) ?><time><?= date('j M, g:i a', strtotime($m['created_at'])) ?></time></div><?php endwhile; ?></div>
<form action="send_message.php" method="post"><?= csrf_field() ?><input type="hidden" name="source" value="messages_page"><input type="hidden" name="property_id" value="<?= $active_property_id ?>"><input type="hidden" name="receiver_id" value="<?= $active_user_id ?>"><textarea name="message" maxlength="5000" aria-label="Your message" placeholder="Write a message" required></textarea><button class="btn act" aria-label="Send"><?= icon('send') ?></button></form>
<?php else: ?><div class="talk"><p class="mute" style="margin:auto">Choose a conversation.</p></div><?php endif; ?></section>
</div>
<?php endif; ?>
</div></div>
<?php page_end();
