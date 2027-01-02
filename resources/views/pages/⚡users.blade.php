<?php

use App\Livewire\Forms\UserForm;
use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;
    public UserForm $userForm;
    public bool $showModal = false;

    public function with()
    {
        return [
            'users' => User::latest()->paginate(5),
        ];
    }

    public function openCreateModal(): void
    {
        $this->userForm->reset();
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEditModal(User $user): void
    {
        $this->resetValidation();
        $this->userForm->setUser($user);
        $this->showModal = true;
    }

    public function save()
    {
        if($this->userForm->isEditMode) {
            $this->userForm->updateUser();
            Flux::toast('Data pengguna berhasil diperbarui.', variant: 'success');
        } else {
            $this->userForm->storeUser();
            Flux::toast('Data pengguna berhasil ditambahkan.', variant: 'success');
        }

        $this->showModal = false;
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            Flux::toast('Anda tidak dapat menghapus akun Anda sendiri.', variant: 'danger');
            return;
        }
        $user->delete();
        Flux::toast('Akun pengguna berhasil dihapus.', variant: 'success');
    }
};
?>
<div>
    <flux:card>
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="lg" class="font-semibold">Kelola Akun Pengguna</flux:heading>
            </div>

            <flux:button size="sm" icon="plus" color="blue" wire:click="openCreateModal">Tambah</flux:button>
        </div>

        <flux:table :paginate="$users" bleed container:class="mt-6 pb-4">
            <flux:table.columns>
                <flux:table.column>Username</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>No.Telp</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column align="center">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($users as $user)
                    <flux:table.row :key="$user->id">
                        <flux:table.cell variant="strong">{{ $user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $user->email }}</flux:table.cell>
                        <flux:table.cell>{{ $user->phone }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($user->is_active)
                                <flux:badge size="sm" color="green">Active</flux:badge>
                            @else
                                <flux:badge size="sm" color="red">Inactive</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell align="center" variant="strong">
                            <flux:button size="sm" icon="pencil" color="yellow" wire:click="openEditModal({{ $user->id }})"></flux:button>
                            <flux:button size="sm" icon="trash" color="red" wire:click="destroy({{ $user->id }})" wire:confirm="Apakah Anda yakin ingin menghapus pengguna ini?"></flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    {{-- Modal Form Tambah/Edit--}}
    <flux:modal wire:model="showModal" size="md">
        <form wire:submit="save">
            <div class="mb-4">
                <flux:heading size="md" class="font-semibold">
                    {{ $userForm->isEditMode ? 'Edit Pengguna' : 'Tambah Pengguna' }}
                </flux:heading>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-4">
                    <flux:input wire:model="userForm.name" label="Username" placeholder="Masukkan username" required />
                    <flux:input wire:model="userForm.email" label="Email" type="email" placeholder="Masukkan email" required />
                    <flux:input wire:model="userForm.phone" label="Nomor Telepon" placeholder="Masukkan nomor telepon" required />
                    <flux:input wire:model="userForm.password" label="Password" type="password" placeholder="Masukkan password" :required="! $userForm->isEditMode" viewable />
                    <flux:switch wire:model="userForm.is_active" label="Status Aktif" />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <flux:modal.close><flux:button variant="ghost">Batalkan</flux:button></flux:modal.close>
                <flux:button type="submit" color="blue">
                    {{ $userForm->isEditMode ? 'Simpan' : 'Tambah' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>