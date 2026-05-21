/**
 * WAK RENTCAR - ADMIN INTERACTIVITY v3.0
 */

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const toggleBtn = document.getElementById('toggleSidebar');
    
    if (!sidebar || !mainContent || !toggleBtn) return;

    const icon = toggleBtn.querySelector('i');

    // Load state from localStorage
    const savedState = localStorage.getItem('adm-v3-collapsed');
    if (savedState === 'true' && window.innerWidth > 1024) {
        sidebar.classList.add('collapsed');
        mainContent.classList.add('expanded');
        if (icon) icon.classList.replace('fa-bars', 'fa-times');
    }

    // Create Overlay for Mobile
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    const toggleSidebar = () => {
        if (window.innerWidth <= 1024) {
            // Mobile Toggle (Active Drawer)
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'initial';
        } else {
            // Desktop Toggle (Collapse)
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            localStorage.setItem('adm-v3-collapsed', sidebar.classList.contains('collapsed'));
        }

        // Toggle Icon
        if (icon) {
            if (sidebar.classList.contains('collapsed') || sidebar.classList.contains('active')) {
                icon.classList.replace('fa-bars', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-bars');
            }
        }
    };

    toggleBtn.addEventListener('click', toggleSidebar);

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = 'initial';
        if (icon) icon.classList.replace('fa-times', 'fa-bars');
    });

    // Close on link click (Mobile)
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = 'initial';
                if (icon) icon.classList.replace('fa-times', 'fa-bars');
            }
        });
    });

    // Handle Resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 1024) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'initial';
            
            if (localStorage.getItem('adm-v3-collapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
                if (icon) icon.classList.replace('fa-bars', 'fa-times');
            }
        } else {
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
    });
});
