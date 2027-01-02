<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Room;
use App\Models\RoomType;

new #[Layout('layouts.public')] #[Title('Huniora - Hunian Kos Nyaman & Strategis')] class extends Component
{
    public string $search = '';
    public string $priceFilter = 'all';
    public string $activeType = 'all';
    public bool $kmDalamOnly = false;

    #[Computed]
    public function rooms()
    {
        return Room::query()
            ->when($this->search !== '', function ($query) {
                $keyword = '%' . trim($this->search) . '%';
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', $keyword)
                      ->orWhere('room_number', 'like', $keyword)
                      ->orWhere('location', 'like', $keyword)
                      ->orWhere('description', 'like', $keyword);
                });
            })
            ->when($this->priceFilter === 'under-2m', fn ($q) => $q->where('price', '<', 2000000))
            ->when($this->priceFilter === '2m-plus', fn ($q) => $q->where('price', '>=', 2000000))
            ->when($this->activeType !== 'all', fn ($q) => $q->where('type', $this->activeType))
            ->when($this->kmDalamOnly, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('has_private_bathroom', true)
                        ->orWhere('facilities', 'like', '%Kamar Mandi Dalam%');
                });
            })
            ->latest()
            ->get();
    }

    #[Computed]
    public function roomTypes()
    {
        return RoomType::query()->orderBy('name')->get();
    }

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return $this->search !== ''
            || $this->priceFilter !== 'all'
            || $this->activeType !== 'all'
            || $this->kmDalamOnly;
    }

    public function setType(string $type): void
    {
        $this->activeType = ($this->activeType === $type && $type !== 'all') ? 'all' : $type;
    }

    public function toggleKmDalam(): void
    {
        $this->kmDalamOnly = ! $this->kmDalamOnly;
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'priceFilter', 'activeType', 'kmDalamOnly']);
    }
};
?>

