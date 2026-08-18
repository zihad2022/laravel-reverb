<?php

namespace App\Livewire;

use App\Events\PatientCalled;
use Livewire\Component;

class Doctor extends Component
{
    public string $name = 'Abdur Rahman';
    public string $token = 'A-001';
    public string $status = 'Called';
    public string $room = 'Room 101';
    public string $doctor = 'Dr. Ahmed';

    public ?string $message = null;

    public function callPatient(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'token' => ['required', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:30'],
            'room' => ['required', 'string', 'max:50'],
            'doctor' => ['required', 'string', 'max:100'],
        ]);

        try {
            broadcast(new PatientCalled(
                name: $this->name,
                token: $this->token,
                status: $this->status,
                room: $this->room,
                doctor: $this->doctor,
            ));

            $this->message = 'Patient sent to TV monitor successfully.';
        } catch (\Throwable $e) {
            report($e);

            $this->message = 'Patient saved, but Reverb is not reachable. Start php artisan reverb:start.';
        }
    }

    public function render()
    {
        return view('livewire.doctor');
    }
}
