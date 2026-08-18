<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientCalled implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $name = 'Test Patient',
        public string $token = 'A-001',
        public string $status = 'Called',
        public string $room = 'Room 101',
        public string $doctor = 'Dr. Demo'
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('doctor-monitor')];
    }

    public function broadcastAs(): string
    {
        return 'patient.called';
    }

    public function broadcastWith(): array
    {
        return [
            'name' => $this->name,
            'token' => $this->token,
            'status' => $this->status,
            'room' => $this->room,
            'doctor' => $this->doctor,
            'time' => now()->format('h:i:s A'),
        ];
    }
}
