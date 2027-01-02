<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Livewire\Forms\RoomTypeForm;
use App\Models\RoomType;

new class extends Component
{
    use WithPagination;
    public RoomTypeForm $roomTypeForm;
    public bool $showModal = false;

    #[Computed]
    public function roomTypes()
    {
        return RoomType::withCount('rooms')->latest()->paginate(5);
    }

    public function openCreateModal(): void
    {
        $this->roomTypeForm->reset();
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEditModal(RoomType $roomType): void
    {
        $this->resetValidation();
        $this->roomTypeForm->setRoomType($roomType);
        $this->showModal = true;
    }

    public function save()
    {
        if($this->roomTypeForm->isEditMode) {
            $this->roomTypeForm->updateRoomType();
            Flux::toast('Tipe kamar berhasil diperbarui.', variant: 'success');
        } else {
            $this->roomTypeForm->storeRoomType();
            Flux::toast('Tipe kamar berhasil ditambahkan.', variant: 'success');
        }

        $this->showModal = false;
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            Flux::toast('Tipe kamar tidak dapat dihapus karena masih digunakan oleh kamar.', variant: 'danger');
            return;
        }

        $roomType->delete();
        Flux::toast('Tipe kamar berhasil dihapus.', variant: 'success');
    }
};
?>

<div>
    <flux:card>
        <div class="flex justify-between items-center gap-4">
            <flux:heading size="lg" class="font-semibold">Tipe Kamar</flux:heading>
            <flux:button size="sm" icon="plus" variant="primary" wire:click="openCreateModal">Tambah</flux:button>
        </div>
        <flux:table :paginate="$this->roomTypes" bleed container:class="mt-6 pb-4">
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>Deskripsi</flux:table.column>
                <flux:table.column align="center">Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->roomTypes as $roomType)
                    <flux:table.row :key="$roomType->id">
                        <flux:table.cell variant="strong">{{ $roomType->name }}</flux:table.cell>
                        <flux:table.cell>{{ $roomType->description }}</flux:table.cell>
                        <flux:table.cell align="center">
                            <flux:button size="sm" icon="pencil" color="yellow" wire:click="openEditModal({{ $roomType->id }})"></flux:button>
                            <flux:button size="sm" icon="trash" variant="danger" wire:click="destroy({{ $roomType->id }})" wire:confirm="Apakah Anda yakin ingin menghapus tipe kamar ini?"></flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="text-center text-zinc-500 py-6">Tidak ada tipe kamar yang tersedia.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
        
    {{-- Modal Form Tambah/Edit --}}
    <flux:modal :show="$showModal" wire:model="showModal" class="md-96">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">
                    {{ $roomTypeForm->isEditMode ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar' }}
                </flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input wire:model="roomTypeForm.name" label="Nama Tipe Kamar" placeholder="Contoh: VIP AC, Reguler" required />
                <flux:textarea wire:model="roomTypeForm.description" label="Deskripsi" placeholder="Masukkan deskripsi tipe kamar (opsional)" rows="3" />
            </div>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="blue">
                    {{ $roomTypeForm->isEditMode ? 'Perbarui' : 'Simpan' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>