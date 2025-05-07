// JavaScript untuk menangani menu mobile

document.addEventListener('DOMContentLoaded', function() {
    // Tombol toggle untuk menu mobile
    const menuButton = document.querySelector('.mobile-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu');

    menuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });

    // Mendeteksi halaman aktif dan menambahkan class 'active-link'
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('nav a');

    navLinks.forEach(link => {
        const linkPath = new URL(link.href, window.location.origin).pathname;
        if (currentPath === linkPath) {
            link.classList.add('active-link');
        }
    });

    // Interaksi dengan form pencarian
    const searchInputs = document.querySelectorAll('input[type="text"]');
    const searchForms = document.querySelectorAll('form[action*="search"]');

    searchInputs.forEach(input => {
        // Menangani event keyboard pada input pencarian
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const searchTerm = this.value;
                if (searchTerm.trim() !== '') {
                    window.location.href = `/search?q=${encodeURIComponent(searchTerm)}`;
                }
            }
        });

        // Efek animasi saat focus
        input.addEventListener('focus', function() {
            // Menambahkan class untuk parent form
            this.closest('form').classList.add('active-search');

            // Animasi button pencarian
            const searchButton = this.nextElementSibling;
            if (searchButton) {
                searchButton.classList.add('search-active');
            }
        });

        // Menghapus efek saat blur
        input.addEventListener('blur', function() {
            setTimeout(() => {
                this.closest('form').classList.remove('active-search');

                // Menghapus animasi pada button
                const searchButton = this.nextElementSibling;
                if (searchButton) {
                    searchButton.classList.remove('search-active');
                }
            }, 200);
        });
    });
});
