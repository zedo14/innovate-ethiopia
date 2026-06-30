<?php
require_once 'includes/functions.php';
$pageTitle = __('upload') . ' - ' . __('app_name');
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $result = uploadFile($_FILES['file'], $user['id']);
    if ($result['success']) {
        updateUser($user['id'], ['profile_image' => $result['filename']]);
        setMessage('✅ ፋይል በተሳካ ሁኔታ ተሰቅሏል!', 'success');
        header('Location: upload.php');
        exit();
    } else {
        setMessage($result['message'] ?? '❌ ፋይል መስቀል አልተሳካም', 'error');
    }
}
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>📤 <?= __('upload'); ?></h1>
            <p><?= __('welcome'); ?></p>
        </div>
    </section>
    <section class="form-section">
        <div class="container">
            <div class="form-card" style="max-width:500px;">
                <?php if (!empty($user['profile_image'])): ?>
                    <div style="text-align:center; margin-bottom:20px;">
                        <img src="uploads/<?= htmlspecialchars($user['profile_image']); ?>" alt="Profile"
                            style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:3px solid #1a3a7a;">
                    </div>
                <?php endif; ?>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="file">📎 <?= __('select_file'); ?></label>
                        <input type="file" id="file" name="file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;">📤 <?= __('upload_file'); ?></button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>