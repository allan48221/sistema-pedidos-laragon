import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Algumas páginas públicas não possuem APP_CONFIG
// e não precisam do Reverb.
if (window.APP_CONFIG?.reverbKey) {
    window.Echo = new Echo({
        broadcaster: 'reverb',

        key: window.APP_CONFIG.reverbKey,

        wsHost: window.APP_CONFIG.reverbHost,
        wsPort: window.APP_CONFIG.reverbPort,
        wssPort: window.APP_CONFIG.reverbPort,

        forceTLS: window.APP_CONFIG.reverbScheme === 'https',

        enabledTransports: ['ws', 'wss'],
    });
}