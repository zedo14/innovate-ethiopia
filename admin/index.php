<?php
require_once '../includes/functions.php';
$pageTitle = 'አስተዳዳሪ ዳሽቦርድ - ' . __('app_name');
include '../includes/header.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$user = currentUser();
$stats = getStats();
$users = getUsers();
$messages = getMessages();
$ideas = getIdeas();
$startups = getStartups();
$onlineUsers = array_filter($users, function($u) { return isset($u['online']) && $u['online'] === true; });
$recentMessages = array_slice($messages, -5);
?>
<style>
/* ============================================================
       ዘመናዊ አኒሜሽኖች
       ============================================================ */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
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

@keyframes glow {

    0%,
    100% {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
    }

    50% {
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.3);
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

@keyframes countUp {
    from {
        opacity: 0;
        transform: scale(0.5);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes rotateLogo {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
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

@keyframes gradientMove {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

/* ===== የዳሽቦርድ መያዣ ===== */
.admin-dashboard {
    padding: 20px 0;
}

/* ===== የስታቲስቲክስ ካርዶች ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 24px 20px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    text-align: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
    cursor: pointer;
}

.stat-card:nth-child(1) {
    animation-delay: 0.05s;
}

.stat-card:nth-child(2) {
    animation-delay: 0.10s;
}

.stat-card:nth-child(3) {
    animation-delay: 0.15s;
}

.stat-card:nth-child(4) {
    animation-delay: 0.20s;
}

.stat-card:nth-child(5) {
    animation-delay: 0.25s;
}

.stat-card:nth-child(6) {
    animation-delay: 0.30s;
}

.stat-card::before {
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

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 60px rgba(26, 58, 122, 0.15);
    border-color: #3b82f6;
}

.stat-card .stat-icon {
    font-size: 2.5rem;
    display: block;
    margin-bottom: 8px;
    animation: float 3s ease-in-out infinite;
}

.stat-card .stat-number {
    font-size: 2.2rem;
    font-weight: 800;
    color: #1a3a7a;
    display: inline-block;
    animation: countUp 0.8s ease-out forwards;
}

.stat-card .stat-number.green {
    color: #10b981;
}

.stat-card .stat-number.blue {
    color: #3b82f6;
}

.stat-card .stat-number.purple {
    color: #8b5cf6;
}

.stat-card .stat-number.orange {
    color: #f59e0b;
}

.stat-card .stat-number.red {
    color: #ef4444;
}

.stat-card .stat-number.pink {
    color: #ec4899;
}

.stat-card .stat-label {
    font-size: 0.85rem;
    color: #64748b;
    margin-top: 6px;
    font-weight: 500;
}

.stat-card .stat-trend {
    font-size: 0.7rem;
    font-weight: 600;
    margin-top: 4px;
    display: inline-block;
    padding: 2px 12px;
    border-radius: 20px;
    animation: pulse 2s ease-in-out infinite;
}

.stat-trend.up {
    background: #dcfce7;
    color: #15803d;
}

.stat-trend.down {
    background: #fef2f2;
    color: #991b1b;
}

.stat-trend.stable {
    background: #dbeafe;
    color: #1e40af;
}

/* ===== የክፍል ካርዶች ===== */
.section-card {
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    animation: slideInLeft 0.6s ease-out forwards;
    opacity: 0;
    transition: all 0.3s ease;
}

.section-card:nth-child(1) {
    animation-delay: 0.3s;
}

.section-card:nth-child(2) {
    animation-delay: 0.4s;
}

.section-card:nth-child(3) {
    animation-delay: 0.5s;
}

.section-card:hover {
    box-shadow: 0 20px 60px rgba(26, 58, 122, 0.08);
    border-color: #3b82f6;
}

.section-card .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
    gap: 8px;
}

.section-card h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-card .badge-count {
    background: #1a3a7a;
    color: white;
    padding: 2px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    animation: pulse 2s ease-in-out infinite;
}

/* ===== ተጠቃሚ ባጅ ===== */
.user-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.85rem;
    background: #dcfce7;
    color: #15803d;
    margin: 4px;
    font-weight: 500;
    transition: all 0.3s ease;
    animation: fadeInUp 0.4s ease-out forwards;
    opacity: 0;
}

.user-badge:nth-child(1) {
    animation-delay: 0.1s;
}

.user-badge:nth-child(2) {
    animation-delay: 0.2s;
}

.user-badge:nth-child(3) {
    animation-delay: 0.3s;
}

.user-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

.user-badge .status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    animation: pulse 1.5s ease-in-out infinite;
}

/* ===== ሠንጠረዥ ===== */
.table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #f1f5f9;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}

th {
    background: #f8fafc;
    font-weight: 600;
    color: #0f172a;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

tr {
    transition: all 0.3s ease;
    animation: slideInRight 0.4s ease-out forwards;
    opacity: 0;
}

tr:nth-child(1) {
    animation-delay: 0.1s;
}

tr:nth-child(2) {
    animation-delay: 0.15s;
}

tr:nth-child(3) {
    animation-delay: 0.2s;
}

tr:hover {
    background: #f8fafc;
    transform: scale(1.01);
}

/* ===== ባጅ ===== */
.badge {
    padding: 3px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-block;
    transition: all 0.3s ease;
}

.badge:hover {
    transform: scale(1.05);
}

.badge-active {
    background: #dcfce7;
    color: #15803d;
}

.badge-inactive {
    background: #fef2f2;
    color: #991b1b;
}

.badge-admin {
    background: #dbeafe;
    color: #1e40af;
}

.badge-customer {
    background: #f1f5f9;
    color: #475569;
}

/* ===== መልእክት ===== */
.message-item {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.3s ease;
    border-radius: 8px;
    animation: slideInRight 0.4s ease-out forwards;
    opacity: 0;
}

.message-item:nth-child(1) {
    animation-delay: 0.1s;
}

.message-item:nth-child(2) {
    animation-delay: 0.2s;
}

.message-item:nth-child(3) {
    animation-delay: 0.3s;
}

.message-item:hover {
    background: #f8fafc;
    transform: translateX(4px);
}

.message-item:last-child {
    border-bottom: none;
}

.message-item .message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.message-item strong {
    color: #0f172a;
}

.message-item .time {
    color: #94a3b8;
    font-size: 0.8rem;
}

.message-item .message-text {
    margin-top: 4px;
    color: #475569;
    font-size: 0.9rem;
}

/* ===== ቁልፎች ===== */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 24px;
    background: linear-gradient(135deg, #1a3a7a, #3b82f6);
    color: white;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    animation: glow 3s ease-in-out infinite;
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
    transition: left 0.6s ease;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 8px 30px rgba(26, 58, 122, 0.3);
}

/* ===== ባዶ ሁኔታ ===== */
.empty-state {
    text-align: center;
    padding: 30px 0;
    color: #94a3b8;
}

.empty-state .empty-icon {
    font-size: 3rem;
    display: block;
    margin-bottom: 8px;
    opacity: 0.5;
}

/* ===== ምላሽ ሰጪ ===== */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .stat-card .stat-number {
        font-size: 1.6rem;
    }

    .stat-card {
        padding: 16px 12px;
    }

    .section-card {
        padding: 16px;
    }

    .admin-dashboard {
        padding: 10px 0;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .stat-card .stat-number {
        font-size: 1.3rem;
    }

    .stat-card .stat-icon {
        font-size: 1.8rem;
    }

    .stat-card {
        padding: 12px 8px;
    }

    .section-card {
        padding: 12px;
    }

    th,
    td {
        padding: 8px 10px;
        font-size: 0.8rem;
    }
}
</style>

<main>
    <!-- ===== ገጽ ርዕስ ===== -->
    <section class="page-header"
        style="background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 50%, #60a5fa 100%); background-size: 200% 200%; animation: gradientMove 8s ease-in-out infinite;">
        <div class="container">
            <div
                style="display: flex; align-items: center; justify-content: center; gap: 16px; animation: bounceIn 0.8s ease-out;">
                <span style="font-size: 3rem; animation: rotateLogo 20s linear infinite;">👑</span>
                <div>
                    <h1 style="font-size: 2.2rem; animation: fadeInDown 0.6s ease-out;"><?= __('admin'); ?>
                        <?= __('dashboard'); ?></h1>
                    <p style="animation: fadeInUp 0.6s ease-out 0.3s both; opacity: 0;">
                        <?= __('welcome'); ?>, <strong><?= htmlspecialchars($user['fullname'] ?? 'Admin'); ?></strong>!
                        👋
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ዳሽቦርድ ይዘት ===== -->
    <section class="admin-dashboard">
        <div class="container">

            <!-- ===== ስታቲስቲክስ ===== -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-icon">👥</span>
                    <div class="stat-number blue"><?= $stats['total_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_users'); ?></div>
                    <span class="stat-trend up">↑ 12%</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🟢</span>
                    <div class="stat-number green"><?= $stats['online_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('online_users'); ?></div>
                    <span class="stat-trend up">↑ 5%</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">💬</span>
                    <div class="stat-number purple"><?= $stats['total_messages'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_messages'); ?></div>
                    <span class="stat-trend up">↑ 8%</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">👑</span>
                    <div class="stat-number orange"><?= $stats['admin_count'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('admins'); ?></div>
                    <span class="stat-trend stable">→ 0%</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">💡</span>
                    <div class="stat-number pink"><?= count($ideas); ?></div>
                    <div class="stat-label"><?= __('ideas'); ?></div>
                    <span class="stat-trend up">↑ 3%</span>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">🚀</span>
                    <div class="stat-number red"><?= count($startups); ?></div>
                    <div class="stat-label"><?= __('startups'); ?></div>
                    <span class="stat-trend up">↑ 2%</span>
                </div>
            </div>

            <!-- ===== በመስመር ላይ ያሉ ተጠቃሚዎች ===== -->
            <div class="section-card">
                <div class="section-header">
                    <h3>🟢 <?= __('online_users'); ?></h3>
                    <span class="badge-count"><?= count($onlineUsers); ?></span>
                </div>
                <div>
                    <?php if (empty($onlineUsers)): ?>
                    <div class="empty-state">
                        <span class="empty-icon">💤</span>
                        <p><?= __('no_users'); ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($onlineUsers as $u): ?>
                    <span class="user-badge">
                        <span class="status-dot"></span>
                        <?= htmlspecialchars($u['fullname']); ?>
                    </span>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ===== ተጠቃሚዎች ===== -->
            <div class="section-card">
                <div class="section-header">
                    <h3>👥 <?= __('total_users'); ?></h3>
                    <span class="badge-count"><?= count($users); ?></span>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= __('fullname'); ?></th>
                                <th><?= __('email'); ?></th>
                                <th><?= __('phone'); ?></th>
                                <th><?= __('status'); ?></th>
                                <th><?= __('role'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['id']; ?></td>
                                <td><strong><?= htmlspecialchars($u['fullname']); ?></strong></td>
                                <td><?= htmlspecialchars($u['email']); ?></td>
                                <td><?= htmlspecialchars($u['phone'] ?? 'N/A'); ?></td>
                                <td>
                                    <span
                                        class="badge <?= isset($u['online']) && $u['online'] ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?= isset($u['online']) && $u['online'] ? '🟢' : '⚪'; ?>
                                        <?= isset($u['online']) && $u['online'] ? __('online_users') : __('inactive'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-customer'; ?>">
                                        <?= $u['role'] === 'admin' ? '👑' : '👤'; ?>
                                        <?= $u['role'] === 'admin' ? __('admin') : __('customer'); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ===== መልእክቶች ===== -->
            <div class="section-card">
                <div class="section-header">
                    <h3>💬 <?= __('total_messages'); ?></h3>
                    <span class="badge-count"><?= count($messages); ?></span>
                </div>
                <div>
                    <?php if (empty($recentMessages)): ?>
                    <div class="empty-state">
                        <span class="empty-icon">📭</span>
                        <p><?= __('no_messages'); ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($recentMessages as $msg): ?>
                    <div class="message-item">
                        <div class="message-header">
                            <strong><?= htmlspecialchars($msg['sender_name']); ?></strong>
                            <span class="time"><?= date('M d, H:i', strtotime($msg['timestamp'])); ?></span>
                        </div>
                        <div class="message-text"><?= htmlspecialchars($msg['message']); ?></div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div style="margin-top:16px;">
                    <a href="../chat.php" class="btn-primary">
                        💬 <?= __('send_message'); ?>
                    </a>
                </div>
            </div>

        </div>
    </section>
</main>
<?php include '../includes/footer.php'; ?>