<?php

use App\Models\Room;
use App\Models\RoomPhoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Huniora - Detail Kamar')] class extends Component
{
    public Room $room;

    public function mount(Room $room): void
    {
        abort_unless((bool) $room->is_published, 404);

        $this->room = $room->load(['roomType', 'facilities', 'photos']);
    }
};
?>

@php
    $photos = $room->photos;
    $mainPhoto = $photos->firstWhere('is_primary', true) ?? $photos->first();
    $galleryPhotos = $photos->take(4);
    $hasAdditionalPhotos = $galleryPhotos->count() > 1;
    $photoCount = $galleryPhotos->count();
    $photoUrl = static fn (RoomPhoto $photo): string => Str::startsWith($photo->photo_path, ['http://', 'https://'])
        ? $photo->photo_path
        : Storage::url($photo->photo_path);

    $statusBadge = match (strtolower((string) $room->status)) {
        'available' => [
            'label' => 'Tersedia',
            'class' => 'bg-success text-on-success',
        ],
        'occupied' => [
            'label' => 'Terisi',
            'class' => 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-200',
        ],
        'maintenance' => [
            'label' => 'Dalam Perawatan',
            'class' => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200',
        ],
        default => [
            'label' => ucfirst((string) $room->status),
            'class' => 'bg-light-surface-container-high text-light-on-surface-variant dark:bg-dark-surface-container-high dark:text-dark-on-surface-variant',
        ],
    };

    $whatsappMessage = 'Halo, saya ingin bertanya mengenai Kamar ' . $room->number . ' di Huniora.';
@endphp

