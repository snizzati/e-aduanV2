<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <flux:button icon="arrow-left" href="{{ route('complaints.index') }}" wire:navigate variant="ghost" />
            <flux:heading size="xl">{{ __('Complaint Details') }}</flux:heading>
        </div>
        <flux:button
            icon="pencil-square"
            href="{{ route('complaints.edit', $complaint) }}"
            wire:navigate
            variant="filled"
        >
            {{ __('Edit') }}
        </flux:button>
    </div>

    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 divide-y divide-zinc-200 dark:divide-zinc-700">
        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Reference') }}</flux:text>
            <div class="col-span-2">
                <flux:text class="font-mono">{{ $complaint->reference_no }}</flux:text>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Title') }}</flux:text>
            <div class="col-span-2">
                <flux:text>{{ $complaint->title }}</flux:text>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Description') }}</flux:text>
            <div class="col-span-2">
                <flux:text class="whitespace-pre-wrap">{{ $complaint->description }}</flux:text>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Status') }}</flux:text>
            <div class="col-span-2">
                @php
                    $statusVariant = match ($complaint->status) {
                        'pending'     => 'warning',
                        'in_progress' => 'info',
                        'resolved'    => 'success',
                        'rejected'    => 'danger',
                    };
                @endphp
                <flux:badge :variant="$statusVariant">
                    {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                </flux:badge>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Priority') }}</flux:text>
            <div class="col-span-2">
                @php
                    $priorityVariant = match ($complaint->priority) {
                        'low'    => 'default',
                        'medium' => 'info',
                        'high'   => 'warning',
                        'urgent' => 'danger',
                    };
                @endphp
                <flux:badge :variant="$priorityVariant">
                    {{ ucfirst($complaint->priority) }}
                </flux:badge>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Category') }}</flux:text>
            <div class="col-span-2">
                <flux:text>{{ $complaint->category->name ?? '—' }}</flux:text>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Submitted By') }}</flux:text>
            <div class="col-span-2">
                <flux:text>{{ $complaint->user->name ?? '—' }}</flux:text>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Assigned To') }}</flux:text>
            <div class="col-span-2">
                <flux:text>
                    {{ $complaint->officer?->user->name ?? '—' }}
                    @if ($complaint->officer?->badge_number)
                        ({{ $complaint->officer->badge_number }})
                    @endif
                </flux:text>
            </div>
        </div>

        @if ($complaint->location)
            <div class="grid grid-cols-3 gap-4 px-6 py-4">
                <flux:text class="font-medium text-zinc-500">{{ __('Location') }}</flux:text>
                <div class="col-span-2">
                    <flux:text>{{ $complaint->location }}</flux:text>
                    @if ($complaint->latitude && $complaint->longitude)
                        <flux:text class="text-zinc-500 text-sm mt-1">
                            {{ $complaint->latitude }}, {{ $complaint->longitude }}
                        </flux:text>
                    @endif
                </div>
            </div>
        @endif

        @if ($complaint->resolved_at)
            <div class="grid grid-cols-3 gap-4 px-6 py-4">
                <flux:text class="font-medium text-zinc-500">{{ __('Resolved At') }}</flux:text>
                <div class="col-span-2">
                    <flux:text>{{ $complaint->resolved_at->format('d M Y, H:i') }}</flux:text>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-3 gap-4 px-6 py-4">
            <flux:text class="font-medium text-zinc-500">{{ __('Submitted At') }}</flux:text>
            <div class="col-span-2">
                <flux:text>{{ $complaint->created_at->format('d M Y, H:i') }}</flux:text>
            </div>
        </div>
    </div>
</div>
