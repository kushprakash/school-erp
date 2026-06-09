document.addEventListener('DOMContentLoaded', function() {
    // 1. Dark Mode System
    const themeToggleBtn = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme') || 'light';

    // Set initial theme
    if (currentTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        updateDarkThemeIcons(true);
    } else {
        document.documentElement.setAttribute('data-theme', 'light');
        updateDarkThemeIcons(false);
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function() {
            let theme = document.documentElement.getAttribute('data-theme');
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
                updateDarkThemeIcons(false);
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                updateDarkThemeIcons(true);
            }
        });
    }

    function updateDarkThemeIcons(isDark) {
        const icon = document.querySelector('#theme-toggle i');
        if (icon) {
            if (isDark) {
                icon.className = 'fa-solid fa-sun text-warning';
            } else {
                icon.className = 'fa-solid fa-moon text-secondary';
            }
        }
    }

    // 2. Sidebar Collapsible Handler
    const sidebarToggleBtn = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const appWrapper = document.querySelector('.app-wrapper');

    if (sidebarToggleBtn && sidebar) {
        sidebarToggleBtn.addEventListener('click', function() {
            if (window.innerWidth > 991) {
                sidebar.classList.toggle('collapsed');
                if (appWrapper) {
                    appWrapper.classList.toggle('sidebar-collapsed-active');
                }
                localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
            } else {
                sidebar.classList.toggle('mobile-open');
            }
        });
    }

    // Restore sidebar collapse state
    const isSidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isSidebarCollapsed && window.innerWidth > 991 && sidebar) {
        sidebar.classList.add('collapsed');
        if (appWrapper) {
            appWrapper.classList.add('sidebar-collapsed-active');
        }
    }

    // Close mobile sidebar on click outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 991 && sidebar && sidebarToggleBtn) {
            if (!sidebar.contains(event.target) && !sidebarToggleBtn.contains(event.target)) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });

    // 3. Submenu Collapsible Toggle
    const menuHeaders = document.querySelectorAll('.menu-item-has-submenu');
    menuHeaders.forEach(header => {
        header.addEventListener('click', function(e) {
            e.preventDefault();
            const submenu = this.nextElementSibling;
            if (submenu) {
                const isVisible = window.getComputedStyle(submenu).display !== 'none';
                submenu.style.display = isVisible ? 'none' : 'block';
                
                const chevron = this.querySelector('.submenu-chevron');
                if (chevron) {
                    chevron.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(90deg)';
                }
            }
        });
    });
});
