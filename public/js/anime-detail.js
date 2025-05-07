// Script untuk halaman detail anime

document.addEventListener('DOMContentLoaded', function() {
    // Tombol Back to Top
    const backToTopButton = document.createElement('div');
    backToTopButton.className = 'back-to-top';
    backToTopButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>';
    document.body.appendChild(backToTopButton);

    // Tampilkan tombol back to top saat scroll
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    });

    // Scroll ke atas saat tombol diklik
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Track klik pada link download (untuk analytics jika diperlukan)
    const downloadLinks = document.querySelectorAll('.download-link');
    downloadLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const path = this.getAttribute('data-path');
            const episode = this.closest('tr').querySelector('td').textContent;

            // Untuk implementasi analytics di masa depan
            console.log(`Download clicked: ${episode}, Path: ${path}`);

            // Tambahkan ini jika ingin menampilkan konfirmasi download
            // if (!confirm('Apakah Anda yakin ingin mendownload file ini?')) {
            //     e.preventDefault();
            // }
        });
    });

    // Tambahkan kelas untuk styling pada judul seksi
    const sectionHeaders = document.querySelectorAll('h3.text-xl.font-bold');
    sectionHeaders.forEach(header => {
        header.classList.add('section-header');
    });

    // Lazy loading untuk gambar (untuk versi browser yang mendukung)
    const thumbnails = document.querySelectorAll('img');
    if ('loading' in HTMLImageElement.prototype) {
        thumbnails.forEach(img => {
            img.loading = 'lazy';
        });
    }

    // Menampilkan pesan jika ada error saat memuat gambar
    thumbnails.forEach(img => {
        img.addEventListener('error', function() {
            this.src = '/images/layouts-assets/image-not-found.jpg'; // Ganti dengan path gambar default
            this.alt = 'Gambar tidak tersedia';
        });
    });
});
