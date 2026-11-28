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

    // 3. Submenu Accordion Toggle (Smooth top-to-bottom drop, close others cleanly)
    const topMenuItems = document.querySelectorAll('.sidebar-menu > .menu-item');
    const subMenuItems = document.querySelectorAll('.sidebar-menu .collapse .menu-item');
    const allCollapses = document.querySelectorAll('.sidebar-menu .collapse');

    function setActiveTopMenu(el) {
        topMenuItems.forEach(other => other.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    function hideOtherCollapses(exceptId) {
        allCollapses.forEach(col => {
            if (col.id !== exceptId && col.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(col, { toggle: false });
                bsCollapse.hide();
            }
        });
    }

    topMenuItems.forEach((item, idx) => {
        item.addEventListener('click', function(e) {
            if (this.hasAttribute('data-bs-toggle')) {
                e.preventDefault();
                const targetId = (this.getAttribute('href') || '').replace('#', '');
                setActiveTopMenu(this);
                sessionStorage.setItem('erp_active_top_' + window.location.pathname, idx);
                hideOtherCollapses(targetId);
            } else {
                setActiveTopMenu(this);
                sessionStorage.setItem('erp_active_top_' + window.location.pathname, idx);
                hideOtherCollapses(null);
                subMenuItems.forEach(s => s.classList.remove('active'));
                sessionStorage.removeItem('erp_active_sub_' + window.location.pathname);
            }
        });
    });

    subMenuItems.forEach((item, idx) => {
        item.addEventListener('click', function() {
            subMenuItems.forEach(other => other.classList.remove('active'));
            this.classList.add('active');
            const parentCollapse = this.closest('.collapse');
            if (parentCollapse) {
                const toggle = document.querySelector(`.sidebar-menu > .menu-item[href="#${parentCollapse.id}"]`);
                if (toggle) {
                    setActiveTopMenu(toggle);
                    const topIdx = Array.from(topMenuItems).indexOf(toggle);
                    sessionStorage.setItem('erp_active_top_' + window.location.pathname, topIdx);
                }
            }
            sessionStorage.setItem('erp_active_sub_' + window.location.pathname, idx);
        });
    });

    // Restore active state if no server-side route already matched a submenu
    const hasServerSubActive = Array.from(subMenuItems).some(i => i.classList.contains('active'));
    if (!hasServerSubActive) {
        const savedSubIdx = sessionStorage.getItem('erp_active_sub_' + window.location.pathname);
        const savedTopIdx = sessionStorage.getItem('erp_active_top_' + window.location.pathname);
        if (savedSubIdx !== null && subMenuItems[savedSubIdx]) {
            subMenuItems.forEach(other => other.classList.remove('active'));
            subMenuItems[savedSubIdx].classList.add('active');
            const parentCollapse = subMenuItems[savedSubIdx].closest('.collapse');
            if (parentCollapse) parentCollapse.classList.add('show');
        }
        if (savedTopIdx !== null && topMenuItems[savedTopIdx]) {
            setActiveTopMenu(topMenuItems[savedTopIdx]);
        }
    }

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
