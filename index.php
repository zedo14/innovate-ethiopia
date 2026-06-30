<?php
require_once 'includes/functions.php';
$pageTitle = 'ዋና ገጽ - ' . __('app_name');
include 'includes/header.php';

$ideas = getPopularIdeas(3);
$startups = getStartups();
$stats = getStats();
?>
<style>
/* ============================================================
   ዘመናዊ ቀለም እና አኒሜሽን ያለው ዋና ገጽ
   ============================================================ */

/* ===== አኒሜሽኖች ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.95);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-60px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(60px);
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
        transform: translateY(0px) rotate(0deg);
    }

    25% {
        transform: translateY(-15px) rotate(-3deg);
    }

    75% {
        transform: translateY(-8px) rotate(3deg);
    }
}

@keyframes floatSlow {

    0%,
    100% {
        transform: translateY(0px);
    }

    50% {
        transform: translateY(-20px);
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

@keyframes wiggle {

    0%,
    100% {
        transform: rotate(0deg);
    }

    25% {
        transform: rotate(-5deg);
    }

    75% {
        transform: rotate(5deg);
    }
}

@keyframes rainbow {
    0% {
        color: #ef4444;
    }

    16% {
        color: #f59e0b;
    }

    33% {
        color: #eab308;
    }

    50% {
        color: #22c55e;
    }

    66% {
        color: #3b82f6;
    }

    83% {
        color: #8b5cf6;
    }

    100% {
        color: #ec4899;
    }
}

@keyframes borderGlow {

    0%,
    100% {
        border-color: #3b82f6;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
    }

    50% {
        border-color: #8b5cf6;
        box-shadow: 0 0 40px rgba(139, 92, 246, 0.2);
    }
}

/* ===== የመግቢያ ክፍል (Hero) ===== */
.hero-modern {
    background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 30%, #8b5cf6 60%, #ec4899 100%);
    background-size: 300% 300%;
    padding: 80px 0 60px;
    color: white;
    animation: gradientMove 8s ease-in-out infinite;
    border-radius: 0 0 50px 50px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
}

.hero-modern::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
    animation: spinSlow 25s linear infinite;
    pointer-events: none;
}

.hero-modern::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #fcd34d, #f59e0b, #ec4899, #8b5cf6, #3b82f6, #fcd34d);
    background-size: 300% 100%;
    animation: shimmer 4s ease-in-out infinite;
}

.hero-modern .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}

.hero-modern .hero-content {
    flex: 1;
    min-width: 300px;
    animation: fadeInUp 0.8s ease-out;
}

