// ============================================================
// Innovate Ethiopia - Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', function() {
    // ===== ሜኑ =====
    window.toggleMenu = function() {
        document.querySelector('.nav-menu')?.classList.toggle('open');
    };

    // ===== ማሳወቂያ =====
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => { alert.style.display = 'none'; }, 500);
        }, 5000);
    }

    // ===== ቁጥር መቁጠር =====
    document.querySelectorAll('.stat-number').forEach(el => {
        const target = parseInt(el.textContent) || 0;
        if (target > 0) {
            animateNumber(el, target, 1200);
        }
    });
});

function animateNumber(element, target, duration = 1200) {
    const start = 0;
    const startTime = performance.now();
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = Math.round(start + (target - start) * eased);
        if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
}