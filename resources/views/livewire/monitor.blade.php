<div class="monitor-screen">
    <header class="monitor-header">
        <div>
            <h1>City Hospital</h1>
            <p>Live Patient Queue Monitor</p>
        </div>
        <div class="clock-box">
            <strong id="tvClock">--:--:--</strong>
            <span id="tvDate">---</span>
        </div>
    </header>

    <section class="calling-card" id="callingCard" wire:key="monitor-{{ $token }}-{{ $time }}">
        <span class="eyebrow">Currently Calling</span>
        <h2 id="tvToken">{{ $token }}</h2>
        <h3 id="tvName">{{ $name }}</h3>

        <div class="meta-grid">
            <div>
                <span>Status</span>
                <strong id="tvStatus">{{ $status }}</strong>
            </div>
            <div>
                <span>Room</span>
                <strong id="tvRoom">{{ $room }}</strong>
            </div>
            <div>
                <span>Doctor</span>
                <strong id="tvDoctor">{{ $doctor }}</strong>
            </div>
            <div>
                <span>Updated</span>
                <strong id="tvTime">{{ $time }}</strong>
            </div>
        </div>
    </section>

    <div class="connection-pill" id="connectionStatus">Connecting Reverb...</div>
</div>
