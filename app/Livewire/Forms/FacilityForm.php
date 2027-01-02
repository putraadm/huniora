<?php

namespace App\Livewire\Forms;

use App\Models\Facility;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Form;

class FacilityForm extends Form
{
    #[Locked]
    public $id;

    #[Locked]
    public bool $isEditMode = false;

    public string $name = '';
    public string $icon = '';
    public string $scope = '';

    public function setFacility($facility): void
    {
        $this->id = $facility->id;
        $this->isEditMode = true;

        $this->name = $facility->name;
        $this->icon = $facility->icon ?? '';
        $this->scope = $facility->scope;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'icon' => ['nullable', 'string', 'max:50'],
            'scope' => ['required', 'in:room,general'],
        ];
    }

    public function storeFacility()
    {
        $validated = $this->validate();
        $facility = Facility::create($validated);
        $this->reset();

        return $facility;
    }

    public function updateFacility($facility)
    {
        $validated = $this->validate();
        $facility->update($validated);
        $this->reset();

        return $facility;
    }
}
