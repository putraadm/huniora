<?php

namespace App\Livewire\Forms;

use App\Models\RoomType;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RoomTypeForm extends Form
{
    #[Locked]
    public bool $isEditMode = false;
    
    public string $name = '';
    public string $description = '';

    public function setRoomType($roomType): void
    {
        $this->isEditMode = true;

        $this->name = $roomType->name;
        $this->description = $roomType->description;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function storeRoomType()
    {
        $validated = $this->validate();
        $roomType = RoomType::create($validated);
        $this->reset();

        return $roomType;
    }

    public function updateRoomType($roomType)
    {
        $validated = $this->validate();
        $roomType->update($validated);
        $this->reset();

        return $roomType;
    }
}
