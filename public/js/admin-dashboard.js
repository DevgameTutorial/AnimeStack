document.addEventListener('DOMContentLoaded', function() {
    // Periksa apakah Chart.js tersedia
    if (typeof Chart === 'undefined') {
        console.error('Chart.js tidak ditemukan. Pastikan Anda telah memuat library Chart.js sebelum script ini.');
        return;
    }

    // Inisialisasi Chart.js
    initializeCharts();

    // Memuat data dummy untuk tabel dan aktivitas
    loadDummyData();

    // Animasi counter untuk statistik
    animateCountersWithReal();

    // Menampilkan tanggal dan waktu di header dashboard
    updateDateTime();
});

// Fungsi untuk memperbarui tanggal dan waktu
function updateDateTime() {
    const dateElement = document.getElementById('current-date');
    const timeElement = document.getElementById('current-time');

    // Jika elemen tidak ditemukan, keluar dari fungsi
    if (!dateElement || !timeElement) return;

    // Set tanggal dalam format Indonesia
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const now = new Date();
    dateElement.textContent = now.toLocaleDateString('id-ID', options);

    // Fungsi untuk memperbarui waktu setiap detik
    function updateTime() {
        const now = new Date();
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();

        // Menambahkan nol di depan angka satu digit
        hours = hours < 10 ? '0' + hours : hours;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        timeElement.textContent = `${hours}:${minutes}:${seconds} WIB`;
    }

    // Perbarui waktu setiap detik
    updateTime();
    setInterval(updateTime, 1000);
}

