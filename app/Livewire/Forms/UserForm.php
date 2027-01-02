<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Locked;

class UserForm extends Form
{
    #[Locked]
    public ?User $user = null;
    
    #[Locked]
    public bool $isEditMode = false;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public bool $is_active = true;

    public function setUser(User $user): void
    {
        $this->user = $user;
        $this->isEditMode = true;

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->is_active = (bool) $user->is_active;
        $this->password = '';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user?->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($this->user?->id)],
            'password' => [$this->isEditMode ? 'nullable' : 'required', 'string', Password::defaults()],
            'is_active' => ['boolean'],
        ];
    }

    public function storeUser()
    {
        $validated = $this->validate();

        $user = User::create($validated);

        $this->reset();

        return $user;
    }

    public function updateUser()
    {
        $validated = $this->validate();

        if (!empty($validated['password'])) {
            unset($validated['password']);
        }

        $this->user->update($validated);
        $this->reset();
    }
}
