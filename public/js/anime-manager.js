// JavaScript untuk Halaman Manajemen Anime

document.addEventListener('DOMContentLoaded', function() {
    // Elemen untuk filter dan pencarian
    const searchInput = document.getElementById('search-anime');
    const statusFilter = document.getElementById('filter-status');
    const genreFilter = document.getElementById('filter-genre');

    // Pencarian anime (client-side filtering)
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterAnimeCards(searchTerm, statusFilter.value, genreFilter.value);
    });

    // Filter berdasarkan status
    statusFilter.addEventListener('change', function() {
        filterAnimeCards(searchInput.value.toLowerCase(), this.value, genreFilter.value);
    });

    // Filter berdasarkan genre
    genreFilter.addEventListener('change', function() {
        filterAnimeCards(searchInput.value.toLowerCase(), statusFilter.value, this.value);
    });

    // Menampilkan flash message
    const flashMessage = document.querySelector('.flash-message');
    if (flashMessage) {
        setTimeout(() => {
            flashMessage.classList.add('opacity-0');
            setTimeout(() => {
                flashMessage.remove();
            }, 500);
        }, 3000);
    }

    // Fungsi untuk filter anime cards (client-side)
    function filterAnimeCards(searchTerm, status, genre) {
        const animeCards = document.querySelectorAll('.anime-card');

        animeCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const cardStatusElement = card.querySelector('.absolute span');
            const cardStatus = cardStatusElement ? cardStatusElement.textContent.trim().toLowerCase() : '';
            const genres = Array.from(card.querySelectorAll('.text-xs span')).map(span => span.textContent.toLowerCase());

            let matchStatus = true;
            if (status !== '') {
                if (status === 'completed') {
                    matchStatus = cardStatus === 'selesai';
                } else if (status === 'ongoing') {
                    matchStatus = cardStatus === 'sedang berlangsung';
                }
            }

            const matchSearch = searchTerm === '' || title.includes(searchTerm);
            const matchGenre = genre === '' || genres.some(g => g.includes(genre.toLowerCase()));

            if (matchSearch && matchStatus && matchGenre) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        const noResults = document.getElementById('no-results');
        const visibleCards = Array.from(document.querySelectorAll('.anime-card')).filter(card => card.style.display !== 'none').length;

        if (visibleCards === 0) {
            if (!noResults) {
                const grid = document.getElementById('anime-grid');
                const noResultsMsg = document.createElement('div');
                noResultsMsg.id = 'no-results';
                noResultsMsg.className = 'col-span-4 text-center py-6';
                noResultsMsg.innerHTML = '<p class="text-gray-500">Tidak ada anime yang sesuai dengan filter.</p>';
                grid.appendChild(noResultsMsg);
            }
        } else if (noResults) {
            noResults.remove();
        }
    }
});