.hero-modern .hero-badge {
    display: inline-block;
    padding: 8px 24px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 16px;
    animation: pulse 2s ease-in-out infinite;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.hero-modern h1 {
    font-size: 3.2rem;
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 16px;
}

.hero-modern h1 .highlight {
    background: linear-gradient(135deg, #fcd34d, #f59e0b, #fcd34d);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradientMove 3s ease-in-out infinite;
    position: relative;
    display: inline-block;
}

.hero-modern h1 .highlight::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #fcd34d, #f59e0b, #fcd34d);
    background-size: 200% 100%;
    border-radius: 4px;
    animation: shimmer 2s ease-in-out infinite;
}

.hero-modern p {
    font-size: 1.15rem;
    opacity: 0.92;
    margin-bottom: 28px;
    max-width: 550px;
    line-height: 1.8;
}

.hero-modern .hero-buttons {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.hero-modern .btn-hero-primary {
    display: inline-block;
    padding: 14px 36px;
    background: white;
    color: #1a3a7a;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    animation: glowPulse 3s ease-in-out infinite;
}

.hero-modern .btn-hero-primary:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
}

.hero-modern .btn-hero-secondary {
    display: inline-block;
    padding: 14px 36px;
    border: 2px solid rgba(255, 255, 255, 0.8);
    color: white;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

.hero-modern .btn-hero-secondary:hover {
    background: white;
    color: #1a3a7a;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 50px rgba(255, 255, 255, 0.2);
}

.hero-modern .hero-image {
    flex: 1;
    min-width: 200px;
    text-align: center;
    animation: float 4s ease-in-out infinite;
}

.hero-modern .hero-image .hero-icon {
    font-size: 10rem;
    display: inline-block;
    filter: drop-shadow(0 20px 60px rgba(0, 0, 0, 0.2));
    animation: float 5s ease-in-out infinite;
}

/* ===== ስታቲስቲክስ ===== */
.stats-section-modern {
    padding: 40px 0 50px;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

.stats-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
}

.stat-card-modern {
    background: white;
    padding: 28px 20px;
    border-radius: 20px;
    border: 2px solid #e2e8f0;
    text-align: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    animation: fadeInUp 0.7s ease-out forwards;
    opacity: 0;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.stat-card-modern:nth-child(1) {
    animation-delay: 0.05s;
}

.stat-card-modern:nth-child(2) {
    animation-delay: 0.10s;
}

.stat-card-modern:nth-child(3) {
    animation-delay: 0.15s;
}

.stat-card-modern:nth-child(4) {
    animation-delay: 0.20s;
}

.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899, #f59e0b, #3b82f6);
    background-size: 200% 100%;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.6s ease;
}

.stat-card-modern:hover::before {
    transform: scaleX(1);
    animation: shimmer 1.5s ease-in-out infinite;
}

.stat-card-modern:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.15);
    border-color: #3b82f6;
}

.stat-card-modern .stat-icon {
    font-size: 2.8rem;
    display: block;
    margin-bottom: 10px;
}

.stat-card-modern:nth-child(1) .stat-icon {
    animation: float 4s ease-in-out infinite;
}

.stat-card-modern:nth-child(2) .stat-icon {
    animation: float 4.5s ease-in-out infinite 0.5s;
}

.stat-card-modern:nth-child(3) .stat-icon {
    animation: float 3.5s ease-in-out infinite 1s;
}

.stat-card-modern:nth-child(4) .stat-icon {
    animation: float 5s ease-in-out infinite 0.3s;
}

.stat-card-modern .stat-number {
    font-size: 2.8rem;
    font-weight: 800;
    display: inline-block;
    animation: countUp 1s ease-out forwards;
}

.stat-card-modern .stat-number.green {
    color: #10b981;
}

.stat-card-modern .stat-number.blue {
    color: #3b82f6;
}

.stat-card-modern .stat-number.purple {
    color: #8b5cf6;
}

.stat-card-modern .stat-number.orange {
    color: #f59e0b;
}

.stat-card-modern .stat-label {
    font-size: 0.9rem;
    color: #64748b;
    margin-top: 8px;
    font-weight: 500;
}

/* ===== ሃሳቦች ===== */
.ideas-section-modern {
    padding: 50px 0;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

.section-header-modern {
    text-align: center;
    margin-bottom: 40px;
    animation: fadeInDown 0.7s ease-out;
}

.section-header-modern h2 {
    font-size: 2.2rem;
    font-weight: 800;
    color: #0f172a;
}

.section-header-modern h2 .section-icon {
    display: inline-block;
    animation: wiggle 2s ease-in-out infinite;
}

.section-header-modern h2 .rainbow-text {
    animation: rainbow 4s linear infinite;
}

.section-header-modern p {
    color: #64748b;
    font-size: 1rem;
    margin-top: 4px;
}

.ideas-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

.idea-card-modern {
    background: white;
    padding: 28px;
    border-radius: 20px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    animation: slideInLeft 0.7s ease-out forwards;
    opacity: 0;
    position: relative;
    overflow: hidden;
    animation: borderGlow 3s ease-in-out infinite;
}

.idea-card-modern:nth-child(1) {
    animation-delay: 0.05s;
}

.idea-card-modern:nth-child(2) {
    animation-delay: 0.10s;
}

.idea-card-modern:nth-child(3) {
    animation-delay: 0.15s;
}

.idea-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #f59e0b, #fcd34d, #f59e0b);
    background-size: 200% 100%;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.6s ease;
}

