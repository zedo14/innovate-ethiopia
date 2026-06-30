<?php
$pageTitle = 'ሃሳብ ያቅርቡ - Innovate Ethiopia';
require_once 'includes/functions.php';
include 'includes/header.php';

$categories = ['ቴክኖሎጂ', 'ግብርና', 'ጤና', 'ትምህርት', 'ኢነርጂ', 'ሌላ'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    
    $errors = [];
    if (empty($name)) $errors[] = 'ሙሉ ስም ያስፈልጋል';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ትክክለኛ ኢሜል ያስፈልጋል';
    if (empty($title)) $errors[] = 'ርዕስ ያስፈልጋል';
    if (empty($description)) $errors[] = 'መግለጫ ያስፈልጋል';
    if (empty($category)) $errors[] = 'ምድብ ይምረጡ';
    
    if (empty($errors)) {
        if (saveIdea($name, $email, $title, $description, $category)) {
            setMessage('✅ ሃሳብዎ በተሳካ ሁኔታ ተልኳል! እናመሰግናለን!', 'success');
            header('Location: ideas.php');
            exit();
        } else {
            setMessage('❌ ሃሳብዎን ለማስቀመጥ አልተቻለም።', 'error');
        }
    } else {
        setMessage('❌ ' . implode('<br>', $errors), 'error');
    }
}
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>📝 አዲስ ሃሳብ ያቅርቡ</h1>
            <p>ሃሳብዎን ያጋሩ እና ለኢትዮጵያ ለውጥ ያበርክቱ</p>
        </div>
    </section>
    <section class="form-section">
        <div class="container">
            <div class="form-card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">👤 ሙሉ ስም <span class="required">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required
                            placeholder="ሙሉ ስምዎን ያስገቡ">
                    </div>
                    <div class="form-group">
                        <label for="email">📧 ኢሜል <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" required
                            placeholder="you@example.com">
                    </div>
                    <div class="form-group">
                        <label for="title">📌 የሃሳብ ርዕስ <span class="required">*</span></label>
                        <input type="text" id="title" name="title" class="form-control" required
                            placeholder="ለሃሳብዎ አጭር ርዕስ">
                    </div>
                    <div class="form-group">
                        <label for="category">📂 ምድብ <span class="required">*</span></label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">-- ምድብ ይምረጡ --</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat; ?>"><?= $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description">📝 ዝርዝር መግለጫ <span class="required">*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="6" required
                            placeholder="ሃሳብዎን በዝርዝር ይግለጹ..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary">📤 ሃሳብ ያስገቡ</button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>