<?php
$pageTitle = 'ስታርትአፖች - Innovate Ethiopia';
require_once 'includes/functions.php';
include 'includes/header.php';

$startups = getStartups();
?>
<main>
    <section class="page-header">
        <div class="container">
            <h1>🚀 የኢትዮጵያ ስታርትአፖች</h1>
            <p>አዳዲስ ስታርትአፖችን ያግኙ እና ይደግፉ</p>
            <a href="submit-startup.php" class="btn-primary">🚀 አዲስ ስታርትአፕ ያስገቡ</a>
        </div>
    </section>

    <section class="startups-list">
        <div class="container">
            <div class="startups-grid full-grid">
                <?php if (empty($startups)): ?>
                    <div style="text-align:center; color: #94a3b8; padding: 40px 0; grid-column: 1/-1;">
                        <p>ምንም ስታርትአፖች የሉም። የመጀመሪያው ይሁኑ! 🚀</p>
                        <a href="submit-startup.php" class="btn-primary" style="margin-top:16px;">🚀 አዲስ ስታርትአፕ ያስገቡ</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($startups as $startup): ?>
                        <div class="startup-card full">
                            <div class="startup-header">
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <span class="startup-logo" style="font-size:2rem;">🏢</span>
                                    <div>
                                        <h3><?= htmlspecialchars($startup['company']); ?></h3>
                                        <span class="startup-status <?= $startup['status'] ?? 'pending'; ?>">
                                            <?= $startup['status'] ?? 'በመጠባበቅ ላይ'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p style="margin-top:12px;"><?= htmlspecialchars($startup['description']); ?></p>
                            <div class="startup-footer">
                                <div class="startup-meta">
                                    <span>📍 <?= htmlspecialchars($startup['location']); ?></span>
                                    <span>💰 <?= htmlspecialchars($startup['funding'] ?? 'የለም'); ?></span>
                                </div>
                                <div style="font-size:0.8rem; color:var(--text-muted);">
                                    <span>👤 <?= htmlspecialchars($startup['name']); ?></span>
                                    <span style="margin-left:16px;">📅
                                        <?= date('M d, Y', strtotime($startup['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>