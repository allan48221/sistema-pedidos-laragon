import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Algumas páginas públicas do sistema não precisam de Reverb.
// Nelas, não existe APP_CONFIG e o Echo não deve ser inicializado.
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