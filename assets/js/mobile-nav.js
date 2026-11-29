// C:\xampp\htdocs\ResearchProject\lms\assets\js\mobile-nav.js

document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
    const body = document.body;

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', () => {
            body.classList.toggle('sidebar-open');
        });

        // Create and manage the overlay
        let overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        body.appendChild(overlay);

        overlay.addEventListener('click', () => {
            body.classList.remove('sidebar-open');
        });
    }
});