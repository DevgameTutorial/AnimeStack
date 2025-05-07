// JavaScript untuk Footer AnimeStack

document.addEventListener('DOMContentLoaded', function() {
    // Back to Top Button Functionality
    const backToTopButton = document.getElementById('back-to-top');

    if (backToTopButton) {
        // Menampilkan tombol ketika scroll melebihi 300px
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });

        // Scroll ke atas ketika tombol diklik
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Form Newsletter
    const newsletterForm = document.querySelector('.newsletter-form');

    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value.trim();

            if (isValidEmail(email)) {
                // Di sini Anda bisa menambahkan kode untuk mengirim email ke backend
                // Contoh simulasi sukses:
                emailInput.value = '';
                showToast('Terima kasih telah berlangganan!', 'success');
            } else {
                showToast('Silakan masukkan alamat email yang valid', 'error');
            }
        });
    }

    // Fungsi untuk validasi email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Fungsi untuk menampilkan toast (bisa diganti dengan library toast jika dibutuhkan)
    function showToast(message, type = 'info') {
        // Implementasi sederhana toast notification
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;

        document.body.appendChild(toast);

        // Animasi muncul
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        // Menghilangkan toast setelah 3 detik
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
});