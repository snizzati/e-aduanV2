<div class="space-y-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">{{ __('Complaints') }}</flux:heading>
        <flux:button variant="primary" icon="plus" href="{{ route('complaints.create') }}" wire:navigate>
            {{ __('New Complaint') }}
        </flux:button>
    </div>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <flux:input
            wire:model.live.debounce="search"
            placeholder="{{ __('Search by title or reference...') }}"
            icon="magnifying-glass"
            class="sm:max-w-xs"
            clearable
        />

        <flux:select wire:model.live="filterStatus" placeholder="{{ __('All Statuses') }}" class="sm:max-w-40">
            <flux:select.option value="">{{ __('All Statuses') }}</flux:select.option>
            <flux:select.option value="pending">{{ __('Pending') }}</flux:select.option>
            <flux:select.option value="in_progress">{{ __('In Progress') }}</flux:select.option>
            <flux:select.option value="resolved">{{ __('Resolved') }}</flux:select.option>
            <flux:select.option value="rejected">{{ __('Rejected') }}</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="filterPriority" placeholder="{{ __('All Priorities') }}" class="sm:max-w-40">
            <flux:select.option value="">{{ __('All Priorities') }}</flux:select.option>
            <flux:select.option value="low">{{ __('Low') }}</flux:select.option>
            <flux:select.option value="medium">{{ __('Medium') }}</flux:select.option>
            <flux:select.option value="high">{{ __('High') }}</flux:select.option>
            <flux:select.option value="urgent">{{ __('Urgent') }}</flux:select.option>
        </flux:select>
    </div>

    <flux:table :paginate="$complaints">
        <flux:table.columns>
            <flux:table.column>{{ __('Reference') }}</flux:table.column>
            <flux:table.column>{{ __('Title') }}</flux:table.column>
            <flux:table.column>{{ __('Category') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Priority') }}</flux:table.column>
            <flux:table.column>{{ __('Submitted By') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($complaints as $complaint)
                <flux:table.row :key="$complaint->id">
                    <flux:table.cell variant="strong">
                        {{ $complaint->reference_no }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <a href="{{ route('complaints.show', $complaint) }}" wire:navigate class="hover:underline">
                            {{ $complaint->title }}
                        </a>
                    </flux:table.cell>
                    <flux:table.cell>{{ $complaint->category->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        @php
                            $statusVariant = match ($complaint->status) {
                                'pending'     => 'warning',
                                'in_progress' => 'info',
                                'resolved'    => 'success',
                                'rejected'    => 'danger',
                            };
                        @endphp
                        <flux:badge :variant="$statusVariant" size="sm">
                            {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        @php
                            $priorityVariant = match ($complaint->priority) {
                                'low'    => 'default',
                                'medium' => 'info',
                                'high'   => 'warning',
                                'urgent' => 'danger',
                            };
                        @endphp
                        <flux:badge :variant="$priorityVariant" size="sm">
                            {{ ucfirst($complaint->priority) }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $complaint->user->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $complaint->created_at->format('d M Y') }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <flux:button
                                size="sm"
                                icon="pencil-square"
                                href="{{ route('complaints.edit', $complaint) }}"
                                wire:navigate
                                inset="top bottom"
                            />
                            <flux:button
                                size="sm"
                                icon="trash"
                                variant="danger"
                                wire:click="confirmDelete({{ $complaint->id }})"
                                inset="top bottom"
                            />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8" class="text-center text-zinc-500">
                        {{ __('No complaints found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="delete-confirm" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete Complaint') }}</flux:heading>
                <flux:text class="mt-2">
                    {{ __('Are you sure you want to delete this complaint? This action cannot be undone.') }}
                </flux:text>
            </div>
            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button>{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" wire:click="delete">{{ __('Delete') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
