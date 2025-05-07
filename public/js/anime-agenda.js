// JavaScript untuk halaman Anime Agenda

document.addEventListener('DOMContentLoaded', function() {
    // Menentukan hari ini dalam bahasa Indonesia
    const daysIndonesia = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const today = new Date();
    const todayName = daysIndonesia[today.getDay()];

    // Menambahkan class khusus untuk hari ini
    const dayCards = document.querySelectorAll('.grid-cols-1.md\\:grid-cols-7 > div');

    dayCards.forEach(card => {
        const dayTitle = card.querySelector('h2').textContent.trim();
        if (dayTitle === todayName) {
            card.classList.add('day-today');

            // Menambahkan indikator bahwa ini adalah hari ini
            const dayHeader = card.querySelector('.bg-indigo-800');
            const todayIndicator = document.createElement('span');
            todayIndicator.textContent = '• Hari Ini';
            todayIndicator.classList.add('text-yellow-300', 'text-xs', 'ml-2', 'font-bold');
            dayHeader.querySelector('h2').appendChild(todayIndicator);

            // Scroll ke hari ini jika ada
            setTimeout(() => {
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 500);
        }
    });

    // Menambahkan efek hover pada item anime
    const animeItems = document.querySelectorAll('li');

    animeItems.forEach(item => {
        const img = item.querySelector('img');
        const link = item.querySelector('a');

        if (img && link) {
            // Efek hover untuk gambar
            img.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
                this.style.transition = 'transform 0.3s ease';
            });

            img.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });

            // Membuat link mengambil seluruh area
            item.style.cursor = 'pointer';
            item.addEventListener('click', function(e) {
                if (e.target !== link) {
                    e.preventDefault();
                    link.click();
                }
            });
        }
    });
});
