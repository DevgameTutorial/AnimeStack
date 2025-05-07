// JavaScript untuk Halaman Anime List

document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk efek loading
    window.simulateLoading = function() {
        const animeList = document.getElementById('anime-list');
        if (!animeList) return; // Periksa apakah elemen ada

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

    // Fungsi untuk memuat data anime dengan AJAX
    window.loadAnimeData = function(page = 1, filters = {}) {
        // Tampilkan skeleton loading
        window.simulateLoading();

        // Dalam implementasi nyata, Anda akan mengirimkan permintaan AJAX ke server
        // Contoh menggunakan fetch:
        /*
        fetch(`/anime/list/data?page=${page}&${new URLSearchParams(filters)}`)
            .then(response => response.json())
            .then(data => {
                // Perbarui DOM dengan data yang diterima
                updateAnimeList(data.animes);
                updatePagination(data.pagination);
            })
            .catch(error => {
                console.error('Error fetching anime data:', error);
            });
        */
    };

    // Efek hover untuk card
    const animeCards = document.querySelectorAll('.anime-card');
    if (animeCards.length > 0) {
        animeCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 8px 12px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 1px 3px rgba(0, 0, 0, 0.1)';
            });
        });
    }

    // Fungsi untuk mengaplikasikan filter dari URL saat halaman dimuat
    function applyFiltersFromURL() {
        const url = new URL(window.location);
        const sort = url.searchParams.get('sort');
        const genre = url.searchParams.get('genre');
        const status = url.searchParams.get('status');
        const search = url.searchParams.get('search');
        const page = url.searchParams.get('page') || 1;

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
