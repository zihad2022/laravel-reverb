<?php

namespace App\Livewire;

use Livewire\Component;

class Monitor extends Component
{
    public string $name = 'No patient called yet';
    public string $token = '---';
    public string $status = 'Waiting';
    public string $room = '---';
    public string $doctor = '---';
    public string $time = '---';

    protected $listeners = [
        'echo:doctor-monitor,.patient.called' => 'patientCalled',
    ];

    public function patientCalled(array $event): void
    {
        $this->name = $event['name'] ?? 'Unknown Patient';
        $this->token = $event['token'] ?? '---';
        $this->status = $event['status'] ?? 'Called';
        $this->room = $event['room'] ?? '---';
        $this->doctor = $event['doctor'] ?? '---';
        $this->time = $event['time'] ?? now()->format('h:i:s A');
    }

    public function render()
    {
        return view('livewire.monitor');
    }
}
