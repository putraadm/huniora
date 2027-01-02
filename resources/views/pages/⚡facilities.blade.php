<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Livewire\Forms\FacilityForm;
use App\Models\Facility;


new class extends Component
{
    use WithPagination;
    public FacilityForm $facilityForm;
    public bool $showModal = false;

    #[Computed]
    public function facilities()
    {
        return Facility::latest()->paginate(5);
    }

    public function openCreateModal(): void
    {
        $this->facilityForm->reset();
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEditModal(Facility $facility): void
    {
        $this->resetValidation();
        $this->facilityForm->setFacility($facility);
        $this->showModal = true;
    }

    public function save()
    {
        if($this->facilityForm->isEditMode) {
            $this->facilityForm->updateFacility($this->facilityForm->id);
            Flux::toast('Fasilitas berhasil diperbarui.', variant: 'success');
        } else {
            $this->facilityForm->storeFacility();
            Flux::toast('Fasilitas berhasil ditambahkan.', variant: 'success');
        }

        $this->showModal = false;
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        Flux::toast('Fasilitas berhasil dihapus.', variant: 'success');
    }
};
?>

<div>
    <flux:card>
        <div class="flex items-center justify-between gap-4">
            <flux:heading size="lg" class="font-semibold">Fasilitas</flux:heading>
            <flux:button wire:click="openCreateModal" icon="plus" color="blue" size="sm">Tambah</flux:button>
        </div>
        <flux:table :paginate="$this->facilities" bleed container:class="mt-6 pb-4">
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>icon</flux:table.column>
                <flux:table.column>scope</flux:table.column>
                <flux:table.column align="center">Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->facilities as $facility)
                    <flux:table.row wire:key="facility-{{ $facility->id }}">
                        <flux:table.cell>{{ $facility->name }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($facility->icon)
                                <flux:icon :name="$facility->icon" class="size-5 text-zinc-700 dark:text-zinc-300" />
                            @else
                                <span class="text-zinc-400">-</span>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell>{{ $facility->scope }}</flux:table.cell>
                        <flux:table.cell align="center">
                            <flux:button size="sm" color="yellow" icon="pencil" wire:click="openEditModal({{ $facility->id }})"></flux:button>
                            <flux:button size="sm" color="red" icon="trash" wire:click="destroy({{ $facility->id }})" wire:confirm="Apakah Anda yakin ingin menghapus fasilitas ini?"></flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
    </flux:card>

    {{-- Modal Tambah/Edit Fasilitas --}}
    <flux:modal :show="$showModal" wire:model="showModal" class="w-full max-w-lg overflow-visible">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">
                    {{ $facilityForm->isEditMode ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}
                </flux:heading>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-4">
                    <flux:input wire:model="facilityForm.name" label="Nama Fasilitas" placeholder="Masukkan nama fasilitas" required />
                    <livewire:icon-picker wire:model="facilityForm.icon" label="Icon Fasilitas (Opsional)" />
                    <flux:select wire:model="facilityForm.scope" label="Scope Fasilitas" placeholder="Pilih scope fasilitas" required>
                        <flux:select.option value="room">Fasilitas Kamar</flux:select.option>
                        <flux:select.option value="general">Fasilitas Umum</flux:select.option>
                    </flux:select>

                </div>
            </div>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" color="blue">
                    {{ $facilityForm->isEditMode ? 'Perbarui' : 'Simpan' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>