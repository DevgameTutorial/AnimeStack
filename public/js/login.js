// Menunggu document siap
document.addEventListener('DOMContentLoaded', function() {
    // Referensi ke form dan fields
    const loginForm = document.querySelector('form');
    const emailField = document.getElementById('email');
    const passwordField = document.getElementById('password');
    const submitButton = document.querySelector('button[type="submit"]');

    // Fokus pada field email saat halaman dimuat
    emailField.focus();

    // Animasi saat mengklik tombol submit
    if (submitButton) {
        submitButton.addEventListener('mousedown', function() {
            this.style.transform = 'scale(0.98)';
        });

        submitButton.addEventListener('mouseup', function() {
            this.style.transform = 'scale(1)';
        });
    }

    // Validasi form sederhana (hanya contoh visual)
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;

            if (!emailField.value.trim()) {
                isValid = false;
                emailField.classList.add('border-red-500');

                // Hapus class setelah beberapa saat
                setTimeout(() => {
                    emailField.classList.remove('border-red-500');
                }, 3000);
            }

            if (!passwordField.value.trim()) {
                isValid = false;
                passwordField.classList.add('border-red-500');

                // Hapus class setelah beberapa saat
                setTimeout(() => {
                    passwordField.classList.remove('border-red-500');
                }, 3000);
            }

            // Form handling akan ditangani oleh backend Laravel
            // Ini hanya untuk efek visual
        });
    }

    // Efek hover pada link
    const links = document.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('mouseover', function() {
            this.style.textDecoration = 'underline';
        });

        link.addEventListener('mouseout', function() {
            this.style.textDecoration = 'none';
        });
    });
});
