<?php
include 'admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_form('contact_messages.php');
    query("UPDATE contact_messages SET is_read = 1 WHERE id = ?", 'i', (int) post('id'));
    redirect('contact_messages.php');
}
$contact_messages = query("SELECT * FROM contact_messages ORDER BY is_read, created_at DESC LIMIT 200");
?>

<div class="container my-5">
    <h2 class="mb-4">Contact Messages</h2>
    <?php if ($contact_messages->num_rows === 0): ?>
        <div class="alert alert-info">No messages yet.</div>
    <?php endif; ?>
    <?php while ($message = $contact_messages->fetch_assoc()): ?>
        <div class="card mb-3 <?php echo $message['is_read'] ? '' : 'border-primary'; ?>">
            <div class="card-body">
                <h5 class="card-title"><?php echo h($message['subject']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <?php echo h($message['name']); ?>, <a href="mailto:<?php echo h($message['email']); ?>"><?php echo h($message['email']); ?></a>,
                    <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?>
                </h6>
                <p class="card-text"><?php echo nl2br(h($message['message'])); ?></p>
                <?php if (!$message['is_read']): ?>
                    <form method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                        <button class="btn btn-sm btn-outline-primary">Mark as read</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'admin_footer.php'; ?>
