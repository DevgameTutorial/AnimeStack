import Swal from 'sweetalert2';

// Cek apakah ada pesan sukses dari session flash
document.addEventListener('DOMContentLoaded', function() {
    // Deteksi parameter URL untuk success=true
    const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');

    // SweetAlert untuk pesan sukses registrasi
    const registerSuccessMessage = sessionStorage.getItem('register_success');
    if (successParam === 'true' && registerSuccessMessage) {
        Swal.fire({
            title: 'Berhasil!',
            text: registerSuccessMessage,
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4f46e5',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                sessionStorage.removeItem('register_success');
                window.location.href = '/login';
            }
        });
    }

    // SweetAlert untuk pesan error
    const errorMessage = sessionStorage.getItem('error');
    if (errorMessage) {
        Swal.fire({
            title: 'Error!',
            text: errorMessage,
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4f46e5'
        });
        sessionStorage.removeItem('error');
    }

    // Form validation
    const registerForm = document.querySelector('form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const termsChecked = document.getElementById('terms').checked;

            if (password.length < 8) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Password minimal 8 karakter',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }

            if (password !== passwordConfirmation) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Konfirmasi password tidak cocok',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }

            if (!termsChecked) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Anda harus menyetujui syarat dan ketentuan',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
        });
    }
});
