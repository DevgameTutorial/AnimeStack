// JavaScript untuk Admin Sidebar

document.addEventListener('DOMContentLoaded', function() {
    // Toggle sidebar pada tampilan mobile
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('-translate-x-full');
        });
    }

    // Deteksi dan tandai menu aktif
    const currentPath = window.location.pathname;
    const sidebarLinks = document.querySelectorAll('#admin-sidebar a');

    sidebarLinks.forEach(link => {
        const linkPath = new URL(link.href, window.location.origin).pathname;

        // Jika path saat ini cocok dengan path link atau
        // path saat ini adalah sub-path dari link (untuk sub-menu)
        if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {
            link.classList.add('active-link');
        }
    });

    // Tutup sidebar jika user klik di luar sidebar pada tampilan mobile
    document.addEventListener('click', function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggleButton = sidebarToggle.contains(event.target);

        if (!isClickInsideSidebar && !isClickOnToggleButton && window.innerWidth < 768) {
            if (!sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
        }
    });

    // Tampilkan sidebar saat page load pada layar besar
    function checkScreenSize() {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('-translate-x-full');
        } else {
            sidebar.classList.add('-translate-x-full');
        }
    }

    // Cek ukuran layar saat load dan resize
    window.addEventListener('resize', checkScreenSize);
    checkScreenSize();
});
