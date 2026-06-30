<?php
require_once 'includes/functions.php';
$pageTitle = __('ideas') . ' - ' . __('app_name');
include 'includes/header.php';

$ideas = getIdeas();
$categories = ['ቴክኖሎጂ', 'ግብርና', 'ጤና', 'ትምህርት', 'ኢነርጂ', 'ሌላ'];
$selectedCategory = $_GET['category'] ?? '';

if ($selectedCategory) {
    $ideas = array_filter($ideas, function ($idea) use ($selectedCategory) {
        return ($idea['category'] ?? '') === $selectedCategory;
    });
}
?>
<style>
    .page-header {
        background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 100%);
        padding: 40px 0;
        color: white;
        text-align: center;
    }

    .page-header h1 {
        font-size: 2rem;
    }

    .page-header p {
        opacity: 0.9;
    }

    .ideas-list {
        padding: 40px 0;
    }

    .category-filter {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 24px;
        justify-content: center;
    }

    .category-btn {
        padding: 6px 16px;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .category-btn:hover,
    .category-btn.active {
        background: #1a3a7a;
        color: white;
        border-color: #1a3a7a;
    }

    .ideas-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .idea-card {
        background: white;
        padding: 24px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .idea-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 60px rgba(26, 58, 122, 0.1);
        border-color: #3b82f6;
    }

    .idea-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }

    .idea-header h3 {
        font-size: 1.1rem;
        color: #0f172a;
        margin: 0;
    }

    .idea-status {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .idea-status.pending {
        background: #fef3c7;
        color: #b45309;
    }

    .idea-status.approved {
        background: #dcfce7;
        color: #15803d;
    }

    .idea-status.rejected {
        background: #fef2f2;
        color: #991b1b;
    }

    .idea-card p {
        color: #475569;
        font-size: 0.9rem;
        margin: 8px 0 12px;
    }

    .idea-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .idea-meta {
        display: flex;
        gap: 16px;
        font-size: 0.8rem;
        color: #64748b;
    }

    .idea-rating {
        color: #f59e0b;
        font-weight: 600;
    }

    .idea-category {
        display: inline-block;
        padding: 2px 10px;
        background: #f1f5f9;
        border-radius: 50px;
        font-size: 0.7rem;
        color: #64748b;
    }

    .btn-primary {
        display: inline-block;
        padding: 10px 24px;
        background: #1a3a7a;
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(26, 58, 122, 0.2);
    }

    .text-center {
        text-align: center;
    }

    .mt-20 {
        margin-top: 20px;
    }

    .mb-20 {
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 0;
        color: #94a3b8;
    }

    .empty-state .empty-icon {
        font-size: 3rem;
        display: block;
        margin-bottom: 8px;
    }
</style>

<main>
    <section class="page-header">
        <div class="container">
            <h1>💡 <?= __('ideas'); ?></h1>
            <p>አዲስ ሃሳቦችን ያቅርቡ እና ይደግፉ</p>
            <a href="submit-idea.php" class="btn-primary" style="margin-top:12px; display:inline-block;">📝 አዲስ ሃሳብ
                ያቅርቡ</a>
        </div>
    </section>

    <section class="ideas-list">
        <div class="container">
            <!-- ===== ምድቦች ===== -->
            <div class="category-filter">
                <a href="ideas.php" class="category-btn <?= !$selectedCategory ? 'active' : ''; ?>">ሁሉም</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="?category=<?= urlencode($cat); ?>"
                        class="category-btn <?= $selectedCategory === $cat ? 'active' : ''; ?>">
                        #<?= htmlspecialchars($cat); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- ===== ሃሳቦች ===== -->
            <div class="ideas-grid">
                <?php if (empty($ideas)): ?>
                    <div class="empty-state">
                        <span class="empty-icon">📭</span>
                        <?php if ($selectedCategory): ?>
                            <p>በ'<?= htmlspecialchars($selectedCategory); ?>' ምድብ ውስጥ ምንም ሃሳቦች የሉም</p>
                        <?php else: ?>
                            <p>ምንም ሃሳቦች የሉም። የመጀመሪያው ይሁኑ! 🚀</p>
                            <a href="submit-idea.php" class="btn-primary" style="margin-top:12px; display:inline-block;">📝 አዲስ
                                ሃሳብ ያቅርቡ</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($ideas as $idea): ?>
                        <div class="idea-card">
                            <div class="idea-header">
                                <h3><?= htmlspecialchars($idea['title']); ?></h3>
                                <span class="idea-status <?= $idea['status'] ?? 'pending'; ?>">
                                    <?= $idea['status'] ?? 'በመጠባበቅ ላይ'; ?>
                                </span>
                            </div>
                            <p><?= htmlspecialchars($idea['description']); ?></p>
                            <div class="idea-footer">
                                <div class="idea-meta">
                                    <span>👤 <?= htmlspecialchars($idea['name'] ?? 'አኖኒም'); ?></span>
                                    <span>📅 <?= date('M d, Y', strtotime($idea['created_at'])); ?></span>
                                    <span class="idea-rating">⭐ <?= $idea['votes'] ?? 0; ?></span>
                                </div>
                                <span class="idea-category">#<?= htmlspecialchars($idea['category'] ?? 'አጠቃላይ'); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>