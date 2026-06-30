<?php
$pageTitle = 'አግኙን - Innovate Ethiopia';
require_once 'includes/functions.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        setMessage('✅ መልእክትዎ ተልኳል! በቅርቡ እናገኝዎታለን!', 'success');
    } else {
        setMessage('❌ እባክዎ ሁሉንም መስኮች ይሙሉ።', 'error');
    }
}
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>📞 አግኙን</h1>
            <p>ማንኛውም ጥያቄ ወይም አስተያየት ካለዎት ያነጋግሩን</p>
        </div>
    </section>
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-form">
                    <div class="form-card">
                        <h3>📝 መልእክት ይላኩ</h3>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="name">👤 ስም</label>
                                <input type="text" id="name" name="name" class="form-control" required
                                    placeholder="ሙሉ ስምዎ">
                            </div>
                            <div class="form-group">
                                <label for="email">📧 ኢሜል</label>
                                <input type="email" id="email" name="email" class="form-control" required
                                    placeholder="you@example.com">
                            </div>
                            <div class="form-group">
                                <label for="message">📝 መልእክት</label>
                                <textarea id="message" name="message" class="form-control" rows="5" required
                                    placeholder="መልእክትዎን ይጻፉ..."></textarea>
                            </div>
                            <button type="submit" class="btn-primary">📤 መልእክት ይላኩ</button>
                        </form>
                    </div>
                </div>
                <div class="contact-info">
                    <div class="info-card">
                        <h3>📍 አድራሻ</h3>
                        <p>🏛️ የኢኖቬሽንና ቴክኖሎጂ ሚኒስቴር</p>
                        <p>አዲስ አበባ፣ ኢትዮጵያ</p>
                        <hr>
                        <p>📧 info@innovate.et</p>
                        <p>📞 +251-111-223-344</p>
                        <hr>
                        <h4>🕐 የስራ ሰዓት</h4>
                        <p>ሰኞ - አርብ: 8:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>