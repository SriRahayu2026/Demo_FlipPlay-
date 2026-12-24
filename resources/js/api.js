const API_BASE_URL = '/api';

// Mengambil token JWT
function getToken() {
    return localStorage.getItem('flipplay_token');
}

// Fungsi utama untuk mengirim request API
async function apiFetch(endpoint, options = {}) {

    const {
        authRedirect = true,
        headers: customHeaders = {},
        ...fetchOptions
    } = options;

    const token = getToken();

    const headers = {
        'Accept': 'application/json',
        ...customHeaders
    };

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...fetchOptions,
        headers
    });

    // Menangani sesi login yang berakhir
    if (response.status === 401 && authRedirect) {

        localStorage.removeItem('flipplay_token');
        localStorage.removeItem('flipplay_user');
        localStorage.removeItem('flipplay_role');

        window.location.replace('/login?session=expired');

        throw new Error('Sesi login berakhir. Silakan login kembali.');
    }

    return response;
}

// Supaya dapat digunakan dari halaman lain
window.apiFetch = apiFetch;
window.getApiToken = getToken;
