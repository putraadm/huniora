<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Huniora') }}</title>

    <!-- Google Fonts & Material -->
    <link rel="preconnect" href="https://googleapis.com?...">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    {{-- <link href="https://googleapis.com" rel="stylesheet"> --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased dark:bg-dark-surface dark:text-dark-on-surface">
    <div class="min-h-screen flex flex-col">
        <header class="relative">
            @php($isHomePage = request()->routeIs('home'))
            <nav aria-label="Navigasi utama" class="{{ $isHomePage ? 'absolute top-0 left-0 right-0 z-30 bg-transparent' : 'relative z-30 border-b border-light-on-primary/15 bg-ocean-deep shadow-sm' }}" >
                <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin h-20 flex items-center justify-between gap-gutter-lg">
                    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-2.5 rounded-md text-light-on-primary focus-visible:outline-light-on-primary focus-visible:outline-2 focus-visible:outline-offset-2">
                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-light-on-primary/30 bg-light-on-primary/15 text-light-on-primary">
                            <flux:icon name="building-office-2" class="size-5 text-light-inverse-primary" />
                        </span>
                        <span class="font-headline text-title-lg tracking-tight text-light-on-primary">
                            {{ config('app.name', 'Huniora') }}
                        </span>
                    </a>
                    <div class="hidden md:flex items-center gap-gutter-xl">
                        <a href="{{ route('home') }}" class="font-body text-label-lg text-light-on-primary/90 transition-colors duration-state-change ease-state-change hover:text-light-on-primary">Beranda</a>
                        <a href="#" class="font-body text-label-lg text-light-on-primary/90 transition-colors duration-state-change ease-state-change hover:text-light-on-primary">Fasilitas Umum</a>
                        <a href="#" class="font-body text-label-lg text-light-on-primary/90 transition-colors duration-state-change ease-state-change hover:text-light-on-primary">Bantuan</a>
                    </div>
                    <div class="flex items-center gap-gutter-sm">
                        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" variant="ghost" size="sm"
                            square aria-label="Ubah tema gelap atau terang"
                            class="text-light-on-primary! hover:bg-light-on-primary/15! rounded-full!"
                        >
                            <flux:icon name="sun" class="size-5 hidden dark:block" />
                            <flux:icon name="moon" class="size-5 block dark:hidden" />
                        </flux:button>
                        @auth
                            <flux:button size="sm" href="{{ route('dashboard') }}" wire:navigate
                                class="rounded-full! border! border-light-on-primary/40! bg-light-on-primary/15! px-5! text-light-on-primary! hover:bg-light-on-primary/25!"
                            >
                                Dashboard
                            </flux:button>
                        @else
                            <flux:button size="sm" href="{{ route('login') }}" wire:navigate
                                class="rounded-full! border! border-light-on-primary/40! bg-light-on-primary/10! px-5! text-light-on-primary! hover:bg-light-on-primary/20!"
                            >
                                Masuk
                            </flux:button>
                        @endauth
                        <flux:dropdown position="bottom" align="end" class="lg:hidden">
                            <flux:button variant="ghost" size="sm" square aria-label="Menu navigasi"
                                class="text-light-on-primary! hover:bg-light-on-primary/15! rounded-full!"
                            >
                                <flux:icon name="bars-3" class="size-6" />
                            </flux:button>
                            <flux:menu class="w-60 rounded-xl! p-2! bg-light-surface-container-lowest/95! dark:bg-dark-surface-container-low/95! backdrop-blur-md border-light-outline-variant/60! dark:border-dark-outline-variant! shadow-[0_16px_36px_rgba(2,62,97,0.18)]">
                                <flux:menu.item href="#daftar-kamar" icon="home-modern">Daftar Kamar</flux:menu.item>
                                <flux:menu.item href="#cari-kos" icon="map-pin">Area Populer</flux:menu.item>
                                <flux:menu.item href="#tentang" icon="information-circle">Cara Sewa</flux:menu.item>
                                <flux:menu.item href="#kontak" icon="chat-bubble-left-right">Bantuan</flux:menu.item>
                                <flux:menu.separator />
                                @auth
                                    <flux:menu.item href="{{ route('dashboard') }}" wire:navigate icon="squares-2x2">
                                        Ke Dashboard
                                    </flux:menu.item>
                                @else
                                    <flux:menu.item href="{{ route('login') }}" wire:navigate icon="arrow-right-end-on-rectangle">
                                        Masuk / Daftar
                                    </flux:menu.item>
                                @endauth
                            </flux:menu>
                        </flux:dropdown>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            {{ $slot }}
        </main>
    
        <footer id="kontak" class="bg-ocean-deep text-light-on-primary">
            <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-14">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-xl">
                    <div class="flex flex-col gap-gutter-md">
                        <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-2.5 text-light-on-primary">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-on-primary/15 border border-light-on-primary/30 shrink-0">
                                <flux:icon name="building-office-2" class="size-5 text-light-inverse-primary" />
                            </span>
                            <span class="font-headline text-title-lg text-light-on-primary tracking-tight">
                                {{ config('app.name', 'Huniora') }}
                            </span>
                        </a>
                        <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                            Hunian kos nyaman, bersih, dan aman dengan pengelolaan langsung oleh pemilik. Dilengkapi fasilitas modern serta pembayaran sewa bulanan yang transparan.
                        </p>
                        <div class="inline-flex items-center gap-2 font-body text-body-sm text-light-inverse-primary">
                            <flux:icon name="clock" class="size-4 shrink-0" />
                            <span>Jadwal Survei &amp; Layanan: Setiap Hari, 08.00 – 20.00 WIB</span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-gutter-sm">
                        <h3 class="font-body text-title-md text-light-on-primary mb-1">Informasi Kos</h3>
                        <a href="{{ route('home') }}" wire:navigate class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">
                            Daftar Kamar &amp; Harga
                        </a>
                        {{-- <a href="{{ Route::has('facilities') ? route('facilities') : url('/fasilitas') }}" wire:navigate class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">
                            Fasilitas
                        </a> --}}
                        {{-- <a href="{{ Route::has('location') ? route('location') : url('/lokasi-kontak') }}" wire:navigate class="font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">
                            Lokasi &amp; Akses Sekitar
                        </a> --}}
                        <div class="pt-2">
                            <flux:button size="xs" href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                                wire:navigate icon-trailing="arrow-right"
                                class="rounded-full! bg-light-on-primary/15! text-light-on-primary! hover:bg-light-on-primary/25! border! border-light-on-primary/30!"
                            >
                                {{ auth()->check() ? 'Dashboard Penghuni' : 'Portal Penghuni (Masuk)' }}
                            </flux:button>
                        </div>
                    </div>
                    <div class="flex flex-col gap-gutter-sm">
                        <h3 class="font-body text-title-md text-light-on-primary mb-1">Alamat &amp; Kontak Pengelola</h3>
                        <p class="inline-flex items-start gap-2.5 font-body text-body-md text-light-on-primary-container">
                            <flux:icon name="map-pin" class="size-5 text-light-inverse-primary shrink-0 mt-0.5" />
                            <span>Jl. Raya Melati No. 12, Karangbendo, Kec. Ponggok, Kab. Blitar, Jawa Timur 66153</span>
                        </p>
                        <a href="https://wa.me" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors tabular-nums">
                            <flux:icon name="phone" class="size-5 text-light-inverse-primary shrink-0" />
                            <span>+62 812-3456-7890</span>
                        </a>
                        <a href="mailto:halo@huniora.id" class="inline-flex items-center gap-2.5 font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors">
                            <flux:icon name="envelope" class="size-5 text-light-inverse-primary shrink-0" />
                            <span>halo@huniora.id</span>
                        </a>
                    </div>
                </div>

                <div class="mt-12 pt-6 border-t border-light-on-primary/15 flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
                    <p class="font-body text-body-sm text-light-on-primary-container">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Huniora') }}. Seluruh hak cipta dilindungi.
                    </p>
                    <p class="font-body text-body-sm text-light-on-primary-container">
                        Dikelola langsung oleh Pemilik {{ config('app.name', 'Huniora') }}
                    </p>
                </div>
            </div>
        </footer>

        <div x-data="{ showScrollTop: false }" x-on:scroll.window="showScrollTop = (window.scrollY > 350)"
            x-show="showScrollTop" x-cloak x-transition:enter="transition ease-surface-enter duration-surface-enter"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-surface-exit duration-surface-exit" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-3" class="fixed bottom-6 right-6 z-40"
        >
            <flux:button type="button" variant="primary" square aria-label="Kembali ke atas"
                x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="size-11! rounded-full! shadow-[0_8px_24px_rgba(2,62,97,0.28)]"
            >
                <flux:icon name="arrow-up" class="size-5" />
            </flux:button>
        </div>
    </div>
    @fluxScripts
</body>
</html>
