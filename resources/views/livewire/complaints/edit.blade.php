<div class="max-w-2xl space-y-6">
    <div class="flex items-center gap-4">
        <flux:button icon="arrow-left" href="{{ route('complaints.index') }}" wire:navigate variant="ghost" />
        <flux:heading size="xl">{{ __('Edit Complaint') }}</flux:heading>
    </div>

    <flux:text class="text-zinc-500">
        {{ __('Reference:') }} <span class="font-medium">{{ $complaint->reference_no }}</span>
    </flux:text>

    <form wire:submit="save" class="space-y-6">
        <flux:field>
            <flux:label>{{ __('Title') }}</flux:label>
            <flux:input wire:model="title" type="text" required />
            <flux:error name="title" />
        </flux:field>

        <flux:field>
            <flux:label>{{ __('Description') }}</flux:label>
            <flux:textarea wire:model="description" rows="4" required />
            <flux:error name="description" />
        </flux:field>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:field>
                <flux:label>{{ __('Category') }}</flux:label>
                <flux:select wire:model="categoryId" required>
                    <flux:select.option value="">{{ __('Select category...') }}</flux:select.option>
                    @foreach ($categories as $category)
                        <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="categoryId" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Assign To Officer') }}</flux:label>
                <flux:select wire:model="assignedTo">
                    <flux:select.option value="">{{ __('Unassigned') }}</flux:select.option>
                    @foreach ($officers as $officer)
                        <flux:select.option :value="$officer->id">
                            {{ $officer->user->name ?? "Officer #{$officer->id}" }}
                            @if ($officer->badge_number)
                                ({{ $officer->badge_number }})
                            @endif
                        </flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="assignedTo" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Status') }}</flux:label>
                <flux:select wire:model="status" required>
                    <flux:select.option value="pending">{{ __('Pending') }}</flux:select.option>
                    <flux:select.option value="in_progress">{{ __('In Progress') }}</flux:select.option>
                    <flux:select.option value="resolved">{{ __('Resolved') }}</flux:select.option>
                    <flux:select.option value="rejected">{{ __('Rejected') }}</flux:select.option>
                </flux:select>
                <flux:error name="status" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Priority') }}</flux:label>
                <flux:select wire:model="priority" required>
                    <flux:select.option value="low">{{ __('Low') }}</flux:select.option>
                    <flux:select.option value="medium">{{ __('Medium') }}</flux:select.option>
                    <flux:select.option value="high">{{ __('High') }}</flux:select.option>
                    <flux:select.option value="urgent">{{ __('Urgent') }}</flux:select.option>
                </flux:select>
                <flux:error name="priority" />
            </flux:field>
        </div>

        <flux:field>
            <flux:label>{{ __('Location') }}</flux:label>
            <flux:input wire:model="location" type="text" />
            <flux:error name="location" />
        </flux:field>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:field>
                <flux:label>{{ __('Latitude') }}</flux:label>
                <flux:input wire:model="latitude" type="number" step="0.00000001" placeholder="-90 to 90" />
                <flux:error name="latitude" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Longitude') }}</flux:label>
                <flux:input wire:model="longitude" type="number" step="0.00000001" placeholder="-180 to 180" />
                <flux:error name="longitude" />
            </flux:field>
        </div>

        <div class="flex items-center gap-3">
            <flux:button type="submit" variant="primary">{{ __('Save Changes') }}</flux:button>
            <flux:button href="{{ route('complaints.index') }}" wire:navigate>{{ __('Cancel') }}</flux:button>
        </div>
    </form>
</div>
