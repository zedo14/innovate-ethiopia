<?php
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'fullname' => trim($_POST['fullname'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'fayda_card' => trim($_POST['fayda_card'] ?? ''),
        'what_i_do' => trim($_POST['what_i_do'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'role' => 'customer'
    ];

    $errors = [];
    if (empty($data['fullname'])) $errors[] = __('fullname') . ' ያስፈልጋል';
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = __('email') . ' ያስፈልጋል';
    if (empty($data['phone'])) $errors[] = __('phone') . ' ያስፈልጋል';
    if (empty($data['location'])) $errors[] = __('location') . ' ያስፈልጋል';
    if (empty($data['fayda_card'])) $errors[] = __('fayda_card') . ' ያስፈልጋል';
    if (strlen($data['password']) < 6) $errors[] = __('password') . ' ቢያንስ 6 ቁምፊ ሊኖረው ይገባል';
    if ($_POST['password'] !== $_POST['confirm_password']) $errors[] = __('confirm_password') . ' አይዛመድም';

    if (empty($errors)) {
        $result = registerUser($data);
        if ($result['success']) {
            setMessage($result['message'], 'success');
            header('Location: login.php');
            exit();
        } else {
            setMessage($result['message'], 'error');
        }
    } else {
        setMessage('❌ ' . implode('<br>', $errors), 'error');
    }
}

$pageTitle = __('register') . ' - ' . __('app_name');
include 'includes/header.php';
?>
<style>
/* ============================================================
   ዘመናዊ ምዝገባ ገጽ - አኒሜሽን ያለው
   ============================================================ */

/* ===== አኒሜሽኖች ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.95);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {

    0%,
    100% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.05);
    }
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0px);
    }

    50% {
        transform: translateY(-10px);
    }
}

@keyframes shimmer {
    0% {
        background-position: -200% 0;
    }

    100% {
        background-position: 200% 0;
    }
}

@keyframes gradientMove {

    0%,
    100% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }

    50% {
        opacity: 1;
        transform: scale(1.05);
    }

    70% {
        transform: scale(0.9);
    }

    100% {
        transform: scale(1);
    }
}

/* ===== ገጽ ርዕስ ===== */
.page-header-register {
    background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 40%, #8b5cf6 70%, #ec4899 100%);
    background-size: 300% 300%;
    padding: 40px 0 30px;
    color: white;
    text-align: center;
    animation: gradientMove 8s ease-in-out infinite;
    border-radius: 0 0 40px 40px;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.page-header-register::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
    animation: pulse 4s ease-in-out infinite;
    pointer-events: none;
}

.page-header-register::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #fcd34d, #f59e0b, #ec4899, #8b5cf6, #3b82f6, #fcd34d);
    background-size: 300% 100%;
    animation: shimmer 3s ease-in-out infinite;
}

.page-header-register h1 {
    font-size: 2.2rem;
    font-weight: 800;
    animation: bounceIn 0.8s ease-out;
    position: relative;
    z-index: 1;
}

.page-header-register h1 .header-icon {
    display: inline-block;
    animation: float 3s ease-in-out infinite;
}

.page-header-register p {
    font-size: 1.1rem;
    opacity: 0.9;
    animation: fadeInUp 0.8s ease-out 0.3s both;
    position: relative;
    z-index: 1;
}

/* ===== ምዝገባ ካርድ ===== */
.register-card {
    max-width: 650px;
    margin: 0 auto;
    background: white;
    padding: 40px 35px;
    border-radius: 24px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    animation: fadeInUp 0.7s ease-out 0.3s both;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.register-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #1a3a7a, #3b82f6, #8b5cf6, #ec4899, #f59e0b);
    background-size: 300% 100%;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.6s ease;
}

.register-card:hover::before {
    transform: scaleX(1);
    animation: shimmer 2s ease-in-out infinite;
}

.register-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.12);
    border-color: #3b82f6;
}

.register-card .register-icon {
    text-align: center;
    font-size: 3rem;
    margin-bottom: 12px;
    animation: float 4s ease-in-out infinite;
}

.register-card .register-title {
    text-align: center;
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.register-card .register-subtitle {
    text-align: center;
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 24px;
}

/* ===== ፎርም መስኮች ===== */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-group-register {
    margin-bottom: 16px;
    animation: slideInLeft 0.5s ease-out forwards;
    opacity: 0;
}

.form-group-register:nth-child(1) {
    animation-delay: 0.05s;
}

.form-group-register:nth-child(2) {
    animation-delay: 0.10s;
}

.form-group-register:nth-child(3) {
    animation-delay: 0.15s;
}

.form-group-register:nth-child(4) {
    animation-delay: 0.20s;
}

.form-group-register:nth-child(5) {
    animation-delay: 0.25s;
}

.form-group-register:nth-child(6) {
    animation-delay: 0.30s;
}

.form-group-register:nth-child(7) {
    animation-delay: 0.35s;
}

.form-group-register:nth-child(8) {
    animation-delay: 0.40s;
}

.form-group-register label {
    display: block;
    font-weight: 600;
    font-size: 0.85rem;
    color: #0f172a;
    margin-bottom: 4px;
}

.form-group-register label .required {
    color: #ef4444;
}

.form-control-register {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    font-family: inherit;
    background: #f8fafc;
    box-sizing: border-box;
}

.form-control-register:focus {
    border-color: #3b82f6;
    outline: none;
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
    transform: scale(1.01);
}

.form-control-register::placeholder {
    color: #94a3b8;
}

/* ===== ቁልፍ ===== */
.btn-register-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #1a3a7a, #3b82f6);
    background-size: 200% 200%;
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
    margin-top: 8px;
}

