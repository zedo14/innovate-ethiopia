<?php
require_once 'includes/functions.php';
$pageTitle = __('dashboard') . ' - ' . __('app_name');
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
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
   ሙሉ ዘመናዊ አኒሜሽን ያለው የዳሽቦርድ ቅጦች
   ============================================================ */

/* ===== መሰረታዊ አኒሜሽኖች ===== */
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
        transform: translateY(-50px) scale(0.95);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-60px) scale(0.9);
    }

    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(60px) scale(0.9);
    }

    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.5) rotate(-5deg);
    }

    to {
        opacity: 1;
        transform: scale(1) rotate(0deg);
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

@keyframes pulseGlow {

    0%,
    100% {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
    }

    50% {
        box-shadow: 0 0 50px rgba(59, 130, 246, 0.3);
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

@keyframes rotateIcon {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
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

@keyframes shake {

    0%,
    100% {
        transform: translateX(0);
    }

    25% {
        transform: translateX(-10px);
    }

    75% {
        transform: translateX(10px);
    }
}

@keyframes ripple {
    0% {
        transform: scale(0);
        opacity: 0.5;
    }

    100% {
        transform: scale(4);
        opacity: 0;
    }
}

/* ===== ገጽ ርዕስ ===== */
.page-header-custom {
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

.page-header-custom::before {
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

.page-header-custom::after {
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

.page-header-custom h1 {
    font-size: 2.5rem;
    font-weight: 800;
    animation: bounceIn 0.8s ease-out;
    position: relative;
    z-index: 1;
}

.page-header-custom h1 .header-icon {
    display: inline-block;
    animation: rotateIcon 8s linear infinite;
}

.page-header-custom p {
    font-size: 1.1rem;
    opacity: 0.9;
    animation: fadeInUp 0.8s ease-out 0.3s both;
    position: relative;
    z-index: 1;
}

/* ===== የስታቲስቲክስ ካርዶች ===== */
.stats-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card-modern {
    background: white;
    padding: 28px 20px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    text-align: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.7s ease-out forwards;
    opacity: 0;
    cursor: pointer;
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

.stat-card-modern:nth-child(5) {
    animation-delay: 0.25s;
}

.stat-card-modern:nth-child(6) {
    animation-delay: 0.30s;
}

.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #1a3a7a, #3b82f6, #60a5fa, #3b82f6, #1a3a7a);
    background-size: 200% 100%;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.6s ease;
}

.stat-card-modern:hover::before {
    transform: scaleX(1);
    animation: shimmer 1.5s ease-in-out infinite;
}

.stat-card-modern::after {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), transparent);
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 0;
}

.stat-card-modern:hover::after {
    opacity: 1;
}

.stat-card-modern:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.15);
    border-color: #3b82f6;
}

.stat-card-modern:active {
    transform: scale(0.95);
    transition-duration: 0.1s;
}

.stat-card-modern .stat-icon {
    font-size: 2.8rem;
    display: block;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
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

.stat-card-modern:nth-child(5) .stat-icon {
    animation: float 4.2s ease-in-out infinite 0.8s;
}

.stat-card-modern:nth-child(6) .stat-icon {
    animation: float 3.8s ease-in-out infinite 1.2s;
}

.stat-card-modern .stat-number {
    font-size: 2.8rem;
    font-weight: 800;
    color: #1a3a7a;
    display: inline-block;
    animation: countUp 1s ease-out forwards;
    position: relative;
    z-index: 1;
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

.stat-card-modern .stat-number.red {
    color: #ef4444;
}

.stat-card-modern .stat-number.pink {
    color: #ec4899;
}

.stat-card-modern .stat-label {
    font-size: 0.9rem;
    color: #64748b;
    margin-top: 8px;
    font-weight: 500;
    position: relative;
    z-index: 1;
}

.stat-card-modern .stat-trend {
    font-size: 0.7rem;
    font-weight: 600;
    margin-top: 6px;
    display: inline-block;
    padding: 3px 14px;
    border-radius: 20px;
    animation: pulse 2s ease-in-out infinite;
    position: relative;
    z-index: 1;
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

/* ===== መገለጫ ካርድ ===== */
.profile-card-modern {
    background: white;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
    animation: slideInLeft 0.7s ease-out 0.3s both;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.profile-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.03) 0%, transparent 70%);
    border-radius: 50%;
    transform: translate(50%, -50%);
}

.profile-card-modern:hover {
    transform: translateY(-6px);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.1);
    border-color: #3b82f6;
}

.profile-card-modern .profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    position: relative;
    z-index: 1;
}

.profile-card-modern .profile-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1a3a7a, #3b82f6);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    font-weight: 700;
    animation: pulseGlow 3s ease-in-out infinite;
    transition: all 0.3s ease;
    flex-shrink: 0;
    position: relative;
}

.profile-card-modern .profile-avatar::after {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    border: 2px solid rgba(59, 130, 246, 0.2);
    animation: pulse 2s ease-in-out infinite;
}

.profile-card-modern .profile-avatar:hover {
    transform: scale(1.1) rotate(10deg);
}

.profile-card-modern .profile-name {
    font-size: 1.4rem;
    font-weight: 700;
    color: #0f172a;
}

.profile-card-modern .profile-role {
    font-size: 0.9rem;
    color: #64748b;
}

.profile-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 14px;
    position: relative;
    z-index: 1;
}

