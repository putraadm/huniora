<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    protected $fillable = [
        'room_type_id',
        'number',
        'slug',
        'floor',
        'size_m2',
        'monthly_price',
        'deposit_amount',
        'status',
        'description',
        'is_published',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class)->withTimestamps();
    }

    public function photos()
    {
        return $this->hasMany(RoomPhoto::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function primaryPhoto()
    {
        return $this->hasOne(RoomPhoto::class)->where('is_primary', true);
    }
}
