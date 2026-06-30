<?php
require_once 'includes/functions.php';
$pageTitle = __('chat') . ' - ' . __('app_name');
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    $receiverId = $_POST['receiver_id'] ?? null;

    if (!empty($message)) {
        sendMessage($user['id'], $user['fullname'], $message, $receiverId);
        header('Location: chat.php');
        exit();
    }
}

$messages = getMessages();
$users = getUsers();
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>💬 <?= __('chat'); ?></h1>
            <p><?= __('welcome'); ?></p>
        </div>
    </section>
    <section class="chat-section">
        <div class="container">
            <div class="chat-container" style="max-width:800px; margin:0 auto;">
                <div class="chat-users" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px;">
                    <a href="chat.php" class="chat-user-btn active">🌐 <?= __('all'); ?></a>
                    <?php foreach ($users as $u): ?>
                        <?php if ($u['id'] != $user['id']): ?>
                            <a href="?user=<?= $u['id']; ?>" class="chat-user-btn">
                                <?= $u['online'] ? '🟢' : '⚪'; ?> <?= htmlspecialchars($u['fullname']); ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="chat-messages"
                    style="background:white; border-radius:16px; padding:20px; height:400px; overflow-y:auto; border:1px solid #e2e8f0;">
                    <?php if (empty($messages)): ?>
                        <p style="text-align:center; color:#94a3b8; padding:40px 0;">💬 <?= __('no_messages'); ?></p>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="chat-message <?= $msg['sender_id'] == $user['id'] ? 'own' : 'other'; ?>"
                                style="margin-bottom:12px; <?= $msg['sender_id'] == $user['id'] ? 'text-align:right;' : ''; ?>">
                                <div
                                    style="display:inline-block; background:<?= $msg['sender_id'] == $user['id'] ? '#1a3a7a' : '#f0f4f8'; ?>; color:<?= $msg['sender_id'] == $user['id'] ? 'white' : '#0f172a'; ?>; padding:10px 16px; border-radius:12px; max-width:80%; text-align:left;">
                                    <strong style="font-size:0.8rem;"><?= htmlspecialchars($msg['sender_name']); ?></strong>
                                    <p style="margin:4px 0 0;"><?= htmlspecialchars($msg['message']); ?></p>
                                    <span
                                        style="font-size:0.6rem; opacity:0.6;"><?= date('h:i A', strtotime($msg['timestamp'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <form method="POST" action="" style="display:flex; gap:10px; margin-top:16px;">
                    <input type="text" name="message" class="form-control" placeholder="<?= __('type_message'); ?>"
                        required>
                    <button type="submit" class="btn-primary">📤 <?= __('send_message'); ?></button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>