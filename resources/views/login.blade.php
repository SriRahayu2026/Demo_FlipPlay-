<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FlipPlay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #111;
            color: white;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #1c1c1c;
            border-radius: 12px;
        }

        .logo {
            color: #e50914;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #444;
            border-radius: 6px;
            background: #292929;
            color: white;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #e50914;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .message {
            margin-bottom: 15px;
            font-size: 14px;
            color: #ff7777;
            line-height: 1.5;
        }

        .success-message {
            color: #6bd68a;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
        }

        .register-link a {
            color: #e50914;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="logo">FLIPPLAY</div>

    <h2>Login Akun</h2>

    <div id="message" class="message" role="alert"></div>

    <form id="loginForm">

        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            placeholder="Masukkan email"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >

        <button type="submit" id="loginButton">
            Login
        </button>

    </form>

    <div class="register-link">
        Belum punya akun?
        <a href="/register">Daftar di sini</a>
    </div>

</div>

<script>
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const message = document.getElementById('message');

    // Menampilkan pesan jika sesi login berakhir
const params = new URLSearchParams(window.location.search);

if (params.get('session') === 'expired') {

    message.textContent =
        'Sesi login telah berakhir. Silakan login kembali.';

    message.className = 'message';

}

    // JIKA SUDAH LOGIN, LANGSUNG KE HOMEPAGE
    if (
        localStorage.getItem('flipplay_token') &&
        localStorage.getItem('flipplay_user')
    ) {
        window.location.replace('/');
    }

    // PROSES LOGIN
    loginForm.addEventListener('submit', async function(event) {

        event.preventDefault();

        message.textContent = '';
        message.className = 'message';

        loginButton.disabled = true;
        loginButton.textContent = 'Memproses...';

        try {
            const response = await window.apiFetch('/auth/login', {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value
                }),

                authRedirect: false
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    const errors = data.errors || {};

                    throw new Error(
                        Object.values(errors).flat().join(', ') ||
                        data.message ||
                        'Periksa kembali data login.'
                    );
                }

                throw new Error(
                    data.message || 'Email atau password salah.'
                );
            }

            if (!data.token || !data.user) {
                throw new Error(
                    'Respons login dari server tidak lengkap.'
                );
            }

            // SIMPAN TOKEN DAN DATA PENGGUNA
            localStorage.setItem('flipplay_token', data.token);

            localStorage.setItem(
                'flipplay_user',
                JSON.stringify(data.user)
            );

            localStorage.setItem(
                'flipplay_role',
                data.user.role || 'user'
            );

            message.textContent =
                'Login berhasil. Mengalihkan ke Homepage...';

            message.className = 'message success-message';

            window.location.replace('/');

        } catch (error) {
            console.error('Login gagal:', error);

            message.textContent =
                error.message || 'Terjadi kesalahan. Silakan coba lagi.';

            message.className = 'message';

        } finally {
            loginButton.disabled = false;
            loginButton.textContent = 'Login';
        }
    });
</script>

</body>
</html>