.idea-card-modern:hover::before {
    transform: scaleX(1);
    animation: shimmer 1.5s ease-in-out infinite;
}

.idea-card-modern:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 60px rgba(26, 58, 122, 0.1);
    border-color: #f59e0b;
}

.idea-card-modern .idea-badge {
    display: inline-block;
    padding: 4px 14px;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #b45309;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 12px;
}

.idea-card-modern h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.idea-card-modern p {
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 12px;
    line-height: 1.6;
}

.idea-card-modern .idea-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
}

.idea-card-modern .idea-rating {
    color: #f59e0b;
    font-weight: 600;
}

.idea-card-modern .idea-votes {
    color: #64748b;
}

.idea-card-modern .idea-category {
    display: inline-block;
    padding: 2px 12px;
    background: #f1f5f9;
    border-radius: 50px;
    font-size: 0.7rem;
    color: #64748b;
    margin-top: 10px;
}

/* ===== ስታርትአፖች ===== */
.startups-section-modern {
    padding: 50px 0;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

.startups-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

.startup-card-modern {
    background: white;
    padding: 28px;
    border-radius: 20px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    animation: slideInRight 0.7s ease-out forwards;
    opacity: 0;
    position: relative;
    overflow: hidden;
    animation: borderGlow 3.5s ease-in-out infinite;
}

.startup-card-modern:nth-child(1) {
    animation-delay: 0.05s;
}

.startup-card-modern:nth-child(2) {
    animation-delay: 0.10s;
}

.startup-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #ec4899, #8b5cf6, #ec4899);
    background-size: 200% 100%;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.6s ease;
}

.startup-card-modern:hover::before {
    transform: scaleX(1);
    animation: shimmer 1.5s ease-in-out infinite;
}

.startup-card-modern:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 60px rgba(26, 58, 122, 0.1);
    border-color: #8b5cf6;
}

.startup-card-modern .startup-logo {
    font-size: 2.5rem;
    display: block;
    margin-bottom: 10px;
}

.startup-card-modern h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
}

.startup-card-modern p {
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 12px;
    line-height: 1.6;
}

.startup-card-modern .startup-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: #64748b;
}

/* ===== CTA ===== */
.cta-modern {
    text-align: center;
    padding: 50px 20px;
    margin-top: 30px;
    background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 30%, #8b5cf6 60%, #ec4899 100%);
    background-size: 300% 300%;
    border-radius: 30px;
    color: white;
    animation: gradientMove 6s ease-in-out infinite;
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.cta-modern::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.06) 0%, transparent 60%);
    animation: spinSlow 20s linear infinite;
}

.cta-modern::after {
    content: '';
    position: absolute;
    inset: 2px;
    border-radius: 28px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.cta-modern:hover {
    transform: scale(1.02) translateY(-4px);
    box-shadow: 0 30px 80px rgba(26, 58, 122, 0.35);
}

.cta-modern h2 {
    font-size: 2.2rem;
    font-weight: 800;
    position: relative;
    z-index: 1;
}

.cta-modern h2 .cta-icon {
    display: inline-block;
    animation: wiggle 2s ease-in-out infinite;
}

.cta-modern p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 20px;
    position: relative;
    z-index: 1;
}

.cta-modern .btn-cta {
    display: inline-block;
    padding: 14px 40px;
    background: white;
    color: #1a3a7a;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    z-index: 1;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.cta-modern .btn-cta:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
}

