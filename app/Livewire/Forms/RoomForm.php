<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Room;
use App\Models\RoomPhoto;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class RoomForm extends Form
{
    #[Locked]
    public ?Room $room = null;

    #[Locked]
    public bool $isEditMode = false;

    public $room_type_id = '';
    public string $number = '';
    public $floor = '';
    public $size_m2 = '';
    public $monthly_price = '';
    public $deposit_amount = '';
    public string $status = 'available';
    public string $description = '';
    public bool $is_published = true;
    
    public array $selectedFacilities = [];
    public array $newPhotos = [];
    public array $existingPhotos = [];
    public int $primaryNewPhotoIndex = 0;

    public function setRoom(Room $room): void
    {
        $this->room = $room;
        $this->isEditMode = true;

        $this->room_type_id = $room->room_type_id;
        $this->number = $room->number;
        $this->floor = $room->floor;
        $this->size_m2 = $room->size_m2;
        $this->monthly_price = $room->monthly_price;
        $this->deposit_amount = $room->deposit_amount;
        $this->status = $room->status;
        $this->description = $room->description;
        $this->is_published = (bool) $room->is_published;

        $this->selectedFacilities = $room->facilities()->pluck('facilities.id')->map(fn ($id) => (string) $id)->toArray();
        $this->existingPhotos = $room->photos()->get()->toArray();
        $this->newPhotos = [];

        $hasExistingPrimary = collect($this->existingPhotos)->contains('is_primary', true);
        $this->primaryNewPhotoIndex = $hasExistingPrimary ? -1 : 0;
    }

    public function updatedNewPhotos(): void
    {
        $this->newPhotos = array_values($this->newPhotos);

        $hasExistingPrimary = collect($this->existingPhotos)->contains('is_primary', true);
        if (! $hasExistingPrimary && $this->primaryNewPhotoIndex < 0) {
            $this->primaryNewPhotoIndex = 0;
        }
    }

    protected function rules(): array
    {
        return [
            'room_type_id' => ['required', 'exists:room_types,id'],
            'number' => ['required', 'string', 'max:20', Rule::unique('rooms', 'number')->ignore($this->room?->id)],
            'floor' => ['nullable', 'integer', 'min:1', 'max:50'],
            'size_m2' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'monthly_price' => ['nullable', 'integer', 'min:0'],
            'deposit_amount' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance,inactive'],
            'description' => ['nullable', 'string'],
            'is_published' => ['boolean'],
            'selectedFacilities' => ['array'],
            'selectedFacilities.*' => ['exists:facilities,id'],
            'newPhotos.*' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function storeRoom(): void
    {
        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $room = Room::create([
                'room_type_id' => $validated['room_type_id'],
                'number' => $validated['number'],
                'slug' => Str::slug('kamar-' . $validated['number']),
                'floor' => $validated['floor'] ?: null,
                'size_m2' => $validated['size_m2'] ?: null,
                'monthly_price' => $validated['monthly_price'],
                'deposit_amount' => $validated['deposit_amount'] !== '' ? $validated['deposit_amount'] : null,
                'status' => $validated['status'],
                'description' => $validated['description'] ?: null,
                'is_published' => $validated['is_published'],
            ]);
            $room->facilities()->sync($validated['selectedFacilities']);
            $this->savePhotos($room);
        });
        $this->reset();
    }

    public function updateRoom(): void
    {
        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $this->room->update([
                'room_type_id' => $validated['room_type_id'],
                'number' => $validated['number'],
                'slug' => Str::slug('kamar-' . $validated['number']),
                'floor' => $validated['floor'] ?: null,
                'size_m2' => $validated['size_m2'] ?: null,
                'monthly_price' => $validated['monthly_price'],
                'deposit_amount' => $validated['deposit_amount'] !== '' ? $validated['deposit_amount'] : null,
                'status' => $validated['status'],
                'description' => $validated['description'] ?: null,
                'is_published' => $validated['is_published'],
            ]);
            $this->room->facilities()->sync($validated['selectedFacilities']);
            $this->savePhotos($this->room);
        });
        $this->reset();
    }

    protected function savePhotos(Room $room): void
    {
        if (empty($this->newPhotos)) {
            return;
        }

        if ($this->primaryNewPhotoIndex >= 0) {
            $room->photos()->update(['is_primary' => false]);
        }

        foreach (array_values($this->newPhotos) as $index => $photo) {
            $image = Image::decode($photo->getRealPath());
            $image->scaleDown(width: 1200);
            $filename = 'rooms/' . Str::ulid()->toBase32() . '.webp';

            Storage::disk('public')->put($filename, (string) $image->encodeUsingFormat(Format::WEBP, quality: 80));

            $room->photos()->create([
                'photo_path' => $filename,
                'is_primary' => ($index === $this->primaryNewPhotoIndex),
                'sort_order' => $index,
            ]);
        }

        if (! $room->photos()->where('is_primary', true)->exists()) {
            $room->photos()->orderBy('id')->first()?->update(['is_primary' => true]);
        }
    }

    public function deleteExistingPhoto(int $photoId): void
    {
        $photo = RoomPhoto::find($photoId);

        if ($photo && $photo->room_id === $this->room?->id) {
            Storage::disk('public')->delete($photo->photo_path);
            $wasPrimary = $photo->is_primary;
            $photo->delete();

            if ($wasPrimary) {
                $nextPhoto = $this->room->photos()->first();
                if ($nextPhoto) {
                    $nextPhoto->update(['is_primary' => true]);
                } elseif (count($this->newPhotos) > 0) {
                    $this->primaryNewPhotoIndex = 0;
                }
            }

            $this->existingPhotos = $this->room->photos()->get()->toArray();
        }
    }

    public function setPrimaryNewPhoto(int $index): void
    {
        $this->primaryNewPhotoIndex = $index;

        if ($this->room) {
            $this->room->photos()->update(['is_primary' => false]);
            $this->existingPhotos = $this->room->photos()->get()->toArray();
        }
    }

    public function setPrimaryPhoto(int $photoId): void
    {
        if (! $this->room) {
            return;
        }
        
        $this->primaryNewPhotoIndex = -1;
        $this->room->photos()->update(['is_primary' => false]);
        $this->room->photos()->where('id', $photoId)->update(['is_primary' => true]);
        $this->existingPhotos = $this->room->photos()->get()->toArray();
    }

    public function removeNewPhoto(int $index): void
    {
        $photos = array_values($this->newPhotos);
        unset($photos[$index]);
        $this->newPhotos = array_values($photos);

        if ($this->primaryNewPhotoIndex === $index) {
            $hasExistingPrimary = collect($this->existingPhotos)->contains('is_primary', true);
            $this->primaryNewPhotoIndex = (! $hasExistingPrimary && count($this->newPhotos) > 0) ? 0 : -1;
        } elseif ($this->primaryNewPhotoIndex > $index) {
            $this->primaryNewPhotoIndex--;
        }
    }
}
