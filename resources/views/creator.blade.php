
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Creator Studio - FlipPlay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #111;
            color: white;
            font-family: Arial, sans-serif;
        }

        .form-input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #444;
            border-radius: 6px;
            background: #222;
            color: white;
        }

        .form-input:focus {
            outline: 1px solid #e50914;
        }

        .btn-red {
            background: #e50914;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn-red:hover {
            background: #b20710;
        }

        .btn-red:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-gray {
            background: #444;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn-gray:hover {
            background: #555;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
            padding: 9px 14px;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn-delete {
            background: #991b1b;
            color: white;
            padding: 9px 14px;
            border-radius: 5px;
            font-size: 14px;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="flex justify-between items-center px-8 py-5 border-b border-gray-800">
        <a href="/" class="text-2xl font-bold text-red-600">FLIPPLAY</a>

        <div class="flex items-center gap-5">
            <a href="/" class="text-gray-300 hover:text-white">Homepage</a>
            <span class="font-semibold">Creator Studio</span>
            <span id="creatorName" class="text-gray-400"></span>
            <button id="logoutBtn" class="btn-red">Logout</button>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-2">Creator Studio</h1>

        <p class="text-gray-400 mb-8">
            Kelola konten film dan series di platform FlipPlay.
        </p>

        <!-- FORM TAMBAH DAN EDIT KONTEN -->
        <section class="bg-[#1c1c1c] p-6 rounded-xl border border-gray-800">

            <h2 id="formTitle" class="text-xl font-bold mb-6">
                Tambah Konten Baru
            </h2>

            <form id="mediaForm" enctype="multipart/form-data">

                <div class="mb-4">
                    <label for="title">Judul Konten</label>
                    <input class="form-input" type="text" id="title" name="title"
                        placeholder="Masukkan judul film atau series">
                    <p class="text-red-500 text-sm mt-1" data-error="title"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">

                    <div>
                        <label for="type">Tipe Konten</label>
                        <select class="form-input" id="type" name="type">
                            <option value="">Pilih tipe</option>
                            <option value="Movie">Movie</option>
                            <option value="Series">Series</option>
                        </select>
                        <p class="text-red-500 text-sm mt-1" data-error="type"></p>
                    </div>

                    <div>
                        <label for="genre">Genre</label>
                        <input class="form-input" type="text" id="genre" name="genre"
                            placeholder="Contoh: Action, Drama">
                        <p class="text-red-500 text-sm mt-1" data-error="genre"></p>
                    </div>

                    <div>
                        <label for="year">Tahun Rilis</label>
                        <input class="form-input" type="number" id="year" name="year"
                            placeholder="Contoh: 2026">
                        <p class="text-red-500 text-sm mt-1" data-error="year"></p>
                    </div>

                    <div>
                        <label for="duration">Durasi (menit)</label>
                        <input class="form-input" type="number" id="duration" name="duration"
                            placeholder="Untuk Movie">
                        <p class="text-red-500 text-sm mt-1" data-error="duration"></p>
                    </div>

                    <div>
                        <label for="episodes">Jumlah Episode</label>
                        <input class="form-input" type="number" id="episodes" name="episodes"
                            placeholder="Untuk Series">
                        <p class="text-red-500 text-sm mt-1" data-error="episodes"></p>
                    </div>

                    <div>
                        <label for="poster">Poster Konten</label>
                        <input class="form-input" type="file" id="poster" name="poster"
                            accept=".jpg,.jpeg,.png,.webp">
                        <p class="text-red-500 text-sm mt-1" data-error="poster"></p>
                        <p class="text-gray-500 text-xs mt-1">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 300 KB.
                        </p>
                        <p id="posterInfo" class="text-gray-400 text-xs mt-2"></p>
                    </div>

                </div>

                <div class="mb-6">
                    <label for="description">Deskripsi</label>
                    <textarea class="form-input" id="description" name="description"
                        rows="4" placeholder="Tuliskan deskripsi konten"></textarea>
                    <p class="text-red-500 text-sm mt-1" data-error="description"></p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" id="submitBtn" class="btn-red">
                        Tambahkan Konten
                    </button>

                    <button type="button" id="cancelEditBtn"
                        class="btn-gray hidden">
                        Batal Edit
                    </button>
                </div>

                <p id="formMessage" class="mt-4 text-sm"></p>

            </form>
        </section>

        <!-- DAFTAR KONTEN -->
        <section class="mt-10">

            <h2 class="text-xl font-bold mb-5">Daftar Konten</h2>

            <div id="mediaList" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <p class="text-gray-400">Memuat konten...</p>
            </div>

        </section>

    </main>
<script>
    // =====================================
    // 1. PEMERIKSAAN LOGIN DAN ROLE
    // =====================================

    const token = localStorage.getItem('flipplay_token');
    const userData = localStorage.getItem('flipplay_user');
    const role = localStorage.getItem('flipplay_role');

    let currentUser = null;
    let authorized = false;
    let editingMediaId = null;

    function clearSession() {
        localStorage.removeItem('flipplay_token');
        localStorage.removeItem('flipplay_user');
        localStorage.removeItem('flipplay_role');

        window.location.replace('/login');
    }

    if (!token || !userData) {
        window.location.replace('/login');
    } else {
        try {
            currentUser = JSON.parse(userData);

            if (role !== 'creator') {
                alert('Akses ditolak! Halaman ini hanya untuk Creator.');
                window.location.replace('/');
            } else {
                authorized = true;

                document.getElementById('creatorName').textContent =
                    currentUser.name || 'Creator';
            }
        } catch (error) {
            console.error('Session error:', error);
            clearSession();
        }
    }

    // =====================================
    // 2. FUNGSI ESCAPE HTML
    // =====================================

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // =====================================
    // 3. FUNGSI MEMUAT DAFTAR KONTEN
    // =====================================

    async function loadMedia() {
        const mediaList = document.getElementById('mediaList');

        mediaList.innerHTML = `
            <p class="text-gray-400">Memuat konten...</p>
        `;

        try {
            if (typeof window.apiFetch !== 'function') {
                throw new Error('API belum tersedia. Periksa app.js dan hasil build Vite.');
            }

            const response = await window.apiFetch('/media');

            if (!response.ok) {
                throw new Error(
                    `Gagal mengambil data konten. HTTP ${response.status}`
                );
            }

            const result = await response.json();

            console.log('Response API Media:', result);

            const media = Array.isArray(result)
                ? result
                : result.data;

            if (!Array.isArray(media)) {
                throw new Error('Format data media dari API tidak sesuai.');
            }

            mediaList.innerHTML = '';

            if (media.length === 0) {
                mediaList.innerHTML = `
                    <p class="text-gray-400">Belum ada konten.</p>
                `;
                return;
            }

            media.forEach(item => {
                const card = document.createElement('div');

                card.className =
                    'bg-[#1c1c1c] border border-gray-800 rounded-xl overflow-hidden';

                let poster;

                if (item.poster_url) {
                    poster = `
                        <img
                            src="${escapeHTML(item.poster_url)}"
                            alt="Poster ${escapeHTML(item.title)}"
                            class="w-full h-64 object-cover"
                        >
                    `;
                } else {
                    poster = `
                        <div class="w-full h-64 bg-gray-800 flex items-center justify-center text-gray-400">
                            No Poster
                        </div>
                    `;
                }

                card.innerHTML = `
                    ${poster}

                    <div class="p-4">
                        <h3 class="font-bold text-lg">
                            ${escapeHTML(item.title)}
                        </h3>

                        <p class="text-gray-400 text-sm mt-1">
                            ${escapeHTML(item.type)}
                            &bull;
                            ${escapeHTML(item.genre)}
                        </p>

                        <p class="text-gray-400 text-sm mt-1">
                            Tahun: ${escapeHTML(item.year)}
                        </p>

                        <div class="flex gap-2 mt-4">
                            <button
                                type="button"
                                class="btn-edit"
                                data-action="edit"
                                data-id="${Number(item.id)}"
                            >
                                Edit
                            </button>

                            <button
                                type="button"
                                class="btn-delete"
                                data-action="delete"
                                data-id="${Number(item.id)}"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                `;

                mediaList.appendChild(card);
            });

        } catch (error) {
            console.error('Load media error:', error);

            mediaList.innerHTML = `
                <p class="text-red-500">
                    Gagal memuat daftar konten.
                </p>
            `;
        }
    }

    // =====================================
    // 4. VALIDASI FORM
    // =====================================

    function clearErrors() {
        document.querySelectorAll('[data-error]').forEach(element => {
            element.textContent = '';
        });

        document.getElementById('formMessage').textContent = '';
    }

    function showValidationErrors(errors) {
        Object.keys(errors).forEach(field => {
            const errorElement = document.querySelector(
                `[data-error="${field}"]`
            );

            if (errorElement) {
                errorElement.textContent = errors[field][0];
            }
        });
    }

    // =====================================
    // 5. RESET FORM TAMBAH KONTEN
    // =====================================

    function resetFormMode() {
        editingMediaId = null;

        document.getElementById('mediaForm').reset();

        document.getElementById('formTitle').textContent =
            'Tambah Konten Baru';

        document.getElementById('submitBtn').textContent =
            'Tambahkan Konten';

        document.getElementById('cancelEditBtn').classList.add('hidden');

        document.getElementById('posterInfo').textContent = '';

        clearErrors();
    }

    // =====================================
    // 6. FUNGSI EDIT KONTEN
    // =====================================

    async function editMedia(id) {
        if (!authorized) return;

        clearErrors();

        try {
            const response = await window.apiFetch(`/media/${id}`);
            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Gagal mengambil detail konten.'
                );
            }

            const item = result.data || result;

            editingMediaId = item.id;

            document.getElementById('title').value = item.title || '';
            document.getElementById('type').value = item.type || '';
            document.getElementById('genre').value = item.genre || '';
            document.getElementById('year').value = item.year || '';
            document.getElementById('duration').value = item.duration ?? '';
            document.getElementById('episodes').value = item.episodes ?? '';
            document.getElementById('description').value = item.description || '';

            document.getElementById('poster').value = '';

            document.getElementById('posterInfo').textContent =
                item.poster_url
                    ? 'Poster saat ini tersedia. Pilih file baru jika ingin menggantinya.'
                    : 'Konten ini belum memiliki poster.';

            document.getElementById('formTitle').textContent =
                'Edit Konten';

            document.getElementById('submitBtn').textContent =
                'Simpan Perubahan';

            document.getElementById('cancelEditBtn').classList.remove('hidden');

            document.getElementById('formMessage').textContent =
                'Mode edit aktif. Silakan ubah data konten.';

            document.getElementById('formMessage').className =
                'mt-4 text-sm text-blue-400';

            document.getElementById('mediaForm').scrollIntoView({
                behavior: 'smooth'
            });

        } catch (error) {
            console.error('Edit media error:', error);

            document.getElementById('formMessage').textContent =
                error.message;

            document.getElementById('formMessage').className =
                'mt-4 text-sm text-red-500';
        }
    }

    // =====================================
    // 7. FUNGSI HAPUS KONTEN
    // =====================================

    async function deleteMedia(id, button) {
        if (!authorized) return;

        const confirmation = confirm(
            'Apakah kamu yakin ingin menghapus konten ini?'
        );

        if (!confirmation) return;

        button.disabled = true;
        button.textContent = 'Menghapus...';

        try {
            const response = await window.apiFetch(`/media/${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();

            if (response.status === 403) {
                alert('Akses ditolak. Hanya Creator yang dapat menghapus konten.');
                return;
            }

            if (!response.ok) {
                throw new Error(
                    result.message || 'Gagal menghapus konten.'
                );
            }

            alert(result.message || 'Konten berhasil dihapus.');

            if (editingMediaId == id) {
                resetFormMode();
            }

            await loadMedia();

        } catch (error) {
            console.error('Delete media error:', error);

            alert(
                error.message || 'Terjadi kesalahan saat menghapus konten.'
            );

        } finally {
            button.disabled = false;
            button.textContent = 'Hapus';
        }
    }

    // =====================================
    // 8. EVENT TOMBOL EDIT DAN HAPUS
    // =====================================

    document.getElementById('mediaList').addEventListener('click', function(event) {
        const button = event.target.closest('button[data-action]');

        if (!button) return;

        const id = Number(button.dataset.id);

        if (!Number.isInteger(id) || id <= 0) return;

        if (button.dataset.action === 'edit') {
            editMedia(id);
        }

        if (button.dataset.action === 'delete') {
            deleteMedia(id, button);
        }
    });

    // =====================================
    // 9. TAMBAH DAN UPDATE KONTEN
    // =====================================

    document.getElementById('mediaForm').addEventListener('submit', async function(event) {
        event.preventDefault();

        if (!authorized) return;

        clearErrors();

        const form = this;
        const submitBtn = document.getElementById('submitBtn');
        const formMessage = document.getElementById('formMessage');

        const formData = new FormData(form);
        const isEditing = editingMediaId !== null;

        let endpoint = '/media';

        if (isEditing) {
            endpoint = `/media/${editingMediaId}`;
            formData.append('_method', 'PUT');
        }

        submitBtn.disabled = true;
        submitBtn.textContent = isEditing
            ? 'Menyimpan Perubahan...'
            : 'Menyimpan...';

        formMessage.textContent = isEditing
            ? 'Sedang memperbarui konten...'
            : 'Sedang menyimpan konten...';

        formMessage.className = 'mt-4 text-sm text-gray-400';

        try {
            const response = await window.apiFetch(endpoint, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (response.status === 403) {
                formMessage.textContent =
                    'Akses ditolak. Hanya Creator yang dapat mengelola konten.';

                formMessage.className = 'mt-4 text-sm text-red-500';
                return;
            }

            if (response.status === 422) {
                if (result.errors) {
                    showValidationErrors(result.errors);
                }

                formMessage.textContent =
                    result.message || 'Periksa kembali data yang dimasukkan.';

                formMessage.className = 'mt-4 text-sm text-red-500';
                return;
            }

            if (!response.ok) {
                throw new Error(
                    result.message || 'Gagal menyimpan konten.'
                );
            }

            resetFormMode();

            await loadMedia();

            formMessage.textContent = isEditing
                ? 'Konten berhasil diperbarui!'
                : 'Konten berhasil ditambahkan!';

            formMessage.className = 'mt-4 text-sm text-green-500';

        } catch (error) {
            console.error('Simpan konten error:', error);

            formMessage.textContent =
                error.message || 'Terjadi kesalahan saat menyimpan konten.';

            formMessage.className = 'mt-4 text-sm text-red-500';

        } finally {
            submitBtn.disabled = false;

            submitBtn.textContent = editingMediaId !== null
                ? 'Simpan Perubahan'
                : 'Tambahkan Konten';
        }
    });

    // =====================================
    // 10. TOMBOL BATAL EDIT
    // =====================================

    document.getElementById('cancelEditBtn').addEventListener('click', function() {
        resetFormMode();
    });

    // =====================================
    // 11. LOGOUT
    // =====================================

    document.getElementById('logoutBtn').addEventListener('click', async function() {
        const button = this;

        button.disabled = true;
        button.textContent = 'Keluar...';

        try {
            await window.apiFetch('/auth/logout', {
                method: 'POST'
            });

        } catch (error) {
            console.error('Logout error:', error);

        } finally {
            clearSession();
        }
    });

    // =====================================
    // 12. MEMUAT KONTEN PERTAMA KALI
    // =====================================

    function initializeMedia() {
        if (authorized) {
            loadMedia();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeMedia);
    } else {
        initializeMedia();
    }
</script>

</body>
</html>
