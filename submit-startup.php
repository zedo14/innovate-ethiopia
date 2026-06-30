<?php
$pageTitle = 'ስታርትአፕ ያስገቡ - Innovate Ethiopia';
require_once 'includes/functions.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $funding = trim($_POST['funding'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'ሙሉ ስም ያስፈልጋል';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ትክክለኛ ኢሜል ያስፈልጋል';
    if (empty($company)) $errors[] = 'የኩባንያ ስም ያስፈልጋል';
    if (empty($description)) $errors[] = 'መግለጫ ያስፈልጋል';
    if (empty($location)) $errors[] = 'ቦታ ያስፈልጋል';

    if (empty($errors)) {
        if (saveStartup($name, $email, $company, $description, $location, $funding)) {
            setMessage('✅ ስታርትአፕዎ በተሳካ ሁኔታ ተልኳል!', 'success');
            header('Location: startups.php');
            exit();
        } else {
            setMessage('❌ ስታርትአፕዎን ለማስቀመጥ አልተቻለም።', 'error');
        }
    } else {
        setMessage('❌ ' . implode('<br>', $errors), 'error');
    }
}
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>🚀 አዲስ ስታርትአፕ ያስገቡ</h1>
            <p>ስታርትአፕዎን ያጋሩ እና ድጋፍ ያግኙ</p>
        </div>
    </section>
    <section class="form-section">
        <div class="container">
            <div class="form-card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">👤 ሙሉ ስም <span class="required">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="ሙሉ ስምዎ">
                    </div>
                    <div class="form-group">
                        <label for="email">📧 ኢሜል <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" required
                            placeholder="you@example.com">
                    </div>
                    <div class="form-group">
                        <label for="company">🏢 የኩባንያ ስም <span class="required">*</span></label>
                        <input type="text" id="company" name="company" class="form-control" required
                            placeholder="የስታርትአፕዎ ስም">
                    </div>
                    <div class="form-group">
                        <label for="location">📍 ቦታ <span class="required">*</span></label>
                        <input type="text" id="location" name="location" class="form-control" required
                            placeholder="ከተማ/ክልል">
                    </div>
                    <div class="form-group">
                        <label for="funding">💰 የገንዘብ ድጋፍ</label>
                        <input type="text" id="funding" name="funding" class="form-control" placeholder="$500,000">
                    </div>
                    <div class="form-group">
                        <label for="description">📝 መግለጫ <span class="required">*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="6" required
                            placeholder="ስታርትአፕዎን በዝርዝር ይግለጹ..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary">🚀 ስታርትአፕ ያስገቡ</button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>