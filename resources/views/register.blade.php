<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FlipPlay</title>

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

        .register-box {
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
            margin-bottom: 8px;
            border: 1px solid #444;
            border-radius: 6px;
            background: #292929;
            color: white;
        }

        .field {
            margin-bottom: 15px;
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

        .field-error {
            color: #ff7777;
            font-size: 13px;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
        }

        .login-link a {
            color: #e50914;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="register-box">

    <div class="logo">FLIPPLAY</div>

    <h2>Daftar Akun</h2>

    <div id="message" class="message"></div>

    <form id="registerForm">

        <div class="field">
            <label for="name">Nama</label>

            <input
                type="text"
                id="name"
                placeholder="Masukkan nama"
                autocomplete="name"
                required
            >

            <div id="error-name" class="field-error"></div>
        </div>

        <div class="field">
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                placeholder="Masukkan email"
                autocomplete="email"
                required
            >

            <div id="error-email" class="field-error"></div>
        </div>

        <div class="field">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <div id="error-password" class="field-error"></div>
        </div>

        <div class="field">
            <label for="password_confirmation">
                Konfirmasi Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
            >

            <div id="error-password_confirmation"
                 class="field-error"></div>
        </div>

        <button type="submit" id="registerButton">
            Daftar
        </button>

    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="/login">Login di sini</a>
    </div>

</div>

<script>
    const registerForm = document.getElementById('registerForm');
    const registerButton = document.getElementById('registerButton');
    const message = document.getElementById('message');

    // JIKA SUDAH LOGIN, LANGSUNG KE HOMEPAGE
    if (
        localStorage.getItem('flipplay_token') &&
        localStorage.getItem('flipplay_user')
    ) {
        window.location.replace('/');
    }

    // PROSES REGISTER
    registerForm.addEventListener('submit', async function(event) {

        event.preventDefault();

        message.textContent = '';
        message.className = 'message';

        // HAPUS PESAN VALIDASI SEBELUMNYA
        document.querySelectorAll('.field-error').forEach(function(el) {
            el.textContent = '';
        });

        registerButton.disabled = true;
        registerButton.textContent = 'Mendaftarkan...';

        try {

            const response = await window.apiFetch('/auth/register', {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value,
                    password_confirmation:
                        document.getElementById('password_confirmation').value
                }),

                authRedirect: false
            });

            const data = await response.json();

            // VALIDASI DARI LARAVEL
            if (response.status === 422) {

                const errors = data.errors || {};

                Object.keys(errors).forEach(function(field) {

                    const errorElement =
                        document.getElementById('error-' + field);

                    if (errorElement) {
                        errorElement.textContent = errors[field][0];
                    }

                });

                message.textContent =
                    'Periksa kembali data yang dimasukkan.';

                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.message || 'Registrasi gagal.'
                );
            }

            // REGISTER BERHASIL
            message.textContent =
                'Registrasi berhasil! Mengalihkan ke halaman login...';

            message.className = 'message success-message';

            registerForm.reset();

            window.location.replace('/login');

        } catch (error) {

            console.error('Register gagal:', error);

            message.textContent =
                error.message || 'Terjadi kesalahan. Silakan coba lagi.';

            message.className = 'message';

        } finally {

            registerButton.disabled = false;
            registerButton.textContent = 'Daftar';

        }

    });
</script>

</body>
</html>
