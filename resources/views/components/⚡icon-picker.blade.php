<?php

use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Modelable;

new class extends Component
{
    #[Modelable]
    public string $value = '';

    public string $label = 'Icon';
    public string $placeholder = 'Klik untuk memilih icon...';
    public string $search = '';

    #[Computed]
    public function availableIcons(): array
    {
        $fluxIconPath = base_path('vendor/livewire/flux/stubs/resources/views/flux/icon');
        $customIconPath = resource_path('views/flux/icon');

        $icons = collect();

        if (File::isDirectory($fluxIconPath)) {
            $icons = $icons->merge(
                collect(File::files($fluxIconPath))->map(fn ($file) => str_replace('.blade.php', '', $file->getFilename()))
            );
        }

        if (File::isDirectory($customIconPath)) {
            $icons = $icons->merge(
                collect(File::files($customIconPath))->map(fn ($file) => str_replace('.blade.php', '', $file->getFilename()))
            );
        }

        return $icons->reject(fn ($name) => $name === 'index')->unique()->sort()->values()->all();
    }

    #[Computed]
    public function filteredIcons(): array
    {
        return collect($this->availableIcons)
            ->when($this->search !== '', fn ($collection) => $collection->filter(
                fn ($icon) => str_contains($icon, strtolower(trim($this->search)))
            ))
            ->take(36)
            ->all();
    }

    public function selectIcon(string $iconName): void
    {
        $this->value = $iconName;
    }

    public function clearIcon(): void
    {
        $this->value = '';
    }
};
?>

<div x-data="{ open: false }" @click.outside="open = false" class="relative space-y-2">
    @if ($label)
        <flux:label>{{ $label }}</flux:label>
    @endif
    <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm shadow-xs transition hover:border-zinc-300 focus:border-blue-500 focus:outline-none dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex items-center gap-2.5">
            @if ($value)
                <flux:icon :name="$value" class="size-5 text-blue-600 dark:text-blue-400" />
                <span class="font-medium text-zinc-800 dark:text-zinc-200">{{ $value }}</span>
            @else
                <span class="text-zinc-400">{{ $placeholder }}</span>
            @endif
        </div>
        <div class="flex items-center gap-1.5">
            @if ($value)
                <span
                    wire:click.stop="clearIcon"
                    title="Hapus icon"
                    class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-red-500 dark:hover:bg-zinc-800"
                >
                    <flux:icon name="x-mark" variant="micro" />
                </span>
            @endif
            <flux:icon name="chevron-down" variant="micro" class="text-zinc-400 transition-transform" ::class="open ? 'rotate-180' : ''" />
        </div>
    </button>

    <div
        x-show="open"
        x-anchor.bottom-start.offset.4="$refs.trigger"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none;"
        class="absolute left-0 right-0 z-50 mt-1 rounded-xl border border-zinc-200 bg-white p-3 shadow-lg dark:border-zinc-700 dark:bg-zinc-900"
    >
        <div class="mb-2.5">
            <flux:input
                wire:model.live.debounce.200ms="search"
                size="sm"
                icon="magnifying-glass"
                placeholder="Cari nama icon (misal: wifi, tv, key)..."
                clearable
            />
        </div>
        @if (count($this->filteredIcons) > 0)
            <div class="grid max-h-48 grid-cols-6 gap-2 overflow-y-auto pr-1">
                @foreach ($this->filteredIcons as $iconName)
                    <button
                        type="button"
                        wire:click="selectIcon('{{ $iconName }}')"
                        @click="open = false"
                        title="{{ $iconName }}"
                        class="flex aspect-square items-center justify-center rounded-lg border transition
                            {{ $value === $iconName
                                ? 'border-blue-500 bg-blue-50 text-blue-600 ring-2 ring-blue-500/20 dark:bg-blue-950 dark:text-blue-400'
                                : 'border-zinc-100 bg-zinc-50/50 text-zinc-600 hover:border-zinc-300 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    >
                        <flux:icon :name="$iconName" class="size-6" />
                    </button>
                @endforeach
            </div>
        @else
            <div class="py-6 text-center text-xs text-zinc-500">
                Icon "{{ $search }}" tidak ditemukan.
            </div>
        @endif
    </div>
</div>