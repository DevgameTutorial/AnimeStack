// JavaScript untuk Guest Dashboard

document.addEventListener('DOMContentLoaded', function() {
    // Definisikan fungsi simulateLoading secara global agar bisa diakses oleh Alpine.js
    window.simulateLoading = function() {
        const animeList = document.getElementById('anime-list');
        if (!animeList) return; // Pastikan elemen ditemukan

        const currentState = animeList.innerHTML;

        // Tampilkan skeleton loading
        animeList.innerHTML = '';
        for (let i = 0; i < 12; i++) {
            animeList.innerHTML += createSkeletonCard();
        }

        // Kembalikan konten setelah "loading" selesai
        setTimeout(() => {
            animeList.innerHTML = currentState;

            // Tambahkan animasi untuk kartu yang baru dimuat
            document.querySelectorAll('.anime-card').forEach(card => {
                card.style.opacity = '0';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease';
                    card.style.opacity = '1';
                }, 50);
            });
        }, 1000);
    };

    // Buat elemen skeleton card untuk indikator loading
    function createSkeletonCard() {
        return `
            <div class="bg-white rounded-lg overflow-hidden shadow-md anime-card skeleton-card">
                <div class="relative pb-[130%] bg-gray-200"></div>
                <div class="p-2">
                    <div class="h-4 bg-gray-200 rounded mb-1"></div>
                    <div class="flex gap-1 mb-1">
                        <div class="h-3 w-12 bg-gray-200 rounded-full"></div>
                        <div class="h-3 w-12 bg-gray-200 rounded-full"></div>
                    </div>
                    <div class="h-3 bg-gray-200 rounded"></div>
                </div>
            </div>
        `;
    }

    // Animasi untuk pagination link
    document.querySelectorAll('.content-container nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Tidak perlu preventDefault karena kita ingin halaman berganti
            // Hanya tambahkan efek loading saat mengklik link pagination
            window.simulateLoading();
        });
    });

    // Fungsi untuk mengaplikasikan filter dari URL saat halaman dimuat
    function applyFiltersFromURL() {
        const url = new URL(window.location);
        const sort = url.searchParams.get('sort');
        const genre = url.searchParams.get('genre');
        const status = url.searchParams.get('status');
        const search = url.searchParams.get('search');
        const page = url.searchParams.get('page') || 1;

        // Dalam implementasi sebenarnya, ini akan mengatur state Alpine.js
        // Ini adalah pseudo-code untuk menunjukkan konsep
        /*
        if (sort) Alpine.store('filters').sortFilter = sort;
        if (genre) Alpine.store('filters').genreFilter = genre;
        if (status) Alpine.store('filters').statusFilter = status;
        if (search) Alpine.store('filters').searchQuery = search;
        */

        // Jika ada filter atau halaman yang berbeda, tampilkan indikator loading pada load awal
        if (sort || genre || status || search || page > 1) {
            // Animasi fade-in untuk konten
            const animeList = document.getElementById('anime-list');
            if (animeList) {
                animeList.style.opacity = '0';
                setTimeout(() => {
                    animeList.style.transition = 'opacity 0.5s ease';
                    animeList.style.opacity = '1';
                }, 100);
            }
        }
    }

    // Panggil fungsi saat halaman dimuat
    applyFiltersFromURL();
});
