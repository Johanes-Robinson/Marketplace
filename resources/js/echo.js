import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const scheme = import.meta.env.VITE_REVERB_SCHEME || 'http';
const host = import.meta.env.VITE_REVERB_HOST || window.location.hostname;
const port = Number(import.meta.env.VITE_REVERB_PORT || 8080);
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
const reverbKey = import.meta.env.VITE_REVERB_APP_KEY;

// Reverb bersifat opsional. Tanpa konfigurasi WebSocket, chat tetap berjalan
// melalui polling yang tersedia di halaman chat dan diskusi.
if (reverbKey) {
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: reverbKey,
        wsHost: host,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
        disableStats: true,
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
        },
    });
}
