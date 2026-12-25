<?php
include 'includes/header.php';

// 1. Security Check: Ensure user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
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
        (SELECT message FROM messages m_last WHERE (m_last.sender_id = ? AND m_last.receiver_id = other_user.id OR m_last.sender_id = other_user.id AND m_last.receiver_id = ?) AND m_last.property_id = m.property_id ORDER BY m_last.created_at DESC LIMIT 1) as last_message
    FROM messages m
    JOIN properties p ON m.property_id = p.id
    JOIN users other_user ON (m.sender_id = other_user.id OR m.receiver_id = other_user.id)
    WHERE (m.sender_id = ? OR m.receiver_id = ?) AND other_user.id != ?
    GROUP BY m.property_id, other_user.id
    ORDER BY MAX(m.created_at) DESC
";

$stmt_conversations = $conn->prepare($sql_conversations);
$stmt_conversations->bind_param("iiiiii", $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id);
$stmt_conversations->execute();
$conversations = $stmt_conversations->get_result();

// 3. Handle active conversation view
$active_conversation = null;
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
        ORDER BY m.created_at ASC
    ";
    $stmt_messages = $conn->prepare($sql_messages);
    $stmt_messages->bind_param("iiiii", $active_property_id, $current_user_id, $active_user_id, $active_user_id, $current_user_id);
    $stmt_messages->execute();
    $messages = $stmt_messages->get_result();
    $active_title = query("SELECT title FROM properties WHERE id = ?", 'i', $active_property_id)->fetch_assoc()['title'] ?? 'Property';
}
?>

<style>
    .messages-container {
        display: flex;
        height: 80vh;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        overflow: hidden;
    }
    .conversation-list {
        flex: 0 0 350px;
        border-right: 1px solid var(--border-color);
        overflow-y: auto;
    }
    .conversation-item {
        display: flex;
        padding: 15px;
        cursor: pointer;
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.2s;
    }
    .conversation-item:hover {
        background-color: var(--light-gray);
    }
    .conversation-item.active {
        background-color: #e9f5ff;
    }
    .conversation-item img {
        width: 50px;
        height: 50px;
        border-radius: 5px;
        margin-right: 15px;
        object-fit: cover;
    }
    .conversation-item .details {
        overflow: hidden;
    }
    .conversation-item .details .name {
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .conversation-item .details .last-message {
        font-size: 0.9em;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .message-view {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .message-header {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
    }
    .message-body {
        flex-grow: 1;
        padding: 20px;
        overflow-y: auto;
        background-color: #f8f9fa;
    }
    .message-bubble {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 20px;
        margin-bottom: 10px;
        word-wrap: break-word;
    }
    .message-bubble.sent {
        background-color: var(--primary-color);
        color: white;
        margin-left: auto;
        border-bottom-right-radius: 5px;
    }
    .message-bubble.received {
        background-color: #fff;
        border: 1px solid var(--border-color);
        margin-right: auto;
        border-bottom-left-radius: 5px;
    }
    .message-reply-form {
        padding: 20px;
        border-top: 1px solid var(--border-color);
    }
    @media (max-width: 768px) {
        .messages-container {
            flex-direction: column;
            height: auto;
        }
        .conversation-list {
            flex: none;
            max-height: 40vh;
            border-right: none;
        }
        .message-body {
            max-height: 50vh;
        }
    }
</style>

<div class="container my-5">
    <h1 class="mb-4">My Messages</h1>
    <div class="messages-container shadow-sm">
        <!-- Left Column: Conversation List -->
        <div class="conversation-list">
            <?php if ($conversations->num_rows > 0): ?>
                <?php while ($convo = $conversations->fetch_assoc()): 
                    $is_active = (isset($active_property_id) && $active_property_id == $convo['property_id'] && $active_user_id == $convo['other_user_id']);
                ?>
                    <a href="message.php?property_id=<?php echo $convo['property_id']; ?>&user_id=<?php echo $convo['other_user_id']; ?>" class="text-decoration-none text-dark">
                        <div class="conversation-item <?php echo $is_active ? 'active' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($convo['property_image']); ?>" alt="Property Image">
                            <div class="details">
                                <div class="name">
                                    <?php echo htmlspecialchars($convo['other_user_name']); ?>
                                    <?php if ($convo['unread_count'] > 0): ?>
                                        <span class="badge bg-danger ms-2"><?php echo $convo['unread_count']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted"><?php echo htmlspecialchars($convo['property_title']); ?></div>
                                <div class="last-message"><?php echo htmlspecialchars($convo['last_message']); ?></div>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="p-3 text-center text-muted">You have no messages yet.</p>
            <?php endif; ?>
        </div>

        <!-- Right Column: Message View -->
        <div class="message-view">
            <?php if (isset($active_property_id) && $messages): ?>
                <div class="message-header">
                    Conversation about "<?php echo h($active_title); ?>"
                </div>
                <div class="message-body">
                    <?php while ($msg = $messages->fetch_assoc()): ?>
                        <div class="message-bubble <?php echo $msg['sender_id'] == $current_user_id ? 'sent' : 'received'; ?>">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                            <div class="text-end text-muted mt-1" style="font-size: 0.75em;"><?php echo date('M j, g:i A', strtotime($msg['created_at'])); ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="message-reply-form">
                    <form action="send_message.php" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="source" value="messages_page"> 
                        <input type="hidden" name="property_id" value="<?php echo $active_property_id; ?>">
                        <input type="hidden" name="receiver_id" value="<?php echo $active_user_id; ?>">
                        <div class="input-group">
                            <textarea name="message" class="form-control" rows="2" placeholder="Type your reply..." required></textarea>
                            <button class="btn btn-primary" type="submit">Send <i class="bi bi-send-fill"></i></button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100">
                    <div class="text-center text-muted">
                        <i class="bi bi-chat-dots fs-1"></i>
                        <p>Select a conversation to start messaging.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>