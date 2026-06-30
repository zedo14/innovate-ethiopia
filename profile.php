<?php
require_once 'includes/functions.php';
$pageTitle = __('profile') . ' - ' . __('app_name');
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'fullname' => trim($_POST['fullname'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'fayda_card' => trim($_POST['fayda_card'] ?? ''),
        'what_i_do' => trim($_POST['what_i_do'] ?? '')
    ];

    if (updateUser($user['id'], $data)) {
        setMessage('✅ መገለጫዎ ተሻሽሏል!', 'success');
        header('Location: profile.php');
        exit();
    } else {
        setMessage('❌ እባክዎ እንደገና ይሞክሩ', 'error');
    }
}
?>
<style>
    /* ============================================================
   ዘመናዊ መገለጫ ገጽ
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
            transform: translateX(-40px);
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
    .page-header-profile {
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

    .page-header-profile::before {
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

    .page-header-profile::after {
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

    .page-header-profile h1 {
        font-size: 2.2rem;
        font-weight: 800;
        animation: bounceIn 0.8s ease-out;
        position: relative;
        z-index: 1;
    }

    .page-header-profile h1 .header-icon {
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }

    .page-header-profile p {
        font-size: 1.1rem;
        opacity: 0.9;
        animation: fadeInUp 0.8s ease-out 0.3s both;
        position: relative;
        z-index: 1;
    }

    /* ===== የመገለጫ ካርድ ===== */
    .profile-card {
        max-width: 700px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border-radius: 24px;
        border: 2px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 0.7s ease-out 0.3s both;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
    }

    .profile-card::before {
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

    .profile-card:hover::before {
        transform: scaleX(1);
        animation: shimmer 2s ease-in-out infinite;
    }

    .profile-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 70px rgba(26, 58, 122, 0.12);
        border-color: #3b82f6;
    }

    /* ===== የመገለጫ ራስ ===== */
    .profile-header-section {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f1f5f9;
    }

    .profile-avatar-large {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a3a7a, #3b82f6, #8b5cf6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem;
        font-weight: 700;
        animation: pulse 3s ease-in-out infinite;
        transition: all 0.3s ease;
        flex-shrink: 0;
        position: relative;
        box-shadow: 0 8px 30px rgba(59, 130, 246, 0.3);
    }

    .profile-avatar-large::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 3px solid rgba(59, 130, 246, 0.2);
        animation: pulse 2s ease-in-out infinite;
    }

    .profile-avatar-large:hover {
        transform: scale(1.1) rotate(10deg);
    }

    .profile-name-large {
        flex: 1;
    }

    .profile-name-large h2 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .profile-name-large .role-badge {
        display: inline-block;
        padding: 4px 16px;
        background: linear-gradient(135deg, #1a3a7a, #3b82f6);
        color: white;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 4px;
    }

    /* ===== የመገለጫ መስኮች ===== */
    .profile-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .profile-field {
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 12px;
        transition: all 0.3s ease;
        animation: slideInLeft 0.5s ease-out forwards;
        opacity: 0;
        border-left: 3px solid transparent;
    }

    .profile-field:nth-child(1) {
        animation-delay: 0.1s;
    }

    .profile-field:nth-child(2) {
        animation-delay: 0.15s;
    }

    .profile-field:nth-child(3) {
        animation-delay: 0.20s;
    }

    .profile-field:nth-child(4) {
        animation-delay: 0.25s;
    }

    .profile-field:nth-child(5) {
        animation-delay: 0.30s;
    }

    .profile-field:nth-child(6) {
        animation-delay: 0.35s;
    }

    .profile-field:hover {
        background: #eef2ff;
        transform: translateX(6px) scale(1.02);
        border-left-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.08);
    }

    .profile-field label {
        display: block;
        font-size: 0.7rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .profile-field .field-value {
        font-size: 0.95rem;
        font-weight: 500;
        color: #0f172a;
    }

    .profile-field .field-value.email-field {
        color: #3b82f6;
    }

    /* ===== ፎርም መስኮች ===== */
    .form-group-profile {
        margin-bottom: 16px;
    }

    .form-group-profile label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .form-group-profile label .required {
        color: #ef4444;
    }

    .form-control-profile {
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

    .form-control-profile:focus {
        border-color: #3b82f6;
        outline: none;
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
        transform: scale(1.01);
    }

    .form-control-profile:disabled {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    /* ===== ቁልፍ ===== */
    .btn-submit-profile {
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
    }

    .btn-submit-profile::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
        transition: left 0.6s ease;
    }

    .btn-submit-profile:hover::before {
        left: 100%;
    }

    .btn-submit-profile:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 40px rgba(26, 58, 122, 0.3);
        background-position: 100% 50%;
    }

    .btn-submit-profile:active {
        transform: scale(0.95);
    }

    .btn-submit-profile .btn-icon {
        display: inline-block;
        animation: float 2s ease-in-out infinite;
    }

    /* ===== ማሳወቂያ ===== */
    .alert {
        padding: 14px 20px;
        border-radius: 12px;
        margin: 20px auto;
        max-width: 700px;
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
        .profile-fields {
            grid-template-columns: 1fr;
        }

        .profile-card {
            padding: 24px 20px;
            border-radius: 18px;
        }

        .page-header-profile {
            padding: 30px 0 25px;
            border-radius: 0 0 25px 25px;
        }

        .page-header-profile h1 {
            font-size: 1.6rem;
        }

        .profile-avatar-large {
            width: 70px;
            height: 70px;
            font-size: 2rem;
        }

        .profile-name-large h2 {
            font-size: 1.3rem;
        }

        .profile-header-section {
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .profile-card {
            padding: 16px 14px;
            border-radius: 14px;
        }

        .page-header-profile {
            padding: 20px 0 18px;
            border-radius: 0 0 20px 20px;
        }

        .page-header-profile h1 {
            font-size: 1.3rem;
        }

        .profile-avatar-large {
            width: 60px;
            height: 60px;
            font-size: 1.6rem;
        }

        .profile-name-large h2 {
            font-size: 1.1rem;
        }

        .profile-field {
            padding: 10px 12px;
        }

        .profile-field .field-value {
            font-size: 0.85rem;
        }
    }
</style>

<main>
    <!-- ===== ገጽ ርዕስ ===== -->
    <section class="page-header-profile">
        <div class="container">
            <h1><span class="header-icon">👤</span> <?= __('profile'); ?></h1>
            <p><?= __('welcome'); ?>, <strong><?= htmlspecialchars($user['fullname']); ?></strong></p>
        </div>
    </section>

    <!-- ===== ማሳወቂያ ===== -->
    <?php $msg = getMessage();
    if ($msg): ?>
        <div class="alert alert-<?= $msg['type']; ?>">
            <?= htmlspecialchars($msg['message']); ?>
        </div>
    <?php endif; ?>

    <!-- ===== የመገለጫ ካርድ ===== -->
    <section style="padding: 20px 0 40px;">
        <div class="container">
            <div class="profile-card">
                <!-- ===== የመገለጫ ራስ ===== -->
                <div class="profile-header-section">
                    <div class="profile-avatar-large">
                        <?= strtoupper(substr($user['fullname'], 0, 1)); ?>
                    </div>
                    <div class="profile-name-large">
                        <h2><?= htmlspecialchars($user['fullname']); ?></h2>
                        <span class="role-badge">👑 <?= __('admin'); ?></span>
                    </div>
                </div>

                <!-- ===== መረጃ ===== -->
                <div class="profile-fields">
                    <div class="profile-field">
                        <label>👤 <?= __('fullname'); ?></label>
                        <div class="field-value"><?= htmlspecialchars($user['fullname']); ?></div>
                    </div>
                    <div class="profile-field">
                        <label>📧 <?= __('email'); ?></label>
                        <div class="field-value email-field"><?= htmlspecialchars($user['email']); ?></div>
                    </div>
                    <div class="profile-field">
                        <label>📱 <?= __('phone'); ?></label>
                        <div class="field-value"><?= htmlspecialchars($user['phone'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="profile-field">
                        <label>📍 <?= __('location'); ?></label>
                        <div class="field-value"><?= htmlspecialchars($user['location'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="profile-field">
                        <label>🆔 <?= __('fayda_card'); ?></label>
                        <div class="field-value"><?= htmlspecialchars($user['fayda_card'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="profile-field">
                        <label>💼 <?= __('what_i_do'); ?></label>
                        <div class="field-value"><?= htmlspecialchars($user['what_i_do'] ?? 'N/A'); ?></div>
                    </div>
                </div>

                <!-- ===== ማስተካከያ ፎርም ===== -->
                <div style="margin-top: 28px; padding-top: 20px; border-top: 2px solid #f1f5f9;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 16px;">✏️
                        <?= __('profile'); ?> ማስተካከያ</h3>
                    <form method="POST" action="">
                        <div class="form-group-profile">
                            <label for="fullname">👤 <?= __('fullname'); ?></label>
                            <input type="text" id="fullname" name="fullname" class="form-control-profile"
                                value="<?= htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                        <div class="form-group-profile">
                            <label for="email">📧 <?= __('email'); ?></label>
                            <input type="email" id="email" class="form-control-profile"
                                value="<?= htmlspecialchars($user['email']); ?>" disabled>
                        </div>
                        <div class="form-group-profile">
                            <label for="phone">📱 <?= __('phone'); ?></label>
                            <input type="tel" id="phone" name="phone" class="form-control-profile"
                                value="<?= htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group-profile">
                            <label for="location">📍 <?= __('location'); ?></label>
                            <input type="text" id="location" name="location" class="form-control-profile"
                                value="<?= htmlspecialchars($user['location'] ?? ''); ?>">
                        </div>
                        <div class="form-group-profile">
                            <label for="fayda_card">🆔 <?= __('fayda_card'); ?></label>
                            <input type="text" id="fayda_card" name="fayda_card" class="form-control-profile"
                                value="<?= htmlspecialchars($user['fayda_card'] ?? ''); ?>">
                        </div>
                        <div class="form-group-profile">
                            <label for="what_i_do">💼 <?= __('what_i_do'); ?></label>
                            <input type="text" id="what_i_do" name="what_i_do" class="form-control-profile"
                                value="<?= htmlspecialchars($user['what_i_do'] ?? ''); ?>">
                        </div>
                        <button type="submit" class="btn-submit-profile">
                            <span class="btn-icon">💾</span> <?= __('submit'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>