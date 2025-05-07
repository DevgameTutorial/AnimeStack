// Anime Manager Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Cek apakah ini mode edit atau tambah
    const isEditMode = document.getElementById('anime-form').action.includes('/update/');

    // Thumbnail Upload Preview
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnail-preview');
    const thumbnailUploadBtn = document.getElementById('thumbnail-upload-btn');

    if (thumbnailUploadBtn && thumbnailInput) {
        thumbnailUploadBtn.addEventListener('click', function() {
            thumbnailInput.click();
        });
    }

    if (thumbnailInput && thumbnailPreview) {
        thumbnailInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    thumbnailPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Modal Tambah Kategori
    const addCategoryBtn = document.getElementById('add-category-btn');
    const categoryModal = document.getElementById('add-category-modal');
    const closeCategoryModal = document.getElementById('close-category-modal');
    const cancelCategoryBtn = document.getElementById('cancel-category-btn');
    const categoryForm = document.getElementById('category-form');
    const categoryContainer = document.getElementById('category-container');

    if (addCategoryBtn && categoryModal) {
        addCategoryBtn.addEventListener('click', function() {
            categoryModal.style.display = 'flex';
            setTimeout(() => {
                categoryModal.classList.add('active');
            }, 10);
        });
    }

    const closeModal = function() {
        categoryModal.classList.remove('active');
        setTimeout(() => {
            categoryModal.style.display = 'none';
        }, 300);
    };

    if (closeCategoryModal) {
        closeCategoryModal.addEventListener('click', closeModal);
    }

    if (cancelCategoryBtn) {
        cancelCategoryBtn.addEventListener('click', closeModal);
    }

    if (categoryForm && categoryContainer) {
        // Menangani penambahan kategori baru
        categoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const categoryName = document.getElementById('category_name').value.trim();

            if (categoryName) {
                // Kirim request AJAX untuk menambah kategori
                fetch('/admin/categories', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ category_name: categoryName })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Tambahkan kategori baru ke container
                        const category = data.category;
                        const newCategoryItem = document.createElement('div');
                        newCategoryItem.className = 'category-item flex items-center justify-between';
                        newCategoryItem.setAttribute('data-category-id', category.id);

                        const categoryValue = category.category_name.toLowerCase().replace(/\s+/g, '-');
                        newCategoryItem.innerHTML = `
                            <div class="flex items-center">
                                <input type="checkbox" id="category-${categoryValue}" name="categories[]" value="${category.category_name}" class="category-checkbox" checked>
                                <label for="category-${categoryValue}" class="ml-2 text-gray-700">${category.category_name}</label>
                            </div>
                            <button type="button" class="delete-category-btn text-red-500 hover:text-red-700 ml-2" data-category="${categoryValue}" data-category-id="${category.id}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        `;
                        categoryContainer.appendChild(newCategoryItem);

                        // Reset form dan tutup modal
                        document.getElementById('category_name').value = '';
                        closeModal();

                        // Tampilkan notifikasi sukses
                        showNotification('Kategori berhasil ditambahkan!', 'success');
                    } else {
                        showNotification('Gagal menambahkan kategori: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('Terjadi kesalahan: ' + error, 'error');
                });
            }
        });

        // Menangani penghapusan kategori
        categoryContainer.addEventListener('click', function(e) {
            const deleteBtn = e.target.closest('.delete-category-btn');
            if (deleteBtn) {
                const categoryItem = deleteBtn.closest('.category-item');
                const categoryId = deleteBtn.getAttribute('data-category-id');

                if (confirm(`Apakah Anda yakin ingin menghapus kategori ini?`)) {
                    // Kirim request AJAX untuk menghapus kategori
                    fetch(`/admin/categories/${categoryId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Hapus kategori dari DOM
                            categoryItem.remove();
                            showNotification('Kategori berhasil dihapus!', 'success');
                        } else {
                            // Tampilkan pesan error jika kategori masih terhubung dengan anime
                            if (data.related_animes && data.related_animes.length > 0) {
                                let animeList = data.related_animes.join(', ');
                                if (data.related_animes.length > 5) {
                                    animeList = data.related_animes.slice(0, 5).join(', ') + '...';
                                }
                                showNotification(`Kategori tidak dapat dihapus karena masih terhubung dengan anime: ${animeList}`, 'error');
                            } else {
                                showNotification('Gagal menghapus kategori: ' + data.message, 'error');
                            }
                        }
                    })
                    .catch(error => {
                        showNotification('Terjadi kesalahan: ' + error, 'error');
                    });
                }
            }
        });
    }

    // Fungsi untuk menampilkan notifikasi
    function showNotification(message, type = 'info') {
        // Gunakan SweetAlert2 untuk notifikasi
        Swal.fire({
            text: message,
            icon: type,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    }

    // Path Media Download Manager
    const addPathBtn = document.getElementById('add-path-btn');
    const pathMediaContainer = document.getElementById('path-media-container');

    if (addPathBtn && pathMediaContainer) {
        // Tombol tambah jalur media
        addPathBtn.addEventListener('click', function() {
            addPathMediaItem();
        });

        // Listener untuk tombol hapus jalur (termasuk yang sudah ada)
        pathMediaContainer.addEventListener('click', function(e) {
            if (e.target.closest('.delete-path-btn')) {
                const pathItem = e.target.closest('.path-media-item');

                // Hanya hapus jika ada lebih dari satu jalur
                const pathItems = document.querySelectorAll('.path-media-item');
                if (pathItems.length > 1) {
                    pathItem.remove();
                } else {
                    // Jika hanya satu, kosongkan nilai input
                    const inputs = pathItem.querySelectorAll('input');
                    inputs.forEach(input => input.value = '');
                    // Reset select video format
                    const formatSelect = pathItem.querySelector('select[name="video_format[]"]');
                    if (formatSelect) formatSelect.selectedIndex = 0;
                }
            }
        });
    }

    function addPathMediaItem() {
        const itemTemplate = `
            <div class="path-media-item grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-3 bg-gray-50 p-3 rounded-lg">
                <div>
                    <label class="block text-gray-700 text-sm mb-1">Episode</label>
                    <input type="number" name="episode_path[]" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="1">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm mb-1">Path Name</label>
                    <input type="text" name="path_name[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="GDrive, Mega, etc">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm mb-1">Format Video</label>
                    <select name="video_format[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Format --</option>
                        <option value="mp4">MP4</option>
                        <option value="mkv">MKV</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm mb-1">Durasi (menit)</label>
                    <input type="text" name="episode_duration[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="24">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm mb-1">URL</label>
                    <div class="flex">
                        <input type="url" name="path_url[]" class="w-full px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://">
                        <button type="button" class="delete-path-btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-r-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        `;
        pathMediaContainer.insertAdjacentHTML('beforeend', itemTemplate);
    }

    // Form submission validation
    const animeForm = document.getElementById('anime-form');
    if (animeForm) {
        animeForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Mengatur nilai status_ongoing dari checkbox
            const statusOngoingCheckbox = document.getElementById('status_ongoing');
            const hiddenStatusInput = document.querySelector('input[type="hidden"][name="status_ongoing"]');

            if (statusOngoingCheckbox && statusOngoingCheckbox.checked) {
                // Jika checkbox dicentang, gunakan nilai dari checkbox (sedang berlangsung)
                if (hiddenStatusInput) {
                    hiddenStatusInput.disabled = true;
                }
            } else {
                // Jika tidak dicentang, gunakan nilai dari hidden input (selesai)
                if (statusOngoingCheckbox) {
                    statusOngoingCheckbox.disabled = true;
                }
            }

            // Validasi jalur media download
            let isValid = true;
            let errorMessage = '';

            // Validasi fields wajib terlebih dahulu
            if (!document.getElementById('title').value.trim()) {
                errorMessage = 'Judul anime tidak boleh kosong';
                isValid = false;
            } else if (!document.getElementById('total_episodes').value) {
                errorMessage = 'Total episode tidak boleh kosong';
                isValid = false;
            } else if (!document.getElementById('rating').value) {
                errorMessage = 'Rating tidak boleh kosong';
                isValid = false;
            } else if (!document.getElementById('synopsis').value.trim()) {
                errorMessage = 'Sinopsis tidak boleh kosong';
                isValid = false;
            }

            // Validasi path media download
            if (isValid) {
                const episodes = document.querySelectorAll('input[name="episode_path[]"]');
                const pathNames = document.querySelectorAll('input[name="path_name[]"]');
                const urls = document.querySelectorAll('input[name="path_url[]"]');
                const videoFormats = document.querySelectorAll('select[name="video_format[]"]');

                for (let i = 0; i < episodes.length; i++) {
                    if (episodes[i].value && (!pathNames[i].value.trim() || !urls[i].value.trim())) {
                        errorMessage = 'Pastikan semua data jalur download (Episode, Path Name, dan URL) telah diisi';
                        isValid = false;
                        break;
                    }

                    if (pathNames[i].value.trim() && (!episodes[i].value || !urls[i].value.trim())) {
                        errorMessage = 'Pastikan semua data jalur download (Episode, Path Name, dan URL) telah diisi';
                        isValid = false;
                        break;
                    }

                    if (urls[i].value.trim() && (!episodes[i].value || !pathNames[i].value.trim())) {
                        errorMessage = 'Pastikan semua data jalur download (Episode, Path Name, dan URL) telah diisi';
                        isValid = false;
                        break;
                    }

                    if (episodes[i].value && pathNames[i].value.trim() && urls[i].value.trim() && !videoFormats[i].value) {
                        errorMessage = 'Harap pilih format video untuk setiap jalur download';
                        isValid = false;
                        break;
                    }
                }
            }

            // Validasi kategori
            if (isValid) {
                const checkedCategories = document.querySelectorAll('input[name="categories[]"]:checked');
                if (checkedCategories.length === 0) {
                    errorMessage = 'Pilih minimal satu kategori';
                    isValid = false;
                }
            }

            if (isValid) {
                // Jika semua validasi lulus, submit form
                this.submit();
            } else {
                // Tampilkan pesan error menggunakan SweetAlert2
                Swal.fire({
                    title: 'Error Validasi',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonColor: '#4f46e5'
                });
            }
        });
    }

    // Menampilkan error atau success message jika ada
    if (document.querySelector('.alert')) {
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.classList.add('fade-out');
                setTimeout(() => {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    }
});
