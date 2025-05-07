// JavaScript untuk Halaman Penjadwalan Anime dengan Tailwind CSS dan integrasi database

document.addEventListener('DOMContentLoaded', function() {
    // Elemen-elemen UI berdasarkan ID
    const modal = document.getElementById('animeModal');
    const modalContent = document.getElementById('modal-content');
    const addAnimeBtn = document.getElementById('btn-add-anime');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('btn-cancel');
    const confirmBtn = document.getElementById('btn-confirm');
    const animeSearch = document.getElementById('animeSearch');
    const animeList = document.getElementById('anime-list');
    const dropZones = document.querySelectorAll('.drop-zone');
    const saveIndicator = document.getElementById('save-indicator');

    // Variabel untuk menyimpan data anime
    let animeData = [];

    // Variabel untuk menyimpan anime yang dipilih
    let selectedAnime = [];

    // Load data jadwal saat halaman dimuat
    loadScheduleData();

    // Buka modal saat tombol tambah anime diklik
    addAnimeBtn.addEventListener('click', function() {
        // Load daftar anime dari API
        loadAnimeList();

        modal.classList.remove('hidden');
        document.getElementById('modal-wrapper').classList.add('flex');
        setTimeout(() => {
            modalContent.classList.add('opacity-100');
            modalContent.classList.remove('opacity-0', 'translate-y-4');
        }, 10);
    });

    // Fungsi untuk memuat daftar anime dari API
    function loadAnimeList() {
        // Tambahkan indikator loading
        animeList.innerHTML = `
            <div class="col-span-full flex justify-center items-center py-8">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-indigo-500 rounded-full animate-pulse"></div>
                    <div class="w-3 h-3 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 150ms"></div>
                    <div class="w-3 h-3 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 300ms"></div>
                    <span class="ml-2 text-gray-500">Memuat daftar anime...</span>
                </div>
            </div>
        `;

        // Fetch daftar anime dari API
        fetch('/admin/anime-scheduling/get-anime-list')
            .then(response => response.json())
            .then(data => {
                animeData = data.animes;
                renderAnimeList(animeData);
            })
            .catch(error => {
                animeList.innerHTML = `
                    <div class="col-span-full text-center py-8">
                        <div class="text-red-500 mb-2">Gagal memuat data:</div>
                        <div class="text-gray-500">${error.message}</div>
                        <button class="mt-4 px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition-colors" onclick="loadAnimeList()">Coba Lagi</button>
                    </div>
                `;
            });
    }

    // Fungsi untuk memuat data jadwal dari API
    function loadScheduleData() {
        // Menampilkan loading pada semua drop zone
        dropZones.forEach(zone => {
            zone.innerHTML = `
                <div class="flex justify-center items-center h-full">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></div>
                        <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 150ms"></div>
                        <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 300ms"></div>
                    </div>
                </div>
            `;
        });

        // Fetch data jadwal dari API
        fetch('/admin/anime-scheduling/get-schedule')
            .then(response => response.json())
            .then(data => {
                // Reset semua drop zone
                dropZones.forEach(zone => {
                    zone.innerHTML = `<p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>`;
                });

                // Jika ada data jadwal
                if (data.schedule) {
                    // Render jadwal untuk setiap hari
                    Object.keys(data.schedule).forEach(day => {
                        const dayAnimes = data.schedule[day];
                        const dayColumn = document.querySelector(`.day-column[data-day="${day}"]`);

                        if (dayColumn) {
                            const dropZone = dayColumn.querySelector('.drop-zone');

                            // Hapus pesan kosong
                            dropZone.innerHTML = '';

                            // Render anime untuk hari ini
                            dayAnimes.forEach(scheduleItem => {
                                if (scheduleItem.anime) {
                                    addAnimeItemToDropZone(dropZone, scheduleItem.anime);
                                }
                            });
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Gagal memuat jadwal:', error);

                // Tampilkan pesan error pada semua drop zone
                dropZones.forEach(zone => {
                    zone.innerHTML = `
                        <div class="text-center">
                            <p class="text-red-500 mb-2">Gagal memuat jadwal</p>
                            <p class="text-gray-400 italic">Silakan refresh halaman untuk mencoba lagi</p>
                        </div>
                    `;
                });
            });
    }

    // Fungsi untuk menambahkan item anime ke drop zone
    function addAnimeItemToDropZone(dropZone, anime) {
        // Tambahkan kelas overflow-y-auto jika ini item pertama
        if (!dropZone.querySelector('[data-id]')) {
            dropZone.innerHTML = ''; // Hapus pesan "Belum ada anime"
            dropZone.classList.remove('flex', 'flex-col', 'items-center', 'justify-center');
            dropZone.classList.add('overflow-y-auto');
        }

        const animeItem = document.createElement('div');
        animeItem.className = 'bg-gradient-to-r from-white to-gray-50 border-l-4 border-indigo-500 rounded-lg p-5 mb-4 shadow-md hover:shadow-lg cursor-grab relative transform transition-all duration-200 hover:-translate-y-1';
        animeItem.setAttribute('draggable', true);
        animeItem.dataset.id = anime.id;

        // Tentukan episode info
        const episodeInfo = `${anime.total_episodes} Episode`;

        // Tentukan status anime dengan pemeriksaan lebih lengkap
        const statusLower = anime.status_ongoing ? anime.status_ongoing.toLowerCase() : '';
        let statusText = 'Sedang Berlangsung'; // Default

        if (statusLower === 'selesai' ||
            statusLower === 'complete' ||
            statusLower === 'completed' ||
            statusLower.includes('selesai') ||
            statusLower.includes('complete')) {
            statusText = 'Selesai';
        }

        animeItem.innerHTML = `
            <button class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-500 text-white flex items-center justify-center opacity-0 hover:opacity-100 hover:bg-red-600 transition-all duration-200 text-xl">&times;</button>
            <h4 class="font-semibold text-gray-800 mb-2 text-lg">${anime.title}</h4>
            <div class="flex flex-col">
                <p class="text-gray-600">${episodeInfo}</p>
                <span class="inline-block px-2 py-1 text-xs rounded-full ${statusText === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'} font-medium mt-1 w-fit">${statusText}</span>
            </div>
        `;

        // Event untuk tombol hapus
        const removeBtn = animeItem.querySelector('button');
        removeBtn.addEventListener('click', function(e) {
            e.stopPropagation();

            // Simpan referensi ke item anime untuk animasi
            const item = this.parentElement;
            const day = item.closest('.day-column').dataset.day;
            const animeId = item.dataset.id;

            // Animasi hapus
            item.classList.add('opacity-0', 'translate-x-4');

            // Kirim permintaan hapus ke server
            removeAnimeFromSchedule(day, animeId, function(success) {
                if (success) {
                    setTimeout(() => {
                        item.remove();

                        // Tampilkan pesan kosong jika tidak ada anime
                        if (dropZone.querySelectorAll('[data-id]').length === 0) {
                            const emptyMsg = document.createElement('p');
                            emptyMsg.className = 'text-gray-400 italic text-center';
                            emptyMsg.textContent = 'Belum ada anime dijadwalkan';
                            dropZone.appendChild(emptyMsg);
                        }
                    }, 300);
                } else {
                    // Jika gagal, kembalikan tampilan
                    item.classList.remove('opacity-0', 'translate-x-4');
                }
            });
        });

        // Implementasi drag & drop
        animeItem.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('text/plain', anime.id);
            e.dataTransfer.setData('source-day', this.closest('.day-column').dataset.day);
            this.classList.add('opacity-50', 'scale-105', 'shadow-lg');
        });

        animeItem.addEventListener('dragend', function() {
            this.classList.remove('opacity-50', 'scale-105', 'shadow-lg');
        });

        dropZone.appendChild(animeItem);
    }

    // Fungsi untuk menghapus anime dari jadwal
    function removeAnimeFromSchedule(day, animeId, callback) {
        fetch('/admin/anime-scheduling/remove-anime', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ day: day, anime_id: animeId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSaveIndicator();
                showNotification(data.message || 'Anime berhasil dihapus dari jadwal', 'success');
                if (callback) callback(true);
            } else {
                showNotification(data.message || 'Gagal menghapus anime dari jadwal', 'error');
                if (callback) callback(false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat menghapus anime', 'error');
            if (callback) callback(false);
        });
    }

    // Cari anime dengan debounce
    let searchTimeout;
    animeSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchInput = this;

        // Tambahkan indikator pencarian
        let indicator = document.querySelector('.search-indicator');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.className = 'search-indicator absolute right-3 top-1/2 transform -translate-y-1/2';
            indicator.innerHTML = '<div class="flex space-x-1"><div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce"></div><div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 150ms"></div><div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 300ms"></div></div>';
            searchInput.parentNode.appendChild(indicator);
        }

        searchTimeout = setTimeout(() => {
            const searchTerm = searchInput.value.toLowerCase();
            const filteredAnime = animeData.filter(anime =>
                anime.title.toLowerCase().includes(searchTerm)
            );

            // Hapus indikator pencarian
            if (indicator) indicator.remove();

            renderAnimeList(filteredAnime);
        }, 300);
    });

    // Render daftar anime dalam modal
    function renderAnimeList(animes) {
        animeList.innerHTML = '';

        if (animes.length === 0) {
            const noResults = document.createElement('div');
            noResults.className = 'col-span-full text-center py-8 text-gray-500 italic';
            noResults.textContent = 'Tidak ada anime yang cocok dengan pencarian Anda';
            animeList.appendChild(noResults);
            return;
        }

        animes.forEach(anime => {
            const animeCard = document.createElement('div');
            animeCard.className = 'bg-gray-50 border-2 border-gray-200 rounded-lg p-5 cursor-pointer transition-all duration-200 hover:border-indigo-500 hover:shadow-lg hover:-translate-y-1 hover:bg-gray-100';
            animeCard.dataset.id = anime.id;

            // Tentukan episode dan status
            const episodeInfo = `${anime.total_episodes} Episode`;

            // Tentukan status anime dengan pemeriksaan lebih lengkap
            const statusLower = anime.status_ongoing ? anime.status_ongoing.toLowerCase() : '';
            let statusText = 'Sedang Berlangsung'; // Default

            if (statusLower === 'selesai' ||
                statusLower === 'complete' ||
                statusLower === 'completed' ||
                statusLower.includes('selesai') ||
                statusLower.includes('complete')) {
                statusText = 'Selesai';
            }

            animeCard.innerHTML = `
                <h4 class="font-semibold text-gray-800 mb-2 text-lg">${anime.title}</h4>
                <p class="text-gray-600 mb-2">${episodeInfo}</p>
                <span class="inline-block mt-1 px-3 py-1 text-sm rounded-full ${statusText === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'} font-medium">${statusText}</span>
            `;

            // Menandai anime yang sudah dipilih
            if (selectedAnime.includes(anime.id)) {
                animeCard.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-300', 'border-2');
            }

            // Event untuk memilih anime
            animeCard.addEventListener('click', function() {
                // Toggle tampilan visual
                this.classList.toggle('border-indigo-500');
                this.classList.toggle('bg-indigo-50');
                this.classList.toggle('ring-2');
                this.classList.toggle('ring-indigo-300');
                this.classList.toggle('border-2');

                const animeId = parseInt(this.dataset.id);
                const isSelected = this.classList.contains('border-indigo-500');

                // Tambah atau hapus dari array selectedAnime sesuai dengan status visual
                if (isSelected) {
                    // Efek animasi saat dipilih
                    const ripple = document.createElement('span');
                    ripple.className = 'absolute inset-0 rounded-lg bg-indigo-400 opacity-30 transform scale-0';
                    ripple.style.transformOrigin = 'center';
                    ripple.style.animation = 'ripple-animation 0.6s ease-out forwards';
                    this.style.overflow = 'hidden';
                    this.style.position = 'relative';
                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);

                    // Tambahkan ke array selectedAnime jika belum ada
                    if (!selectedAnime.includes(animeId)) {
                        selectedAnime.push(animeId);
                        console.log(`Anime ID ${animeId} ditambahkan, selectedAnime:`, selectedAnime);
                    }
                } else {
                    // Hapus dari array selectedAnime
                    const index = selectedAnime.indexOf(animeId);
                    if (index > -1) {
                        selectedAnime.splice(index, 1);
                        console.log(`Anime ID ${animeId} dihapus, selectedAnime:`, selectedAnime);
                    }
                }

                // Update counter badge
                updateSelectionCounter();
            });

            animeList.appendChild(animeCard);
        });

        // Tambahkan CSS untuk animasi ripple
        if (!document.getElementById('ripple-animation-style')) {
            const style = document.createElement('style');
            style.id = 'ripple-animation-style';
            style.textContent = `
                @keyframes ripple-animation {
                    0% {
                        transform: scale(0);
                        opacity: 0.3;
                    }
                    100% {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    // Update counter untuk anime yang dipilih
    function updateSelectionCounter() {
        let counter = document.querySelector('.selection-counter');

        if (selectedAnime.length > 0) {
            if (!counter) {
                const modalHeader = document.querySelector('.modal-content .bg-gradient-to-r.from-indigo-700');

                // Hanya buat counter jika modalHeader ditemukan
                if (modalHeader) {
                    counter = document.createElement('div');
                    counter.className = 'selection-counter absolute top-4 right-14 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-md';
                    modalHeader.appendChild(counter);
                    counter.textContent = selectedAnime.length;
                    counter.style.display = 'flex';
                }
            } else {
                counter.textContent = selectedAnime.length;
                counter.style.display = 'flex';
            }
        } else if (counter) {
            counter.style.display = 'none';
        }
    }

    // Animasi untuk menutup modal
    function closeAnimeModal() {
        modalContent.classList.remove('opacity-100');
        modalContent.classList.add('opacity-0', 'translate-y-4');
        setTimeout(() => {
            document.getElementById('modal-wrapper').classList.remove('flex');
            modal.classList.add('hidden');
        }, 300);
    }

    closeModal.addEventListener('click', closeAnimeModal);
    cancelBtn.addEventListener('click', closeAnimeModal);

    // Fungsi untuk memvalidasi konsistensi antara UI (card yang dipilih) dan array selectedAnime
    function validateSelectionConsistency() {
        // Kumpulkan semua ID anime yang kartunya dipilih di UI
        const selectedCardsIds = Array.from(document.querySelectorAll('#anime-list [data-id].border-indigo-500'))
            .map(card => parseInt(card.dataset.id));

        // Pastikan array selectedAnime hanya berisi ID yang ada di UI
        selectedAnime = selectedAnime.filter(id => selectedCardsIds.includes(id));

        // Pastikan semua kartu yang dipilih di UI ada dalam array selectedAnime
        selectedCardsIds.forEach(id => {
            if (!selectedAnime.includes(id)) {
                selectedAnime.push(id);
            }
        });

        // Perbarui counter untuk memastikan konsistensi
        updateSelectionCounter();
    }

    // Panggil validasi sebelum konfirmasi
    confirmBtn.addEventListener('click', function() {
        // Validasi konsistensi
        validateSelectionConsistency();

        // Periksa kembali setelah validasi
        if (selectedAnime.length === 0) {
            showNotification('Silakan pilih minimal satu anime', 'error');
            return;
        }

        // Buat modal pemilihan hari
        createDaySelectionModal();
    });

    // Membuat modal untuk pemilihan hari
    function createDaySelectionModal() {
        // Simpan array selectedAnime saat ini untuk memastikan konsistensi
        const originalSelectedAnime = [...selectedAnime];

        // Sembunyikan modal anime
        modalContent.classList.remove('opacity-100');
        modalContent.classList.add('opacity-0', 'translate-y-4');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            // Buat modal baru untuk memilih hari
            const daySelectionModal = document.createElement('div');
            daySelectionModal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-gradient-to-br from-indigo-900/70 to-purple-900/70 backdrop-blur-sm';
            daySelectionModal.id = 'day-selection-modal';

            const modalContent = document.createElement('div');
            modalContent.className = 'bg-white rounded-2xl max-w-xl w-11/12 max-h-[85vh] flex flex-col shadow-2xl transform transition-all opacity-0 translate-y-4 mx-auto mt-6';

            modalContent.innerHTML = `
                <div class="bg-gradient-to-r from-indigo-700 to-indigo-600 text-white px-6 py-4 rounded-t-2xl flex justify-between items-center">
                    <h2 class="text-xl font-semibold">Pilih Hari untuk Jadwal</h2>
                    <button class="close-day-modal text-white hover:bg-white/20 rounded-full h-8 w-8 flex items-center justify-center transition-all duration-200 transform hover:rotate-90">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto flex-1">
                    <p class="text-center text-gray-600 mb-5">Pilih hari untuk menjadwalkan ${selectedAnime.length} anime yang dipilih:</p>
                    <div class="flex flex-wrap justify-center gap-3 mb-2" id="day-buttons-container">
                        <button data-day="senin" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Senin</button>
                        <button data-day="selasa" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Selasa</button>
                        <button data-day="rabu" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Rabu</button>
                        <button data-day="kamis" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Kamis</button>
                        <button data-day="jumat" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Jumat</button>
                        <button data-day="sabtu" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Sabtu</button>
                        <button data-day="minggu" class="day-btn px-6 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-800 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all duration-200 font-medium hover:-translate-y-1">Minggu</button>
                    </div>
                </div>
            `;

            daySelectionModal.appendChild(modalContent);
            document.body.appendChild(daySelectionModal);

            // Animasi
            setTimeout(() => {
                modalContent.classList.remove('opacity-0', 'translate-y-4');
                modalContent.classList.add('opacity-100', 'translate-y-0');
            }, 10);

            // Event untuk tombol hari
            const dayButtons = daySelectionModal.querySelectorAll('.day-btn');
            dayButtons.forEach(btn => {
                // Event untuk memilih hari
                btn.addEventListener('click', function() {
                    const selectedDay = this.dataset.day;

                    // Efek visual saat diklik
                    this.classList.add('bg-gradient-to-r', 'from-indigo-600', 'to-indigo-500', 'text-white', 'border-indigo-600', 'transform', 'scale-105', 'shadow-lg');

                    // Disable semua tombol hari
                    dayButtons.forEach(button => {
                        button.disabled = true;
                        button.classList.add('opacity-50', 'cursor-not-allowed');
                    });

                    // Tampilkan loading
                    this.disabled = true;
                    const originalText = this.textContent;
                    this.innerHTML = `
                        <div class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Menyimpan...
                        </div>
                    `;

                    // Panggil fungsi untuk menambahkan anime ke jadwal
                    addAnimeToSchedule(selectedDay, function(success, data) {
                        // Hapus loading state dari tombol yang diklik
                        btn.innerHTML = originalText;

                        // Tampilkan hasil dalam modal jika ada anime yang sudah ada
                        if (data && data.existing_count > 0) {
                            // Hapus semua konten di .p-6
                            const contentContainer = modalContent.querySelector('.p-6');
                            contentContainer.innerHTML = '';

                            // Buat div hasil
                            const resultDiv = document.createElement('div');
                            resultDiv.className = 'py-2';

                            let resultHTML = `<h3 class="text-lg font-semibold text-center mb-4">Hasil Penjadwalan</h3>`;

                            if (data.added_count > 0) {
                                resultHTML += `<p class="text-green-600 font-medium mb-3">${data.added_count} anime berhasil ditambahkan</p>`;
                            }

                            if (data.existing_count > 0) {
                                resultHTML += `
                                    <p class="text-amber-600 font-medium mb-2">${data.existing_count} anime sudah ada dalam jadwal hari ${capitalize(selectedDay)}:</p>
                                    <ul class="mb-4 text-sm text-gray-600 bg-amber-50 p-3 rounded-lg border border-amber-200">
                                `;

                                for (const animeId in data.existing_anime_names) {
                                    resultHTML += `<li class="mb-1 flex items-start">
                                        <span class="text-amber-500 mr-2">⚠</span>
                                        ${data.existing_anime_names[animeId]}
                                    </li>`;
                                }

                                resultHTML += `</ul>`;
                            }

                            // Tambahkan tombol
                            resultHTML += `
                                <div class="mt-6 flex justify-between">
                                    <button id="btn-back-to-anime" class="px-6 py-3 border border-indigo-500 text-indigo-600 rounded-lg hover:bg-indigo-50 transition-all duration-200 font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        Kembali ke Pilihan Anime
                                    </button>
                                    <button id="btn-close-result" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-lg font-medium hover:shadow-lg transform transition-all duration-200 hover:-translate-y-1">Selesai</button>
                                </div>
                            `;

                            resultDiv.innerHTML = resultHTML;
                            contentContainer.appendChild(resultDiv);

                            // Event untuk tombol Selesai
                            contentContainer.querySelector('#btn-close-result').addEventListener('click', function() {
                                modalContent.classList.remove('opacity-100', 'translate-y-0');
                                modalContent.classList.add('opacity-0', 'translate-y-4');
                                setTimeout(() => {
                                    daySelectionModal.remove();
                                }, 300);
                            });

                            // Event untuk tombol Kembali
                            contentContainer.querySelector('#btn-back-to-anime').addEventListener('click', function() {
                                // Hapus modal hari
                                modalContent.classList.remove('opacity-100', 'translate-y-0');
                                modalContent.classList.add('opacity-0', 'translate-y-4');

                                setTimeout(() => {
                                    daySelectionModal.remove();

                                    // Hapus anime yang sudah berhasil ditambahkan dari array
                                    if (data.added_count > 0 && data.animes && data.animes.length > 0) {
                                        const addedIds = data.animes.map(anime => anime.id);

                                        // Filter untuk menyimpan anime yang belum ditambahkan
                                        selectedAnime = originalSelectedAnime.filter(id => !addedIds.includes(id));
                                    } else {
                                        // Jika tidak ada yang ditambahkan, gunakan array asli
                                        selectedAnime = [...originalSelectedAnime];
                                    }

                                    // Buka kembali modal pemilihan anime
                                    modal.classList.remove('hidden');
                                    document.getElementById('modal-wrapper').classList.add('flex');

                                    setTimeout(() => {
                                        const animeModalContent = document.getElementById('modal-content');
                                        animeModalContent.classList.add('opacity-100');
                                        animeModalContent.classList.remove('opacity-0', 'translate-y-4');

                                        // Reset dan perbarui tampilan UI sesuai dengan selectedAnime yang sudah difilter
                                        document.querySelectorAll('#anime-list [data-id]').forEach(card => {
                                            const animeId = parseInt(card.dataset.id);

                                            // Hapus semua seleksi terlebih dahulu
                                            card.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');

                                            // Tambahkan seleksi hanya untuk anime yang masih dalam array selectedAnime
                                            if (selectedAnime.includes(animeId)) {
                                                card.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');
                                            }
                                        });

                                        // Perbarui counter setelah UI diperbarui
                                        updateSelectionCounter();

                                        // Validasi final untuk memastikan konsistensi UI dan data
                                        validateSelectionConsistency();
                                    }, 10);
                                }, 300);
                            });
                        } else {
                            // Tutup modal jika semua anime berhasil ditambahkan
                            setTimeout(() => {
                                modalContent.classList.remove('opacity-100', 'translate-y-0');
                                modalContent.classList.add('opacity-0', 'translate-y-4');
                                setTimeout(() => {
                                    daySelectionModal.remove();
                                }, 300);
                            }, 400);
                        }
                    });
                });
            });

            // Tutup modal hari - pindahkan kode ini ke dalam setTimeout
            const closeBtn = daySelectionModal.querySelector('.close-day-modal');
            closeBtn.addEventListener('click', function() {
                modalContent.classList.remove('opacity-100', 'translate-y-0');
                modalContent.classList.add('opacity-0', 'translate-y-4');

                setTimeout(() => {
                    daySelectionModal.remove();
                }, 300);
            });
        }, 300);
    }

    // Menambahkan anime ke jadwal hari tertentu
    function addAnimeToSchedule(day, callback) {
        // Format data untuk dikirim ke API
        const requestData = {
            day: day,
            anime_ids: selectedAnime
        };

        // Kirim data ke API untuk menyimpan
        fetch('/admin/anime-scheduling/add-anime', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(requestData)
        })
        .then(response => response.json())
        .then(data => {
            const dayColumn = document.querySelector(`.day-column[data-day="${day}"]`);
            const dropZone = dayColumn.querySelector('.drop-zone');

            // Hapus pesan kosong jika ada
            const emptyMessage = dropZone.querySelector('p');
            if (emptyMessage) {
                emptyMessage.remove();
            }

            // Tentukan tipe notifikasi berdasarkan hasil
            let notificationType = 'success';
            if (data.added_count === 0 && data.existing_count > 0) {
                notificationType = 'warning';
            }

            // Tampilkan notifikasi
            showNotification(data.message, notificationType);

            // Tambahkan anime baru ke UI
            if (data.animes && data.animes.length > 0) {
                data.animes.forEach(anime => {
                    addAnimeItemToDropZone(dropZone, anime);
                });

                // Tampilkan indikator tersimpan jika ada anime yang berhasil ditambahkan
                showSaveIndicator();
            }

            // Reset anime yang dipilih
            selectedAnime = [];

            if (callback) callback(data.success, data);
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat menyimpan', 'error');
            if (callback) callback(false);
        });
    }

    // Menampilkan indikator tersimpan
    function showSaveIndicator() {
        saveIndicator.classList.add('opacity-100');
        setTimeout(() => {
            saveIndicator.classList.remove('opacity-100');
        }, 2000);
    }

    // Implementasi drag & drop untuk memindahkan anime antar hari
    dropZones.forEach(zone => {
        zone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-indigo-500', 'bg-indigo-50/50');
        });

        zone.addEventListener('dragleave', function() {
            this.classList.remove('border-indigo-500', 'bg-indigo-50/50');
        });

        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-indigo-500', 'bg-indigo-50/50');

            const animeId = e.dataTransfer.getData('text/plain');
            const sourceDay = e.dataTransfer.getData('source-day');
            const draggedItem = document.querySelector(`[data-id="${animeId}"]`);
            const targetDay = this.closest('.day-column').dataset.day;

            // Jika tidak ada perubahan hari, tidak perlu melakukan apa-apa
            if (sourceDay === targetDay) return;

            if (draggedItem) {
                // Hapus pesan kosong jika ada
                const emptyMessage = this.querySelector('p');
                if (emptyMessage) {
                    emptyMessage.remove();
                }

                // Dapatkan drop zone asal
                const originalDropZone = draggedItem.parentElement;

                // Sembunyikan item saat pindah & tampilkan indikator loading
                const draggedItemContent = draggedItem.innerHTML;
                draggedItem.innerHTML = `
                    <div class="flex items-center justify-center h-full">
                        <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                `;

                // Pertama hapus dari hari sumber
                removeAnimeFromSchedule(sourceDay, animeId, (success) => {
                    if (success) {
                        // Kemudian tambahkan ke hari target
                        fetch('/admin/anime-scheduling/add-anime', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                day: targetDay,
                                anime_ids: [parseInt(animeId)]
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.added_count > 0) {
                                // Perbarui UI - hapus item yang di-drag dan tambahkan item baru dari respons server
                                draggedItem.remove();

                                if (data.animes && data.animes.length > 0) {
                                    data.animes.forEach(anime => {
                                        addAnimeItemToDropZone(this, anime);
                                    });
                                }

                                // Cek apakah drop zone sebelumnya kosong
                                if (originalDropZone && originalDropZone.querySelectorAll('[data-id]').length === 0) {
                                    const emptyMsg = document.createElement('p');
                                    emptyMsg.className = 'text-gray-400 italic text-center';
                                    emptyMsg.textContent = 'Belum ada anime dijadwalkan';
                                    originalDropZone.appendChild(emptyMsg);
                                }

                                showSaveIndicator();
                                showNotification('Anime berhasil dipindahkan', 'success');
                            } else if (data.existing_count > 0) {
                                // Kembalikan item ke tampilan semula karena anime sudah ada di hari target
                                draggedItem.innerHTML = draggedItemContent;

                                // Tampilkan notifikasi bahwa anime sudah ada di hari target
                                showNotification(`Anime sudah ada dalam jadwal hari ${capitalize(targetDay)}`, 'warning');
                            } else {
                                // Kembalikan tampilan jika gagal
                                draggedItem.innerHTML = draggedItemContent;
                                showNotification(data.message || 'Gagal memindahkan anime', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            draggedItem.innerHTML = draggedItemContent;
                            showNotification('Terjadi kesalahan saat memindahkan anime', 'error');
                        });
                    } else {
                        // Kembalikan tampilan jika gagal menghapus
                        draggedItem.innerHTML = draggedItemContent;
                    }
                });
            }
        });
    });

    // Fungsi untuk mengkapitalisasi huruf pertama
    function capitalize(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }

    // Function untuk menampilkan notifikasi
    function showNotification(message, type = 'info') {
        // Hapus notifikasi yang ada jika ada
        const existingNotification = document.querySelector('.notification-alert');
        if (existingNotification) {
            existingNotification.remove();
        }

        // Buat notifikasi baru
        const notification = document.createElement('div');
        notification.className = `notification-alert fixed bottom-5 right-5 px-6 py-3 rounded-lg shadow-lg transform translate-y-4 opacity-0 transition-all duration-300 flex items-center gap-3 max-w-md z-50`;

        // Styling berdasarkan tipe
        let bgColor, icon;
        switch (type) {
            case 'success':
                bgColor = 'bg-green-500';
                icon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                break;
            case 'error':
                bgColor = 'bg-red-500';
                icon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>';
                break;
            case 'warning':
                bgColor = 'bg-amber-500';
                icon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
                break;
            default:
                bgColor = 'bg-indigo-500';
                icon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
        }

        notification.classList.add(bgColor, 'text-white');

        notification.innerHTML = `
            ${icon}
            <span class="flex-1">${message}</span>
            <button class="text-white/80 hover:text-white transition-colors">&times;</button>
        `;

        document.body.appendChild(notification);

        // Animasi masuk
        setTimeout(() => {
            notification.classList.remove('translate-y-4', 'opacity-0');
            notification.classList.add('translate-y-0', 'opacity-100');
        }, 10);

        // Event untuk tutup notifikasi
        const closeBtn = notification.querySelector('button');
        closeBtn.addEventListener('click', () => {
            notification.classList.add('translate-y-4', 'opacity-0');
            setTimeout(() => {
                notification.remove();
            }, 300);
        });

        // Auto tutup setelah 5 detik
        setTimeout(() => {
            if (document.body.contains(notification)) {
                notification.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 5000);
    }
});
