<?php
require_once 'functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
$currentLang = getCurrentLang();
$langs = getLanguages();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="<?= $currentLang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('app_name'); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <!-- ===== ቋንቋ መምረጫ - በግራ ጥግ (Left Corner) ===== -->
            <div class="lang-left-wrapper">
                <button class="lang-toggle-left" onclick="toggleLangLeft()">
                    <span class="lang-toggle-icon">🌐</span>
                    <span class="lang-toggle-text">
                        <?php
                        $shortNames = [
                            'am' => 'አማ',
                            'en' => 'EN',
                            'or' => 'ኦሮ',
                            'ti' => 'ትግ',
                            'so' => 'SO',
                            'af' => 'AF',
                            'sid' => 'SI',
                            'wal' => 'WA',
                            'had' => 'HA',
                            'kem' => 'KE'
                        ];
                        echo $shortNames[$currentLang] ?? 'አማ';
                        ?>
                    </span>
                    <span class="lang-toggle-arrow">▼</span>
                </button>
                <div class="lang-dropdown-right" id="langDropdownLeft">
                    <?php
                    $langColors = [
                        'am' => ['bg' => '#1a3a7a', 'hover' => '#0f172a', 'border' => '#1a3a7a'],
                        'en' => ['bg' => '#dc2626', 'hover' => '#991b1b', 'border' => '#dc2626'],
                        'or' => ['bg' => '#16a34a', 'hover' => '#15803d', 'border' => '#16a34a'],
                        'ti' => ['bg' => '#9333ea', 'hover' => '#7e22ce', 'border' => '#9333ea'],
                        'so' => ['bg' => '#0891b2', 'hover' => '#0e7490', 'border' => '#0891b2'],
                        'af' => ['bg' => '#d97706', 'hover' => '#b45309', 'border' => '#d97706'],
                        'sid' => ['bg' => '#059669', 'hover' => '#047857', 'border' => '#059669'],
                        'wal' => ['bg' => '#7c3aed', 'hover' => '#6d28d9', 'border' => '#7c3aed'],
                        'had' => ['bg' => '#db2777', 'hover' => '#be185d', 'border' => '#db2777'],
                        'kem' => ['bg' => '#4f46e5', 'hover' => '#4338ca', 'border' => '#4f46e5']
                    ];
                    $fullNames = [
                        'am' => 'አማርኛ',
                        'en' => 'English',
                        'or' => 'Oromiffa',
                        'ti' => 'ትግርኛ',
                        'so' => 'Soomaali',
                        'af' => 'Afar',
                        'sid' => 'Sidaamu',
                        'wal' => 'Wolayttato',
                        'had' => 'Hadiyya',
                        'kem' => 'Kembata'
                    ];
                    foreach ($langs as $code => $name):
                        $display = $shortNames[$code] ?? strtoupper(substr($code, 0, 2));
                        $isActive = $currentLang === $code;
                        $fullName = $fullNames[$code] ?? $name;
                        $color = $langColors[$code] ?? ['bg' => '#64748b', 'hover' => '#475569', 'border' => '#64748b'];
                    ?>
                    <a href="?lang=<?= $code; ?>" class="lang-item-left <?= $isActive ? 'active' : ''; ?>"
                        title="<?= $fullName; ?>"
                        style="--lang-color: <?= $color['bg']; ?>; --lang-hover: <?= $color['hover']; ?>; --lang-border: <?= $color['border']; ?>;">
                        <span class="lang-item-code-left"><?= $display; ?></span>
                        <span class="lang-item-name-left"><?= $fullName; ?></span>
                        <?php if ($isActive): ?>
                        <span class="lang-item-check-left">✅</span>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ===== ሎጎ ===== -->
            <a href="index.php" class="logo">
                <span class="logo-icon">🚀</span>
                <div class="logo-text-group">
                    <span class="logo-text"><?= __('app_name'); ?></span>
                    <span class="logo-sub">Innovate Ethiopia</span>
                </div>
            </a>

            <!-- ===== የአሰሳ ሜኑ ===== -->
            <ul class="nav-menu">
                <li><a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : ''; ?>">🏠
                        <?= __('home'); ?></a></li>

                <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                <li><a href="admin/index.php"
                        class="<?= strpos($_SERVER['REQUEST_URI'], 'admin') !== false ? 'active' : ''; ?>">👑
                        <?= __('admin'); ?></a></li>
                <?php else: ?>
                <li><a href="dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : ''; ?>">📊
                        <?= __('dashboard'); ?></a></li>
                <?php endif; ?>
                <li><a href="profile.php" class="<?= $current_page === 'profile.php' ? 'active' : ''; ?>">👤
                        <?= __('profile'); ?></a></li>
                <li><a href="chat.php" class="<?= $current_page === 'chat.php' ? 'active' : ''; ?>">💬
                        <?= __('chat'); ?></a></li>
                <li><a href="upload.php" class="<?= $current_page === 'upload.php' ? 'active' : ''; ?>">📤
                        <?= __('upload'); ?></a></li>
                <li><a href="logout.php" class="btn-logout">🚪 <?= __('logout'); ?></a></li>
                <?php else: ?>
                <li><a href="login.php" class="btn-login">🔐 <?= __('login'); ?></a></li>
                <li><a href="register.php" class="btn-register">📝 <?= __('register'); ?></a></li>
                <?php endif; ?>
            </ul>

            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
        </div>
    </nav>

    <?php $msg = getMessage();
    if ($msg): ?>
    <div class="alert alert-<?= $msg['type']; ?>">
        <?= htmlspecialchars($msg['message']); ?>
    </div>
    <?php endif; ?>

    <script>
    function toggleLangLeft() {
        const dropdown = document.getElementById('langDropdownLeft');
        const btn = document.querySelector('.lang-toggle-left');
        dropdown.classList.toggle('open');
        btn.classList.toggle('active');
    }

    function toggleMenu() {
        document.querySelector('.nav-menu')?.classList.toggle('open');
    }

    // ከውጭ ሲጫኑ ዝጋ
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.lang-left-wrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            document.getElementById('langDropdownLeft').classList.remove('open');
            document.querySelector('.lang-toggle-left')?.classList.remove('active');
        }
    });
    </script>