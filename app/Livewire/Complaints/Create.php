<?php

namespace App\Livewire\Complaints;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Officer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('New Complaint')]
class Create extends Component
{
    public string $title = '';
    public string $description = '';
    public int $categoryId = 0;
    public ?int $assignedTo = null;
    public string $location = '';
    public ?string $latitude = null;
    public ?string $longitude = null;
    public string $status = 'pending';
    public string $priority = 'medium';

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

        Complaint::create([
            'reference_no' => 'REF-' . strtoupper(Str::random(8)),
            'user_id' => Auth::id(),
            'category_id' => $validated['categoryId'],
            'assigned_to' => $validated['assignedTo'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?: null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
        ]);

        $this->redirect(route('complaints.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.complaints.create', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'officers' => Officer::with('user')->orderBy('id')->get(),
        ]);
    }
}
