<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Livewire\Forms\RoomForm;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    use WithFileUploads;
    use WithPagination;

    public RoomForm $roomForm;
    public bool $showModal = false;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterType = '';

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedFilterType(): void { $this->resetPage(); }

    #[Computed]
    public function rooms()
    {
        return Room::with(['roomType', 'primaryPhoto', 'facilities'])
            ->when($this->search, fn ($q) => $q->where('number', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterType, fn ($q) => $q->where('room_type_id', $this->filterType))
            ->orderBy('number')
            ->paginate(10);
    }

    #[Computed]
    public function roomTypes()
    {
        return RoomType::orderBy('name')->get();
    }

    #[Computed]
    public function roomFacilities()
    {
        return Facility::where('scope', 'room')->orderBy('name')->get();
    }

    public function openCreateModal(): void
    {
        $this->roomForm->reset();
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEditModal(Room $room): void
    {
        $this->resetValidation();
        $this->roomForm->setRoom($room);
        $this->showModal = true;
    }

    public function save(): void
    {
        if ($this->roomForm->isEditMode) {
            $this->roomForm->updateRoom();
            Flux::toast('Data kamar berhasil diperbarui.', variant: 'success');
        } else {
            $this->roomForm->storeRoom();
            Flux::toast('Kamar baru berhasil ditambahkan.', variant: 'success');
        }

        $this->showModal = false;
    }

    public function destroy(Room $room): void
    {
        if ($room->status === 'occupied') {
            Flux::toast('Kamar yang sedang terisi tidak dapat dihapus.', variant: 'danger');
            return;
        }

        foreach ($room->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $room->delete();
        Flux::toast('Data kamar berhasil dihapus.', variant: 'success');
    }

    public function removeNewPhoto(int $index): void
    {
        $this->roomForm->removeNewPhoto($index);
    }

    public function setPrimaryNewPhoto(int $index): void
    {
        $this->roomForm->setPrimaryNewPhoto($index);
    }

    public function setPrimaryPhoto(int $photoId): void
    {
        $this->roomForm->setPrimaryPhoto($photoId);
    }

    public function deleteExistingPhoto(int $photoId): void
    {
        $this->roomForm->deleteExistingPhoto($photoId);
    }
};
?>

<div>
    <flux:card>
        <div class="flex justify-between gap-4 sm:item-center">
            <flux:heading size="lg" class="font-semibold">Data Kamar</flux:heading>
            <flux:button wire:click="openCreateModal" color="blue" icon="plus" size="sm">Tambah</flux:button>
        </div>
        <div class="mt-4 flex gap-3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari kamar..." clearable />
            <flux:select wire:model.live="filterType" placeholder="Semua tipe kamar">
                @foreach ($this->roomTypes as $type)
                    <flux:select.option value="{{ $type->id }}">{{ $type->name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="filterStatus" placeholder="semua status">
                @foreach ($this->rooms as $room)
                    <flux:select.option value="{{ $room->status }}">{{ $room->status }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:table :paginate="$this->rooms" bleed container:class="mt-6 pb-4">
            <flux:table.columns>
                <flux:table.column>Kamar</flux:table.column>
                <flux:table.column>Tipe & Ukuran</flux:table.column>
                <flux:table.column>Harga / Bulan</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Publikasi</flux:table.column>
                <flux:table.column align="center">Aksi</flux:table.column>
            </flux:table.columns>     
            <flux:table.rows>
                @forelse ($this->rooms as $room)
                    <flux:table.row :key="$room->id">
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                @if ($room->primaryPhoto)
                                    <img src="{{ Storage::url($room->primaryPhoto->photo_path) }}" alt="Kamar {{ $room->number }}" class="size-10 rounded-lg object-cover border border-zinc-200" />
                                @else
                                    <div class="flex size-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-400">
                                        <flux:icon name="photo" class="size-5" />
                                    </div>
                                @endif
                                <div>
                                    <div class="font-semibold text-zinc-800 dark:text-white">Kamar {{ $room->number }}</div>
                                    <div class="text-xs text-zinc-500">Lantai {{ $room->floor ?? '-' }}</div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="font-medium">{{ $room->roomType->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $room->size_m2 ? $room->size_m2 . ' m²' : '-' }}</div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="font-semibold">Rp {{ number_format($room->monthly_price, 0, ',', '.') }}</div>
                            @if ($room->deposit_amount)
                                <div class="text-xs text-zinc-500">Deposit: Rp {{ number_format($room->deposit_amount, 0, ',', '.') }}</div>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell>
                            @php
                                $statusMap = [
                                    'available' => ['label' => 'Tersedia', 'color' => 'green'],
                                    'occupied' => ['label' => 'Terisi', 'color' => 'blue'],
                                    'maintenance' => ['label' => 'Perbaikan', 'color' => 'yellow'],
                                    'inactive' => ['label' => 'Nonaktif', 'color' => 'zinc'],
                                ];
                                $st = $statusMap[$room->status] ?? ['label' => $room->status, 'color' => 'zinc'];
                            @endphp
                            <flux:badge size="sm" :color="$st['color']">{{ $st['label'] }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            <flux:badge size="sm" :color="$room->is_published ? 'emerald' : 'zinc'">
                                {{ $room->is_published ? 'Tampil' : 'Draft' }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:button size="sm" icon="pencil" color="yellow" wire:click="openEditModal({{ $room->id }})" />
                            <flux:button size="sm" icon="trash" variant="danger" wire:click="destroy({{ $room->id }})" wire:confirm="Yakin ingin menghapus Kamar {{ $room->number }} beserta seluruh fotonya?" />
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="py-8 text-center text-zinc-500">
                            Belum ada data kamar yang sesuai.
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table> 
    </flux:card>

    {{-- Modal Tambah/Edit --}}
    <flux:modal wire:model="showModal" class="w-full max-w-2xl">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">
                    {{ $roomForm->isEditMode ? 'Edit Kamar ' . $roomForm->number : 'Tambah Kamar Baru' }}
                </flux:heading>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <flux:input wire:model="roomForm.number" label="Nomor Kamar" placeholder="Contoh: A1, 101" required />

                <flux:select wire:model="roomForm.room_type_id" label="Tipe Kamar" placeholder="Pilih tipe kamar" required>
                    @foreach ($this->roomTypes as $type)
                        <flux:select.option value="{{ $type->id }}">{{ $type->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="roomForm.monthly_price" type="number" label="Harga Sewa / Bulan (Rp)" placeholder="Contoh: 1200000" required />
                <flux:input wire:model="roomForm.deposit_amount" type="number" label="Uang Deposit (Rp) - Opsional" placeholder="Contoh: 500000" />
                <flux:input wire:model="roomForm.floor" type="number" label="Lantai" placeholder="Contoh: 1" />
                <flux:input wire:model="roomForm.size_m2" type="number" step="0.01" label="Luas Kamar (m²)" placeholder="Contoh: 12.5" />
                <flux:select wire:model="roomForm.status" label="Status Kamar" required>
                    <flux:select.option value="available">Tersedia</flux:select.option>
                    <flux:select.option value="occupied">Terisi</flux:select.option>
                    <flux:select.option value="maintenance">Perbaikan</flux:select.option>
                    <flux:select.option value="inactive">Nonaktif</flux:select.option>
                </flux:select>
                <div class="flex items-end pb-2">
                    <flux:switch wire:model="roomForm.is_published" label="Tampilkan di Halaman Depan" />
                </div>
            </div>
            <div class="space-y-2">
                <flux:label>Fasilitas Dalam Kamar</flux:label>
                @if ($this->roomFacilities->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 rounded-lg border border-zinc-200 p-3 sm:grid-cols-3 dark:border-zinc-700">
                        @foreach ($this->roomFacilities as $facility)
                            <label class="flex cursor-pointer items-center gap-2 rounded p-1.5 text-sm hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                <input
                                    type="checkbox"
                                    wire:model="roomForm.selectedFacilities"
                                    value="{{ $facility->id }}"
                                    class="rounded border-zinc-300 text-blue-600 focus:ring-blue-500"
                                />
                                @if ($facility->icon)
                                    <flux:icon :name="$facility->icon" variant="mini" class="text-zinc-500" />
                                @endif
                                <span>{{ $facility->name }}</span>
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-zinc-500">
                        Belum ada fasilitas dengan scope "Room". Tambahkan di menu Fasilitas terlebih dahulu.
                    </p>
                @endif
            </div>
            <flux:textarea wire:model="roomForm.description" label="Deskripsi / Catatan Kamar" placeholder="Contoh: Menghadap taman, jendela besar..." rows="2" />
            <div class="space-y-3">
                <flux:label>Foto Kamar (Maks. 5MB per foto)</flux:label>
                <input type="file" wire:model="roomForm.newPhotos" multiple accept="image/*"
                    class="block w-full text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-zinc-800 dark:file:text-zinc-200"
                />
                <div wire:loading wire:target="roomForm.newPhotos" class="text-xs text-blue-600">
                    Mengunggah pratinjau foto...
                </div>
                @if ($roomForm->newPhotos)
                    <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                        @foreach ($roomForm->newPhotos as $photo)
                            @php
                                $hasExistingPrimary = collect($roomForm->existingPhotos)->contains('is_primary', true);
                                $isNewPrimary = ! $hasExistingPrimary && $roomForm->primaryNewPhotoIndex === $loop->index;
                            @endphp
                            <div wire:key="new-photo-{{ $loop->index }}" class="group relative aspect-square overflow-hidden rounded-lg border {{ $isNewPrimary ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-blue-200' }}">
                                <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="h-full w-full object-cover" />
                                @if ($isNewPrimary)
                                    <span class="absolute top-1 left-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-medium text-white">
                                        Utama
                                    </span>
                                @else
                                    <button type="button" wire:click="setPrimaryNewPhoto({{ $loop->index }})"
                                        class="absolute top-1 left-1 rounded bg-black/60 px-1.5 py-0.5 text-[10px] text-white opacity-0 transition group-hover:opacity-100 hover:bg-black"
                                    >
                                        Jadikan Utama
                                    </button>
                                @endif
                                <span class="absolute bottom-1 left-1 rounded bg-blue-600 px-1.5 py-0.5 text-[10px] text-white">Baru</span>
                                <button type="button"
                                    wire:click="removeNewPhoto({{ $loop->index }})"
                                    title="Batalkan foto ini"
                                    class="absolute top-1 right-1 rounded bg-red-600 p-1 text-white shadow-xs transition hover:bg-red-700"
                                >
                                    <flux:icon name="x-mark" variant="micro" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if ($roomForm->isEditMode && count($roomForm->existingPhotos) > 0)
                    <div class="space-y-2 pt-2">
                        <div class="text-xs font-medium text-zinc-500">Foto Tersimpan:</div>
                        <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                            @foreach ($roomForm->existingPhotos as $photo)
                                <div class="group relative aspect-square overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                                    <img src="{{ Storage::url($photo['photo_path']) }}" alt="Foto Kamar" class="h-full w-full object-cover" />
                                    @if ($photo['is_primary'])
                                        <span class="absolute top-1 left-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-medium text-white">
                                            Utama
                                        </span>
                                    @else
                                        <button type="button"
                                            wire:click="setPrimaryPhoto({{ $photo['id'] }})"
                                            class="absolute top-1 left-1 rounded bg-black/60 px-1.5 py-0.5 text-[10px] text-white opacity-0 transition group-hover:opacity-100 hover:bg-black"
                                        >
                                            Jadikan Utama
                                        </button>
                                    @endif
                                    <button type="button"
                                        wire:click="deleteExistingPhoto({{ $photo['id'] }})"
                                        wire:confirm="Hapus foto ini?"
                                        class="absolute top-1 right-1 rounded bg-red-600 p-1 text-white opacity-0 transition group-hover:opacity-100 hover:bg-red-700"
                                    >
                                        <flux:icon name="trash" variant="micro" />
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="blue" wire:loading.attr="disabled">
                    {{ $roomForm->isEditMode ? 'Perbarui' : 'Simpan' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>