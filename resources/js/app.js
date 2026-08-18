import './echo';

function setConnectionStatus(message, connected = false) {
    const status = document.getElementById('connectionStatus');

    if (!status) {
        return;
    }

    status.textContent = message;
    status.classList.toggle('connected', connected);
}

window.addEventListener('DOMContentLoaded', () => {
    if (!window.Echo) {
        setConnectionStatus('Echo not loaded');
        return;
    }

    const connection = window.Echo.connector?.pusher?.connection;

    if (connection) {
        connection.bind('connected', () => setConnectionStatus('Reverb connected', true));
        connection.bind('unavailable', () => setConnectionStatus('Reverb unavailable'));
        connection.bind('failed', () => setConnectionStatus('Reverb failed'));
        connection.bind('disconnected', () => setConnectionStatus('Reverb disconnected'));
        connection.bind('error', () => setConnectionStatus('Reverb connection error'));
    }

    window.Echo.channel('doctor-monitor')
        .listen('.patient.called', (event) => {
            console.log('Patient called event received:', event);
            updateTvMonitor(event);
        });
});

function updateTvMonitor(event) {
    const fields = {
        tvToken: event.token ?? '---',
        tvName: event.name ?? 'No patient called yet',
        tvStatus: event.status ?? 'Called',
        tvRoom: event.room ?? '---',
        tvDoctor: event.doctor ?? '---',
        tvTime: event.time ?? new Date().toLocaleTimeString(),
    };

    Object.entries(fields).forEach(([id, value]) => {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value;
        }
    });

    const card = document.getElementById('callingCard');

    if (card) {
        card.classList.remove('pulse');
        void card.offsetWidth;
        card.classList.add('pulse');
    }
}

function startTvClock() {
    const clock = document.getElementById('tvClock');
    const date = document.getElementById('tvDate');

    if (!clock || !date) {
        return;
    }

    const tick = () => {
        const now = new Date();
        clock.textContent = now.toLocaleTimeString();
        date.textContent = now.toDateString();
    };

    tick();
    setInterval(tick, 1000);
}

window.addEventListener('DOMContentLoaded', startTvClock);
