// JavaScript untuk halaman Terms & Conditions

document.addEventListener('DOMContentLoaded', function() {
    // Menambahkan section-index untuk animasi
    const sections = document.querySelectorAll('.prose section');
    sections.forEach((section, index) => {
        section.style.setProperty('--section-index', index);
    });

    // Menambahkan smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Tambahkan timestamp terakhir diupdate
    const lastUpdatedElement = document.querySelector('.last-updated');
    if (lastUpdatedElement) {
        const now = new Date();
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        lastUpdatedElement.textContent = now.toLocaleDateString('id-ID', options);
    }

    // Mendeteksi jika user sudah membaca semua syarat dan ketentuan
    let hasReadToBottom = false;

    window.addEventListener('scroll', function() {
        if (hasReadToBottom) return;

        const scrollPosition = window.scrollY + window.innerHeight;
        const pageHeight = document.body.scrollHeight;

        // Jika user telah scroll hingga 90% dari halaman
        if (scrollPosition >= pageHeight * 0.9) {
            hasReadToBottom = true;
            console.log('User telah membaca sebagian besar Syarat dan Ketentuan');

            // Opsi: tampilkan konfirmasi atau aktifkan tombol persetujuan
            const agreeButton = document.querySelector('.agree-button');
            if (agreeButton) {
                agreeButton.classList.remove('opacity-50', 'cursor-not-allowed');
                agreeButton.classList.add('animate-pulse');
                setTimeout(() => {
                    agreeButton.classList.remove('animate-pulse');
                }, 1000);
            }
        }
    });
});