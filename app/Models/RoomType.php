<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = [
        'name', 
        'max_occupancy', 
        'base_price'
    ];

    /**
     * Relationship: A RoomType has many daily inventory records.
     */
    public function inventories(): HasMany
    {
        // Ordering by date helps the Service logic process stays chronologically
        return $this->hasMany(RoomInventory::class)->orderBy('date', 'asc');
    }

    /**
     * Helper: Check if the room can physically fit the requested guests.
     */
    public function canAccommodate(int $guests): bool
    {
        return $guests <= $this->max_occupancy;
    }

    /**
     * Define the random_image attribute.
     * Access this in Blade using $roomType->random_image
     */
    protected function randomImage(): Attribute
    {
        return Attribute::make(
            get: function () {
                $images = [
                    'room1.webp',
                    'room2.jpeg',
                    'room3.jpg',
                    'room4.jpg',
                    'room5.jpg',
                    'room6.jpg',
                    'room7.jpg',
                    'room8.webp',
                    'room9.jpg'
                ];
                $filename = $images[array_rand($images)];
                return asset('images/rooms/' . $filename);
            },
        );
    }
}
