<div class="doctor-panel">
    <div class="card">
        <h1>Doctor / Reception Control</h1>
        <p>Update patient information and send it instantly to the TV monitor through Laravel Reverb.</p>

        @if ($message)
            <div class="success">{{ $message }}</div>
        @endif

        <div class="grid-form">
            <label>
                Patient Name
                <input type="text" wire:model="name">
            </label>

            <label>
                Queue / Token
                <input type="text" wire:model="token">
            </label>

            <label>
                Status
                <select wire:model="status">
                    <option>Called</option>
                    <option>Serving</option>
                    <option>Completed</option>
                    <option>Skipped</option>
                </select>
            </label>

            <label>
                Room
                <input type="text" wire:model="room">
            </label>

            <label>
                Doctor
                <input type="text" wire:model="doctor">
            </label>
        </div>

        <button class="primary-btn" wire:click="callPatient" wire:loading.attr="disabled">
            <span wire:loading.remove>Call / Update Patient</span>
            <span wire:loading>Sending...</span>
        </button>
    </div>
</div>