<div class="flex-1">
    <main class="mx-auto w-full max-w-7xl px-gutter-md py-gutter-lg md:px-page-margin md:py-gutter-xl">
        <div class="mb-gutter-lg flex items-center justify-between gap-gutter-md">
            <a
                href="{{ route('home') }}"
                wire:navigate
                class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary transition-colors hover:text-light-primary-container dark:text-dark-primary"
            >
                <flux:icon name="arrow-left" class="size-5" />
                <span>Kembali ke Daftar Kamar</span>
            </a>
        </div>

        <section aria-label="Galeri foto kamar" class="mb-gutter-xl">
            @if ($mainPhoto)
                @php
                    $mainCaption = '1 / ' . $photoCount . ' · ' . ($mainPhoto->caption ?: 'Foto kamar utama');
                @endphp
                <div
                    @if ($hasAdditionalPhotos)
                        x-data="{ selectedPhoto: '{{ $mainPhoto->id }}' }"
                    @endif
                    class="grid grid-cols-1 gap-gutter-md lg:grid-cols-12"
                >
                    <figure class="relative aspect-16/10 overflow-hidden rounded-lg border border-light-outline-variant/40 bg-light-surface-container dark:border-dark-outline-variant lg:col-span-8">
                        <img
                            x-ref="mainImage"
                            src="{{ $photoUrl($mainPhoto) }}"
                            alt="{{ $mainPhoto->caption ?: 'Foto Kamar ' . $room->number }}"
                            class="size-full object-cover transition-opacity duration-surface-enter"
                        >
                        <figcaption
                            x-ref="photoCaption"
                            class="absolute bottom-3 left-3 rounded-full bg-ocean-deep/85 px-3 py-1.5 font-body text-label-md text-light-on-primary"
                        >
                            {{ $mainCaption }}
                        </figcaption>
                    </figure>

                    @if ($hasAdditionalPhotos)
                        <div class="grid grid-cols-4 gap-gutter-sm lg:col-span-4 lg:grid-cols-2 lg:gap-gutter-md">
                            @foreach ($galleryPhotos as $photo)
                                @php
                                    $photoCaption = $loop->iteration . ' / ' . $photoCount . ' · ' . ($photo->caption ?: 'Foto kamar');
                                @endphp
                                <button
                                    type="button"
                                    wire:key="room-photo-{{ $photo->id }}"
                                    data-photo-id="{{ $photo->id }}"
                                    data-photo-url="{{ $photoUrl($photo) }}"
                                    data-photo-alt="{{ $photo->caption ?: 'Foto Kamar ' . $room->number }}"
                                    data-photo-caption="{{ $photoCaption }}"
                                    x-on:click="selectedPhoto = $el.dataset.photoId; $refs.mainImage.src = $el.dataset.photoUrl; $refs.mainImage.alt = $el.dataset.photoAlt; $refs.photoCaption.textContent = $el.dataset.photoCaption"
                                    x-bind:class="selectedPhoto === $el.dataset.photoId ? 'border-light-primary opacity-100' : 'border-transparent opacity-80 hover:opacity-100'"
                                    x-bind:aria-pressed="selectedPhoto === $el.dataset.photoId"
                                    aria-label="Lihat {{ $photoCaption }}"
                                    class="relative aspect-4/3 overflow-hidden rounded-md border-2 transition-opacity duration-state-change focus-visible:outline focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                                >
                                    <img
                                        src="{{ $photoUrl($photo) }}"
                                        alt="{{ $photo->caption ?: 'Foto Kamar ' . $room->number }}"
                                        class="size-full object-cover"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="flex aspect-16/10 flex-col items-center justify-center gap-gutter-sm rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low dark:border-dark-outline-variant dark:bg-dark-surface-container">
                    <flux:icon name="photo" class="size-10 text-light-primary dark:text-dark-primary" />
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Foto kamar belum tersedia
                    </p>
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-xl lg:col-span-7">
                <section aria-labelledby="room-title" class="flex flex-col gap-gutter-sm border-b border-light-outline-variant/50 pb-gutter-lg dark:border-dark-outline-variant">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        @if ($room->roomType)
                            <span class="rounded-full bg-ocean-mist px-3 py-1 font-body text-label-md text-light-primary dark:bg-dark-primary/15 dark:text-dark-primary">
                                {{ $room->roomType->name }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-body text-label-md {{ $statusBadge['class'] }}">
                            @if ($room->status === 'available')
                                <flux:icon name="check-circle" class="size-4" />
                            @endif
                            {{ $statusBadge['label'] }}
                        </span>
                    </div>

                    <h1 id="room-title" class="mt-1 font-headline text-headline-lg-mobile text-light-on-surface text-balance dark:text-dark-on-surface md:text-headline-lg">
                        Kamar {{ $room->number }}
                    </h1>
                    <p class="inline-flex items-center gap-1.5 font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        <flux:icon name="home-modern" class="size-4.5 shrink-0 text-light-primary dark:text-dark-primary" />
                        Informasi kamar, fasilitas, dan harga sewa bulanan.
                    </p>
                </section>

                <section aria-labelledby="specifications-title">
                    <h2 id="specifications-title" class="mb-gutter-md font-body text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        Spesifikasi Kamar
                    </h2>
                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-3">
                        <div class="flex flex-col gap-1 rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                            <div class="inline-flex items-center gap-2 text-light-primary dark:text-dark-primary">
                                <flux:icon name="square-3-stack-3d" class="size-5" />
                                <span class="font-body text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Luas Kamar</span>
                            </div>
                            <span class="font-body text-title-md text-light-on-surface dark:text-dark-on-surface">
                                {{ $room->size_m2 ? number_format((float) $room->size_m2, 1, ',', '.') . ' m²' : 'Belum diisi' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                            <div class="inline-flex items-center gap-2 text-light-primary dark:text-dark-primary">
                                <flux:icon name="building-office" class="size-5" />
                                <span class="font-body text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Posisi Lantai</span>
                            </div>
                            <span class="font-body text-title-md text-light-on-surface dark:text-dark-on-surface">
                                {{ $room->floor !== null ? 'Lantai ' . $room->floor : 'Belum diisi' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest p-gutter-md dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                            <div class="inline-flex items-center gap-2 text-light-primary dark:text-dark-primary">
                                <flux:icon name="banknotes" class="size-5" />
                                <span class="font-body text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Deposit</span>
                            </div>
                            <span class="font-body text-title-md text-light-on-surface dark:text-dark-on-surface">
                                {{ $room->deposit_amount !== null ? 'Rp ' . number_format((float) $room->deposit_amount, 0, ',', '.') : 'Belum ditentukan' }}
                            </span>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="description-title" class="flex flex-col gap-gutter-sm">
                    <h2 id="description-title" class="font-body text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        Tentang Kamar Ini
                    </h2>
                    <p class="max-w-prose whitespace-pre-line font-body text-body-lg text-light-on-surface-variant text-pretty dark:text-dark-on-surface-variant">
                        {{ $room->description ?: 'Informasi deskripsi kamar belum tersedia.' }}
                    </p>
                </section>

                <section aria-labelledby="facilities-title">
                    <h2 id="facilities-title" class="mb-gutter-md font-body text-title-lg text-light-on-surface dark:text-dark-on-surface">
                        Fasilitas Kamar
                    </h2>

                    @if ($room->facilities->isNotEmpty())
                        <ul class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                            @foreach ($room->facilities as $facility)
                                <li wire:key="facility-{{ $facility->id }}" class="flex items-center gap-2.5 rounded-md bg-light-surface-container-low p-3 font-body text-body-md text-light-on-surface dark:bg-dark-surface-container dark:text-dark-on-surface">
                                    @if ($facility->icon)
                                        <flux:icon :name="$facility->icon" class="size-5 shrink-0 text-light-primary dark:text-dark-primary" />
                                    @else
                                        <flux:icon name="check" class="size-5 shrink-0 text-light-primary dark:text-dark-primary" />
                                    @endif
                                    {{ $facility->name }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Informasi fasilitas kamar belum tersedia.
                        </p>
                    @endif
                </section>
            </div>

            <aside class="lg:sticky lg:top-8 lg:col-span-5">
                <section aria-label="Harga dan kontak pemesanan" class="flex flex-col gap-gutter-lg rounded-xl border border-light-outline-variant/50 bg-light-surface-container-lowest p-gutter-lg shadow-[0_12px_32px_rgba(0,48,82,0.08)] dark:border-dark-outline-variant dark:bg-dark-surface-container-low">
                    <div class="flex flex-col gap-1 border-b border-light-outline-variant/40 pb-gutter-md dark:border-dark-outline-variant">
                        <span class="font-body text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Harga Sewa Kamar
                        </span>
                        <div class="flex flex-wrap items-baseline gap-1.5">
                            <span class="font-headline text-headline-lg-mobile text-light-primary tabular-nums dark:text-dark-primary md:text-headline-lg">
                                {{ $room->monthly_price !== null ? 'Rp ' . number_format((float) $room->monthly_price, 0, ',', '.') : 'Hubungi pengelola' }}
                            </span>
                            @if ($room->monthly_price !== null)
                                <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">/ bulan</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        @if ($room->monthly_price !== null)
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Sewa bulan pertama</span>
                                <span class="shrink-0 font-body text-body-md text-light-on-surface tabular-nums dark:text-dark-on-surface">
                                    Rp {{ number_format((float) $room->monthly_price, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        @if ($room->deposit_amount !== null)
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Deposit</span>
                                <span class="shrink-0 font-body text-body-md text-light-on-surface tabular-nums dark:text-dark-on-surface">
                                    Rp {{ number_format((float) $room->deposit_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        @if ($room->monthly_price !== null && $room->deposit_amount !== null)
                            <div class="mt-1 flex items-center justify-between gap-2 border-t border-light-outline-variant/40 pt-3 dark:border-dark-outline-variant">
                                <span class="font-body text-title-md text-light-on-surface dark:text-dark-on-surface">Perkiraan biaya awal</span>
                                <span class="shrink-0 font-body text-title-lg text-light-primary tabular-nums dark:text-dark-primary">
                                    Rp {{ number_format((float) $room->monthly_price + (float) $room->deposit_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-start gap-3 rounded-md bg-light-surface-container-low p-3 dark:bg-dark-surface-container">
                        <flux:icon name="information-circle" class="mt-0.5 size-5 shrink-0 text-light-primary dark:text-dark-primary" />
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            {{ $room->status === 'available' ? 'Hubungi kami untuk menanyakan jadwal survei dan proses sewa.' : 'Hubungi kami untuk menanyakan informasi dan ketersediaan kamar.' }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <a
                            href="https://wa.me/?text={{ urlencode($whatsappMessage) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-12 w-full items-center justify-center gap-2.5 rounded-full bg-light-primary px-6 py-3.5 font-body text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-offset-2 focus-visible:outline-light-primary dark:bg-dark-primary dark:text-dark-on-primary dark:hover:bg-dark-primary/85"
                        >
                            <flux:icon name="chat-bubble-left-right" class="size-5" />
                            Chat via WhatsApp
                        </a>
                        <p class="text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Tanyakan detail kamar ini langsung kepada pengelola.
                        </p>
                    </div>
                </section>
            </aside>
        </div>
    </main>
</div>
