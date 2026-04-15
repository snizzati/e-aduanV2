<?php

namespace App\Livewire\Complaints;

use App\Models\Complaint;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Complaints')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'search')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $filterStatus = '';

    #[Url(as: 'priority')]
    public string $filterPriority = '';

    public ?int $deletingId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedFilterPriority(): void
    {
        $this->resetPage();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        Flux::modal('delete-confirm')->show();
    }

    public function delete(): void
    {
        $complaint = Complaint::findOrFail($this->deletingId);
        $complaint->delete();

        $this->deletingId = null;
        Flux::modal('delete-confirm')->close();
        Flux::toast(variant: 'success', text: __('Complaint deleted.'));
    }

    public function render()
    {
        $complaints = Complaint::query()
            ->with(['user', 'category', 'officer'])
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                    ->orWhere('reference_no', 'like', "%{$this->search}%");
            }))
            ->when($this->filterStatus, fn ($query) => $query->where('status', $this->filterStatus))
            ->when($this->filterPriority, fn ($query) => $query->where('priority', $this->filterPriority))
            ->latest()
            ->paginate(10);

        return view('livewire.complaints.index', ['complaints' => $complaints]);
    }
}