<div class="flex-1 flex flex-col">
    <!-- 2. HERO SECTION -->
    <section aria-label="Pengenalan Samudra Kos" class="relative min-h-135 lg:min-h-150 flex items-center overflow-hidden bg-ocean-deep">
        <img
            src="https://www.google.com/imgres?q=foto%20kamar%20estetik%20nuansa%20alam&imgurl=https%3A%2F%2Fmowilex.com%2Fwp-content%2Fuploads%2F2024%2F10%2FKamar-Estetik-dengan-Gaya-Minimalis.jpg&imgrefurl=https%3A%2F%2Fmowilex.com%2Farticles%2Fide-kamar-estetik%2F&docid=z1z-2eKNKVD7WM&tbnid=B1omSDzB9crpGM&vet=12ahUKEwjD0J-Aw8iYAxVgz6ACHVp7M8oQnPAOegUIqgMQAA..i&w=602&h=337&hcb=2&ved=2ahUKEwjD0J-Aw8iYAxVgz6ACHVp7M8oQnPAOegUIqgMQAA"
            onerror="this.src='https://googleusercontent.com'"
            alt="Interior kamar kos modern bernuansa ocean blue dengan cahaya pagi"
            class="absolute inset-0 w-full h-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-linear-to-r from-ocean-deep/95 via-ocean-deep/90 to-ocean-deep/75 md:via-ocean-deep/80 md:to-ocean-deep/45" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 h-32 bg-linear-to-b from-ocean-deep/75 to-transparent" aria-hidden="true"></div>
        <div class="relative z-10 max-w-7xl mx-auto w-full px-gutter-md md:px-page-margin pt-28 pb-24 md:pt-32 md:pb-28">
            <div class="max-w-2xl flex flex-col gap-gutter-md">
                <div class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-light-on-primary/15 border border-light-on-primary/25 text-light-on-primary">
                    <flux:icon name="shield-check" class="size-4 text-light-inverse-primary" />
                    <span class="font-body text-label-md text-light-on-primary">Hunian Kos Terverifikasi</span>
                </div>
                <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                    Hunian Kos Nyaman dengan Ketenangan Nuansa Biru
                </h1>
                <p class="font-body text-body-lg text-light-on-primary/95 max-w-prose text-pretty">
                    Temukan kamar kos pilihan di dekat kampus dan kawasan perkantoran. Foto asli, fasilitas lengkap, dan harga transparan tanpa biaya tersembunyi.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-lg pt-2 text-light-on-primary/90">
                    <div class="inline-flex items-center gap-2">
                        <flux:icon name="bolt" class="size-5 text-light-inverse-primary" />
                        <span class="font-body text-body-md">Booking Instan Online</span>
                    </div>
                    <div class="inline-flex items-center gap-2">
                        <flux:icon name="home-modern" class="size-5 text-light-inverse-primary" />
                        <span class="font-body text-body-md">Siap Huni &amp; Terawat</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="cari-kos" aria-label="Pencarian dan filter kamar kos" class="relative z-20 -mt-20 md:-mt-28 lg:-mt-20 xl:-mt-15 px-gutter-md md:px-page-margin">
        <div class="max-w-7xl mx-auto bg-light-surface-container-lowest dark:bg-dark-surface-container-low rounded-xl border border-light-outline-variant/50 dark:border-dark-outline-variant shadow-[0_12px_32px_rgba(0,48,82,0.10)] p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-center">
                <!-- Searchbar Component -->
                <div class="lg:col-span-8">
                    <form wire:submit.prevent role="search" class="flex items-center gap-2 w-full bg-light-surface-container-low dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant rounded-full pl-4 pr-2 py-1.5 focus-within:border-light-primary focus-within:bg-light-surface-container-lowest focus-within:ring-2 focus-within:ring-light-primary/20 transition-colors duration-state-change ease-state-change">
                        <div class="flex-1">
                            <flux:input wire:model.live.debounce.250ms="search" icon="map-pin" type="search" clearable placeholder="Cari nomor kamar, tipe kos, atau fasilitas (misal: AC, Wi-Fi)..." />
                        </div>
                        <flux:button type="submit" variant="primary" icon="magnifying-glass">
                            <span class="hidden sm:inline">Cari Kamar</span>
                            <span class="sm:hidden">Cari</span>
                        </flux:button>
                    </form>
                </div>
                <!-- Price Select -->
                <div class="lg:col-span-4">
                    <flux:select wire:model.live="priceFilter" aria-label="Filter rentang harga per bulan">
                        <flux:select.option value="all">Semua Harga / Bulan</flux:select.option>
                        <flux:select.option value="under-2m">Di bawah Rp 2.000.000</flux:select.option>
                        <flux:select.option value="2m-plus">Rp 2.000.000 ke atas</flux:select.option>
                    </flux:select>
                </div>
            </div>
            <!-- Filter Chips Row -->
            <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-2 border-t border-light-outline-variant/40 dark:border-dark-outline-variant/40">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter tipe dan fasilitas kos">
                    <flux:button size="sm" wire:click="setType('all')" :variant="$activeType === 'all' ? 'primary' : 'outline'" :icon="$activeType === 'all' ? 'check' : null" class="rounded-full!" >
                        Semua Tipe
                    </flux:button>
                        @foreach ($this->roomTypes as $type)
                            @php $isSelected = (string) $activeType === (string) $type->id; @endphp
                            <flux:button size="sm" wire:key="type-chip-{{ $type->id }}" wire:click="setType('{{ $type->id }}')" :variant="$isSelected ? 'primary' : 'outline'" :icon="$isSelected ? 'check' : null" class="rounded-full!" >
                                {{ $type->name }}
                            </flux:button>
                        @endforeach
                    <flux:button size="sm" wire:click="toggleKmDalam" :variant="$kmDalamOnly ? 'primary' : 'outline'" :icon="$kmDalamOnly ? 'check' : null" class="rounded-full!" >
                        Kamar Mandi Dalam
                    </flux:button>
                </div>
                <span class="font-body text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                    Menampilkan {{ $this->rooms->count() }} kamar
                </span>
            </div>
        </div>
    </section>
    <main class="flex-1 max-w-7xl mx-auto w-full px-gutter-md md:px-page-margin py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="flex flex-col gap-1.5">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">
                    Daftar Kamar Pilihan
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-pretty">
                    Lihat preview foto kamar asli, kelengkapan fasilitas, dan ketersediaan unit terbaru.
                </p>
            </div>
            @if ($this->hasActiveFilters)
                <flux:button variant="outline" size="sm" icon="arrow-path" wire:click="resetFilters" class="rounded-full! self-start md:self-auto">
                    Reset Filter
                </flux:button>
            @endif
        </div>
        @if ($this->rooms->isEmpty())
            <div class="py-16 px-gutter-lg text-center bg-light-surface-container-low dark:bg-dark-surface-container-low rounded-xl border border-light-outline-variant/50 dark:border-dark-outline-variant/50 mt-gutter-lg">
                <div class="max-w-md mx-auto flex flex-col items-center gap-gutter-md">
                    <flux:icon name="magnifying-glass" class="size-10 text-light-primary dark:text-dark-primary" />
                    <h3 class="font-body text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        Belum ada kamar yang cocok
                    </h3>
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Coba ubah kata kunci pencarian atau reset filter tipe kos untuk melihat seluruh kamar yang tersedia.
                    </p>
                    <flux:button variant="primary" wire:click="resetFilters" class="rounded-full!">
                        Tampilkan Semua Kamar
                    </flux:button>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4 sm:gap-5 lg:gap-gutter-lg items-stretch">
                @foreach ($this->rooms as $room)
                    @php
                        $photo = $room->primaryPhoto ?? $room->photos->first();
                        $imageUrl = $photo?->photo_path
                            ? (Str::startsWith($photo->photo_path, ['http://', 'https://'])
                                ? $photo->photo_path
                                : Storage::url($photo->photo_path))
                            : asset('images/hero-kos.jpg');

                        $facilitiesText = $room->facilities->isNotEmpty()
                            ? $room->facilities->pluck('name')->take(4)->implode(' • ')
                            : ($room->description ?: 'Siap Huni • Lingkungan Nyaman');

                        $statusBadge = match (strtolower((string) $room->status)) {
                            'available' => ['label' => 'Tersedia', 'color' => 'sky'],
                            'booked', 'reserved' => ['label' => 'Dipesan', 'color' => 'amber'],
                            'occupied' => ['label' => 'Terisi', 'color' => 'red'],
                            'maintenance' => ['label' => 'Perbaikan', 'color' => 'zinc'],
                            default => ['label' => ucfirst((string) $room->status), 'color' => 'sky'],
                        };
                    @endphp
                    <a
                        wire:key="room-{{ $room->id }}"
                        href="{{ route('public.rooms.show', ['room' => $room->slug]) }}"
                        wire:navigate
                        aria-label="Lihat detail Kamar {{ $room->number }}"
                        class="room-card group flex h-full flex-col overflow-hidden rounded-lg border border-light-outline-variant/40 bg-light-surface-container-lowest shadow-[0_8px_24px_rgba(0,48,82,0.06)] transition-transform duration-surface-enter ease-surface-enter hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary dark:border-dark-outline-variant/40 dark:bg-dark-surface-container-low"
                    >
                        <div class="relative aspect-4/3 w-full overflow-hidden bg-light-surface-container">
                            <img src="{{ $imageUrl }}" alt="Preview Kamar {{ $room->number }}" class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105" >
                            <div class="absolute top-3 left-3">
                                <flux:badge size="sm" color="sky" class="text-[10px]! sm:text-xs! px-2! py-0.5! bg-light-surface-container-lowest/95! text-light-primary! shadow-sm">
                                    {{ $room->roomType?->name ?? 'Kamar Kos' }}
                                </flux:badge>
                            </div>
                        </div>
                        <div class="flex flex-col flex-1 p-3 sm:p-4 gap-1.5 sm:gap-2.5">
                            <header class="flex flex-col gap-0.5">
                                <div class="flex items-center justify-between gap-1 text-[11px] sm:text-label-md text-light-primary dark:text-dark-primary">
                                    <span class="truncate">
                                        Lt. {{ $room->floor }}{{ $room->size_m2 ? ' • ' . $room->size_m2 . ' m²' : '' }}
                                    </span>
                                </div>
                                <h3 class="font-body text-sm sm:text-title-md font-semibold text-light-on-surface dark:text-dark-on-surface line-clamp-1">
                                    Kamar {{ $room->number }}
                                </h3>
                            </header>
                            <p class="font-body text-xs sm:text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant line-clamp-2">
                                {{ $facilitiesText }}
                            </p>
                            <div class="mt-auto pt-2.5 border-t border-light-outline-variant/40 dark:border-dark-outline-variant/40 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                <div class="leading-tight">
                                    <span class="font-body text-xs sm:text-title-md font-bold text-light-primary dark:text-dark-primary tabular-nums">
                                        Rp {{ number_format((float) $room->monthly_price, 0, ',', '.') }}
                                    </span>
                                    <span class="font-body text-[10px] sm:text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">/ bln</span>
                                </div>
                                <div class="self-start sm:self-auto">
                                    <flux:badge size="sm" :color="$statusBadge['color']" class="text-[10px]! sm:text-xs! px-2! py-0.5!">
                                        {{ $statusBadge['label'] }}
                                    </flux:badge>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </main>
</div>