
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Movie Streaming</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #101010;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .navbar {
            min-height: 72px;
            padding: 12px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #151515;
            border-bottom: 1px solid #292929;
            gap: 20px;
        }

        .logo {
            color: #e50914;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #e50914;
        }

        .btn-creator {
            background: #333;
            color: white !important;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .btn-logout {
            background: #333;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-logout:hover,
        .btn-creator:hover {
            background: #e50914;
        }

        .user-info {
            color: #ddd;
            font-size: 13px;
        }

        .hero {
            min-height: 420px;
            padding: 80px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, #101010 10%, rgba(16,16,16,.85) 55%, rgba(16,16,16,.25)),
                linear-gradient(135deg, #431515, #171717 70%);
        }

        .hero-content {
            max-width: 580px;
        }

        .hero-label {
            color: #e50914;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .hero h1 {
            font-size: 48px;
            margin: 15px 0;
        }

        .hero p {
            color: #c4c4c4;
            line-height: 1.7;
            font-size: 15px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 20px;
            padding: 13px 24px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .content {
            padding: 45px 7%;
        }

        .section-title {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .section-description {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 22px;
        }

        .movie-card {
            background: #1b1b1b;
            border-radius: 7px;
            overflow: hidden;
            transition: transform .2s;
        }

        .movie-card:hover {
            transform: translateY(-5px);
        }

        .movie-poster {
            width: 100%;
            height: 245px;
            object-fit: cover;
            background: #292929;
        }

        .movie-info {
            padding: 13px;
        }

        .movie-info h3 {
            margin: 0 0 8px;
            font-size: 15px;
        }

        .movie-meta {
            color: #999;
            font-size: 12px;
        }

        .status-message {
            color: #aaa;
            padding: 25px 0;
        }

        .footer {
            padding: 25px;
            text-align: center;
            color: #777;
            background: #151515;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 5%;
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .hero {
                padding: 65px 7%;
            }

            .hero h1 {
                font-size: 35px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">FLIPPLAY</div>

        <nav class="nav-links">
            <a href="/">Home</a>
            <a href="#movies">Movies</a>
            <a href="#movies">Series</a>

            <span id="user-info" class="user-info"></span>

            <a href="/creator" class="btn-creator"
               id="creator-link" style="display:none;">
                Creator Studio
            </a>

            <button
                type="button"
                id="logout-button"
                class="btn-logout"
                onclick="logout()">
                Logout
            </button>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <span class="hero-label">WELCOME TO FLIPPLAY</span>

            <h1>Temukan Film Favoritmu</h1>

            <p>
                Nikmati berbagai pilihan film dan series dalam satu tempat.
                Temukan cerita menarik dan pilih tontonan favoritmu
                bersama FlipPlay.
            </p>

            <a href="#movies" class="hero-button">
                Jelajahi Film
            </a>
        </div>
    </section>

    <!-- MOVIE LIST -->
    <main class="content" id="movies">
        <h2 class="section-title">Koleksi Film</h2>

        <p class="section-description">
            Temukan berbagai film dan series pilihan.
        </p>

        <div id="movie-list" class="movie-grid">
            <p class="status-message">Memuat koleksi film...</p>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; 2026 FlipPlay. All rights reserved.
    </footer>

    <!-- JAVASCRIPT -->
    <script>
        // PERIKSA LOGIN SEBELUM HOMEPAGE DITAMPILKAN
        document.addEventListener('DOMContentLoaded', function () {
            const token = localStorage.getItem('flipplay_token');
            const userData = localStorage.getItem('flipplay_user');

            if (!token || !userData) {
                window.location.replace('/login');
                return;
            }

            checkLoginStatus();
            loadMedia();
        });

        // CEK STATUS LOGIN
        function checkLoginStatus() {
            const token = localStorage.getItem('flipplay_token');
            const userData = localStorage.getItem('flipplay_user');
            const role = localStorage.getItem('flipplay_role');

            if (!token || !userData) {
                window.location.replace('/login');
                return;
            }

            try {
                const user = JSON.parse(userData);

                if (!user || !user.name) {
                    throw new Error('Data pengguna tidak valid');
                }

                document.getElementById('user-info').textContent =
                    'Halo, ' + user.name;

                if (role === 'creator') {
                    document.getElementById('creator-link').style.display =
                        'inline-block';
                }

            } catch (error) {
                console.error('Data pengguna tidak valid:', error);

                localStorage.removeItem('flipplay_token');
                localStorage.removeItem('flipplay_user');
                localStorage.removeItem('flipplay_role');

                window.location.replace('/login');
            }
        }

        // LOGOUT MENGGUNAKAN API FETCH TERPUSAT
        async function logout() {
            const button = document.getElementById('logout-button');

            button.disabled = true;
            button.textContent = 'Keluar...';

            try {
                await window.apiFetch('/auth/logout', {
                    method: 'POST'
                });

            } catch (error) {
                console.error('Logout API:', error);

            } finally {
                localStorage.removeItem('flipplay_token');
                localStorage.removeItem('flipplay_user');
                localStorage.removeItem('flipplay_role');

                window.location.replace('/login');
            }
        }

        // MENAMPILKAN DATA MEDIA DARI API
        async function loadMedia() {
            const container = document.getElementById('movie-list');

            try {
                const response = await window.apiFetch('/media');

                if (!response.ok) {
                    throw new Error('Gagal mengambil data media.');
                }

                const result = await response.json();
                const mediaList = result.data ?? [];

                if (mediaList.length === 0) {
                    container.innerHTML =
                        '<p class="status-message">Belum ada film yang tersedia.</p>';
                    return;
                }

                container.innerHTML = mediaList.map(media => {
                    const poster = media.poster_url ||
                        'https://placehold.co/300x450/292929/ffffff?text=No+Poster';

                    return `
                        <article class="movie-card">
                            <img
                                src="${escapeHTML(poster)}"
                                alt="${escapeHTML(media.title)}"
                                class="movie-poster"
                                onerror="this.onerror=null;this.src='https://placehold.co/300x450/292929/ffffff?text=No+Poster'"
                            >

                            <div class="movie-info">
                                <h3>${escapeHTML(media.title)}</h3>

                                <div class="movie-meta">
                                    ${escapeHTML(media.type)}
                                    &bull;
                                    ${escapeHTML(String(media.year))}
                                </div>

                                <div class="movie-meta" style="margin-top:6px">
                                    ${escapeHTML(media.genre)}
                                </div>
                            </div>
                        </article>
                    `;
                }).join('');

            } catch (error) {
                console.error('Gagal mengambil media:', error);

                container.innerHTML =
                    '<p class="status-message">Gagal memuat koleksi film. Silakan periksa koneksi server.</p>';
            }
        }

        // MENCEGAH HTML INJECTION PADA DATA API
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }
    </script>

</body>
</html>
