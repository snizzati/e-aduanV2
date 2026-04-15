<?php

namespace App\Livewire\Complaints;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Officer;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Complaint')]
class Edit extends Component
{
    public Complaint $complaint;

    public string $title = '';
    public string $description = '';
    public int $categoryId = 0;
    public ?int $assignedTo = null;
    public string $location = '';
    public ?string $latitude = null;
    public ?string $longitude = null;
    public string $status = 'pending';
    public string $priority = 'medium';

    public function mount(Complaint $complaint): void
    {
        $this->complaint = $complaint;
        $this->title = $complaint->title;
        $this->description = $complaint->description;
        $this->categoryId = $complaint->category_id;
        $this->assignedTo = $complaint->assigned_to;
        $this->location = $complaint->location ?? '';
        $this->latitude = $complaint->latitude;
        $this->longitude = $complaint->longitude;
        $this->status = $complaint->status;
        $this->priority = $complaint->priority;
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'categoryId' => ['required', 'integer', 'exists:categories,id'],
            'assignedTo' => ['nullable', 'integer', 'exists:officers,id'],
            'location' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:pending,in_progress,resolved,rejected'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        $resolvedAt = $this->complaint->resolved_at;
        if ($validated['status'] === 'resolved' && $this->complaint->status !== 'resolved') {
            $resolvedAt = now();
        } elseif ($validated['status'] !== 'resolved') {
            $resolvedAt = null;
        }

        $this->complaint->update([
            'category_id' => $validated['categoryId'],
            'assigned_to' => $validated['assignedTo'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?: null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'resolved_at' => $resolvedAt,
        ]);

        Flux::toast(variant: 'success', text: __('Complaint updated.'));
        $this->redirect(route('complaints.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.complaints.edit', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'officers' => Officer::with('user')->orderBy('id')->get(),
        ]);
    }
}