.profile-grid-modern .profile-item {
    padding: 12px 16px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    animation: slideInRight 0.5s ease-out forwards;
    opacity: 0;
    border-left: 3px solid transparent;
}

.profile-grid-modern .profile-item:nth-child(1) {
    animation-delay: 0.1s;
}

.profile-grid-modern .profile-item:nth-child(2) {
    animation-delay: 0.15s;
}

.profile-grid-modern .profile-item:nth-child(3) {
    animation-delay: 0.20s;
}

.profile-grid-modern .profile-item:nth-child(4) {
    animation-delay: 0.25s;
}

.profile-grid-modern .profile-item:nth-child(5) {
    animation-delay: 0.30s;
}

.profile-grid-modern .profile-item:nth-child(6) {
    animation-delay: 0.35s;
}

.profile-grid-modern .profile-item:hover {
    background: #eef2ff;
    transform: translateX(8px) scale(1.02);
    border-left-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
}

.profile-grid-modern .profile-item strong {
    color: #1a3a7a;
    font-size: 0.8rem;
    display: block;
    font-weight: 600;
}

.profile-grid-modern .profile-item span {
    font-size: 0.95rem;
    color: #0f172a;
    font-weight: 500;
}

/* ===== በመስመር ላይ ያሉ ===== */
.online-section-modern {
    background: white;
    padding: 24px 28px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    margin-bottom: 30px;
    animation: slideInRight 0.7s ease-out 0.5s both;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.online-section-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #10b981, #34d399, #10b981);
    background-size: 200% 100%;
    animation: shimmer 2s ease-in-out infinite;
}

.online-section-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.08);
    border-color: #10b981;
}

.online-section-modern .section-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.online-section-modern .section-title .section-icon {
    font-size: 1.4rem;
    animation: pulse 2s ease-in-out infinite;
}

.online-section-modern .badge-count {
    background: #10b981;
    color: white;
    padding: 2px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    animation: pulse 2s ease-in-out infinite;
}

.online-users-list {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.online-user-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #dcfce7;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    color: #15803d;
    font-weight: 500;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    animation: slideInLeft 0.5s ease-out forwards;
    opacity: 0;
    border: 1px solid transparent;
}

.online-user-badge:nth-child(1) {
    animation-delay: 0.1s;
}

.online-user-badge:nth-child(2) {
    animation-delay: 0.2s;
}

.online-user-badge:nth-child(3) {
    animation-delay: 0.3s;
}

.online-user-badge:nth-child(4) {
    animation-delay: 0.4s;
}

.online-user-badge:nth-child(5) {
    animation-delay: 0.5s;
}

.online-user-badge:hover {
    transform: scale(1.08) translateY(-4px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.25);
    border-color: #10b981;
    background: #f0fdf4;
}

