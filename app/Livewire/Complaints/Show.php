<?php

namespace App\Livewire\Complaints;

use App\Models\Complaint;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Complaint Details')]
class Show extends Component
{
    public Complaint $complaint;

    public function mount(Complaint $complaint): void
    {
        $this->complaint = $complaint->load(['user', 'category', 'officer.user']);
    }

    public function render()
    {
        return view('livewire.complaints.show');
    }
}
