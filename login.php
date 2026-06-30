<?php
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        setMessage('እባክዎ ኢሜል እና የይለፍ ቃል ያስገቡ', 'error');
    } else {
        $result = loginUser($email, $password);
        if ($result['success']) {
            if (isAdmin()) {
                header('Location: admin/index.php');
            } else {
                header('Location: dashboard.php');
            }
            exit();
        } else {
            setMessage($result['message'], 'error');
        }
    }
}

$pageTitle = __('login') . ' - ' . __('app_name');
include 'includes/header.php';
?>
<style>
    /* ============================================================
   ዘመናዊ አኒሜሽን ያለው የመግቢያ ገጽ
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

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-40px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(40px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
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
            transform: translateY(-12px);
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

    @keyframes glowPulse {

        0%,
        100% {
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
        }

        50% {
            box-shadow: 0 0 50px rgba(59, 130, 246, 0.25);
        }
    }

    @keyframes spinSlow {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* ===== ገጽ ርዕስ ===== */
    .page-header-login {
        background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 50%, #60a5fa 100%);
        background-size: 200% 200%;
        padding: 50px 0 40px;
        color: white;
        text-align: center;
        animation: gradientMove 10s ease-in-out infinite;
        border-radius: 0 0 40px 40px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .page-header-login::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
        animation: spinSlow 30s linear infinite;
        pointer-events: none;
    }

    .page-header-login::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, #fcd34d, #f59e0b, #fcd34d, transparent);
        animation: shimmer 3s ease-in-out infinite;
        background-size: 200% 100%;
    }

    .page-header-login h1 {
        font-size: 2.5rem;
        font-weight: 800;
        animation: bounceIn 0.8s ease-out;
        position: relative;
        z-index: 1;
    }

    .page-header-login h1 .header-icon {
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }

    .page-header-login p {
        font-size: 1.1rem;
        opacity: 0.9;
        animation: fadeInUp 0.8s ease-out 0.3s both;
        position: relative;
        z-index: 1;
    }

    /* ===== የመግቢያ ካርድ ===== */
    .login-card {
        max-width: 450px;
        margin: 0 auto;
        background: white;
        padding: 40px 35px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 0.7s ease-out 0.3s both;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
    }

    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1a3a7a, #3b82f6, #60a5fa);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.6s ease;
    }

    .login-card:hover::before {
        transform: scaleX(1);
    }

    .login-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 70px rgba(26, 58, 122, 0.12);
        border-color: #3b82f6;
    }

    .login-card .login-icon {
        text-align: center;
        font-size: 3.5rem;
        margin-bottom: 16px;
        animation: float 4s ease-in-out infinite;
    }

    .login-card .login-title {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .login-card .login-subtitle {
        text-align: center;
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 24px;
    }

    /* ===== ፎርም መስኮች ===== */
    .form-group-login {
        margin-bottom: 18px;
        animation: slideInLeft 0.5s ease-out forwards;
        opacity: 0;
    }

    .form-group-login:nth-child(1) {
        animation-delay: 0.1s;
    }

    .form-group-login:nth-child(2) {
        animation-delay: 0.2s;
    }

    .form-group-login label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .form-group-login label .required {
        color: #ef4444;
    }

    .form-group-login .input-wrapper {
        position: relative;
    }

    .form-group-login .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1rem;
        color: #94a3b8;
        transition: all 0.3s ease;
    }

    .form-control-login {
        width: 100%;
        padding: 12px 14px 12px 44px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #f8fafc;
        box-sizing: border-box;
    }

    .form-control-login:focus {
        border-color: #3b82f6;
        outline: none;
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
        transform: scale(1.02);
    }

    .form-control-login:focus~.input-icon,
    .form-control-login:focus+.input-icon {
        color: #3b82f6;
    }

    .form-control-login::placeholder {
        color: #94a3b8;
    }

    /* ===== አማራጮች ===== */
    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 8px;
        animation: fadeInUp 0.5s ease-out 0.3s both;
    }

    .login-options .checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login-options .checkbox-label:hover {
        color: #0f172a;
    }

    .login-options .checkbox-label input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #1a3a7a;
        cursor: pointer;
    }

    .login-options .forgot-link {
        font-size: 0.85rem;
        color: #3b82f6;
        text-decoration: none;
        transition: all 0.3s ease;
        border-bottom: 1px solid transparent;
    }

    .login-options .forgot-link:hover {
        color: #1a3a7a;
        border-bottom-color: #1a3a7a;
    }

    /* ===== ቁልፍ ===== */
    .btn-login {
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
        animation: pulse 2s ease-in-out infinite;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
        transition: left 0.6s ease;
    }

    .btn-login:hover::before {
        left: 100%;
    }

    .btn-login:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 40px rgba(26, 58, 122, 0.3);
        background-position: 100% 50%;
    }

    .btn-login:active {
        transform: scale(0.95);
    }

    .btn-login .btn-icon {
        display: inline-block;
        animation: float 2s ease-in-out infinite;
    }

    /* ===== ግርጌ ===== */
    .login-footer {
        text-align: center;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
        animation: fadeInUp 0.5s ease-out 0.5s both;
    }

    .login-footer .text {
        color: #64748b;
        font-size: 0.9rem;
    }

    .login-footer .link {
        color: #3b82f6;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .login-footer .link:hover {
        color: #1a3a7a;
        text-decoration: underline;
    }

    /* ===== ማሳወቂያ ===== */
    .alert {
        padding: 14px 20px;
        border-radius: 12px;
        margin: 20px auto;
        max-width: 450px;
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

    .alert-info {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    /* ===== ሞባይል ምላሽ ===== */
    @media (max-width: 480px) {
        .login-card {
            padding: 24px 18px;
            border-radius: 16px;
        }

        .page-header-login {
            padding: 30px 0 25px;
            border-radius: 0 0 25px 25px;
        }

        .page-header-login h1 {
            font-size: 1.6rem;
        }

        .login-card .login-title {
            font-size: 1.2rem;
        }

        .login-card .login-icon {
            font-size: 2.8rem;
        }

        .form-control-login {
            padding: 10px 12px 10px 38px;
            font-size: 0.85rem;
        }

        .btn-login {
            padding: 12px;
            font-size: 0.9rem;
        }

        .login-options {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<main>
    <!-- ===== ገጽ ርዕስ ===== -->
    <section class="page-header-login">
        <div class="container">
            <h1><span class="header-icon">🔐</span> <?= __('login'); ?></h1>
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

    <!-- ===== የመግቢያ ፎርም ===== -->
    <section style="padding: 20px 0 40px;">
        <div class="container">
            <div class="login-card">
                <div class="login-icon">🚀</div>
                <div class="login-title"><?= __('login'); ?></div>
                <div class="login-subtitle"><?= __('welcome'); ?></div>

                <form method="POST" action="">
                    <div class="form-group-login">
                        <label for="email">📧 <?= __('email'); ?> <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">📧</span>
                            <input type="email" id="email" name="email" class="form-control-login" required
                                placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="form-group-login">
                        <label for="password">🔒 <?= __('password'); ?> <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="password" name="password" class="form-control-login" required
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="login-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember_me" value="1">
                            <?= __('remember_me'); ?>
                        </label>
                        <a href="#" class="forgot-link"><?= __('forgot_password'); ?></a>
                    </div>

                    <button type="submit" class="btn-login">
                        <span class="btn-icon">🔑</span> <?= __('btn_login'); ?>
                    </button>
                </form>

                <div class="login-footer">
                    <span class="text"><?= __('no_account'); ?></span>
                    <a href="register.php" class="link"><?= __('btn_register'); ?></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>