.online-user-badge .status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    animation: pulse 1.5s ease-in-out infinite;
}

/* ===== መልእክቶች ===== */
.messages-section-modern {
    background: white;
    padding: 24px 28px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    animation: fadeInUp 0.7s ease-out 0.7s both;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.messages-section-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #8b5cf6, #a78bfa, #8b5cf6);
    background-size: 200% 100%;
    animation: shimmer 2.5s ease-in-out infinite;
}

.messages-section-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 25px 70px rgba(26, 58, 122, 0.08);
    border-color: #8b5cf6;
}

.messages-section-modern .section-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.messages-section-modern .section-title .section-icon {
    font-size: 1.4rem;
    animation: wiggle 3s ease-in-out infinite;
}

.messages-section-modern .badge-count {
    background: #8b5cf6;
    color: white;
    padding: 2px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.message-item-modern {
    padding: 14px 18px;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    border-radius: 12px;
    animation: slideInRight 0.5s ease-out forwards;
    opacity: 0;
    cursor: pointer;
}

.message-item-modern:nth-child(1) {
    animation-delay: 0.1s;
}

.message-item-modern:nth-child(2) {
    animation-delay: 0.2s;
}

.message-item-modern:nth-child(3) {
    animation-delay: 0.3s;
}

.message-item-modern:nth-child(4) {
    animation-delay: 0.4s;
}

.message-item-modern:nth-child(5) {
    animation-delay: 0.5s;
}

.message-item-modern:hover {
    background: #f8fafc;
    transform: translateX(8px) scale(1.01);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

.message-item-modern:last-child {
    border-bottom: none;
}

.message-item-modern .message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.message-item-modern .message-sender {
    font-weight: 600;
    color: #0f172a;
    font-size: 0.95rem;
}

.message-item-modern .message-sender .sender-badge {
    display: inline-block;
    padding: 1px 10px;
    border-radius: 50px;
    font-size: 0.6rem;
    font-weight: 600;
    background: #dbeafe;
    color: #1e40af;
    margin-left: 8px;
}

.message-item-modern .message-time {
    font-size: 0.75rem;
    color: #94a3b8;
}

.message-item-modern .message-text {
    margin-top: 6px;
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.5;
}

/* ===== ባዶ ሁኔታ ===== */
.empty-state-modern {
    text-align: center;
    padding: 40px 0;
    color: #94a3b8;
    animation: fadeInUp 0.6s ease-out;
}

.empty-state-modern .empty-icon {
    font-size: 4rem;
    display: block;
    margin-bottom: 12px;
    opacity: 0.5;
    animation: floatSlow 4s ease-in-out infinite;
}

.empty-state-modern p {
    font-size: 1rem;
}

/* ===== የስራ መስመር (CTA) ===== */
.cta-modern {
    text-align: center;
    padding: 30px;
    margin-top: 25px;
    background: linear-gradient(135deg, #1a3a7a 0%, #3b82f6 50%, #60a5fa 100%);
    background-size: 200% 200%;
    border-radius: 20px;
    color: white;
    animation: fadeInUp 0.7s ease-out 0.9s both;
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
    background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.05) 0%, transparent 60%);
    animation: spinSlow 20s linear infinite;
}

.cta-modern::after {
    content: '';
    position: absolute;
    inset: 2px;
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.cta-modern:hover {
    transform: scale(1.02) translateY(-4px);
    box-shadow: 0 30px 80px rgba(26, 58, 122, 0.35);
    background-position: 100% 50%;
}

.cta-modern h3 {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 6px;
    position: relative;
    z-index: 1;
}

.cta-modern h3 .cta-icon {
    display: inline-block;
    animation: wiggle 2s ease-in-out infinite;
}

.cta-modern p {
    opacity: 0.9;
    margin-bottom: 16px;
    font-size: 1rem;
    position: relative;
    z-index: 1;
}

.cta-modern .btn-cta {
    display: inline-block;
    padding: 12px 36px;
    background: white;
    color: #1a3a7a;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    z-index: 1;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.cta-modern .btn-cta:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    background: #f8fafc;
}

.cta-modern .btn-cta:active {
    transform: scale(0.95);
}

/* ===== ሞባይል ምላሽ ===== */
@media (max-width: 992px) {
    .stats-grid-modern {
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .stats-grid-modern {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .stat-card-modern .stat-number {
        font-size: 2rem;
    }

    .stat-card-modern {
        padding: 20px 16px;
    }

    .profile-grid-modern {
        grid-template-columns: 1fr;
    }

    .page-header-custom {
        padding: 30px 0 25px;
        border-radius: 0 0 25px 25px;
    }

    .page-header-custom h1 {
        font-size: 1.8rem;
    }

    .profile-card-modern {
        padding: 20px;
    }

    .online-section-modern,
    .messages-section-modern {
        padding: 18px 20px;
    }

    .cta-modern {
        padding: 24px 20px;
    }

    .cta-modern h3 {
        font-size: 1.2rem;
    }
}

@media (max-width: 480px) {
    .stats-grid-modern {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card-modern {
        padding: 14px 10px;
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

    .stat-card-modern .stat-trend {
        font-size: 0.6rem;
        padding: 2px 10px;
    }

    .page-header-custom {
        padding: 20px 0 18px;
        border-radius: 0 0 20px 20px;
    }

    .page-header-custom h1 {
        font-size: 1.3rem;
    }

    .page-header-custom p {
        font-size: 0.9rem;
    }

    .profile-card-modern {
        padding: 16px;
        border-radius: 14px;
    }

    .profile-card-modern .profile-avatar {
        width: 50px;
        height: 50px;
        font-size: 1.6rem;
    }

    .profile-card-modern .profile-name {
        font-size: 1.1rem;
    }

    .profile-grid-modern .profile-item {
        padding: 10px 12px;
        font-size: 0.85rem;
    }

    .online-section-modern,
    .messages-section-modern {
        padding: 14px 16px;
        border-radius: 14px;
    }

    .online-section-modern .section-title,
    .messages-section-modern .section-title {
        font-size: 1rem;
    }

    .online-user-badge {
        padding: 5px 14px;
        font-size: 0.75rem;
    }

    .message-item-modern {
        padding: 10px 12px;
    }

    .message-item-modern .message-sender {
        font-size: 0.85rem;
    }

    .message-item-modern .message-text {
        font-size: 0.85rem;
    }

    .cta-modern {
        padding: 18px 16px;
        border-radius: 14px;
    }

    .cta-modern h3 {
        font-size: 1rem;
    }

    .cta-modern p {
        font-size: 0.85rem;
    }

    .cta-modern .btn-cta {
        padding: 10px 24px;
        font-size: 0.85rem;
    }
}
</style>

<main>
    <!-- ===== ገጽ ርዕስ ===== -->
    <section class="page-header-custom">
        <div class="container">
            <h1><span class="header-icon">📊</span> <?= __('dashboard'); ?></h1>
            <p><?= __('welcome'); ?>, <strong><?= htmlspecialchars($user['fullname']); ?></strong>! 👋</p>
        </div>
    </section>

    <!-- ===== ዳሽቦርድ ይዘት ===== -->
    <section class="dashboard-container">
        <div class="container">

            <!-- ===== ስታቲስቲክስ ===== -->
            <div class="stats-grid-modern">
                <div class="stat-card-modern">
                    <span class="stat-icon">👥</span>
                    <div class="stat-number blue"><?= $stats['total_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_users'); ?></div>
                    <span class="stat-trend up">↑ 12%</span>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">🟢</span>
                    <div class="stat-number green"><?= $stats['online_users'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('online_users'); ?></div>
                    <span class="stat-trend up">↑ 5%</span>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">💬</span>
                    <div class="stat-number purple"><?= $stats['total_messages'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('total_messages'); ?></div>
                    <span class="stat-trend up">↑ 8%</span>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">👑</span>
                    <div class="stat-number orange"><?= $stats['admin_count'] ?? 0; ?></div>
                    <div class="stat-label"><?= __('admins'); ?></div>
                    <span class="stat-trend stable">→ 0%</span>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">💡</span>
                    <div class="stat-number pink"><?= count($ideas); ?></div>
                    <div class="stat-label"><?= __('ideas'); ?></div>
                    <span class="stat-trend up">↑ 3%</span>
                </div>
                <div class="stat-card-modern">
                    <span class="stat-icon">🚀</span>
                    <div class="stat-number red"><?= count($startups); ?></div>
                    <div class="stat-label"><?= __('startups'); ?></div>
                    <span class="stat-trend up">↑ 2%</span>
                </div>
            </div>

            <!-- ===== መገለጫ ===== -->
            <div class="profile-card-modern">
                <div class="profile-header">
                    <div class="profile-avatar"><?= strtoupper(substr($user['fullname'], 0, 1)); ?></div>
                    <div>
                        <div class="profile-name"><?= htmlspecialchars($user['fullname']); ?></div>
                        <div class="profile-role">👑 <?= __('admin'); ?></div>
                    </div>
                </div>
                <div class="profile-grid-modern">
                    <div class="profile-item">
                        <strong>📧 <?= __('email'); ?></strong>
                        <span><?= htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="profile-item">
                        <strong>📱 <?= __('phone'); ?></strong>
                        <span><?= htmlspecialchars($user['phone'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="profile-item">
                        <strong>📍 <?= __('location'); ?></strong>
                        <span><?= htmlspecialchars($user['location'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="profile-item">
                        <strong>🆔 <?= __('fayda_card'); ?></strong>
                        <span><?= htmlspecialchars($user['fayda_card'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="profile-item">
                        <strong>💼 <?= __('what_i_do'); ?></strong>
                        <span><?= htmlspecialchars($user['what_i_do'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="profile-item">
                        <strong>📅 <?= __('created_at'); ?></strong>
                        <span><?= date('M d, Y', strtotime($user['created_at'] ?? 'now')); ?></span>
                    </div>
                </div>
            </div>

            <!-- ===== በመስመር ላይ ያሉ ===== -->
            <div class="online-section-modern">
                <div class="section-title">
                    <span class="section-icon">🟢</span>
                    <?= __('online_users'); ?>
                    <span class="badge-count"><?= count($onlineUsers); ?></span>
                </div>
                <div class="online-users-list">
                    <?php if (empty($onlineUsers)): ?>
                    <div class="empty-state-modern">
                        <span class="empty-icon">💤</span>
                        <p><?= __('no_users'); ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($onlineUsers as $u): ?>
                    <span class="online-user-badge">
                        <span class="status-dot"></span>
                        <?= htmlspecialchars($u['fullname']); ?>
                    </span>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ===== መልእክቶች ===== -->
            <div class="messages-section-modern">
                <div class="section-title">
                    <span class="section-icon">💬</span>
                    <?= __('total_messages'); ?>
                    <span class="badge-count"><?= count($messages); ?></span>
                </div>
                <div>
                    <?php if (empty($recentMessages)): ?>
                    <div class="empty-state-modern">
                        <span class="empty-icon">📭</span>
                        <p><?= __('no_messages'); ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($recentMessages as $msg): ?>
                    <div class="message-item-modern">
                        <div class="message-header">
                            <span class="message-sender">
                                <?= htmlspecialchars($msg['sender_name']); ?>
                                <?php if ($msg['sender_id'] == $user['id']): ?>
                                <span class="sender-badge">እኔ</span>
                                <?php endif; ?>
                            </span>
                            <span class="message-time"><?= date('M d, H:i', strtotime($msg['timestamp'])); ?></span>
                        </div>
                        <div class="message-text"><?= htmlspecialchars($msg['message']); ?></div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ===== የስራ መስመር ===== -->
            <div class="cta-modern">
                <h3><span class="cta-icon">💬</span> አዲስ መልእክት መላክ ትፈልጋለህ?</h3>
                <p>ከሌሎች ተጠቃሚዎች ጋር ይግባቡ!</p>
                <a href="chat.php" class="btn-cta">💬 ወደ መግባቢያ ሂድ</a>
            </div>

        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>