.btn-register-submit::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
    transition: left 0.6s ease;
}

.btn-register-submit:hover::before {
    left: 100%;
}

.btn-register-submit:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 12px 40px rgba(26, 58, 122, 0.3);
    background-position: 100% 50%;
}

.btn-register-submit:active {
    transform: scale(0.95);
}

.btn-register-submit .btn-icon {
    display: inline-block;
    animation: float 2s ease-in-out infinite;
}

/* ===== ግርጌ ===== */
.register-footer {
    text-align: center;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
    animation: fadeInUp 0.5s ease-out 0.5s both;
}

.register-footer .text {
    color: #64748b;
    font-size: 0.9rem;
}

.register-footer .link {
    color: #3b82f6;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.register-footer .link:hover {
    color: #1a3a7a;
    text-decoration: underline;
}

/* ===== ማሳወቂያ ===== */
.alert {
    padding: 14px 20px;
    border-radius: 12px;
    margin: 20px auto;
    max-width: 650px;
    font-weight: 500;
    text-align: center;
    animation: fadeInUp 0.5s ease-out;
}

.alert-success {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #86efac;
}

.alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* ===== ሞባይል ምላሽ ===== */
@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .register-card {
        padding: 24px 20px;
        border-radius: 18px;
    }

    .page-header-register {
        padding: 30px 0 25px;
        border-radius: 0 0 25px 25px;
    }

    .page-header-register h1 {
        font-size: 1.6rem;
    }

    .register-card .register-title {
        font-size: 1.2rem;
    }

    .register-card .register-icon {
        font-size: 2.5rem;
    }
}

@media (max-width: 480px) {
    .register-card {
        padding: 16px 14px;
        border-radius: 14px;
    }

    .page-header-register {
        padding: 20px 0 18px;
        border-radius: 0 0 20px 20px;
    }

    .page-header-register h1 {
        font-size: 1.3rem;
    }

    .form-control-register {
        padding: 8px 12px;
        font-size: 0.85rem;
    }

    .btn-register-submit {
        padding: 12px;
        font-size: 0.9rem;
    }



    .register-card .register-title {
        font-size: 1rem;
    }

    .register-card .register-icon {
        font-size: 2rem;
    }
}
</style>

<main>
    <!-- ===== ገጽ ርዕስ ===== -->
    <section class="page-header-register">
        <div class="container">
            <h1><span class="header-icon">📝</span> <?= __('register'); ?></h1>
            <p><?= __('welcome'); ?></p>
        </div>
    </section>

    <!-- ===== ማሳወቂያ ===== -->
    <?php $msg = getMessage();
    if ($msg): ?>
    <div class="alert alert-<?= $msg['type']; ?>">
        <?= htmlspecialchars($msg['message']); ?>
    </div>
    <?php endif; ?>

    <!-- ===== ምዝገባ ፎርም ===== -->
    <section style="padding: 20px 0 40px;">
        <div class="container">
            <div class="register-card">
                <div class="register-icon">🚀</div>
                <div class="register-title"><?= __('register'); ?></div>
                <div class="register-subtitle"><?= __('welcome'); ?></div>

                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group-register">
                            <label for="fullname">👤 <?= __('fullname'); ?> <span class="required">*</span></label>
                            <input type="text" id="fullname" name="fullname" class="form-control-register" required
                                placeholder="<?= __('fullname'); ?>">
                        </div>
                        <div class="form-group-register">
                            <label for="email">📧 <?= __('email'); ?> <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-control-register" required
                                placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group-register">
                            <label for="phone">📱 <?= __('phone'); ?> <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" class="form-control-register" required
                                placeholder="+2519XXXXXXXX">
                        </div>
                        <div class="form-group-register">
                            <label for="location">📍 <?= __('location'); ?> <span class="required">*</span></label>
                            <input type="text" id="location" name="location" class="form-control-register" required
                                placeholder="City, Region">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group-register">
                            <label for="fayda_card">🆔 <?= __('fayda_card'); ?> <span class="required">*</span></label>
                            <input type="text" id="fayda_card" name="fayda_card" class="form-control-register" required
                                placeholder="F123456789">
                        </div>
                        <div class="form-group-register">
                            <label for="what_i_do">💼 <?= __('what_i_do'); ?></label>
                            <input type="text" id="what_i_do" name="what_i_do" class="form-control-register"
                                placeholder="e.g., Software Developer">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group-register">
                            <label for="password">🔒 <?= __('password'); ?> <span class="required">*</span></label>
                            <input type="password" id="password" name="password" class="form-control-register" required
                                placeholder="Min 6 characters">
                        </div>
                        <div class="form-group-register">
                            <label for="confirm_password">🔒 <?= __('confirm_password'); ?> <span
                                    class="required">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password"
                                class="form-control-register" required placeholder="<?= __('confirm_password'); ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn-register-submit">
                        <span class="btn-icon">📝</span> <?= __('register'); ?>
                    </button>
                </form>

                <div class="register-footer">
                    <span class="text"><?= __('have_account'); ?></span>
                    <a href="login.php" class="link">🔐 <?= __('login'); ?></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>