// Fungsi untuk grafik dengan Chart.js
function initializeCharts() {
    // Grafik distribusi anime per kategori (Pie Chart)
    const animeCtx = document.getElementById('animeChartCategory').getContext('2d');

    // Periksa jika data kategori tersedia dari controller
    if (typeof categoryLabels !== 'undefined' && typeof categoryData !== 'undefined') {
        // Warna untuk setiap kategori
        const backgroundColors = [
            '#4F46E5', '#7C3AED', '#EC4899', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6',
            '#059669', '#D97706', '#DC2626', '#4B5563', '#6366F1'
        ];

        // Batasi jumlah warna sesuai data
        const colors = backgroundColors.slice(0, categoryLabels.length);

        const animeChart = new Chart(animeCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryData,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        padding: 10,
                        bodyFont: {
                            size: 14
                        },
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' anime';
                            }
                        }
                    }
                },
                cutout: '65%',
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
        });
    } else {
        // Jika data tidak tersedia, tampilkan pesan error
        console.error('Data kategori anime tidak tersedia');

        // Tampilkan pesan pada canvas
        const ctx = animeCtx;
        ctx.font = '16px Arial';
        ctx.textAlign = 'center';
        ctx.fillStyle = '#666';
        ctx.fillText('Data kategori tidak tersedia', animeCtx.canvas.width / 2, animeCtx.canvas.height / 2);
    }

    // Grafik pertumbuhan pengguna (Line Chart)
    const userCtx = document.getElementById('userGrowthChart').getContext('2d');

    // Periksa jika data pertumbuhan pengguna tersedia
    if (typeof monthLabels !== 'undefined' && typeof userGrowthData !== 'undefined') {
        const userChart = new Chart(userCtx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Pengguna Baru',
                    data: userGrowthData,
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4F46E5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        bodyFont: {
                            size: 14
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Pengguna Baru: ' + context.raw;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    } else {
        // Jika data tidak tersedia, tampilkan pesan error
        console.error('Data pertumbuhan pengguna tidak tersedia');

        // Tampilkan pesan pada canvas
        const ctx = userCtx;
        ctx.font = '16px Arial';
        ctx.textAlign = 'center';
        ctx.fillStyle = '#666';
        ctx.fillText('Data pertumbuhan pengguna tidak tersedia', userCtx.canvas.width / 2, userCtx.canvas.height / 2);
    }
}

// Fungsi untuk memuat data dummy
function loadDummyData() {
    // Data dummy untuk tabel link rusak
    const brokenLinks = [
        { title: 'Naruto Shippuden', episode: 'Episode 145', date: '24 Jun 2023', status: 'Belum Diperbaiki' },
        { title: 'One Piece', episode: 'Episode 1067', date: '22 Jun 2023', status: 'Sedang Diperbaiki' },
        { title: 'Jujutsu Kaisen', episode: 'Episode 12', date: '20 Jun 2023', status: 'Belum Diperbaiki' },
        { title: 'Demon Slayer', episode: 'Episode 8', date: '18 Jun 2023', status: 'Sudah Diperbaiki' }
    ];

    // Data dummy untuk aktivitas terbaru
    const activities = [
        { action: 'Anime baru ditambahkan', detail: 'Admin telah menambahkan anime "Mushoku Tensei Season 2"', time: '2 jam yang lalu' },
        { action: 'Pengguna baru mendaftar', detail: '15 pengguna baru telah mendaftar hari ini', time: '5 jam yang lalu' },
        { action: 'Link rusak diperbaiki', detail: 'Admin telah memperbaiki 3 link rusak pada anime "Attack on Titan"', time: '8 jam yang lalu' },
        { action: 'Pengumuman dibuat', detail: 'Admin telah membuat pengumuman tentang pemeliharaan server', time: '1 hari yang lalu' }
    ];

    // Memuat data ke tabel
    const tableBody = document.getElementById('broken-links-table');
    brokenLinks.forEach(link => {
        const row = document.createElement('tr');

        const titleCell = document.createElement('td');
        titleCell.className = 'px-6 py-4 whitespace-nowrap';
        titleCell.textContent = link.title;

        const episodeCell = document.createElement('td');
        episodeCell.className = 'px-6 py-4 whitespace-nowrap';
        episodeCell.textContent = link.episode;

        const dateCell = document.createElement('td');
        dateCell.className = 'px-6 py-4 whitespace-nowrap';
        dateCell.textContent = link.date;

        const statusCell = document.createElement('td');
        statusCell.className = 'px-6 py-4 whitespace-nowrap';

        let statusClass = '';
        if (link.status === 'Belum Diperbaiki') {
            statusClass = 'bg-red-100 text-red-800';
        } else if (link.status === 'Sedang Diperbaiki') {
            statusClass = 'bg-yellow-100 text-yellow-800';
        } else {
            statusClass = 'bg-green-100 text-green-800';
        }

        statusCell.innerHTML = `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">${link.status}</span>`;

        row.appendChild(titleCell);
        row.appendChild(episodeCell);
        row.appendChild(dateCell);
        row.appendChild(statusCell);

        tableBody.appendChild(row);
    });

    // Memuat data ke aktivitas terbaru
    const activitiesContainer = document.getElementById('recent-activities');
    activities.forEach(activity => {
        const activityElement = document.createElement('div');
        activityElement.className = 'p-3 bg-gray-50 rounded-lg';

        activityElement.innerHTML = `
            <div class="flex items-center justify-between">
                <h4 class="font-medium text-gray-900">${activity.action}</h4>
                <span class="text-sm text-gray-500">${activity.time}</span>
            </div>
            <p class="mt-1 text-sm text-gray-600">${activity.detail}</p>
        `;

        activitiesContainer.appendChild(activityElement);
    });
}

// Fungsi untuk menganimasikan counter statistik dengan data sebenarnya
function animateCountersWithReal() {
    const totalAnimeEl = document.getElementById('total-anime');
    const activeUsersEl = document.getElementById('active-users');
    const unreadComplaintsEl = document.getElementById('unread-complaints');

    // Menganimasikan elemen jika ada
    if (totalAnimeEl) {
        let targetValue = parseInt(totalAnimeEl.innerText.replace(/\./g, '').replace(/,/g, ''));
        animateCounter(totalAnimeEl, targetValue);
    }

    if (activeUsersEl) {
        let targetValue = parseInt(activeUsersEl.innerText.replace(/\./g, '').replace(/,/g, ''));
        animateCounter(activeUsersEl, targetValue);
    }

    if (unreadComplaintsEl) {
        let targetValue = parseInt(unreadComplaintsEl.innerText.replace(/\./g, '').replace(/,/g, ''));
        animateCounter(unreadComplaintsEl, targetValue);
    }
}

// Fungsi untuk menganimasikan counter
function animateCounter(element, target) {
    // Pastikan target adalah angka yang valid
    if (isNaN(target)) return;

    let current = 0;
    const increment = Math.ceil(target / 50);
    const duration = 1500; // Durasi total animasi dalam milidetik
    const stepTime = Math.max(10, duration / (target / increment));

    const timer = setInterval(() => {
        current += increment;

        if (current >= target) {
            element.textContent = formatNumber(target);
            clearInterval(timer);
        } else {
            element.textContent = formatNumber(current);
        }
    }, stepTime);
}

// Fungsi untuk memformat angka dengan pemisah ribuan
function formatNumber(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