/* ===== ቁልፎች ===== */
.btn-outline-modern {
    display: inline-block;
    padding: 10px 28px;
    border: 2px solid #1a3a7a;
    color: #1a3a7a;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.btn-outline-modern:hover {
    background: linear-gradient(135deg, #1a3a7a, #3b82f6);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(26, 58, 122, 0.2);
    border-color: transparent;
}

.text-center {
    text-align: center;
}

.mt-40 {
    margin-top: 40px;
}

/* ===== ሞባይል ምላሽ ===== */
@media (max-width: 768px) {
    .hero-modern {
        padding: 50px 0 40px;
        border-radius: 0 0 30px 30px;
    }

    .hero-modern h1 {
        font-size: 2rem;
    }

    .hero-modern .hero-image .hero-icon {
        font-size: 6rem;
    }

    .hero-modern .container {
        flex-direction: column;
        text-align: center;
    }

    .hero-modern p {
        max-width: 100%;
    }

    .hero-modern .hero-buttons {
        justify-content: center;
    }

    .stats-grid-modern {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .stat-card-modern .stat-number {
        font-size: 2rem;
    }

    .ideas-grid-modern,
    .startups-grid-modern {
        grid-template-columns: 1fr;
    }

    .section-header-modern h2 {
        font-size: 1.6rem;
    }

    .cta-modern h2 {
        font-size: 1.6rem;
    }
}

@media (max-width: 480px) {
    .hero-modern {
        padding: 30px 0 25px;
        border-radius: 0 0 20px 20px;
    }

    .hero-modern h1 {
        font-size: 1.5rem;
    }

    .hero-modern .hero-image .hero-icon {
        font-size: 4rem;
    }

    .hero-modern .btn-hero-primary,
    .hero-modern .btn-hero-secondary {
        padding: 10px 24px;
        font-size: 0.85rem;
        width: 100%;
        text-align: center;
    }

    .hero-modern .hero-buttons {
        flex-direction: column;
        width: 100%;
    }

    .stats-grid-modern {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .stat-card-modern {
        padding: 16px 12px;
        border-radius: 14px;
    }

    .stat-card-modern .stat-number {
        font-size: 1.5rem;
    }

    .stat-card-modern .stat-icon {
        font-size: 2rem;
    }

    .stat-card-modern .stat-label {
        font-size: 0.75rem;
    }

    .idea-card-modern,
    .startup-card-modern {
        padding: 20px 16px;
        border-radius: 14px;
    }

    .section-header-modern h2 {
        font-size: 1.3rem;
    }

    .cta-modern {
        padding: 30px 16px;
        border-radius: 20px;
    }

    .cta-modern h2 {
        font-size: 1.3rem;
    }

    .cta-modern .btn-cta {
        padding: 10px 24px;
        font-size: 0.85rem;
    }
}
</style>

<main>
    <!-- ===== የመግቢያ ክፍል ===== -->
    <section class="hero-modern">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">🚀 <?= __('welcome'); ?></div>
                <h1>
                    <?= __('welcome'); ?>
                    <span class="highlight">Innovate Ethiopia</span>
                </h1>
                <p>
                    <?= __('app_name'); ?> የኢትዮጵያ ኢኖቬሽን እና ፈጠራ መድረክ ነው።
                    አዳዲስ ሃሳቦችን ያቅርቡ፣ ስታርትአፖችን ያግኙ እና አብረን እንፍጠር!
                </p>
                <div class="hero-buttons">
                    <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn-hero-primary">📊 <?= __('dashboard'); ?></a>
                    <a href="ideas.php" class="btn-hero-secondary">💡 <?= __('ideas'); ?></a>
                    <?php else: ?>
                    <a href="register.php" class="btn-hero-primary">📝 <?= __('register'); ?></a>
                    <a href="login.php" class="btn-hero-secondary">🔐 <?= __('login'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-image">
                <span class="hero-icon">🚀</span>
            </div>
        </div>
    </section>

    <!-- ===== ስታቲስቲክስ ===== -->
    <section class="stats-section-modern">
        <div class="container">
            <div class="stats-grid-modern">
                <div class="stat-card-modern">
                    <span class="stat-icon">👥</span>
                    <div class="stat-number blue"><?= $stats['total_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_users'); ?></div>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">🟢</span>
                    <div class="stat-number green"><?= $stats['online_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('online_users'); ?></div>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">💬</span>
                    <div class="stat-number purple"><?= $stats['total_messages'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_messages'); ?></div>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">💡</span>
                    <div class="stat-number orange"><?= count(getIdeas()); ?></div>
                    <div class="stat-label"><?= __('ideas'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ታዋቂ ሃሳቦች ===== -->
    <section class="ideas-section-modern">
        <div class="container">
            <div class="section-header-modern">
                <h2><span class="section-icon">🔥</span> <span class="rainbow-text"><?= __('popular_ideas'); ?></span>
                </h2>
                <p>በኢትዮጵያ ውስጥ ታዋቂ የሆኑ የኢኖቬሽን ሃሳቦች</p>
            </div>

            <div class="ideas-grid-modern">
                <?php if (empty($ideas)): ?>
                <p style="text-align:center; color: #94a3b8; grid-column: 1/-1; padding: 40px 0;">
                    ምንም ሃሳቦች የሉም። የመጀመሪያው ይሁኑ! 🚀
                </p>
                <?php else: ?>
                <?php foreach ($ideas as $idea): ?>
                <div class="idea-card-modern">
                    <div class="idea-badge">🔥 ታዋቂ</div>
                    <h3><?= htmlspecialchars($idea['title']); ?></h3>
                    <p><?= htmlspecialchars(substr($idea['description'] ?? '', 0, 100)) . '...'; ?></p>
                    <div class="idea-meta">
                        <span class="idea-rating">⭐ <?= number_format($idea['votes'] ?? 0, 1); ?></span>
                        <span class="idea-votes">👍 <?= $idea['votes'] ?? 0; ?> ድምጾች</span>
                    </div>
                    <div class="idea-category">#<?= htmlspecialchars($idea['category'] ?? 'አጠቃላይ'); ?></div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="text-center mt-40">
                <a href="ideas.php" class="btn-outline-modern">ሁሉንም ሃሳቦች ይመልከቱ →</a>
            </div>
        </div>
    </section>

    <!-- ===== ስታርትአፖች ===== -->
    <section class="startups-section-modern">
        <div class="container">
            <div class="section-header-modern">
                <h2><span class="section-icon">🚀</span> <span class="rainbow-text"><?= __('recent_startups'); ?></span>
                </h2>
                <p>በኢትዮጵያ እየተመሰረቱ ያሉ አዳዲስ ስታርትአፖች</p>
            </div>

            <div class="startups-grid-modern">
                <?php
                $recentStartups = array_slice($startups, -3, 3);
                if (empty($recentStartups)): ?>
                <p style="text-align:center; color: #94a3b8; grid-column: 1/-1; padding: 40px 0;">
                    ምንም ስታርትአፖች የሉም። የመጀመሪያው ይሁኑ! 🚀
                </p>
                <?php else: ?>
                <?php foreach ($recentStartups as $startup): ?>
                <div class="startup-card-modern">
                    <span class="startup-logo">🏢</span>
                    <h3><?= htmlspecialchars($startup['company'] ?? 'N/A'); ?></h3>
                    <p><?= htmlspecialchars(substr($startup['description'] ?? '', 0, 80)) . '...'; ?></p>
                    <div class="startup-meta">
                        <span>📍 <?= htmlspecialchars($startup['location'] ?? 'N/A'); ?></span>
                        <span>💰 <?= htmlspecialchars($startup['funding'] ?? 'N/A'); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="text-center mt-40">
                <a href="startups.php" class="btn-outline-modern">ሁሉንም ስታርትአፖች ይመልከቱ →</a>
            </div>
        </div>
    </section>

    <!-- ===== የስራ መስመር ===== -->
    <section class="cta-modern">
        <div class="container">
            <h2><span class="cta-icon">🤝</span> አብረን እንፍጠር!</h2>
            <p>ሃሳብ አለህ? ስታርትአፕ አለህ? አሁን ይቀላቀሉ!</p>
            <a href="contact.php" class="btn-cta">📞 አሁን ያነጋግሩን</a>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>